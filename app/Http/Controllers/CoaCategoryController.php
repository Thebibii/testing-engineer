<?php

namespace App\Http\Controllers;

use App\Http\Requests\CoaCategoryRequest;
use App\Models\CoaCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoaCategoryController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.accounting.categories.index', [
            'title' => 'Kategori COA',
            'categories' => CoaCategory::query()
                ->withCount('chartOfAccounts')
                ->search($request->query('q'))
                ->orderBy('nama')
                ->paginate(10)
                ->withQueryString(),
            'search' => (string) $request->query('q'),
        ]);
    }

    public function create(): View
    {
        return view('pages.accounting.categories.create', ['title' => 'Tambah Kategori COA']);
    }

    public function store(CoaCategoryRequest $request): RedirectResponse
    {
        CoaCategory::create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(CoaCategory $category): View
    {
        return view('pages.accounting.categories.edit', [
            'title' => 'Ubah Kategori COA',
            'category' => $category->loadCount('chartOfAccounts'),
            'typeLocked' => $category->transactions()->exists(),
        ]);
    }

    public function update(CoaCategoryRequest $request, CoaCategory $category): RedirectResponse
    {
        $data = $request->validated();

        if ($data['type'] !== $category->type && $category->transactions()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Tipe kategori tidak bisa diubah karena sudah memiliki transaksi.');
        }

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(CoaCategory $category): RedirectResponse
    {
        $usedBy = $category->chartOfAccounts()->count();

        if ($usedBy > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Kategori tidak bisa dihapus karena masih dipakai oleh {$usedBy} COA.");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('status', 'Kategori berhasil dihapus.');
    }
}
