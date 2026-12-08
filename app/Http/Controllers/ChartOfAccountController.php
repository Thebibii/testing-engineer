<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChartOfAccountRequest;
use App\Models\ChartOfAccount;
use App\Models\CoaCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChartOfAccountController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.accounting.coas.index', [
            'title' => 'Chart of Account',
            'coas' => ChartOfAccount::query()
                ->with('category')
                ->withCount('transactions')
                ->search($request->query('q'))
                ->when($request->query('kategori'), fn ($query, $categoryId) => $query->where('coa_category_id', $categoryId))
                ->orderBy('kode')
                ->paginate(10)
                ->withQueryString(),
            'search' => (string) $request->query('q'),
            'categoryFilter' => (string) $request->query('kategori'),
            'categories' => CoaCategory::query()->orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.accounting.coas.create', [
            'title' => 'Tambah Chart of Account',
            'categories' => CoaCategory::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(ChartOfAccountRequest $request): RedirectResponse
    {
        ChartOfAccount::create($request->validated());

        return redirect()
            ->route('coas.index')
            ->with('status', 'COA berhasil ditambahkan.');
    }

    public function edit(ChartOfAccount $coa): View
    {
        return view('pages.accounting.coas.edit', [
            'title' => 'Ubah Chart of Account',
            'coa' => $coa->loadCount('transactions'),
            'categories' => CoaCategory::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(ChartOfAccountRequest $request, ChartOfAccount $coa): RedirectResponse
    {
        $coa->update($request->validated());

        return redirect()
            ->route('coas.index')
            ->with('status', 'COA berhasil diperbarui.');
    }

    public function destroy(ChartOfAccount $coa): RedirectResponse
    {
        $usedBy = $coa->transactions()->count();

        if ($usedBy > 0) {
            return redirect()
                ->route('coas.index')
                ->with('error', "COA tidak bisa dihapus karena masih dipakai oleh {$usedBy} transaksi.");
        }

        $coa->delete();

        return redirect()
            ->route('coas.index')
            ->with('status', 'COA berhasil dihapus.');
    }
}
