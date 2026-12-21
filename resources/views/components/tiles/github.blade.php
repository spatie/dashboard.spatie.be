<x-dashboard-tile :position="$position" refresh-interval="60">
    <div class="grid grid-cols-2 items-center h-full text-center">
        <div>
            <p class="text-sm uppercase tracking-wide text-dimmed">Open PRs</p>
            <p class="mt-1 text-5xl font-bold tabular-nums text-default">{{ $pullRequests === null ? '—' : number_format($pullRequests) }}</p>
        </div>
        <div>
            <p class="text-sm uppercase tracking-wide text-dimmed">Open issues</p>
            <p class="mt-1 text-5xl font-bold tabular-nums text-default">{{ $issues === null ? '—' : number_format($issues) }}</p>
        </div>
    </div>
</x-dashboard-tile>
