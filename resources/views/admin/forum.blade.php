<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">Forum Dispatch</h2>
        <p class="text-sm text-gray-500">Moderasi forum — sematan, jawaban resmi, tindakan konten &amp; pengumuman</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="border-l-4 border-green-500 bg-white p-4 text-sm font-semibold text-green-700 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="border-l-4 border-red-500 bg-white p-4 text-sm font-semibold text-red-700 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @include('admin.partials.nav')

            <div x-data="{ announcementOpen: false }"
                 class="bg-surface border border-gray-200 shadow-sm p-gutter-md lg:p-gutter-lg space-y-gutter-md">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md pb-gutter-md border-b border-gray-200">
                    <h3 class="font-headline text-headline-lg-mobile uppercase text-gray-900">Dispatch Forum</h3>
                    <button type="button" @click="announcementOpen = true"
                            class="shrink-0 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 bg-[#0d0e10] text-white font-label text-label-lg uppercase hover:bg-[#F96400] transition-colors self-start md:self-auto">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                        <span>Buat Pengumuman</span>
                    </button>
                </div>

                {{-- Papan moderasi forum --}}
                <div class="flex flex-col gap-gutter-md">
                    @forelse ($posts as $post)
                        <article x-data="{ replyOpen: false }"
                                 class="bg-surface-container-low border {{ $post->is_flagged ? 'border-error' : 'border-outline-variant' }} flex flex-col">
                            {{-- Bar header dispatch --}}
                            <div class="{{ $post->is_flagged ? 'bg-error text-on-error' : ($post->is_pinned ? 'bg-secondary text-on-secondary' : 'bg-surface-container text-gray-900') }} px-gutter-md py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm border-b border-outline-variant">
                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    @if ($post->is_pinned)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary text-on-primary font-label text-label-sm uppercase">
                                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">push_pin</span>Sematkan
                                        </span>
                                    @endif
                                    @if ($post->is_flagged)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface text-error font-label text-label-sm uppercase">
                                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">report</span>Terlapor
                                        </span>
                                    @endif
                                    <span class="px-2 py-0.5 bg-surface border border-outline-variant font-label text-label-sm uppercase text-gray-500">
                                        {{ \App\Models\ForumPost::CATEGORY_LABELS[$post->category] ?? $post->category }}
                                    </span>
                                </div>
                                <span class="font-body text-body-sm {{ $post->is_flagged ? 'text-on-error/90' : ($post->is_pinned ? 'text-on-secondary/85' : 'text-gray-500') }}">
                                    r/RoyalRecruite · <strong>{{ $post->user?->name ?? 'Anonim' }}</strong> ({{ $post->chapter?->name ?? '-' }}) · {{ $post->created_at->locale('id')->diffForHumans() }}
                                </span>
                            </div>

                            <div class="p-gutter-md flex flex-col gap-gutter-sm">
                                <h4 class="font-headline text-title-lg text-gray-900">{{ $post->title }}</h4>
                                <p class="font-body text-body-md text-gray-500">{{ $post->body }}</p>

                                @if ($post->official_reply)
                                    <div class="bg-brand-soft border border-outline-variant p-gutter-sm flex flex-col gap-1">
                                        <div class="font-label text-label-sm uppercase text-on-brand-soft flex items-center gap-1">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                                            <span>Jawaban Resmi Admin</span>
                                        </div>
                                        <p class="font-body text-body-md text-gray-900">{{ $post->official_reply }}</p>
                                    </div>
                                @endif

                                {{-- Form jawaban resmi (inline) --}}
                                <div x-show="replyOpen" x-cloak class="pt-gutter-sm border-t border-outline-variant flex flex-col sm:flex-row gap-gutter-sm">
                                    <form method="POST" action="{{ route('admin.forum.reply', $post) }}" class="flex flex-col sm:flex-row flex-1 gap-gutter-sm">
                                        @csrf
                                        <input type="text" name="official_reply" required placeholder="Tulis jawaban resmi pengurus..." value="{{ $post->official_reply }}"
                                               class="flex-1 px-3 py-2 bg-surface border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                        <button type="submit" class="px-4 py-2 bg-[#0d0e10] text-white font-label text-label-sm uppercase hover:bg-[#F96400] transition-colors">
                                            Kirim Jawaban Resmi
                                        </button>
                                    </form>
                                </div>

                                {{-- Bar aksi moderasi --}}
                                <div class="pt-gutter-sm border-t border-outline-variant flex flex-wrap items-center gap-gutter-sm">
                                    <form method="POST" action="{{ route('admin.forum.pin', $post) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-surface border border-outline-variant font-label text-label-sm uppercase text-gray-900 hover:border-[#F96400] flex items-center gap-1 transition-colors">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">push_pin</span>
                                            <span>{{ $post->is_pinned ? 'Lepas Sematan' : 'Sematkan Pengumuman' }}</span>
                                        </button>
                                    </form>

                                    <button type="button" @click="replyOpen = !replyOpen"
                                            class="px-3 py-1.5 bg-surface border border-outline-variant font-label text-label-sm uppercase text-gray-900 hover:border-[#F96400] flex items-center gap-1 transition-colors">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                                        <span>Beri Jawaban Resmi</span>
                                    </button>

                                    <form method="POST" action="{{ route('admin.forum.flag', $post) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-surface border border-outline-variant font-label text-label-sm uppercase {{ $post->is_flagged ? 'text-error border-error' : 'text-gray-900' }} hover:border-error flex items-center gap-1 transition-colors">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">report</span>
                                            <span>{{ $post->is_flagged ? 'Lepas Tanda' : 'Tandai Pelanggaran' }}</span>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.forum.destroy', $post) }}" class="ml-auto"
                                          onsubmit="return confirm('Hapus konten ini dari forum?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-surface border border-error text-error font-label text-label-sm uppercase hover:bg-error hover:text-on-error transition-colors flex items-center gap-1">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            <span>Hapus Konten</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="bg-surface-container-low border border-outline-variant p-gutter-xl text-center font-body text-body-md text-gray-500">
                            Belum ada postingan di forum.
                        </p>
                    @endforelse
                </div>

                {{-- Modal buat pengumuman resmi --}}
                <div x-show="announcementOpen" x-cloak class="fixed inset-0 z-50 bg-secondary/80 flex items-start lg:items-center justify-center p-gutter-md overflow-y-auto">
                    <div @click.outside="announcementOpen = false" class="bg-surface border border-outline-variant w-full max-w-lg p-gutter-lg flex flex-col gap-gutter-md my-gutter-xl">
                        <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                            <h3 class="font-headline text-headline-md uppercase text-gray-900">Buat Pengumuman Resmi</h3>
                            <button type="button" @click="announcementOpen = false" class="w-9 h-9 bg-surface-container-low border border-outline-variant flex items-center justify-center text-gray-900 hover:border-primary" aria-label="Tutup Modal">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('admin.forum.announcement') }}" class="flex flex-col gap-gutter-md">
                            @csrf
                            <div>
                                <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Judul Pengumuman</label>
                                <input type="text" name="title" required placeholder="Contoh: Aturan Konvoi &amp; Safety Gear Wajib Nusantara Ride"
                                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                            </div>
                            <div>
                                <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Isi Pengumuman</label>
                                <textarea rows="3" name="body" required placeholder="Tulis arahan resmi pengurus pusat..."
                                          class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0"></textarea>
                            </div>
                            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                                <button type="button" @click="announcementOpen = false"
                                        class="px-4 py-2.5 bg-surface border border-outline-variant font-label text-label-lg uppercase text-gray-900">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-5 py-2.5 bg-[#0d0e10] text-white font-label text-label-lg uppercase hover:bg-[#F96400] transition-colors">
                                    Terbitkan &amp; Sematkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>
