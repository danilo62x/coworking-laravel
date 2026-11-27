<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($types = \App\Support\CwData::spaceTypesOrder())
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ filter: 'all' }">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('spaces.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('spaces.subtitle')"></p>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <button type="button" @click="filter = 'all'"
                class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-medium transition"
                :class="filter === 'all' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                <x-icon name="grid" :size="15" /> <span x-text="$t('common.all')"></span>
            </button>
            @foreach ($types as $tp)
                <button type="button" @click="filter = '{{ $tp }}'"
                    class="rounded-full px-4 py-2 text-sm font-medium transition"
                    :class="filter === '{{ $tp }}' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('spaceTypes.{{ $tp }}')"></button>
            @endforeach
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($spaceTypes as $info)
                <div x-show="filter === 'all' || filter === '{{ $info['type'] }}'">
                    <x-cw.space-card :info="$info" />
                </div>
            @endforeach
        </div>
    </div>
</x-layout.marketing>
