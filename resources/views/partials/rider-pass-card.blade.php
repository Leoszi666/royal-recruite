{{-- Context values: --}}
{{-- $member  : ?App\Models\Member  (the member profile of the signed in user) --}}
{{-- $card    : ?App\Models\MembershipCard (the latest card of the member) --}}
{{-- $chapters: Collection<Chapter> (active chapters for the activation form) --}}
{{-- $bikeModels: array<string> (config royalrecruite.bike_models) --}}
{{-- $registrationPayment: ?App\Models\RegistrationPayment (latest registration payment) --}}
{{-- $registrationFee: int (config royalrecruite.registration_fee) --}}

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
    $isPengurus = $hasUser && auth()->user()->isAdmin();
    $chapterLabel = 'Royal Recruite Nusantara'.($hasMember ? ' — Chapter '.$member->chapter->name : '').' · Indonesia';
@endphp

<div x-data="{ manageOpen: false, panel: null, renewView: false, flipBack: false }"
     @if (! $hasCard && ($errors->has('proof') || $errors->has('name') || $errors->has('phone') || $errors->has('bike') || $errors->has('chapter_id'))) x-init="document.getElementById('rp-flip-inner').classList.add('show-back')"
     @elseif($hasCard && $errors->has('proof')) x-init="panel = 'kartu'; renewView = true"
     @elseif($errors->has('avatar') || $errors->has('signature')) x-init="panel = 'kartu'"
     @elseif($errors->has('name') || $errors->has('email') || $errors->has('phone') || $errors->updatePassword->has('current_password') || $errors->updatePassword->has('password')) x-init="panel = 'profil'"
     @endif class="w-full">
    <div class="relative">
        <div class="rp-flip-stage w-full">
            <div id="rp-flip-inner" class="rp-flip-inner">
        <!-- Front face: member card -->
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
                            @php
                                $cardPhoto = $member->photo_path ?? ($hasUser ? auth()->user()?->avatar_path : null);
                            @endphp
                            @if ($hasMember && $cardPhoto)
                                <img src="{{ asset('storage/'.$cardPhoto) }}" alt="Foto {{ $member->name }}" class="h-full w-full object-cover">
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
                                BELUM AKTIF · MENUNGGU PEMBAYARAN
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

        <!-- Back face: activation, renewal, wait state, or join form -->
        <div class="rp-flip-face-back">
            @if (! $hasUser)
                {{-- Guest: join chapter request form. It moved from the /gabung page. --}}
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
                                    <label for="join-stnk">Unggah STNK</label>
                                    <input id="join-stnk" name="stnk" type="file">
                                </div>
                            </div>
                            <button type="submit" class="form-submit">Kirim Pengajuan</button>
                        </div>
                    </form>
                </div>
            @elseif(! $hasMember)
                {{-- No member profile yet. The admin did not approve or make the profile. --}}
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
                            <div class="renew-rows" style="margin-top: 14px;">
                                <div class="renew-row"><span>Status</span><b>Menunggu Admin</b></div>
                                <div class="renew-row"><span>Akun</span><b>{{ auth()->user()->email }}</b></div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(! $hasCard)
                @if ($isPengurus)
                    {{-- Pengurus benefit: the admin card is issued free of charge. --}}
                    <div class="rp-form-stage">
                        <form method="POST" action="{{ route('membership.activate') }}" class="rp-form-card">
                            @csrf
                            <div class="form-head">
                                <div>
                                    <h3>Aktivasi Keanggotaan</h3>
                                    <p>Kartu pengurus diterbitkan tanpa iuran — benefit admin</p>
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
                                <button type="submit" class="form-submit">Aktifkan Rider Pass</button>
                            </div>
                        </form>
                    </div>
                @elseif($registrationPayment?->status === \App\Models\RegistrationPayment::STATUS_PENDING)
                    {{-- Proof sent, waiting for the admin decision. --}}
                    <div class="rp-form-stage">
                        <div class="rp-form-card">
                            <div class="form-head">
                                <div>
                                    <h3>Menunggu Verifikasi</h3>
                                    <p>Bukti pembayaran registrasi terkirim — menunggu persetujuan pengurus</p>
                                </div>
                                <span class="form-head-tag">Rider Pass</span>
                            </div>
                            <div class="form-body">
                                <div class="renew-rows" style="margin-top: 14px;">
                                    <div class="renew-row"><span>Status</span><b>Menunggu Admin</b></div>
                                    <div class="renew-row"><span>Nomor Member</span><b>{{ $member->member_code }}</b></div>
                                    <div class="renew-row"><span>Iuran Registrasi</span><b>Rp {{ number_format($registrationPayment->amount ?? $registrationFee, 0, ',', '.') }}</b></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Activation = profile data + QRIS payment proof. --}}
                    <div class="rp-form-stage">
                        <form method="POST" action="{{ route('membership.activate') }}" enctype="multipart/form-data" class="rp-form-card">
                            @csrf
                            <div class="form-head">
                                <div>
                                    <h3>Aktivasi Keanggotaan</h3>
                                    <p>Lengkapi data, bayar iuran via QRIS, lalu unggah bukti pembayaran</p>
                                </div>
                                <span class="form-head-tag">Rider Pass</span>
                            </div>
                            <div class="form-body activation-body">
                                @if ($registrationPayment?->status === \App\Models\RegistrationPayment::STATUS_REJECTED)
                                    <p class="form-alert">
                                        Bukti pembayaran sebelumnya ditolak{{ $registrationPayment->note ? ' — '.$registrationPayment->note : '' }}. Silakan unggah ulang.
                                    </p>
                                @endif
                                <div class="activation-layout">
                                    <div class="form-grid">
                                        <div class="field">
                                            <label for="activate-name">Nama Lengkap</label>
                                            <input id="activate-name" name="name" type="text" value="{{ old('name', $member->name) }}" required autocomplete="name" placeholder="Nama sesuai KTP">
                                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="field">
                                            <label for="activate-phone">Nomor WhatsApp</label>
                                            <input id="activate-phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}" required placeholder="08xx xxxx xxxx">
                                            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="field">
                                            <label for="activate-bike">Model Royal Enfield</label>
                                            <select id="activate-bike" name="bike" required>
                                                @foreach ($bikeModels as $model)
                                                    <option value="{{ $model }}" @selected(old('bike', $member->bike) === $model)>{{ $model }}</option>
                                                @endforeach
                                            </select>
                                            @error('bike') <p class="field-error">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="field">
                                            <label for="activate-chapter">Chapter</label>
                                            <select id="activate-chapter" name="chapter_id" required>
                                                @foreach ($chapters as $chapter)
                                                    <option value="{{ $chapter->id }}" @selected((string) old('chapter_id', $member->chapter_id) === (string) $chapter->id)>{{ $chapter->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('chapter_id') <p class="field-error">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                    <aside class="qris-box">
                                        <p class="qris-title">Iuran Registrasi — Rp {{ number_format($registrationFee, 0, ',', '.') }}</p>
                                        <img src="{{ asset('assets/payment-qr.png') }}" alt="Kode QRIS pembayaran registrasi">
                                        <p class="qris-caption">Scan kode QRIS di aplikasi pembayaran Anda, lalu unggah bukti transaksi.</p>
                                    </aside>
                                </div>
                                <div class="field activation-proof">
                                    <label for="activate-proof">Bukti Pembayaran</label>
                                    <input id="activate-proof" name="proof" type="file" accept="image/png,image/jpeg,image/webp" required>
                                    @error('proof') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="form-submit">Kirim Bukti Pembayaran</button>
                            </div>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>

        @if ($hasUser && $hasCard)
            <!-- Circle menu. The orbs slide out from behind the card. -->
            <div class="rp-orb-layer" :class="manageOpen ? 'rp-orb-open' : ''">
                <button type="button" class="rp-orb rp-orb-left" @click="panel = 'kartu'; manageOpen = false; renewView = false; flipBack = false">
                    <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                    <span>Kelola Kartu</span>
                </button>
                <button type="button" class="rp-orb rp-orb-right" @click="panel = 'profil'; manageOpen = false">
                    <span class="material-symbols-outlined" aria-hidden="true">account_circle</span>
                    <span>Kelola Profil</span>
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Flip action buttons -->
<div class="mt-6 w-full flex flex-col items-center gap-2">
    @if (! $hasUser)
        <button id="rp-action-btn" type="button" onclick="toggleRiderPass()" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
            Dapatkan Membership
        </button>
    @elseif($hasCard)
        <button type="button" @click="manageOpen = !manageOpen; document.getElementById('rp-flip-inner').classList.remove('show-back')" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
            Kelola Membership
        </button>
    @else
        <button id="rp-action-btn" type="button" onclick="toggleRiderPass()" class="w-full px-6 py-3 bg-[#161616] text-white font-bold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
            Dapatkan Membership
        </button>
    @endif
</div>

<!-- Manage popup (screen center) -->
<div x-cloak x-show="panel" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div x-show="panel" x-transition.opacity @click="panel = null; renewView = false; flipBack = false" class="absolute inset-0 bg-[#0d0e10]/70" aria-hidden="true"></div>

    <div x-show="panel" x-transition class="relative w-full max-w-md max-h-[85vh] overflow-y-auto bg-white border border-gray-200 shadow-xl">
        @if ($hasUser && $hasCard)
            <!-- Panel: manage card -->
            <div x-show="panel === 'kartu'">
                <div class="flex items-center justify-between px-6 py-4 bg-[#0d0e10] border-b-[3px] border-[#d93b1f]">
                    <h4 class="font-['Barlow_Condensed',sans-serif] font-extrabold uppercase tracking-wider text-white text-lg">Kelola Kartu</h4>
                    <button type="button" @click="panel = null; renewView = false; flipBack = false" class="w-8 h-8 flex items-center justify-center text-gray-300 hover:text-white" aria-label="Tutup">
                        <span class="material-symbols-outlined" aria-hidden="true">close</span>
                    </button>
                </div>
                <div class="p-6">
                    <div class="rp-panel-flip-stage">
                        {{-- Face 1: renewal summary, profile photo, signature.
                            Flips in only on the way back from the payment face. --}}
                        <div x-show="!renewView" class="rp-panel-face space-y-6" :class="flipBack ? 'rp-panel-flip-in' : ''">
                            <section>
                                <h5 class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Perpanjang Membership</h5>
                                <div class="mt-3 border border-gray-200 divide-y divide-gray-200 text-sm">
                                    <div class="flex items-center justify-between px-4 py-2.5"><span class="text-gray-500">Nama</span><b class="text-gray-900">{{ $member->name }}</b></div>
                                    <div class="flex items-center justify-between px-4 py-2.5"><span class="text-gray-500">Nomor Member</span><b class="text-gray-900">{{ $member->member_code }}</b></div>
                                    <div class="flex items-center justify-between px-4 py-2.5"><span class="text-gray-500">Berlaku Hingga</span><b class="text-gray-900">{{ $cardDate($card->expired_at) }}</b></div>
                                </div>
                                @if ($isPengurus)
                                    <button type="button" disabled aria-disabled="true" title="Benefit pengurus — membership diperpanjang otomatis oleh sistem" class="mt-3 w-full px-5 py-2.5 bg-[#0d0e10]/40 text-white/70 text-xs font-extrabold uppercase tracking-widest cursor-not-allowed flex items-center justify-center gap-2 select-none">
                                        <span class="material-symbols-outlined text-sm" aria-hidden="true">autorenew</span>
                                        Perpanjangan Otomatis
                                    </button>
                                    <p class="mt-2 text-[11px] text-center text-gray-500">Benefit pengurus — membership diperpanjang otomatis oleh sistem</p>
                                @elseif ($pendingRenewal)
                                    <p class="mt-3 border border-amber-300 bg-amber-50 px-4 py-2.5 text-xs font-semibold text-amber-700">
                                        Bukti pembayaran terkirim — menunggu verifikasi pengurus.
                                    </p>
                                @else
                                    <button type="button" @click="renewView = true" class="mt-3 w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                                        Perpanjang 1 Tahun
                                    </button>
                                @endif
                            </section>

                            <section class="pt-5 border-t border-gray-200">
                                <h5 class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Foto Profil</h5>
                                @if (auth()->user()->avatar_path)
                                    <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="Foto profil saat ini" class="mt-3 h-40 w-36 object-cover border border-gray-200">
                                @endif
                                <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                                    @csrf
                                    <input type="file" name="avatar" required
                                           class="block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                                    @error('avatar') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                                    <button type="submit" class="w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                                        Unggah Foto Profil
                                    </button>
                                </form>
                            </section>

                            <section class="pt-5 border-t border-gray-200">
                                <h5 class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Tanda Tangan</h5>
                                @if ($member->signature_path)
                                    <img src="{{ asset('storage/'.$member->signature_path) }}" alt="Tanda tangan saat ini" class="mt-3 h-12 object-contain border border-gray-200 px-3 py-1">
                                @endif
                                <form method="POST" action="{{ route('membership.signature') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                                    @csrf
                                    <input type="file" name="signature" required
                                           class="block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                                    @error('signature') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                                    <button type="submit" class="w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                                        Unggah Tanda Tangan
                                    </button>
                                </form>
                            </section>
                        </div>

                        {{-- Face 2: QRIS payment. Flips in like the card back, so the
                            panel stays short instead of growing into a long scroll. --}}
                        <div x-show="renewView" x-cloak class="rp-panel-face rp-panel-flip-in">
                            <section>
                                <h5 class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Perpanjang Membership</h5>
                                <div class="mt-3 flex flex-col items-center border border-gray-200 px-4 py-5">
                                    <p class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Bayar via QRIS</p>
                                    <img src="{{ asset('assets/payment-qr.png') }}" alt="Kode QRIS pembayaran membership" class="mt-3 h-44 w-44 object-contain">
                                    <p class="mt-3 text-center text-xs text-gray-500">Scan kode QRIS di aplikasi pembayaran Anda, lalu unggah bukti transaksi di bawah ini.</p>
                                </div>
                                <form method="POST" action="{{ route('membership.renewal-proof') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                                    @csrf
                                    <input type="file" name="proof" required
                                           class="block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                                    @error('proof') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                                    <button type="submit" class="w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                                <button type="button" @click="renewView = false; flipBack = true" class="mt-3 w-full px-5 py-2.5 border border-gray-300 text-gray-700 text-xs font-extrabold uppercase tracking-widest hover:border-[#0d0e10] hover:text-gray-900 transition-colors">
                                    Kembali
                                </button>
                            </section>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel: manage profile -->
            <div x-show="panel === 'profil'">
                <div class="flex items-center justify-between px-6 py-4 bg-[#0d0e10] border-b-[3px] border-[#d93b1f]">
                    <h4 class="font-['Barlow_Condensed',sans-serif] font-extrabold uppercase tracking-wider text-white text-lg">Kelola Profil</h4>
                    <button type="button" @click="panel = null; renewView = false; flipBack = false" class="w-8 h-8 flex items-center justify-center text-gray-300 hover:text-white" aria-label="Tutup">
                        <span class="material-symbols-outlined" aria-hidden="true">close</span>
                    </button>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @method('patch')
                        @csrf
                        <div>
                            <label for="popup-profile-name" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Nama</label>
                            <input id="popup-profile-name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                        </div>
                        <div>
                            <label for="popup-profile-email" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Email</label>
                            <input id="popup-profile-email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                        </div>
                        <div>
                            <label for="popup-profile-phone" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Nomor Telepon</label>
                            <input id="popup-profile-phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone ?? $member?->phone) }}" required autocomplete="tel" placeholder="08xx xxxx xxxx"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                        </div>
                        @error('name') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        @error('email') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        @error('phone') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        <button type="submit" class="w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                            Simpan Perubahan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('password.update') }}" class="mt-6 pt-5 border-t border-gray-200 space-y-4">
                        @method('put')
                        @csrf
                        <h5 class="text-xs font-extrabold uppercase tracking-widest text-gray-900">Ganti Password</h5>
                        <div>
                            <label for="popup-password-current" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Password Saat Ini</label>
                            <input id="popup-password-current" name="current_password" type="password" required autocomplete="current-password"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                            @error('current_password', 'updatePassword') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="popup-password-new" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Password Baru</label>
                            <input id="popup-password-new" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                        </div>
                        <div>
                            <label for="popup-password-confirm" class="block text-xs font-extrabold uppercase tracking-widest text-gray-900">Konfirmasi Password Baru</label>
                            <input id="popup-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password"
                                   class="mt-1.5 block w-full border-gray-300 focus:border-[#F96400] focus:ring-[#F96400] text-sm">
                            @error('password', 'updatePassword') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full px-5 py-2.5 bg-[#0d0e10] text-white text-xs font-extrabold uppercase tracking-widest hover:bg-[#F96400] transition-colors">
                            Perbarui Password
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}" class="mt-6 pt-5 border-t border-gray-200">
                        @csrf
                        <button type="submit" class="w-full px-5 py-2.5 border border-gray-300 text-gray-700 text-xs font-extrabold uppercase tracking-widest hover:border-[#c93318] hover:text-[#c93318] transition-colors">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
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
        if (btn) btn.textContent = showBack ? 'Kembali' : "{{ $hasUser && $hasCard ? 'Kelola Membership' : 'Dapatkan Membership' }}";
        scaleRiderPassStage();
    }

    window.addEventListener('resize', scaleRiderPassStage);
    window.addEventListener('DOMContentLoaded', scaleRiderPassStage);

    @if (session('card-updated'))
    window.addEventListener('DOMContentLoaded', function () {
        var inner = document.getElementById('rp-flip-inner');
        if (!inner) return;
        inner.classList.add('rp-refreshing');
        inner.addEventListener('animationend', function () {
            inner.classList.remove('rp-refreshing');
        }, { once: true });
    });
    @endif
</script>
