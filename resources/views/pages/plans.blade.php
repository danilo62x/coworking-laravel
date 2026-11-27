<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($benefitRows = ['hotDesk', 'fixedDesk', 'privateOffice', 'wifi', 'coffee', 'lounge', 'meetingHours', 'lockers', 'mail', 'support24', 'parking', 'phoneBooth'])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('plans.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('plans.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($plans as $plan)
                <x-cw.plan-card :plan="$plan" :href="route('register')" />
            @endforeach
        </div>

        {{-- Comparison table --}}
        <div class="mt-16">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('plans.compareTitle')"></h2>
            <div class="mt-8 surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="border-b border-themed">
                            <tr>
                                <th class="px-5 py-4 font-medium text-muted"></th>
                                @foreach ($plans as $plan)
                                    <th class="px-5 py-4 text-center">
                                        <span class="block font-semibold text-heading">{{ $plan['name'] }}</span>
                                        <span class="block text-xs text-muted" x-text="$currency({{ $plan['price'] }}) + '/' + $t('priceUnits.{{ $plan['priceUnit'] }}')"></span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-themed">
                            <tr>
                                <td class="px-5 py-3 font-medium text-body" x-text="$t('planBenefits.credits')"></td>
                                @foreach ($plans as $plan)
                                    <td class="px-5 py-3 text-center font-medium text-heading">{{ $plan['credits'] }}</td>
                                @endforeach
                            </tr>
                            @foreach ($benefitRows as $b)
                                <tr>
                                    <td class="px-5 py-3 text-body" x-text="$t('planBenefits.{{ $b }}')"></td>
                                    @foreach ($plans as $plan)
                                        <td class="px-5 py-3 text-center">
                                            @if (in_array($b, $plan['benefits']))
                                                <span class="inline-flex text-success-500"><x-icon name="check" :size="18" :strokeWidth="2.4" /></span>
                                            @else
                                                <span class="inline-flex text-gray-300 dark:text-gray-700"><x-icon name="minus" :size="16" /></span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layout.marketing>
