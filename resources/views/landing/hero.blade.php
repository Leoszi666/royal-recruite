{{-- Hero slider: slide dari tabel hero_slides, crossfade + auto-advance 6 detik. --}}
{{-- Var: $heroSlides (Collection<HeroSlide>, dijamin tidak kosong dari HomeController) --}}
<section
    class="relative"
    x-data="{
        active: 0,
        total: {{ $heroSlides->count() }},
        timer: null,
        go(i) { this.active = (i + this.total) % this.total; this.start(); },
        next() { this.go(this.active + 1); },
        prev() { this.go(this.active - 1); },
        start() {
            clearInterval(this.timer);
            this.timer = setInterval(() => { this.active = (this.active + 1) % this.total; }, 6000);
        }
    }"
    x-init="start()"
>
    <div class="relative h-[560px] lg:h-[640px] overflow-hidden bg-secondary">
        @foreach ($heroSlides as $i => $slide)
            <img
                src="{{ asset($slide->image_path) }}"
                alt="{{ $slide->title }}"
                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ease-out @if($i !== 0) opacity-0 @endif"
                :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0'"
            />
        @endforeach

        <div class="absolute inset-0 bg-gradient-to-t from-secondary/85 via-secondary/45 to-secondary/10"></div>

        <div class="relative h-full max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl flex flex-col justify-end pb-gutter-xl">
            <div class="grid">
                @foreach ($heroSlides as $i => $slide)
                    <div
                        class="col-start-1 row-start-1 transition-all duration-700 ease-out"
                        :class="active === {{ $i }} ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2 pointer-events-none'"
                    >
                        @if ($i === 0)
                            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-secondary uppercase mt-gutter-xs">{{ $slide->title }}</h1>
                        @else
                            <p class="font-display text-display-lg-mobile lg:text-display-lg text-on-secondary uppercase mt-gutter-xs">{{ $slide->title }}</p>
                        @endif
                        <p class="font-body text-body-lg text-on-secondary/85 max-w-xl mt-gutter-sm">{{ $slide->description }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-gutter-sm mt-gutter-lg">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('home').'#iuran' }}" class="px-6 py-3 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Gabung Chapter</a>
                @endauth
                <a href="#kegiatan" class="px-6 py-3 border border-on-secondary/60 text-on-secondary font-label text-label-lg uppercase hover:bg-on-secondary hover:text-secondary transition-colors flex items-center">Lihat Kegiatan</a>
            </div>
        </div>

        <button
            type="button"
            @click="prev()"
            class="absolute left-gutter-md lg:left-gutter-xl top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-surface/60 backdrop-blur-sm shadow-sm flex items-center justify-center text-on-surface hover:bg-primary hover:text-on-primary transition-colors"
            aria-label="Slide Sebelumnya"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
        </button>
        <button
            type="button"
            @click="next()"
            class="absolute right-gutter-md lg:right-gutter-xl top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-surface/60 backdrop-blur-sm shadow-sm flex items-center justify-center text-on-surface hover:bg-primary hover:text-on-primary transition-colors"
            aria-label="Slide Berikutnya"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
        </button>
    </div>
</section>
