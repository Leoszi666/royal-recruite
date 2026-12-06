{{-- Docked info bar: three community stats and the next sunmori event. --}}
{{-- Vars: $stats (array: chapters, riders, next_ride), $nextEvent (?App\Models\Event) --}}
<section class="info-bar-wrapper" aria-label="Statistik komunitas dan agenda terdekat">
    <div class="info-bar-container">
        <div class="info-bar-grid">
            <div class="stats-group">
                <div class="stat-cell">
                    <div class="stat-label">Chapter</div>
                    <div class="stat-value">{{ $stats['chapters'] }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-label">Riders</div>
                    <div class="stat-value">{{ $stats['riders'] }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-label">Next Ride</div>
                    <div class="stat-value">{{ $stats['next_ride'] }}</div>
                </div>
            </div>

            @if ($nextEvent)
                <a href="#kegiatan" class="next-ride-link">
                    <div class="next-ride-left">
                        <div class="next-ride-thumb">
                            <img src="{{ asset($nextEvent->image_path ?? 'assets/classic-chrome-d.jpg') }}" alt="{{ $nextEvent->title }}" />
                        </div>
                        <div class="next-ride-meta">
                            <div class="next-ride-kicker">Next Sunmori</div>
                            <div class="next-ride-title">{{ $nextEvent->title }} · {{ $nextEvent->event_date->locale('id')->translatedFormat('d M') }}</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined next-ride-arrow" aria-hidden="true">arrow_forward</span>
                </a>
            @endif
        </div>
    </div>
</section>
