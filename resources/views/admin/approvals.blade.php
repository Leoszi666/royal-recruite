<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">


            <x-flash :message="session('status')" :autoDismiss="6000" />

            <x-flash :message="session('error')" type="error" />


            {{-- Pending queue --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Antrian Pending</h3>
                    <span class="text-xs font-bold text-[#F96400]">{{ $pending->count() }} pengajuan</span>
                </div>

                @if ($pending->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Tidak ada pengajuan pending.</p>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($pending as $req)
                            <li class="px-6 py-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="font-['Barlow_Condensed',sans-serif] font-extrabold text-lg text-gray-900">{{ $req->request_code }}</span>
                                        <span class="text-xs font-bold uppercase tracking-widest text-[#F96400]">{{ $req->chapter->code }}</span>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $req->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $req->phone }} · {{ $req->bike }} · diajukan {{ $req->submitted_at->translatedFormat('d M Y H:i') }}</p>
                                    @if ($req->stnk_path)
                                        <a href="{{ asset('storage/'.$req->stnk_path) }}" target="_blank" class="text-xs font-semibold text-blue-600 underline">Lihat STNK</a>
                                    @endif
                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch gap-3">
                                    <form method="POST" action="{{ route('admin.approvals.approve', $req) }}">
                                        @csrf
                                        <button type="submit" class="w-full bg-[#0d0e10] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.approvals.reject', $req) }}" class="flex flex-col sm:flex-row items-stretch gap-2">
                                        @csrf
                                        <input type="text" name="note" placeholder="Catatan penolakan (opsional)"
                                               class="flex-1 min-w-0 border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-[#F96400] focus:ring-0">
                                        <button type="submit" class="bg-white border border-[#d93b1f] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-[#c93318] hover:bg-[#d93b1f] hover:text-white transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Renewal queue: QRIS payment proofs waiting for verification. --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Perpanjangan Membership</h3>
                    <span class="text-xs font-bold text-[#F96400]">{{ $pendingRenewals->count() }} pengajuan</span>
                </div>

                @if ($pendingRenewals->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Tidak ada pengajuan perpanjangan.</p>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($pendingRenewals as $renewal)
                            @php
                                $latestCard = $renewal->member->cards->sortByDesc('id')->first();
                            @endphp
                            <li class="px-6 py-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="font-['Barlow_Condensed',sans-serif] font-extrabold text-lg text-gray-900">{{ $renewal->member->member_code }}</span>
                                        <span class="text-xs font-bold uppercase tracking-widest text-[#F96400]">{{ $renewal->member->chapter?->code }}</span>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $renewal->member->name }}</p>
                                    <p class="text-xs text-gray-500">Berlaku hingga {{ $latestCard?->expired_at?->translatedFormat('d M Y') ?? '—' }} · diajukan {{ $renewal->created_at->translatedFormat('d M Y H:i') }}</p>
                                    <a href="{{ asset('storage/'.$renewal->proof_path) }}" target="_blank" class="text-xs font-semibold text-blue-600 underline">Lihat Bukti Pembayaran</a>
                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch gap-3">
                                    <form method="POST" action="{{ route('admin.renewals.approve', $renewal) }}">
                                        @csrf
                                        <button type="submit" class="w-full bg-[#0d0e10] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.renewals.reject', $renewal) }}" class="flex flex-col sm:flex-row items-stretch gap-2">
                                        @csrf
                                        <input type="text" name="note" placeholder="Catatan penolakan (opsional)"
                                               class="flex-1 min-w-0 border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-[#F96400] focus:ring-0">
                                        <button type="submit" class="bg-white border border-[#d93b1f] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-[#c93318] hover:bg-[#d93b1f] hover:text-white transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Registration payment queue: first-term QRIS proofs waiting for verification. --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Pembayaran Registrasi</h3>
                    <span class="text-xs font-bold text-[#F96400]">{{ $pendingRegistrations->count() }} pengajuan</span>
                </div>

                @if ($pendingRegistrations->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Tidak ada pembayaran registrasi.</p>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($pendingRegistrations as $payment)
                            <li class="px-6 py-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="font-['Barlow_Condensed',sans-serif] font-extrabold text-lg text-gray-900">{{ $payment->member->member_code }}</span>
                                        <span class="text-xs font-bold uppercase tracking-widest text-[#F96400]">{{ $payment->member->chapter?->code }}</span>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $payment->member->name }}</p>
                                    <p class="text-xs text-gray-500">Iuran Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }} · diajukan {{ $payment->created_at->translatedFormat('d M Y H:i') }}</p>
                                    <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" class="text-xs font-semibold text-blue-600 underline">Lihat Bukti Pembayaran</a>
                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch gap-3">
                                    <form method="POST" action="{{ route('admin.registrations.approve', $payment) }}">
                                        @csrf
                                        <button type="submit" class="w-full bg-[#0d0e10] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-white hover:bg-[#F96400] transition-colors">
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.registrations.reject', $payment) }}" class="flex flex-col sm:flex-row items-stretch gap-2">
                                        @csrf
                                        <input type="text" name="note" placeholder="Catatan penolakan (opsional)"
                                               class="flex-1 min-w-0 border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-[#F96400] focus:ring-0">
                                        <button type="submit" class="bg-white border border-[#d93b1f] px-5 py-2 text-xs font-extrabold uppercase tracking-widest text-[#c93318] hover:bg-[#d93b1f] hover:text-white transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Decision history --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Riwayat Keputusan</h3>
                </div>

                @if ($decided->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Belum ada keputusan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[768px] text-sm">
                            <thead>
                            <tr class="text-left text-xs font-extrabold uppercase tracking-widest text-gray-500 border-b border-gray-200">
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Chapter</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Catatan</th>
                                <th class="px-6 py-3">Diputuskan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($decided as $req)
                                <tr>
                                    <td class="px-6 py-3 font-bold text-gray-900">{{ $req->request_code }}</td>
                                    <td class="px-6 py-3">{{ $req->name }}</td>
                                    <td class="px-6 py-3">{{ $req->chapter->code }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-extrabold uppercase tracking-widest {{ $req->status === 'approved' ? 'text-green-600' : 'text-[#c93318]' }}">
                                            {{ $req->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-500">{{ $req->note ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-500">{{ $req->decided_at?->translatedFormat('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Renewal decision history --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Riwayat Perpanjangan</h3>
                </div>

                @if ($decidedRenewals->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Belum ada keputusan perpanjangan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[768px] text-sm">
                            <thead>
                            <tr class="text-left text-xs font-extrabold uppercase tracking-widest text-gray-500 border-b border-gray-200">
                                <th class="px-6 py-3">Nomor Member</th>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Chapter</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Catatan</th>
                                <th class="px-6 py-3">Diputuskan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($decidedRenewals as $renewal)
                                <tr>
                                    <td class="px-6 py-3 font-bold text-gray-900">{{ $renewal->member->member_code }}</td>
                                    <td class="px-6 py-3">{{ $renewal->member->name }}</td>
                                    <td class="px-6 py-3">{{ $renewal->member->chapter?->code }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-extrabold uppercase tracking-widest {{ $renewal->status === 'approved' ? 'text-green-600' : 'text-[#c93318]' }}">
                                            {{ $renewal->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-500">{{ $renewal->note ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-500">{{ $renewal->decided_at?->translatedFormat('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Registration payment decision history --}}
            <div class="bg-surface border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-bold uppercase tracking-widest text-sm text-gray-900">Riwayat Pembayaran Registrasi</h3>
                </div>

                @if ($decidedRegistrations->isEmpty())
                    <p class="px-6 py-8 text-sm text-gray-500">Belum ada keputusan pembayaran registrasi.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[768px] text-sm">
                            <thead>
                            <tr class="text-left text-xs font-extrabold uppercase tracking-widest text-gray-500 border-b border-gray-200">
                                <th class="px-6 py-3">Nomor Member</th>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Chapter</th>
                                <th class="px-6 py-3">Iuran</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Catatan</th>
                                <th class="px-6 py-3">Diputuskan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($decidedRegistrations as $payment)
                                <tr>
                                    <td class="px-6 py-3 font-bold text-gray-900">{{ $payment->member->member_code }}</td>
                                    <td class="px-6 py-3">{{ $payment->member->name }}</td>
                                    <td class="px-6 py-3">{{ $payment->member->chapter?->code }}</td>
                                    <td class="px-6 py-3">Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-extrabold uppercase tracking-widest {{ $payment->status === 'approved' ? 'text-green-600' : 'text-[#c93318]' }}">
                                            {{ $payment->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-500">{{ $payment->note ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-500">{{ $payment->decided_at?->translatedFormat('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
