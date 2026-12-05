<section class="space-y-5">
    <header>
        <h3 class="text-base font-semibold text-[#1F1B18]">Ubah Kata Sandi</h3>
        <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">
            Gunakan kata sandi yang kuat dan unik untuk menjaga keamanan data undangan serta buku tamumu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi Saat Ini</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
            >
            @foreach($errors->updatePassword->get('current_password') as $message)
                <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi Baru</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
            >
            @foreach($errors->updatePassword->get('password') as $message)
                <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
            >
            @foreach($errors->updatePassword->get('password_confirmation') as $message)
                <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
            @endforeach
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button
                type="submit"
                class="min-h-[42px] px-5 py-2 rounded-lg bg-[#1F1B18] hover:bg-[#352F2A] text-white text-xs sm:text-sm font-semibold transition"
            >
                Perbarui Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-medium text-[#3F6A58]"
                    role="status"
                >
                    Kata sandi berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
