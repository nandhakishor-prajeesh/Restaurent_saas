<footer class="flex-shrink-0 border-t border-ink-100 px-4 py-4 sm:px-6 lg:px-8">
    <div class="flex flex-col items-center justify-between gap-2 text-xs text-ink-300 sm:flex-row">
        <p>&copy; {{ now()->year }} {{ config('app.name', 'Tavola') }}. All rights reserved.</p>
        <div class="flex items-center gap-4">
            <span class="font-mono">v{{ config('app.version', '1.0.0') }}</span>
            <a href="#" class="hover:text-ink-500">Help Center</a>
            <a href="#" class="hover:text-ink-500">Status</a>
            <a href="#" class="hover:text-ink-500">Contact support</a>
        </div>
    </div>
</footer>
