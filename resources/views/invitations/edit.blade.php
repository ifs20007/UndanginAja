@extends('layouts.dashboard')

@section('title', 'Editor Undangan')

@section('actions')
    <div class="flex items-center gap-2">
        <a
            href="{{ route('public.invitation', $invitation->slug) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-1.5 min-h-[40px] px-3.5 py-2 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-xs sm:text-sm font-semibold text-[#1F1B18] transition"
        >
            <span>Pratinjau</span>
        </a>
        <button
            type="submit"
            form="invitation-editor-form"
            class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold transition"
        >
            Simpan Perubahan
        </button>
    </div>
@endsection

@section('content')
@php
    $user = auth()->user();
    $cfg = $invitation->theme_config ?? [];
    $bankAccounts = $cfg['bank_accounts'] ?? [];
    if (empty($bankAccounts) && (! empty($cfg['bank_name']) || ! empty($cfg['bank_account']))) {
        $bankAccounts = [[
            'bank_name' => $cfg['bank_name'] ?? 'Bank Central Asia (BCA)',
            'account_number' => $cfg['bank_account'] ?? '',
            'account_holder' => $cfg['bank_owner'] ?? $invitation->groom_name,
        ]];
    }
    $acc1 = $bankAccounts[0] ?? ['bank_name' => '', 'account_number' => '', 'account_holder' => ''];
    $acc2 = $bankAccounts[1] ?? ['bank_name' => '', 'account_number' => '', 'account_holder' => ''];

    $maxPhotos = $user->getMaxGalleryPhotos();
    $currentPhotos = $invitation->galleries->count();
    $remainingPhotos = max(0, $maxPhotos - $currentPhotos);
    $hasLoveStory = $user->hasFeature('love_story');

    $initialStories = old('love_stories', $invitation->love_stories ?? [
        ['date' => '', 'title' => '', 'story' => ''],
    ]);
    if (empty($initialStories)) {
        $initialStories = [['date' => '', 'title' => '', 'story' => '']];
    }

    $selectedTpl = old('template_id', $invitation->template_id);
    $currentMusic = old('music_url', $invitation->music_url ?? $cfg['audio_url'] ?? '');
@endphp

<div
    class="space-y-6"
    x-data="invitationEditor()"
    @keydown.escape.window="deleteModalOpen = false"
>
    <!-- Back link & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <a href="{{ route('invitations.index') }}" class="text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18] transition">
                Kembali ke Undangan Saya
            </a>
            <h2 class="mt-1 text-xl sm:text-2xl font-semibold text-[#1F1B18]">
                <span x-text="previewGroom || @js($invitation->groom_name)">{{ $invitation->groom_name }}</span>
                &amp;
                <span x-text="previewBride || @js($invitation->bride_name)">{{ $invitation->bride_name }}</span>
            </h2>
        </div>

        <div class="flex items-center gap-2">
            @if($invitation->is_published)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-[#3F6A58]/10 text-[#3F6A58] text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3F6A58]" aria-hidden="true"></span>
                    Tayang
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-[#B4762C]/15 text-[#8A5A1E] text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#B4762C]" aria-hidden="true"></span>
                    Masih Draf
                </span>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-white border border-[#A63D40]/45 text-sm text-[#A63D40] space-y-1">
            <p class="font-semibold">Mohon periksa kembali beberapa isian berikut:</p>
            <ul class="list-disc pl-5 text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 8-Tab Horizontal Scrollable Bar -->
    <nav aria-label="Bagian editor undangan" class="bg-white rounded-xl border border-[#E7E2DA] p-1.5 overflow-x-auto">
        <div role="tablist" class="flex items-center gap-1 min-w-max">
            <template x-for="tab in tabs" :key="tab.id">
                <button
                    type="button"
                    role="tab"
                    :id="'tab-' + tab.id"
                    :aria-selected="activeTab === tab.id ? 'true' : 'false'"
                    @click="activeTab = tab.id"
                    class="min-h-[40px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-medium transition whitespace-nowrap"
                    :class="activeTab === tab.id ? 'bg-[#9F4A54] text-white font-semibold' : 'text-[#6B635B] hover:bg-[#FAF8F5] hover:text-[#1F1B18]'"
                    x-text="tab.label"
                ></button>
            </template>
        </div>
    </nav>

    <!-- 2-Column Workspace (Left 65% Editor, Right 35% Sticky Preview & Actions) -->
    <div class="grid xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-8 space-y-6">
            <form
                id="invitation-editor-form"
                action="{{ route('invitations.update', $invitation) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf
                @method('PUT')

                <!-- TAB 1: Mempelai & Keluarga -->
                <section x-show="activeTab === 'mempelai'" class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Mempelai &amp; Keluarga</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Lengkapi nama mempelai, nama panggilan, urutan anak, dan nama kedua orang tua.</p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="groom_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Lengkap Mempelai Pria</label>
                            <input
                                id="groom_name"
                                type="text"
                                name="groom_name"
                                x-model="previewGroom"
                                required
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                        <div>
                            <label for="bride_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Lengkap Mempelai Wanita</label>
                            <input
                                id="bride_name"
                                type="text"
                                name="bride_name"
                                x-model="previewBride"
                                required
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-[#E7E2DA]">
                        <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Keluarga Mempelai Pria</p>
                            <div>
                                <label for="groom_nickname" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Panggilan</label>
                                <input id="groom_nickname" type="text" name="theme_config[groom_nickname]" value="{{ old('theme_config.groom_nickname', $cfg['groom_nickname'] ?? '') }}" placeholder="Contoh: Raka" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="groom_order" class="block text-xs font-medium text-[#6B635B] mb-1">Urutan Anak</label>
                                <input id="groom_order" type="text" name="theme_config[groom_order]" value="{{ old('theme_config.groom_order', $cfg['groom_order'] ?? 'Putra pertama dari') }}" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="groom_father" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Ayah</label>
                                <input id="groom_father" type="text" name="theme_config[groom_father]" value="{{ old('theme_config.groom_father', $cfg['groom_father'] ?? '') }}" placeholder="Bapak ..." class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="groom_mother" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Ibu</label>
                                <input id="groom_mother" type="text" name="theme_config[groom_mother]" value="{{ old('theme_config.groom_mother', $cfg['groom_mother'] ?? '') }}" placeholder="Ibu ..." class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="groom_instagram" class="block text-xs font-medium text-[#6B635B] mb-1">Instagram (Opsional)</label>
                                <input id="groom_instagram" type="text" name="theme_config[groom_instagram]" value="{{ old('theme_config.groom_instagram', $cfg['groom_instagram'] ?? '') }}" placeholder="@username" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Keluarga Mempelai Wanita</p>
                            <div>
                                <label for="bride_nickname" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Panggilan</label>
                                <input id="bride_nickname" type="text" name="theme_config[bride_nickname]" value="{{ old('theme_config.bride_nickname', $cfg['bride_nickname'] ?? '') }}" placeholder="Contoh: Alya" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="bride_order" class="block text-xs font-medium text-[#6B635B] mb-1">Urutan Anak</label>
                                <input id="bride_order" type="text" name="theme_config[bride_order]" value="{{ old('theme_config.bride_order', $cfg['bride_order'] ?? 'Putri kedua dari') }}" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="bride_father" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Ayah</label>
                                <input id="bride_father" type="text" name="theme_config[bride_father]" value="{{ old('theme_config.bride_father', $cfg['bride_father'] ?? '') }}" placeholder="Bapak ..." class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="bride_mother" class="block text-xs font-medium text-[#6B635B] mb-1">Nama Ibu</label>
                                <input id="bride_mother" type="text" name="theme_config[bride_mother]" value="{{ old('theme_config.bride_mother', $cfg['bride_mother'] ?? '') }}" placeholder="Ibu ..." class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="bride_instagram" class="block text-xs font-medium text-[#6B635B] mb-1">Instagram (Opsional)</label>
                                <input id="bride_instagram" type="text" name="theme_config[bride_instagram]" value="{{ old('theme_config.bride_instagram', $cfg['bride_instagram'] ?? '') }}" placeholder="@username" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-[#E7E2DA]">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="message" class="text-xs font-semibold text-[#1F1B18]">Pesan Pembuka Undangan</label>
                            <span class="text-[11px] text-[#6B635B]" x-text="messageText.length + ' / 1000 karakter'"></span>
                        </div>
                        <textarea
                            id="message"
                            name="message"
                            rows="3"
                            maxlength="1000"
                            x-model="messageText"
                            placeholder="Tuliskan salam pembuka atau doa untuk para tamu undangan"
                            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                        ></textarea>
                    </div>
                </section>

                <!-- TAB 2: Acara & Lokasi -->
                <section x-show="activeTab === 'acara'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Acara &amp; Lokasi</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Pisahkan jadwal Akad Nikah dan Resepsi agar tamu tidak keliru waktu.</p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="event_date" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Tanggal Utama Acara</label>
                            <input
                                id="event_date"
                                type="date"
                                name="event_date"
                                x-model="previewDate"
                                required
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                        <div>
                            <label for="event_time" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Jam Mulai Countdown</label>
                            <input
                                id="event_time"
                                type="time"
                                name="event_time"
                                value="{{ old('event_time', $invitation->event_time?->format('H:i') ?? '08:00') }}"
                                required
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="akad_time" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Rentang Waktu Akad Nikah</label>
                            <input
                                id="akad_time"
                                type="text"
                                name="theme_config[akad_time]"
                                value="{{ old('theme_config.akad_time', $cfg['akad_time'] ?? '08:00 - 10:00 WIB') }}"
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                        <div>
                            <label for="resepsi_time" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Rentang Waktu Resepsi</label>
                            <input
                                id="resepsi_time"
                                type="text"
                                name="theme_config[resepsi_time]"
                                value="{{ old('theme_config.resepsi_time', $cfg['resepsi_time'] ?? '11:00 - 14:00 WIB') }}"
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="venue_name" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Nama Gedung / Tempat Acara</label>
                        <input
                            id="venue_name"
                            type="text"
                            name="venue_name"
                            x-model="previewVenue"
                            required
                            class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                        >
                    </div>

                    <div>
                        <label for="venue_address" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Alamat Lengkap</label>
                        <textarea
                            id="venue_address"
                            name="venue_address"
                            rows="2"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                        >{{ old('venue_address', $invitation->venue_address) }}</textarea>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="google_maps_url" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Tautan Google Maps</label>
                            <input
                                id="google_maps_url"
                                type="url"
                                name="google_maps_url"
                                value="{{ old('google_maps_url', $invitation->google_maps_url) }}"
                                placeholder="https://maps.google.com/..."
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                        <div>
                            <label for="dresscode" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Panduan Busana (Dresscode)</label>
                            <input
                                id="dresscode"
                                type="text"
                                name="dresscode"
                                value="{{ old('dresscode', $invitation->dresscode ?? $cfg['dress_code_desc'] ?? '') }}"
                                placeholder="Contoh: Ivory, Champagne, atau Batik Formal"
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                    </div>
                </section>

                <!-- TAB 3: Tema & Tampilan -->
                <section x-show="activeTab === 'tema'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Tema &amp; Tampilan</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Pilih tema desain dan gaya tipografi untuk halaman undangan publik.</p>
                    </div>

                    <div>
                        <label for="custom_font" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Pilihan Tipografi Judul</label>
                        <select
                            id="custom_font"
                            name="custom_font"
                            class="w-full sm:max-w-md min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                        >
                            <option value="" {{ empty($invitation->custom_font) ? 'selected' : '' }}>Bawaan Tema</option>
                            <option value="Cormorant Garamond" {{ old('custom_font', $invitation->custom_font) === 'Cormorant Garamond' ? 'selected' : '' }}>Cormorant Garamond (Editorial Elegan)</option>
                            <option value="Playfair Display" {{ old('custom_font', $invitation->custom_font) === 'Playfair Display' ? 'selected' : '' }}>Playfair Display (Klasik)</option>
                            <option value="Cinzel" {{ old('custom_font', $invitation->custom_font) === 'Cinzel' ? 'selected' : '' }}>Cinzel (Formal &amp; Tegas)</option>
                            <option value="Great Vibes" {{ old('custom_font', $invitation->custom_font) === 'Great Vibes' ? 'selected' : '' }}>Great Vibes (Kaligrafi Lembut)</option>
                            <option value="Montserrat" {{ old('custom_font', $invitation->custom_font) === 'Montserrat' ? 'selected' : '' }}>Montserrat (Modern Minimalis)</option>
                        </select>
                    </div>

                    <div class="space-y-3 pt-2 border-t border-[#E7E2DA]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#6B635B]">Tema Gratis</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($freeTemplates as $template)
                                <label class="block relative">
                                    <input type="radio" name="template_id" value="{{ $template->id }}" class="peer sr-only" {{ $selectedTpl == $template->id ? 'checked' : '' }}>
                                    <div class="rounded-xl border-2 border-[#E7E2DA] overflow-hidden peer-checked:border-[#9F4A54] transition bg-[#FAF8F5]">
                                        <div class="aspect-[3/4] overflow-hidden border-b border-[#E7E2DA]">
                                            <img src="{{ $template->thumbnail }}" alt="{{ $template->name }}" width="600" height="800" loading="lazy" class="w-full h-full object-cover">
                                        </div>
                                        <div class="p-3 bg-white">
                                            <p class="text-xs font-semibold text-[#1F1B18] truncate">{{ $template->name }}</p>
                                            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md">Gratis</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3 pt-2 border-t border-[#E7E2DA]">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Tema Premium (Pro &amp; Business)</p>
                            @unless($canUsePremium)
                                <a href="{{ route('subscription.index') }}" class="text-xs font-semibold text-[#9F4A54] hover:underline">Lihat Paket Upgrade</a>
                            @endunless
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($premiumTemplates as $template)
                                <label class="block relative {{ $canUsePremium ? '' : 'opacity-70' }}">
                                    <input
                                        type="radio"
                                        name="template_id"
                                        value="{{ $template->id }}"
                                        class="peer sr-only"
                                        {{ $selectedTpl == $template->id ? 'checked' : '' }}
                                        {{ $canUsePremium ? '' : 'disabled' }}
                                    >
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

                <!-- TAB 4: Galeri & Musik -->
                <section x-show="activeTab === 'media'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base font-semibold text-[#1F1B18]">Galeri Foto &amp; Musik Latar</h3>
                            <p class="text-xs text-[#6B635B] mt-0.5">Unggah foto prewedding, pilih musik instrumental siap pakai, atau tambahkan tautan siaran langsung.</p>
                        </div>
                        <span class="text-xs font-semibold text-[#6B635B] px-3 py-1 rounded-md bg-[#FAF8F5] border border-[#E7E2DA] self-start sm:self-auto">
                            Kuota Foto: {{ $currentPhotos }} / {{ $maxPhotos }}
                        </span>
                    </div>

                    <!-- Existing Gallery Photos -->
                    @if($invitation->galleries->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($invitation->galleries as $photo)
                                <div class="relative rounded-lg overflow-hidden border border-[#E7E2DA] bg-[#FAF8F5] aspect-square group">
                                    <img
                                        src="{{ str_starts_with($photo->image_path, 'http') ? $photo->image_path : asset('storage/'.$photo->image_path) }}"
                                        alt="{{ $photo->caption ?? 'Foto galeri' }}"
                                        width="300"
                                        height="300"
                                        loading="lazy"
                                        class="w-full h-full object-cover"
                                    >
                                    <button
                                        type="button"
                                        @click="deleteGalleryPhoto('{{ route('invitations.galleries.destroy', [$invitation, $photo]) }}')"
                                        aria-label="Hapus foto galeri"
                                        class="absolute top-2 right-2 w-8 h-8 rounded-lg bg-[#1F1B18]/80 hover:bg-[#A63D40] text-white flex items-center justify-center transition"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-xs text-[#6B635B]">
                            Belum ada foto di galeri undangan ini. Pilih hingga {{ $maxPhotos }} foto terbaikmu di bawah.
                        </div>
                    @endif

                    <!-- Upload Photos -->
                    @if($remainingPhotos > 0)
                        <div class="p-5 rounded-xl border border-dashed border-[#8C6D46]/50 bg-[#FAF8F5] space-y-3">
                            <label for="gallery_photos" class="block text-xs font-semibold text-[#1F1B18]">
                                Tambah Foto Baru (Sisa {{ $remainingPhotos }} foto, maks. 5MB per berkas)
                            </label>
                            <input
                                id="gallery_photos"
                                type="file"
                                name="gallery_photos[]"
                                multiple
                                accept="image/jpeg,image/png,image/webp,image/gif"
                                @change="selectedFilesCount = $event.target.files.length"
                                class="block w-full text-xs text-[#6B635B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#E7E2DA] file:text-xs file:font-semibold file:bg-white file:text-[#1F1B18] hover:file:bg-[#F7F6F3]"
                            >
                            <p x-show="selectedFilesCount > 0" x-cloak class="text-xs font-medium text-[#3F6A58]" x-text="selectedFilesCount + ' foto dipilih dan akan diunggah saat kamu menekan Simpan Perubahan.'"></p>
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-[#6B635B]">Kuota foto untuk paket saat ini ({{ $maxPhotos }} foto) sudah penuh.</p>
                            <a href="{{ route('subscription.index') }}" class="text-xs font-semibold text-[#9F4A54] hover:underline shrink-0">Upgrade untuk Kuota Lebih Besar</a>
                        </div>
                    @endif

                    <!-- Curated Music Picker + Custom URL -->
                    <div class="pt-4 border-t border-[#E7E2DA] space-y-4">
                        <div>
                            <h4 class="text-sm font-semibold text-[#1F1B18]">Pustaka Musik Instrumental</h4>
                            <p class="text-xs text-[#6B635B] mt-0.5">Pilih salah satu musik bebas royalti di bawah atau masukkan tautan berkas MP3 sendiri.</p>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-2.5">
                            @foreach($curatedTracks as $track)
                                <div class="p-3 rounded-lg border flex items-center justify-between gap-3 transition"
                                    :class="musicUrl === @js($track['url']) ? 'border-[#9F4A54] bg-[#FAF8F5]' : 'border-[#E7E2DA] bg-white'">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-[#1F1B18] truncate">{{ $track['title'] }}</p>
                                        <p class="text-[11px] text-[#6B635B]">{{ $track['mood'] }}</p>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button
                                            type="button"
                                            @click="toggleSampleAudio(@js($track['url']))"
                                            class="px-2.5 py-1.5 rounded-md border border-[#E7E2DA] text-[11px] font-semibold text-[#1F1B18] hover:bg-[#F7F6F3]"
                                            x-text="playingSampleUrl === @js($track['url']) ? 'Jeda' : 'Dengar'"
                                        ></button>
                                        <button
                                            type="button"
                                            @click="musicUrl = @js($track['url'])"
                                            class="px-2.5 py-1.5 rounded-md text-[11px] font-semibold transition"
                                            :class="musicUrl === @js($track['url']) ? 'bg-[#9F4A54] text-white' : 'bg-[#FAF8F5] text-[#1F1B18] hover:bg-[#E7E2DA]'"
                                            x-text="musicUrl === @js($track['url']) ? 'Dipilih' : 'Pilih'"
                                        ></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <audio x-ref="sampleAudio" @ended="playingSampleUrl = ''" preload="none"></audio>

                        <div>
                            <label for="music_url" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">URL File Audio MP3 (Opsi Lanjutan)</label>
                            <input
                                id="music_url"
                                type="text"
                                name="music_url"
                                x-model="musicUrl"
                                placeholder="https://.../wedding-music.mp3"
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>

                        <div>
                            <label for="live_streaming_url" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Tautan Live Streaming (YouTube / Instagram / TikTok)</label>
                            <input
                                id="live_streaming_url"
                                type="url"
                                name="live_streaming_url"
                                value="{{ old('live_streaming_url', $invitation->live_streaming_url) }}"
                                placeholder="https://youtube.com/live/..."
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                        </div>
                    </div>
                </section>

                <!-- TAB 5: Kisah Cinta + AI Copywriting Assistant (FR-025) -->
                <section x-show="activeTab === 'kisah'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Kisah Cinta (Love Story Timeline)</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Bagikan momen penting perjalanan kalian dari pertemuan pertama hingga hari pernikahan.</p>
                    </div>

                    @if($hasLoveStory)
                        <!-- Integrated "Bantu Rangkai Cerita" Panel (FR-025) -->
                        <div class="p-5 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <h4 class="text-sm font-semibold text-[#1F1B18]">Bantu Rangkai Cerita</h4>
                                    <p class="text-xs text-[#6B635B]">Masukkan poin singkat momen kalian, pilih gaya bahasa, lalu sunting hasilnya sebelum dipakai.</p>
                                </div>
                                <span class="text-[11px] font-semibold text-[#6B635B] px-2.5 py-1 rounded-md bg-white border border-[#E7E2DA] self-start sm:self-auto">
                                    Sisa kuota hari ini: <span x-text="aiRemainingQuota"></span> / {{ $aiDailyLimit }}
                                </span>
                            </div>

                            <!-- Step 1: Tone & Language Selector -->
                            <div class="space-y-2">
                                <span class="block text-xs font-semibold text-[#1F1B18]">1. Pilih Gaya Bahasa</span>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="toneOption in aiTones" :key="toneOption.value">
                                        <button
                                            type="button"
                                            @click="aiTone = toneOption.value"
                                            class="min-h-[38px] px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition"
                                            :class="aiTone === toneOption.value ? 'bg-[#9F4A54] text-white border-[#9F4A54]' : 'bg-white text-[#1F1B18] border-[#E7E2DA] hover:bg-[#F7F6F3]'"
                                            x-text="toneOption.label"
                                        ></button>
                                    </template>
                                    <select
                                        aria-label="Bahasa narasi"
                                        x-model="aiLanguage"
                                        class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-medium bg-white border border-[#E7E2DA] text-[#1F1B18]"
                                    >
                                        <option value="id">Bahasa Indonesia</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Step 2: Brief Milestone Notes -->
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-[#1F1B18]">2. Poin Singkat Momen (1 hingga 5 momen)</span>
                                    <button
                                        type="button"
                                        x-show="aiMilestones.length < 5"
                                        @click="aiMilestones.push({ date_label: '', raw_notes: '' })"
                                        class="text-xs font-semibold text-[#9F4A54] hover:underline"
                                    >
                                        Tambah Poin
                                    </button>
                                </div>

                                <template x-for="(item, idx) in aiMilestones" :key="idx">
                                    <div class="grid sm:grid-cols-12 gap-2 items-start">
                                        <div class="sm:col-span-4">
                                            <input
                                                type="text"
                                                x-model="item.date_label"
                                                maxlength="100"
                                                placeholder="Waktu (mis. Agustus 2021)"
                                                class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg"
                                            >
                                        </div>
                                        <div class="sm:col-span-7">
                                            <input
                                                type="text"
                                                x-model="item.raw_notes"
                                                maxlength="300"
                                                placeholder="Poin singkat (mis. pertama bertemu di seminar kampus)"
                                                class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg"
                                            >
                                        </div>
                                        <div class="sm:col-span-1 flex justify-end">
                                            <button
                                                type="button"
                                                x-show="aiMilestones.length > 1"
                                                @click="aiMilestones.splice(idx, 1)"
                                                aria-label="Hapus poin momen"
                                                class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-[#E7E2DA] bg-white text-[#6B635B] hover:text-[#A63D40]"
                                            >
                                                &times;
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div x-show="aiError" x-cloak role="alert" class="p-3 rounded-lg bg-white border border-[#A63D40]/45 text-xs text-[#A63D40]" x-text="aiError"></div>

                            <div class="flex flex-wrap items-center gap-3">
                                <button
                                    type="button"
                                    @click="generateLoveStory()"
                                    :disabled="aiLoading"
                                    class="inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-lg bg-[#1F1B18] hover:bg-[#352F2A] text-white text-xs font-semibold transition disabled:opacity-50"
                                >
                                    <span x-show="!aiLoading">Rangkai Narasi</span>
                                    <span x-show="aiLoading" x-cloak>Sedang merangkai cerita...</span>
                                </button>
                                <span x-show="aiSuccessNotice" x-cloak class="text-xs font-medium text-[#3F6A58]" x-text="aiSuccessNotice"></span>
                            </div>

                            <!-- Editable Generated Draft Preview -->
                            <div x-show="aiDrafts.length > 0" x-cloak class="pt-4 border-t border-[#E7E2DA] space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-[#1F1B18]">Draf Hasil Rangkaian (Silakan sunting sebelum dipakai)</p>
                                    <button
                                        type="button"
                                        @click="applyAiDrafts()"
                                        class="min-h-[36px] px-4 py-1.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition"
                                    >
                                        Pakai ke Undangan
                                    </button>
                                </div>
                                <div class="space-y-3">
                                    <template x-for="(draft, dIdx) in aiDrafts" :key="dIdx">
                                        <div class="p-3.5 rounded-lg bg-white border border-[#E7E2DA] space-y-2">
                                            <div class="grid sm:grid-cols-2 gap-2">
                                                <input type="text" x-model="draft.date" class="w-full px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-md">
                                                <input type="text" x-model="draft.title" class="w-full px-3 py-1.5 text-xs font-semibold bg-[#FAF8F5] border border-[#E7E2DA] rounded-md">
                                            </div>
                                            <textarea x-model="draft.story" rows="2" class="w-full px-3 py-1.5 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-md"></textarea>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Manual Love Story Timeline Editor -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-semibold text-[#1F1B18]">Linimasa Terpasang di Undangan</h4>
                                <button
                                    type="button"
                                    @click="addStory()"
                                    class="min-h-[38px] px-3.5 py-1.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-xs font-semibold text-[#1F1B18]"
                                >
                                    Tambah Momen Manual
                                </button>
                            </div>

                            <template x-for="(story, index) in stories" :key="index">
                                <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-semibold text-[#8C6D46]" x-text="'Momen ' + (index + 1)"></span>
                                        <button
                                            type="button"
                                            @click="removeStory(index)"
                                            class="text-xs font-semibold text-[#A63D40] hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                    <div class="grid sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-[#6B635B] mb-1">Tanggal / Tahun</label>
                                            <input type="text" :name="'love_stories[' + index + '][date]'" x-model="story.date" placeholder="Contoh: Agustus 2021" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-[#6B635B] mb-1">Judul Momen</label>
                                            <input type="text" :name="'love_stories[' + index + '][title]'" x-model="story.title" placeholder="Contoh: Pertemuan Pertama" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-[#6B635B] mb-1">Cerita Singkat</label>
                                        <textarea :name="'love_stories[' + index + '][story]'" x-model="story.story" rows="2" placeholder="Ceritakan bagaimana momen ini terjadi" class="w-full px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg"></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>
                    @else
                        <!-- Calm Locked Preview Paywall -->
                        <div class="p-6 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-4">
                            <p class="text-sm text-[#1F1B18] leading-relaxed">
                                Abadikan perjalanan cintamu di undangan. Tersedia di paket Business yang membuka fitur Kisah Cinta, lengkap dengan asisten perangkai cerita.
                            </p>
                            <div class="p-4 rounded-lg bg-white border border-[#E7E2DA] opacity-80 space-y-1.5">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#8C6D46]">Contoh Tampilan Linimasa (Terkunci)</p>
                                <p class="text-sm font-semibold text-[#1F1B18]">Agustus 2021: Awal Pertemuan di Seminar Kampus</p>
                                <p class="text-xs text-[#6B635B] leading-relaxed">Kami pertama kali berkenalan dalam diskusi ruang di Jakarta. Percakapan singkat sepulang acara perlahan tumbuh menjadi keyakinan untuk melangkah bersama.</p>
                            </div>
                            <a
                                href="{{ route('subscription.index') }}"
                                class="inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition"
                            >
                                Lihat Paket Business
                            </a>
                        </div>
                    @endif
                </section>

                <!-- TAB 6: Amplop Digital -->
                <section x-show="activeTab === 'amplop'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Amplop Digital (Tanda Kasih)</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Cantumkan hingga dua rekening bank atau dompet digital dengan tombol salin satu klik di halaman undangan.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Rekening Utama</p>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label for="acc1_bank" class="block text-xs font-medium text-[#6B635B] mb-1">Bank / E-Wallet</label>
                                <input id="acc1_bank" type="text" name="theme_config[bank_accounts][0][bank_name]" value="{{ old('theme_config.bank_accounts.0.bank_name', $acc1['bank_name'] ?? '') }}" placeholder="BCA / Mandiri / GoPay" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="acc1_num" class="block text-xs font-medium text-[#6B635B] mb-1">Nomor Rekening</label>
                                <input id="acc1_num" type="text" name="theme_config[bank_accounts][0][account_number]" value="{{ old('theme_config.bank_accounts.0.account_number', $acc1['account_number'] ?? '') }}" placeholder="Contoh: 5271048821" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="acc1_holder" class="block text-xs font-medium text-[#6B635B] mb-1">Atas Nama</label>
                                <input id="acc1_holder" type="text" name="theme_config[bank_accounts][0][account_holder]" value="{{ old('theme_config.bank_accounts.0.account_holder', $acc1['account_holder'] ?? '') }}" placeholder="Nama pemilik rekening" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#6B635B]">Rekening Kedua (Opsional)</p>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label for="acc2_bank" class="block text-xs font-medium text-[#6B635B] mb-1">Bank / E-Wallet</label>
                                <input id="acc2_bank" type="text" name="theme_config[bank_accounts][1][bank_name]" value="{{ old('theme_config.bank_accounts.1.bank_name', $acc2['bank_name'] ?? '') }}" placeholder="Mandiri / BRI / OVO" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="acc2_num" class="block text-xs font-medium text-[#6B635B] mb-1">Nomor Rekening</label>
                                <input id="acc2_num" type="text" name="theme_config[bank_accounts][1][account_number]" value="{{ old('theme_config.bank_accounts.1.account_number', $acc2['account_number'] ?? '') }}" placeholder="Kosongkan jika tidak perlu" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                            <div>
                                <label for="acc2_holder" class="block text-xs font-medium text-[#6B635B] mb-1">Atas Nama</label>
                                <input id="acc2_holder" type="text" name="theme_config[bank_accounts][1][account_holder]" value="{{ old('theme_config.bank_accounts.1.account_holder', $acc2['account_holder'] ?? '') }}" placeholder="Nama pemilik rekening" class="w-full min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- TAB 7: Tamu & RSVP + Personal Guest Link Generator -->
                <section x-show="activeTab === 'tamu'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-[#1F1B18]">Tamu &amp; RSVP</h3>
                            <p class="text-xs text-[#6B635B] mt-0.5">Buat tautan sapaan personal nama tamu dan kelola rekap kehadiran.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('guests.index', $invitation) }}" class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg border border-[#E7E2DA] text-xs font-semibold text-[#1F1B18] hover:bg-[#FAF8F5]">
                                Buka Buku Tamu
                            </a>
                            <a href="{{ route('guests.export', $invitation) }}" class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg bg-[#3F6A58] hover:bg-[#325647] text-white text-xs font-semibold">
                                Ekspor CSV
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                            <p class="text-[11px] text-[#6B635B]">Total Respon</p>
                            <p class="mt-1 text-xl font-bold text-[#1F1B18]">{{ $guestStats['total'] }}</p>
                        </div>
                        <div class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                            <p class="text-[11px] text-[#6B635B]">Hadir</p>
                            <p class="mt-1 text-xl font-bold text-[#3F6A58]">{{ $guestStats['confirmed'] }}</p>
                        </div>
                        <div class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                            <p class="text-[11px] text-[#6B635B]">Masih Ragu</p>
                            <p class="mt-1 text-xl font-bold text-[#8A5A1E]">{{ $guestStats['pending'] }}</p>
                        </div>
                        <div class="p-3.5 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                            <p class="text-[11px] text-[#6B635B]">Tidak Hadir</p>
                            <p class="mt-1 text-xl font-bold text-[#A63D40]">{{ $guestStats['declined'] }}</p>
                        </div>
                    </div>

                    <!-- Personal Guest Link Generator (?to=Nama+Tamu) -->
                    <div class="p-5 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-3">
                        <h4 class="text-sm font-semibold text-[#1F1B18]">Generator Tautan Personal Nama Tamu</h4>
                        <p class="text-xs text-[#6B635B]">Ketik nama tamu atau keluarga yang ingin diundang agar namanya otomatis tampil di sampul pembuka.</p>

                        <div>
                            <label for="personal_guest_name" class="block text-xs font-semibold text-[#1F1B18] mb-1">Nama Tamu</label>
                            <input
                                id="personal_guest_name"
                                type="text"
                                x-model="guestToName"
                                placeholder="Contoh: Bapak Dr. Andi Wijaya & Keluarga"
                                class="w-full min-h-[42px] px-3.5 py-2 text-sm bg-white border border-[#E7E2DA] rounded-lg"
                            >
                        </div>

                        <div class="p-3 rounded-lg bg-white border border-[#E7E2DA] text-xs text-[#6B635B] break-all" x-text="personalGuestUrl"></div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button
                                type="button"
                                @click="copyPersonalUrl()"
                                class="min-h-[40px] px-4 py-2 rounded-lg bg-[#1F1B18] hover:bg-[#352F2A] text-white text-xs font-semibold transition"
                                x-text="personalCopied ? 'Tautan Tersalin' : 'Salin Tautan Personal'"
                            ></button>
                            <a
                                :href="personalWhatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="min-h-[40px] inline-flex items-center px-4 py-2 rounded-lg bg-[#3F6A58] hover:bg-[#325647] text-white text-xs font-semibold transition"
                            >
                                Kirim via WhatsApp
                            </a>
                        </div>
                    </div>
                </section>

                <!-- TAB 8: Publikasi & Bagikan -->
                <section x-show="activeTab === 'publikasi'" x-cloak class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-6">
                    <div>
                        <h3 class="text-base font-semibold text-[#1F1B18]">Publikasi &amp; Bagikan</h3>
                        <p class="text-xs text-[#6B635B] mt-0.5">Atur status tayang undangan ke publik atau arsipkan undangan jika sudah tidak digunakan.</p>
                    </div>

                    <div class="p-5 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#1F1B18]">
                                    {{ $invitation->is_published ? 'Undangan Sedang Tayang' : 'Masih Draf' }}
                                </p>
                                <p class="text-xs text-[#6B635B] mt-0.5">
                                    @if($invitation->is_published)
                                        Tautan publik aktif dan dapat dibuka oleh seluruh tamu undangan.
                                    @else
                                        Hanya kamu yang bisa melihat halaman ini. Klik Terbitkan Undangan saat sudah siap dibagikan.
                                    @endif
                                </p>
                            </div>
                            <button
                                type="submit"
                                form="toggle-publish-form"
                                class="min-h-[42px] px-5 py-2 rounded-lg text-xs font-semibold transition shrink-0 {{ $invitation->is_published ? 'border border-[#E7E2DA] bg-white text-[#1F1B18] hover:bg-[#F7F6F3]' : 'bg-[#3F6A58] hover:bg-[#325647] text-white' }}"
                            >
                                {{ $invitation->is_published ? 'Ubah ke Draf' : 'Terbitkan Undangan' }}
                            </button>
                        </div>

                        <div class="pt-3 border-t border-[#E7E2DA] flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <input
                                type="text"
                                readonly
                                value="{{ $invitation->public_url }}"
                                aria-label="Tautan publik undangan"
                                class="flex-1 min-h-[40px] px-3 py-2 text-xs bg-white border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                            >
                            <button
                                type="button"
                                @click="copyPublicUrl()"
                                class="min-h-[40px] px-4 py-2 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#F7F6F3] text-xs font-semibold text-[#1F1B18]"
                                x-text="publicCopied ? 'Tautan Tersalin' : 'Salin Tautan'"
                            ></button>
                        </div>
                    </div>

                    <div class="p-5 rounded-xl bg-white border border-[#A63D40]/35 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-[#A63D40]">Hapus Undangan</p>
                            <p class="text-xs text-[#6B635B] mt-0.5">Tautan publik tidak akan bisa dibuka lagi dan daftar RSVP di dalamnya ikut terarsipkan.</p>
                        </div>
                        <button
                            type="button"
                            @click="deleteModalOpen = true"
                            class="min-h-[40px] px-4 py-2 rounded-lg border border-[#A63D40] text-[#A63D40] hover:bg-[#A63D40] hover:text-white text-xs font-semibold transition shrink-0"
                        >
                            Hapus Undangan
                        </button>
                    </div>
                </section>

                <!-- Bottom Save Bar -->
                <div class="flex items-center justify-between gap-4 pt-2">
                    <p class="text-xs text-[#6B635B]">Perubahan di seluruh tab disimpan sekaligus saat kamu menekan tombol Simpan Perubahan.</p>
                    <button
                        type="submit"
                        class="min-h-[44px] px-6 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition shrink-0"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Sticky Summary & Compact Live Preview Column (35% on XL) -->
        <aside class="xl:col-span-4 xl:sticky xl:top-24 space-y-4">
            <div class="bg-white rounded-xl border border-[#E7E2DA] p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Pratinjau Ringkas</p>
                    <span class="text-[11px] font-medium text-[#6B635B]">{{ $invitation->template?->name ?? 'Tema Default' }}</span>
                </div>

                @php
                    $activeThemePreset = \App\Support\InvitationThemePreset::for($invitation->template?->slug);
                @endphp
                <!-- Mini Editorial Card Matching Active Theme -->
                <div
                    class="rounded-xl p-6 text-center space-y-4"
                    style="background-color: {{ $activeThemePreset['hero_bg'] }}; color: {{ $activeThemePreset['hero_text'] }}; border: 1px solid {{ $activeThemePreset['border'] }};"
                >
                    <div
                        class="w-16 h-20 mx-auto {{ $activeThemePreset['cover_frame'] === 'circle' ? 'rounded-full h-16' : ($activeThemePreset['cover_frame'] === 'arch' ? 'rounded-t-full' : 'rounded-lg') }} flex items-center justify-center"
                        style="background-color: {{ $activeThemePreset['split_dark_hero'] ? 'rgba(255,255,255,0.08)' : $activeThemePreset['surface_bg'] }}; border: 1px solid {{ $activeThemePreset['border'] }};"
                    >
                        <span
                            class="font-serif text-xl font-semibold"
                            style="color: {{ $activeThemePreset['split_dark_hero'] ? $activeThemePreset['accent'] : $activeThemePreset['accent_text'] }};"
                            x-text="(previewGroom.trim().charAt(0) || 'R').toUpperCase() + ' & ' + (previewBride.trim().charAt(0) || 'A').toUpperCase()"
                        ></span>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em]" style="color: {{ $activeThemePreset['hero_muted'] }};">The Wedding of</p>
                        <p class="mt-1 font-serif text-2xl font-semibold leading-tight" x-text="previewGroom"></p>
                        <p class="font-serif italic text-base" style="color: {{ $activeThemePreset['accent'] }};">&amp;</p>
                        <p class="font-serif text-2xl font-semibold leading-tight" x-text="previewBride"></p>
                    </div>
                    <div class="pt-3 text-xs space-y-0.5" style="border-top: 1px solid {{ $activeThemePreset['border'] }}; color: {{ $activeThemePreset['hero_muted'] }};">
                        <p class="font-medium" style="color: {{ $activeThemePreset['hero_text'] }};" x-text="previewDate"></p>
                        <p class="truncate" x-text="previewVenue"></p>
                    </div>
                </div>

                <div class="space-y-2">
                    <button
                        type="submit"
                        form="toggle-publish-form"
                        class="w-full min-h-[42px] px-4 py-2 rounded-lg text-xs font-semibold transition {{ $invitation->is_published ? 'border border-[#E7E2DA] bg-white text-[#1F1B18] hover:bg-[#FAF8F5]' : 'bg-[#3F6A58] hover:bg-[#325647] text-white' }}"
                    >
                        {{ $invitation->is_published ? 'Jadikan Draf' : 'Terbitkan Undangan' }}
                    </button>
                    <button
                        type="button"
                        @click="copyPublicUrl()"
                        class="w-full min-h-[42px] px-4 py-2 rounded-lg border border-[#E7E2DA] bg-[#FAF8F5] hover:bg-[#F7F6F3] text-xs font-semibold text-[#1F1B18] transition"
                        x-text="publicCopied ? 'Tautan Tersalin' : 'Salin Tautan Publik'"
                    ></button>
                </div>
            </div>
        </aside>
    </div>

    <!-- Auxiliary Forms (Outside Main Form to Keep Valid HTML) -->
    <form id="toggle-publish-form" action="{{ route('invitations.togglePublish', $invitation) }}" method="POST" class="hidden">
        @csrf
    </form>

    <form id="delete-gallery-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Delete Invitation Confirmation Modal -->
    <div
        x-show="deleteModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1B18]/55"
        @click.self="deleteModalOpen = false"
    >
        <div class="bg-white rounded-xl border border-[#E7E2DA] shadow-lg max-w-md w-full p-6 space-y-4">
            <h3 id="delete-modal-title" class="text-lg font-semibold text-[#1F1B18]">Hapus undangan ini?</h3>
            <p class="text-sm text-[#6B635B] leading-relaxed">
                Tautan publik tidak akan bisa dibuka lagi dan daftar RSVP di dalamnya ikut terarsipkan.
            </p>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button
                    type="button"
                    @click="deleteModalOpen = false"
                    class="min-h-[42px] px-4 py-2 rounded-lg border border-[#E7E2DA] text-sm font-semibold text-[#1F1B18] hover:bg-[#FAF8F5]"
                >
                    Batal
                </button>
                <form action="{{ route('invitations.destroy', $invitation) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="min-h-[42px] px-4 py-2 rounded-lg bg-[#A63D40] hover:bg-[#8E3336] text-white text-sm font-semibold"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function invitationEditor() {
        return {
            activeTab: 'mempelai',
            tabs: [
                { id: 'mempelai', label: 'Mempelai & Keluarga' },
                { id: 'acara', label: 'Acara & Lokasi' },
                { id: 'tema', label: 'Tema & Tampilan' },
                { id: 'media', label: 'Galeri & Musik' },
                { id: 'kisah', label: 'Kisah Cinta' },
                { id: 'amplop', label: 'Amplop Digital' },
                { id: 'tamu', label: 'Tamu & RSVP' },
                { id: 'publikasi', label: 'Publikasi & Bagikan' },
            ],
            previewGroom: @json(old('groom_name', $invitation->groom_name)),
            previewBride: @json(old('bride_name', $invitation->bride_name)),
            previewDate: @json(old('event_date', $invitation->event_date?->format('Y-m-d'))),
            previewVenue: @json(old('venue_name', $invitation->venue_name)),
            messageText: @json(old('message', $invitation->message ?? '')),
            musicUrl: @json($currentMusic),
            playingSampleUrl: '',
            selectedFilesCount: 0,
            deleteModalOpen: false,
            publicCopied: false,
            guestToName: '',
            personalCopied: false,

            stories: @json($initialStories),

            // AI Love Story Assistant State (FR-025)
            aiTone: 'romantis_puitis',
            aiLanguage: 'id',
            aiTones: [
                { value: 'romantis_puitis', label: 'Puitis' },
                { value: 'hangat_kasual', label: 'Hangat' },
                { value: 'elegan_formal', label: 'Formal' },
                { value: 'islami_religius', label: 'Islami' },
            ],
            aiMilestones: [
                { date_label: '', raw_notes: '' },
                { date_label: '', raw_notes: '' },
            ],
            aiDrafts: [],
            aiLoading: false,
            aiError: '',
            aiSuccessNotice: '',
            aiRemainingQuota: {{ (int) $aiRemainingQuota }},

            get personalGuestUrl() {
                const base = @json($invitation->public_url);
                const trimmed = this.guestToName.trim();
                return trimmed ? `${base}?to=${encodeURIComponent(trimmed)}` : base;
            },

            get personalWhatsappUrl() {
                const name = this.guestToName.trim() || 'Bapak/Ibu/Saudara/i';
                const text = `Yth. ${name}, kami mengundang Anda untuk menghadiri pernikahan ${this.previewGroom} & ${this.previewBride}. Buka undangan digital di: ${this.personalGuestUrl}`;
                return `https://wa.me/?text=${encodeURIComponent(text)}`;
            },

            addStory() {
                this.stories.push({ date: '', title: '', story: '' });
            },

            removeStory(index) {
                if (this.stories.length > 1) {
                    this.stories.splice(index, 1);
                } else {
                    this.stories = [{ date: '', title: '', story: '' }];
                }
            },

            toggleSampleAudio(url) {
                const audio = this.$refs.sampleAudio;
                if (!audio) return;
                if (this.playingSampleUrl === url) {
                    audio.pause();
                    this.playingSampleUrl = '';
                    return;
                }
                audio.src = url;
                audio.play().then(() => {
                    this.playingSampleUrl = url;
                }).catch(() => {
                    this.playingSampleUrl = '';
                });
            },

            deleteGalleryPhoto(actionUrl) {
                if (!confirm('Hapus foto ini dari galeri undangan?')) return;
                const form = document.getElementById('delete-gallery-form');
                form.action = actionUrl;
                form.submit();
            },

            copyPublicUrl() {
                navigator.clipboard?.writeText(@json($invitation->public_url));
                this.publicCopied = true;
                setTimeout(() => { this.publicCopied = false; }, 2500);
            },

            copyPersonalUrl() {
                navigator.clipboard?.writeText(this.personalGuestUrl);
                this.personalCopied = true;
                setTimeout(() => { this.personalCopied = false; }, 2500);
            },

            async generateLoveStory() {
                this.aiError = '';
                this.aiSuccessNotice = '';

                const validMilestones = this.aiMilestones.filter(
                    (m) => m.date_label.trim() !== '' && m.raw_notes.trim() !== ''
                );

                if (validMilestones.length === 0) {
                    this.aiError = 'Isi minimal satu waktu dan poin singkat momen terlebih dahulu.';
                    return;
                }

                this.aiLoading = true;
                try {
                    const response = await fetch(@json(route('invitations.love-story.generate', $invitation)), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        },
                        body: JSON.stringify({
                            tone: this.aiTone,
                            language: this.aiLanguage,
                            milestones: validMilestones,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        this.aiError = data.message || 'Gagal merangkai narasi. Silakan periksa isian atau tulis secara manual.';
                        return;
                    }

                    this.aiDrafts = Array.isArray(data.stories) ? data.stories : [];
                    if (typeof data.remaining_quota === 'number') {
                        this.aiRemainingQuota = data.remaining_quota;
                    }
                    this.aiSuccessNotice = 'Draf cerita siap disunting. Klik Pakai ke Undangan bila sudah sesuai.';
                } catch (e) {
                    this.aiError = 'Koneksi terganggu. Kamu tetap dapat menulis kisah cinta secara manual di bawah.';
                } finally {
                    this.aiLoading = false;
                }
            },

            applyAiDrafts() {
                if (this.aiDrafts.length === 0) return;
                this.stories = this.aiDrafts.map((d) => ({
                    date: d.date || '',
                    title: d.title || '',
                    story: d.story || '',
                }));
                this.aiSuccessNotice = 'Narasi telah dimasukkan ke linimasa. Tekan Simpan Perubahan untuk menyimpannya.';
            },
        };
    }
</script>
@endsection
