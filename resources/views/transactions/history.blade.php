@extends('layouts.app')

@section('title', 'Riwayat Lunas')
@section('page_heading', 'Riwayat Lunas')

@section('content')
@php
    $formatRupiah = fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');
@endphp
<section class="mb-7">
    <p class="text-sm font-medium text-slate-500">Transaksi yang sudah selesai</p>
    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Riwayat lunas</h2>
    <p class="mt-2 text-sm text-slate-500">Semua pembayaran yang telah beres, tersusun dari yang terbaru.</p>
</section>

<section>
    @if ($settledTransactions->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-800" aria-hidden="true">✓</span>
            <h3 class="font-bold text-slate-900">Belum ada riwayat lunas</h3>
            <p class="mt-1 text-sm text-slate-500">Transaksi yang sudah selesai dibayar akan muncul di sini.</p>
            <a href="{{ route('transactions.unpaid') }}" class="mt-4 inline-flex rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">Lihat tagihan aktif</a>
        </div>
    @else
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500"><span class="font-bold text-slate-800">{{ $settledTransactions->count() }}</span> transaksi selesai</p>
            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Semua sudah dibayar</span>
        </div>
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[38rem] text-left text-sm">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="px-4 py-3.5 sm:px-5">Teman / keperluan</th>
                            <th class="px-4 py-3.5">Tanggal transaksi</th>
                            <th class="px-4 py-3.5">Jenis</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right sm:px-5">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($settledTransactions as $transaction)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <p class="font-semibold text-slate-800">{{ $transaction->person_name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $transaction->item_description }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-xs text-slate-500">{{ $transaction->transaction_date->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide {{ $transaction->category === 'pinjam' ? 'bg-violet-50 text-violet-700' : 'bg-amber-50 text-amber-800' }}">{{ $transaction->category === 'pinjam' ? 'Pinjam' : 'Titip' }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                        Lunas
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold text-slate-800 sm:px-5">{{ $formatRupiah($transaction->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</section>
@endsection
