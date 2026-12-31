<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_a_summary_and_priority_debts(): void
    {
        $this->transaction('Rani', 'Makan siang', 50000, 10000, 'belum', '2026-12-01');
        $this->transaction('Dina', 'Tiket', 30000, 30000, 'lunas', '2026-12-02');

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Pantau dengan tenang.')
            ->assertSeeText('Total uang di luar')
            ->assertSeeText('Piutang terlama')
            ->assertSeeText('Rani')
            ->assertSeeText('Lunas terbaru');
    }

    public function test_layout_has_asisten_ai_controls_and_a_collapsible_sidebar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Asisten AI')
            ->assertSee('id="chat-menu-toggle"', false)
            ->assertSee('id="chat-open"', false)
            ->assertSee('id="chat-panel"', false)
            ->assertSee('id="sidebar-collapse"', false);
    }

    public function test_unpaid_transactions_have_their_own_page_and_payment_forms(): void
    {
        $this->transaction('Rani', 'Makan siang', 50000, 10000, 'cicil', '2026-12-01');

        $this->get('/belum-lunas')
            ->assertOk()
            ->assertSeeText('Dikelompokkan per orang')
            ->assertSeeText('Rani')
            ->assertSeeText('Cicil')
            ->assertSee('action="'.route('transactions.mark-paid', 1).'"', false)
            ->assertSee('action="'.route('transactions.pay', 1).'"', false)
            ->assertSee('name="payment_amount"', false);
    }

    public function test_paid_history_has_its_own_page(): void
    {
        $this->transaction('Dina', 'Tiket', 30000, 30000, 'lunas', '2026-12-02');
        $this->transaction('Rani', 'Makan siang', 50000, 0, 'belum', '2026-12-01');

        $this->get('/riwayat-lunas')
            ->assertOk()
            ->assertSeeText('Riwayat lunas')
            ->assertSeeText('Dina')
            ->assertSeeText('Tiket')
            ->assertDontSeeText('Makan siang');
    }

    private function transaction(
        string $personName,
        string $description,
        int $amount,
        int $paid,
        string $status,
        string $date,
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
