<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            Rider Pass
        </h2>
        <p class="text-sm text-gray-500">Kartu keanggotaan digital Royal Recruite Nusantara</p>
    </x-slot>

    @php
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
        $cardDate = function ($date = null) use ($months) {
            if (! $date) {
                return '-- . -- . ----';
            }

            return $months[$date->month - 1].'. '.str_pad((string) $date->day, 2, '0', STR_PAD_LEFT).'. '.$date->year;
        };
        $hasMember = (bool) $member;
        $hasCard = (bool) $card;
        $isExpired = $hasCard && $card->isExpired();
        $chapterLabel = 'Royal Recruite Nusantara'.($hasMember ? ' — Chapter '.$member->chapter->name : '').' · Indonesia';
    @endphp

    <div class="py-10">
        <div class="max-w-[760px] mx-auto px-4 sm:px-6">

            @if (session('status'))
                <div class="mb-6 border-l-4 border-green-500 bg-white p-4 text-sm font-semibold text-green-700 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 border-l-4 border-[#d93b1f] bg-white p-4 text-sm font-semibold text-[#c93318] shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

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

                    <!-- Sisi belakang: aktivasi / perpanjang / menunggu -->
                    <div class="rp-flip-face-back">
                        @if (! $hasMember)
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
                                            <div class="renew-row"><span>Akun</span><b>{{ $request->user()->email }}</b></div>
                                        </div>
                                        <a href="{{ route('join.create') }}" class="form-submit flex items-center justify-center no-underline" style="text-decoration: none;">Ajukan Gabung Chapter</a>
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
                <button id="rp-action-btn" type="button" onclick="toggleRiderPass()" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                    {{ $hasCard ? 'Perpanjang Membership' : 'Dapatkan Membership' }}
                </button>
                @if ($hasCard)
                    <div class="text-sm font-semibold {{ $isExpired ? 'text-[#c93318]' : 'text-gray-500' }}">
                        {{ $isExpired
                            ? 'Membership kedaluwarsa sejak '.$cardDate($card->expired_at)
                            : 'Membership aktif · berlaku hingga '.$cardDate($card->expired_at) }}
                    </div>
                    <a href="{{ route('membership.edit') }}" class="text-xs font-semibold uppercase tracking-widest text-gray-500 underline hover:text-[#F96400]">
                        Kelola foto & tanda tangan
                    </a>
                @endif
            </div>
        </div>
    </div>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Montserrat:wght@700;800&family=Open+Sans:wght@600;700&family=Red+Hat+Mono:wght@600;700&display=swap" rel="stylesheet">

    <style>
        .rp-flip-stage { perspective: 1600px; }
        .rp-flip-inner { position: relative; transition: transform 0.28s ease-in-out; }
        .rp-flip-face-back { display: none; }
        .rp-flip-inner.show-back .rp-flip-face-back { display: block; }
        .rp-flip-inner.show-back > .rp-card-stage { display: none; }

        .rp-card-stage {
            position: relative;
            width: 100%;
            max-width: 720px;
            aspect-ratio: 720 / 412;
            overflow: hidden;
            margin: 0 auto;
        }
        .rp-id-card {
            position: absolute;
            top: 0;
            left: 0;
            width: 720px;
            height: 412px;
            transform-origin: top left;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e2e5eb;
            font-family: 'Open Sans', sans-serif;
        }
        .rp-id-card-header {
            position: relative;
            height: 92px;
            background: #0d0e10;
            border-bottom: 3px solid #d93b1f;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            flex-shrink: 0;
        }
        .rp-id-card-header .brand-badge {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
        }
        .rp-id-card-header .brand-badge img { height: 40px; width: auto; display: block; object-fit: contain; }
        .rp-id-card-header .header-title-block { position: relative; z-index: 2; text-align: right; color: #ffffff; }
        .rp-id-card-header .header-title-block h3 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1;
            text-transform: uppercase;
            margin: 0;
        }
        .rp-id-card-header .header-title-block p { margin-top: 5px; font-size: 12px; font-weight: 600; color: #d6d9df; line-height: 1.35; }

        .rp-id-card .card-body {
            position: relative;
            flex: 1;
            padding: 22px 28px 18px 28px;
            display: grid;
            grid-template-columns: 186px 1fr 170px;
            gap: 18px;
            align-items: start;
        }
        .rp-id-card .map-watermark { position: absolute; left: 205px; top: 14px; width: 340px; height: 220px; opacity: 0.12; pointer-events: none; z-index: 0; }
        .rp-id-card .photo-col { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; }
        .rp-id-card .photo-frame {
            position: relative;
            width: 176px;
            height: 196px;
            background: #f6f7f9;
            border: 1.5px dashed #c4c9d4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            overflow: hidden;
        }
        .rp-id-card .photo-frame-active {
            position: relative;
            width: 176px;
            height: 196px;
            background: #f2f3f5;
            border: 1px solid #d6d9df;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            overflow: hidden;
        }
        .rp-id-card .bracket-tl { position: absolute; top: 0; left: 0; width: 36px; height: 36px; border-top: 5px solid #d93b1f; border-left: 5px solid #d93b1f; z-index: 3; }
        .rp-id-card .bracket-br { position: absolute; bottom: 0; right: 0; width: 36px; height: 36px; border-bottom: 5px solid #d93b1f; border-right: 5px solid #d93b1f; z-index: 3; }
        .rp-id-card .empty-photo-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #626670;
            text-transform: uppercase;
        }
        .rp-id-card .member-id-block { margin-top: 12px; text-align: center; }
        .rp-id-card .member-id-code { font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 800; color: #626670; letter-spacing: 0.08em; line-height: 1.1; }
        .rp-id-card .member-id-code-active { font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 800; color: #111315; letter-spacing: 0.06em; line-height: 1.1; }
        .rp-id-card .member-id-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px;
            font-weight: 800;
            color: #c93318;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .rp-id-card .info-col { position: relative; z-index: 2; display: flex; flex-direction: column; gap: 12px; padding-top: 4px; }
        .rp-id-card .ribbon-wrap { position: relative; width: 248px; filter: drop-shadow(0 2px 0 #d93b1f); }
        .rp-id-card .ribbon { background: #0d0e10; padding: 7px 26px 7px 18px; text-align: center; clip-path: polygon(0 0, 92% 0, 100% 50%, 92% 100%, 0 100%); }
        .rp-id-card .ribbon-val-empty { font-family: 'Red Hat Mono', monospace; font-size: 15px; font-weight: 700; color: #8c929c; line-height: 1.3; letter-spacing: 0.14em; }
        .rp-id-card .ribbon-val-active { font-family: 'Montserrat', sans-serif; font-size: 17px; font-weight: 800; color: #ffffff; line-height: 1.2; letter-spacing: 0.04em; }
        .rp-id-card .ribbon-lbl {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            color: #e84d31;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-top: 1px;
        }
        .rp-id-card .barcode-empty {
            margin-top: 10px;
            width: 224px;
            height: 44px;
            border: 1.5px dashed #c4c9d4;
            background: #f6f7f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #626670;
            text-transform: uppercase;
            text-align: center;
        }
        .rp-id-card .barcode-active { margin-top: 10px; width: 224px; height: 44px; display: flex; align-items: center; }
        .rp-id-card .right-col { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; align-items: flex-end; justify-content: flex-start; padding-top: 2px; }
        .rp-id-card .corner-accent { position: absolute; right: 0; bottom: 0; width: 245px; height: 66px; z-index: 1; pointer-events: none; }
        .rp-id-card .signature-empty {
            position: absolute;
            right: 20px;
            bottom: 14px;
            z-index: 3;
            width: 136px;
            border-bottom: 1.5px dashed #737780;
            padding-bottom: 4px;
            text-align: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #9ca3af;
            text-transform: uppercase;
        }
        .rp-id-card .signature-active { position: absolute; right: 20px; bottom: 8px; z-index: 3; width: 136px; display: flex; align-items: center; justify-content: center; }

        .rp-form-stage { position: relative; width: 100%; max-width: 720px; aspect-ratio: 720 / 412; overflow: hidden; margin: 0 auto; }
        .rp-form-card {
            position: absolute;
            top: 0;
            left: 0;
            width: 720px;
            height: 412px;
            transform-origin: top left;
            background: #ffffff;
            border: 1px solid #e2e5eb;
            display: flex;
            flex-direction: column;
            font-family: 'Open Sans', sans-serif;
        }
        .rp-form-card .form-head {
            height: 64px;
            background: #0d0e10;
            border-bottom: 3px solid #d93b1f;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .rp-form-card .form-head h3 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1;
            text-transform: uppercase;
            color: #ffffff;
            margin: 0;
        }
        .rp-form-card .form-head p { margin-top: 4px; font-size: 11px; font-weight: 600; color: #d6d9df; line-height: 1.35; }
        .rp-form-card .form-head-tag {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.1em;
            color: #e84d31;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .rp-form-card .form-body { flex: 1; display: flex; flex-direction: column; padding: 22px 28px 24px 28px; min-height: 0; }
        .rp-form-card .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 18px; }
        .rp-form-card .field { display: flex; flex-direction: column; gap: 6px; }
        .rp-form-card .field label {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #626670;
            text-transform: uppercase;
        }
        .rp-form-card .field input,
        .rp-form-card .field select {
            height: 40px;
            padding: 0 12px;
            background: #f6f7f9;
            border: 1px solid #e2e5eb;
            border-radius: 0;
            font-family: 'Open Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #111315;
            outline: none;
            width: 100%;
        }
        .rp-form-card .field input:focus,
        .rp-form-card .field select:focus { border-color: #d93b1f; }
        .rp-form-card .form-note { margin-top: 14px; font-size: 11.5px; font-weight: 600; line-height: 1.5; color: #626670; }
        .rp-form-card .form-submit {
            margin-top: auto;
            height: 46px;
            border: none;
            background: #0d0e10;
            color: #ffffff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.18s ease;
        }
        .rp-form-card .form-submit:hover { background: #d93b1f; }
        .rp-form-card .renew-rows { display: flex; flex-direction: column; }
        .rp-form-card .renew-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 11px 0;
            border-bottom: 1px solid #eceef2;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #626670;
            text-transform: uppercase;
        }
        .rp-form-card .renew-row b { font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 800; color: #111315; letter-spacing: 0.04em; text-transform: none; }

        @media (max-width: 640px) {
            .rp-card-stage, .rp-form-stage { max-width: none; }
        }
    </style>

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
            @if ($hasMember)
                if (btn) btn.textContent = showBack ? 'Kembali' : "{{ $hasCard ? 'Perpanjang Membership' : 'Dapatkan Membership' }}";
            @endif
            scaleRiderPassStage();
        }

        window.addEventListener('resize', scaleRiderPassStage);
        window.addEventListener('DOMContentLoaded', scaleRiderPassStage);
    </script>
</x-app-layout>
