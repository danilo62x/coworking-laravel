<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($info = [
        ['key' => 'address', 'icon' => 'map-pin'],
        ['key' => 'phone', 'icon' => 'phone'],
        ['key' => 'email', 'icon' => 'mail'],
        ['key' => 'hours', 'icon' => 'clock'],
    ])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ sent: false }">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <div class="space-y-4">
                @foreach ($info as $c)
                    <div class="surface-card flex items-start gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $c['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('contact.{{ $c['key'] }}')"></p>
                            <p class="mt-0.5 text-sm text-muted" x-text="$t('contact.{{ $c['key'] }}Value')"></p>
                        </div>
                    </div>
                @endforeach
                <div class="overflow-hidden rounded-2xl border border-themed">
                    <img src="{{ \App\Support\CwData::spaceImage('map', 900, 400) }}" alt="" class="h-48 w-full object-cover" />
                </div>
            </div>

            <form class="surface-card space-y-4 rounded-2xl border p-6" @submit.prevent="sent = true; $store.ui.notifySuccess($t('contact.sent'))">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                    <input required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                    <input type="email" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                    <textarea rows="5" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                </div>
                <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="16" /> <span x-text="$t('contact.send')"></span>
                </button>
                <p x-show="sent" x-cloak class="rounded-lg bg-success-50 px-4 py-2 text-center text-sm text-success-600 dark:bg-success-500/15 dark:text-success-500" x-text="$t('contact.sent')"></p>
            </form>
        </div>
    </div>
</x-layout.marketing>
