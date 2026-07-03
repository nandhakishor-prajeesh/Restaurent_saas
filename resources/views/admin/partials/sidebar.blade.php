{{--
    Sidebar
    - Fixed on desktop, slides in as a drawer on mobile (mobileDrawer, set in app.blade.php)
    - Collapsible to an icon rail via sidebarCollapsed
    - Nav groups mirror the core jobs of a restaurant SaaS admin: running the floor,
      running the kitchen/menu, running the business
--}}
<aside
    x-cloak
    :class="{
        'w-72': !sidebarCollapsed,
        'w-20': sidebarCollapsed,
        'translate-x-0': mobileDrawer,
        '-translate-x-full lg:translate-x-0': !mobileDrawer,
    }"
    class="fixed inset-y-0 left-0 z-40 flex flex-col bg-ink-800 transition-all duration-200 lg:translate-x-0"
>
    {{-- Brand + collapse toggle --}}
    <div class="flex h-16 flex-shrink-0 items-center justify-between px-4">
        <a href="{{ route('admin.dashboard') ?? '#' }}" class="flex items-center gap-2.5 overflow-hidden">
            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-turmeric text-ink-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19h16"/><path d="M7 19V9a5 5 0 0110 0v10"/><path d="M9 9V5m3 4V4m3 5V5"/>
                </svg>
            </span>
            <span x-show="!sidebarCollapsed" x-transition.opacity class="font-display text-lg font-semibold tracking-tight text-cream">
                {{ config('app.name', 'Tavola') }}
            </span>
        </a>
        <button
            @click="sidebarCollapsed = !sidebarCollapsed"
            x-show="!sidebarCollapsed"
            class="hidden rounded-md p-1.5 text-ink-300 hover:bg-ink-700 hover:text-cream lg:block"
            aria-label="Collapse sidebar"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 15l-5-5 5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>

    {{-- Active location / branch switcher — core to multi-location restaurant SaaS --}}
    <div class="px-3 pb-3" x-show="!sidebarCollapsed" x-transition.opacity>
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                @click.outside="open = false"
                class="flex w-full items-center gap-2.5 rounded-lg border border-ink-600 bg-ink-700/60 px-3 py-2.5 text-left hover:bg-ink-700"
            >
                <span class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-md bg-sage-500/20 text-xs font-semibold text-sage-100">DT</span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium text-cream">Downtown Bistro</span>
                    <span class="block truncate text-xs text-ink-300">4 locations</span>
                </span>
                <svg class="h-4 w-4 flex-shrink-0 text-ink-300" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.2 7.5a1 1 0 011.4 0L10 10.9l3.4-3.4a1 1 0 111.4 1.4l-4.1 4.1a1 1 0 01-1.4 0L5.2 8.9a1 1 0 010-1.4z" clip-rule="evenodd"/></svg>
            </button>
            <div
                x-show="open" x-cloak x-transition
                class="absolute left-0 right-0 z-50 mt-1.5 rounded-lg border border-ink-600 bg-ink-700 p-1 shadow-pop"
            >
                @foreach ([['DT','Downtown Bistro','Open now'],['MP','Midtown Pizzeria','Open now'],['HB','Harbor Grill','Closed'],['UP','Uptown Cafe','Open now']] as [$initials, $name, $status])
                    <a href="#" class="flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm hover:bg-ink-600">
                        <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-md bg-ink-600 text-[10px] font-semibold text-ink-200">{{ $initials }}</span>
                        <span class="flex-1 truncate text-ink-100">{{ $name }}</span>
                        <span class="text-[11px] {{ $status === 'Open now' ? 'text-sage-100' : 'text-ink-400' }}">{{ $status }}</span>
                    </a>
                @endforeach
                <a href="#" class="mt-1 block rounded-md px-2.5 py-2 text-sm font-medium text-turmeric hover:bg-ink-600">
                    + Add a location
                </a>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="scroll-thin on-dark flex-1 overflow-y-auto px-3 pb-4">
        @php
            $groups = [
                'Overview' => [
                    ['icon' => 'grid', 'label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
                    ['icon' => 'bell', 'label' => 'Live Orders', 'route' => 'admin.orders.live', 'badge' => '12'],
                ],
                'Front of house' => [
                    ['icon' => 'receipt', 'label' => 'Orders', 'route' => 'admin.orders.index'],
                    ['icon' => 'table', 'label' => 'Tables & Reservations', 'route' => 'admin.reservations.index'],
                    ['icon' => 'users', 'label' => 'Customers', 'route' => 'admin.customers.index'],
                ],
                'Kitchen & menu' => [
                    ['icon' => 'book', 'label' => 'Menu Management', 'route' => 'admin.menu.index'],
                    ['icon' => 'layers', 'label' => 'Modifiers & Combos', 'route' => 'admin.modifiers.index'],
                    ['icon' => 'package', 'label' => 'Inventory', 'route' => 'admin.inventory.index'],
                ],
                'Business' => [
                    ['icon' => 'user-check', 'label' => 'Staff & Roles', 'route' => 'admin.staff.index'],
                    ['icon' => 'bar-chart', 'label' => 'Reports & Analytics', 'route' => 'admin.reports.index'],
                    ['icon' => 'credit-card', 'label' => 'Billing & Payouts', 'route' => 'admin.billing.index'],
                    ['icon' => 'settings', 'label' => 'Settings', 'route' => 'admin.settings.index'],
                ],
            ];

            $icons = [
                'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
                'bell' => '<path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 01-3.4 0"/>',
                'receipt' => '<path d="M4 3h16v18l-3-2-2 2-2-2-2 2-2-2-2 2-3-2V3z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
                'table' => '<rect x="3" y="10" width="18" height="3"/><path d="M5 13v7M19 13v7M9 6h6l-1 4h-4z"/>',
                'users' => '<circle cx="9" cy="8" r="3"/><path d="M2 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/><circle cx="17" cy="9" r="2.5"/><path d="M15.5 14c2.9.4 5.5 2.6 5.5 6"/>',
                'book' => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v15H6.5A2.5 2.5 0 004 20.5V5.5z"/><path d="M4 5.5v15"/>',
                'layers' => '<path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5M3 17.5l9 5 9-5"/>',
                'package' => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v9l9 5 9-5V8M12 13v9"/>',
                'user-check' => '<circle cx="9" cy="8" r="3"/><path d="M2 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/><path d="M16 11l2 2 4-4"/>',
                'bar-chart' => '<path d="M4 20V10M11 20V4M18 20v-7"/>',
                'credit-card' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
                'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1a2 2 0 11-2.9 2.9l-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.6V21a2 2 0 11-4 0v-.2a1.7 1.7 0 00-1-1.6 1.7 1.7 0 00-1.9.3l-.1.1a2 2 0 11-2.9-2.9l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.6-1H3a2 2 0 110-4h.2a1.7 1.7 0 001.6-1 1.7 1.7 0 00-.3-1.9l-.1-.1a2 2 0 112.9-2.9l.1.1a1.7 1.7 0 001.9.3H9a1.7 1.7 0 001-1.6V3a2 2 0 114 0v.2a1.7 1.7 0 001 1.6 1.7 1.7 0 001.9-.3l.1-.1a2 2 0 112.9 2.9l-.1.1a1.7 1.7 0 00-.3 1.9V9a1.7 1.7 0 001.6 1H21a2 2 0 110 4h-.2a1.7 1.7 0 00-1.6 1z"/>',
            ];
        @endphp

        @foreach ($groups as $groupLabel => $items)
            <div class="{{ !$loop->first ? 'nav-divider mt-3 pt-3' : '' }}">
                <p x-show="!sidebarCollapsed" class="mb-1.5 px-2.5 text-[11px] font-semibold uppercase tracking-wider text-ink-400">
                    {{ $groupLabel }}
                </p>
                <ul class="space-y-0.5">
                    @foreach ($items as $item)
                        @php $isActive = $item['active'] ?? (isset($item['route']) && request()->routeIs($item['route'])); @endphp
                        <li>
                            <a
                                href="{{ isset($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#' }}"
                                class="nav-link {{ $isActive ? 'is-active bg-ink-700 text-cream' : 'text-ink-200 hover:bg-ink-700/70 hover:text-cream' }} group flex items-center gap-3 rounded-lg px-2.5 py-2 text-sm font-medium transition-colors"
                            >
                                <span class="ticket-hole"></span>
                                <svg class="h-[18px] w-[18px] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $icons[$item['icon']] !!}
                                </svg>
                                <span x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                @if (!empty($item['badge']))
                                    <span x-show="!sidebarCollapsed" class="flex-shrink-0 rounded-full bg-paprika-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Plan badge / upgrade nudge --}}
    <div class="flex-shrink-0 border-t border-ink-700 p-3" x-show="!sidebarCollapsed" x-transition.opacity>
        <div class="rounded-lg bg-ink-700/60 p-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-cream">Growth plan</span>
                <span class="rounded-full bg-turmeric/20 px-2 py-0.5 text-[10px] font-semibold text-turmeric">Active</span>
            </div>
            <p class="mt-1 text-[11px] leading-relaxed text-ink-300">3 of 4 locations used. Add locations any time.</p>
            <a href="#" class="mt-2 inline-block text-[11px] font-semibold text-turmeric hover:underline">Manage subscription →</a>
        </div>
    </div>
</aside>
