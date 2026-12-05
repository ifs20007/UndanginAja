@extends('layouts.dashboard')

@section('title', 'Pratinjau Tema: ' . $template->name)

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{ showModal: false }" @keydown.escape.window="showModal = false">
    <a href="{{ route('templates.index') }}" class="inline-flex items-center text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18] transition">
        Kembali ke Katalog Tema
    </a>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <!-- Live Interactive Theme Frame -->
        <div class="lg:col-span-7 flex justify-center">
            <div class="w-full max-w-[420px] rounded-[28px] bg-[#1F1B18] p-2.5 border border-[#E7E2DA] shadow-lg">
                <div class="rounded-[22px] overflow-hidden bg-white">
                    <iframe
                        src="{{ route('templates.preview', $template->slug) }}"
                        title="Pratinjau langsung tema {{ $template->name }}"
                        class="w-full h-[680px] border-0"
                    ></iframe>
                </div>
            </div>
        </div>

        <!-- Theme Details Sidebar -->
        <aside class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-5">
                <div>
                    @php
                        $catVal = is_object($template->category) ? $template->category->value : (string) $template->category;
                    @endphp
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46] capitalize">{{ $catVal }}</p>
                    <h2 class="mt-1 font-serif text-3xl font-semibold text-[#1F1B18]">{{ $template->name }}</h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">
                        Pratinjau di samping menampilkan tata letak dan palet asli tema saat dibuka oleh tamu undangan.
                    </p>
                </div>

                <div class="pt-3 border-t border-[#E7E2DA] flex items-center justify-between text-sm">
                    <span class="text-[#6B635B]">Akses Paket</span>
                    @if($template->is_premium)
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-[#FAF8F5] border border-[#E7E2DA] text-[#8C6D46]">Pro &amp; Business</span>
                    @else
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-[#3F6A58]/10 text-[#3F6A58]">Gratis</span>
                    @endif
                </div>

                <div class="space-y-2.5 pt-2">
                    <a
                        href="{{ route('templates.preview', $template->slug) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block w-full min-h-[44px] leading-[44px] text-center rounded-lg border border-[#E7E2DA] bg-[#FAF8F5] hover:bg-[#F7F6F3] text-xs sm:text-sm font-semibold text-[#1F1B18] transition"
                    >
                        Buka Pratinjau Layar Penuh
                    </a>

                    @if($template->is_premium && ! $canUsePremium)
                        <a
                            href="{{ route('subscription.index') }}"
                            class="block w-full min-h-[44px] leading-[44px] text-center rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold transition"
                        >
                            Upgrade untuk Gunakan Tema Ini
                        </a>
                    @else
                        <button
                            type="button"
                            @click="showModal = true"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold transition"
                        >
                            Terapkan ke Undangan
                        </button>
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <!-- Apply Modal -->
    <div
        x-show="showModal"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="apply-single-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1B18]/55"
        @click.self="showModal = false"
    >
        <div class="bg-white rounded-xl border border-[#E7E2DA] shadow-lg max-w-md w-full p-6 space-y-4">
            <h3 id="apply-single-title" class="text-lg font-semibold text-[#1F1B18]">Pilih Undangan</h3>
            <p class="text-xs text-[#6B635B]">Pilih undangan yang ingin menggunakan tema <strong>{{ $template->name }}</strong>.</p>

            <form action="{{ route('templates.apply') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="template_id" value="{{ $template->id }}">

                <select name="invitation_id" required class="w-full min-h-[42px] px-3 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg">
                    <option value="">Pilih undangan</option>
                    @foreach(auth()->user()->invitations as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->groom_name }} &amp; {{ $inv->bride_name }}</option>
                    @endforeach
                </select>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" @click="showModal = false" class="min-h-[40px] px-4 py-2 rounded-lg border border-[#E7E2DA] text-xs font-semibold text-[#1F1B18]">Batal</button>
                    <button type="submit" class="min-h-[40px] px-4 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold">Terapkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
