<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="font-black text-2xl uppercase tracking-tight text-black">Sign In</h2>
        <p class="text-xs font-semibold text-gray-500 uppercase mt-1">Access your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" :value="__('Username / Email')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" type="checkbox" class="rounded-none border-2 border-black text-neupurple focus:ring-0 focus:ring-offset-0 w-5 h-5 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] cursor-pointer" name="remember">
                <span class="ms-3 text-xs font-extrabold text-black uppercase tracking-wider">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-8 pt-4 border-t-2 border-dashed border-black">
            @if (Route::has('password.request'))
                <a class="underline text-xs font-extrabold text-black hover:text-neupurple transition-colors duration-150" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
