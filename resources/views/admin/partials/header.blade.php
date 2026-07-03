
<header class="sticky top-0 z-20 flex h-16 flex-shrink-0 items-center gap-3 border-b border-ink-100 bg-cream-50/90 px-4 backdrop-blur sm:px-6 lg:px-8">

    {{-- Mobile menu trigger --}}
    <button
        @click="mobileDrawer = true"
        class="rounded-md p-2 text-ink-500 hover:bg-ink-100 lg:hidden"
        aria-label="Open navigation"
    >
        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 5h14a1 1 0 100-2H3a1 1 0 000 2zm0 6h14a1 1 0 100-2H3a1 1 0 000 2zm0 6h14a1 1 0 100-2H3a1 1 0 000 2z" clip-rule="evenodd"/></svg>
    </button>

    {{-- Global search --}}
    <div class="min-w-0 flex-1">
        <label for="global-search" class="sr-only">Search orders, menu items, customers…</label>
        <div class="relative max-w-md">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-300" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="9" r="6"/><path d="M17 17l-3.5-3.5" stroke-linecap="round"/></svg>
            <input
                id="global-search"
                type="text"
                placeholder="Search orders, menu items, customers…"
                class="w-full rounded-lg border border-ink-100 bg-white py-2 pl-9 pr-3 text-sm text-ink-700 placeholder:text-ink-300 focus:border-turmeric focus:outline-none focus:ring-2 focus:ring-turmeric/20"
            >
        </div>
    </div>

    <div class="flex flex-shrink-0 items-center gap-2 sm:gap-3">

        {{-- Live kitchen clock — small nod to service hours, uses the mono face --}}
        <div class="hidden items-center gap-1.5 rounded-full border border-ink-100 bg-white px-3 py-1.5 text-xs text-ink-400 md:flex">
            <span class="h-1.5 w-1.5 rounded-full bg-sage-500"></span>
            <span>Open</span>
            <span class="font-mono text-ink-500" x-data="{ time: '' }" x-init="
                const tick = () => time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
                tick(); setInterval(tick, 1000 * 30);
            " x-text="time"></span>
        </div>

        {{-- Quick action --}}
        <a href="#" class="hidden items-center gap-1.5 rounded-lg bg-ink-800 px-3 py-2 text-sm font-medium text-cream hover:bg-ink-700 sm:inline-flex">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"/></svg>
            New order
        </a>

        {{-- Notifications --}}
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                @click.outside="open = false"
                class="relative rounded-full p-2 text-ink-400 hover:bg-ink-100"
                aria-label="Notifications"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 01-3.4 0"/></svg>
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-paprika-500 ring-2 ring-cream-50"></span>
            </button>
            <div
                x-show="open" x-cloak x-transition
                class="absolute right-0 z-50 mt-2 w-80 rounded-xl border border-ink-100 bg-white p-2 shadow-pop"
            >
                <div class="flex items-center justify-between px-2 py-1.5">
                    <span class="text-sm font-semibold text-ink-700">Notifications</span>
                    <a href="#" class="text-xs font-medium text-turmeric-600 hover:underline">Mark all read</a>
                </div>
                <div class="scroll-thin max-h-72 space-y-0.5 overflow-y-auto">
                    @foreach ([
                        ['Table 12 requested the check', '2 min ago', 'paprika'],
                        ['Low stock: San Marzano tomatoes', '18 min ago', 'turmeric'],
                        ['New 5-star review from Priya K.', '1 hr ago', 'sage'],
                    ] as [$text, $time, $tone])
                        <a href="#" class="flex items-start gap-2.5 rounded-lg px-2 py-2 hover:bg-ink-50">
                            <span class="mt-1.5 h-1.5 w-1.5 flex-shrink-0 rounded-full bg-{{ $tone }}-500"></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm text-ink-700">{{ $text }}</span>
                                <span class="block text-xs text-ink-300">{{ $time }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
                <a href="#" class="mt-1 block rounded-lg px-2 py-2 text-center text-xs font-medium text-ink-400 hover:bg-ink-50">
                    View all notifications
                </a>
            </div>
        </div>

        <div class="hidden h-8 w-px bg-ink-100 sm:block"></div>

        {{-- Profile --}}
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                @click.outside="open = false"
                class="flex items-center gap-2 rounded-lg py-1 pl-1 pr-2 hover:bg-ink-100"
            >
                <img
                    src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode(auth()->user()->name ?? 'Admin User') }}&backgroundColor=1E1812&textColor=F7F4EE"
                    alt=""
                    class="h-8 w-8 rounded-full"
                >
                <span class="hidden text-left sm:block">
                    <span class="block text-sm font-medium leading-tight text-ink-700">{{ auth()->user()->name ?? 'Admin User' }}</span>
                    <span class="block text-xs leading-tight text-ink-300">{{ auth()->user()->role ?? 'Owner' }}</span>
                </span>
                <svg class="hidden h-4 w-4 text-ink-300 sm:block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.2 7.5a1 1 0 011.4 0L10 10.9l3.4-3.4a1 1 0 111.4 1.4l-4.1 4.1a1 1 0 01-1.4 0L5.2 8.9a1 1 0 010-1.4z" clip-rule="evenodd"/></svg>
            </button>
            <div
                x-show="open" x-cloak x-transition
                class="absolute right-0 z-50 mt-2 w-56 rounded-xl border border-ink-100 bg-white p-1.5 shadow-pop"
            >
                <a href="#" class="block rounded-lg px-3 py-2 text-sm text-ink-600 hover:bg-ink-50">Your profile</a>
                <a href="#" class="block rounded-lg px-3 py-2 text-sm text-ink-600 hover:bg-ink-50">Restaurant settings</a>
                <a href="#" class="block rounded-lg px-3 py-2 text-sm text-ink-600 hover:bg-ink-50">Billing &amp; plan</a>
                <div class="my-1 border-t border-ink-100"></div>
                <form method="POST" action="{{ Illuminate\Support\Facades\Route::has('logout') ? route('logout') : '#' }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-paprika-600 hover:bg-paprika-50">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
