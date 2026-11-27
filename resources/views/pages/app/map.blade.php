<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($types = \App\Support\CwData::spaceTypesOrder())
    @php($tileMeta = [
        'livre' => 'border-success-300 bg-success-50 text-success-700 hover:border-success-500 dark:border-success-500/40 dark:bg-success-500/10 dark:text-success-400',
        'ocupado' => 'border-error-300 bg-error-50 text-error-700 hover:border-error-500 dark:border-error-500/40 dark:bg-error-500/10 dark:text-error-400',
        'reservado' => 'border-brand-300 bg-brand-50 text-brand-700 hover:border-brand-500 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-400',
        'manutencao' => 'border-gray-300 bg-gray-100 text-gray-500 hover:border-gray-400 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400',
    ])
    @php($legend = [['status' => 'livre', 'dot' => 'bg-success-500'], ['status' => 'ocupado', 'dot' => 'bg-error-500'], ['status' => 'reservado', 'dot' => 'bg-brand-500'], ['status' => 'manutencao', 'dot' => 'bg-gray-400']])

    <div x-data="spaceMap()">
        <x-app.page-header title="map.title" subtitle="map.subtitle">
            <x-slot:action>
                <select x-model="typeFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="all" x-text="$t('map.allTypes')"></option>
                    @foreach ($types as $tp)
                        <option value="{{ $tp }}" x-text="$t('spaceTypes.{{ $tp }}')"></option>
                    @endforeach
                </select>
            </x-slot:action>
        </x-app.page-header>

        {{-- Legend --}}
        <div class="surface-card mb-5 rounded-xl border p-4">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                @foreach ($legend as $l)
                    <div class="flex items-center gap-2 text-sm">
                        <span class="h-2.5 w-2.5 rounded-full {{ $l['dot'] }}"></span>
                        <span class="text-body" x-text="$t('spaceStatuses.{{ $l['status'] }}')"></span>
                        <span class="font-semibold text-heading" x-text="counts['{{ $l['status'] }}'] ?? 0"></span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Floors --}}
        <div class="space-y-6">
            <template x-for="[floor, list] in floors" :key="floor">
                <section class="surface-card rounded-2xl border p-5">
                    <div class="mb-4 flex items-center gap-2">
                        <x-icon name="building" :size="18" class="text-brand-500" />
                        <h3 class="text-base font-semibold text-heading" x-text="floor"></h3>
                        <span class="text-xs text-muted" x-text="'· ' + $t('map.spacesCount', { count: list.length })"></span>
                    </div>
                    <div class="grid grid-cols-4 gap-3 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10">
                        <template x-for="space in list" :key="space.id">
                            <button type="button" @click="selected = { ...space }"
                                class="flex aspect-square flex-col items-center justify-center rounded-xl border p-1 text-center transition"
                                :class="tileClass(space.status)" :title="space.name">
                                <span class="text-[10px] font-semibold leading-tight" x-text="tileLabel(space)"></span>
                            </button>
                        </template>
                    </div>
                </section>
            </template>
        </div>

        {{-- Action modal --}}
        <div x-show="selected !== null" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="selected = null" @keydown.escape.window="selected = null">
            <div class="surface-card w-full max-w-sm rounded-2xl border shadow-theme-xl" x-show="selected" x-transition>
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-heading" x-text="selected?.name"></h3>
                        <p class="text-xs text-muted" x-text="selected ? $t('spaceTypes.' + selected.type) : ''"></p>
                    </div>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="space-y-4 px-5 py-5" x-show="selected">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted" x-text="$t('map.currentStatus')"></span>
                        <template x-if="selected"><x-cw.space-badge status="selected.status" /></template>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted" x-text="$t('spaces.capacity')"></span>
                        <span class="font-medium text-heading" x-text="selected?.capacity"></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted" x-text="$t('common.price')"></span>
                        <span class="font-medium text-heading" x-text="selected ? $currency(selected.price) + '/' + $t('priceUnits.' + selected.priceUnit) : ''"></span>
                    </div>

                    <div class="grid grid-cols-1 gap-2 pt-2">
                        <button type="button" :disabled="selected?.status === 'reservado'" @click="act('reservado', 'map.reservedToast')"
                            class="focus-ring inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                            <x-icon name="calendar" :size="16" /> <span x-text="$t('map.actionReserve')"></span>
                        </button>
                        <button type="button" :disabled="selected?.status === 'ocupado'" @click="act('ocupado', 'map.checkedInToast')"
                            class="focus-ring inline-flex items-center justify-center gap-2 rounded-lg bg-success-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-success-600 disabled:opacity-40">
                            <x-icon name="check-circle" :size="16" /> <span x-text="$t('map.actionCheckIn')"></span>
                        </button>
                        <button type="button" :disabled="selected?.status === 'livre'" @click="act('livre', 'map.releasedToast')"
                            class="focus-ring inline-flex items-center justify-center gap-2 rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800 disabled:opacity-40">
                            <x-icon name="logout" :size="16" /> <span x-text="$t('map.actionRelease')"></span>
                        </button>
                        <button type="button" @click="act('manutencao', 'map.maintenanceToast')"
                            class="focus-ring inline-flex items-center justify-center gap-2 rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-muted transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="settings" :size="16" /> <span x-text="$t('map.actionMaintenance')"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const CW_TILE = @json($tileMeta);
            function spaceMap() {
                const store = () => Alpine.store('space');
                const H = window.cwHelpers;
                return {
                    typeFilter: 'all',
                    selected: null,
                    get counts() { return H.statusCounts(store().spaces); },
                    get floors() {
                        const visible = H.spacesByType(store().spaces, this.typeFilter);
                        const map = new Map();
                        for (const s of visible) {
                            if (map.has(s.floor)) map.get(s.floor).push(s);
                            else map.set(s.floor, [s]);
                        }
                        return [...map.entries()];
                    },
                    tileClass(status) { return CW_TILE[status] || ''; },
                    tileLabel(space) {
                        // Last token of the name (number) for compact tile display.
                        const parts = space.name.split(' ');
                        return parts[parts.length - 1];
                    },
                    act(status, messageKey) {
                        if (!this.selected) return;
                        store().setSpaceStatus(this.selected.id, status);
                        Alpine.store('ui').notifySuccess(window.I18n.t(messageKey, { name: this.selected.name }));
                        this.selected = { ...this.selected, status };
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
