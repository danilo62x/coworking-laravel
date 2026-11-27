<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($amenityIcon = [
        'wifi' => 'wifi', 'coffee' => 'coffee', 'power' => 'zap', 'lounge' => 'armchair',
        'locker' => 'key', 'monitor' => 'monitor', 'tv' => 'tv', 'whiteboard' => 'edit',
        'video' => 'video', 'ac' => 'activity', 'phoneBooth' => 'phone', 'projector' => 'maximize',
        'sound' => 'volume', 'stage' => 'building', 'catering' => 'coffee',
    ])
    @php($perDay = $space['priceUnit'] === 'dia')

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="spaceDetail({{ Js::from($space) }})" x-init="init()">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                <li class="flex items-center gap-1.5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-muted transition hover:text-brand-600">
                        <x-icon name="home" :size="14" /> <span x-text="$t('nav.home')"></span>
                    </a>
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                </li>
                <li class="flex items-center gap-1.5">
                    <a href="{{ route('spaces') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.spaces')"></a>
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                </li>
                <li><span class="font-medium text-heading" x-text="$t('spaceTypes.{{ $space['type'] }}')"></span></li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                {{-- Gallery --}}
                <div class="overflow-hidden rounded-2xl">
                    <img :src="space.photos[gallery]" alt="" class="aspect-[16/10] w-full object-cover" />
                </div>
                <div class="mt-3 flex gap-3">
                    <template x-for="(p, i) in space.photos" :key="i">
                        <button type="button" @click="gallery = i"
                            class="overflow-hidden rounded-lg border-2 transition"
                            :class="i === gallery ? 'border-brand-500' : 'border-transparent'">
                            <img :src="p" alt="" class="h-16 w-24 object-cover" />
                        </button>
                    </template>
                </div>

                <div class="mt-8">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        x-text="$t('spaceTypes.{{ $space['type'] }}')"></span>
                    <h1 class="mt-3 text-3xl font-bold text-heading" x-text="$t('spaceTypes.{{ $space['type'] }}')"></h1>
                    <p class="mt-2 flex items-center gap-4 text-sm text-muted">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="users" :size="15" /> {{ $space['capacity'] }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="building" :size="15" /> {{ $space['floor'] }}</span>
                    </p>
                    <p class="mt-5 text-body">{{ $space['description'] }}</p>

                    <h2 class="mt-8 text-lg font-semibold text-heading" x-text="$t('spaces.amenitiesTitle')"></h2>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($space['amenities'] as $a)
                            <span class="flex items-center gap-2 rounded-lg border border-themed px-3 py-2 text-sm text-body">
                                <x-icon name="{{ $amenityIcon[$a] ?? 'check' }}" :size="16" class="text-brand-500" /> <span x-text="$t('amenities.{{ $a }}')"></span>
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Booking column --}}
            <div class="lg:sticky lg:top-24 lg:self-start">
                {{-- Step 0 — date + time + duration --}}
                <div x-show="step === 0" class="space-y-4">
                    <div class="surface-card rounded-2xl border p-5">
                        <div class="flex items-end justify-between">
                            <div>
                                <span class="text-xs text-muted" x-text="$t('common.from')"></span>
                                <p class="text-2xl font-bold text-heading">
                                    <span x-text="$currency(space.price)"></span><span class="text-sm font-normal text-muted">/<span x-text="$t('priceUnits.{{ $space['priceUnit'] }}')"></span></span>
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                <x-icon name="users" :size="13" /> {{ $space['capacity'] }}
                            </span>
                        </div>

                        <label class="mt-5 block text-sm font-medium text-heading" for="bw-date" x-text="$t('booking.chooseDate')"></label>
                        <input id="bw-date" type="date" :min="today" x-model="date" @change="onDate($event.target.value)"
                            class="focus-ring mt-1.5 w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />

                        @unless ($perDay)
                            <p class="mt-4 text-sm font-medium text-heading" x-text="$t('booking.chooseTime')"></p>
                            <template x-if="!date">
                                <p class="mt-2 text-xs text-muted" x-text="$t('booking.pickDateFirst')"></p>
                            </template>
                            <template x-if="date">
                                <div class="mt-2 grid grid-cols-4 gap-2">
                                    <template x-for="slot in slots" :key="slot">
                                        <button type="button" :disabled="taken.includes(slot)" @click="setStartTime(slot)"
                                            class="h-10 rounded-lg border text-sm font-medium transition"
                                            :class="startTime === slot
                                                ? 'border-brand-500 bg-brand-500 text-white'
                                                : (taken.includes(slot)
                                                    ? 'cursor-not-allowed border-transparent text-gray-300 line-through dark:text-gray-700'
                                                    : 'border-themed text-body hover:border-brand-300 hover:text-brand-600')"
                                            x-text="slot"></button>
                                    </template>
                                </div>
                            </template>
                        @endunless

                        <label class="mt-4 block text-sm font-medium text-heading" x-text="$t('booking.{{ $perDay ? 'days' : 'hours' }}')"></label>
                        <div class="mt-1.5 flex items-center gap-3">
                            <button type="button" @click="setDuration(duration - 1)" :disabled="duration <= 1"
                                class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body disabled:opacity-40">
                                <x-icon name="minus" :size="16" />
                            </button>
                            <span class="w-8 text-center text-sm font-semibold text-heading" x-text="duration"></span>
                            <button type="button" @click="setDuration(duration + 1)"
                                class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body">
                                <x-icon name="plus" :size="16" />
                            </button>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-themed pt-4">
                            <span class="text-sm text-muted" x-text="$t('booking.estimated')"></span>
                            <span class="text-lg font-bold text-heading" x-text="$currency(space.price * duration)"></span>
                        </div>
                    </div>
                    <button type="button" :disabled="!canProceed" @click="setStep(1)"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                        <span x-text="$t('booking.continue')"></span> <x-icon name="arrow-right" :size="16" />
                    </button>
                </div>

                {{-- Step 1 — your data --}}
                <div x-show="step === 1" class="surface-card space-y-4 rounded-2xl border p-5">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('booking.yourData')"></h3>
                    <input :placeholder="$t('booking.fullName')" x-model="contact.name" @input="syncContact()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    <input type="email" :placeholder="$t('booking.email')" x-model="contact.email" @input="syncContact()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    <input :placeholder="$t('booking.phone')" x-model="contact.phone" @input="syncContact()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    <input :placeholder="$t('booking.company')" x-model="contact.company" @input="syncContact()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    <textarea :placeholder="$t('booking.notes')" x-model="contact.notes" @input="syncContact()" rows="3" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                    <div class="flex gap-2">
                        <button type="button" @click="setStep(0)" class="h-11 flex-1 rounded-lg border border-themed text-sm font-medium text-body" x-text="$t('common.back')"></button>
                        <button type="button" @click="submitContact()" class="h-11 flex-1 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('booking.review')"></button>
                    </div>
                </div>

                {{-- Step 2 — confirmation --}}
                <div x-show="step === 2" class="surface-card space-y-4 rounded-2xl border p-5">
                    <div class="flex items-center gap-2 text-success-600">
                        <x-icon name="check-circle" :size="20" /> <h3 class="text-base font-semibold" x-text="$t('booking.confirmTitle')"></h3>
                    </div>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-muted" x-text="$t('booking.space')"></dt><dd class="font-medium text-heading" x-text="space.name"></dd></div>
                        <div class="flex justify-between"><dt class="text-muted" x-text="$t('booking.date')"></dt><dd class="font-medium text-heading" x-text="date"></dd></div>
                        <template x-if="startTime">
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('booking.time')"></dt><dd class="font-medium text-heading" x-text="startTime"></dd></div>
                        </template>
                        <div class="flex justify-between"><dt class="text-muted" x-text="$t('booking.{{ $perDay ? 'days' : 'hours' }}')"></dt><dd class="font-medium text-heading" x-text="duration"></dd></div>
                        <div class="flex justify-between"><dt class="text-muted" x-text="$t('booking.name')"></dt><dd class="font-medium text-heading" x-text="contact.name"></dd></div>
                        <div class="flex justify-between border-t border-themed pt-2 text-base"><dt class="font-semibold text-heading" x-text="$t('booking.total')"></dt><dd class="font-bold text-brand-600" x-text="$currency(space.price * duration)"></dd></div>
                    </dl>
                    <button type="button" @click="finish()" class="h-12 w-full rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('booking.confirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function spaceDetail(space) {
                const store = () => Alpine.store('booking');
                const H = window.cwHelpers;
                const SLOTS = Array.from({ length: 12 }, (_, i) => `${String(i + 8).padStart(2, '0')}:00`);
                return {
                    space,
                    gallery: 0,
                    step: 0,
                    contact: { name: '', email: '', phone: '', company: '', notes: '' },
                    today: H.ymd(new Date()),

                    init() {
                        store().setSpace(this.space.id);
                        this.step = 0;
                        this.contact = { ...store().contact };
                    },

                    get date() { return store().date; },
                    set date(v) { store().setDate(v); },
                    get startTime() { return store().startTime; },
                    get duration() { return store().duration; },
                    get perDay() { return this.space.priceUnit === 'dia'; },
                    get slots() { return SLOTS; },
                    get taken() {
                        if (!this.date) return [];
                        const seed = this.date.split('-').reduce((a, b) => a + Number(b), this.space.id);
                        return SLOTS.filter((_, i) => (i + seed) % 5 === 0);
                    },
                    get canProceed() {
                        return this.perDay ? Boolean(this.date) : Boolean(this.date && this.startTime);
                    },

                    onDate(v) { store().setDate(v); },
                    setStartTime(t) { store().setStartTime(t); },
                    setDuration(h) { store().setDuration(h); },
                    setStep(s) { this.step = s; },
                    syncContact() { store().setContact({ ...this.contact }); },

                    submitContact() {
                        if (!this.contact.name || !this.contact.email) {
                            Alpine.store('ui').notifyError(window.I18n.t('booking.fillContact'));
                            return;
                        }
                        this.step = 2;
                    },
                    finish() {
                        Alpine.store('ui').notifySuccess(window.I18n.t('booking.requestSent'));
                        store().reset();
                        window.location.href = '{{ route('spaces') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.marketing>
