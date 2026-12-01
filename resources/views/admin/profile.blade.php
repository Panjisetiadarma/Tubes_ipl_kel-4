@extends('layouts.admin')

@section('title', 'Profil Pemilik Kost')
@section('breadcrumb', 'Profil')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Ringkasan Profil & Properti -->
        <section class="lg:col-span-5 bg-kostay-card rounded-2xl border border-kostay-cardBorder p-6 shadow-lg shadow-black/20 space-y-5">
            @php
                $initials = collect(explode(' ', trim($owner->name)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                    ->implode('') ?: 'PK';
            @endphp

            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-kostay-primary to-kostay-secondary text-kostay-neutral flex items-center justify-center font-extrabold text-lg ring-2 ring-kostay-primary/40">
                    {{ $initials }}
                </div>
                <div>
                    <h1 class="text-lg font-bold text-kostay-tertiary">{{ $owner->name }}</h1>
                    <p class="text-xs font-semibold text-kostay-secondaryLight">Pemilik Kost</p>
                    <p class="text-xs text-kostay-subtext mt-0.5">{{ $owner->email }}</p>
                </div>
            </div>

            <div class="pt-4 border-t border-kostay-cardBorder space-y-3 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-kostay-subtext">Nama Properti</span>
                    <span class="font-semibold text-kostay-tertiary">Kost koStay</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-kostay-subtext">Kapasitas Unit</span>
                    <span class="font-semibold text-kostay-tertiary">{{ $roomSummary['total'] }} kamar ({{ $roomSummary['standar']['total'] }} Standar, {{ $roomSummary['eksklusif']['total'] }} Eksklusif)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-kostay-subtext">Tarif Sewa</span>
                    <span class="font-semibold text-kostay-primary">Rp1.550.000 &ndash; Rp2.000.000/bln</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-kostay-subtext">Nomor Telepon</span>
                    <span class="font-semibold text-kostay-tertiary">{{ $owner->phone_number }}</span>
                </div>
            </div>
        </section>

        <!-- Form Update Profil -->
        <section class="lg:col-span-7 bg-kostay-card rounded-2xl border border-kostay-cardBorder p-6 shadow-lg shadow-black/20">
            <h2 class="text-base font-bold text-kostay-tertiary">Pengaturan Akun Pemilik Kost</h2>
            <p class="text-xs text-kostay-subtext mt-0.5">Perbarui informasi kontak atau kata sandi akun Anda.</p>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $owner->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $owner->email) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary">
                    </div>

                    <div>
                        <label for="phone_number" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input id="phone_number" name="phone_number" type="text" value="{{ old('phone_number', $owner->phone_number) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary">
                    </div>
                </div>

                <div class="pt-3 border-t border-kostay-cardBorder grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Kata Sandi Baru (Opsional)</label>
                        <input id="password" name="password" type="password" placeholder="Kosongkan jika tidak diubah"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi baru"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder:text-kostay-subtext/60 focus:outline-none focus:border-kostay-primary">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 cursor-pointer transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
