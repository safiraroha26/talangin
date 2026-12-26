@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen">
    <header class="border-b border-emerald-950/5 bg-white/80">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="Talangin beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-800 text-lg font-bold text-white">T</span>
                <span>
                    <span class="block text-lg font-bold tracking-tight text-emerald-950">talangin</span>
                    <span class="block text-xs text-slate-500">Biar urusan uang tetap enak</span>
                </span>
            </a>
            <span class="hidden rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 sm:inline-flex">RUANG PRIBADI</span>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10">
        @if (session('success'))
            <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">{{ session('success') }}</div>
        @endif

        <section class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-sm font-semibold uppercase text-emerald-700">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Dashboard</h1>
                <p class="mt-2 text-sm text-slate-500 sm:text-base">Pantau talangan dan titipanmu, semua dalam satu tempat.</p>
            </div>
            <a href="#catat-transaksi" class="inline-flex w-fit items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">
                <span aria-hidden="true">＋</span> Catat transaksi
            </a>
        </section>

        <section class="mb-8 grid gap-5 lg:grid-cols-[1.35fr_.8fr]">
            <div class="soft-shadow relative overflow-hidden rounded-3xl bg-emerald-900 p-6 text-white sm:p-8">
                <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[40px] border-white/5"></div>
                <div class="relative">
                    <div class="flex items-center gap-2 text-sm font-medium text-emerald-100">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/10">↗</span>
                        Total Uang di Luar
                    </div>
                    <p class="mt-5 text-4xl font-bold tracking-tight sm:text-5xl">Rp {{ number_format($totalOutside, 0, ',', '.') }}</p>
                    <p class="mt-3 text-sm text-emerald-100/80">Jumlah sisa dari semua transaksi yang belum lunas.</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium">{{ $unpaidCount }} transaksi aktif</span>
                        <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium">dari {{ $peopleCount }} orang</span>
                    </div>
                </div>
            </div>

            <section id="catat-transaksi" class="soft-shadow scroll-mt-6 rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6">
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[.14em] text-emerald-700">Transaksi baru</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">Catat talangan</h2>
                </div>
                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-slate-600">Nama teman</span>
                        <input name="person_name" value="{{ old('person_name') }}" required maxlength="120" placeholder="Contoh: Rani" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        @error('person_name') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-slate-600">Untuk apa?</span>
                        <input name="item_description" value="{{ old('item_description') }}" required maxlength="255" placeholder="Misalnya: makan siang" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        @error('item_description') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis</span>
                            <select name="category" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                                <option value="pinjam" @selected(old('category') === 'pinjam')>Pinjam</option>
                                <option value="titip" @selected(old('category') === 'titip')>Titip belanja</option>
                            </select>
                            @error('category') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-slate-600">Tanggal</span>
                            <input type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                            @error('transaction_date') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                        </label>
                    </div>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-slate-600">Jumlah (Rp)</span>
                        <input type="number" name="amount" value="{{ old('amount') }}" required min="1" step="1" placeholder="0" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        @error('amount') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <button type="submit" class="w-full rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">Simpan transaksi</button>
                </form>
            </section>
        </section>

        <section class="mb-8">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.14em] text-emerald-700">Perlu ditagih</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Belum lunas</h2>
                </div>
                <p class="text-sm text-slate-500">Diurutkan dari transaksi terlama</p>
            </div>

            @if ($people->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-800">✓</span>
                    <h3 class="font-bold text-slate-900">Semua sudah beres!</h3>
                    <p class="mt-1 text-sm text-slate-500">Belum ada transaksi yang menunggu pembayaran.</p>
                </div>
            @else
                <div class="grid gap-4 xl:grid-cols-2">
                    @foreach ($people as $person)
                        <article class="soft-shadow rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6">
                            <div class="mb-4 flex items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 font-bold text-emerald-800">{{ mb_strtoupper(mb_substr($person['name'], 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <h3 class="truncate font-bold text-slate-900">{{ $person['name'] }}</h3>
                                        <p class="text-xs text-slate-500">{{ $person['transactions']->count() }} transaksi belum lunas</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[11px] font-medium text-slate-500">Total sisa</p>
                                    <p class="font-bold text-emerald-800">Rp {{ number_format($person['total_due'], 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                @foreach ($person['transactions'] as $transaction)
                                    <div class="rounded-2xl bg-slate-50 p-4">
                                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                            <div class="min-w-0">
                                                <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide {{ $transaction->category === 'pinjam' ? 'bg-violet-100 text-violet-700' : 'bg-amber-100 text-amber-800' }}">{{ $transaction->category === 'pinjam' ? 'Pinjam' : 'Titip' }}</span>
                                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $transaction->status === 'cicil' ? 'bg-sky-100 text-sky-700' : 'bg-slate-200 text-slate-600' }}">{{ $transaction->status === 'cicil' ? 'Dicicil' : 'Belum bayar' }}</span>
                                                    <span class="text-xs text-slate-400">{{ $transaction->transaction_date->translatedFormat('d M Y') }}</span>
                                                </div>
                                                <p class="font-semibold text-slate-800">{{ $transaction->item_description }}</p>
                                                <p class="mt-1 text-xs text-slate-500">Awal Rp {{ number_format($transaction->amount, 0, ',', '.') }} · Dibayar Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</p>
                                                <p class="mt-1 text-sm font-bold text-slate-900">Sisa Rp {{ number_format($transaction->remainingAmount(), 0, ',', '.') }}</p>
                                            </div>
                                            <form action="{{ route('transactions.mark-paid', $transaction) }}" method="POST" class="shrink-0">
                                                @csrf
                                                <button type="submit" class="rounded-lg border border-emerald-200 bg-white px-3 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-50">Tandai lunas</button>
                                            </form>
                                        </div>
                                        <form action="{{ route('transactions.pay', $transaction) }}" method="POST" class="mt-3 flex gap-2">
                                            @csrf
                                            <input type="hidden" name="_transaction_id" value="{{ $transaction->id }}">
                                            <label class="sr-only" for="payment-{{ $transaction->id }}">Nominal cicilan</label>
                                            <input id="payment-{{ $transaction->id }}" type="number" name="payment_amount" min="1" max="{{ $transaction->remainingAmount() }}" step="1" required placeholder="Nominal cicilan (Rp)" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs outline-none placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                                            <button type="submit" class="rounded-lg bg-emerald-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">Catat cicilan</button>
                                        </form>
                                        @if ((string) old('_transaction_id') === (string) $transaction->id)
                                            @error('payment_amount')
                                                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                                            @enderror
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="soft-shadow overflow-hidden rounded-3xl border border-emerald-100 bg-white">
            <div class="p-5 sm:p-7">
                <div class="mb-5 flex items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-xl text-white" aria-hidden="true">✦</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-950">Teman ngobrol Talangin</h2>
                        <p class="mt-1 max-w-xl text-sm leading-6 text-slate-500">Tanya siapa yang belum bayar, catat pinjaman atau titipan, dan perbarui pembayaran lewat chat.</p>
                    </div>
                </div>
                <div id="chat-messages" class="mb-4 flex max-h-80 min-h-20 flex-col gap-3 overflow-y-auto rounded-2xl bg-slate-50 p-4" aria-live="polite">
                    <p class="text-sm text-slate-500">Hai! Coba tulis “Rani pinjam Rp50.000 untuk makan siang” atau tanyakan “siapa yang belum bayar?”</p>
                </div>
                <p id="chat-error" class="mb-3 hidden text-sm text-rose-600" role="alert"></p>
                <form id="chat-form" action="{{ route('chat') }}" method="POST" class="flex gap-2">
                    @csrf
                    <label class="sr-only" for="chat-message">Pesan untuk Teman ngobrol Talangin</label>
                    <input id="chat-message" name="message" required maxlength="2000" autocomplete="off" placeholder="Tulis pesanmu..." class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                    <button id="chat-submit" type="submit" class="rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900 disabled:cursor-wait disabled:opacity-60">Kirim</button>
                </form>
            </div>
            <div class="h-1 bg-gradient-to-r from-emerald-800 via-emerald-300 to-amber-200"></div>
        </section>
        <script>
            (() => {
                const form = document.getElementById('chat-form');
                const input = document.getElementById('chat-message');
                const messages = document.getElementById('chat-messages');
                const error = document.getElementById('chat-error');
                const submit = document.getElementById('chat-submit');

                const addMessage = (text, isUser) => {
                    const message = document.createElement('p');
                    message.className = `max-w-[90%] whitespace-pre-line rounded-2xl px-4 py-3 text-sm ${isUser ? 'self-end bg-emerald-800 text-white' : 'self-start bg-white text-slate-700 shadow-sm'}`;
                    message.textContent = text;
                    messages.appendChild(message);
                    messages.scrollTop = messages.scrollHeight;
                };

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const text = input.value.trim();
                    if (!text) return;

                    addMessage(text, true);
                    input.value = '';
                    error.textContent = '';
                    error.classList.add('hidden');
                    submit.disabled = true;

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ message: text }),
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'Maaf, pesanmu belum terkirim. Coba lagi, ya.');
                        }

                        addMessage(data.message, false);
                        if (data.refresh) {
                            window.setTimeout(() => window.location.reload(), 1200);
                        }
                    } catch (exception) {
                        error.textContent = exception.message || 'Koneksi bermasalah. Coba lagi sebentar, ya.';
                        error.classList.remove('hidden');
                    } finally {
                        submit.disabled = false;
                        input.focus();
                    }
                });
            })();
        </script>
        <footer class="py-8 text-center text-xs text-slate-400">Talangin · Catatan kecil, pertemanan tetap baik.</footer>
    </main>
</div>
@endsection
