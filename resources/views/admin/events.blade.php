<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">Rides &amp; Events</h2>
        <p class="text-sm text-gray-500">Kelola jadwal ride — kartu job-ticket yang tayang di landing page</p>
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

            <div x-data="rideAdmin({
                    storeUrl: '{{ route('admin.events.store') }}',
                    updateUrl: '{{ url('admin/events') }}'
                })" class="bg-surface border border-gray-200 shadow-sm p-gutter-md lg:p-gutter-lg space-y-gutter-lg">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md pb-gutter-md border-b border-gray-200">
                    <h3 class="font-headline text-headline-lg-mobile uppercase text-gray-900">Rides &amp; Events</h3>
                    <button type="button" @click="openCreate()"
                            class="shrink-0 inline-flex items-center justify-center gap-gutter-xs px-4 py-2.5 bg-[#0d0e10] text-white font-label text-label-lg uppercase hover:bg-[#F96400] transition-colors self-start md:self-auto">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_location_alt</span>
                        <span>Submit Ride Baru</span>
                    </button>
                </div>

                {{-- Grid kartu job-ticket --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-lg items-stretch">
                    @forelse ($events as $event)
                        @php
                            $editPayload = [
                                'id' => $event->id,
                                'title' => $event->title,
                                'chapter_id' => $event->chapter_id,
                                'subtitle' => $event->subtitle,
                                'vol_number' => $event->vol_number,
                                'event_date' => $event->event_date->toDateString(),
                                'meeting_point' => $event->meeting_point,
                                'location' => $event->location,
                                'maps_url' => $event->maps_url,
                                'image_path' => $event->image_path,
                                'description' => $event->description,
                                'is_published' => $event->is_published,
                            ];
                        @endphp
                        <article class="bg-surface-container-low border border-outline-variant flex flex-col justify-between">
                            {{-- Header job-ticket --}}
                            <div class="bg-secondary text-on-secondary p-gutter-md flex flex-col gap-gutter-xs">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-sm uppercase text-on-secondary/80">{{ $event->chapter?->name ?? 'Nusantara' }}</span>
                                    <span class="flex items-center gap-gutter-xs">
                                        <span class="px-2 py-0.5 font-label text-label-sm uppercase {{ $event->is_published ? 'bg-primary text-on-primary' : 'border border-on-secondary/40 text-on-secondary/75' }}">
                                            {{ $event->is_published ? 'Terbit' : 'Draft' }}
                                        </span>
                                        <span class="px-2 py-0.5 border border-primary font-mono text-mono-md uppercase text-primary">VOL. {{ str_pad((string) $event->vol_number, 2, '0', STR_PAD_LEFT) }}</span>
                                    </span>
                                </div>
                                <h4 class="font-display italic font-extrabold text-title-md uppercase text-on-secondary">{{ $event->title }}</h4>
                                <p class="font-label text-label-sm uppercase text-on-secondary/75">{{ $event->event_date->locale('id')->translatedFormat('d M Y') }}</p>
                            </div>

                            <div class="ride-dash-stripe w-full"></div>

                            {{-- Body spesifikasi --}}
                            <div class="p-gutter-md flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <div class="bg-surface border border-outline-variant p-gutter-sm flex items-start gap-gutter-sm">
                                        <span class="w-8 h-8 bg-brand-soft text-on-brand-soft flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">meeting_room</span>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-label text-label-sm uppercase text-on-brand-soft">Titik Kumpul</div>
                                            <div class="font-body text-body-md font-semibold text-gray-900">{{ $event->meeting_point ?? '—' }}</div>
                                        </div>
                                    </div>

                                    <div class="bg-surface border border-outline-variant p-gutter-sm flex items-start gap-gutter-sm">
                                        <span class="w-8 h-8 bg-brand-soft text-on-brand-soft flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-label text-label-sm uppercase text-on-brand-soft">Lokasi</div>
                                            <div class="font-body text-body-md font-semibold text-gray-900">{{ $event->location }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                                    <div class="grid grid-cols-2 gap-gutter-sm">
                                        <button type="button" @click="openEdit(@json($editPayload))"
                                                class="px-3 py-2 bg-surface border border-outline-variant text-gray-900 font-label text-label-sm uppercase hover:bg-secondary hover:text-on-secondary transition-colors flex items-center justify-center gap-gutter-xs">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </button>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                                              onsubmit="return confirm('Hapus jadwal ride ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full px-3 py-2 bg-surface border border-error text-error font-label text-label-sm uppercase hover:bg-error hover:text-on-error transition-colors flex items-center justify-center gap-gutter-xs">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                    <form method="POST" action="{{ route('admin.events.toggle-publish', $event) }}">
                                        @csrf
                                        <button type="submit" class="w-full px-3 py-2 bg-surface border border-outline-variant font-label text-label-sm uppercase {{ $event->is_published ? 'text-gray-500 hover:border-secondary' : 'text-[#c93318] border-[#d93b1f] hover:bg-[#d93b1f] hover:text-white' }} transition-colors">
                                            {{ $event->is_published ? 'Sembunyikan dari Landing' : 'Tayangkan di Landing' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-surface-container-low border border-outline-variant p-gutter-xl text-center text-gray-900 font-body text-body-md">
                            Belum ada jadwal rides terjadwal. Klik "Submit Ride Baru" untuk menambahkan.
                        </div>
                    @endforelse
                </div>

                {{-- Modal submit / edit ride --}}
                <div x-show="open" x-cloak class="fixed inset-0 z-50 bg-secondary/80 flex items-start lg:items-center justify-center p-gutter-md overflow-y-auto">
                    <div @click.outside="close()" class="bg-surface border border-outline-variant w-full max-w-xl p-gutter-lg flex flex-col gap-gutter-md my-gutter-xl">
                        <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                            <h3 class="font-headline text-headline-md uppercase text-gray-900" x-text="editing ? 'Edit Jadwal Ride' : 'Submit Jadwal Ride'">Submit Jadwal Ride</h3>
                            <button type="button" @click="close()" class="w-9 h-9 bg-surface-container-low border border-outline-variant flex items-center justify-center text-gray-900 hover:border-primary" aria-label="Tutup Modal">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                            </button>
                        </div>

                        <form method="POST" class="flex flex-col gap-gutter-md"
                              :action="editing ? updateUrl + '/' + form.id : storeUrl">
                            @csrf
                            <template x-if="editing">
                                <input type="hidden" name="_method" value="PATCH">
                            </template>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Nama Kegiatan / Ride</label>
                                    <input x-model="form.title" required type="text" name="title" placeholder="Contoh: Sunmori Lembang – Subang"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Chapter Penyelenggara</label>
                                    <select x-model="form.chapter_id" name="chapter_id"
                                            class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                        @foreach ($chapters as $chapter)
                                            <option value="{{ $chapter->id }}">{{ $chapter->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Tanggal Kumpul</label>
                                    <input x-model="form.event_date" required type="date" name="event_date"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Volume / Kode</label>
                                    <input x-model.number="form.vol_number" required type="number" min="1" max="99" name="vol_number" placeholder="4"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-mono text-mono-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                            </div>

                            <div>
                                <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Titik Kumpul (Tikum)</label>
                                <input x-model="form.meeting_point" required type="text" name="meeting_point" placeholder="SPBU Pertamina Jl. Ir. H. Juanda (Dago), Bandung"
                                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Lokasi</label>
                                    <input x-model="form.location" required type="text" name="location" placeholder="Dago – Ciater, Bandung"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Tautan Google Maps</label>
                                    <input x-model="form.maps_url" type="url" name="maps_url" placeholder="https://maps.google.com/?q=-6.8902,107.6128"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-mono text-mono-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Subjudul</label>
                                    <input x-model="form.subtitle" type="text" name="subtitle" placeholder="CHAPTER BANDUNG"
                                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                </div>
                                <div>
                                    <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Foto Kartu</label>
                                    <select x-model="form.image_path" name="image_path"
                                            class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0">
                                        <option value="">— Tanpa foto —</option>
                                        @foreach ($imageOptions as $path => $label)
                                            <option value="{{ $path }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block font-label text-label-sm uppercase text-gray-500 mb-1">Deskripsi</label>
                                <textarea x-model="form.description" rows="2" name="description" placeholder="Deskripsi singkat perjalanan..."
                                          class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant font-body text-body-md text-gray-900 focus:border-[#F96400] focus:ring-0"></textarea>
                            </div>

                            <label class="flex items-center gap-gutter-sm font-label text-label-sm uppercase text-gray-900">
                                <input x-model="form.is_published" type="checkbox" name="is_published" value="1" class="h-4 w-4 border-gray-300 text-[#F96400] focus:ring-0">
                                Tayangkan di landing page
                            </label>

                            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                                <button type="button" @click="close()"
                                        class="px-4 py-2.5 bg-surface border border-outline-variant font-label text-label-lg uppercase text-gray-900 hover:border-gray-900">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-5 py-2.5 bg-[#0d0e10] text-white font-label text-label-lg uppercase hover:bg-[#F96400] transition-colors">
                                    Simpan Jadwal Ride
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .ride-dash-stripe {
            height: 6px;
            background-image: repeating-linear-gradient(
                -60deg,
                #F96400 0px,
                #F96400 10px,
                transparent 10px,
                transparent 18px
            );
        }
        [x-cloak] { display: none !important; }
    </style>

    <script>
        function rideAdmin({ storeUrl, updateUrl }) {
            const emptyForm = () => ({
                id: '',
                title: '',
                chapter_id: @json($chapters->first()?->id),
                subtitle: '',
                vol_number: '',
                event_date: '',
                meeting_point: '',
                location: '',
                maps_url: '',
                image_path: '',
                description: '',
                is_published: true,
            });

            return {
                open: false,
                editing: false,
                storeUrl,
                updateUrl,
                form: emptyForm(),
                openCreate() {
                    this.editing = false;
                    this.form = emptyForm();
                    this.open = true;
                },
                openEdit(data) {
                    this.editing = true;
                    this.form = { ...emptyForm(), ...data };
                    this.open = true;
                },
                close() {
                    this.open = false;
                },
            };
        }
    </script>
</x-app-layout>
