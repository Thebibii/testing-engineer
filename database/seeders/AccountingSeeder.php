<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\CoaCategory;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccountingSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrator', 'password' => 'password']
        );

        $categories = [
            'Salary' => CoaCategory::TYPE_INCOME,
            'Other Income' => CoaCategory::TYPE_INCOME,
            'Family Expense' => CoaCategory::TYPE_EXPENSE,
            'Transport Expense' => CoaCategory::TYPE_EXPENSE,
            'Meal Expense' => CoaCategory::TYPE_EXPENSE,
        ];

        foreach ($categories as $nama => $type) {
            CoaCategory::updateOrCreate(['nama' => $nama], ['type' => $type]);
        }

        $accounts = [
            ['kode' => '401', 'nama' => 'Gaji Karyawan', 'kategori' => 'Salary'],
            ['kode' => '402', 'nama' => 'Gaji Ketua MPR', 'kategori' => 'Salary'],
            ['kode' => '403', 'nama' => 'Profit Trading', 'kategori' => 'Other Income'],
            ['kode' => '601', 'nama' => 'Biaya Sekolah', 'kategori' => 'Family Expense'],
            ['kode' => '602', 'nama' => 'Bensin', 'kategori' => 'Transport Expense'],
            ['kode' => '603', 'nama' => 'Parkir', 'kategori' => 'Transport Expense'],
            ['kode' => '604', 'nama' => 'Makan Siang', 'kategori' => 'Meal Expense'],
            ['kode' => '605', 'nama' => 'Makanan Pokok Bulanan', 'kategori' => 'Meal Expense'],
        ];

        foreach ($accounts as $account) {
            $category = CoaCategory::where('nama', $account['kategori'])->firstOrFail();

            ChartOfAccount::updateOrCreate(
                ['kode' => $account['kode']],
                ['nama' => $account['nama'], 'coa_category_id' => $category->id]
            );
        }

        $transactions = [
            ['kode' => '401', 'tanggal' => '2022-01-01', 'description' => 'Gaji Di Persuhaan A', 'debit' => 0, 'credit' => 5000000],
            ['kode' => '402', 'tanggal' => '2022-01-02', 'description' => 'Gaji Ketum', 'debit' => 0, 'credit' => 7000000],
            ['kode' => '602', 'tanggal' => '2022-01-10', 'description' => 'Bensin Anak', 'debit' => 25000, 'credit' => 0],
            ['kode' => '403', 'tanggal' => '2022-01-15', 'description' => 'Profit trading saham Januari', 'debit' => 0, 'credit' => 5500000],
            ['kode' => '601', 'tanggal' => '2022-01-18', 'description' => 'Biaya sekolah Januari', 'debit' => 500000, 'credit' => 0],
            ['kode' => '602', 'tanggal' => '2022-01-20', 'description' => 'Bensin tambahan Januari', 'debit' => 175000, 'credit' => 0],
            ['kode' => '604', 'tanggal' => '2022-01-22', 'description' => 'Makan siang Januari', 'debit' => 150000, 'credit' => 0],
            ['kode' => '401', 'tanggal' => '2022-02-01', 'description' => 'Gaji Di Persuhaan A Februari', 'debit' => 0, 'credit' => 5000000],
            ['kode' => '402', 'tanggal' => '2022-02-02', 'description' => 'Gaji Ketum Februari', 'debit' => 0, 'credit' => 7000000],
            ['kode' => '403', 'tanggal' => '2022-02-10', 'description' => 'Profit trading saham Februari', 'debit' => 0, 'credit' => 6000000],
            ['kode' => '601', 'tanggal' => '2022-02-15', 'description' => 'Biaya sekolah Februari', 'debit' => 3500000, 'credit' => 0],
            ['kode' => '602', 'tanggal' => '2022-02-20', 'description' => 'Bensin Februari', 'debit' => 250000, 'credit' => 0],
            ['kode' => '604', 'tanggal' => '2022-02-22', 'description' => 'Makan siang Februari', 'debit' => 300000, 'credit' => 0],
            ['kode' => '401', 'tanggal' => '2022-03-01', 'description' => 'Gaji Di Persuhaan A Maret', 'debit' => 0, 'credit' => 5000000],
            ['kode' => '402', 'tanggal' => '2022-03-02', 'description' => 'Gaji Ketum Maret', 'debit' => 0, 'credit' => 7000000],
            ['kode' => '403', 'tanggal' => '2022-03-10', 'description' => 'Profit trading saham Maret', 'debit' => 0, 'credit' => 3500000],
            ['kode' => '601', 'tanggal' => '2022-03-15', 'description' => 'Biaya sekolah Maret', 'debit' => 4500000, 'credit' => 0],
            ['kode' => '602', 'tanggal' => '2022-03-20', 'description' => 'Bensin Maret', 'debit' => 225000, 'credit' => 0],
            ['kode' => '604', 'tanggal' => '2022-03-22', 'description' => 'Makan siang Maret', 'debit' => 175000, 'credit' => 0],
        ];

        foreach ($transactions as $transaction) {
            $account = ChartOfAccount::where('kode', $transaction['kode'])->firstOrFail();

            Transaction::firstOrCreate(
                [
                    'chart_of_account_id' => $account->id,
                    'tanggal' => $transaction['tanggal'],
                    'description' => $transaction['description'],
                ],
                [
                    'debit' => $transaction['debit'],
                    'credit' => $transaction['credit'],
                ]
            );
        }
    }
}
