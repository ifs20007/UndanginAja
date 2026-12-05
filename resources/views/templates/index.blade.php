@extends('layouts.dashboard')

@section('title', 'Katalog Tema')

@section('content')
<div
    class="space-y-6"
    x-data="{ showApplyModal: false, selectedTemplateId: '', selectedTemplateName: '' }"
    @keydown.escape.window="showApplyModal = false"
>
    <div>
        <h2 class="text-2xl font-semibold text-[#1F1B18]">Katalog Tema Undangan</h2>
        <p class="mt-1 text-sm text-[#6B635B]">Lihat pratinjau langsung sebelum menerapkan tema pada undanganmu.</p>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap items-center gap-2">
        <a
            href="{{ route('templates.index') }}"
            class="min-h-[40px] inline-flex items-center px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition {{ ! $currentCategory ? 'bg-[#9F4A54] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}"
        >
            Semua Tema
        </a>
        @foreach($categories as $slug => $name)
            <a
                href="{{ route('templates.index', ['category' => $slug]) }}"
                class="min-h-[40px] inline-flex items-center px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition {{ $currentCategory === $slug ? 'bg-[#9F4A54] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}"
            >
                {{ $name }}
            </a>
        @endforeach
    </div>

    <!-- Templates Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($templates as $template)
            @php
                $catVal = is_object($template->category) ? $template->category->value : (string) $template->category;
                $locked = $template->is_premium && ! $canUsePremium;
            @endphp
            <article class="bg-white rounded-xl border border-[#E7E2DA] overflow-hidden flex flex-col">
                <div class="aspect-[3/4] bg-[#FAF8F5] relative overflow-hidden border-b border-[#E7E2DA]">
                    <img
                        src="{{ $template->thumbnail }}"
                        alt="Pratinjau {{ $template->name }}"
                        width="600"
                        height="800"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    >
                    <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 border border-[#E7E2DA] text-[11px] font-semibold text-[#1F1B18] rounded-md capitalize">
                        {{ $catVal }}
                    </span>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="font-semibold text-[#1F1B18] text-sm">{{ $template->name }}</h3>
                        @if($template->is_premium)
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-[#FAF8F5] border border-[#E7E2DA] text-[#8C6D46] rounded-md shrink-0">Pro+</span>
                        @else
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md shrink-0">Gratis</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('templates.preview', $template->slug) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex-1 min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-[#E7E2DA] text-xs font-semibold text-[#1F1B18] hover:bg-[#FAF8F5] transition"
                        >
                            Pratinjau
                        </a>

                        @if($locked)
                            <a
                                href="{{ route('subscription.index') }}"
                                class="flex-1 min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#1F1B18] hover:bg-[#352F2A] text-white text-xs font-semibold transition"
                            >
                                Upgrade
                            </a>
                        @else
                            <button
                                type="button"
                                @click="showApplyModal = true; selectedTemplateId = '{{ $template->id }}'; selectedTemplateName = '{{ addslashes($template->name) }}'"
                                class="flex-1 min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition"
                            >
                                Gunakan
                            </button>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Apply Template Modal -->
    <div
        x-show="showApplyModal"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="apply-template-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1B18]/55"
        @click.self="showApplyModal = false"
    >
        <div class="bg-white rounded-xl border border-[#E7E2DA] shadow-lg max-w-md w-full p-6 space-y-4">
            <div>
                <h3 id="apply-template-title" class="text-lg font-semibold text-[#1F1B18]">Terapkan Tema</h3>
                <p class="text-xs text-[#6B635B] mt-1">
                    Pilih undangan yang ingin menggunakan tema <strong class="text-[#1F1B18]" x-text="selectedTemplateName"></strong>.
                </p>
            </div>

            <form action="{{ route('templates.apply') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="template_id" :value="selectedTemplateId">

                <div>
                    <label for="apply_invitation_id" class="block text-xs font-semibold text-[#1F1B18] mb-1.5">Pilih Undangan</label>
                    <select
                        id="apply_invitation_id"
                        name="invitation_id"
                        required
                        class="w-full min-h-[42px] px-3 py-2 text-sm bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg"
                    >
                        <option value="">Pilih undangan</option>
                        @foreach($userInvitations as $inv)
                            <option value="{{ $inv->id }}">{{ $inv->groom_name }} &amp; {{ $inv->bride_name }}</option>
                        @endforeach
                    </select>
                </div>

                @if($userInvitations->isEmpty())
                    <div class="p-3 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA] text-xs text-[#6B635B]">
                        Belum ada undangan. <a href="{{ route('invitations.create') }}" class="font-semibold text-[#9F4A54] underline">Buat undangan pertama</a> terlebih dahulu.
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button
                        type="button"
                        @click="showApplyModal = false"
                        class="min-h-[40px] px-4 py-2 rounded-lg border border-[#E7E2DA] text-xs font-semibold text-[#1F1B18] hover:bg-[#FAF8F5]"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        {{ $userInvitations->isEmpty() ? 'disabled' : '' }}
                        class="min-h-[40px] px-4 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold disabled:opacity-50"
                    >
                        Terapkan Tema
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(! $canUsePremium)
        <div class="p-6 rounded-xl bg-white border border-[#E7E2DA] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-semibold text-[#1F1B18]">Ingin menggunakan tema Ethereal Ivory &amp; koleksi premium lainnya?</h3>
                <p class="mt-1 text-xs sm:text-sm text-[#6B635B]">Aktifkan paket Pro atau Business untuk membuka seluruh tema, amplop digital, dan ekspor buku tamu CSV.</p>
            </div>
            <a
                href="{{ route('subscription.index') }}"
                class="min-h-[42px] inline-flex items-center justify-center px-5 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition shrink-0"
            >
                Lihat Paket &amp; Tagihan
            </a>
        </div>
    @endif
</div>
@endsection
