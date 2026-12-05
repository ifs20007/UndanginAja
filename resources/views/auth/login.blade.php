<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Selamat Datang Kembali</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Masuk ke Akunmu</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">Lanjutkan menyusun undangan atau pantau konfirmasi RSVP tamu.</p>
        </div>

        @if (session('status'))
            <div role="status" class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#3F6A58]/40 text-xs text-[#3F6A58] font-medium">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-[#1F1B18]">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#9F4A54] hover:underline">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1">
                <label for="remember_me" class="inline-flex items-center gap-2.5 text-xs sm:text-sm text-[#6B635B]">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 rounded border-[#E7E2DA] text-[#9F4A54] focus:ring-[#9F4A54]"
                    >
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                Masuk
            </button>
        </form>

        @if (Route::has('register'))
            <p class="pt-4 border-t border-[#E7E2DA] text-center text-xs sm:text-sm text-[#6B635B]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#9F4A54] hover:underline">Daftar gratis sekarang</a>
            </p>
        @endif
    </div>
</x-guest-layout>
