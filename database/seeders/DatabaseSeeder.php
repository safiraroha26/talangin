<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $transactions = [
            ['person_name' => 'Rani', 'item_description' => 'Pinjaman kebutuhan mendadak', 'category' => 'pinjam', 'amount' => 250000, 'paid_amount' => 0, 'status' => 'belum', 'transaction_date' => '2026-11-18'],
            ['person_name' => 'Dimas', 'item_description' => 'Titipan belanja bulanan', 'category' => 'titip', 'amount' => 185000, 'paid_amount' => 50000, 'status' => 'cicil', 'transaction_date' => '2026-11-22'],
            ['person_name' => 'Rani', 'item_description' => 'Tiket konser', 'category' => 'titip', 'amount' => 320000, 'paid_amount' => 120000, 'status' => 'cicil', 'transaction_date' => '2026-11-25'],
            ['person_name' => 'Alya', 'item_description' => 'Patungan hadiah ulang tahun', 'category' => 'titip', 'amount' => 150000, 'paid_amount' => 150000, 'status' => 'lunas', 'transaction_date' => '2026-12-01'],
            ['person_name' => 'Dimas', 'item_description' => 'Pinjam untuk ongkos', 'category' => 'pinjam', 'amount' => 80000, 'paid_amount' => 0, 'status' => 'belum', 'transaction_date' => '2026-12-03'],
            ['person_name' => 'Nadia', 'item_description' => 'Titipan makan siang', 'category' => 'titip', 'amount' => 67500, 'paid_amount' => 67500, 'status' => 'lunas', 'transaction_date' => '2026-12-05'],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
