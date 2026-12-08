@extends('layouts.fullscreen-layout')

@section('content')
    <div class="flex min-h-screen items-center justify-center bg-gray-50 px-4 py-10 dark:bg-gray-900">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <span class="mx-auto mb-4 flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-svg.bar-chart class="size-6" />
                </span>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    Masuk ke Aplikasi Akuntansi
                </h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Gunakan email dan kata sandi akun Anda untuk melanjutkan.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-sm sm:p-8 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <x-main.accounting.form-errors :fields="['email', 'password']" />

                    <x-ui.field data-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                        <x-ui.label for="email">Email</x-ui.label>
                        <x-ui.input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
                        @error('email')
                            <x-ui.field.error>{{ $message }}</x-ui.field.error>
                        @enderror
                    </x-ui.field>

                    <x-ui.field data-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                        <x-ui.label for="password">Kata sandi</x-ui.label>
                        <x-ui.input id="password" name="password" type="password" required autocomplete="current-password"
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" />
                        @error('password')
                            <x-ui.field.error>{{ $message }}</x-ui.field.error>
                        @enderror
                    </x-ui.field>

                    <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <input type="checkbox" name="remember" value="1"
                            class="size-4 rounded border-gray-300 text-brand-500 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900">
                        Ingat saya
                    </label>

                    <x-ui.button type="submit" class="w-full">
                        Masuk
                    </x-ui.button>
                </form>

                <div class="mt-6 rounded-xl bg-gray-50 px-4 py-3 text-center text-xs text-gray-500 dark:bg-white/5 dark:text-gray-400">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Akun demo:</span>
                    admin@example.com / password
                </div>
            </div>
        </div>
    </div>
@endsection
