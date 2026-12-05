@extends('layouts.dashboard')

@section('title', 'Paket & Tagihan')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    @if(request('status') === 'success')
        <div role="status" class="p-4 bg-white border border-[#3F6A58]/45 rounded-xl flex items-start gap-3 text-sm text-[#1F1B18]">
            <span class="w-2 h-2 rounded-full bg-[#3F6A58] mt-2 shrink-0" aria-hidden="true"></span>
            <p><strong class="font-semibold">Pembayaran berhasil.</strong> Paket langgananmu sudah aktif selama 30 hari.</p>
        </div>
    @endif

    @if(request('status') === 'pending')
        <div role="status" class="p-4 bg-white border border-[#B4762C]/45 rounded-xl flex items-start gap-3 text-sm text-[#1F1B18]">
            <span class="w-2 h-2 rounded-full bg-[#B4762C] mt-2 shrink-0" aria-hidden="true"></span>
            <p><strong class="font-semibold">Pembayaran sedang diproses.</strong> Menunggu konfirmasi otomatis dari Midtrans.</p>
        </div>
    @endif

    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Langganan</p>
        <h2 class="mt-1 text-2xl font-semibold text-[#1F1B18]">Paket &amp; Tagihan</h2>
        <p class="mt-1 text-sm text-[#6B635B]">Pilih paket sesuai kebutuhan acara pernikahanmu atau operasional klien WO. Masa aktif berlaku 30 hari per aktivasi.</p>
    </div>

    @if($hasActiveSubscription && $currentPlan)
        <div class="p-5 bg-white border border-[#3F6A58]/45 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#3F6A58]">Langganan Aktif</p>
                <h3 class="text-base font-semibold text-[#1F1B18]">Paket {{ $currentPlan->name }}</h3>
                <p class="text-xs text-[#6B635B]">
                    Berlaku hingga <strong class="text-[#1F1B18]">{{ auth()->user()->subscription_expires_at?->translatedFormat('d F Y') }}</strong>
                    ({{ $currentPlan->max_invitations >= 999 ? 'kuota unlimited' : auth()->user()->remaining_invitations.' kuota undangan tersisa' }}).
                </p>
            </div>
        </div>
    @endif

    <div class="space-y-4">
        @foreach($plans as $plan)
            @php
                $isCurrent = $currentPlan && $currentPlan->id === $plan->id;
                $isFeatured = (bool) $plan->is_popular;
                $segmentLabel = match ($plan->slug) {
                    'free' => 'Uji Coba',
                    'pro' => 'Calon Pengantin (B2C)',
                    'business' => 'WO, Fotografer & Agensi (B2B)',
                    default => 'Paket',
                };
            @endphp
            <div class="rounded-xl border {{ $isFeatured ? 'border-[#9F4A54] bg-[#FAF8F5]' : 'border-[#E7E2DA] bg-white' }} p-6 grid lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-4 space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider {{ $isFeatured ? 'text-[#9F4A54]' : 'text-[#8C6D46]' }}">
                        {{ $segmentLabel }}
                    </p>
                    <h3 class="font-serif text-3xl font-semibold text-[#1F1B18]">{{ $plan->name }}</h3>
                    <div class="flex items-baseline gap-1.5">
                        @if($plan->price === 0)
                            <span class="text-2xl font-bold text-[#1F1B18]">Gratis</span>
                        @else
                            <span class="text-2xl font-bold text-[#1F1B18]">{{ $plan->formatted_price }}</span>
                            <span class="text-xs text-[#6B635B]">/ 30 hari</span>
                        @endif
                    </div>
                    <p class="text-xs text-[#6B635B]">
                        Maksimal {{ $plan->max_invitations >= 999 ? 'Unlimited (999)' : $plan->max_invitations }} undangan aktif.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <ul class="space-y-2">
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
                    @if($isCurrent)
                        <button type="button" disabled class="w-full lg:w-auto min-h-[42px] px-5 py-2 rounded-lg bg-[#E7E2DA]/60 text-[#6B635B] text-xs font-semibold">
                            Paket Saat Ini
                        </button>
                    @elseif($plan->price === 0)
                        <button type="button" disabled class="w-full lg:w-auto min-h-[42px] px-5 py-2 rounded-lg bg-[#E7E2DA]/60 text-[#6B635B] text-xs font-semibold">
                            Paket Bawaan
                        </button>
                    @else
                        <a
                            href="{{ route('subscription.checkout', $plan) }}"
                            class="inline-flex items-center justify-center w-full lg:w-auto min-h-[42px] px-5 py-2 rounded-lg text-xs font-semibold text-white transition {{ $isFeatured ? 'bg-[#9F4A54] hover:bg-[#853B44]' : 'bg-[#1F1B18] hover:bg-[#352F2A]' }}"
                        >
                            Upgrade ke {{ $plan->name }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="pt-6 border-t border-[#E7E2DA] grid sm:grid-cols-2 gap-4">
        <div class="p-5 bg-white rounded-xl border border-[#E7E2DA]">
            <h4 class="text-sm font-semibold text-[#1F1B18]">Metode pembayaran yang didukung</h4>
            <p class="mt-1.5 text-xs text-[#6B635B] leading-relaxed">
                QRIS (GoPay, OVO, ShopeePay, DANA), Virtual Account bank (BCA, Mandiri, BNI, BRI), dan kartu kredit melalui Midtrans.
            </p>
        </div>
        <div class="p-5 bg-white rounded-xl border border-[#E7E2DA]">
            <h4 class="text-sm font-semibold text-[#1F1B18]">Kapan paket aktif setelah membayar?</h4>
            <p class="mt-1.5 text-xs text-[#6B635B] leading-relaxed">
                Paket langsung aktif selama 30 hari segera setelah notifikasi settlement diterima dari Midtrans.
            </p>
        </div>
    </div>
</div>
@endsection
