<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $unpaidTransactions = Transaction::query()
            ->where('status', '!=', 'lunas')
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $people = $unpaidTransactions
            ->groupBy('person_name')
            ->map(function ($transactions, string $personName): array {
                return [
                    'name' => $personName,
                    'transactions' => $transactions,
                    'total_due' => $transactions->sum(fn (Transaction $transaction): int => $transaction->remainingAmount()),
                    'oldest_date' => $transactions->min('transaction_date'),
                ];
            })
            ->sortBy('oldest_date')
            ->values();

        return view('dashboard', [
            'people' => $people,
            'totalOutside' => $unpaidTransactions->sum(fn (Transaction $transaction): int => $transaction->remainingAmount()),
            'unpaidCount' => $unpaidTransactions->count(),
            'peopleCount' => $people->count(),
        ]);
    }
}
