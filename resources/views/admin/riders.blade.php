<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">Riders</h2>
        <p class="text-sm text-gray-500">Database anggota — buat akun login manual & atur jabatan struktural</p>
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

            <div class="bg-white shadow-sm border border-gray-200 overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead>
                        <tr class="text-left text-xs font-extrabold uppercase tracking-widest text-gray-500 border-b border-gray-200">
                            <th class="px-6 py-3">Nomor Member</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Chapter</th>
                            <th class="px-6 py-3">Jabatan</th>
                            <th class="px-6 py-3">Akun Login</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($members as $member)
                            <tr>
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $member->member_code }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $member->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $member->bike }}</div>
                                </td>
                                <td class="px-6 py-4">{{ $member->chapter->code }} — {{ $member->chapter->name }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.riders.update', $member) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="jabatan" class="border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm focus:border-[#F96400] focus:ring-0">
                                            @foreach ($jabatanOptions as $value => $label)
                                                <option value="{{ $value }}" @selected($member->jabatan === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="bg-[#0d0e10] px-3 py-1.5 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($member->user)
                                        <span class="font-semibold text-gray-900">{{ $member->user->email }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.riders.account', $member) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            <input type="email" name="email" placeholder="email@royalrecruite.id" required
                                                   class="border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm focus:border-[#F96400] focus:ring-0 w-52">
                                            <input type="password" name="password" placeholder="Password (min 8)" required
                                                   class="border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm focus:border-[#F96400] focus:ring-0 w-40">
                                            <button type="submit" class="bg-[#0d0e10] px-3 py-1.5 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                                                Buat Akun
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="text-xs font-semibold text-gray-500">
                Menyetujui pengajuan di menu Approvals hanya membuat profil member tanpa akun.
                Akun login dibuat manual di halaman ini sesuai kebijakan keanggotaan.
            </p>

        </div>
    </div>
</x-app-layout>
