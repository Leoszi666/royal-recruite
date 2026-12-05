<x-guest-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6">
            <div class="bg-white shadow-sm border border-gray-200">
                <div class="border-b-4 border-[#F96400] bg-[#0d0e10] px-8 py-6">
                    <h2 class="font-['Barlow_Condensed',sans-serif] text-3xl font-extrabold uppercase tracking-wide text-white">
                        Gabung Chapter
                    </h2>
                    <p class="mt-1 text-xs font-semibold text-gray-300">
                        Royal Recruite Nusantara — Komunitas Royal Enfield Indonesia
                    </p>
                </div>

                <div class="px-8 py-8">
                    @if (session('status'))
                        <div class="mb-6 border-l-4 border-green-500 bg-green-50 p-4 text-sm font-semibold text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('join.store') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="block text-xs font-extrabold uppercase tracking-widest text-gray-500">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                   class="mt-1 block w-full border-gray-200 bg-gray-50 focus:border-[#F96400] focus:ring-0">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-extrabold uppercase tracking-widest text-gray-500">Nomor WhatsApp</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                                   placeholder="08xx xxxx xxxx"
                                   class="mt-1 block w-full border-gray-200 bg-gray-50 focus:border-[#F96400] focus:ring-0">
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="bike" class="block text-xs font-extrabold uppercase tracking-widest text-gray-500">Model Royal Enfield</label>
                                <select id="bike" name="bike" required
                                        class="mt-1 block w-full border-gray-200 bg-gray-50 focus:border-[#F96400] focus:ring-0">
                                    @foreach (config('royalrecruite.bike_models') as $model)
                                        <option value="{{ $model }}" @selected(old('bike') === $model)>{{ $model }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="chapter_id" class="block text-xs font-extrabold uppercase tracking-widest text-gray-500">Chapter</label>
                                <select id="chapter_id" name="chapter_id" required
                                        class="mt-1 block w-full border-gray-200 bg-gray-50 focus:border-[#F96400] focus:ring-0">
                                    @foreach ($chapters as $chapter)
                                        <option value="{{ $chapter->id }}" @selected(old('chapter_id') == $chapter->id)>{{ $chapter->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="stnk" class="block text-xs font-extrabold uppercase tracking-widest text-gray-500">Unggah STNK <span class="font-semibold normal-case text-gray-400">(opsional, maks 4 MB — JPG/PNG/WEBP/PDF)</span></label>
                            <input id="stnk" name="stnk" type="file"
                                   class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                        </div>

                        <p class="text-xs font-semibold leading-relaxed text-gray-500">
                            Pengajuan akan ditinjau oleh pengurus melalui menu Approvals. Setelah disetujui,
                            profil rider diterbitkan dan akun login dibuat manual oleh admin.
                        </p>

                        <button type="submit"
                                class="w-full bg-[#0d0e10] px-6 py-3 text-sm font-extrabold uppercase tracking-widest text-white transition-colors hover:bg-[#F96400]">
                            Kirim Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
