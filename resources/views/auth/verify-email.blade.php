<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Verifikasi Email</p>
            <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">Konfirmasi Alamat Emailmu</h2>
            <p class="mt-2 text-xs sm:text-sm text-[#6B635B] leading-relaxed">
                Terima kasih telah mendaftar. Sebelum mulai, silakan klik tautan verifikasi yang baru saja kami kirim ke emailmu. Jika belum masuk, kamu dapat meminta kirim ulang di bawah ini.
            </p>
        </div>

        @if (session('status') === 'verification-link-sent')
            <div role="status" class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#3F6A58]/40 text-xs text-[#3F6A58] font-medium">
                Tautan verifikasi baru telah dikirim ke alamat email pendaftaranmu.
            </div>
        @endif

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold transition"
                >
                    Kirim Ulang Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-lg border border-[#E7E2DA] text-xs sm:text-sm font-semibold text-[#6B635B] hover:text-[#1F1B18] hover:bg-[#FAF8F5] transition"
                >
                    Keluar
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
