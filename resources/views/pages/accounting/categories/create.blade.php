@extends('layouts.app')

@section('content')
    <x-main.accounting.page-header title="Tambah Kategori" />

    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
            <p class="mb-5 text-sm text-gray-500 dark:text-gray-400">Kategori menentukan apakah sebuah akun termasuk pendapatan atau beban.</p>
            <x-main.accounting.category-form />
        </div>
    </div>
@endsection
