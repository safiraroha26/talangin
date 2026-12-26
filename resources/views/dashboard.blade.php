@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
@php
    $formatRupiah = fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');
@endphp
<section class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm font-medium text-slate-500">Ringkasan keuanganmu</p>
        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Pantau dengan tenang.</h2>
        <p class="mt-2 text-sm text-slate-500">Sekilas kondisi talangan dan titipanmu hari ini.</p>
    </div>
    <a href="{{ route('transactions.unpaid') }}#catat-transaksi" class="inline-flex w-fit items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Catat transaksi
    </a>
</section>

<section class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-3" aria-label="Ringkasan">
    <article class="soft-shadow relative overflow-hidden rounded-2xl bg-emerald-900 p-5 text-white sm:col-span-2 2xl:col-span-1">
        <div class="absolute -right-7 -top-10 h-36 w-36 rounded-full border-[24px] border-white/5"></div>
        <div class="relative">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-emerald-100">Total uang di luar</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v18m5-13.5c0-1.5-2-2.5-5-2.5s-5 1-5 2.5 2 2.5 5 2.5 5 1 5 2.5-2 2.5-5 2.5-5-1-5-2.5"/></svg>
                </span>
            </div>
            <p class="mt-5 text-3xl font-extrabold tracking-tight">{{ $formatRupiah($totalOutside) }}</p>
            <p class="mt-2 text-xs text-emerald-100/75">Sisa dari semua transaksi aktif</p>
        </div>
    </article>
    <article class="soft-shadow rounded-2xl border border-slate-200/80 bg-white p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Orang belum bayar</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1.5A4.5 4.5 0 0 1 7.5 14h3a4.5 4.5 0 0 1 4.5 4.5V20m2-12a3.5 3.5 0 0 1 0 6.8M18 15a4 4 0 0 1 3 3.9V20"/></svg>
            </span>
        </div>
        <p class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950">{{ $peopleCount }} <span class="text-base font-semibold text-slate-400">orang</span></p>
        <p class="mt-2 text-xs text-slate-400">{{ $unpaidCount }} transaksi aktif</p>
    </article>
    <article class="soft-shadow rounded-2xl border border-slate-200/80 bg-white p-5">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-slate-500">Piutang terlama</p>
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>
        @if ($oldestUnpaidTransaction)
            <p class="mt-5 truncate text-xl font-extrabold tracking-tight text-slate-950">{{ $oldestUnpaidTransaction->person_name }}</p>
            <p class="mt-1 text-sm font-bold text-amber-700">{{ $formatRupiah($oldestUnpaidTransaction->remainingAmount()) }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $oldestUnpaidTransaction->transaction_date->translatedFormat('d M Y') }}</p>
        @else
            <p class="mt-5 text-lg font-bold text-slate-800">Semua beres!</p>
            <p class="mt-1 text-xs text-slate-400">Belum ada piutang aktif</p>
        @endif
    </article>
</section>

<section class="mt-9">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-emerald-700">Prioritas</p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-950">Perlu ditagih</h2>
        </div>
        <a href="{{ route('transactions.unpaid') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-950">Lihat semua <span aria-hidden="true">→</span></a>
    </div>

    @if ($people->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
            <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-lg text-emerald-800" aria-hidden="true">✓</span>
            <h3 class="font-bold text-slate-900">Semua sudah beres!</h3>
            <p class="mt-1 text-sm text-slate-500">Belum ada transaksi yang menunggu pembayaran.</p>
        </div>
    @else
        <div class="grid gap-3 xl:grid-cols-2">
            @foreach ($people->take(4) as $person)
                <a href="{{ route('transactions.unpaid') }}" class="soft-shadow flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50/30">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-bold text-emerald-800">{{ mb_strtoupper(mb_substr($person['name'], 0, 1)) }}</span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold text-slate-900">{{ $person['name'] }}</span>
                            <span class="mt-0.5 block text-xs text-slate-500">{{ $person['transactions']->count() }} transaksi · sejak {{ $person['oldest_date']->translatedFormat('d M Y') }}</span>
                        </span>
                    </span>
                    <span class="shrink-0 text-right">
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total sisa</span>
                        <span class="mt-0.5 block text-sm font-bold text-emerald-800">{{ $formatRupiah($person['total_due']) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif
</section>

@if ($recentSettledTransactions->isNotEmpty())
    <section class="mt-9">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.14em] text-slate-400">Baru selesai</p>
                <h2 class="mt-1 text-lg font-bold tracking-tight text-slate-950">Lunas terbaru</h2>
            </div>
            <a href="{{ route('transactions.history') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-950">Buka riwayat <span aria-hidden="true">→</span></a>
        </div>
        <div class="divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
            @foreach ($recentSettledTransactions as $transaction)
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $transaction->person_name }}</p>
                        <p class="mt-0.5 truncate text-xs text-slate-400">{{ $transaction->item_description }} · {{ $transaction->transaction_date->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-bold text-slate-700">{{ $formatRupiah($transaction->amount) }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection
