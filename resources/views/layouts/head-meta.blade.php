@php
    $pageMeta = config('page-meta.' . str_replace('.', '\.', '/' . trim(request()->path(), '/')));
    $metaTitle = $pageMeta['title'] ?? (($title ?? 'Dashboard') . ' | ' . config('app.name'));
    $metaDescription = $pageMeta['description'] ?? 'Aplikasi akuntansi untuk mencatat transaksi dan menyusun laporan laba rugi.';
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
