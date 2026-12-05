<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            Rider Pass
        </h2>
        <p class="text-sm text-gray-500">Kartu keanggotaan digital Royal Recruite Nusantara</p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-[760px] mx-auto px-4 sm:px-6">

            <x-flash :message="session('status')" class="mb-6" :autoDismiss="6000" />

            <x-flash :message="session('error')" type="error" class="mb-6" />

            @include('partials.rider-pass-card', ['member' => $member, 'card' => $card, 'chapters' => $chapters, 'bikeModels' => $bikeModels])
        </div>
    </div>
</x-app-layout>
