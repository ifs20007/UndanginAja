@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-[#8C6D46]">Akun</p>
        <h2 class="mt-1 text-2xl font-semibold text-[#1F1B18]">Pengaturan Akun</h2>
        <p class="mt-1 text-sm text-[#6B635B]">Kelola informasi profil, kata sandi, dan keamanan akun UndanginAja milikmu.</p>
    </div>

    <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 sm:p-8">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="bg-white rounded-xl border border-[#E7E2DA] p-6 sm:p-8">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="bg-white rounded-xl border border-[#A63D40]/35 p-6 sm:p-8">
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
