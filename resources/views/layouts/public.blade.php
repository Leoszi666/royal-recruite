<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Royal Recruite') }} — Pure Riding Nusantara</title>

    <meta name="description" content="Wadah kebersamaan pengendara Royal Enfield lintas kota di Indonesia.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Barlow:wght@500;600;700&family=Montserrat:wght@700;800&family=Open+Sans:wght@400;600;700&family=Red+Hat+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden" x-data="{ mobileOpen: false, notifOpen: false, mapOpen: false, editOpen: false, selected: 'Bandung' }">
    <div class="min-h-screen flex flex-col">

        <!-- Navbar: link kiri, emblem tengah, aksi kanan -->
        <header class="bg-surface border-b border-outline-variant">
            <div class="relative max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl h-20 flex items-center justify-between">
                <nav class="hidden lg:flex items-center gap-gutter-lg font-label text-label-sm uppercase text-on-surface-variant">
                    <a href="#kegiatan" class="hover:text-on-surface transition-colors duration-state-change">Rides</a>
                    <a href="#chapters" class="hover:text-on-surface transition-colors duration-state-change">Chapters</a>
                    <a href="#iuran" class="hover:text-on-surface transition-colors duration-state-change">Rider Pass</a>
                    <a href="#faq" class="hover:text-on-surface transition-colors duration-state-change">Forum</a>
                </nav>

                <button @click="mobileOpen = true" class="lg:hidden w-10 h-10 bg-surface border border-outline-variant flex items-center justify-center text-on-surface hover:border-primary transition-colors" aria-label="Buka Menu">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                </button>

                <a href="{{ route('home') }}" class="absolute left-1/2 top-0 -translate-x-1/2 z-20 h-20 flex items-start" aria-label="Royal Recruite">
                    <span class="relative block" style="width: 128px; height: 128px;">
                        <span aria-hidden="true" style="position: absolute; top: 0; left: 0; width: 128px; height: 128px; border-radius: 9999px; background: #ffffff;"></span>
                        <img src="{{ asset('assets/royal_recruite_logo_svg_transparan.svg') }}" alt="Royal Recruite" style="position: relative; display: block; height: 80px; width: auto; margin: 24px auto;" />
                    </span>
                </a>

                <div class="hidden lg:flex items-center gap-gutter-sm">
                    <button @click="notifOpen = true" class="relative w-10 h-10 bg-surface border border-outline-variant flex items-center justify-center text-on-surface hover:border-primary transition-colors" aria-label="Buka Kabar Komunitas">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
                        @unless($announcements->isEmpty())
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-primary"></span>
                        @endunless
                    </button>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.approvals.index') }}" class="px-5 py-2.5 bg-surface border border-outline-variant text-on-surface font-label text-label-lg uppercase hover:border-primary transition-colors">Panel Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">Masuk</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-1">
            @if (session('status'))
                <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl mt-gutter-md">
                    <x-flash :message="session('status')" palette="landing" :autoDismiss="6000" />
                </div>
            @endif

            @php
                $landingError = session('error')
                    ?? ($errors->any() ? 'Periksa kembali isian formulir yang ditandai.' : null);
            @endphp

            @if ($landingError)
                <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl mt-gutter-md">
                    <x-flash :message="$landingError" type="error" palette="landing" />
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-secondary text-on-secondary relative overflow-hidden">
            <img src="{{ asset('assets/adventure-thumbnail.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-secondary/85"></div>
            <div class="relative max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-gutter-lg">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-md">
                    <img src="{{ asset('assets/royal_recruite_logo_svg_transparan.svg') }}" alt="Royal Recruite" class="h-12 w-auto object-contain" />
                </a>
                <nav class="flex flex-wrap gap-gutter-lg font-label text-label-sm uppercase">
                    <a href="#kegiatan" class="hover:text-primary transition-colors">Rides</a>
                    <a href="#chapters" class="hover:text-primary transition-colors">Chapters</a>
                    <a href="#iuran" class="hover:text-primary transition-colors">Rider Pass</a>
                    <a href="#faq" class="hover:text-primary transition-colors">Forum</a>
                </nav>
            </div>
        </footer>
    </div>

    <!-- Drawer menu (mobile) -->
    <div x-show="mobileOpen" x-cloak @click="mobileOpen = false" class="fixed inset-0 z-40 bg-secondary/45" aria-hidden="true"></div>
    <aside x-cloak :class="mobileOpen ? '' : 'translate-x-full'" class="fixed top-0 right-0 z-50 h-full w-80 max-w-full bg-surface border-l border-outline-variant transition-transform duration-surface-enter flex flex-col" aria-label="Menu">
        <div class="flex items-center justify-between p-gutter-md border-b border-outline-variant">
            <span class="font-title text-title-lg uppercase text-on-surface">Menu</span>
            <button @click="mobileOpen = false" class="w-8 h-8 hover:bg-surface-container-low flex items-center justify-center text-on-surface-variant" aria-label="Tutup menu">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
            </button>
        </div>
        <nav class="p-gutter-lg flex flex-col gap-gutter-md font-label text-label-lg uppercase text-on-surface">
            <a href="#kegiatan" @click="mobileOpen = false" class="hover:text-on-brand-soft">Rides</a>
            <a href="#chapters" @click="mobileOpen = false" class="hover:text-on-brand-soft">Chapters</a>
            <a href="#iuran" @click="mobileOpen = false" class="hover:text-on-brand-soft">Rider Pass</a>
            <a href="#faq" @click="mobileOpen = false" class="hover:text-on-brand-soft">Forum</a>
            <hr class="border-outline-variant my-1">
            <button @click="mobileOpen = false; mapOpen = true;" class="text-left text-on-brand-soft uppercase">Buka Peta Sebaran →</button>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.approvals.index') }}" @click="mobileOpen = false" class="mt-2 py-3 bg-secondary text-on-secondary font-label text-label-lg uppercase text-center hover:bg-primary hover:text-on-primary transition-colors">Panel Admin</a>
                @endif
            @else
                <a href="{{ route('login') }}" @click="mobileOpen = false" class="mt-2 py-3 bg-secondary text-on-secondary font-label text-label-lg uppercase text-center hover:bg-primary hover:text-on-primary transition-colors">Masuk</a>
            @endauth
        </nav>
    </aside>

    <!-- Drawer Kabar Komunitas -->
    <div x-show="notifOpen" x-cloak @click="notifOpen = false" class="fixed inset-0 z-40 bg-secondary/45" aria-hidden="true"></div>
    <aside x-cloak :class="notifOpen ? '' : 'translate-x-full'" class="fixed top-0 right-0 z-50 h-full w-80 max-w-full bg-surface border-l border-outline-variant transition-transform duration-surface-enter flex flex-col" aria-label="Kabar Komunitas">
        <div class="flex items-center justify-between p-gutter-md border-b border-outline-variant">
            <span class="font-title text-title-lg uppercase text-on-surface">Kabar Komunitas</span>
            <button @click="notifOpen = false" class="w-8 h-8 hover:bg-surface-container-low flex items-center justify-center text-on-surface-variant" aria-label="Tutup Kabar Komunitas">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto divide-y divide-outline-variant">
            @forelse($announcements as $announcement)
                <div class="p-gutter-md hover:bg-surface-container-low transition-colors">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="w-2 h-2 bg-primary shrink-0"></span>
                        <h4 class="font-title text-label-lg text-on-surface">{{ $announcement->title }}</h4>
                    </div>
                    <p class="font-body text-body-md text-on-surface-variant mt-1 pl-4">{{ $announcement->body }}</p>
                    <div class="font-label text-label-sm text-outline mt-2 pl-4">
                        {{ $announcement->published_at?->locale('id')->diffForHumans() ?? 'Baru saja' }}
                    </div>
                </div>
            @empty
                <p class="p-gutter-md font-body text-body-md text-on-surface-variant">Belum ada kabar komunitas.</p>
            @endforelse
        </div>
    </aside>

    @auth
        <!-- Drawer Kelola Kartu Member -->
        <div x-show="editOpen" x-cloak @click="editOpen = false" class="fixed inset-0 z-40 bg-secondary/45" aria-hidden="true"></div>
        <aside x-cloak :class="editOpen ? '' : 'translate-x-full'" class="fixed top-0 right-0 z-50 h-full w-80 max-w-full bg-surface border-l border-outline-variant transition-transform duration-surface-enter flex flex-col" aria-label="Kelola Kartu Member">
            <div class="flex items-center justify-between p-gutter-md border-b border-outline-variant">
                <span class="font-title text-title-lg uppercase text-on-surface">Kelola Kartu</span>
                <button @click="editOpen = false" class="w-8 h-8 hover:bg-surface-container-low flex items-center justify-center text-on-surface-variant" aria-label="Tutup Kelola Kartu">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-gutter-md space-y-gutter-md">
                <div>
                    <h4 class="font-label text-label-lg uppercase text-on-surface">Foto Kartu Member</h4>
                    <p class="font-body text-body-sm text-on-surface-variant mt-1">Rasio potret 176×196. JPG/PNG/WEBP maksimal 2 MB.</p>
                    @if ($member?->photo_path)
                        <img src="{{ asset('storage/'.$member->photo_path) }}" alt="Foto saat ini" class="mt-3 h-40 w-36 object-cover border border-outline-variant">
                    @endif
                    <form method="POST" action="{{ route('membership.photo') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                        @csrf
                        <input type="file" name="photo" required
                               class="block w-full text-sm text-on-surface-variant file:mr-3 file:border-0 file:bg-secondary file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-on-secondary hover:file:bg-primary hover:file:text-on-primary">
                        @error('photo') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        <button type="submit" class="w-full px-5 py-2.5 bg-secondary text-on-secondary font-label text-label-sm uppercase hover:bg-primary hover:text-on-primary transition-colors">
                            Unggah Foto
                        </button>
                    </form>
                </div>
                <div class="pt-gutter-sm border-t border-outline-variant">
                    <h4 class="font-label text-label-lg uppercase text-on-surface">Tanda Tangan</h4>
                    <p class="font-body text-body-sm text-on-surface-variant mt-1">Tampil di kanan bawah kartu. JPG/PNG/WEBP maksimal 2 MB.</p>
                    @if ($member?->signature_path)
                        <img src="{{ asset('storage/'.$member->signature_path) }}" alt="Tanda tangan saat ini" class="mt-3 h-12 object-contain border border-outline-variant px-3 py-1">
                    @endif
                    <form method="POST" action="{{ route('membership.signature') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                        @csrf
                        <input type="file" name="signature" required
                               class="block w-full text-sm text-on-surface-variant file:mr-3 file:border-0 file:bg-secondary file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-on-secondary hover:file:bg-primary hover:file:text-on-primary">
                        @error('signature') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                        <button type="submit" class="w-full px-5 py-2.5 bg-secondary text-on-secondary font-label text-label-sm uppercase hover:bg-primary hover:text-on-primary transition-colors">
                            Unggah Tanda Tangan
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-gutter-md border-t border-outline-variant">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-5 py-2.5 border border-outline-variant text-on-surface font-label text-label-sm uppercase hover:border-[#c93318] hover:text-[#c93318] transition-colors">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>
    @endauth
</body>
</html>
