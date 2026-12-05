<section class="space-y-5">
    <header>
        <h3 class="text-base font-semibold text-[#1F1B18]">Informasi Profil</h3>
        <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">
            Perbarui nama tampilan dan alamat email utama yang terhubung ke akunmu.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
            >
            @error('name')
                <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3.5 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-xs text-[#6B635B] space-y-1.5">
                    <p>Alamat email ini belum terverifikasi.</p>
                    <button type="submit" form="send-verification" class="font-semibold text-[#9F4A54] hover:underline">
                        Kirim ulang email verifikasi
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="font-medium text-[#3F6A58]">
                            Tautan verifikasi baru telah dikirim ke alamat emailmu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button
                type="submit"
                class="min-h-[42px] px-5 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold transition"
            >
                Simpan Profil
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-medium text-[#3F6A58]"
                    role="status"
                >
                    Perubahan profil tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
