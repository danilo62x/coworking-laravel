@props(['plan', 'href' => null, 'subscribersExpr' => null])
{{-- Plan card. Mirrors coworking/react PlanCard. When $href is set, renders a "choose plan" CTA. --}}
<div class="surface-card relative flex flex-col rounded-2xl border p-6 {{ $plan['featured'] ? 'border-brand-500 shadow-theme-lg ring-1 ring-brand-500' : '' }}" x-data>
    @if ($plan['featured'])
        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-3 py-1 text-xs font-semibold text-white" x-text="$t('plans.popular')"></span>
    @endif
    <h3 class="text-lg font-semibold text-heading">{{ $plan['name'] }}</h3>
    <p class="mt-1 text-sm text-muted" x-text="$t('planTiers.{{ $plan['tier'] }}')"></p>
    <div class="mt-4 flex items-end gap-1">
        <span class="text-3xl font-bold text-heading" x-text="$currency({{ $plan['price'] }})"></span>
        <span class="mb-1 text-sm text-muted">/<span x-text="$t('priceUnits.{{ $plan['priceUnit'] }}')"></span></span>
    </div>
    <p class="mt-2 inline-flex items-center gap-1.5 text-sm text-brand-600 dark:text-brand-400">
        <x-icon name="calendar" :size="15" /> <span x-text="$t('plans.creditsIncluded', { count: {{ $plan['credits'] }} })"></span>
    </p>
    <ul class="mt-5 flex-1 space-y-2.5">
        @foreach ($plan['benefits'] as $b)
            <li class="flex items-start gap-2 text-sm text-body">
                <x-icon name="check" :size="16" class="mt-0.5 shrink-0 text-success-500" :strokeWidth="2.4" />
                <span x-text="$t('planBenefits.{{ $b }}')"></span>
            </li>
        @endforeach
    </ul>
    @if ($href)
        <a href="{{ $href }}"
            class="mt-6 flex h-11 w-full items-center justify-center rounded-lg text-sm font-medium transition {{ $plan['featured'] ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
            x-text="$t('plans.choose')"></a>
    @elseif ($subscribersExpr)
        <div class="mt-6 flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 text-sm dark:bg-gray-800">
            <span class="inline-flex items-center gap-1.5 text-muted">
                <x-icon name="users" :size="14" /> <span x-text="$t('plansAdmin.subscribersCount', { count: {{ $subscribersExpr }} })"></span>
            </span>
        </div>
    @endif
</div>
