@extends('layouts.app')

@section('content')
    <x-main.accounting.page-header title="Ubah COA" />

    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
            <x-main.accounting.coa-form :coa="$coa" :categories="$categories" />
        </div>
    </div>
@endsection
