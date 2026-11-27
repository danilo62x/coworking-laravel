{{-- Space-map status legend with live counts. Mirrors coworking/react StatusLegend. --}}
<div class="flex flex-wrap items-center gap-x-5 gap-y-2" x-data>
    @php($legend = [
        ['status' => 'livre', 'dot' => 'bg-success-500'],
        ['status' => 'ocupado', 'dot' => 'bg-error-500'],
        ['status' => 'reservado', 'dot' => 'bg-brand-500'],
        ['status' => 'manutencao', 'dot' => 'bg-gray-400'],
    ])
    @foreach ($legend as $l)
        <div class="flex items-center gap-2 text-sm">
            <span class="h-2.5 w-2.5 rounded-full {{ $l['dot'] }}"></span>
            <span class="text-body" x-text="$t('spaceStatuses.{{ $l['status'] }}')"></span>
            <span class="font-semibold text-heading" x-text="counts['{{ $l['status'] }}'] ?? 0"></span>
        </div>
    @endforeach
</div>
