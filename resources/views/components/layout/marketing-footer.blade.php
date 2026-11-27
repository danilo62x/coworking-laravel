@php($cols = [
    ['titleKey' => 'footer.explore', 'links' => [
        ['route' => 'spaces', 'key' => 'nav.spaces'],
        ['route' => 'plans', 'key' => 'nav.plans'],
        ['route' => 'spaces', 'key' => 'nav.book'],
    ]],
    ['titleKey' => 'footer.company', 'links' => [
        ['route' => 'about', 'key' => 'nav.about'],
        ['route' => 'contact', 'key' => 'nav.contact'],
        ['route' => 'register', 'key' => 'nav.register'],
    ]],
    ['titleKey' => 'footer.legal', 'links' => [
        ['route' => 'home', 'key' => 'footer.privacy'],
        ['route' => 'home', 'key' => 'footer.terms'],
    ]],
])
<footer class="border-t border-themed surface-card" x-data>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-4">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="layers" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('footer.tagline')"></p>
            </div>
            @foreach ($cols as $col)
                <div>
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('{{ $col['titleKey'] }}')"></h3>
                    <ul class="mt-3 flex flex-col gap-2 text-sm">
                        @foreach ($col['links'] as $link)
                            <li><a href="{{ route($link['route']) }}" class="text-muted transition hover:text-brand-600" x-text="$t('{{ $link['key'] }}')"></a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                @foreach (['github', 'slack', 'globe'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon name="{{ $icon }}" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
