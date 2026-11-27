<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($amenities = [
        ['key' => 'wifi', 'icon' => 'wifi'],
        ['key' => 'coffee', 'icon' => 'coffee'],
        ['key' => 'power', 'icon' => 'zap'],
        ['key' => 'lounge', 'icon' => 'armchair'],
        ['key' => 'locker', 'icon' => 'key'],
        ['key' => 'phoneBooth', 'icon' => 'phone'],
        ['key' => 'ac', 'icon' => 'activity'],
        ['key' => 'parking', 'icon' => 'car'],
    ])
    @php($stats = [['value' => '32', 'key' => 'spaces'], ['value' => '240+', 'key' => 'members'], ['value' => '98%', 'key' => 'satisfaction'], ['value' => '3', 'key' => 'floors']])
    @php($testimonials = [
        ['name' => 'Marina Costa', 'role' => 'Studio Bossa', 'seed' => 't1'],
        ['name' => 'Rafael Andrade', 'role' => 'Andrade Dev', 'seed' => 't2'],
        ['name' => 'Diego Martins', 'role' => 'Lumina Labs', 'seed' => 't3'],
    ])

    {{-- Hero --}}
    <section class="relative overflow-hidden" x-data>
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100/60 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="building" :size="15" /> <span x-text="$t('home.badge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-heading sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-5 max-w-lg text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('spaces') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="calendar" :size="18" /> <span x-text="$t('home.ctaBook')"></span>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex h-12 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('home.ctaVisit')"></a>
                </div>
                <dl class="mt-10 grid grid-cols-4 gap-4">
                    @foreach ($stats as $s)
                        <div>
                            <dt class="text-2xl font-bold text-heading">{{ $s['value'] }}</dt>
                            <dd class="text-xs text-muted" x-text="$t('home.stats.{{ $s['key'] }}')"></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div class="relative">
                <img src="{{ \App\Support\CwData::spaceImage('hero', 1200, 900) }}" alt="" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-theme-xl" />
                <div class="surface-card absolute -bottom-6 -left-6 hidden w-56 rounded-2xl border p-4 shadow-theme-lg sm:block">
                    <p class="flex items-center gap-2 text-sm font-semibold text-heading">
                        <span class="h-2.5 w-2.5 rounded-full bg-success-500"></span> <span x-text="$t('home.liveAvailability')"></span>
                    </p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('home.liveDesc')"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- Space types --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('home.spacesTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.spacesSubtitle')"></p>
        </div>
        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($spaceTypes as $info)
                <x-cw.space-card :info="$info" />
            @endforeach
        </div>
    </section>

    {{-- Amenities --}}
    <section class="border-y border-themed surface-card" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-heading" x-text="$t('home.amenitiesTitle')"></h2>
                <p class="mt-3 text-muted" x-text="$t('home.amenitiesSubtitle')"></p>
            </div>
            <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($amenities as $a)
                    <div class="surface-card flex flex-col items-center gap-3 rounded-2xl border p-6 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $a['icon'] }}" :size="22" />
                        </span>
                        <span class="text-sm font-medium text-heading" x-text="$t('amenities.{{ $a['key'] }}')"></span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Plans --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('home.plansTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.plansSubtitle')"></p>
        </div>
        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($plans as $plan)
                <x-cw.plan-card :plan="$plan" :href="route('plans')" />
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="border-t border-themed surface-card" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-bold text-heading" x-text="$t('home.testimonialsTitle')"></h2>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimonials as $tm)
                    <figure class="surface-card rounded-2xl border p-6">
                        <div class="flex gap-0.5 text-warning-400">
                            @for ($i = 0; $i < 5; $i++)
                                <x-icon name="star" :size="16" class="fill-current" />
                            @endfor
                        </div>
                        <blockquote class="mt-4 text-sm text-body" x-text="$t('home.testimonials.{{ $tm['seed'] }}')"></blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <img src="{{ \App\Support\CwData::memberAv($tm['seed']) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                            <span>
                                <span class="block text-sm font-semibold text-heading">{{ $tm['name'] }}</span>
                                <span class="block text-xs text-muted">{{ $tm['role'] }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Location + CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="overflow-hidden rounded-3xl bg-brand-500">
            <div class="grid items-center gap-8 p-8 sm:p-12 lg:grid-cols-2">
                <div class="text-white">
                    <h2 class="text-3xl font-bold" x-text="$t('home.ctaTitle')"></h2>
                    <p class="mt-3 text-white/90" x-text="$t('home.ctaSubtitle')"></p>
                    <p class="mt-5 flex items-center gap-2 text-sm text-white/90">
                        <x-icon name="map-pin" :size="16" /> <span x-text="$t('contact.addressValue')"></span>
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('spaces') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-medium text-brand-600 transition hover:bg-white/90" x-text="$t('home.ctaBook')"></a>
                        <a href="{{ route('contact') }}" class="inline-flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-medium text-white transition hover:bg-white/10" x-text="$t('home.ctaVisit')"></a>
                    </div>
                </div>
                <img src="{{ \App\Support\CwData::spaceImage('location', 900, 600) }}" alt="" class="aspect-[3/2] w-full rounded-2xl object-cover" />
            </div>
        </div>
    </section>
</x-layout.marketing>
