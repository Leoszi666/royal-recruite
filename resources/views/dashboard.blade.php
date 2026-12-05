<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            Rider Pass
        </h2>
        <p class="text-sm text-gray-500">Kartu keanggotaan digital Royal Recruite Nusantara</p>
    </x-slot>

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

            @include('partials.rider-pass-card', ['member' => $member, 'card' => $card, 'chapters' => $chapters, 'bikeModels' => $bikeModels])
        </div>
    </div>
</x-app-layout>
