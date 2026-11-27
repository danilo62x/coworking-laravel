<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="financeAdmin()">
        <x-app.page-header title="finance.title" subtitle="finance.subtitle" />

        <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-ui.stats-card titleKey="finance.paid" value="$currency(totals.paid)" icon="check-circle" accent="success" />
            <x-ui.stats-card titleKey="finance.pending" value="$currency(totals.pending)" icon="clock" accent="warning" />
            <x-ui.stats-card titleKey="finance.overdue" value="$currency(totals.overdue)" icon="info" accent="error" />
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.member')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.plan')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.reference')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.dueDate')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.amount')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.status')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="i in paged.rows" :key="i.id">
                            <tr x-data="{ get member() { return $store.space.memberById(i.memberId); }, get plan() { return $store.space.planById(i.planId); } }">
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-2">
                                        <img :src="member?.avatar" :alt="member?.name" class="h-7 w-7 rounded-full object-cover" />
                                        <span class="text-body" x-text="member?.name"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="plan?.name || '—'"></td>
                                <td class="px-5 py-3 text-body" x-text="i.reference"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(i.dueDate)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(i.amount)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="{
                                            'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': i.status === 'paga',
                                            'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': i.status === 'pendente',
                                            'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': i.status === 'vencida',
                                        }">
                                        <span class="h-1.5 w-1.5 rounded-full"
                                            :class="{ 'bg-success-500': i.status === 'paga', 'bg-warning-500': i.status === 'pendente', 'bg-error-500': i.status === 'vencida' }"></span>
                                        <span x-text="$t('invoiceStatuses.' + i.status)"></span>
                                    </span>
                                </td>
                            </tr>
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
    </div>

    @push('scripts')
        <script>
            function financeAdmin() {
                const store = () => Alpine.store('space');
                const H = window.cwHelpers;
                return {
                    page: 1,
                    get totals() { return H.invoiceTotals(store().invoices); },
                    get paged() { return H.paginate(store().invoices, this.page, 12); },
                };
            }
        </script>
    @endpush
</x-layout.app>
