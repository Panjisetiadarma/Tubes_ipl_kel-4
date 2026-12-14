@extends('layouts.tenant')

@section('title', 'Keluhan Fasilitas')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Keluhan &amp; Perbaikan Fasilitas</h1>
            <p class="text-xs text-kostay-subtext mt-1">Laporkan kendala fasilitas kamar Anda dan pantau status penanganannya secara langsung.</p>
        </div>

        @if ($room)
            <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-kostay-card border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary">
                <span class="w-2 h-2 rounded-full bg-kostay-primary"></span>
                Kamar {{ $room->room_number }} &middot; {{ $room->room_type }}
            </span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Form Pengajuan Keluhan -->
        <section class="lg:col-span-5 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-6 shadow-lg shadow-black/20">
            <h2 class="text-base font-bold text-white">Buat Tiket Keluhan Baru</h2>
            <p class="text-xs text-kostay-subtext mt-0.5">Sertakan deskripsi jelas dan foto kondisi jika diperlukan.</p>

            @if ($activeContract)
                <form action="{{ route('tenant.complaints.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="title" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Judul Keluhan</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: AC kurang dingin / kran kamar mandi bocor"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/50 focus:outline-none focus:border-kostay-primary"
                        >
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Detail Kendala</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            required
                            placeholder="Jelaskan kronologi atau bagian fasilitas yang mengalami kerusakan..."
                            class="w-full px-3.5 py-2.5 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/50 focus:outline-none focus:border-kostay-primary"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="photo" class="block text-xs font-semibold text-kostay-tertiary mb-1.5">Foto Kondisi (Opsional, JPG/PNG maks. 4MB)</label>
                        <input
                            id="photo"
                            name="photo"
                            type="file"
                            accept=".jpg,.jpeg,.png"
                            class="w-full text-xs text-kostay-subtext file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-kostay-surface file:text-kostay-primary hover:file:bg-kostay-cardHover border border-kostay-cardBorder rounded-xl bg-kostay-neutral p-1.5 cursor-pointer"
                        >
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer">
                        Kirim Tiket Keluhan
                    </button>
                </form>
            @else
                <div class="mt-5 p-4 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext">
                    Anda harus memiliki kontrak sewa kamar aktif terlebih dahulu untuk mengajukan tiket keluhan.
                </div>
            @endif
        </section>

        <!-- Right Column: Riwayat Keluhan -->
        <section class="lg:col-span-7 space-y-4">
            @forelse ($complaints as $complaint)
                @php
                    $statusClasses = match ($complaint->status) {
                        'Diajukan' => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                        'Diproses' => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                        default => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                    };
                @endphp

                <article class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-white">{{ $complaint->title }}</h3>
                            <p class="text-xs text-kostay-subtext mt-0.5">
                                Kamar {{ $complaint->room?->room_number ?? '-' }} &middot; Diajukan {{ $complaint->created_at->locale('id')->translatedFormat('j M Y, H:i') }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClasses }} shrink-0">
                            {{ $complaint->status }}
                        </span>
                    </div>

                    <p class="text-sm text-kostay-subtext leading-relaxed">{{ $complaint->description }}</p>

                    @if ($complaint->photo_path)
                        <div class="pt-2">
                            @if (str_ends_with(strtolower($complaint->photo_path), '.pdf'))
                                <a
                                    href="{{ asset('storage/' . $complaint->photo_path) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-kostay-surface border border-kostay-cardBorder hover:border-kostay-primary text-xs font-semibold text-kostay-tertiary transition-colors"
                                >
                                    <svg class="w-4 h-4 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Lihat Lampiran Bukti (PDF)</span>
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $complaint->photo_path) }}" target="_blank" class="inline-block">
                                    <img
                                        src="{{ asset('storage/' . $complaint->photo_path) }}"
                                        alt="Lampiran keluhan {{ $complaint->title }}"
                                        class="h-28 w-44 object-cover rounded-xl border border-kostay-cardBorder hover:border-kostay-primary transition-colors"
                                    >
                                </a>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div class="bg-kostay-card border border-kostay-cardBorder rounded-2xl p-12 text-center space-y-2">
                    <p class="text-sm font-bold text-white">Belum ada tiket keluhan</p>
                    <p class="text-xs text-kostay-subtext">Jika ada fasilitas kamar yang bermasalah, silakan kirim laporan melalui formulir di samping.</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
