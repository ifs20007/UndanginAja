<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Pemulihan Akun</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Lupa Kata Sandi</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">
                Masukkan alamat email akunmu. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#3F6A58]/40 text-xs text-[#3F6A58] font-medium">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                    placeholder="nama@email.com"
                    class="w-full min-h-[44px] px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full min-h-[46px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                Kirim Tautan Atur Ulang
            </button>
        </form>

        <p class="pt-4 border-t border-[#E7E2DA] text-center text-xs text-[#6B635B]">
            <a href="{{ route('login') }}" class="font-semibold text-[#9F4A54] hover:underline">Kembali ke halaman Masuk</a>
        </p>
    </div>
</x-guest-layout>
