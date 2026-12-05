<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UndanginAja | Undangan Pernikahan Digital Editorial &amp; RSVP Otomatis</title>
    <meta name="description" content="Buat undangan pernikahan digital yang rapi, hangat, dan siap dibagikan lewat WhatsApp dalam hitungan menit. Dilengkapi peta lokasi, amplop digital, dan rekap RSVP otomatis.">

    <meta property="og:title" content="UndanginAja | Undangan Pernikahan Digital">
    <meta property="og:description" content="Atur detail akad, peta lokasi, amplop digital, hingga rekap kehadiran tamu di satu tempat. Coba buat undangan pertamamu gratis.">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700,500i|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $demoUrl = $demoInvitation
        ? route('public.invitation', ['slug' => $demoInvitation->slug, 'to' => 'Bapak/Ibu Tamu Undangan'])
        : ($templates->first() ? route('templates.preview', $templates->first()->slug) : '#katalog-tema');
@endphp
<body
    class="font-sans antialiased bg-[#FAF8F5] text-[#1F1B18] selection:bg-[#9F4A54] selection:text-white"
    x-data="{
        mobileNav: false,
        demoGroom: 'Raka Pratama',
        demoBride: 'Alya Kusuma',
        demoGuest: 'Bapak Andi Wijaya',
        activeFaq: 1
    }"
    @keydown.escape.window="mobileNav = false"
>
    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-[#FAF8F5]/95 backdrop-blur-sm border-b border-[#E7E2DA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="#beranda" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-lg bg-[#9F4A54] text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z" />
                    </svg>
                </span>
                <span class="font-serif text-2xl font-semibold tracking-tight text-[#1F1B18]">UndanginAja</span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7 text-sm font-medium text-[#6B635B]">
                <a href="#beranda" class="hover:text-[#1F1B18] transition">Beranda</a>
                <a href="#katalog-tema" class="hover:text-[#1F1B18] transition">Katalog Tema</a>
                <a href="#fitur" class="hover:text-[#1F1B18] transition">Fitur</a>
                <a href="#harga" class="hover:text-[#1F1B18] transition">Harga Paket</a>
                <a href="{{ $demoUrl }}" class="hover:text-[#9F4A54] transition font-semibold text-[#1F1B18]">Contoh Undangan</a>
            </nav>

            <div class="hidden lg:flex items-center gap-3">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
                    >
                        Buka Ringkasan
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#F7F6F3] text-[#1F1B18] text-sm font-semibold transition"
                    >
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
                        >
                            Buat Undangan
                        </a>
                    @endif
                @endauth
            </div>

            <button
                type="button"
                @click="mobileNav = !mobileNav"
                :aria-expanded="mobileNav ? 'true' : 'false'"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-[#E7E2DA] bg-white text-[#1F1B18]"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileNav" x-cloak class="lg:hidden border-t border-[#E7E2DA] bg-white px-4 py-4 space-y-2">
            <a href="#beranda" @click="mobileNav = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#1F1B18] hover:bg-[#F7F6F3]">Beranda</a>
            <a href="#katalog-tema" @click="mobileNav = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#1F1B18] hover:bg-[#F7F6F3]">Katalog Tema</a>
            <a href="#fitur" @click="mobileNav = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#1F1B18] hover:bg-[#F7F6F3]">Fitur</a>
            <a href="#harga" @click="mobileNav = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#1F1B18] hover:bg-[#F7F6F3]">Harga Paket</a>
            <a href="{{ $demoUrl }}" @click="mobileNav = false" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-[#9F4A54] hover:bg-[#F7F6F3]">Contoh Undangan</a>
            <div class="pt-3 border-t border-[#E7E2DA] flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#9F4A54] text-white text-sm font-semibold">Buka Ringkasan</a>
                @else
                    <a href="{{ route('login') }}" class="w-full min-h-[44px] inline-flex items-center justify-center rounded-lg border border-[#E7E2DA] text-[#1F1B18] text-sm font-semibold">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#9F4A54] text-white text-sm font-semibold">Buat Undangan</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- 1. Split-Screen Editorial Hero + Live Interactive Preview -->
        <section id="beranda" class="pt-12 pb-20 lg:pt-16 lg:pb-24 px-4 sm:px-6 lg:px-8 border-b border-[#E7E2DA]">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <!-- Left Column: Copy, CTAs & Interactive Demo Bar -->
                <div class="lg:col-span-7 space-y-7">
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-semibold text-[#1F1B18] leading-[1.12] tracking-tight">
                        Undangan pernikahan digital yang rapi, hangat, dan siap dibagikan dalam hitungan menit.
                    </h1>

                    <p class="text-base sm:text-lg text-[#6B635B] leading-relaxed max-w-2xl">
                        Atur detail akad, peta lokasi, amplop digital, hingga rekap kehadiran tamu di satu tempat. Coba buat undangan pertamamu gratis.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                        @auth
                            <a
                                href="{{ route('invitations.create') }}"
                                class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
                            >
                                Buat Undangan Baru
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
                            >
                                Buat Undangan Gratis
                            </a>
                        @endauth

                        <a
                            href="{{ $demoUrl }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#F7F6F3] text-[#1F1B18] text-sm font-semibold transition"
                        >
                            Lihat Contoh Undangan
                        </a>
                    </div>

                    <!-- Interactive Live Preview Bar -->
                    <div class="p-5 rounded-xl bg-white border border-[#E7E2DA] space-y-3.5 max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">
                            Coba tulis nama pasanganmu
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label for="demo_groom" class="block text-xs font-medium text-[#6B635B] mb-1">Mempelai Pria</label>
                                <input
                                    id="demo_groom"
                                    type="text"
                                    x-model="demoGroom"
                                    maxlength="40"
                                    class="w-full min-h-[42px] px-3 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                                >
                            </div>
                            <div>
                                <label for="demo_bride" class="block text-xs font-medium text-[#6B635B] mb-1">Mempelai Wanita</label>
                                <input
                                    id="demo_bride"
                                    type="text"
                                    x-model="demoBride"
                                    maxlength="40"
                                    class="w-full min-h-[42px] px-3 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]"
                                >
                            </div>
                        </div>
                        <p class="text-xs text-[#6B635B]">
                            Nama langsung berubah pada pratinjau tema <strong>Ethereal Ivory &amp; Champagne</strong> di samping.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Scrollable Editorial Phone Frame -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-[360px] rounded-[28px] bg-[#1F1B18] p-2.5 border border-[#E7E2DA] shadow-lg">
                        <div class="rounded-[22px] bg-[#FAF7F2] overflow-hidden border border-[#B89B6A]/35">
                            <!-- Phone Top Bar -->
                            <div class="px-4 py-2.5 bg-[#F3EDE2] border-b border-[#B89B6A]/25 flex items-center justify-between text-[11px] text-[#6E6259]">
                                <span class="font-medium truncate">undanginaja / raka-dan-alya</span>
                                <span class="inline-flex items-center gap-1.5 text-[#3F6A58] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#3F6A58]" aria-hidden="true"></span>
                                    Tayang
                                </span>
                            </div>

                            <!-- Scrollable Mini Preview Content -->
                            <div class="h-[460px] overflow-y-auto px-6 py-8 text-center space-y-6">
                                <div class="w-28 h-36 mx-auto rounded-t-full bg-[#F3EDE2] border border-[#B89B6A]/50 flex flex-col items-center justify-center">
                                    <span
                                        class="font-serif text-3xl text-[#8C6D46] font-semibold"
                                        x-text="(demoGroom.trim().charAt(0) || 'R').toUpperCase() + ' & ' + (demoBride.trim().charAt(0) || 'A').toUpperCase()"
                                    >R &amp; A</span>
                                    <span class="mt-1.5 w-8 h-px bg-[#B89B6A]/60" aria-hidden="true"></span>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#6E6259]">The Wedding of</p>
                                    <h2 class="font-serif text-3xl font-semibold text-[#2C2621] leading-tight" x-text="demoGroom || 'Raka Pratama'">Raka Pratama</h2>
                                    <p class="font-serif italic text-xl text-[#8C6D46]">&amp;</p>
                                    <h2 class="font-serif text-3xl font-semibold text-[#2C2621] leading-tight" x-text="demoBride || 'Alya Kusuma'">Alya Kusuma</h2>
                                </div>

                                <div class="py-3 px-4 rounded-lg bg-[#F3EDE2] border border-[#B89B6A]/30 text-xs text-[#6E6259]">
                                    <p class="text-[10px] uppercase tracking-widest">Kepada Yth.</p>
                                    <p class="mt-0.5 font-semibold text-[#2C2621]" x-text="demoGuest">Bapak Andi Wijaya</p>
                                </div>

                                <div class="grid grid-cols-4 gap-1.5 text-center">
                                    <div class="py-2 rounded-md bg-white border border-[#B89B6A]/30">
                                        <span class="block font-serif text-lg font-semibold text-[#2C2621]">45</span>
                                        <span class="text-[9px] uppercase text-[#6E6259]">Hari</span>
                                    </div>
                                    <div class="py-2 rounded-md bg-white border border-[#B89B6A]/30">
                                        <span class="block font-serif text-lg font-semibold text-[#2C2621]">08</span>
                                        <span class="text-[9px] uppercase text-[#6E6259]">Jam</span>
                                    </div>
                                    <div class="py-2 rounded-md bg-white border border-[#B89B6A]/30">
                                        <span class="block font-serif text-lg font-semibold text-[#2C2621]">30</span>
                                        <span class="text-[9px] uppercase text-[#6E6259]">Menit</span>
                                    </div>
                                    <div class="py-2 rounded-md bg-white border border-[#B89B6A]/30">
                                        <span class="block font-serif text-lg font-semibold text-[#2C2621]">15</span>
                                        <span class="text-[9px] uppercase text-[#6E6259]">Detik</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-lg bg-white border border-[#B89B6A]/30 text-left space-y-2">
                                    <p class="text-[10px] uppercase tracking-widest text-[#8C6D46] font-semibold">Akad &amp; Resepsi</p>
                                    <p class="text-xs font-semibold text-[#2C2621]">The Tribrata Darmawangsa, Jakarta Selatan</p>
                                    <p class="text-[11px] text-[#6E6259]">Akad 08:00 WIB, Resepsi 11:00 WIB</p>
                                </div>

                                <div class="pt-1">
                                    <a
                                        href="{{ $demoUrl }}"
                                        class="inline-flex items-center justify-center w-full min-h-[42px] px-4 py-2 rounded-lg bg-[#2C2621] hover:bg-[#3F362F] text-[#FAF7F2] text-xs font-semibold transition"
                                    >
                                        Buka Contoh Lengkap
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Real Capabilities (Asymmetric Editorial Layout, Not Uniform Card Grid) -->
        <section id="fitur" class="py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-b border-[#E7E2DA]">
            <div class="max-w-7xl mx-auto space-y-14">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#8C6D46]">Dirancang untuk Persiapan Nyata</p>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#1F1B18] leading-tight">
                        Semua urusan undangan dan konfirmasi tamu terkelola dari satu ruang kerja.
                    </h2>
                </div>

                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    <!-- Feature Spotlight (Left 7 cols) -->
                    <div class="lg:col-span-7 p-6 sm:p-8 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] space-y-6">
                        <div class="space-y-2">
                            <h3 class="font-serif text-2xl font-semibold text-[#1F1B18]">Editor 8 Tab yang Rapi Tanpa Koding</h3>
                            <p class="text-sm text-[#6B635B] leading-relaxed">
                                Setiap detail dipisahkan per bagian agar nyaman diisi: data mempelai dan orang tua, jadwal Akad dan Resepsi terpisah, peta Google Maps, pustaka musik instrumental siap pilih, amplop digital, hingga linimasa kisah cinta.
                            </p>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-[#E7E2DA]">
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-[#1F1B18]">Sapaan Personal Nama Tamu</p>
                                <p class="text-xs text-[#6B635B] leading-relaxed">Buat tautan khusus untuk tiap tamu atau keluarga agar nama mereka tampil langsung di sampul pembuka.</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-[#1F1B18]">Asisten Perangkai Kisah Cinta</p>
                                <p class="text-xs text-[#6B635B] leading-relaxed">Tulis poin singkat momen kalian, pilih gaya bahasa (Puitis, Hangat, Formal, Islami), lalu sunting hasilnya sebelum tayang.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Supporting Feature List (Right 5 cols) -->
                    <div class="lg:col-span-5 divide-y divide-[#E7E2DA] border-y border-[#E7E2DA]">
                        <div class="py-5 space-y-1.5">
                            <h3 class="text-base font-semibold text-[#1F1B18]">RSVP Real-Time &amp; Ekspor CSV</h3>
                            <p class="text-sm text-[#6B635B] leading-relaxed">
                                Tamu memilih status Hadir, Tidak Hadir, atau Masih Ragu beserta doa restu tanpa login. Unduh seluruh rekap ke file CSV untuk katering dan suvenir.
                            </p>
                        </div>
                        <div class="py-5 space-y-1.5">
                            <h3 class="text-base font-semibold text-[#1F1B18]">Amplop Digital &amp; Siaran Langsung</h3>
                            <p class="text-sm text-[#6B635B] leading-relaxed">
                                Cantumkan rekening bank atau e-wallet dengan tombol salin satu klik, serta tautan YouTube atau Instagram Live bagi kerabat di luar kota.
                            </p>
                        </div>
                        <div class="py-5 space-y-1.5">
                            <h3 class="text-base font-semibold text-[#1F1B18]">Siap untuk Pasangan Maupun WO</h3>
                            <p class="text-sm text-[#6B635B] leading-relaxed">
                                Mulai dari 1 undangan gratis, atau kelola banyak undangan klien dalam satu akun dengan opsi White Label tanpa kredit platform.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Actual Template Catalog -->
        <section id="katalog-tema" class="py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-[#FAF8F5] border-b border-[#E7E2DA]">
            <div class="max-w-7xl mx-auto space-y-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#8C6D46]">Katalog Tema</p>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#1F1B18]">
                            {{ $templates->count() }} Pilihan Tema Siap Pakai
                        </h2>
                        <p class="mt-2 text-sm text-[#6B635B]">
                            Setiap tema dapat dilihat pratinjaunya secara langsung sebelum diterapkan ke undanganmu.
                        </p>
                    </div>
                    <a
                        href="{{ $demoUrl }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#F7F6F3] text-sm font-semibold text-[#1F1B18] transition self-start md:self-auto"
                    >
                        Buka Demo Ethereal Ivory
                    </a>
                </div>

                @if($templates->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($templates as $template)
                            @php
                                $catVal = is_object($template->category) ? $template->category->value : (string) $template->category;
                            @endphp
                            <article class="bg-white rounded-xl border border-[#E7E2DA] overflow-hidden flex flex-col">
                                <div class="aspect-[3/4] bg-[#F7F6F3] relative overflow-hidden border-b border-[#E7E2DA]">
                                    <img
                                        src="{{ $template->thumbnail }}"
                                        alt="Pratinjau tema {{ $template->name }}"
                                        width="600"
                                        height="800"
                                        loading="lazy"
                                        class="w-full h-full object-cover"
                                    >
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 border border-[#E7E2DA] text-[11px] font-semibold text-[#1F1B18] capitalize">
                                        {{ $catVal }}
                                    </span>
                                </div>
                                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-sm font-semibold text-[#1F1B18]">{{ $template->name }}</h3>
                                        @if($template->is_premium)
                                            <span class="px-2 py-0.5 rounded-md bg-[#F7F6F3] border border-[#E7E2DA] text-[11px] font-semibold text-[#8C6D46] shrink-0">Pro+</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-[#3F6A58]/10 text-[11px] font-semibold text-[#3F6A58] shrink-0">Gratis</span>
                                        @endif
                                    </div>
                                    <a
                                        href="{{ route('templates.preview', $template->slug) }}"
                                        class="inline-flex items-center justify-center w-full min-h-[40px] px-3 py-2 rounded-lg border border-[#E7E2DA] hover:bg-[#FAF8F5] text-xs font-semibold text-[#1F1B18] transition"
                                    >
                                        Lihat Pratinjau
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 rounded-xl bg-white border border-[#E7E2DA] text-center text-sm text-[#6B635B]">
                        Daftar tema belum dimuat. Silakan jalankan seeder katalog tema terlebih dahulu.
                    </div>
                @endif
            </div>
        </section>

        <!-- 4. Honest Pricing Section (Synced with Backend 30-Day Subscription) -->
        <section id="harga" class="py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-b border-[#E7E2DA]">
            <div class="max-w-6xl mx-auto space-y-12">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#8C6D46]">Harga Paket</p>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#1F1B18]">
                        Transparan untuk Calon Pengantin maupun WO
                    </h2>
                    <p class="mt-2 text-sm text-[#6B635B]">
                        Coba dulu secara gratis. Upgrade hanya ketika membutuhkan tema premium, amplop digital, asisten kisah cinta, atau kuota multi-undangan.
                    </p>
                </div>

                @if($plans->count() > 0)
                    <div class="space-y-4">
                        @foreach($plans as $plan)
                            @php
                                $audienceLabel = match ($plan->slug) {
                                    'free' => 'Untuk Uji Coba',
                                    'pro' => 'Untuk Calon Pengantin (B2C)',
                                    'business' => 'Untuk WO, Fotografer & Agensi (B2B)',
                                    default => 'Paket Langganan',
                                };
                                $isFeatured = (bool) $plan->is_popular;
                            @endphp
                            <div class="rounded-xl border {{ $isFeatured ? 'border-[#9F4A54] bg-[#FAF8F5]' : 'border-[#E7E2DA] bg-white' }} p-6 sm:p-8 grid lg:grid-cols-12 gap-6 items-start">
                                <div class="lg:col-span-4 space-y-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider {{ $isFeatured ? 'text-[#9F4A54]' : 'text-[#8C6D46]' }}">
                                        {{ $audienceLabel }}
                                    </p>
                                    <h3 class="font-serif text-3xl font-semibold text-[#1F1B18]">{{ $plan->name }}</h3>
                                    <div class="pt-1 flex items-baseline gap-1.5">
                                        @if($plan->price === 0)
                                            <span class="text-3xl font-bold text-[#1F1B18]">Gratis</span>
                                        @else
                                            <span class="text-3xl font-bold text-[#1F1B18]">{{ $plan->formatted_price }}</span>
                                            <span class="text-xs font-medium text-[#6B635B]">/ 30 hari</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#6B635B]">
                                        Kuota {{ $plan->max_invitations >= 999 ? 'hingga 999 (unlimited)' : $plan->max_invitations }} undangan aktif.
                                    </p>
                                </div>

                                <div class="lg:col-span-5">
                                    <ul class="grid sm:grid-cols-2 gap-x-4 gap-y-2.5">
                                        @if(is_array($plan->features))
                                            @foreach($plan->features as $feature)
                                                <li class="flex items-start gap-2 text-xs sm:text-sm text-[#1F1B18]">
                                                    <svg class="w-4 h-4 text-[#3F6A58] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>

                                <div class="lg:col-span-3 flex lg:justify-end">
                                    @auth
                                        <a
                                            href="{{ route('subscription.index') }}"
                                            class="inline-flex items-center justify-center w-full lg:w-auto min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold transition {{ $isFeatured ? 'bg-[#9F4A54] hover:bg-[#853B44] text-white' : 'bg-[#1F1B18] hover:bg-[#352F2A] text-white' }}"
                                        >
                                            Pilih Paket {{ $plan->name }}
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('register') }}"
                                            class="inline-flex items-center justify-center w-full lg:w-auto min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold transition {{ $isFeatured ? 'bg-[#9F4A54] hover:bg-[#853B44] text-white' : 'bg-[#1F1B18] hover:bg-[#352F2A] text-white' }}"
                                        >
                                            {{ $plan->price === 0 ? 'Mulai Gratis' : 'Daftar & Pilih '.$plan->name }}
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- 5. Product-Specific FAQ -->
        <section id="faq" class="py-20 px-4 sm:px-6 lg:px-8 bg-[#FAF8F5]">
            <div class="max-w-3xl mx-auto space-y-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#8C6D46]">Pertanyaan Umum</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-[#1F1B18]">Hal yang Sering Ditanyakan Calon Pengantin</h2>
                </div>

                <div class="divide-y divide-[#E7E2DA] border-y border-[#E7E2DA] bg-white rounded-xl border-x px-6">
                    <div class="py-5">
                        <button
                            type="button"
                            @click="activeFaq = activeFaq === 1 ? null : 1"
                            :aria-expanded="activeFaq === 1 ? 'true' : 'false'"
                            class="w-full flex items-center justify-between gap-4 text-left text-sm font-semibold text-[#1F1B18] min-h-[40px]"
                        >
                            <span>Apakah undangan bisa diedit lagi setelah tautan dibagikan ke tamu?</span>
                            <span class="text-[#6B635B] text-lg" x-text="activeFaq === 1 ? '-' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 1" x-cloak class="pt-3 text-sm text-[#6B635B] leading-relaxed">
                            Bisa. Setiap perubahan jadwal, lokasi, foto galeri, atau rekening amplop digital di dasbor langsung tersinkronisasi pada tautan publik tanpa perlu mengirim link baru.
                        </div>
                    </div>

                    <div class="py-5">
                        <button
                            type="button"
                            @click="activeFaq = activeFaq === 2 ? null : 2"
                            :aria-expanded="activeFaq === 2 ? 'true' : 'false'"
                            class="w-full flex items-center justify-between gap-4 text-left text-sm font-semibold text-[#1F1B18] min-h-[40px]"
                        >
                            <span>Bagaimana cara mencantumkan nama tamu yang berbeda di sampul undangan?</span>
                            <span class="text-[#6B635B] text-lg" x-text="activeFaq === 2 ? '-' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 2" x-cloak class="pt-3 text-sm text-[#6B635B] leading-relaxed">
                            Di dalam tab Tamu &amp; RSVP pada editor undangan, tersedia generator tautan personal. Kamu cukup mengetik nama tamu lalu menyalin tautan khusus atau langsung mengirimnya lewat WhatsApp.
                        </div>
                    </div>

                    <div class="py-5">
                        <button
                            type="button"
                            @click="activeFaq = activeFaq === 3 ? null : 3"
                            :aria-expanded="activeFaq === 3 ? 'true' : 'false'"
                            class="w-full flex items-center justify-between gap-4 text-left text-sm font-semibold text-[#1F1B18] min-h-[40px]"
                        >
                            <span>Bagaimana cara mengaktifkan paket Pro atau Business?</span>
                            <span class="text-[#6B635B] text-lg" x-text="activeFaq === 3 ? '-' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 3" x-cloak class="pt-3 text-sm text-[#6B635B] leading-relaxed">
                            Pembayaran diproses otomatis melalui Midtrans menggunakan QRIS, dompet digital (GoPay, OVO, ShopeePay), Virtual Account bank lokal, maupun kartu kredit. Paket aktif selama 30 hari segera setelah pembayaran terverifikasi.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-[#1F1B18] text-[#FAF8F5]">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <p class="font-serif text-2xl font-semibold">UndanginAja</p>
                <p class="text-xs text-[#C8C0B7]">Platform undangan pernikahan digital dan pengelolaan RSVP berbasis web.</p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-xs text-[#C8C0B7]">
                <a href="#katalog-tema" class="hover:text-white transition">Katalog Tema</a>
                <a href="#harga" class="hover:text-white transition">Harga Paket</a>
                <a href="{{ $demoUrl }}" class="hover:text-white transition">Contoh Undangan</a>
                <span>&copy; {{ date('Y') }} UndanginAja</span>
            </div>
        </div>
    </footer>
</body>
</html>
