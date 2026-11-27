<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get metrics() {
            const s = $store.space;
            return window.cwHelpers.computeMetrics(s.spaces, s.reservations, s.members, s.invoices);
        },
        get today() {
            return window.cwHelpers.todayReservations($store.space.reservations);
        },
        get mostUsed() {
            return window.cwHelpers.mostUsedSpaces($store.space.reservations, $store.space.spaces, 5);
        },
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.occupancy" value="metrics.occupancy + '%'" icon="trending-up" accent="brand" trend="up" trendValue="6%" />
            <x-ui.stats-card titleKey="dashboard.kpis.activeMembers" value="metrics.activeMembers" icon="users" accent="info" trend="up" trendValue="4%" />
            <x-ui.stats-card titleKey="dashboard.kpis.todayReservations" value="metrics.todayReservations" icon="calendar" accent="warning" />
            <x-ui.stats-card titleKey="dashboard.kpis.revenue" value="$currency(metrics.revenue)" icon="dollar" accent="success" trend="up" trendValue="9%" />
        </div>

        {{-- Charts row: occupancy over time (area) + by type (donut) --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.occupancyTitle')"></h3>
                <p class="text-sm text-muted" x-text="$t('dashboard.occupancySubtitle')"></p>
                <div class="mt-4" x-data="occupancyChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byTypeTitle')"></h3>
                <div class="mt-4" x-data="byTypeChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Today's reservations + most used spaces --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.todayTitle')"></h3>
                    <a href="{{ route('app.reservations') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="today.length === 0">
                    <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noToday')"></p>
                </template>
                <ul class="mt-4 divide-y divide-themed" x-show="today.length > 0">
                    <template x-for="r in today" :key="r.id">
                        <li class="flex items-center gap-3 py-3"
                            x-data="{
                                get space() { return $store.space.spaceById(r.spaceId); },
                                get member() { return $store.space.memberById(r.memberId); },
                            }">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="calendar" :size="16" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="space?.name"></p>
                                <p class="truncate text-xs text-muted" x-text="(member?.name || '') + ' · ' + $time(r.start)"></p>
                            </div>
                            <x-cw.status-pill status="r.status" />
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.mostUsedTitle')"></h3>
                    <a href="{{ route('app.map') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <ul class="mt-4 space-y-3">
                    <template x-for="(x, i) in mostUsed" :key="x.space.id">
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-sm font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="i + 1"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="x.space.name"></p>
                                <p class="text-xs text-muted" x-text="$t('spaceTypes.' + x.space.type)"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="x.count + ' ' + $t('dashboard.usesLabel')"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                };
            }

            function occupancyChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const series = window.cwHelpers.occupancySeries();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            stroke: { curve: 'smooth', width: 3 },
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
                            dataLabels: { enabled: false },
                            xaxis: { categories: series.categories },
                            yaxis: { max: 100, labels: { formatter: (v) => `${Math.round(v)}%` } },
                            series: [{ name: window.I18n.t('dashboard.legendOccupancy'), data: series.occupancy }],
                        });
                        this.chart.render();
                    },
                };
            }

            function byTypeChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const data = window.cwHelpers.countByType(Alpine.store('space').spaces);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: ['#465fff', '#0ba5ec', '#f79009', '#12b76a', '#f04438'],
                            labels: data.map((x) => window.I18n.t('spaceTypes.' + x.type)),
                            legend: { ...base.legend, show: true, position: 'bottom' },
                            dataLabels: { enabled: true },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            series: data.map((x) => x.count),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
