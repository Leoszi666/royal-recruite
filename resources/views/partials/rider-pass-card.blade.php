{{-- Nilai kontekstual: --}}
{{-- $member  : ?App\Models\Member  (profil member milik user yang login) --}}
{{-- $card    : ?App\Models\MembershipCard (kartu terbaru milik member) --}}
{{-- $chapters: Collection<Chapter> (chapter aktif, untuk form aktivasi) --}}
{{-- $bikeModels: array<string> (config royalrecruite.bike_models) --}}

@php
    $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
    $cardDate = function ($date = null) use ($months) {
        if (! $date) {
            return '-- . -- . ----';
        }

        return $months[$date->month - 1].'. '.str_pad((string) $date->day, 2, '0', STR_PAD_LEFT).'. '.$date->year;
    };
    $hasUser = auth()->check();
    $hasMember = (bool) $member;
    $hasCard = (bool) $card;
    $isExpired = $hasCard && $card->isExpired();
    $chapterLabel = 'Royal Recruite Nusantara'.($hasMember ? ' — Chapter '.$member->chapter->name : '').' · Indonesia';
@endphp

<div class="rp-flip-stage w-full">
    <div id="rp-flip-inner" class="rp-flip-inner">
        <!-- Sisi depan: kartu member -->
        <div class="rp-card-stage">
            <div class="rp-id-card">
                <header class="rp-id-card-header">
                    <div class="brand-badge">
                        <img src="{{ asset('assets/royal_recruite_wordmark_text_svg_transparan.svg') }}" alt="Royal Recruite Wordmark">
                    </div>
                    <div class="header-title-block">
                        <h3>member card</h3>
                        <p>{!! $chapterLabel !!}</p>
                    </div>
                </header>

                <div class="card-body">
                    <svg class="map-watermark" viewBox="0 0 340 200" fill="#8C929C" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25 55 L58 32 L104 38 L112 65 L82 95 L54 90 L38 78 Z"></path>
                        <path d="M72 105 L98 112 L108 145 L88 182 L70 165 L64 132 Z"></path>
                        <path d="M148 34 L212 22 L278 34 L298 62 L274 96 L236 98 L208 82 L175 94 L152 72 Z"></path>
                        <path d="M158 98 L198 96 L214 128 L196 168 L174 166 L154 132 Z"></path>
                        <path d="M238 118 L278 122 L292 146 L266 158 L242 142 Z"></path>
                    </svg>

                    <div class="photo-col">
                        <div class="{{ $hasCard ? 'photo-frame-active' : 'photo-frame' }}">
                            <div class="bracket-tl"></div>
                            <div class="bracket-br"></div>
                            @if ($hasMember && $member->photo_path)
                                <img src="{{ asset('storage/'.$member->photo_path) }}" alt="Foto {{ $member->name }}" class="h-full w-full object-cover">
                            @elseif($hasCard)
                                <svg width="142" height="168" viewBox="0 0 142 168" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Foto Anggota">
                                    <path d="M12 168C14 130 36 112 71 112C106 112 128 130 130 168H12Z" fill="#1E2022"></path>
                                    <path d="M51 114L71 136L91 114" stroke="#D93B1F" stroke-width="3" fill="none"></path>
                                    <rect x="59" y="92" width="24" height="24" rx="4" fill="#2B2E33"></rect>
                                    <path d="M37 64C37 36 52 20 71 20C90 20 105 36 105 64V80C105 94 90 104 71 104C52 104 37 94 37 80V64Z" fill="#1E2022"></path>
                                    <path d="M44 58C44 52 54 48 71 48C88 48 98 52 98 58V67C98 72 86 75 71 75C56 75 44 72 44 67V58Z" fill="#0D0E10" stroke="#D93B1F" stroke-width="2"></path>
                                </svg>
                            @else
                                <svg width="86" height="96" viewBox="0 0 86 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Slot Foto Anggota Kosong">
                                    <circle cx="43" cy="30" r="18" stroke="#9CA3AF" stroke-width="2" stroke-dasharray="4 4"></circle>
                                    <path d="M11 88C13 64 25 54 43 54C61 54 73 64 75 88" stroke="#9CA3AF" stroke-width="2" stroke-dasharray="4 4"></path>
                                </svg>
                                <span class="empty-photo-label">Belum Terdaftar</span>
                            @endif
                        </div>

                        <div class="member-id-block">
                            <div class="{{ $hasCard ? 'member-id-code-active' : 'member-id-code' }}">{{ $member?->member_code ?? 'RR-___' }}</div>
                            <div class="member-id-label">MEMBER ID Number</div>
                        </div>
                    </div>

                    <div class="info-col">
                        <div class="ribbon-wrap">
                            <div class="ribbon">
                                <div class="{{ $hasCard ? 'ribbon-val-active' : 'ribbon-val-empty' }}">{{ $member?->name ?? '--------------' }}</div>
                                <div class="ribbon-lbl">NAME</div>
                            </div>
                        </div>

                        <div class="ribbon-wrap">
                            <div class="ribbon">
                                <div class="{{ $hasCard ? 'ribbon-val-active' : 'ribbon-val-empty' }}">{{ $cardDate($card?->issued_at) }}</div>
                                <div class="ribbon-lbl">DATE OF ISSUED</div>
                            </div>
                        </div>

                        <div class="ribbon-wrap">
                            <div class="ribbon">
                                <div class="{{ $hasCard ? 'ribbon-val-active' : 'ribbon-val-empty' }}">{{ $cardDate($card?->expired_at) }}</div>
                                <div class="ribbon-lbl">DATE EXPIRED</div>
                            </div>
                        </div>

                        @if ($hasCard)
                            <div class="barcode-active">
                                <svg width="224" height="44" viewBox="0 0 224 44" fill="#111315" xmlns="http://www.w3.org/2000/svg" aria-label="Barcode Keanggotaan">
                                    <rect x="0" y="0" width="4" height="44"></rect><rect x="7" y="0" width="2" height="44"></rect><rect x="12" y="0" width="6" height="44"></rect><rect x="21" y="0" width="2" height="44"></rect><rect x="26" y="0" width="4" height="44"></rect><rect x="34" y="0" width="2" height="44"></rect><rect x="39" y="0" width="5" height="44"></rect><rect x="48" y="0" width="3" height="44"></rect><rect x="54" y="0" width="2" height="44"></rect><rect x="60" y="0" width="6" height="44"></rect><rect x="70" y="0" width="2" height="44"></rect><rect x="75" y="0" width="4" height="44"></rect><rect x="83" y="0" width="2" height="44"></rect><rect x="88" y="0" width="5" height="44"></rect><rect x="97" y="0" width="2" height="44"></rect><rect x="103" y="0" width="4" height="44"></rect><rect x="110" y="0" width="6" height="44"></rect><rect x="120" y="0" width="2" height="44"></rect><rect x="125" y="0" width="3" height="44"></rect><rect x="132" y="0" width="5" height="44"></rect><rect x="141" y="0" width="2" height="44"></rect><rect x="147" y="0" width="4" height="44"></rect><rect x="155" y="0" width="6" height="44"></rect><rect x="165" y="0" width="2" height="44"></rect><rect x="171" y="0" width="3" height="44"></rect><rect x="178" y="0" width="5" height="44"></rect><rect x="187" y="0" width="2" height="44"></rect><rect x="193" y="0" width="4" height="44"></rect><rect x="201" y="0" width="2" height="44"></rect><rect x="207" y="0" width="5" height="44"></rect><rect x="216" y="0" width="3" height="44"></rect><rect x="221" y="0" width="3" height="44"></rect>
                                </svg>
                            </div>
                        @else
                            <div class="barcode-empty">
                                BELUM AKTIF · MENUNGGU REGISTRASI
                            </div>
                        @endif
                    </div>

                    <div class="right-col">
                        <img src="{{ asset('assets/motor-rider.png') }}" alt="Pengendara Royal Enfield" style="height: 215px; width: auto; object-fit: contain; display: block;">
                    </div>

                    <svg class="corner-accent" viewBox="0 0 245 66" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M55 66L92 6H245V66H55Z" fill="#0D0E10"></path>
                        <path d="M51 66L89 4H245" stroke="#D93B1F" stroke-width="3"></path>
                    </svg>

                    @if ($hasMember && $member->signature_path)
                        <div class="signature-active">
                            <img src="{{ asset('storage/'.$member->signature_path) }}" alt="Tanda tangan {{ $member->name }}" class="max-h-[42px] object-contain">
                        </div>
                    @elseif($hasCard)
                        <div class="signature-active">
                            <svg width="136" height="42" viewBox="0 0 140 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Tanda Tangan Anggota">
                                <path d="M12 31C22 14 34 8 38 14C41 19 25 28 22 33C19 37 32 32 45 24C52 20 55 17 58 21C60 25 53 31 62 28C71 25 82 14 91 9C96 6 93 20 84 31C79 37 94 27 104 22C111 19 109 27 118 24C125 22 129 19 133 17" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    @else
                        <div class="signature-empty">Tanda Tangan</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sisi belakang: aktivasi / perpanjang / menunggu / gabung chapter -->
        <div class="rp-flip-face-back">
            @if (! $hasUser)
                {{-- Tamu: form pengajuan Gabung Chapter (pindah dari halaman /gabung) --}}
                <div class="rp-form-stage">
                    <form method="POST" action="{{ route('join.store') }}" enctype="multipart/form-data" class="rp-form-card">
                        @csrf
                        <div class="form-head">
                            <div>
                                <h3>Gabung Chapter</h3>
                            </div>
                            <span class="form-head-tag">Rider Pass</span>
                        </div>
                        <div class="form-body">
                            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr;">
                                <div class="field">
                                    <label for="join-name">Nama Lengkap</label>
                                    <input id="join-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama sesuai KTP">
                                </div>
                                <div class="field">
                                    <label for="join-phone">Nomor WhatsApp</label>
                                    <input id="join-phone" name="phone" type="text" value="{{ old('phone') }}" required placeholder="08xx xxxx xxxx">
                                </div>
                                <div class="field">
                                    <label for="join-email">Email</label>
                                    <input id="join-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@anda.com">
                                </div>
                                <div class="field">
                                    <label for="join-bike">Model Royal Enfield</label>
                                    <select id="join-bike" name="bike" required>
                                        @foreach ($bikeModels as $model)
                                            <option value="{{ $model }}" @selected(old('bike') === $model)>{{ $model }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label for="join-chapter">Chapter</label>
                                    <select id="join-chapter" name="chapter_id" required>
                                        @foreach ($chapters as $chapter)
                                            <option value="{{ $chapter->id }}" @selected(old('chapter_id') == $chapter->id)>{{ $chapter->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label for="join-password">Password</label>
                                    <input id="join-password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                                </div>
                                <div class="field">
                                    <label for="join-password-confirmation">Konfirmasi Password</label>
                                    <input id="join-password-confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password">
                                </div>
                                <div class="field" style="grid-column: span 2;">
                                    <label for="join-stnk">Unggah STNK (opsional, maks 4 MB — JPG/PNG/WEBP/PDF)</label>
                                    <input id="join-stnk" name="stnk" type="file">
                                </div>
                            </div>
                            <button type="submit" class="form-submit">Kirim Pengajuan</button>
                        </div>
                    </form>
                </div>
            @elseif(! $hasMember)
                {{-- Belum terhubung ke profil member: admin belum menyetujui / membuat profil --}}
                <div class="rp-form-stage">
                    <div class="rp-form-card">
                        <div class="form-head">
                            <div>
                                <h3>Menunggu Persetujuan</h3>
                                <p>Profil keanggotaan Anda belum dibuat oleh pengurus</p>
                            </div>
                            <span class="form-head-tag">Rider Pass</span>
                        </div>
                        <div class="form-body">
                            <p class="form-note" style="margin-top: 0;">
                                Rider Pass hanya dapat diaktifkan setelah pengajuan keanggotaan disetujui
                                dan profil rider diterbitkan oleh pengurus.
                            </p>
                            <div class="renew-rows" style="margin-top: 14px;">
                                <div class="renew-row"><span>Status</span><b>Menunggu Admin</b></div>
                                <div class="renew-row"><span>Akun</span><b>{{ auth()->user()->email }}</b></div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(! $hasCard)
                {{-- Aktivasi Rider Pass --}}
                <div class="rp-form-stage">
                    <form method="POST" action="{{ route('membership.activate') }}" class="rp-form-card">
                        @csrf
                        <div class="form-head">
                            <div>
                                <h3>Aktivasi Keanggotaan</h3>
                                <p>Lengkapi data untuk menerbitkan kartu member digital Anda</p>
                            </div>
                            <span class="form-head-tag">Rider Pass</span>
                        </div>
                        <div class="form-body">
                            <div class="form-grid">
                                <div class="field">
                                    <label for="activate-name">Nama Lengkap</label>
                                    <input id="activate-name" name="name" type="text" value="{{ old('name', $member->name) }}" required autocomplete="name" placeholder="Nama sesuai KTP">
                                </div>
                                <div class="field">
                                    <label for="activate-phone">Nomor WhatsApp</label>
                                    <input id="activate-phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}" required placeholder="08xx xxxx xxxx">
                                </div>
                                <div class="field">
                                    <label for="activate-bike">Model Royal Enfield</label>
                                    <select id="activate-bike" name="bike" required>
                                        @foreach ($bikeModels as $model)
                                            <option value="{{ $model }}" @selected(old('bike', $member->bike) === $model)>{{ $model }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label for="activate-chapter">Chapter</label>
                                    <select id="activate-chapter" name="chapter_id" required>
                                        @foreach ($chapters as $chapter)
                                            <option value="{{ $chapter->id }}" @selected((string) old('chapter_id', $member->chapter_id) === (string) $chapter->id)>{{ $chapter->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <p class="form-note">Data digunakan untuk penerbitan nomor member dan konfirmasi via WhatsApp. Membership berlaku 1 tahun sejak kartu diterbitkan.</p>
                            <button type="submit" class="form-submit">Aktifkan Rider Pass</button>
                        </div>
                    </form>
                </div>
            @else
                {{-- Perpanjang membership --}}
                <div class="rp-form-stage">
                    <form method="POST" action="{{ route('membership.renew') }}" class="rp-form-card">
                        @csrf
                        <div class="form-head">
                            <div>
                                <h3>Perpanjang Membership</h3>
                                <p>Konfirmasi perpanjangan membership tahunan Anda</p>
                            </div>
                            <span class="form-head-tag">Rider Pass</span>
                        </div>
                        <div class="form-body">
                            <div class="renew-rows">
                                <div class="renew-row"><span>Nama</span><b>{{ $member->name }}</b></div>
                                <div class="renew-row"><span>Nomor Member</span><b>{{ $member->member_code }}</b></div>
                                <div class="renew-row"><span>Berlaku Hingga</span><b>{{ $cardDate($card->expired_at) }}</b></div>
                            </div>
                            <p class="form-note">Perpanjangan menambah 1 tahun dari masa berlaku aktif dan sudah termasuk patch tahunan.</p>
                            <button type="submit" class="form-submit">Perpanjang 1 Tahun</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Tombol aksi flip -->
<div class="mt-6 w-full flex flex-col items-center gap-2">
    @if ($hasUser)
        <button id="rp-action-btn" type="button" onclick="toggleRiderPass()" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
            {{ $hasCard ? 'Perpanjang Membership' : 'Dapatkan Membership' }}
        </button>
        @if ($hasCard)
            <div class="text-sm font-semibold {{ $isExpired ? 'text-[#c93318]' : 'text-gray-500' }}">
                {{ $isExpired
                    ? 'Membership kedaluwarsa sejak '.$cardDate($card->expired_at)
                    : 'Membership aktif · berlaku hingga '.$cardDate($card->expired_at) }}
            </div>
            <button type="button" @click="editOpen = true" class="text-xs font-semibold uppercase tracking-widest text-gray-500 underline hover:text-[#F96400]">
                Kelola foto & tanda tangan
            </button>
        @endif
    @else
        <button id="rp-action-btn" type="button" onclick="toggleRiderPass()" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
            Dapatkan Membership
        </button>
    @endif
</div>

<script>
    function scaleRiderPassStage() {
        document.querySelectorAll('.rp-card-stage, .rp-form-stage').forEach(function (stage) {
            var fixed = stage.querySelector('.rp-id-card, .rp-form-card');
            if (!fixed) return;
            var scale = Math.min(1, stage.clientWidth / 720);
            fixed.style.transform = 'scale(' + scale + ')';
            stage.style.height = Math.round(412 * scale) + 'px';
        });
    }

    function toggleRiderPass() {
        var inner = document.getElementById('rp-flip-inner');
        if (!inner) return;
        inner.classList.toggle('show-back');
        var btn = document.getElementById('rp-action-btn');
        var showBack = inner.classList.contains('show-back');
        if (btn) btn.textContent = showBack ? 'Kembali' : "{{ $hasUser ? ($hasCard ? 'Perpanjang Membership' : 'Dapatkan Membership') : 'Dapatkan Membership' }}";
        scaleRiderPassStage();
    }

    window.addEventListener('resize', scaleRiderPassStage);
    window.addEventListener('DOMContentLoaded', scaleRiderPassStage);
</script>
