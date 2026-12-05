<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }} | Undangan Pernikahan</title>
    <meta name="description" content="Undangan pernikahan {{ $invitation->groom_name }} dan {{ $invitation->bride_name }} pada {{ $invitation->event_date?->translatedFormat('d F Y') }} di {{ $invitation->venue_name }}.">

    <meta property="og:title" content="Undangan Pernikahan {{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}">
    <meta property="og:description" content="Pernikahan pada {{ $invitation->event_date?->translatedFormat('d F Y') }} di {{ $invitation->venue_name }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700,400i,600i|playfair-display:500,600,700|cinzel:500,600,700|great-vibes:400|montserrat:400,500,600|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $theme = \App\Support\InvitationThemePreset::for($invitation->template?->slug);
        $cfg = $invitation->theme_config ?? [];

        $bankAccounts = $cfg['bank_accounts'] ?? [];
        if (empty($bankAccounts) && (! empty($cfg['bank_name']) || ! empty($cfg['bank_account']))) {
            $bankAccounts = [[
                'bank_name' => $cfg['bank_name'] ?? 'Bank Central Asia (BCA)',
                'account_number' => $cfg['bank_account'] ?? '',
                'account_holder' => $cfg['bank_owner'] ?? $invitation->groom_name,
            ]];
        }

        $targetFont = $invitation->custom_font ?: $theme['default_font'];
        $bgMusic = $invitation->music_url ?: ($cfg['audio_url'] ?? '');
        $dresscode = $invitation->dresscode ?: ($cfg['dress_code_desc'] ?? '');
        $swatches = $cfg['dresscode_swatches'] ?? $theme['default_swatches'];

        $groomNick = $cfg['groom_nickname'] ?? explode(' ', trim($invitation->groom_name))[0];
        $brideNick = $cfg['bride_nickname'] ?? explode(' ', trim($invitation->bride_name))[0];
        $groomInitial = strtoupper(mb_substr($groomNick, 0, 1));
        $brideInitial = strtoupper(mb_substr($brideNick, 0, 1));

        $hasGroomParents = ! empty($cfg['groom_father']) || ! empty($cfg['groom_mother']);
        $hasBrideParents = ! empty($cfg['bride_father']) || ! empty($cfg['bride_mother']);

        $resolvedGuestName = $guestName ?? 'Tamu Undangan';
        $whiteLabelActive = $isWhiteLabel ?? (bool) $invitation->user?->hasFeature('white_label');

        $eventDateCarbon = $invitation->event_date ?? now()->addMonth();
        $calStart = $eventDateCarbon->format('Ymd').'T010000Z';
        $calEnd = $eventDateCarbon->format('Ymd').'T070000Z';
        $googleCalendarUrl = 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => 'Pernikahan '.$groomNick.' & '.$brideNick,
            'dates' => $calStart.'/'.$calEnd,
            'details' => 'Acara pernikahan '.$invitation->groom_name.' dan '.$invitation->bride_name.' di '.$invitation->venue_name.'.',
            'location' => $invitation->venue_name.', '.$invitation->venue_address,
        ]);

        $galleryList = $invitation->galleries->map(function ($g): array {
            return [
                'src' => str_starts_with($g->image_path, 'http') ? $g->image_path : asset('storage/'.$g->image_path),
                'caption' => $g->caption ?? 'Momen Bahagia',
            ];
        })->values()->all();

        $initialWishes = $wishes->map(function ($w): array {
            $att = is_object($w->attendance) ? $w->attendance->value : (string) $w->attendance;
            return [
                'name' => (string) $w->name,
                'attendance' => $att,
                'message' => (string) $w->message,
                'time' => $w->responded_at ? $w->responded_at->diffForHumans() : 'Baru saja',
            ];
        })->values()->all();
    @endphp

    <style>
        :root {
            --t-outer: {{ $theme['outer_bg'] }};
            --t-canvas: {{ $theme['canvas_bg'] }};
            --t-surface: {{ $theme['surface_bg'] }};
            --t-card: {{ $theme['card_bg'] }};
            --t-hero-bg: {{ $theme['hero_bg'] }};
            --t-hero-text: {{ $theme['hero_text'] }};
            --t-hero-muted: {{ $theme['hero_muted'] }};
            --t-ink: {{ $theme['ink'] }};
            --t-muted: {{ $theme['muted'] }};
            --t-accent: {{ $theme['accent'] }};
            --t-accent-text: {{ $theme['accent_text'] }};
            --t-btn-bg: {{ $theme['button_bg'] }};
            --t-btn-text: {{ $theme['button_text'] }};
            --t-border: {{ $theme['border'] }};
            --t-input-bg: {{ $theme['input_bg'] }};
            --t-footer-bg: {{ $theme['footer_bg'] }};
            --t-footer-text: {{ $theme['footer_text'] }};
            --t-footer-muted: {{ $theme['footer_muted'] }};
        }

        .font-editorial {
            font-family: '{{ $targetFont }}', 'Cormorant Garamond', Georgia, serif;
        }
        .font-ui {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        @media (prefers-reduced-motion: no-preference) {
            .audio-spin {
                animation: spin-gentle 12s linear infinite;
            }
        }
        @keyframes spin-gentle {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body
    class="font-ui antialiased"
    style="background-color: var(--t-outer); color: var(--t-ink);"
    x-data="themedInvitation()"
    x-bind:class="coverOpen ? '' : 'overflow-hidden'"
    @keydown.escape.window="closeLightbox()"
    @keydown.arrow-right.window="if (lightboxOpen) nextPhoto()"
    @keydown.arrow-left.window="if (lightboxOpen) prevPhoto()"
>
    @if(! empty($isPreview))
        <div class="sticky top-0 z-50 text-xs py-2.5 px-4 text-center" style="background-color: var(--t-footer-bg); color: var(--t-footer-text); border-bottom: 1px solid var(--t-border);">
            <span>Mode Pratinjau Tema: <strong>{{ $invitation->template?->name ?? $theme['name'] }}</strong>. Form RSVP dinonaktifkan dalam pratinjau.</span>
        </div>
    @endif

    <!-- Section 0: Interactive Opening Cover (Styled to Match Selected Catalog Theme) -->
    <div
        x-show="!coverOpen"
        x-transition:leave="transition ease-out duration-500"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-6"
        class="fixed inset-0 z-50 flex items-center justify-center p-6"
        style="background-color: {{ $theme['split_dark_hero'] ? $theme['hero_bg'] : $theme['canvas_bg'] }}; color: {{ $theme['split_dark_hero'] ? $theme['hero_text'] : $theme['ink'] }};"
        role="dialog"
        aria-modal="true"
        aria-label="Sampul Undangan Pernikahan"
    >
        <div
            class="w-full max-w-md px-7 py-11 sm:px-10 sm:py-14 text-center rounded-xl relative"
            style="border: 1px solid var(--t-border); background-color: {{ $theme['split_dark_hero'] ? $theme['hero_bg'] : $theme['canvas_bg'] }};"
        >
            <!-- Theme-Specific Monogram Frame -->
            @if($theme['cover_frame'] === 'circle')
                <div class="w-36 h-36 mx-auto rounded-full flex flex-col items-center justify-center mb-7" style="background-color: var(--t-surface); border: 1.5px solid var(--t-border);">
                    <span class="font-editorial text-4xl font-semibold tracking-wider" style="color: var(--t-accent-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                </div>
            @elseif($theme['cover_frame'] === 'diamond')
                <div class="w-32 h-32 mx-auto my-4 mb-9 flex items-center justify-center relative">
                    <div class="w-24 h-24 rotate-45 absolute" style="border: 1.5px solid var(--t-accent); background-color: var(--t-surface);"></div>
                    <span class="relative z-10 font-editorial text-3xl font-semibold tracking-wider" style="color: var(--t-accent-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                </div>
            @elseif($theme['cover_frame'] === 'oval')
                <div class="w-32 h-40 mx-auto rounded-full flex flex-col items-center justify-center mb-7" style="background-color: var(--t-surface); border: 1.5px solid var(--t-border);">
                    <span class="font-editorial text-4xl font-semibold tracking-wider" style="color: var(--t-accent-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                </div>
            @elseif($theme['cover_frame'] === 'double-rect')
                <div class="w-40 h-36 mx-auto p-2 mb-7 rounded-md" style="border: 1px solid var(--t-border);">
                    <div class="w-full h-full flex items-center justify-center rounded-sm" style="background-color: var(--t-surface); border: 1px solid var(--t-border);">
                        <span class="font-editorial text-4xl font-semibold tracking-wider" style="color: var(--t-accent-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                    </div>
                </div>
            @elseif($theme['cover_frame'] === 'minimal-lines')
                <div class="max-w-[200px] mx-auto py-5 mb-7" style="border-top: 1px solid var(--t-ink); border-bottom: 1px solid var(--t-ink);">
                    <span class="font-editorial text-4xl font-semibold tracking-[0.14em]" style="color: var(--t-ink);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                </div>
            @elseif($theme['cover_frame'] === 'split-dark')
                <div class="max-w-[220px] mx-auto pb-5 mb-7" style="border-bottom: 1.5px solid var(--t-accent);">
                    <span class="font-editorial text-5xl font-semibold tracking-[0.12em]" style="color: var(--t-hero-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                </div>
            @else
                <div class="w-36 h-44 mx-auto rounded-t-full flex flex-col items-center justify-center mb-7" style="background-color: var(--t-surface); border: 1.5px solid var(--t-border);">
                    <span class="font-editorial text-4xl font-semibold tracking-wider" style="color: var(--t-accent-text);">{{ $groomInitial }} &amp; {{ $brideInitial }}</span>
                    <span class="mt-2 h-px w-12" style="background-color: var(--t-accent);" aria-hidden="true"></span>
                </div>
            @endif

            <p class="text-[11px] uppercase tracking-[0.26em] font-medium" style="color: {{ $theme['split_dark_hero'] ? $theme['hero_muted'] : $theme['muted'] }};">
                The Wedding of
            </p>
            <h1 class="mt-2.5 font-editorial text-4xl sm:text-5xl font-semibold leading-tight">
                {{ $groomNick }} <span class="italic font-normal" style="color: var(--t-accent);">&amp;</span> {{ $brideNick }}
            </h1>
            <p class="mt-3 text-xs" style="color: {{ $theme['split_dark_hero'] ? $theme['hero_muted'] : $theme['muted'] }};">
                {{ $invitation->event_date?->translatedFormat('l, d F Y') }}
            </p>

            <div class="mt-7 pt-6" style="border-top: 1px solid var(--t-border);">
                <p class="text-[11px] uppercase tracking-[0.18em]" style="color: {{ $theme['split_dark_hero'] ? $theme['hero_muted'] : $theme['muted'] }};">
                    Kepada Yth. Bapak/Ibu/Saudara/i
                </p>
                <p class="mt-1.5 text-base font-semibold">{{ $resolvedGuestName }}</p>
            </div>

            <button
                type="button"
                @click="openInvitation()"
                class="mt-8 inline-flex items-center justify-center gap-2.5 min-h-[46px] px-8 py-3 rounded-lg text-xs font-semibold tracking-[0.14em] uppercase transition hover:opacity-90"
                style="background-color: {{ $theme['split_dark_hero'] ? $theme['accent'] : $theme['button_bg'] }}; color: {{ $theme['split_dark_hero'] ? '#1F1B18' : $theme['button_text'] }};"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z" />
                </svg>
                <span>Buka Undangan</span>
            </button>
        </div>
    </div>

    <!-- Floating Audio Control -->
    @if(! empty($bgMusic))
        <div class="fixed bottom-5 right-5 z-40">
            <button
                type="button"
                @click="toggleMusic()"
                :aria-label="isPlaying ? 'Jeda musik latar' : 'Putar musik latar'"
                :aria-pressed="isPlaying ? 'true' : 'false'"
                class="w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition hover:opacity-90"
                style="background-color: var(--t-btn-bg); color: var(--t-btn-text); border: 1px solid var(--t-border);"
            >
                <svg x-show="isPlaying" class="w-5 h-5 audio-spin" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" />
                </svg>
                <svg x-show="!isPlaying" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75L19.5 12m0 0l2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                </svg>
            </button>
            <audio x-ref="bgAudio" loop preload="none">
                <source src="{{ $bgMusic }}" type="audio/mpeg">
            </audio>
        </div>
    @endif

    <!-- Editorial Mobile-First Column Container -->
    <main class="max-w-[500px] mx-auto min-h-screen shadow-xl" style="background-color: var(--t-canvas); border-left: 1px solid var(--t-border); border-right: 1px solid var(--t-border);">

        <!-- Section 1: Hero & Countdown -->
        <header id="beranda" class="px-6 pt-14 pb-16 text-center" style="background-color: var(--t-hero-bg); color: var(--t-hero-text); border-bottom: 1px solid var(--t-border);">
            <p class="text-[11px] uppercase tracking-[0.26em] font-medium" style="color: var(--t-hero-muted);">
                Undangan Pernikahan
            </p>

            @if(count($galleryList) > 0)
                <div class="mt-6 w-48 h-60 mx-auto {{ $theme['cover_frame'] === 'circle' ? 'rounded-full w-48 h-48' : ($theme['cover_frame'] === 'arch' ? 'rounded-t-full' : 'rounded-xl') }} overflow-hidden" style="border: 1.5px solid var(--t-border); background-color: var(--t-surface);">
                    <img
                        src="{{ $galleryList[0]['src'] }}"
                        alt="Potret {{ $groomNick }} dan {{ $brideNick }}"
                        width="384"
                        height="480"
                        fetchpriority="high"
                        class="w-full h-full object-cover"
                    >
                </div>
            @else
                <div class="mt-6 inline-flex items-center justify-center px-7 py-4 {{ $theme['cover_frame'] === 'circle' ? 'rounded-full w-32 h-32' : ($theme['cover_frame'] === 'minimal-lines' ? '' : 'rounded-xl') }}" style="{{ $theme['cover_frame'] === 'minimal-lines' ? 'border-top: 1px solid var(--t-hero-text); border-bottom: 1px solid var(--t-hero-text);' : 'border: 1px solid var(--t-border); background-color: '.($theme['split_dark_hero'] ? 'rgba(255,255,255,0.06)' : $theme['surface_bg']).';' }}">
                    <span class="font-editorial text-4xl font-semibold tracking-wider" style="color: {{ $theme['split_dark_hero'] ? $theme['accent'] : $theme['accent_text'] }};">
                        {{ $groomInitial }} &amp; {{ $brideInitial }}
                    </span>
                </div>
            @endif

            <div class="mt-7 space-y-1.5">
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold leading-tight">
                    {{ $groomNick }}
                </h2>
                <p class="font-editorial italic text-2xl" style="color: var(--t-accent);">&amp;</p>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold leading-tight">
                    {{ $brideNick }}
                </h2>
            </div>

            <p class="mt-5 text-sm font-medium">
                {{ $invitation->event_date?->translatedFormat('l, d F Y') }}
            </p>
            <p class="mt-1 text-xs" style="color: var(--t-hero-muted);">
                {{ $invitation->venue_name }}
            </p>

            <!-- Countdown Timer -->
            <div class="mt-8" x-data="countdownTimer('{{ $invitation->event_date?->format('Y-m-d') }} {{ $invitation->event_time?->format('H:i:s') ?? '08:00:00' }}')">
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $label])
                        <div class="py-3 px-2 rounded-lg" style="background-color: {{ $theme['split_dark_hero'] ? 'rgba(255,255,255,0.07)' : $theme['surface_bg'] }}; border: 1px solid var(--t-border);">
                            <span class="block font-editorial text-2xl font-semibold" x-text="{{ $unit }}">0</span>
                            <span class="text-[10px] uppercase tracking-widest" style="color: var(--t-hero-muted);">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-7">
                <a
                    href="{{ $googleCalendarUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg text-xs font-semibold tracking-wide transition hover:opacity-85"
                    style="border: 1px solid var(--t-accent); color: var(--t-hero-text);"
                >
                    <svg class="w-4 h-4" style="color: var(--t-accent);" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <span>Simpan ke Google Calendar</span>
                </a>
            </div>
        </header>

        <!-- Section 2: Opening Quote -->
        <section class="px-7 py-14 text-center" style="background-color: var(--t-surface); border-bottom: 1px solid var(--t-border);">
            <p class="font-editorial text-xl leading-relaxed" dir="rtl" lang="ar">
                وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُمْ مِنْ أَنْفُسِكُمْ أَزْوَاجًا لِتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُمْ مَوَدَّةً وَرَحْمَةً
            </p>
            <span class="block w-14 h-px mx-auto my-5" style="background-color: var(--t-accent);" aria-hidden="true"></span>
            <p class="text-xs sm:text-sm leading-relaxed italic" style="color: var(--t-muted);">
                "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang."
            </p>
            <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.2em]" style="color: var(--t-accent-text);">
                QS. Ar-Rum: 21
            </p>
        </section>

        <!-- Section 3: Couple Profiles -->
        <section id="mempelai" class="px-6 py-16 text-center" style="border-bottom: 1px solid var(--t-border);">
            <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Mempelai</p>
            <h2 class="mt-2 font-editorial text-3xl font-semibold">Assalamu'alaikum Wr. Wb.</h2>

            <p class="mt-4 text-xs sm:text-sm leading-relaxed" style="color: var(--t-muted);">
                {{ ! empty($invitation->message) ? $invitation->message : 'Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri dan memberikan doa restu pada acara pernikahan kami.' }}
            </p>

            <div class="mt-10 space-y-7">
                <div class="p-6 rounded-xl" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                    <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center" style="background-color: var(--t-surface); border: 1px solid var(--t-border);">
                        <span class="font-editorial text-3xl font-semibold" style="color: var(--t-accent-text);">{{ $groomInitial }}</span>
                    </div>
                    <h3 class="mt-4 font-editorial text-3xl font-semibold">{{ $invitation->groom_name }}</h3>
                    @if($hasGroomParents)
                        <p class="mt-2 text-xs" style="color: var(--t-muted);">{{ $cfg['groom_order'] ?? 'Putra dari' }}</p>
                        <p class="mt-1 text-sm font-medium">
                            {{ trim(($cfg['groom_father'] ?? '').((! empty($cfg['groom_father']) && ! empty($cfg['groom_mother'])) ? ' & ' : '').($cfg['groom_mother'] ?? '')) }}
                        </p>
                    @endif
                    @if(! empty($cfg['groom_instagram']))
                        <p class="mt-2 text-xs font-medium" style="color: var(--t-accent-text);">{{ $cfg['groom_instagram'] }}</p>
                    @endif
                </div>

                <p class="font-editorial italic text-4xl" style="color: var(--t-accent);" aria-hidden="true">&amp;</p>

                <div class="p-6 rounded-xl" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                    <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center" style="background-color: var(--t-surface); border: 1px solid var(--t-border);">
                        <span class="font-editorial text-3xl font-semibold" style="color: var(--t-accent-text);">{{ $brideInitial }}</span>
                    </div>
                    <h3 class="mt-4 font-editorial text-3xl font-semibold">{{ $invitation->bride_name }}</h3>
                    @if($hasBrideParents)
                        <p class="mt-2 text-xs" style="color: var(--t-muted);">{{ $cfg['bride_order'] ?? 'Putri dari' }}</p>
                        <p class="mt-1 text-sm font-medium">
                            {{ trim(($cfg['bride_father'] ?? '').((! empty($cfg['bride_father']) && ! empty($cfg['bride_mother'])) ? ' & ' : '').($cfg['bride_mother'] ?? '')) }}
                        </p>
                    @endif
                    @if(! empty($cfg['bride_instagram']))
                        <p class="mt-2 text-xs font-medium" style="color: var(--t-accent-text);">{{ $cfg['bride_instagram'] }}</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- Section 4: Event Schedule & Venue -->
        <section id="acara" class="px-6 py-16" style="background-color: var(--t-surface); border-bottom: 1px solid var(--t-border);">
            <div class="text-center">
                <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Rangkaian Acara</p>
                <h2 class="mt-2 font-editorial text-3xl font-semibold">Waktu &amp; Tempat</h2>
            </div>

            <div class="mt-8 space-y-4">
                <article class="p-6 rounded-xl text-center" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                    <p class="text-[11px] uppercase tracking-[0.2em] font-semibold" style="color: var(--t-accent-text);">Akad Nikah</p>
                    <p class="mt-2 font-editorial text-2xl font-semibold">
                        {{ $invitation->event_date?->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="mt-1 text-sm font-medium">
                        {{ $cfg['akad_time'] ?? ($invitation->event_time?->format('H:i').' WIB - Selesai') }}
                    </p>
                    <div class="mt-4 pt-4" style="border-top: 1px solid var(--t-border);">
                        <p class="text-sm font-semibold">{{ $invitation->venue_name }}</p>
                        <p class="mt-1 text-xs leading-relaxed" style="color: var(--t-muted);">{{ $invitation->venue_address }}</p>
                    </div>
                </article>

                <article class="p-6 rounded-xl text-center" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                    <p class="text-[11px] uppercase tracking-[0.2em] font-semibold" style="color: var(--t-accent-text);">Resepsi Pernikahan</p>
                    <p class="mt-2 font-editorial text-2xl font-semibold">
                        {{ $invitation->event_date?->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="mt-1 text-sm font-medium">
                        {{ $cfg['resepsi_time'] ?? '11:00 - 14:00 WIB' }}
                    </p>
                    <div class="mt-4 pt-4" style="border-top: 1px solid var(--t-border);">
                        <p class="text-sm font-semibold">{{ $invitation->venue_name }}</p>
                        <p class="mt-1 text-xs leading-relaxed" style="color: var(--t-muted);">{{ $invitation->venue_address }}</p>
                    </div>
                </article>
            </div>

            @if(! empty($invitation->google_maps_url))
                <div class="mt-6 text-center">
                    <a
                        href="{{ $invitation->google_maps_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 min-h-[46px] px-7 py-3 rounded-lg text-xs font-semibold tracking-wide transition hover:opacity-90"
                        style="background-color: var(--t-btn-bg); color: var(--t-btn-text);"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <span>Buka Google Maps</span>
                    </a>
                </div>
            @endif
        </section>

        <!-- Section 5: Dresscode Swatches -->
        @if(! empty($dresscode))
            <section class="px-6 py-12 text-center" style="border-bottom: 1px solid var(--t-border);">
                <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Panduan Busana</p>
                <h2 class="mt-2 font-editorial text-2xl font-semibold">Dresscode Tamu</h2>
                <p class="mt-3 text-xs sm:text-sm max-w-sm mx-auto" style="color: var(--t-muted);">{{ $dresscode }}</p>
                <div class="mt-5 flex items-center justify-center gap-3" aria-label="Palet warna busana">
                    @foreach($swatches as $hex)
                        <span class="w-8 h-8 rounded-full" style="background-color: {{ e($hex) }}; border: 1px solid var(--t-border);" title="{{ $hex }}"></span>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 6: Virtual Live Streaming -->
        @if(! empty($invitation->live_streaming_url))
            <section class="px-6 py-14 text-center" style="background-color: var(--t-surface); border-bottom: 1px solid var(--t-border);">
                <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Siaran Langsung</p>
                <h2 class="mt-2 font-editorial text-3xl font-semibold">Saksikan Secara Virtual</h2>
                <p class="mt-3 text-xs sm:text-sm leading-relaxed" style="color: var(--t-muted);">
                    Bagi keluarga dan sahabat yang berhalangan hadir langsung, prosesi dapat diikuti melalui siaran langsung berikut.
                </p>
                <div class="mt-6">
                    <a
                        href="{{ $invitation->live_streaming_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 min-h-[46px] px-7 py-3 rounded-lg text-xs font-semibold tracking-wide transition hover:opacity-90"
                        style="background-color: var(--t-btn-bg); color: var(--t-btn-text);"
                    >
                        <span>Tonton Siaran Langsung</span>
                    </a>
                </div>
            </section>
        @endif

        <!-- Section 7: Love Story Timeline -->
        @if($invitation->hasLoveStories())
            <section id="kisah" class="px-6 py-16" style="border-bottom: 1px solid var(--t-border);">
                <div class="text-center">
                    <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Perjalanan Kami</p>
                    <h2 class="mt-2 font-editorial text-3xl font-semibold">Kisah Cinta Kami</h2>
                </div>

                <ol class="mt-10 relative ml-3 space-y-8" style="border-left: 1px solid var(--t-border);">
                    @foreach($invitation->love_stories as $story)
                        <li class="pl-6 relative">
                            <span class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 rounded-full" style="background-color: var(--t-accent);" aria-hidden="true"></span>
                            @if(! empty($story['date']) || ! empty($story['year']))
                                <p class="text-[11px] font-semibold uppercase tracking-[0.18em]" style="color: var(--t-accent-text);">
                                    {{ $story['date'] ?? $story['year'] }}
                                </p>
                            @endif
                            <h3 class="mt-1 font-editorial text-2xl font-semibold">{{ $story['title'] ?? 'Momen Berharga' }}</h3>
                            <p class="mt-2 text-xs sm:text-sm leading-relaxed" style="color: var(--t-muted);">{{ $story['story'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        <!-- Section 8: Prewedding Gallery + Lightbox -->
        @if(count($galleryList) > 0)
            <section id="galeri" class="px-6 py-16" style="background-color: var(--t-surface); border-bottom: 1px solid var(--t-border);">
                <div class="text-center">
                    <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Galeri</p>
                    <h2 class="mt-2 font-editorial text-3xl font-semibold">Potret Kebahagiaan Kami</h2>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-3">
                    @foreach($galleryList as $index => $photo)
                        <button
                            type="button"
                            @click="openLightbox({{ $index }})"
                            aria-label="Perbesar foto: {{ $photo['caption'] }}"
                            class="group relative overflow-hidden rounded-lg text-left {{ $index === 0 ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}"
                            style="border: 1px solid var(--t-border); background-color: var(--t-card);"
                        >
                            <img
                                src="{{ $photo['src'] }}"
                                alt="{{ $photo['caption'] }}"
                                width="{{ $index === 0 ? 960 : 600 }}"
                                height="{{ $index === 0 ? 600 : 800 }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition duration-300 group-hover:scale-[1.03]"
                            >
                            <span class="sr-only">{{ $photo['caption'] }}</span>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 9: Digital Gift (Amplop Digital) -->
        @if(count($bankAccounts) > 0)
            <section id="hadiah" class="px-6 py-16" style="border-bottom: 1px solid var(--t-border);">
                <div class="text-center">
                    <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Tanda Kasih</p>
                    <h2 class="mt-2 font-editorial text-3xl font-semibold">Amplop Digital</h2>
                    <p class="mt-3 text-xs sm:text-sm leading-relaxed" style="color: var(--t-muted);">
                        Doa restu Bapak/Ibu adalah karunia yang sangat berarti bagi kami. Apabila berkenan memberikan tanda kasih non-tunai, dapat melalui rekening berikut.
                    </p>
                </div>

                <div class="mt-8 space-y-4">
                    @foreach($bankAccounts as $idx => $acc)
                        @if(! empty($acc['account_number']))
                            <div class="p-6 rounded-xl text-center" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--t-accent-text);">
                                    {{ $acc['bank_name'] ?? 'Transfer Bank' }}
                                </p>
                                <p class="mt-2 text-2xl font-semibold tracking-wider">{{ $acc['account_number'] }}</p>
                                <p class="mt-1 text-xs" style="color: var(--t-muted);">a.n. {{ $acc['account_holder'] ?? $invitation->groom_name }}</p>
                                <button
                                    type="button"
                                    @click="copyAccount('{{ e($acc['account_number']) }}', {{ $idx }})"
                                    class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg text-xs font-semibold transition"
                                    :style="copiedAccountIndex === {{ $idx }} ? 'background-color: #3F6A58; color: #FFFFFF;' : 'background-color: var(--t-surface); color: var(--t-ink); border: 1px solid var(--t-border);'"
                                >
                                    <span x-text="copiedAccountIndex === {{ $idx }} ? 'Nomor Rekening Tersalin' : 'Salin Nomor Rekening'"></span>
                                </button>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 10: RSVP Form & Live Wishes Feed -->
        <section id="rsvp" class="px-6 py-16" style="background-color: var(--t-surface); border-bottom: 1px solid var(--t-border);">
            <div class="text-center">
                <p class="text-[11px] uppercase tracking-[0.24em] font-semibold" style="color: var(--t-accent-text);">Konfirmasi Kehadiran</p>
                <h2 class="mt-2 font-editorial text-3xl font-semibold">RSVP &amp; Doa Restu</h2>
                <p class="mt-2 text-xs sm:text-sm" style="color: var(--t-muted);">
                    Bantu kami menyiapkan acara terbaik dengan mengisi konfirmasi kehadiran di bawah ini.
                </p>
            </div>

            <div class="mt-8 p-6 rounded-xl" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                <form @submit.prevent="submitRsvp()" x-show="!rsvpSubmitted" class="space-y-4">
                    <div>
                        <label for="rsvp_name" class="block text-xs font-semibold mb-1.5">Nama Lengkap</label>
                        <input
                            id="rsvp_name"
                            type="text"
                            x-model="rsvpForm.name"
                            required
                            maxlength="100"
                            placeholder="Nama lengkap Bapak/Ibu/Saudara"
                            class="w-full min-h-[44px] px-3.5 py-2.5 text-sm rounded-lg"
                            style="background-color: var(--t-input-bg); border: 1px solid var(--t-border); color: var(--t-ink);"
                        >
                    </div>

                    <div>
                        <label for="rsvp_phone" class="block text-xs font-semibold mb-1.5">Nomor WhatsApp (Opsional)</label>
                        <input
                            id="rsvp_phone"
                            type="text"
                            x-model="rsvpForm.phone"
                            maxlength="20"
                            placeholder="0812xxxxxxxx"
                            class="w-full min-h-[44px] px-3.5 py-2.5 text-sm rounded-lg"
                            style="background-color: var(--t-input-bg); border: 1px solid var(--t-border); color: var(--t-ink);"
                        >
                    </div>

                    <fieldset>
                        <legend class="block text-xs font-semibold mb-2">Status Kehadiran</legend>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="flex items-center justify-center min-h-[44px] px-2 py-2.5 rounded-lg text-xs font-semibold transition"
                                :style="rsvpForm.attendance === 'confirmed' ? 'background-color: #3F6A58; color: #FFFFFF; border: 1px solid #3F6A58;' : 'background-color: var(--t-input-bg); color: var(--t-ink); border: 1px solid var(--t-border);'">
                                <input type="radio" name="attendance" value="confirmed" x-model="rsvpForm.attendance" class="sr-only">
                                <span>Hadir</span>
                            </label>
                            <label class="flex items-center justify-center min-h-[44px] px-2 py-2.5 rounded-lg text-xs font-semibold transition"
                                :style="rsvpForm.attendance === 'declined' ? 'background-color: #A63D40; color: #FFFFFF; border: 1px solid #A63D40;' : 'background-color: var(--t-input-bg); color: var(--t-ink); border: 1px solid var(--t-border);'">
                                <input type="radio" name="attendance" value="declined" x-model="rsvpForm.attendance" class="sr-only">
                                <span>Tidak Hadir</span>
                            </label>
                            <label class="flex items-center justify-center min-h-[44px] px-2 py-2.5 rounded-lg text-xs font-semibold transition"
                                :style="rsvpForm.attendance === 'pending' ? 'background-color: #8C6D46; color: #FFFFFF; border: 1px solid #8C6D46;' : 'background-color: var(--t-input-bg); color: var(--t-ink); border: 1px solid var(--t-border);'">
                                <input type="radio" name="attendance" value="pending" x-model="rsvpForm.attendance" class="sr-only">
                                <span>Masih Ragu</span>
                            </label>
                        </div>
                    </fieldset>

                    <div>
                        <label for="rsvp_message" class="block text-xs font-semibold mb-1.5">Ucapan &amp; Doa Restu</label>
                        <textarea
                            id="rsvp_message"
                            x-model="rsvpForm.message"
                            rows="3"
                            maxlength="1000"
                            placeholder="Tuliskan ucapan dan doa terbaik untuk kedua mempelai"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg"
                            style="background-color: var(--t-input-bg); border: 1px solid var(--t-border); color: var(--t-ink);"
                        ></textarea>
                    </div>

                    <div x-show="rsvpError" x-cloak role="alert" class="p-3 rounded-lg bg-[#A63D40]/15 border border-[#A63D40]/40 text-xs text-[#A63D40] font-medium" x-text="rsvpError"></div>

                    <button
                        type="submit"
                        :disabled="rsvpLoading || isPreview"
                        class="w-full min-h-[46px] py-3 px-4 rounded-lg text-xs font-semibold tracking-wide transition hover:opacity-90 disabled:opacity-50"
                        style="background-color: var(--t-btn-bg); color: var(--t-btn-text);"
                    >
                        <span x-show="!rsvpLoading">{{ ! empty($isPreview) ? 'RSVP Aktif pada Undangan Live' : 'Kirim Konfirmasi Kehadiran' }}</span>
                        <span x-show="rsvpLoading" x-cloak>Menyimpan konfirmasi...</span>
                    </button>
                </form>

                <div x-show="rsvpSubmitted" x-cloak class="py-6 text-center space-y-2" role="status">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#3F6A58] text-white flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="font-editorial text-2xl font-semibold">Terima Kasih</h3>
                    <p class="text-xs sm:text-sm" style="color: var(--t-muted);">
                        Konfirmasi kehadiran dan doamu sudah kami terima.
                    </p>
                </div>
            </div>

            <!-- Live Wishes Feed -->
            <div class="mt-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-editorial text-2xl font-semibold">Doa Restu Tamu</h3>
                    <span class="text-xs" style="color: var(--t-muted);" x-text="wishes.length + ' ucapan'"></span>
                </div>

                <div x-show="wishes.length === 0" class="p-6 rounded-xl text-center text-xs" style="background-color: var(--t-card); border: 1px solid var(--t-border); color: var(--t-muted);">
                    Belum ada ucapan yang masuk. Jadilah yang pertama mengirimkan doa restu.
                </div>

                <div x-show="wishes.length > 0" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                    <template x-for="(wish, index) in wishes" :key="index">
                        <article class="p-4 rounded-xl space-y-1.5" style="background-color: var(--t-card); border: 1px solid var(--t-border);">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold" x-text="wish.name"></p>
                                <span class="text-[11px]" style="color: var(--t-muted);" x-text="wish.time"></span>
                            </div>
                            <p class="text-xs sm:text-sm leading-relaxed" style="color: var(--t-muted);" x-text="wish.message"></p>
                        </article>
                    </template>
                </div>
            </div>
        </section>

        <!-- Section 11: Footer, Share & Conditional White-Label -->
        <footer class="px-6 py-14 text-center" style="background-color: var(--t-footer-bg); color: var(--t-footer-text);">
            <p class="text-[11px] uppercase tracking-[0.24em]" style="color: var(--t-accent);">Terima Kasih</p>
            <h2 class="mt-2 font-editorial text-4xl font-semibold">{{ $groomNick }} &amp; {{ $brideNick }}</h2>
            <p class="mt-3 text-xs max-w-xs mx-auto leading-relaxed" style="color: var(--t-footer-muted);">
                Merupakan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="https://wa.me/?text={{ urlencode('Halo! Kami mengundang Anda menghadiri pernikahan '.$invitation->groom_name.' & '.$invitation->bride_name.'. Buka undangan digital di: '.$invitation->public_url) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#3F6A58] hover:bg-[#335849] text-white text-xs font-semibold transition"
                >
                    Bagikan ke WhatsApp
                </a>
                <button
                    type="button"
                    @click="copyPublicLink()"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg text-xs font-semibold transition hover:bg-white/10"
                    style="border: 1px solid var(--t-border); color: var(--t-footer-text);"
                >
                    <span x-text="linkCopied ? 'Tautan Tersalin' : 'Salin Tautan'"></span>
                </button>
            </div>

            @unless($whiteLabelActive)
                <p class="mt-10 pt-6 text-[11px]" style="border-top: 1px solid rgba(255,255,255,0.15); color: var(--t-footer-muted);">
                    Dibuat dengan <a href="{{ url('/') }}" class="underline font-semibold" style="color: var(--t-footer-text);">UndanginAja</a>
                </p>
            @endunless
        </footer>
    </main>

    <!-- Fullscreen Gallery Lightbox Modal -->
    <div
        x-show="lightboxOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau foto galeri"
        class="fixed inset-0 z-50 bg-[#1F1B18]/92 flex items-center justify-center p-4"
        @click.self="closeLightbox()"
    >
        <button
            type="button"
            @click="closeLightbox()"
            aria-label="Tutup galeri"
            class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <button
            type="button"
            x-show="galleries.length > 1"
            @click="prevPhoto()"
            aria-label="Foto sebelumnya"
            class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>

        <div class="max-w-3xl w-full text-center">
            <img :src="currentPhoto.src" :alt="currentPhoto.caption" class="max-h-[78vh] mx-auto rounded-lg object-contain">
            <p class="mt-3 text-xs sm:text-sm text-[#FAF7F2]" x-text="currentPhoto.caption"></p>
        </div>

        <button
            type="button"
            x-show="galleries.length > 1"
            @click="nextPhoto()"
            aria-label="Foto berikutnya"
            class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>
    </div>

    <script>
        function countdownTimer(targetDateStr) {
            return {
                days: 0,
                hours: 0,
                minutes: 0,
                seconds: 0,
                init() {
                    const target = new Date(targetDateStr.replace(' ', 'T')).getTime();
                    const update = () => {
                        const diff = target - Date.now();
                        if (Number.isNaN(diff) || diff <= 0) {
                            this.days = 0;
                            this.hours = 0;
                            this.minutes = 0;
                            this.seconds = 0;
                            return;
                        }
                        this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                        this.hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                        this.minutes = Math.floor((diff / (1000 * 60)) % 60);
                        this.seconds = Math.floor((diff / 1000) % 60);
                    };
                    update();
                    setInterval(update, 1000);
                },
            };
        }

        function themedInvitation() {
            return {
                coverOpen: false,
                isPlaying: false,
                isPreview: @json(! empty($isPreview)),
                galleries: @json($galleryList),
                lightboxOpen: false,
                lightboxIndex: 0,
                copiedAccountIndex: null,
                linkCopied: false,
                wishes: @json($initialWishes),
                rsvpForm: {
                    name: @json($resolvedGuestName !== 'Tamu Undangan' && $resolvedGuestName !== 'Bapak/Ibu Tamu Undangan' ? $resolvedGuestName : ''),
                    phone: '',
                    attendance: 'confirmed',
                    message: '',
                },
                rsvpLoading: false,
                rsvpSubmitted: false,
                rsvpError: '',

                get currentPhoto() {
                    return this.galleries[this.lightboxIndex] || { src: '', caption: '' };
                },

                openInvitation() {
                    this.coverOpen = true;
                    if (this.$refs.bgAudio) {
                        this.$refs.bgAudio.play().then(() => {
                            this.isPlaying = true;
                        }).catch(() => {
                            this.isPlaying = false;
                        });
                    }
                },

                toggleMusic() {
                    if (!this.$refs.bgAudio) return;
                    if (this.isPlaying) {
                        this.$refs.bgAudio.pause();
                        this.isPlaying = false;
                    } else {
                        this.$refs.bgAudio.play().then(() => {
                            this.isPlaying = true;
                        }).catch(() => {});
                    }
                },

                openLightbox(index) {
                    this.lightboxIndex = index;
                    this.lightboxOpen = true;
                },

                closeLightbox() {
                    this.lightboxOpen = false;
                },

                nextPhoto() {
                    if (this.galleries.length === 0) return;
                    this.lightboxIndex = (this.lightboxIndex + 1) % this.galleries.length;
                },

                prevPhoto() {
                    if (this.galleries.length === 0) return;
                    this.lightboxIndex = (this.lightboxIndex - 1 + this.galleries.length) % this.galleries.length;
                },

                copyAccount(accountNumber, idx) {
                    navigator.clipboard?.writeText(accountNumber);
                    this.copiedAccountIndex = idx;
                    setTimeout(() => {
                        if (this.copiedAccountIndex === idx) {
                            this.copiedAccountIndex = null;
                        }
                    }, 2500);
                },

                copyPublicLink() {
                    navigator.clipboard?.writeText(@json($invitation->public_url));
                    this.linkCopied = true;
                    setTimeout(() => {
                        this.linkCopied = false;
                    }, 2500);
                },

                async submitRsvp() {
                    if (this.isPreview) return;
                    this.rsvpLoading = true;
                    this.rsvpError = '';

                    try {
                        const response = await fetch(@json(route('public.rsvp', $invitation->slug)), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                            },
                            body: JSON.stringify(this.rsvpForm),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.rsvpError = data.message || 'Mohon periksa kembali data yang dimasukkan.';
                            return;
                        }

                        if (data.guest && data.guest.message) {
                            this.wishes.unshift({
                                name: data.guest.name,
                                attendance: data.guest.attendance,
                                message: data.guest.message,
                                time: data.guest.created_at || 'Baru saja',
                            });
                        }

                        this.rsvpSubmitted = true;
                    } catch (e) {
                        this.rsvpError = 'Koneksi terganggu. Silakan coba kirim ulang beberapa saat lagi.';
                    } finally {
                        this.rsvpLoading = false;
                    }
                },
            };
        }
    </script>
</body>
</html>
