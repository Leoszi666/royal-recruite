<x-guest-layout>
    <x-auth-session-status class="mb-gutter-md" :status="session('status')" />

    <h1 class="font-title text-headline-lg uppercase text-on-surface">Masuk</h1>

    <form method="POST" action="{{ route('login') }}" class="mt-gutter-lg flex flex-col gap-gutter-md">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="block mt-gutter-xs w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="email@anda.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="'Password'" />
            <x-text-input id="password" class="block mt-gutter-xs w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember me and forgot password -->
        <div class="flex items-center justify-between gap-gutter-sm">
            <label for="remember_me" class="inline-flex items-center gap-gutter-xs text-body-md text-on-surface-variant cursor-pointer">
                <input id="remember_me" type="checkbox" class="accent-primary" name="remember">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a class="font-label text-label-sm uppercase text-on-surface-variant hover:text-primary transition-colors" href="{{ route('password.request') }}">
                    Lupa Password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full py-3 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary transition-colors">
            Masuk
        </button>

        <p class="text-center text-body-md text-on-surface-variant">
            Belum punya akun?
            <a href="{{ route('home').'#iuran' }}" class="font-semibold text-on-surface underline hover:text-primary transition-colors">
                Gabung Chapter
            </a>
        </p>
    </form>
</x-guest-layout>
