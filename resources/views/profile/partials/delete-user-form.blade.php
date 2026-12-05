<section
    class="space-y-4"
    x-data="{ confirmDeleteOpen: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }"
    @keydown.escape.window="confirmDeleteOpen = false"
>
    <header>
        <h3 class="text-base font-semibold text-[#A63D40]">Hapus Akun</h3>
        <p class="mt-1 text-xs sm:text-sm text-[#6B635B] leading-relaxed">
            Menghapus akun akan menghapus seluruh undangan, galeri foto, dan data tamu secara permanen. Pastikan kamu sudah mengekspor data tamu yang masih dibutuhkan.
        </p>
    </header>

    <button
        type="button"
        @click="confirmDeleteOpen = true"
        class="min-h-[42px] px-5 py-2 rounded-lg border border-[#A63D40] text-[#A63D40] hover:bg-[#A63D40] hover:text-white text-xs sm:text-sm font-semibold transition"
    >
        Hapus Akun Saya
    </button>

    <div
        x-show="confirmDeleteOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-account-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1B18]/55"
        @click.self="confirmDeleteOpen = false"
    >
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-white rounded-xl border border-[#E7E2DA] shadow-lg max-w-md w-full p-6 space-y-4">
            @csrf
            @method('delete')

            <h4 id="delete-account-title" class="text-lg font-semibold text-[#1F1B18]">
                Yakin ingin menghapus akun ini?
            </h4>
            <p class="text-xs sm:text-sm text-[#6B635B] leading-relaxed">
                Tindakan ini bersifat permanen. Masukkan kata sandimu untuk mengonfirmasi penghapusan akun.
            </p>

            <div>
                <label for="delete_account_password" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Kata Sandi</label>
                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    required
                    placeholder="Masukkan kata sandimu"
                    class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                >
                @foreach($errors->userDeletion->get('password') as $message)
                    <p class="mt-1.5 text-xs text-[#A63D40] font-medium">{{ $message }}</p>
                @endforeach
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button
                    type="button"
                    @click="confirmDeleteOpen = false"
                    class="min-h-[40px] px-4 py-2 rounded-lg border border-[#E7E2DA] text-xs font-semibold text-[#1F1B18] hover:bg-[#FAF8F5]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="min-h-[40px] px-4 py-2 rounded-lg bg-[#A63D40] hover:bg-[#8E3336] text-white text-xs font-semibold"
                >
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </div>
</section>
