<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">Kelola Foto & Tanda Tangan</h2>
        <p class="text-sm text-gray-500">Aset yang tampil pada kartu member digital Anda</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">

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

            <div class="bg-white shadow-sm border border-gray-200 px-6 py-6">
                <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Foto Kartu Member</h3>
                <p class="mt-1 text-xs text-gray-500">Rasio potret 176×196. JPG/PNG/WEBP maksimal 2 MB.</p>
                @if ($member->photo_path)
                    <img src="{{ asset('storage/'.$member->photo_path) }}" alt="Foto saat ini" class="mt-4 h-40 w-36 object-cover border border-gray-200">
                @endif
                <form method="POST" action="{{ route('membership.photo') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <input type="file" name="photo" required
                           class="block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                    @error('photo') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                    <button type="submit" class="bg-[#0d0e10] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                        Unggah Foto
                    </button>
                </form>
            </div>

            <div class="bg-white shadow-sm border border-gray-200 px-6 py-6">
                <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Tanda Tangan</h3>
                <p class="mt-1 text-xs text-gray-500">Tampil di kanan bawah kartu. JPG/PNG/WEBP maksimal 2 MB.</p>
                @if ($member->signature_path)
                    <img src="{{ asset('storage/'.$member->signature_path) }}" alt="Tanda tangan saat ini" class="mt-4 h-12 object-contain border border-gray-200 px-3 py-1">
                @endif
                <form method="POST" action="{{ route('membership.signature') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <input type="file" name="signature" required
                           class="block w-full text-sm text-gray-600 file:mr-3 file:border-0 file:bg-[#0d0e10] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-widest file:text-white hover:file:bg-[#F96400]">
                    @error('signature') <p class="text-xs font-semibold text-[#c93318]">{{ $message }}</p> @enderror
                    <button type="submit" class="bg-[#0d0e10] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                        Unggah Tanda Tangan
                    </button>
                </form>
            </div>

            <a href="{{ route('home').'#iuran' }}" class="inline-block text-xs font-extrabold uppercase tracking-widest text-gray-500 underline hover:text-[#F96400]">
                ← Kembali ke Rider Pass
            </a>

        </div>
    </div>
</x-app-layout>
