<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Mulai Gratis</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Buat Akun Baru</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">Daftar untuk mulai membuat undangan pernikahan digital pertamamu.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama lengkap kamu"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Konfirmasi Kata Sandi</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18] placeholder-[#6B635B]/60"
                >
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                Daftar Akun
            </button>
        </form>

        <p class="pt-4 border-t border-[#E7E2DA] text-center text-xs sm:text-sm text-[#6B635B]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#9F4A54] hover:underline">Masuk di sini</a>
        </p>
    </div>
</x-guest-layout>
