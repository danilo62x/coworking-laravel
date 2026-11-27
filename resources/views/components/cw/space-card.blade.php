@props(['info'])
@php($amenityIcon = [
    'wifi' => 'wifi', 'coffee' => 'coffee', 'power' => 'zap', 'lounge' => 'armchair',
    'locker' => 'key', 'monitor' => 'monitor', 'tv' => 'tv', 'whiteboard' => 'edit',
    'video' => 'video', 'ac' => 'activity', 'phoneBooth' => 'phone', 'projector' => 'maximize',
    'sound' => 'volume', 'stage' => 'building', 'catering' => 'coffee',
])
{{-- Gallery card for a space type on the public /espacos grid. Mirrors coworking/react SpaceCard. --}}
<a href="{{ route('space.detail', $info['slug']) }}"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-lg" x-data>
    <div class="relative aspect-[4/3] overflow-hidden">
        <img src="{{ $info['photos'][0] }}" :alt="$t('spaceTypes.{{ $info['type'] }}')" loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-heading backdrop-blur dark:bg-gray-900/80">
            {{ $info['count'] }} <span x-text="$t('spaces.unitsLabel')"></span>
        </span>
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-semibold text-heading" x-text="$t('spaceTypes.{{ $info['type'] }}')"></h3>
        <p class="mt-1 flex items-center gap-1.5 text-sm text-muted">
            <x-icon name="users" :size="15" />
            <span x-text="{{ $info['capacity'] }} === 1 ? $t('spaces.oneSeat') : $t('spaces.seats', { count: {{ $info['capacity'] }} })"></span>
        </p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach (array_slice($info['amenities'], 0, 4) as $a)
                <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                    <x-icon name="{{ $amenityIcon[$a] ?? 'check' }}" :size="11" /> <span x-text="$t('amenities.{{ $a }}')"></span>
                </span>
            @endforeach
        </div>
        <div class="mt-auto flex items-end justify-between pt-5">
            <div>
                <span class="text-xs text-muted" x-text="$t('common.from')"></span>
                <p class="text-xl font-bold text-heading">
                    <span x-text="$currency({{ $info['price'] }})"></span><span class="text-sm font-normal text-muted">/<span x-text="$t('priceUnits.{{ $info['priceUnit'] }}')"></span></span>
                </p>
            </div>
            <span class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 transition group-hover:gap-2 dark:text-brand-400">
                <span x-text="$t('spaces.viewSpace')"></span> <x-icon name="arrow-right" :size="16" />
            </span>
        </div>
    </div>
</a>
