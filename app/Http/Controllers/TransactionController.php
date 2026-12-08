<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\ChartOfAccount;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $base = Transaction::query()
            ->search($request->query('q'))
            ->forCoa($request->query('coa'))
            ->betweenPeriod($request->query('start'), $request->query('end'));

        $summary = (clone $base)
            ->selectRaw('COALESCE(SUM(debit), 0) as total_debit, COALESCE(SUM(credit), 0) as total_credit, COUNT(*) as total_rows')
            ->first();

        return view('pages.accounting.transactions.index', [
            'title' => 'Transaksi',
            'transactions' => (clone $base)
                ->with('chartOfAccount.category')
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
            'accounts' => $this->accountOptions(),
            'summary' => $summary,
            'filters' => [
                'q' => (string) $request->query('q'),
                'coa' => (string) $request->query('coa'),
                'start' => (string) $request->query('start'),
                'end' => (string) $request->query('end'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('pages.accounting.transactions.create', [
            'title' => 'Tambah Transaksi',
            'accounts' => $this->accountOptions(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        Transaction::create($request->validated());

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil disimpan.');
    }

    public function edit(Transaction $transaction): View
    {
        return view('pages.accounting.transactions.edit', [
            'title' => 'Ubah Transaksi',
            'transaction' => $transaction,
            'accounts' => $this->accountOptions(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->validated());

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaksi berhasil dihapus.');
    }

    private function accountOptions()
    {
        return ChartOfAccount::query()
            ->with('category')
            ->orderBy('kode')
            ->get();
    }
}
