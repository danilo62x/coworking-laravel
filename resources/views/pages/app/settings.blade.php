<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [
        ['key' => 'profile', 'labelKey' => 'settings.tabProfile', 'icon' => 'user'],
        ['key' => 'unit', 'labelKey' => 'settings.tabUnit', 'icon' => 'building'],
        ['key' => 'notifications', 'labelKey' => 'settings.tabNotifications', 'icon' => 'bell'],
    ])
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        {{-- Tabs --}}
        <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
            @foreach ($tabs as $tab)
                <button type="button" @click="tab = '{{ $tab['key'] }}'"
                    class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === '{{ $tab['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                    <x-icon name="{{ $tab['icon'] }}" :size="16" /> <span x-text="$t('{{ $tab['labelKey'] }}')"></span>
                </button>
            @endforeach
        </div>

        {{-- Profile --}}
        <div x-show="tab === 'profile'" class="surface-card max-w-2xl rounded-2xl border p-6">
            <form @submit.prevent="saveProfile()" class="space-y-5">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials"></span>
                    <button type="button" class="rounded-lg border border-themed px-3 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.changePhoto')"></button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                        <input x-model="profile.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                        <input type="email" x-model="profile.email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.phone')"></label>
                        <input x-model="profile.phone" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.role')"></label>
                        <input x-model="profile.role" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>
        </div>

        {{-- Unit & Spaces --}}
        <div x-show="tab === 'unit'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <form @submit.prevent="$store.ui.notifySuccess($t('settings.savedProfile'))" class="space-y-5">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.unitName')"></label>
                    <input x-model="profile.unit" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.unitAddress')"></label>
                    <input :value="$t('contact.addressValue')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.unitHours')"></label>
                    <input :value="$t('contact.hoursValue')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="rounded-xl border border-themed p-4">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.spacesOverview')"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('settings.totalSpaces', { count: $store.space.spaces.length })"></p>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>
        </div>

        {{-- Notifications --}}
        <div x-show="tab === 'notifications'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <div class="space-y-1">
                @php($prefs = [
                    ['key' => 'darkMode', 'titleKey' => 'settings.darkMode', 'descKey' => 'settings.darkModeDesc', 'dark' => true],
                    ['key' => 'notifReservations', 'titleKey' => 'settings.notifReservations', 'descKey' => 'settings.notifReservationsDesc'],
                    ['key' => 'notifOverdue', 'titleKey' => 'settings.notifOverdue', 'descKey' => 'settings.notifOverdueDesc'],
                    ['key' => 'notifNewsletter', 'titleKey' => 'settings.notifNewsletter', 'descKey' => 'settings.notifNewsletterDesc'],
                ])
                @foreach ($prefs as $p)
                    <div class="flex items-center justify-between gap-4 border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('{{ $p['titleKey'] }}')"></p>
                            <p class="text-sm text-muted" x-text="$t('{{ $p['descKey'] }}')"></p>
                        </div>
                        @if (!empty($p['dark']))
                            <button type="button" @click="$store.ui.toggleDarkMode()" role="switch" :aria-checked="$store.ui.darkMode"
                                class="relative inline-flex h-6 w-11 shrink-0 rounded-full transition" :class="$store.ui.darkMode ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                <span class="inline-block h-5 w-5 translate-x-0.5 translate-y-0.5 rounded-full bg-white transition" :class="$store.ui.darkMode ? 'translate-x-[22px]' : ''"></span>
                            </button>
                        @else
                            <button type="button" @click="prefs.{{ $p['key'] }} = !prefs.{{ $p['key'] }}; $store.ui.notifySuccess($t('settings.savedNotifs'))" role="switch" :aria-checked="prefs.{{ $p['key'] }}"
                                class="relative inline-flex h-6 w-11 shrink-0 rounded-full transition" :class="prefs.{{ $p['key'] }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                <span class="inline-block h-5 w-5 translate-x-0.5 translate-y-0.5 rounded-full bg-white transition" :class="prefs.{{ $p['key'] }} ? 'translate-x-[22px]' : ''"></span>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 'profile',
                    profile: {
                        name: Alpine.store('auth').user?.name || '',
                        email: Alpine.store('auth').user?.email || '',
                        phone: Alpine.store('auth').user?.phone || '',
                        role: Alpine.store('auth').user?.role || '',
                        unit: Alpine.store('auth').user?.unit || '',
                    },
                    prefs: { notifReservations: true, notifOverdue: true, notifNewsletter: false },
                    get initials() {
                        const n = this.profile.name || '';
                        return n.split(' ').slice(0, 2).map((w) => (w[0] || '').toUpperCase()).join('') || '?';
                    },
                    saveProfile() {
                        Alpine.store('auth').updateProfile({
                            name: this.profile.name, email: this.profile.email,
                            phone: this.profile.phone, role: this.profile.role, unit: this.profile.unit,
                        });
                        Alpine.store('ui').notifySuccess(window.I18n.t('settings.savedProfile'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
