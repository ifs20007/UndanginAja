@extends('layouts.dashboard')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <a href="{{ route('subscription.index') }}" class="inline-flex items-center text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18] transition">
        Kembali ke Paket &amp; Tagihan
    </a>

    <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-xl font-semibold text-[#1F1B18]">Ringkasan Pembayaran</h2>
            <p class="text-xs text-[#6B635B] mt-1">Pembayaran diproses melalui Midtrans Payment Gateway.</p>
        </div>

        <div class="p-5 bg-[#FAF8F5] rounded-xl border border-[#E7E2DA] space-y-3 text-sm">
            <div class="flex justify-between items-center text-[#6B635B]">
                <span>Paket Langganan</span>
                <span class="font-semibold text-[#1F1B18]">UndanginAja {{ $plan->name }}</span>
            </div>
            <div class="flex justify-between items-center text-[#6B635B]">
                <span>Masa Aktif</span>
                <span class="font-medium text-[#1F1B18]">30 Hari</span>
            </div>
            <div class="flex justify-between items-center text-[#6B635B]">
                <span>Kuota Undangan</span>
                <span class="font-medium text-[#1F1B18]">{{ $plan->max_invitations >= 999 ? 'Unlimited (999)' : $plan->max_invitations.' Undangan' }}</span>
            </div>
            <div class="pt-3 border-t border-[#E7E2DA] flex justify-between items-center">
                <span class="font-semibold text-[#1F1B18]">Total Tagihan</span>
                <span class="font-bold text-xl text-[#9F4A54]">{{ $plan->formatted_price }}</span>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3 text-xs">
            <div class="p-3.5 bg-[#FAF8F5] rounded-lg border border-[#E7E2DA]">
                <p class="text-[#6B635B]">Nama Akun</p>
                <p class="font-semibold text-[#1F1B18] mt-0.5">{{ $user->name }}</p>
            </div>
            <div class="p-3.5 bg-[#FAF8F5] rounded-lg border border-[#E7E2DA]">
                <p class="text-[#6B635B]">Email</p>
                <p class="font-semibold text-[#1F1B18] mt-0.5 truncate">{{ $user->email }}</p>
            </div>
        </div>

        <div id="checkout-error" class="hidden p-3.5 rounded-lg bg-white border border-[#A63D40]/45 text-xs text-[#A63D40]" role="alert"></div>

        <button
            type="button"
            id="pay-button"
            class="w-full min-h-[48px] py-3 px-5 bg-[#9F4A54] hover:bg-[#853B44] text-white font-semibold text-sm rounded-lg transition flex items-center justify-center gap-2 disabled:opacity-50"
        >
            <span id="button-text">Bayar Sekarang ({{ $plan->formatted_price }})</span>
        </button>
    </div>
</div>

@php
    $snapUrl = config('midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
<script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}" defer></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const payBtn = document.getElementById('pay-button');
        const btnText = document.getElementById('button-text');
        const errorBox = document.getElementById('checkout-error');

        function showError(msg) {
            errorBox.textContent = msg;
            errorBox.classList.remove('hidden');
        }

        function resetButton() {
            payBtn.disabled = false;
            btnText.textContent = 'Bayar Sekarang ({{ $plan->formatted_price }})';
        }

        payBtn.addEventListener('click', async function () {
            errorBox.classList.add('hidden');
            payBtn.disabled = true;
            btnText.textContent = 'Menghubungkan ke Midtrans...';

            try {
                const response = await fetch('{{ route("transactions.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ plan_id: {{ $plan->id }} })
                });

                const data = await response.json();

                if (!response.ok || data.error) {
                    showError(data.error || data.message || 'Gagal memproses transaksi.');
                    resetButton();
                    return;
                }

                if (window.snap) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function () {
                            window.location.href = '{{ route("subscription.index") }}?status=success';
                        },
                        onPending: function () {
                            window.location.href = '{{ route("subscription.index") }}?status=pending';
                        },
                        onError: function () {
                            showError('Pembayaran gagal atau dibatalkan.');
                            resetButton();
                        },
                        onClose: function () {
                            resetButton();
                        }
                    });
                } else {
                    showError('Midtrans Snap belum termuat. Periksa koneksi internet atau konfigurasi Client Key.');
                    resetButton();
                }
            } catch (error) {
                showError('Terjadi kendala koneksi saat memproses pesanan.');
                resetButton();
            }
        });
    });
</script>
@endsection
