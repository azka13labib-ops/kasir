<x-guest-layout>
    <!-- Card Header -->
    <div class="mb-6 text-center select-none">
        <h2 class="font-extrabold text-2xl uppercase tracking-widest text-[#111111] mb-1">SIGN IN</h2>
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Access your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username / Email -->
        <div class="mb-5">
            <label for="username" class="block text-xs font-extrabold uppercase tracking-widest text-[#111111] mb-1.5">USERNAME / EMAIL</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                   placeholder="Enter your username or email"
                   class="w-full bg-white border-[2.53px] border-[#111111] px-4 py-3 text-sm font-bold text-[#111111] placeholder-gray-400 rounded-none focus:outline-none focus:ring-0 focus:border-[#111111] focus:shadow-[4px_4px_0px_0px_#7f77dd] transition-all duration-120" />
            @if($errors->has('username'))
                <p class="text-[11px] font-bold text-red-600 uppercase tracking-wide mt-1.5">{{ $errors->first('username') }}</p>
            @endif
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-xs font-extrabold uppercase tracking-widest text-[#111111] mb-1.5">PASSWORD</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full bg-white border-[2.53px] border-[#111111] px-4 py-3 pr-12 text-sm font-bold text-[#111111] placeholder-gray-400 rounded-none focus:outline-none focus:ring-0 focus:border-[#111111] focus:shadow-[4px_4px_0px_0px_#7f77dd] transition-all duration-120" />
                <!-- Tombol Tampilkan/Sembunyikan Password -->
                <button type="button" id="btn-toggle-password"
                        onclick="togglePassword()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#111111] transition-colors duration-120 focus:outline-none"
                        title="Tampilkan / Sembunyikan Password">
                    <!-- Ikon Mata Terbuka (password tersembunyi) -->
                    <svg id="ikon-mata-terbuka" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <!-- Ikon Mata Tertutup (password terlihat) -->
                    <svg id="ikon-mata-tertutup" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            @if($errors->has('password'))
                <p class="text-[11px] font-bold text-red-600 uppercase tracking-wide mt-1.5">{{ $errors->first('password') }}</p>
            @endif
        </div>


        <!-- Dashed Divider -->
        <hr class="border-t-[2.53px] border-dashed border-[#111111] my-6" />

        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-[#7f77dd] text-white font-extrabold text-xs uppercase tracking-widest py-3.5 border-[2.53px] border-[#111111] shadow-[4px_4px_0px_0px_#111111] hover:-translate-x-[1px] hover:-translate-y-[1px] hover:shadow-[5px_5px_0px_0px_#111111] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_#111111] transition-all duration-120 cursor-pointer select-none">
            LOG IN
        </button>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <a class="block text-center mt-4 text-xs font-extrabold uppercase tracking-widest text-[#7f77dd] underline hover:text-[#111111] transition-colors duration-120" 
               href="{{ route('password.request') }}">
                Forgot password?
            </a>
        @endif
    </form>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const ikonTerbuka = document.getElementById('ikon-mata-terbuka');
            const ikonTertutup = document.getElementById('ikon-mata-tertutup');

            if (input.type === 'password') {
                // Tampilkan password
                input.type = 'text';
                ikonTerbuka.classList.add('hidden');
                ikonTertutup.classList.remove('hidden');
            } else {
                // Sembunyikan password
                input.type = 'password';
                ikonTerbuka.classList.remove('hidden');
                ikonTertutup.classList.add('hidden');
            }
        }
    </script>
</x-guest-layout>
