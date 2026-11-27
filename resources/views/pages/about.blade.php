<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($values = [
        ['key' => 'community', 'icon' => 'users'],
        ['key' => 'productivity', 'icon' => 'zap'],
        ['key' => 'wellbeing', 'icon' => 'heart'],
        ['key' => 'security', 'icon' => 'shield-check'],
    ])
    @php($team = [
        ['name' => 'Marina Costa', 'role' => 'founder', 'seed' => 'team-1'],
        ['name' => 'Rafael Andrade', 'role' => 'community', 'seed' => 'team-2'],
        ['name' => 'Diego Martins', 'role' => 'operations', 'seed' => 'team-3'],
    ])
    <div x-data>
        {{-- Hero --}}
        <section class="border-b border-themed bg-gradient-to-br from-brand-50 via-white to-brand-100/60 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900">
            <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
                <p class="mt-4 text-lg text-muted" x-text="$t('about.lead')"></p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <img src="{{ \App\Support\CwData::spaceImage('about', 900, 700) }}" alt="" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-theme-lg" />
                <p class="text-lg leading-relaxed text-body" x-text="$t('about.body')"></p>
            </div>
        </section>

        {{-- Values --}}
        <section class="border-y border-themed surface-card">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($values as $v)
                        <div class="surface-card rounded-2xl border p-6">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $v['icon'] }}" :size="22" />
                            </span>
                            <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                            <p class="mt-1 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Team --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.teamTitle')"></h2>
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3">
                @foreach ($team as $m)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <img src="{{ \App\Support\CwData::memberAv($m['seed']) }}" alt="" class="mx-auto h-20 w-20 rounded-full object-cover" />
                        <p class="mt-4 font-semibold text-heading">{{ $m['name'] }}</p>
                        <p class="text-sm text-muted" x-text="$t('about.roles.{{ $m['role'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layout.marketing>
