<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'person_name' => ['required', 'string', 'max:120'],
            'item_description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:pinjam,titip'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
        ]);

        Transaction::create($validated + [
            'paid_amount' => 0,
            'status' => 'belum',
        ]);

        return to_route('transactions.unpaid')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function pay(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'payment_amount' => ['required', 'integer', 'min:1'],
        ]);

        $payment = (int) $validated['payment_amount'];
        $remaining = $transaction->remainingAmount();

        if ($transaction->status === 'lunas' || $payment > $remaining) {
            throw ValidationException::withMessages([
                'payment_amount' => ['Nominal cicilan tidak boleh melebihi sisa tagihan.'],
            ]);
        }

        $paidAmount = $transaction->paid_amount + $payment;
        $transaction->update([
            'paid_amount' => $paidAmount,
            'status' => $paidAmount >= $transaction->amount ? 'lunas' : 'cicil',
        ]);

        return to_route('transactions.unpaid')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function markPaid(Transaction $transaction): RedirectResponse
    {
        $transaction->update([
            'paid_amount' => $transaction->amount,
            'status' => 'lunas',
        ]);

        return to_route('transactions.unpaid')->with('success', 'Transaksi ditandai lunas.');
    }
}
