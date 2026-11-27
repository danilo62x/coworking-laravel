<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['ativo', 'inadimplente', 'pausado'])
    <div x-data="membersAdmin()">
        <x-app.page-header title="members.title" subtitle="members.subtitle" />

        {{-- Filter bar --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-2xl border p-4 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input type="text" :placeholder="$t('members.searchPlaceholder')"
                    :value="$store.space.memberFilters.query"
                    @input="$store.space.setMemberFilters({ query: $event.target.value }); page = 1"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select :value="$store.space.memberFilters.planId"
                    @change="$store.space.setMemberFilters({ planId: $event.target.value }); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="all" x-text="$t('members.allPlans')"></option>
                    <template x-for="p in $store.space.plans" :key="p.id">
                        <option :value="p.id" x-text="p.name"></option>
                    </template>
                </select>
                <select :value="$store.space.memberFilters.status"
                    @change="$store.space.setMemberFilters({ status: $event.target.value }); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="all" x-text="$t('members.allStatuses')"></option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" x-text="$t('memberStatuses.{{ $s }}')"></option>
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
                <table class="w-full min-w-[820px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('members.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('members.plan')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('members.credits')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('members.since')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('members.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="m in paged.rows" :key="m.id">
                            <tr x-data="{ get plan() { return $store.space.planById(m.planId); } }">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="m.avatar" :alt="m.name" class="h-9 w-9 rounded-full object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="m.name"></p>
                                            <p class="text-xs text-muted" x-text="m.company"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="plan?.name"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="m.credits"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(m.since)"></td>
                                <td class="px-5 py-3"><x-cw.member-status-pill status="m.status" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end">
                                        <button type="button" @click="detail = m"
                                            class="flex items-center gap-1.5 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <x-icon name="eye" :size="14" /> <span x-text="$t('members.openFile')"></span>
                                        </button>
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

        {{-- Detail drawer --}}
        <div x-show="detail !== null" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="detail = null">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="detail = null"></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl"
                x-show="detail" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-data="{
                    get plan() { return detail ? $store.space.planById(detail.planId) : null; },
                    get reservations() { return detail ? window.cwHelpers.reservationsForMember($store.space.reservations, detail.id).slice(0, 5) : []; },
                    get invoices() { return detail ? window.cwHelpers.invoicesForMember($store.space.invoices, detail.id) : []; },
                }">
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="detail?.name"></h3>
                    <button type="button" @click="detail = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="flex-1 space-y-5 overflow-y-auto px-5 py-5 text-sm" x-show="detail">
                    <div class="flex items-center gap-3">
                        <img :src="detail?.avatar" :alt="detail?.name" class="h-14 w-14 rounded-full object-cover" />
                        <div>
                            <p class="font-semibold text-heading" x-text="detail?.name"></p>
                            <p class="text-muted" x-text="detail?.company"></p>
                            <div class="mt-1"><template x-if="detail"><x-cw.member-status-pill status="detail.status" /></template></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-themed p-3">
                            <p class="text-xs text-muted" x-text="$t('members.plan')"></p>
                            <p class="mt-1 font-medium text-heading" x-text="plan?.name"></p>
                        </div>
                        <div class="rounded-xl border border-themed p-3">
                            <p class="text-xs text-muted" x-text="$t('members.credits')"></p>
                            <p class="mt-1 font-medium text-heading" x-text="detail?.credits"></p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-themed p-3">
                        <p class="text-xs text-muted" x-text="$t('members.email')"></p>
                        <p class="mt-1 text-body" x-text="detail?.email"></p>
                        <p class="text-body" x-text="detail?.phone"></p>
                    </div>

                    <div>
                        <p class="mb-2 font-semibold text-heading" x-text="$t('members.recentReservations')"></p>
                        <template x-if="reservations.length === 0">
                            <p class="py-3 text-center text-muted" x-text="$t('members.noReservations')"></p>
                        </template>
                        <ul class="space-y-2" x-show="reservations.length > 0">
                            <template x-for="r in reservations" :key="r.id">
                                <li class="flex items-center justify-between gap-2 rounded-lg border border-themed p-3">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-heading" x-text="$store.space.spaceById(r.spaceId)?.name"></p>
                                        <p class="text-xs text-muted" x-text="$dateTime(r.start)"></p>
                                    </div>
                                    <x-cw.status-pill status="r.status" />
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <p class="mb-2 font-semibold text-heading" x-text="$t('members.invoices')"></p>
                        <ul class="space-y-2">
                            <template x-for="i in invoices" :key="i.id">
                                <li class="flex items-center justify-between gap-2 rounded-lg border border-themed p-3">
                                    <div>
                                        <p class="font-medium text-heading" x-text="i.reference"></p>
                                        <p class="text-xs text-muted" x-text="$t('finance.dueDate') + ' ' + $date(i.dueDate)"></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-heading" x-text="$currency(i.amount)"></p>
                                        <p class="text-xs"
                                            :class="{ 'text-success-600': i.status === 'paga', 'text-warning-600': i.status === 'pendente', 'text-error-600': i.status === 'vencida' }"
                                            x-text="$t('invoiceStatuses.' + i.status)"></p>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function membersAdmin() {
                const store = () => Alpine.store('space');
                const H = window.cwHelpers;
                return {
                    page: 1,
                    detail: null,
                    get filtered() { return H.filterMembers(store().members, store().memberFilters); },
                    get paged() { return H.paginate(this.filtered, this.page, 10); },
                    clearFilters() {
                        store().setMemberFilters({ planId: 'all', status: 'all', query: '' });
                        this.page = 1;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
