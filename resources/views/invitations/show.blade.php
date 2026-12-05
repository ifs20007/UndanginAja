@extends('layouts.dashboard')

@section('title', 'Pratinjau Undangan')

@section('actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('invitations.edit', $invitation) }}" class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-xs sm:text-sm font-semibold text-[#1F1B18]">
            Edit Undangan
        </a>
        <a href="{{ $invitation->public_url }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold">
            Buka Tab Baru
        </a>
    </div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto grid lg:grid-cols-12 gap-8 items-start">
    <!-- Live Interactive Phone Preview of the Actual Chosen Theme -->
    <div class="lg:col-span-7 flex justify-center">
        <div class="w-full max-w-[420px] rounded-[28px] bg-[#1F1B18] p-2.5 border border-[#E7E2DA] shadow-lg">
            <div class="rounded-[22px] overflow-hidden bg-white">
                <iframe
                    src="{{ route('public.invitation', $invitation->slug) }}"
                    title="Pratinjau langsung undangan {{ $invitation->groom_name }} dan {{ $invitation->bride_name }}"
                    class="w-full h-[680px] border-0"
                ></iframe>
            </div>
        </div>
    </div>

    <!-- Right Control & Status Sidebar -->
    <aside class="lg:col-span-5 space-y-5">
        <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Status Undangan</p>
                @if($invitation->is_published)
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-[#3F6A58]/10 text-[#3F6A58]">Tayang</span>
                @else
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-[#B4762C]/15 text-[#8A5A1E]">Masih Draf</span>
                @endif
            </div>

            <div>
                <h2 class="text-xl font-semibold text-[#1F1B18]">{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</h2>
                <p class="text-xs text-[#6B635B] mt-1">
                    Tema aktif: <strong class="text-[#1F1B18]">{{ $invitation->template?->name ?? 'Tema Default' }}</strong>
                </p>
            </div>

            <div class="pt-3 border-t border-[#E7E2DA] space-y-2.5" x-data="{ copied: false }">
                <label for="preview_public_url" class="block text-xs font-semibold text-[#1F1B18]">Tautan Publik</label>
                <div class="flex items-center gap-2">
                    <input id="preview_public_url" type="text" readonly value="{{ $invitation->public_url }}" class="flex-1 min-h-[40px] px-3 py-2 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#1F1B18]">
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText('{{ $invitation->public_url }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="min-h-[40px] px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#E7E2DA] transition"
                        :class="copied ? 'bg-[#3F6A58] text-white border-[#3F6A58]' : 'bg-white text-[#1F1B18] hover:bg-[#FAF8F5]'"
                        x-text="copied ? 'Tersalin' : 'Salin'"
                    ></button>
                </div>
            </div>

            <form action="{{ route('invitations.togglePublish', $invitation) }}" method="POST" class="pt-2">
                @csrf
                <button
                    type="submit"
                    class="w-full min-h-[44px] px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition {{ $invitation->is_published ? 'border border-[#E7E2DA] bg-white text-[#1F1B18] hover:bg-[#FAF8F5]' : 'bg-[#3F6A58] hover:bg-[#325647] text-white' }}"
                >
                    {{ $invitation->is_published ? 'Ubah ke Draf' : 'Terbitkan Undangan' }}
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 space-y-4">
            <h3 class="text-sm font-semibold text-[#1F1B18]">Ringkasan RSVP</h3>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="p-3 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                    <p class="text-lg font-bold text-[#1F1B18]">{{ $invitation->guests->count() }}</p>
                    <p class="text-[11px] text-[#6B635B]">Total</p>
                </div>
                <div class="p-3 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                    <p class="text-lg font-bold text-[#3F6A58]">{{ $invitation->guests()->confirmed()->count() }}</p>
                    <p class="text-[11px] text-[#6B635B]">Hadir</p>
                </div>
                <div class="p-3 rounded-lg bg-[#FAF8F5] border border-[#E7E2DA]">
                    <p class="text-lg font-bold text-[#A63D40]">{{ $invitation->guests()->declined()->count() }}</p>
                    <p class="text-[11px] text-[#6B635B]">Tidak</p>
                </div>
            </div>
            <a href="{{ route('guests.index', $invitation) }}" class="block text-center text-xs font-semibold text-[#9F4A54] hover:underline">
                Kelola Buku Tamu &amp; Ekspor CSV
            </a>
        </div>
    </aside>
</div>
@endsection
