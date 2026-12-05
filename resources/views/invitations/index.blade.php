@extends('layouts.dashboard')

@section('title', 'Undangan Saya')

@section('actions')
    @php
        $user = auth()->user();
        $canCreate = $user->canCreateInvitation();
    @endphp

    @if($canCreate)
        <a href="{{ route('invitations.create') }}" class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs sm:text-sm font-semibold rounded-lg transition">
            <span>Buat Undangan</span>
        </a>
    @else
        <a href="{{ route('subscription.index') }}" class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 bg-[#FAF8F5] border border-[#8C6D46] text-[#1F1B18] text-xs sm:text-sm font-semibold rounded-lg hover:bg-[#F7F6F3] transition">
            <span>Upgrade Kuota</span>
        </a>
    @endif
@endsection

@section('content')
@php
    $user = auth()->user();
    $currentPlan = $user->current_plan;
    $canCreate = $user->canCreateInvitation();
@endphp

<div
    class="space-y-6"
    x-data="{ deleteModalOpen: false, deleteActionUrl: '', deleteItemName: '' }"
    @keydown.escape.window="deleteModalOpen = false"
>
    <!-- Quota & Search Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-[#6B635B]">
            @if($currentPlan)
                Kuota terpakai: <strong class="text-[#1F1B18]">{{ $user->invitations()->count() }}</strong> dari
                <strong class="text-[#1F1B18]">{{ $currentPlan->max_invitations >= 999 ? 'Unlimited' : $currentPlan->max_invitations }}</strong>
                <span class="ml-1.5 px-2 py-0.5 text-xs font-semibold rounded-md bg-white border border-[#E7E2DA] text-[#1F1B18]">Paket {{ $currentPlan->name }}</span>
            @endif
        </p>

        <form action="{{ route('invitations.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <input
                type="text"
                name="search"
                value="{{ $currentSearch }}"
                aria-label="Cari nama pengantin"
                placeholder="Cari nama pengantin..."
                class="min-h-[40px] px-3.5 py-2 text-sm bg-white border border-[#E7E2DA] rounded-lg w-full sm:w-56"
            >
            <select
                name="status"
                aria-label="Filter status publikasi"
                onchange="this.form.submit()"
                class="min-h-[40px] px-3 py-2 text-sm bg-white border border-[#E7E2DA] rounded-lg"
            >
                <option value="">Semua Status</option>
                <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Tayang</option>
                <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draf</option>
            </select>
            @if($currentSearch || $currentStatus)
                <a href="{{ route('invitations.index') }}" class="min-h-[40px] inline-flex items-center px-3 text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18]">Reset</a>
            @endif
        </form>
    </div>

    @if($invitations->count() > 0)
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($invitations as $invitation)
                <article class="bg-white rounded-xl border border-[#E7E2DA] overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] bg-[#FAF8F5] relative overflow-hidden border-b border-[#E7E2DA]">
                        @if($invitation->template && $invitation->template->thumbnail)
                            <img
                                src="{{ $invitation->template->thumbnail }}"
                                alt="{{ $invitation->template->name }}"
                                width="600"
                                height="375"
                                loading="lazy"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-[#6B635B]">Tema Default</div>
                        @endif

                        <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-semibold rounded-md {{ $invitation->is_published ? 'bg-[#3F6A58] text-white' : 'bg-white border border-[#E7E2DA] text-[#1F1B18]' }}">
                            {{ $invitation->is_published ? 'Tayang' : 'Draf' }}
                        </span>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-[#1F1B18] text-base truncate">{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</h3>
                            <p class="text-xs text-[#6B635B] mt-1">{{ $invitation->event_date?->translatedFormat('d F Y') }}</p>
                            <p class="text-xs text-[#8C6D46] mt-0.5">{{ $invitation->template?->name ?? 'Tema Default' }}</p>
                        </div>

                        <div class="space-y-2.5">
                            @if($invitation->is_published)
                                <div class="flex items-center gap-2" x-data="{ copied: false }">
                                    <input
                                        type="text"
                                        value="{{ $invitation->public_url }}"
                                        readonly
                                        aria-label="Tautan publik"
                                        class="flex-1 min-h-[36px] px-2.5 py-1 text-xs bg-[#FAF8F5] border border-[#E7E2DA] rounded-lg text-[#6B635B] truncate"
                                    >
                                    <button
                                        type="button"
                                        @click="navigator.clipboard?.writeText('{{ $invitation->public_url }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                        class="min-h-[36px] px-3 py-1 text-xs font-semibold rounded-lg border border-[#E7E2DA] transition"
                                        :class="copied ? 'bg-[#3F6A58] text-white border-[#3F6A58]' : 'bg-white text-[#1F1B18] hover:bg-[#FAF8F5]'"
                                        x-text="copied ? 'Tersalin' : 'Salin'"
                                    ></button>
                                </div>
                            @endif

                            <div class="pt-2 border-t border-[#E7E2DA] flex flex-wrap items-center gap-2">
                                <a href="{{ route('invitations.edit', $invitation) }}" class="flex-1 min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#9F4A54] hover:bg-[#853B44] text-white text-xs font-semibold transition">
                                    Kelola
                                </a>
                                <a href="{{ route('guests.index', $invitation) }}" class="min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-[#1F1B18] text-xs font-semibold transition">
                                    Tamu
                                </a>
                                <a href="{{ route('public.invitation', $invitation->slug) }}" target="_blank" rel="noopener noreferrer" class="min-h-[38px] inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-[#E7E2DA] bg-white hover:bg-[#FAF8F5] text-[#1F1B18] text-xs font-semibold transition">
                                    Buka
                                </a>
                                <button
                                    type="button"
                                    @click="deleteModalOpen = true; deleteActionUrl = '{{ route('invitations.destroy', $invitation) }}'; deleteItemName = '{{ addslashes($invitation->groom_name.' & '.$invitation->bride_name) }}'"
                                    aria-label="Hapus undangan {{ $invitation->groom_name }} dan {{ $invitation->bride_name }}"
                                    class="min-h-[38px] px-2.5 py-1.5 rounded-lg border border-[#E7E2DA] text-[#A63D40] hover:bg-[#FAF8F5] text-xs font-semibold transition"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $invitations->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl border border-[#E7E2DA] p-10 text-center max-w-lg mx-auto space-y-3">
            <h3 class="text-lg font-semibold text-[#1F1B18]">Belum ada undangan yang dibuat</h3>
            <p class="text-sm text-[#6B635B]">
                Mulai dari mengisi nama mempelai dan jadwal acara, kamu selalu bisa mengubahnya nanti.
            </p>
            @if($canCreate)
                <div class="pt-2">
                    <a href="{{ route('invitations.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#9F4A54] hover:bg-[#853B44] text-white font-semibold text-sm rounded-lg transition">
                        Buat Undangan Pertama
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    <div
        x-show="deleteModalOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1B18]/55"
        @click.self="deleteModalOpen = false"
    >
        <div class="bg-white rounded-xl border border-[#E7E2DA] shadow-lg max-w-md w-full p-6 space-y-4">
            <h3 id="modal-title" class="text-lg font-semibold text-[#1F1B18]">Hapus undangan ini?</h3>
            <p class="text-sm text-[#6B635B] leading-relaxed">
                Undangan <strong class="text-[#1F1B18]" x-text="deleteItemName"></strong> tidak akan bisa dibuka lagi oleh publik dan daftar RSVP di dalamnya ikut terarsipkan.
            </p>
            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" @click="deleteModalOpen = false" class="min-h-[40px] px-4 py-2 text-xs font-semibold text-[#1F1B18] border border-[#E7E2DA] rounded-lg hover:bg-[#FAF8F5]">
                    Batal
                </button>
                <form :action="deleteActionUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="min-h-[40px] px-4 py-2 text-xs font-semibold text-white bg-[#A63D40] hover:bg-[#8E3336] rounded-lg">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
