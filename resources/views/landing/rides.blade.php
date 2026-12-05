{{-- Section Rides & upcoming events: latar foto konvoi gelap, slider horizontal --}}
{{-- (maks 3 kartu terlihat), kartu flip ticket dengan preview lokasi Google Maps. --}}
{{-- Var: $events (Collection<Event>) --}}
<section
    id="kegiatan"
    class="relative overflow-hidden py-section scroll-mt-20"
    x-data="{
        count: {{ $events->count() }},
        index: 0,
        perView: 3,
        maxIndex: 0,
        startX: null,
        startY: 0,
        dx: 0,
        dy: 0,
        recalc() {
            this.perView = window.innerWidth < 640 ? 1 : (window.innerWidth < 1024 ? 2 : 3);
            this.maxIndex = Math.max(this.count - this.perView, 0);
            this.index = Math.min(this.index, this.maxIndex);
            this.apply();
        },
        apply() {
            const grid = this.$refs.grid;
            const cards = grid ? grid.querySelectorAll('.flip-card') : [];
            if (!cards.length) return;
            const gap = parseFloat(getComputedStyle(grid).columnGap) || 0;
            const step = cards[0].getBoundingClientRect().width + gap;
            grid.style.transform = 'translateX(' + (-this.index * step) + 'px)';
        },
        go(delta) {
            this.index = Math.min(Math.max(this.index + delta, 0), this.maxIndex);
            this.apply();
        },
        touchStart(e) {
            this.startX = e.touches[0].clientX;
            this.startY = e.touches[0].clientY;
            this.dx = 0;
            this.dy = 0;
        },
        touchMove(e) {
            if (this.startX === null) return;
            this.dx = e.touches[0].clientX - this.startX;
            this.dy = e.touches[0].clientY - this.startY;
        },
        touchEnd() {
            if (this.startX !== null && Math.abs(this.dx) > 48 && Math.abs(this.dx) > Math.abs(this.dy)) {
                this.go(this.dx < 0 ? 1 : -1);
            }
            this.startX = null;
        }
    }"
    x-init="recalc()"
    @resize.window.debounce.150ms="recalc()"
>
    <img src="{{ asset('assets/tours-new.webp') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-secondary/80"></div>

    <div class="relative max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl">
        <h2 class="font-headline text-headline-lg uppercase text-on-secondary text-center mb-gutter-lg">Rides &amp; upcoming events</h2>

        <div class="relative">
            <button
                type="button"
                @click="go(-1)"
                :disabled="index <= 0"
                class="event-nav-btn absolute left-0 top-1/2 -translate-y-1/2 -translate-x-1/2 max-lg:left-5 z-10"
                aria-label="Kartu Sebelumnya"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
            </button>
            <button
                type="button"
                @click="go(1)"
                :disabled="index >= maxIndex"
                class="event-nav-btn absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 max-lg:right-5 z-10"
                aria-label="Kartu Berikutnya"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
            </button>

            <div class="event-viewport">
                <div
                    class="event-grid px-gutter-md lg:px-gutter-xl"
                    x-ref="grid"
                    @touchstart.passive="touchStart($event)"
                    @touchmove.passive="touchMove($event)"
                    @touchend.passive="touchEnd()"
                >
                @forelse ($events as $event)
                    <div
                        class="flip-card"
                        x-data="{ flipped: false }"
                        @click="flipped = !flipped"
                        :class="{ 'is-flipped': flipped }"
                    >
                        <div class="flip-card-inner">
                            {{-- Sisi depan: tiket acara --}}
                            <div class="flip-card-front">
                                <div class="card-border-frame">
                                    <div class="card-header">
                                        <span class="event-category">{{ $event->chapter?->name ?? 'Nusantara' }}</span>
                                        <span class="event-badge">VOL. {{ str_pad((string) $event->vol_number, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div class="card-title-group">
                                        <h3 class="event-title">{{ $event->title }}</h3>
                                        <p class="event-subtitle">{{ $event->subtitle }}</p>
                                    </div>
                                    @if ($event->description)
                                        <p class="event-desc">{{ $event->description }}</p>
                                    @endif
                                    <div class="dashed-divider"></div>
                                    <div class="info-boxes">
                                        <div class="info-pill">
                                            <span class="material-symbols-outlined icon">calendar_today</span>
                                            <div class="divider-v"></div>
                                            <div class="pill-text">
                                                <span class="pill-label">TANGGAL</span>
                                                <strong class="pill-value">{{ $event->event_date->locale('id')->translatedFormat('d M Y') }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-pill">
                                            <span class="material-symbols-outlined icon">location_on</span>
                                            <div class="divider-v"></div>
                                            <div class="pill-text">
                                                <span class="pill-label">LOKASI</span>
                                                <strong class="pill-value">{{ $event->location }}</strong>
                                            </div>
                                        </div>
                                        <div class="info-pill">
                                            <span class="material-symbols-outlined icon">pin_drop</span>
                                            <div class="divider-v"></div>
                                            <div class="pill-text">
                                                <span class="pill-label">KUMPUL</span>
                                                <strong class="pill-value">{{ $event->meeting_point ?? '—' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="flip-hint">klik untuk detail lokasi ↻</span>
                                </div>
                            </div>

                            {{-- Sisi belakang: preview lokasi --}}
                            <div class="flip-card-back">
                                <div class="card-border-frame">
                                    <div class="card-header" style="margin-bottom: 12px;">
                                        <span class="event-category">PREVIEW LOKASI</span>
                                        <span class="event-badge">{{ $event->location }}</span>
                                    </div>
                                    <div class="map-preview-box" @click.stop>
                                        <iframe
                                            src="https://maps.google.com/maps?q={{ urlencode($event->location) }}&t=&z=12&ie=UTF8&iwloc=&output=embed"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                            title="Peta {{ $event->location }}">
                                        </iframe>
                                    </div>
                                    <a
                                        href="{{ $event->mapsLink() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-maps"
                                        @click.stop
                                    >
                                        <span class="material-symbols-outlined">open_in_new</span> BUKA RUTE DI GOOGLE MAPS
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="font-body text-body-lg text-on-secondary/85 text-center py-gutter-xl">Belum ada jadwal ride — nantikan pengumuman berikutnya.</p>
                @endforelse
                </div>
            </div>

            {{-- Indikator posisi slider: jumlah titik = jumlah posisi slide --}}
            <div class="event-dots lg:hidden" x-show="count > perView" aria-label="Posisi kartu">
                <template x-for="dot in count - perView + 1" :key="dot">
                    <button
                        type="button"
                        class="event-dot"
                        :class="{ 'is-active': index === dot - 1 }"
                        @click="index = dot - 1; apply()"
                        :aria-label="'Ke kartu ' + dot"
                    ></button>
                </template>
            </div>
        </div>
    </div>
</section>
