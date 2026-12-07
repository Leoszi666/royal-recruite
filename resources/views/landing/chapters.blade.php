{{-- Section Chapters & Riders: chapter filter, rider cards, and the map modal. --}}
{{-- Var: $chapters (Collection<Chapter> with members) --}}
@php
    // Pin positions on the archipelago map (equirectangular: lon 94–141E, lat 6.5N–11S).
    // Third value = label placement: 'top' (default), 'bottom' or 'left' of the pin.
    $mapCoords = [
        'Jakarta' => [191, 223, 'left'],
        'Bandung' => [201, 234, 'bottom'],
        'Yogyakarta' => [236, 249, 'bottom'],
        'Surabaya' => [265, 241, 'top'],
        'Bali' => [296, 260, 'top'],
        'Makassar' => [349, 206, 'bottom'],
    ];
    $initials = function (string $name): string {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->slice(0, 2)
            ->implode('');
    };
    // Rider counts per chapter for the paginated slide (8 cards per page).
    $riderCounts = ['Semua' => $chapters->sum(fn ($chapter) => $chapter->members->count())];
    foreach ($chapters as $chapter) {
        $riderCounts[$chapter->name] = $chapter->members->count();
    }
@endphp

<section
    id="chapters"
    class="py-section bg-surface-container-low border-y border-outline-variant scroll-mt-20"
    x-data="{
        filter: 'Semua',
        page: 0,
        cols: 4,
        rows: 2,
        counts: @js($riderCounts),
        get perPage() { return this.cols * this.rows },
        get total() { return this.counts[this.filter] ?? 0 },
        get pages() { return Math.max(1, Math.ceil(this.total / this.perPage)) },
        prev() { if (this.page > 0) this.page-- },
        next() { if (this.page < this.pages - 1) this.page++ },
        init() {
            // Match the Tailwind breakpoints of the grid (sm: 2 cols, lg: 4 cols)
            // so the slide always shows at most 2 rows.
            const updateCols = () => {
                const width = window.innerWidth;
                this.cols = width >= 1024 ? 4 : (width >= 640 ? 2 : 1);
                if (this.page > this.pages - 1) this.page = this.pages - 1;
            };
            updateCols();
            window.addEventListener('resize', updateCols);
        },
    }"
>
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-lg">
            <h2 class="font-headline text-headline-lg uppercase text-on-surface mt-1">Chapters &amp; Riders</h2>
            <button
                type="button"
                @click="mapOpen = true"
                class="px-5 py-2.5 bg-surface border border-outline-variant text-on-surface font-label text-label-lg uppercase hover:border-primary transition-colors flex items-center gap-gutter-sm"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span>
                Buka Peta Sebaran
            </button>
        </div>

        <div class="flex gap-gutter-sm overflow-x-auto pb-gutter-sm mb-gutter-md">
            <button
                type="button"
                @click="filter = 'Semua'; page = 0"
                :class="filter === 'Semua' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-primary'"
                class="px-5 py-2 font-label text-label-lg uppercase transition-colors duration-state-change shrink-0"
            >
                Semua
            </button>
            @foreach ($chapters as $chapter)
                <button
                    type="button"
                    @click="filter = '{{ $chapter->name }}'; page = 0"
                    :class="filter === '{{ $chapter->name }}' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-primary'"
                    class="px-5 py-2 font-label text-label-lg uppercase transition-colors duration-state-change shrink-0"
                >
                    {{ $chapter->name }}
                </button>
            @endforeach
        </div>

        @php $flatIndex = 0; $chapterIndexes = []; @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            @foreach ($chapters as $chapter)
                @php $chapterIndexes[$chapter->name] = 0; @endphp
                @foreach ($chapter->members as $rider)
                    @php $chapterIndex = $chapterIndexes[$chapter->name]; @endphp
                    <div
                        class="bg-surface border border-outline-variant p-gutter-md hover:border-primary transition-colors duration-state-change h-full flex flex-col justify-between gap-gutter-md"
                        x-show="(filter === 'Semua' || filter === '{{ $chapter->name }}') && (filter === 'Semua' ? {{ $flatIndex }} : {{ $chapterIndex }}) >= page * perPage && (filter === 'Semua' ? {{ $flatIndex }} : {{ $chapterIndex }}) < (page + 1) * perPage"
                        x-transition:enter="transition duration-300 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                    >
                        @php
                            $isAdmin = $rider->isAdminProfile();
                            $isKetua = ! $isAdmin && $rider->jabatan === 'ketua_chapter';
                            $isPengurus = ! $isAdmin && $rider->jabatan !== 'member';
                            $avatarClass = match (true) {
                                $isAdmin => 'bg-[#0d0e10] text-white',
                                $isKetua => 'bg-primary text-on-primary',
                                $isPengurus => 'bg-brand-soft text-on-brand-soft border border-primary',
                                default => 'bg-brand-soft text-on-brand-soft',
                            };
                            $chipClass = match (true) {
                                $isAdmin => 'bg-[#0d0e10] text-white',
                                $isKetua => 'bg-primary text-on-primary',
                                default => 'bg-surface text-on-surface-variant border border-outline-variant',
                            };
                        @endphp
                        <div class="flex flex-col items-start gap-gutter-xs">
                            <div class="flex items-center gap-gutter-sm">
                                <div class="w-11 h-11 {{ $avatarClass }} font-title text-title-md flex items-center justify-center shrink-0">
                                    {{ $initials($rider->name) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-title text-title-md text-on-surface truncate">{{ $rider->name }}</div>
                                    <div class="font-body text-body-md text-on-surface-variant">Chapter {{ $chapter->name }}</div>
                                </div>
                            </div>
                            @if ($isAdmin || $isPengurus)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 {{ $chipClass }} font-label text-label-sm uppercase">
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">
                                        {{ $isAdmin ? \App\Models\Member::ADMIN_ICON : \App\Models\Member::JABATAN_ICONS[$rider->jabatan] }}
                                    </span>
                                    {{ $isAdmin ? \App\Models\Member::ADMIN_LABEL : \App\Models\Member::JABATAN_LABELS[$rider->jabatan] }}
                                </span>
                            @endif
                        </div>
                        <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-xs">
                            <span class="px-2.5 py-1 bg-brand-soft text-on-brand-soft font-label text-label-sm uppercase">{{ $rider->bike }}</span>
                            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $rider->member_code }}</span>
                        </div>
                    </div>
                    @php $chapterIndexes[$chapter->name]++; $flatIndex++; @endphp
                @endforeach
            @endforeach
        </div>

        {{-- Paginated slide controls: 8 cards per page (2 rows x 4 columns). --}}
        <div class="mt-gutter-md flex items-center justify-center gap-gutter-md" x-show="pages > 1" x-cloak>
            <button
                type="button"
                @click="prev()"
                :disabled="page === 0"
                class="px-4 py-2 bg-surface border border-outline-variant text-on-surface font-label text-label-lg uppercase hover:border-primary disabled:opacity-40 disabled:hover:border-outline-variant disabled:cursor-not-allowed transition-colors flex items-center gap-gutter-xs"
                aria-label="Halaman sebelumnya"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                Sebelumnya
            </button>
            <span class="font-label text-label-sm uppercase text-on-surface-variant tabular-nums" x-text="`Halaman ${page + 1} dari ${pages}`"></span>
            <button
                type="button"
                @click="next()"
                :disabled="page >= pages - 1"
                class="px-4 py-2 bg-surface border border-outline-variant text-on-surface font-label text-label-lg uppercase hover:border-primary disabled:opacity-40 disabled:hover:border-outline-variant disabled:cursor-not-allowed transition-colors flex items-center gap-gutter-xs"
                aria-label="Halaman berikutnya"
            >
                Berikutnya
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </button>
        </div>
    </div>

    {{-- Modal: chapter map --}}
    <div
        x-cloak
        x-show="mapOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md"
        @keydown.escape.window="mapOpen = false"
        role="dialog"
        aria-modal="true"
        aria-label="Peta Sebaran Chapter"
    >
        <div class="absolute inset-0 bg-secondary/45" @click="mapOpen = false" aria-hidden="true"></div>
        <div class="relative bg-surface border border-outline-variant w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-fade-up">
            <div class="px-gutter-lg py-gutter-md border-b border-outline-variant flex items-center justify-between">
                <div>
                    <h3 class="font-title text-title-lg uppercase text-on-surface">Sebaran Chapter</h3>
                </div>
                <button type="button" @click="mapOpen = false" class="text-on-surface-variant hover:text-on-surface text-title-lg" aria-label="Tutup">&times;</button>
            </div>
            <div class="p-gutter-md bg-surface-container-low">
                <svg viewBox="0 0 640 330" class="w-full h-auto" aria-hidden="true">
                    {{-- Simplified Indonesian archipelago: Sumatra, Java, Nusa Tenggara, Borneo, Sulawesi, Maluku, Papua --}}
                    <path d="M45,35 L70,46 L95,70 L128,114 L154,146 L165,170 L172,198 L179,218 L149,204 L129,177 L115,148 L99,116 L74,79 Z" fill="#ECEEF2" />
                    <path d="M176,157 L188,158 L190,166 L179,167 Z" fill="#ECEEF2" />
                    <path d="M199,167 L209,166 L211,174 L201,175 Z" fill="#ECEEF2" />
                    <path d="M171,232 L191,222 L212,231 L216,235 L229,231 L263,239 L286,259 L233,254 L214,247 L187,236 Z" fill="#ECEEF2" />
                    <path d="M268,232 L283,229 L287,235 L274,238 Z" fill="#ECEEF2" />
                    <path d="M291,253 L301,252 L304,262 L296,266 L290,261 Z" fill="#ECEEF2" />
                    <path d="M307,255 L314,254 L316,262 L309,264 Z" fill="#ECEEF2" />
                    <path d="M320,256 L342,257 L346,264 L330,268 L318,263 Z" fill="#ECEEF2" />
                    <path d="M353,258 L392,258 L396,264 L370,270 L354,265 Z" fill="#ECEEF2" />
                    <path d="M354,275 L366,274 L368,282 L357,283 Z" fill="#ECEEF2" />
                    <path d="M418,257 L398,268 L376,284 L382,290 L403,276 L420,263 Z" fill="#ECEEF2" />
                    <path d="M223,124 L217,95 L268,52 L316,28 L344,42 L345,100 L326,178 L291,180 L235,159 Z" fill="#ECEEF2" />
                    <path d="M352,138 L362,112 L400,92 L418,96 L409,106 L376,122 L404,112 L402,124 L380,130 L392,150 L389,178 L393,188 L381,191 L370,168 L358,194 L347,200 L344,190 L354,158 L348,148 Z" fill="#ECEEF2" />
                    <path d="M434,94 L444,88 L448,98 L440,102 L442,112 L432,108 Z" fill="#ECEEF2" />
                    <path d="M409,173 L423,172 L425,181 L411,182 Z" fill="#ECEEF2" />
                    <path d="M444,170 L484,169 L487,177 L448,178 Z" fill="#ECEEF2" />
                    <path d="M498,164 L519,138 L551,161 L595,159 L620,164 L620,254 L590,250 L566,220 L542,191 L511,178 Z" fill="#ECEEF2" />

                    @foreach ($chapters as $chapter)
                        @continue(! isset($mapCoords[$chapter->name]))
                        @php
                            [$pinX, $pinY] = $mapCoords[$chapter->name];
                            $labelPos = $mapCoords[$chapter->name][2] ?? 'top';
                        @endphp
                        <g class="cursor-pointer" @click="selected = '{{ $chapter->name }}'">
                            <circle
                                cx="{{ $pinX }}"
                                cy="{{ $pinY }}"
                                r="11" fill="none" stroke="#F96400" stroke-width="2"
                                class="pin-pulse"
                                x-show="selected === '{{ $chapter->name }}'"
                            />
                            <circle
                                cx="{{ $pinX }}"
                                cy="{{ $pinY }}"
                                :r="selected === '{{ $chapter->name }}' ? 6.5 : 5"
                                fill="#F96400" stroke="#FFFFFF" stroke-width="2"
                            />
                            <text
                                x="{{ $labelPos === 'left' ? $pinX - 9 : $pinX }}"
                                y="{{ match ($labelPos) { 'top' => $pinY - 11, 'bottom' => $pinY + 17, default => $pinY + 4 } }}"
                                text-anchor="{{ $labelPos === 'left' ? 'end' : 'middle' }}" fill="#161616" font-size="10" font-weight="500"
                            >{{ $chapter->name }}</text>
                        </g>
                    @endforeach
                </svg>
            </div>
            <div class="p-gutter-md bg-surface flex items-center justify-between gap-gutter-md">
                @foreach ($chapters as $chapter)
                    @continue(! isset($mapCoords[$chapter->name]))
                    <div x-show="selected === '{{ $chapter->name }}'" class="flex items-center justify-between gap-gutter-md w-full">
                        <div>
                            <div class="font-label text-label-sm text-on-brand-soft uppercase">Chapter {{ $chapter->name }}</div>
                            <div class="font-title text-title-md text-on-surface mt-0.5">{{ $chapter->basecamp }}</div>
                            @php $ketua = $chapter->members->firstWhere('jabatan', 'ketua_chapter'); @endphp
                            @if ($ketua)
                                <div class="font-label text-label-sm text-on-surface-variant uppercase mt-0.5">Ketua: {{ $ketua->name }}</div>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="font-headline text-headline-md text-on-surface font-extrabold tabular-nums">{{ $chapter->members->count() }}</div>
                            <div class="font-label text-label-sm text-on-surface-variant uppercase">Riders Aktif</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
