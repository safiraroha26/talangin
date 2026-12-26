@extends('layouts.app')

@section('title', 'Belum Lunas')
@section('page_heading', 'Belum Lunas')

@section('content')
@php
    $formatRupiah = fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');
@endphp
<section class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm font-medium text-slate-500">Daftar tagihan aktif</p>
        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Belum lunas</h2>
        <p class="mt-2 text-sm text-slate-500">Kelola pembayaran per transaksi dan per orang.</p>
    </div>
    <a href="#catat-transaksi" class="inline-flex w-fit items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Catat transaksi
    </a>
</section>

<section class="mb-7 grid gap-3 sm:grid-cols-2">
    <article class="rounded-2xl border border-emerald-100 bg-emerald-900 p-4 text-white">
        <p class="text-xs font-medium text-emerald-100">Total sisa tagihan</p>
        <p class="mt-2 text-2xl font-extrabold tracking-tight">{{ $formatRupiah($totalOutside) }}</p>
    </article>
    <article class="rounded-2xl border border-slate-200 bg-white p-4">
        <p class="text-xs font-medium text-slate-500">Orang / transaksi aktif</p>
        <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950">{{ $peopleCount }} <span class="text-sm font-semibold text-slate-400">orang</span><span class="mx-2 text-slate-300">·</span>{{ $unpaidCount }} <span class="text-sm font-semibold text-slate-400">transaksi</span></p>
    </article>
</section>

<section class="mb-8">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-emerald-700">Perlu ditagih</p>
            <h3 class="mt-1 text-xl font-bold tracking-tight text-slate-950">Dikelompokkan per orang</h3>
        </div>
        <p class="text-xs text-slate-400">Diurutkan dari transaksi terlama</p>
    </div>

    @if ($people->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-800" aria-hidden="true">✓</span>
            <h4 class="font-bold text-slate-900">Semua sudah beres!</h4>
            <p class="mt-1 text-sm text-slate-500">Belum ada transaksi yang menunggu pembayaran.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($people as $person)
                <article class="soft-shadow overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-bold text-emerald-800">{{ mb_strtoupper(mb_substr($person['name'], 0, 1)) }}</span>
                            <div class="min-w-0">
                                <h4 class="truncate font-bold text-slate-900">{{ $person['name'] }}</h4>
                                <p class="text-xs text-slate-500">{{ $person['transactions']->count() }} transaksi aktif</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total sisa</p>
                            <p class="font-bold text-emerald-800">{{ $formatRupiah($person['total_due']) }}</p>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($person['transactions'] as $transaction)
                            <div class="p-4 sm:px-5">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                    <div class="min-w-0">
                                        <div class="mb-2 flex flex-wrap items-center gap-2">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide {{ $transaction->category === 'pinjam' ? 'bg-violet-50 text-violet-700' : 'bg-amber-50 text-amber-800' }}">{{ $transaction->category === 'pinjam' ? 'Pinjam' : 'Titip' }}</span>
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $transaction->status === 'cicil' ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-600' }}">{{ $transaction->status === 'cicil' ? 'Cicil' : 'Belum' }}</span>
                                            <span class="text-xs text-slate-400">{{ $transaction->transaction_date->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ $transaction->item_description }}</p>
                                        <p class="mt-1 text-xs text-slate-400">Awal {{ $formatRupiah($transaction->amount) }} · Dibayar {{ $formatRupiah($transaction->paid_amount) }}</p>
                                        <p class="mt-1 text-sm font-bold text-slate-900">Sisa {{ $formatRupiah($transaction->remainingAmount()) }}</p>
                                    </div>
                                    <form action="{{ route('transactions.mark-paid', $transaction) }}" method="POST" class="shrink-0">
                                        @csrf
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-white px-3 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-50 sm:w-auto">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                            Tandai lunas
                                        </button>
                                    </form>
                                </div>
                                <form action="{{ route('transactions.pay', $transaction) }}" method="POST" class="mt-3 flex flex-col gap-2 sm:flex-row">
                                    @csrf
                                    <input type="hidden" name="_transaction_id" value="{{ $transaction->id }}">
                                    <label class="sr-only" for="payment-{{ $transaction->id }}">Nominal cicilan</label>
                                    <div class="relative min-w-0 flex-1">
                                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-semibold text-slate-400">Rp</span>
                                        <input id="payment-{{ $transaction->id }}" type="number" name="payment_amount" min="1" max="{{ $transaction->remainingAmount() }}" step="1" required placeholder="Nominal cicilan" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10">
                                    </div>
                                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-slate-700">Catat cicilan</button>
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

<section id="catat-transaksi" class="scroll-mt-24">
    <details class="soft-shadow group overflow-hidden rounded-2xl border border-slate-200/80 bg-white" @if ($errors->any()) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 [&::-webkit-details-marker]:hidden">
            <span>
                <span class="block text-sm font-bold text-slate-900">Catat transaksi baru</span>
                <span class="mt-0.5 block text-xs text-slate-500">Tambahkan talangan atau titipan secara manual</span>
            </span>
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 transition group-open:rotate-45" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
            </span>
        </summary>
        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4 border-t border-slate-100 px-5 py-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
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
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis transaksi</span>
                    <select name="category" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        <option value="pinjam" @selected(old('category') === 'pinjam')>Pinjam</option>
                        <option value="titip" @selected(old('category') === 'titip')>Titip belanja</option>
                    </select>
                    @error('category') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">Tanggal</span>
                    <input type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                    @error('transaction_date') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-600">Jumlah (Rp)</span>
                    <input type="number" name="amount" value="{{ old('amount') }}" required min="1" step="1" placeholder="0" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                    @error('amount') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900 sm:w-auto">Simpan transaksi</button>
        </form>
    </details>
</section>
@endsection
