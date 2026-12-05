{{-- Section Chapters & Riders: filter per chapter, kartu rider, dan modal peta sebaran. --}}
{{-- Var: $chapters (Collection<Chapter> dengan relasi members) --}}
@php
    $mapCoords = [
        'Jakarta' => [242, 266],
        'Bandung' => [268, 280],
        'Yogyakarta' => [332, 292],
        'Surabaya' => [382, 284],
        'Bali' => [438, 304],
        'Makassar' => [526, 234],
    ];
    $initials = function (string $name): string {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->slice(0, 2)
            ->implode('');
    };
@endphp

<section id="chapters" class="py-section bg-surface-container-low border-y border-outline-variant scroll-mt-20" x-data="{ filter: 'Semua' }">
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
                @click="filter = 'Semua'"
                :class="filter === 'Semua' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-primary'"
                class="px-5 py-2 font-label text-label-lg uppercase transition-colors duration-state-change shrink-0"
            >
                Semua
            </button>
            @foreach ($chapters as $chapter)
                <button
                    type="button"
                    @click="filter = '{{ $chapter->name }}'"
                    :class="filter === '{{ $chapter->name }}' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-primary'"
                    class="px-5 py-2 font-label text-label-lg uppercase transition-colors duration-state-change shrink-0"
                >
                    {{ $chapter->name }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            @foreach ($chapters as $chapter)
                @foreach ($chapter->members as $rider)
                    <div
                        class="bg-surface border border-outline-variant p-gutter-md hover:border-primary transition-colors duration-state-change h-full flex flex-col justify-between gap-gutter-md"
                        x-show="filter === 'Semua' || filter === '{{ $chapter->name }}'"
                    >
                        <div class="flex items-center gap-gutter-sm">
                            <div class="w-11 h-11 bg-brand-soft text-on-brand-soft font-title text-title-md flex items-center justify-center shrink-0">
                                {{ $initials($rider->name) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-title text-title-md text-on-surface truncate">{{ $rider->name }}</div>
                                <div class="font-body text-body-md text-on-surface-variant">Chapter {{ $chapter->name }}</div>
                            </div>
                        </div>
                        <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-xs">
                            <span class="px-2.5 py-1 bg-brand-soft text-on-brand-soft font-label text-label-sm uppercase">{{ $rider->bike }}</span>
                            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $rider->member_code }}</span>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- Modal: Peta Sebaran Chapter --}}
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
                    <h3 class="font-title text-title-lg uppercase text-on-surface">Peta Sebaran Chapter Nusantara</h3>
                    <p class="font-body text-body-md text-on-surface-variant">Pilih titik oranye untuk melihat jumlah rider &amp; basecamp.</p>
                </div>
                <button type="button" @click="mapOpen = false" class="text-on-surface-variant hover:text-on-surface text-title-lg" aria-label="Tutup">&times;</button>
            </div>
            <div class="p-gutter-md bg-surface-container-low">
                <svg viewBox="0 0 640 330" class="w-full h-auto" aria-hidden="true">
                    <path d="M70,70 L110,95 L180,195 L210,245 L192,255 L145,195 L80,110 Z" fill="#ECEEF2" />
                    <path d="M225,260 L345,275 L415,280 L418,296 L345,296 L224,274 Z" fill="#ECEEF2" />
                    <path d="M426,294 L455,296 L453,308 L425,305 Z" fill="#ECEEF2" />
                    <path d="M330,100 L405,90 L445,130 L435,195 L380,210 L325,165 Z" fill="#ECEEF2" />
                    <path d="M495,145 L545,130 L560,148 L538,185 L548,215 L525,245 L510,235 L516,185 Z" fill="#ECEEF2" />

                    @foreach ($chapters as $chapter)
                        @continue(! isset($mapCoords[$chapter->name]))
                        <g class="cursor-pointer" @click="selected = '{{ $chapter->name }}'">
                            <circle
                                cx="{{ $mapCoords[$chapter->name][0] }}"
                                cy="{{ $mapCoords[$chapter->name][1] }}"
                                r="11" fill="none" stroke="#F96400" stroke-width="2"
                                class="pin-pulse"
                                x-show="selected === '{{ $chapter->name }}'"
                            />
                            <circle
                                cx="{{ $mapCoords[$chapter->name][0] }}"
                                cy="{{ $mapCoords[$chapter->name][1] }}"
                                :r="selected === '{{ $chapter->name }}' ? 6.5 : 5"
                                fill="#F96400" stroke="#FFFFFF" stroke-width="2"
                            />
                            <text
                                x="{{ $mapCoords[$chapter->name][0] }}"
                                y="{{ $mapCoords[$chapter->name][1] - 11 }}"
                                text-anchor="middle" fill="#161616" font-size="10" font-weight="500"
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
