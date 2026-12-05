<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Pemulihan Akun</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Atur Kata Sandi Baru</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">Masukkan kata sandi baru yang aman untuk akunmu.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi Baru</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</x-guest-layout>
