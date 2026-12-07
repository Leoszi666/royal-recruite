{{-- Section Rider Pass: the member card partial over a mountain photo. --}}
{{-- Vars: $member (?Member), $card (?MembershipCard), $chapters, $bikeModels --}}
<section id="iuran" class="relative overflow-hidden py-section scroll-mt-20">
    <img src="{{ asset('assets/himalayan.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-secondary/80"></div>
    <div class="relative max-w-[720px] mx-auto px-gutter-md flex flex-col items-center">
        <h2 class="font-headline text-headline-lg uppercase text-on-secondary text-center mb-gutter-md">Rider Pass</h2>
        @include('partials.rider-pass-card', ['member' => $member, 'card' => $card, 'chapters' => $chapters, 'bikeModels' => $bikeModels, 'registrationPayment' => $registrationPayment, 'registrationFee' => $registrationFee])
    </div>
</section>
