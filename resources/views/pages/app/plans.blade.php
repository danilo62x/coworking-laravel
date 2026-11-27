<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="plansAdmin()">
        <x-app.page-header title="plansAdmin.title" subtitle="plansAdmin.subtitle" />

        <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <p class="text-sm text-muted" x-text="$t('plansAdmin.activePlans')"></p>
                <p class="mt-1 text-2xl font-bold text-heading" x-text="$store.space.plans.length"></p>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <p class="text-sm text-muted" x-text="$t('plansAdmin.subscribers')"></p>
                <p class="mt-1 text-2xl font-bold text-heading" x-text="$store.space.members.length"></p>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <p class="text-sm text-muted" x-text="$t('plansAdmin.mrr')"></p>
                <p class="mt-1 text-2xl font-bold text-heading" x-text="$currency(mrr)"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($plans as $plan)
                <x-cw.plan-card :plan="$plan" :subscribersExpr="'subsByPlan(' . $plan['id'] . ')'" />
            @endforeach
        </div>
    </div>

    @push('scripts')
        <script>
            function plansAdmin() {
                const store = () => Alpine.store('space');
                return {
                    subsByPlan(planId) {
                        return store().members.filter((m) => m.planId === planId).length;
                    },
                    get mrr() {
                        return store().members.reduce((sum, m) => {
                            const plan = store().planById(m.planId);
                            if (!plan || plan.priceUnit !== 'mes' || m.status !== 'ativo') return sum;
                            return sum + plan.price;
                        }, 0);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
