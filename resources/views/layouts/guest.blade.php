<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#FAF8F5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk' }} | UndanginAja</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700,500i|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased text-[#1F1B18] bg-[#FAF8F5] selection:bg-[#9F4A54] selection:text-white">
    <div class="min-h-screen grid lg:grid-cols-12">
        <!-- Left Editorial Brand Panel (Desktop) -->
        <aside class="hidden lg:flex lg:col-span-5 bg-[#1F1B18] text-[#FAF8F5] p-12 flex-col justify-between border-r border-[#E7E2DA]/20">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                    <x-application-logo class="w-10 h-10" />
                    <span class="font-serif text-2xl font-semibold tracking-tight text-[#FAF8F5]">UndanginAja</span>
                </a>
            </div>

            <div class="space-y-6 max-w-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#D9C5A0]">
                    Editorial Wedding Stationery
                </p>
                <h1 class="font-serif text-4xl font-semibold leading-tight text-[#FAF8F5]">
                    Kelola undangan pernikahan digital, galeri, dan konfirmasi tamu di satu ruang kerja yang tenang.
                </h1>
                <p class="text-sm text-[#C8C0B7] leading-relaxed">
                    Siapkan detail akad, peta lokasi, amplop digital, hingga sapaan personal nama tamu tanpa perlu koding.
                </p>
            </div>

            <div class="pt-6 border-t border-white/15 flex items-center justify-between text-xs text-[#C8C0B7]">
                <span>&copy; {{ date('Y') }} UndanginAja</span>
                <a href="{{ url('/') }}" class="hover:text-white underline">Kembali ke Beranda</a>
            </div>
        </aside>

        <!-- Right Auth Card Column -->
        <main class="lg:col-span-7 flex flex-col justify-center items-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md space-y-6">
                <!-- Mobile Brand Header -->
                <div class="flex items-center justify-between lg:hidden">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                        <x-application-logo class="w-9 h-9" />
                        <span class="font-serif text-2xl font-semibold text-[#1F1B18]">UndanginAja</span>
                    </a>
                    <a href="{{ url('/') }}" class="text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18]">Beranda</a>
                </div>

                <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="text-center text-xs text-[#6B635B]">
                    <a href="{{ url('/') }}" class="hover:text-[#1F1B18] transition">Kembali ke halaman depan UndanginAja</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
