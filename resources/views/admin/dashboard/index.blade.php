@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Good evening, ' . (auth()->user()->name ?? 'Chef') . '.')
@section('page-subheading', 'Here\'s how Downtown Bistro is running tonight.')

@section('content')
    {{-- Stat cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Revenue today', 'value' => '$4,286', 'delta' => '+12.4%', 'tone' => 'sage'],
            ['label' => 'Orders today', 'value' => '186', 'delta' => '+6.1%', 'tone' => 'sage'],
            ['label' => 'Avg. order value', 'value' => '$23.05', 'delta' => '-2.3%', 'tone' => 'paprika'],
            ['label' => 'Tables occupied', 'value' => '9 / 14', 'delta' => '64%', 'tone' => 'turmeric'],
        ] as $stat)
            <div class="rounded-xl border border-ink-100 bg-white p-4 shadow-card">
                <p class="text-xs font-medium text-ink-300">{{ $stat['label'] }}</p>
                <div class="mt-1.5 flex items-end justify-between">
                    <span class="font-display text-2xl font-semibold text-ink-800">{{ $stat['value'] }}</span>
                    <span class="rounded-full bg-{{ $stat['tone'] }}-50 px-2 py-0.5 text-xs font-semibold text-{{ $stat['tone'] }}-600">{{ $stat['delta'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        {{-- Live orders --}}
        <div class="rounded-xl border border-ink-100 bg-white shadow-card lg:col-span-2">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-800">Live orders</h2>
                <a href="#" class="text-sm font-medium text-turmeric-600 hover:underline">View all</a>
            </div>
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs uppercase tracking-wide text-ink-300">
                            <th class="px-5 py-2.5 font-medium">Ticket</th>
                            <th class="px-5 py-2.5 font-medium">Table</th>
                            <th class="px-5 py-2.5 font-medium">Items</th>
                            <th class="px-5 py-2.5 font-medium">Status</th>
                            <th class="px-5 py-2.5 text-right font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-50">
                        @foreach ([
                            ['#8231', 'Table 4', '2× Margherita, 1× Tiramisu', 'Preparing', '$41.50', 'turmeric'],
                            ['#8232', 'Table 9', '1× Carbonara, 2× Aperol Spritz', 'Ready', '$36.00', 'sage'],
                            ['#8233', 'Takeout', '3× Arancini, 1× Caesar', 'Preparing', '$28.75', 'turmeric'],
                            ['#8234', 'Table 12', '1× Osso Buco', 'Fired', '$34.00', 'paprika'],
                        ] as [$ticket, $table, $items, $status, $total, $tone])
                            <tr class="hover:bg-ink-50/60">
                                <td class="px-5 py-3 font-mono text-xs text-ink-500">{{ $ticket }}</td>
                                <td class="px-5 py-3 text-ink-700">{{ $table }}</td>
                                <td class="px-5 py-3 text-ink-500">{{ $items }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-{{ $tone }}-50 px-2.5 py-1 text-xs font-medium text-{{ $tone }}-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-{{ $tone }}-500"></span>
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-medium text-ink-700">{{ $total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top menu items --}}
        <div class="rounded-xl border border-ink-100 bg-white shadow-card">
            <div class="border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-800">Top items today</h2>
            </div>
            <ul class="divide-y divide-ink-50">
                @foreach ([
                    ['Margherita Pizza', '42 sold', 68],
                    ['Spaghetti Carbonara', '31 sold', 51],
                    ['Tiramisu', '27 sold', 44],
                    ['Aperol Spritz', '23 sold', 38],
                ] as [$name, $sold, $pct])
                    <li class="px-5 py-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink-700">{{ $name }}</span>
                            <span class="text-ink-300">{{ $sold }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-ink-50">
                            <div class="h-full rounded-full bg-turmeric" style="width: {{ $pct }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
