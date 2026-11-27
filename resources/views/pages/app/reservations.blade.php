<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['confirmada', 'em-uso', 'concluida', 'cancelada'])
    <div x-data="reservationsAdmin()">
        <x-app.page-header title="reservations.title" subtitle="reservations.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('reservations.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        {{-- Filter bar --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-2xl border p-4 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input type="text" :placeholder="$t('reservations.searchPlaceholder')"
                    :value="$store.space.reservationFilters.query"
                    @input="$store.space.setReservationFilters({ query: $event.target.value }); page = 1"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select :value="$store.space.reservationFilters.spaceId"
                    @change="$store.space.setReservationFilters({ spaceId: $event.target.value }); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="all" x-text="$t('reservations.allSpaces')"></option>
                    <template x-for="s in $store.space.spaces" :key="s.id">
                        <option :value="s.id" x-text="s.name"></option>
                    </template>
                </select>
                <select :value="$store.space.reservationFilters.status"
                    @change="$store.space.setReservationFilters({ status: $event.target.value }); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="all" x-text="$t('reservations.allStatuses')"></option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" x-text="$t('reservationStatuses.{{ $s }}')"></option>
                    @endforeach
                </select>
                <button type="button" @click="clearFilters()"
                    class="flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="x" :size="14" /> <span x-text="$t('common.clear')"></span>
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('reservations.space')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reservations.member')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reservations.when')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reservations.value')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('reservations.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="r in paged.rows" :key="r.id">
                            <tr x-data="{ get space() { return $store.space.spaceById(r.spaceId); }, get member() { return $store.space.memberById(r.memberId); } }">
                                <td class="px-5 py-3 font-medium text-heading" x-text="space?.name"></td>
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-2">
                                        <img :src="member?.avatar" :alt="member?.name" class="h-7 w-7 rounded-full object-cover" />
                                        <span class="text-body" x-text="member?.name"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-body" x-text="$date(r.start) + ' · ' + $time(r.start) + '–' + $time(r.end)"></td>
                                <td class="px-5 py-3 text-body" x-text="$currency(r.value)"></td>
                                <td class="px-5 py-3"><x-cw.status-pill status="r.status" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="detail = r" :title="$t('common.viewDetails')"
                                            class="rounded-lg p-1.5 text-muted hover:bg-gray-100 dark:hover:bg-gray-800"><x-icon name="eye" :size="16" /></button>
                                        <button type="button" @click="openEdit(r)" :title="$t('common.edit')"
                                            class="rounded-lg p-1.5 text-muted hover:bg-gray-100 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="paged.rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            {{-- Pagination --}}
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="paged.total > 0">
                <span class="text-muted" x-text="$t('common.pageOf', { page: paged.page, count: paged.pageCount, total: paged.total })"></span>
                <div class="flex gap-1">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="paged.page <= 1"
                        class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                    <button type="button" @click="page = Math.min(paged.pageCount, page + 1)" :disabled="paged.page >= paged.pageCount"
                        class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.next')"></button>
                </div>
            </div>
        </div>

        {{-- Create/edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div class="surface-card w-full max-w-md rounded-2xl border shadow-theme-xl" x-show="modalOpen" x-transition>
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('reservations.edit') : $t('reservations.new')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="space-y-4 px-5 py-5">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('reservations.space')"></label>
                        <select x-model="form.spaceId" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            <option value="" x-text="$t('common.select')"></option>
                            <template x-for="s in $store.space.spaces" :key="s.id">
                                <option :value="s.id" x-text="s.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('reservations.member')"></label>
                        <select x-model="form.memberId" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            <option value="" x-text="$t('common.select')"></option>
                            <template x-for="m in $store.space.members" :key="m.id">
                                <option :value="m.id" x-text="m.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('reservations.start')"></label>
                            <input type="datetime-local" x-model="form.start" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('reservations.duration')"></label>
                            <input type="number" min="1" x-model.number="form.hours" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('reservations.status')"></label>
                        <select x-model="form.status" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" x-text="$t('reservationStatuses.{{ $s }}')"></option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <footer class="flex items-center justify-end gap-2 border-t border-themed px-5 py-4">
                    <button type="button" @click="modalOpen = false" class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="save()" class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </footer>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="detail !== null" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="detail = null">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="detail = null"></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl"
                x-show="detail" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-heading" x-text="detail ? $store.space.spaceById(detail.spaceId)?.name : ''"></h3>
                        <p class="text-xs text-muted" x-text="detail ? $date(detail.start) : ''"></p>
                    </div>
                    <button type="button" @click="detail = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="flex-1 overflow-y-auto px-5 py-5" x-show="detail" x-data="{ get member() { return detail ? $store.space.memberById(detail.memberId) : null; } }">
                    <div class="space-y-5 text-sm">
                        <div class="flex items-center gap-3">
                            <img :src="member?.avatar" :alt="member?.name" class="h-14 w-14 rounded-full object-cover" />
                            <div>
                                <p class="font-semibold text-heading" x-text="member?.name"></p>
                                <p class="text-muted" x-text="member?.company"></p>
                            </div>
                        </div>
                        <dl class="space-y-3">
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('reservations.when')"></dt><dd class="font-medium text-heading" x-text="detail ? $time(detail.start) + '–' + $time(detail.end) : ''"></dd></div>
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('reservations.status')"></dt><dd><template x-if="detail"><x-cw.status-pill status="detail.status" /></template></dd></div>
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('reservations.value')"></dt><dd class="font-semibold text-heading" x-text="detail ? $currency(detail.value) : ''"></dd></div>
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('reservations.checkInStatus')"></dt><dd class="font-medium text-heading" x-text="detail ? (detail.checkedIn ? $t('common.yes') : $t('common.no')) : ''"></dd></div>
                        </dl>
                    </div>
                </div>
                <footer class="border-t border-themed px-5 py-4" x-show="detail">
                    <div class="flex w-full items-center justify-between gap-2">
                        <template x-if="detail && !detail.checkedIn && detail.status !== 'cancelada' && detail.status !== 'concluida'">
                            <button type="button" @click="doCheckIn()"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-success-500 px-3 py-2 text-sm font-medium text-white transition hover:bg-success-600">
                                <x-icon name="check-circle" :size="16" /> <span x-text="$t('reservations.checkIn')"></span>
                            </button>
                        </template>
                        <template x-if="detail && detail.status !== 'cancelada'">
                            <button type="button" @click="doCancel()"
                                class="ml-auto inline-flex items-center gap-1.5 rounded-lg border border-themed px-3 py-2 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10"
                                x-text="$t('reservations.cancel')"></button>
                        </template>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function reservationsAdmin() {
                const store = () => Alpine.store('space');
                const H = window.cwHelpers;
                const toLocalInput = (iso) => {
                    const d = new Date(iso);
                    const pad = (n) => String(n).padStart(2, '0');
                    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
                };
                return {
                    page: 1,
                    modalOpen: false,
                    editing: null,
                    detail: null,
                    form: { spaceId: '', memberId: '', start: '', hours: 2, status: 'confirmada' },

                    get filtered() {
                        const s = store();
                        return H.filterReservations(s.reservations, s.reservationFilters, s.spaces, s.members);
                    },
                    get paged() {
                        return H.paginate(this.filtered, this.page, 10);
                    },

                    clearFilters() {
                        store().setReservationFilters({ spaceId: 'all', status: 'all', from: '', to: '', query: '' });
                        this.page = 1;
                    },
                    openCreate() {
                        this.editing = null;
                        this.form = { spaceId: '', memberId: '', start: '', hours: 2, status: 'confirmada' };
                        this.modalOpen = true;
                    },
                    openEdit(r) {
                        this.editing = r;
                        this.form = {
                            spaceId: r.spaceId,
                            memberId: r.memberId,
                            start: toLocalInput(r.start),
                            hours: H.hoursBetween(r.start, r.end),
                            status: r.status,
                        };
                        this.modalOpen = true;
                    },
                    save() {
                        const f = this.form;
                        if (!f.spaceId || !f.memberId || !f.start) {
                            Alpine.store('ui').notifyError(window.I18n.t('reservations.fillRequired'));
                            return;
                        }
                        const space = store().spaceById(Number(f.spaceId));
                        const hours = Math.max(1, Number(f.hours));
                        const startIso = new Date(f.start).toISOString();
                        const endIso = new Date(new Date(f.start).getTime() + hours * 3600000).toISOString();
                        const value = space.priceUnit === 'hora' ? space.price * hours : space.price;
                        const payload = { spaceId: Number(f.spaceId), memberId: Number(f.memberId), start: startIso, end: endIso, status: f.status, value };
                        if (this.editing) {
                            store().updateReservation(this.editing.id, payload);
                            Alpine.store('ui').notifySuccess(window.I18n.t('reservations.updated'));
                        } else {
                            store().createReservation({ ...payload, checkedIn: false, notes: '' });
                            Alpine.store('ui').notifySuccess(window.I18n.t('reservations.created'));
                        }
                        this.modalOpen = false;
                    },
                    doCheckIn() {
                        if (!this.detail) return;
                        store().checkIn(this.detail.id);
                        Alpine.store('ui').notifySuccess(window.I18n.t('reservations.checkedIn'));
                        this.detail = { ...this.detail, checkedIn: true, status: 'em-uso' };
                    },
                    doCancel() {
                        if (!this.detail) return;
                        store().setReservationStatus(this.detail.id, 'cancelada');
                        Alpine.store('ui').notifySuccess(window.I18n.t('reservations.cancelled'));
                        this.detail = { ...this.detail, status: 'cancelada' };
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
