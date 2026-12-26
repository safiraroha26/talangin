<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', $this->dashboardData() + [
            'recentSettledTransactions' => Transaction::query()
                ->where('status', 'lunas')
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
        ]);
    }

    public function unpaid(): View
    {
        return view('transactions.unpaid', $this->dashboardData());
    }

    public function history(): View
    {
        return view('transactions.history', $this->dashboardData() + [
            'settledTransactions' => Transaction::query()
                ->where('status', 'lunas')
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(): array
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

        return [
            'people' => $people,
            'totalOutside' => $unpaidTransactions->sum(fn (Transaction $transaction): int => $transaction->remainingAmount()),
            'unpaidCount' => $unpaidTransactions->count(),
            'peopleCount' => $people->count(),
            'oldestUnpaidTransaction' => $unpaidTransactions->first(),
        ];
    }
}
