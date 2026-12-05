<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Keamanan Akun</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Konfirmasi Kata Sandi</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">
                Area ini dilindungi keamanan tambahan. Masukkan kata sandimu terlebih dahulu untuk melanjutkan.
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <div>
                <label for="password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                Konfirmasi
            </button>
        </form>
    </div>
</x-guest-layout>
