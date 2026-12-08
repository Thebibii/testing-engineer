<header
    class="sticky top-0 z-50 flex w-full shrink-0 border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900"
    x-data="{ isApplicationMenuOpen: false }">
    <div class="flex grow flex-col items-center justify-between xl:flex-row xl:px-6">
        <!-- Left side content -->
        <div
            class="flex w-full items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 xl:py-4 dark:border-gray-800">

            <!-- Desktop sidebar toggle (xl and up) -->
            <x-ui.button variant="outline" size="icon"
                class="hidden text-gray-500 xl:inline-flex lg:size-11 dark:text-gray-400"
                aria-label="Buka atau tutup sidebar" @click.stop="$store.sidebar.toggleExpanded()">
                <x-svg.menu-two class="size-auto! rtl:-scale-x-100" />
            </x-ui.button>

            <!-- Mobile sidebar toggle (below xl) -->
            <x-ui.button variant="outline" size="icon"
                class="text-gray-500 xl:hidden lg:size-11 dark:text-gray-400" aria-label="Buka atau tutup sidebar"
                @click.stop="$store.sidebar.toggleMobileOpen()">
                <x-svg.x x-show="$store.sidebar.isMobileOpen" class="size-6" />
                <x-svg.menu-two x-show="!$store.sidebar.isMobileOpen" class="size-auto! rtl:-scale-x-100" />
            </x-ui.button>

            <!-- Brand (mobile only) -->
            <a href="/" class="xl:hidden">
                <span class="text-lg font-semibold tracking-tight text-gray-900 dark:text-white">Akuntansi</span>
            </a>

            <!-- Application menu toggle (mobile only) -->
            <x-ui.button variant="ghost" size="icon" aria-label="Menu aplikasi"
                class="text-gray-700 xl:hidden dark:text-gray-400" @click="isApplicationMenuOpen = !isApplicationMenuOpen">
                <x-svg.horizontal-dots />
            </x-ui.button>
        </div>

        <!-- Right side content -->
        <div :class="isApplicationMenuOpen ? 'flex' : 'hidden'"
            class="w-full items-center justify-between gap-4 px-5 py-4 shadow-theme-md xl:flex xl:justify-end xl:px-0 xl:shadow-none">
            <div class="2xsm:gap-3 flex items-center gap-2">
                <!-- Theme toggler -->
                <x-ui.button variant="outline" size="icon-lg" class="relative" aria-label="Ubah tema"
                    @click="$store.theme.toggle()">
                    <x-svg.sun x-show="$store.theme.resolvedTheme === 'dark'" />
                    <x-svg.moon x-show="$store.theme.resolvedTheme !== 'dark'" />
                </x-ui.button>
            </div>

            <x-header.user-dropdown />
        </div>
    </div>
</header>
