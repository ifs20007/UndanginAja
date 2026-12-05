@extends('layouts.dashboard')

@section('title', 'Tamu & RSVP')

@section('actions')
    <a
        href="{{ route('guests.export', $invitation) }}"
        class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 bg-[#3F6A58] hover:bg-[#325647] text-white text-xs sm:text-sm font-semibold rounded-lg transition"
    >
        <span>Ekspor ke CSV</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('invitations.edit', $invitation) }}" class="text-xs font-semibold text-[#6B635B] hover:text-[#1F1B18] transition">
            Kembali ke Editor Undangan
        </a>
        <h2 class="mt-1 text-2xl font-semibold text-[#1F1B18]">Daftar Tamu &amp; Respon RSVP</h2>
        <p class="text-sm text-[#6B635B] mt-0.5">
            Undangan: <strong class="text-[#1F1B18]">{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</strong>
        </p>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('guests.index', ['invitation' => $invitation, 'attendance' => 'all']) }}" class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-lg transition {{ $currentAttendance === 'all' ? 'bg-[#9F4A54] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}">
                Semua ({{ $stats['total'] }})
            </a>
            <a href="{{ route('guests.index', ['invitation' => $invitation, 'attendance' => 'confirmed']) }}" class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-lg transition {{ $currentAttendance === 'confirmed' ? 'bg-[#3F6A58] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}">
                Hadir ({{ $stats['confirmed'] }})
            </a>
            <a href="{{ route('guests.index', ['invitation' => $invitation, 'attendance' => 'declined']) }}" class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-lg transition {{ $currentAttendance === 'declined' ? 'bg-[#A63D40] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}">
                Tidak Hadir ({{ $stats['declined'] }})
            </a>
            <a href="{{ route('guests.index', ['invitation' => $invitation, 'attendance' => 'pending']) }}" class="min-h-[38px] inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-lg transition {{ $currentAttendance === 'pending' ? 'bg-[#8C6D46] text-white' : 'bg-white text-[#1F1B18] border border-[#E7E2DA] hover:bg-[#FAF8F5]' }}">
                Masih Ragu ({{ $stats['pending'] }})
            </a>
        </div>

        <form action="{{ route('guests.index', $invitation) }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="attendance" value="{{ $currentAttendance }}">
            <input
                type="text"
                name="search"
                value="{{ $currentSearch }}"
                aria-label="Cari nama tamu"
                placeholder="Cari nama tamu..."
                class="min-h-[40px] px-3.5 py-2 text-sm bg-white border border-[#E7E2DA] rounded-lg w-full sm:w-56"
            >
            <button type="submit" class="min-h-[40px] px-4 py-2 bg-[#1F1B18] hover:bg-[#352F2A] text-white text-xs font-semibold rounded-lg transition">
                Cari
            </button>
        </form>
    </div>

    @if($guests->count() > 0)
        <div class="bg-white rounded-xl border border-[#E7E2DA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#FAF8F5] border-b border-[#E7E2DA] text-[#6B635B] font-semibold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-5 py-3.5">Nama Tamu</th>
                            <th class="px-5 py-3.5">WhatsApp</th>
                            <th class="px-5 py-3.5">Kehadiran</th>
                            <th class="px-5 py-3.5">Ucapan &amp; Doa</th>
                            <th class="px-5 py-3.5">Waktu RSVP</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E7E2DA]">
                        @foreach($guests as $guest)
                            @php
                                $attVal = is_object($guest->attendance) ? $guest->attendance->value : (string) $guest->attendance;
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]/70 transition">
                                <td class="px-5 py-3.5 font-semibold text-[#1F1B18]">{{ $guest->name }}</td>
                                <td class="px-5 py-3.5 text-[#6B635B]">{{ $guest->phone ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    @if(in_array($attVal, ['confirmed', 'attending'], true))
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-[#3F6A58]/10 text-[#3F6A58] rounded-md">Hadir</span>
                                    @elseif(in_array($attVal, ['declined', 'not_attending'], true))
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-[#A63D40]/10 text-[#A63D40] rounded-md">Tidak Hadir</span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-[#B4762C]/15 text-[#8A5A1E] rounded-md">Masih Ragu</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[#6B635B] max-w-xs truncate">{{ $guest->message ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs text-[#6B635B]">{{ $guest->responded_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Hapus data respon tamu ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-[#A63D40] hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($guests->hasPages())
                <div class="px-5 py-4 border-t border-[#E7E2DA]">
                    {{ $guests->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-xl border border-[#E7E2DA] p-10 text-center max-w-lg mx-auto space-y-2">
            <h3 class="text-base font-semibold text-[#1F1B18]">Belum ada respon tamu</h3>
            <p class="text-xs sm:text-sm text-[#6B635B]">
                Daftar tamu akan terisi otomatis saat undangan diterbitkan dan tamu mulai mengisi konfirmasi RSVP.
            </p>
        </div>
    @endif
</div>
@endsection
