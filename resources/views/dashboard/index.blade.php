@extends('layouts.dashboard')

@section('title', 'Ringkasan')

@section('content')
@php
    $user = auth()->user();
    $currentPlan = $user->current_plan;
    $remainingQuota = $user->remaining_invitations;
@endphp

<div class="space-y-8">
    <!-- Greeting Header -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Ruang Kerja Undangan</p>
            <h2 class="mt-1 text-2xl font-semibold text-[#1F1B18]">Halo, {{ $user->name }}</h2>
            <p class="mt-1 text-sm text-[#6B635B]">Pantau status undangan, konfirmasi tamu, dan sisa kuota paket aktifmu.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('templates.index') }}"
                class="inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-sm font-semibold text-[#1F1B18] transition"
            >
                Jelajahi Tema
            </a>
            <a
                href="{{ route('invitations.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[42px] px-4 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-sm font-semibold transition"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Buat Undangan</span>
            </a>
        </div>
    </div>

    <!-- Onboarding Checklist for First-Time Users -->
    @if($stats['total_invitations'] === 0)
        <section class="p-6 rounded-xl bg-white border border-[#E7E2DA] space-y-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#9F4A54]">Mulai dalam 3 Langkah</p>
                <h3 class="mt-1 text-lg font-semibold text-[#1F1B18]">Siapkan undangan pertamamu</h3>
                <p class="text-sm text-[#6B635B] mt-0.5">Belum ada undangan yang dibuat. Kamu selalu bisa mengubah detailnya nanti sebelum dibagikan.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-4">
                <a href="{{ route('invitations.create') }}" class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] hover:border-[#9F4A54] transition space-y-1.5">
                    <span class="text-xs font-semibold text-[#9F4A54]">Langkah 1</span>
                    <p class="text-sm font-semibold text-[#1F1B18]">Isi Data Mempelai &amp; Acara</p>
                    <p class="text-xs text-[#6B635B]">Masukkan nama kedua mempelai, tanggal akad, lokasi gedung, dan tautan Google Maps.</p>
                </a>
                <a href="{{ route('templates.index') }}" class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] hover:border-[#9F4A54] transition space-y-1.5">
                    <span class="text-xs font-semibold text-[#8C6D46]">Langkah 2</span>
                    <p class="text-sm font-semibold text-[#1F1B18]">Pilih Tema &amp; Lengkapi Galeri</p>
                    <p class="text-xs text-[#6B635B]">Coba pratinjau langsung tema yang cocok dengan konsep pernikahan dan unggah foto terbaikmu.</p>
                </a>
                <a href="{{ route('invitations.create') }}" class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] hover:border-[#9F4A54] transition space-y-1.5">
                    <span class="text-xs font-semibold text-[#3F6A58]">Langkah 3</span>
                    <p class="text-sm font-semibold text-[#1F1B18]">Terbitkan &amp; Bagikan ke WhatsApp</p>
                    <p class="text-xs text-[#6B635B]">Nyalakan status Tayang, buat tautan personal nama tamu, lalu pantau RSVP secara langsung.</p>
                </a>
            </div>
        </section>
    @endif

    <!-- 4 Focused Key Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-[#E7E2DA]">
            <p class="text-xs font-medium text-[#6B635B]">Undangan Tayang</p>
            <p class="mt-2 text-2xl font-bold text-[#1F1B18]">{{ $stats['published_invitations'] }}</p>
            <p class="mt-1 text-xs text-[#6B635B]">Dari {{ $stats['total_invitations'] }} total ({{ $stats['draft_invitations'] }} draf)</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-[#E7E2DA]">
            <p class="text-xs font-medium text-[#6B635B]">Total RSVP Masuk</p>
            <p class="mt-2 text-2xl font-bold text-[#1F1B18]">{{ $stats['total_guests'] }}</p>
            <p class="mt-1 text-xs text-[#6B635B]">Akumulasi semua undangan</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-[#E7E2DA]">
            <p class="text-xs font-medium text-[#6B635B]">Konfirmasi Hadir</p>
            <p class="mt-2 text-2xl font-bold text-[#3F6A58]">{{ $stats['confirmed_guests'] }}</p>
            <p class="mt-1 text-xs text-[#6B635B]">{{ $chartData['confirmed'] }}% dari total respon</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-[#E7E2DA]">
            <p class="text-xs font-medium text-[#6B635B]">Sisa Kuota Undangan</p>
            <p class="mt-2 text-2xl font-bold text-[#1F1B18]">
                {{ ($currentPlan && $currentPlan->max_invitations >= 999) ? 'Unlimited' : $remainingQuota }}
            </p>
            <p class="mt-1 text-xs text-[#6B635B]">Paket {{ $currentPlan?->name ?? 'Free' }}</p>
        </div>
    </div>

    <!-- RSVP Breakdown & Recent Responses -->
    <div class="grid lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl p-6 border border-[#E7E2DA]">
            <h3 class="text-base font-semibold text-[#1F1B18]">Komposisi Konfirmasi Kehadiran Tamu</h3>
            <p class="text-xs text-[#6B635B] mt-0.5">Membantu memperkirakan porsi katering dan kesiapan tempat duduk.</p>

            @if($stats['total_guests'] > 0)
                <div class="mt-5 space-y-4">
                    <div>
                        <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                            <span class="font-medium text-[#1F1B18]">Hadir</span>
                            <span class="font-semibold text-[#3F6A58]">{{ $stats['confirmed_guests'] }} ({{ $chartData['confirmed'] }}%)</span>
                        </div>
                        <div class="h-2 bg-[#F7F6F3] rounded-full overflow-hidden">
                            <div class="h-full bg-[#3F6A58] rounded-full" style="width: {{ $chartData['confirmed'] }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                            <span class="font-medium text-[#1F1B18]">Masih Ragu</span>
                            <span class="font-semibold text-[#B4762C]">{{ $stats['pending_guests'] }} ({{ $chartData['pending'] }}%)</span>
                        </div>
                        <div class="h-2 bg-[#F7F6F3] rounded-full overflow-hidden">
                            <div class="h-full bg-[#B4762C] rounded-full" style="width: {{ $chartData['pending'] }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs sm:text-sm mb-1.5">
                            <span class="font-medium text-[#1F1B18]">Tidak Hadir</span>
                            <span class="font-semibold text-[#A63D40]">{{ $stats['declined_guests'] }} ({{ $chartData['declined'] }}%)</span>
                        </div>
                        <div class="h-2 bg-[#F7F6F3] rounded-full overflow-hidden">
                            <div class="h-full bg-[#A63D40] rounded-full" style="width: {{ $chartData['declined'] }}%"></div>
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-6 p-6 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-center">
                    <p class="text-sm font-medium text-[#1F1B18]">Belum ada konfirmasi RSVP masuk</p>
                    <p class="mt-1 text-xs text-[#6B635B]">Data kehadiran akan tampil di sini setelah undanganmu diterbitkan dan tamu mulai merespon.</p>
                </div>
            @endif
        </section>

        <section class="bg-white rounded-xl p-6 border border-[#E7E2DA]">
            <h3 class="text-base font-semibold text-[#1F1B18]">Konfirmasi Tamu Terbaru</h3>
            <p class="text-xs text-[#6B635B] mt-0.5">Lima respon RSVP dan doa restu terakhir yang masuk.</p>

            @if($recentRsvps->count() > 0)
                <div class="mt-5 divide-y divide-[#E7E2DA]">
                    @foreach($recentRsvps as $rsvp)
                        @php
                            $att = is_object($rsvp->attendance) ? $rsvp->attendance->value : (string) $rsvp->attendance;
                        @endphp
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#1F1B18] truncate">{{ $rsvp->name }}</p>
                                <p class="text-xs text-[#6B635B] truncate">{{ $rsvp->invitation->groom_name }} &amp; {{ $rsvp->invitation->bride_name }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                @if(in_array($att, ['confirmed', 'attending'], true))
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md">Hadir</span>
                                @elseif(in_array($att, ['declined', 'not_attending'], true))
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-semibold bg-[#A63D40]/10 text-[#A63D40] rounded-md">Tidak Hadir</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-semibold bg-[#B4762C]/15 text-[#8A5A1E] rounded-md">Masih Ragu</span>
                                @endif
                                <p class="text-[11px] text-[#6B635B] mt-0.5">{{ $rsvp->responded_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 p-6 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-center">
                    <p class="text-sm font-medium text-[#1F1B18]">Belum ada respon tamu</p>
                    <p class="mt-1 text-xs text-[#6B635B]">Bagikan tautan undanganmu via WhatsApp untuk mulai menerima konfirmasi dan doa.</p>
                </div>
            @endif
        </section>
    </div>

    <!-- Recent Invitations -->
    <section class="bg-white rounded-xl p-6 border border-[#E7E2DA]">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h3 class="text-base font-semibold text-[#1F1B18]">Undangan Terbaru</h3>
                <p class="text-xs text-[#6B635B] mt-0.5">Akses cepat menuju editor atau daftar buku tamu.</p>
            </div>
            <a href="{{ route('invitations.index') }}" class="text-xs sm:text-sm font-semibold text-[#9F4A54] hover:underline">
                Lihat Semua
            </a>
        </div>

        @if($recentInvitations->count() > 0)
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach($recentInvitations as $invitation)
                    <a href="{{ route('invitations.edit', $invitation) }}" class="p-4 rounded-xl bg-[#FAF8F5] border border-[#E7E2DA] hover:border-[#9F4A54] transition block space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-sm text-[#1F1B18] truncate">{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</p>
                            @if($invitation->is_published)
                                <span class="px-2 py-0.5 text-[11px] font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md shrink-0">Tayang</span>
                            @else
                                <span class="px-2 py-0.5 text-[11px] font-semibold bg-[#B4762C]/15 text-[#8A5A1E] rounded-md shrink-0">Draf</span>
                            @endif
                        </div>
                        <p class="text-xs text-[#6B635B]">{{ $invitation->event_date?->translatedFormat('d F Y') }}</p>
                        <p class="text-xs text-[#8C6D46] font-medium">{{ $invitation->template?->name ?? 'Tema Default' }}</p>
                    </a>
                @endforeach
            </div>
        @else
            <div class="p-6 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-center">
                <p class="text-sm text-[#6B635B]">Belum ada undangan yang dibuat. Mulai dari mengisi nama mempelai dan jadwal acara, kamu selalu bisa mengubahnya nanti.</p>
                <a href="{{ route('invitations.create') }}" class="mt-3 inline-flex items-center justify-center min-h-[42px] px-4 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition">
                    Buat Undangan Pertama
                </a>
            </div>
        @endif
    </section>
</div>
@endsection
