@extends('layouts.dashboard')

@section('title', 'Buat Undangan Baru')

@section('content')
@php
    $maxPhotos = auth()->user()->getMaxGalleryPhotos();
    $defaultTemplateId = old('template_id', $freeTemplates->first()?->id);
@endphp

<div class="max-w-4xl space-y-6">
    <div>
        <a href="{{ route('invitations.index') }}" class="text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18] transition">
            Kembali ke Undangan Saya
        </a>
        <h2 class="mt-1 text-2xl font-semibold text-[#1F1B18]">Buat Undangan Baru</h2>
        <p class="mt-1 text-sm text-[#6B635B]">Lengkapi data utama acara dan pilih tema. Kamu selalu bisa melengkapi galeri, musik, dan kisah cinta nanti di editor.</p>
    </div>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-white border border-[#A63D40]/45 text-sm text-[#A63D40] space-y-1">
            <p class="font-semibold">Mohon periksa kembali isian berikut:</p>
            <ul class="list-disc pl-5 text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invitations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ advancedOpen: false, filesCount: 0, messageText: @js(old('message', '')) }">
        @csrf

        <!-- 1. Mempelai -->
        <section class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-4">
            <div>
                <h3 class="text-base font-semibold text-[#1F1B18]">1. Informasi Mempelai</h3>
                <p class="text-xs text-[#6B635B]">Nama lengkap yang akan ditampilkan pada sampul dan tautan undangan.</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="groom_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Mempelai Pria</label>
                    <input id="groom_name" type="text" name="groom_name" value="{{ old('groom_name') }}" required placeholder="Contoh: Ahmad Fauzi" class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                </div>
                <div>
                    <label for="bride_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Mempelai Wanita</label>
                    <input id="bride_name" type="text" name="bride_name" value="{{ old('bride_name') }}" required placeholder="Contoh: Siti Nurhaliza" class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                </div>
            </div>
        </section>

        <!-- 2. Acara & Lokasi -->
        <section class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-4">
            <div>
                <h3 class="text-base font-semibold text-[#1F1B18]">2. Jadwal &amp; Lokasi Acara</h3>
                <p class="text-xs text-[#6B635B]">Tentukan tanggal, jam mulai, tempat, alamat lengkap, dan tautan Google Maps.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="event_date" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Tanggal Acara</label>
                    <input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                </div>
                <div>
                    <label for="event_time" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Jam Mulai</label>
                    <input id="event_time" type="time" name="event_time" value="{{ old('event_time', '08:00') }}" required class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                </div>
            </div>

            <div>
                <label for="venue_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Gedung / Tempat</label>
                <input id="venue_name" type="text" name="venue_name" value="{{ old('venue_name') }}" required placeholder="Contoh: Gedung Balai Kartini" class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
            </div>

            <div>
                <label for="venue_address" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Lengkap</label>
                <textarea id="venue_address" name="venue_address" rows="2" required placeholder="Jl. Gatot Subroto Kav. 37, Jakarta Selatan" class="w-full px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">{{ old('venue_address') }}</textarea>
            </div>

            <div>
                <label for="google_maps_url" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Tautan Google Maps (Opsional)</label>
                <input id="google_maps_url" type="url" name="google_maps_url" value="{{ old('google_maps_url') }}" placeholder="https://maps.google.com/..." class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
            </div>
        </section>

        <!-- 3. Pilih Tema -->
        <section class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-5">
            <div>
                <h3 class="text-base font-semibold text-[#1F1B18]">3. Pilih Tema Undangan</h3>
                <p class="text-xs text-[#6B635B]">Tampilan undangan publik akan langsung mengikuti desain tema yang kamu pilih di sini.</p>
            </div>

            <div class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6B635B]">Tema Gratis</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($freeTemplates as $template)
                        <label class="block relative">
                            <input type="radio" name="template_id" value="{{ $template->id }}" class="peer sr-only" {{ $defaultTemplateId == $template->id ? 'checked' : '' }}>
                            <div class="rounded-xl border-2 border-[#E7E2DA] overflow-hidden peer-checked:border-[#9F4A54] transition bg-[#FAF8F5]">
                                <div class="aspect-[3/4] overflow-hidden border-b border-[#E7E2DA]">
                                    <img src="{{ $template->thumbnail }}" alt="{{ $template->name }}" width="600" height="800" loading="lazy" class="w-full h-full object-cover">
                                </div>
                                <div class="p-3 bg-white flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-[#1F1B18] truncate">{{ $template->name }}</p>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md shrink-0">Gratis</span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="space-y-3 pt-2 border-t border-[#E7E2DA]">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Tema Premium (Pro &amp; Business)</p>
                    @unless($canUsePremium)
                        <a href="{{ route('subscription.index') }}" class="text-xs font-semibold text-[#9F4A54] hover:underline">Lihat Paket Upgrade</a>
                    @endunless
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($premiumTemplates as $template)
                        <label class="block relative {{ $canUsePremium ? '' : 'opacity-70' }}">
                            <input type="radio" name="template_id" value="{{ $template->id }}" class="peer sr-only" {{ $defaultTemplateId == $template->id ? 'checked' : '' }} {{ $canUsePremium ? '' : 'disabled' }}>
                            <div class="rounded-xl border-2 border-[#E7E2DA] overflow-hidden peer-checked:border-[#9F4A54] transition bg-[#FAF8F5]">
                                <div class="aspect-[3/4] overflow-hidden border-b border-[#E7E2DA]">
                                    <img src="{{ $template->thumbnail }}" alt="{{ $template->name }}" width="600" height="800" loading="lazy" class="w-full h-full object-cover">
                                </div>
                                <div class="p-3 bg-white flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-[#1F1B18] truncate">{{ $template->name }}</p>
                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-[#FAF8F5] border border-[#E7E2DA] text-[#8C6D46] rounded-md shrink-0">
                                        {{ $canUsePremium ? 'Pro+' : 'Terkunci' }}
                                    </span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. Pengaturan Opsional (Pesan, Keluarga, Amplop, Foto) -->
        <section class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-4">
            <button
                type="button"
                @click="advancedOpen = !advancedOpen"
                :aria-expanded="advancedOpen ? 'true' : 'false'"
                class="w-full flex items-center justify-between text-left"
            >
                <div>
                    <h3 class="text-base font-semibold text-[#1F1B18]">4. Detail Tambahan (Opsional)</h3>
                    <p class="text-xs text-[#6B635B]">Pesan pembuka, nama orang tua, jadwal Akad &amp; Resepsi, amplop digital, dan foto galeri.</p>
                </div>
                <span class="text-xs font-semibold text-[#9F4A54]" x-text="advancedOpen ? 'Tutup' : 'Buka'"></span>
            </button>

            <div x-show="advancedOpen" x-cloak class="pt-4 border-t border-[#E7E2DA] space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="message" class="text-xs font-semibold text-[#1F1B18]">Pesan Pembuka</label>
                        <span class="text-[11px] text-[#6B635B]" x-text="messageText.length + ' / 1000'"></span>
                    </div>
                    <textarea id="message" name="message" rows="3" maxlength="1000" x-model="messageText" placeholder="Salam pembuka untuk tamu undangan" class="w-full px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg"></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-2.5">
                        <p class="text-xs font-semibold text-[#8C6D46]">Orang Tua Mempelai Pria</p>
                        <input type="text" name="theme_config[groom_father]" value="{{ old('theme_config.groom_father') }}" placeholder="Nama Ayah" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                        <input type="text" name="theme_config[groom_mother]" value="{{ old('theme_config.groom_mother') }}" placeholder="Nama Ibu" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                    </div>
                    <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-2.5">
                        <p class="text-xs font-semibold text-[#8C6D46]">Orang Tua Mempelai Wanita</p>
                        <input type="text" name="theme_config[bride_father]" value="{{ old('theme_config.bride_father') }}" placeholder="Nama Ayah" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                        <input type="text" name="theme_config[bride_mother]" value="{{ old('theme_config.bride_mother') }}" placeholder="Nama Ibu" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label for="akad_time" class="block text-xs font-medium text-[#6B635B] mb-1">Jam Akad</label>
                        <input id="akad_time" type="text" name="theme_config[akad_time]" value="{{ old('theme_config.akad_time', '08:00 - 10:00 WIB') }}" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                    <div>
                        <label for="resepsi_time" class="block text-xs font-medium text-[#6B635B] mb-1">Jam Resepsi</label>
                        <input id="resepsi_time" type="text" name="theme_config[resepsi_time]" value="{{ old('theme_config.resepsi_time', '11:00 - 14:00 WIB') }}" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                    <div>
                        <label for="dresscode" class="block text-xs font-medium text-[#6B635B] mb-1">Panduan Busana</label>
                        <input id="dresscode" type="text" name="dresscode" value="{{ old('dresscode') }}" placeholder="Batik Formal / Pastel" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label for="bank_name" class="block text-xs font-medium text-[#6B635B] mb-1">Bank / E-Wallet</label>
                        <input id="bank_name" type="text" name="theme_config[bank_name]" value="{{ old('theme_config.bank_name') }}" placeholder="BCA / Mandiri" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                    <div>
                        <label for="bank_account" class="block text-xs font-medium text-[#6B635B] mb-1">Nomor Rekening</label>
                        <input id="bank_account" type="text" name="theme_config[bank_account]" value="{{ old('theme_config.bank_account') }}" placeholder="Nomor rekening" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                    <div>
                        <label for="bank_owner" class="block text-xs font-medium text-[#6B635B] mb-1">Atas Nama</label>
                        <input id="bank_owner" type="text" name="theme_config[bank_owner]" value="{{ old('theme_config.bank_owner') }}" placeholder="Nama pemilik rekening" class="w-full min-h-[38px] px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    </div>
                </div>

                <div>
                    <label for="gallery_photos" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Unggah Foto Galeri (Maks. {{ $maxPhotos }} foto)</label>
                    <input id="gallery_photos" type="file" name="gallery_photos[]" multiple accept="image/jpeg,image/png,image/webp,image/gif" @change="filesCount = $event.target.files.length" class="block w-full text-xs text-[#6B635B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#E7E2DA] file:text-xs file:font-semibold file:bg-[#FAF8F5] file:text-[#1F1B18]">
                    <p x-show="filesCount > 0" x-cloak class="mt-1.5 text-xs text-[#3F6A58] font-medium" x-text="filesCount + ' foto siap diunggah.'"></p>
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('invitations.index') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-sm font-semibold text-[#1F1B18]">
                Batal
            </a>
            <button type="submit" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition">
                Simpan &amp; Buat Undangan
            </button>
        </div>
    </form>
</div>
@endsection
