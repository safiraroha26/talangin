<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.api_key' => 'test-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
    }

    public function test_it_saves_a_new_transaction_from_gemini_intent(): void
    {
        $this->fakeGemini([
            'intent' => 'add_transaction',
            'person_name' => 'Rani',
            'item_description' => 'Makan siang',
            'category' => 'pinjam',
            'amount' => 50000,
            'transaction_date' => '2026-12-25',
        ]);

        $response = $this->postJson('/chat', ['message' => 'Rani pinjam 50 ribu untuk makan siang']);

        $response->assertOk()
            ->assertJsonPath('refresh', true)
            ->assertJsonPath('message', 'Siap, transaksi pinjam untuk Rani sebesar Rp 50.000 sudah dicatat.');

        $this->assertDatabaseHas('transactions', [
            'person_name' => 'Rani',
            'item_description' => 'Makan siang',
            'amount' => 50000,
            'paid_amount' => 0,
            'status' => 'belum',
        ]);

        Http::assertSent(fn (ClientRequest $request): bool =>
            $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=test-key'
        );
    }

    public function test_it_distributes_partial_payment_across_oldest_transactions(): void
    {
        $first = $this->transaction('Dina', 'Makan siang', 10000, 1000, '2026-12-01');
        $second = $this->transaction('Dina', 'Tiket', 20000, 0, '2026-12-02');
        $this->fakeGemini([
            'intent' => 'mark_paid',
            'person_name' => 'Dina',
            'amount' => 15000,
        ]);

        $response = $this->postJson('/chat', ['message' => 'Dina bayar 15 ribu']);

        $response->assertOk()
            ->assertJsonPath('refresh', true)
            ->assertJsonPath('message', 'Pembayaran Rp 15.000 dari Dina sudah dicatat. Sisa tagihannya Rp 14.000.');
        $this->assertDatabaseHas('transactions', ['id' => $first->id, 'paid_amount' => 10000, 'status' => 'lunas']);
        $this->assertDatabaseHas('transactions', ['id' => $second->id, 'paid_amount' => 6000, 'status' => 'cicil']);
    }

    public function test_it_answers_unpaid_queries_from_database_totals(): void
    {
        $this->transaction('Sari', 'Belanja', 40000, 10000, '2026-12-01');
        $this->transaction('Sari', 'Ongkir', 5000, 0, '2026-12-02');
        $this->transaction('Sari', 'Lama', 9000, 9000, '2026-11-01', 'lunas');
        $this->fakeGemini([
            'intent' => 'query_unpaid',
            'person_name' => 'Sari',
        ]);

        $response = $this->postJson('/chat', ['message' => 'Sari masih punya utang berapa?']);

        $response->assertOk()
            ->assertJsonPath('refresh', false)
            ->assertJsonPath('message', 'Sari masih punya 2 tagihan dengan total sisa Rp 35.000: Belanja (sisa Rp 30.000), Ongkir (sisa Rp 5.000).');
    }

    public function test_it_returns_a_friendly_error_for_invalid_gemini_json(): void
    {
        $this->fakeGeminiText('not valid JSON');

        $this->postJson('/chat', ['message' => 'Siapa yang belum bayar?'])
            ->assertStatus(502)
            ->assertJsonPath('message', 'Maaf, aku belum bisa memahami jawaban AI tadi. Coba kirim pesanmu sekali lagi, ya.');
    }

    public function test_it_logs_gemini_error_body_and_model_for_failed_responses(): void
    {
        $body = '{"error":{"message":"model not found"}}';
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($body, 404),
        ]);
        Log::spy();

        $this->postJson('/chat', ['message' => 'Siapa yang belum bayar?'])
            ->assertStatus(502);

        Log::shouldHaveReceived('warning')
            ->with('Gemini returned an unsuccessful response.', [
                'status' => 404,
                'model' => 'gemini-2.5-flash',
                'body' => $body,
            ])
            ->once();
    }

    public function test_it_retries_a_temporary_gemini_overload_and_recovers(): void
    {
        $sequence = Http::sequence()
            ->push(['error' => ['message' => 'temporarily unavailable']], 503)
            ->push([
                'candidates' => [[
                    'content' => ['parts' => [['text' => '{"intent":"query_unpaid","person_name":null}']]],
                ]],
            ]);
        Http::fake(['generativelanguage.googleapis.com/*' => $sequence]);

        $this->postJson('/chat', ['message' => 'Siapa yang belum bayar?'])
            ->assertOk()
            ->assertJsonPath('message', 'Saat ini tidak ada tagihan yang belum lunas. Semua sudah beres!');

        Http::assertSentCount(2);
    }

    public function test_it_shows_a_friendly_busy_message_after_gemini_retries_are_exhausted(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'temporarily unavailable'],
            ], 503),
        ]);

        $this->postJson('/chat', ['message' => 'Siapa yang belum bayar?'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI sedang ramai. Pesanmu belum diproses—coba kirim lagi sebentar, ya.');

        Http::assertSentCount(3);
    }

    public function test_it_returns_a_friendly_error_when_the_api_key_is_missing(): void
    {
        config(['services.gemini.api_key' => '']);

        $this->postJson('/chat', ['message' => 'Siapa yang belum bayar?'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Chat AI belum siap karena API key belum dikonfigurasi. Silakan hubungi admin.');

        Http::assertNothingSent();
    }

    private function fakeGemini(array $intent): void
    {
        $this->fakeGeminiText(json_encode($intent, JSON_THROW_ON_ERROR));
    }

    private function fakeGeminiText(string $text): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => $text]]],
                ]],
            ]),
        ]);
    }

    private function transaction(
        string $personName,
        string $description,
        int $amount,
        int $paid,
        string $date,
        string $status = 'belum',
    ): Transaction {
        return Transaction::create([
            'person_name' => $personName,
            'item_description' => $description,
            'category' => 'pinjam',
            'amount' => $amount,
            'paid_amount' => $paid,
            'status' => $status,
            'transaction_date' => $date,
        ]);
    }
}
