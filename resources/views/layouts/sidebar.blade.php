@php
    use App\Helpers\MenuHelper;

    $items = MenuHelper::getItems();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 start-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out max-xl:duration-200 max-xl:w-[290px] z-50 max-xl:z-101 ltr:border-r rtl:border-l border-gray-200 w-[90px] [.sidebar-expanded_&]:min-w-[290px]"
    x-data="{
        isActive(path) {
            if (path === '/') {
                return window.location.pathname === '/';
            }

            return window.location.pathname === path || window.location.pathname.startsWith(path + '/');
        }
    }"
    :class="{
        'translate-x-0': $store.sidebar.isMobileOpen,
        'max-xl:-translate-x-full max-xl:rtl:translate-x-full': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    <!-- Brand -->
    <div class="py-8 flex items-center"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'justify-center' : 'justify-start'">
        <a href="/" class="flex items-center gap-2 text-gray-900 dark:text-white">
            <span
                class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-base font-semibold text-white">A</span>
            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                class="text-lg font-semibold tracking-tight">Akuntansi</span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <ul class="flex flex-col gap-1">
            @foreach ($items as $item)
                <li>
                    <a href="{{ $item['path'] }}" class="menu-item group"
                        :class="[
                            isActive('{{ $item['path'] }}') ? 'menu-item-active' : 'menu-item-inactive',
                            (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                            'xl:justify-center' : 'justify-start'
                        ]">

                        <!-- Icon -->
                        <span
                            :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                            {!! MenuHelper::getIconSvg($item['icon']) !!}
                        </span>

                        <!-- Text -->
                        <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                            class="menu-item-text">{{ $item['name'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>
