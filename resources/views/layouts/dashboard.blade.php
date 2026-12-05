<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F7F6F3]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'UndanginAja') }} | UndanginAja</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body
    class="h-full font-sans antialiased text-[#1F1B18] bg-[#F7F6F3]"
    x-data="{ sidebarOpen: false, profileDropdownOpen: false }"
    @keydown.escape.window="sidebarOpen = false; profileDropdownOpen = false"
>
    @php
        $authUser = auth()->user();
        $activePlan = $authUser?->current_plan;
        $isDashboard = request()->routeIs('dashboard*');
        $isInvitations = request()->routeIs('invitations*', 'guests*');
        $isTemplates = request()->routeIs('templates*');
        $isSubscriptions = request()->routeIs('subscription*');
        $isProfile = request()->routeIs('profile*');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Backdrop -->
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity.duration.200ms
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-[#1F1B18]/45 lg:hidden"
            aria-hidden="true"
        ></div>

        <!-- Mobile Off-canvas Sidebar -->
        <aside
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-[#E7E2DA] flex flex-col lg:hidden"
            aria-label="Navigasi seluler"
        >
            <div class="h-16 flex items-center justify-between px-5 border-b border-[#E7E2DA]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-lg bg-[#9F4A54] text-white flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z" />
                        </svg>
                    </span>
                    <span class="font-serif text-xl font-semibold text-[#1F1B18]">UndanginAja</span>
                </a>
                <button
                    @click="sidebarOpen = false"
                    type="button"
                    aria-label="Tutup menu"
                    class="w-10 h-10 inline-flex items-center justify-center rounded-lg text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-6">
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#6B635B]">Ruang Kerja</p>
                    <a
                        href="{{ route('dashboard') }}"
                        @if($isDashboard) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-lg text-sm font-medium transition {{ $isDashboard ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Ringkasan</span>
                    </a>
                    <a
                        href="{{ route('invitations.index') }}"
                        @if($isInvitations) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-lg text-sm font-medium transition {{ $isInvitations ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        <span>Undangan Saya</span>
                    </a>
                    <a
                        href="{{ route('templates.index') }}"
                        @if($isTemplates) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-lg text-sm font-medium transition {{ $isTemplates ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z" />
                        </svg>
                        <span>Katalog Tema</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#6B635B]">Akun &amp; Paket</p>
                    <a
                        href="{{ route('subscription.index') }}"
                        @if($isSubscriptions) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-lg text-sm font-medium transition {{ $isSubscriptions ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                        <span>Paket &amp; Tagihan</span>
                    </a>
                    <a
                        href="{{ route('profile.edit') }}"
                        @if($isProfile) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[44px] px-3 py-2 rounded-lg text-sm font-medium transition {{ $isProfile ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Pengaturan Akun</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Desktop Fixed Sidebar -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 bg-white border-r border-[#E7E2DA]" aria-label="Navigasi utama">
            <div class="h-16 flex items-center px-5 border-b border-[#E7E2DA]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-lg bg-[#9F4A54] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z" />
                        </svg>
                    </span>
                    <span class="font-serif text-xl font-semibold text-[#1F1B18]">UndanginAja</span>
                </a>
            </div>

            <!-- Active Plan Summary -->
            <div class="mx-4 mt-4 p-3.5 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6B635B]">Paket Aktif</span>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md {{ $authUser?->hasActiveSubscription() ? 'bg-[#9F4A54] text-white' : 'bg-white border border-[#E7E2DA] text-[#1F1B18]' }}">
                        {{ $activePlan?->name ?? 'Free' }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-[#6B635B]">
                    @if($authUser?->hasActiveSubscription() && $authUser?->subscription_expires_at)
                        Aktif hingga {{ $authUser->subscription_expires_at->format('d M Y') }}
                    @else
                        Kuota 1 undangan gratis
                    @endif
                </p>
            </div>

            <!-- Desktop Navigation -->
            <nav class="flex-1 px-3.5 py-5 space-y-6 overflow-y-auto">
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#6B635B]">Ruang Kerja</p>
                    <a
                        href="{{ route('dashboard') }}"
                        @if($isDashboard) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[42px] px-3 py-2 rounded-lg text-sm transition {{ $isDashboard ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] font-medium hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Ringkasan</span>
                    </a>
                    <a
                        href="{{ route('invitations.index') }}"
                        @if($isInvitations) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[42px] px-3 py-2 rounded-lg text-sm transition {{ $isInvitations ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] font-medium hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        <span>Undangan Saya</span>
                    </a>
                    <a
                        href="{{ route('templates.index') }}"
                        @if($isTemplates) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[42px] px-3 py-2 rounded-lg text-sm transition {{ $isTemplates ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] font-medium hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z" />
                        </svg>
                        <span>Katalog Tema</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#6B635B]">Akun &amp; Paket</p>
                    <a
                        href="{{ route('subscription.index') }}"
                        @if($isSubscriptions) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[42px] px-3 py-2 rounded-lg text-sm transition {{ $isSubscriptions ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] font-medium hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                        <span>Paket &amp; Tagihan</span>
                    </a>
                    <a
                        href="{{ route('profile.edit') }}"
                        @if($isProfile) aria-current="page" @endif
                        class="flex items-center gap-3 min-h-[42px] px-3 py-2 rounded-lg text-sm transition {{ $isProfile ? 'bg-[#FAF8F5] text-[#9F4A54] font-semibold border border-[#E7E2DA]' : 'text-[#6B635B] font-medium hover:bg-[#F7F6F3] hover:text-[#1F1B18]' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Pengaturan Akun</span>
                    </a>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3.5 border-t border-[#E7E2DA]">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-[#F7F6F3] transition">
                    <span class="w-9 h-9 rounded-full bg-[#FAF8F5] border border-[#E7E2DA] text-[#9F4A54] font-semibold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($authUser?->name ?? 'U', 0, 2)) }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-[#1F1B18] truncate">{{ $authUser?->name ?? 'Pengguna' }}</p>
                        <p class="text-xs text-[#6B635B] truncate">{{ $authUser?->email ?? '' }}</p>
                    </div>
                </a>
            </div>
        </aside>

        <!-- Main Content Column -->
        <div class="lg:pl-64 flex flex-col flex-1 min-w-0">
            <header class="sticky top-0 z-20 bg-white border-b border-[#E7E2DA] px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        @click="sidebarOpen = true"
                        type="button"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="sidebarOpen ? 'true' : 'false'"
                        class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-[#E7E2DA] text-[#1F1B18] hover:bg-[#F7F6F3] lg:hidden"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div>
                        @isset($header)
                            {{ $header }}
                        @else
                            <h1 class="text-base sm:text-lg font-semibold text-[#1F1B18]">
                                @yield('title', 'Ringkasan')
                            </h1>
                        @endisset
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @hasSection('actions')
                        @yield('actions')
                    @else
                        <a
                            href="{{ route('invitations.create') }}"
                            class="hidden sm:inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#9F4A54] hover:bg-[#853B44] transition"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Buat Undangan</span>
                        </a>
                    @endif

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button
                            @click="profileDropdownOpen = !profileDropdownOpen"
                            type="button"
                            :aria-expanded="profileDropdownOpen ? 'true' : 'false'"
                            aria-label="Menu profil pengguna"
                            class="flex items-center gap-2 min-h-[40px] px-2 py-1.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#F7F6F3] text-[#1F1B18] transition"
                        >
                            <span class="w-7 h-7 rounded-full bg-[#FAF8F5] text-[#9F4A54] font-semibold text-xs flex items-center justify-center border border-[#E7E2DA]">
                                {{ strtoupper(substr($authUser?->name ?? 'U', 0, 2)) }}
                            </span>
                            <span class="hidden md:inline-block text-xs font-semibold max-w-[120px] truncate">
                                {{ $authUser?->name ?? 'Pengguna' }}
                            </span>
                            <svg class="w-3.5 h-3.5 text-[#6B635B]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            x-show="profileDropdownOpen"
                            x-cloak
                            @click.outside="profileDropdownOpen = false"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-[#E7E2DA] py-1.5 z-50 divide-y divide-[#E7E2DA]"
                        >
                            <div class="px-4 py-2.5">
                                <p class="text-[11px] text-[#6B635B]">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-[#1F1B18] truncate">{{ $authUser?->name ?? 'Pengguna' }}</p>
                                <p class="text-xs text-[#6B635B] truncate">{{ $authUser?->email ?? '' }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[#1F1B18] hover:bg-[#F7F6F3]">Pengaturan Akun</a>
                                <a href="{{ route('subscription.index') }}" class="block px-4 py-2 text-sm text-[#1F1B18] hover:bg-[#F7F6F3]">Paket &amp; Tagihan</a>
                            </div>
                            <div class="py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm font-medium text-[#A63D40] hover:bg-[#FAF8F5]">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div role="status" class="mb-6 p-4 rounded-xl bg-white border border-[#3F6A58]/40 text-[#1F1B18] text-sm flex items-start gap-3">
                        <span class="w-2 h-2 rounded-full bg-[#3F6A58] mt-2 shrink-0" aria-hidden="true"></span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div role="status" class="mb-6 p-4 rounded-xl bg-white border border-[#3F6A58]/40 text-[#1F1B18] text-sm flex items-start gap-3">
                        <span class="w-2 h-2 rounded-full bg-[#3F6A58] mt-2 shrink-0" aria-hidden="true"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-6 p-4 rounded-xl bg-white border border-[#A63D40]/45 text-[#A63D40] text-sm flex items-start gap-3">
                        <span class="w-2 h-2 rounded-full bg-[#A63D40] mt-2 shrink-0" aria-hidden="true"></span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>

            <footer class="py-5 px-4 sm:px-6 lg:px-8 border-t border-[#E7E2DA] text-xs text-[#6B635B] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} UndanginAja</span>
                <a href="{{ url('/') }}" class="hover:text-[#1F1B18] transition">Kembali ke Beranda</a>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
