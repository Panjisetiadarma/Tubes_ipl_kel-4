@extends('layouts.admin')

@section('title', 'Manajemen Keluhan')
@section('breadcrumb', 'Keluhan')

@section('content')
    <!-- Ringkasan Status Keluhan -->
    <section class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Total Keluhan</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-tertiary tabular-nums">{{ $complaintSummary['total'] }}</p>
        </div>
        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Menunggu</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-primary tabular-nums">{{ $complaintSummary['waiting'] }}</p>
        </div>
        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Sedang Ditangani</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-secondaryLight tabular-nums">{{ $complaintSummary['inProgress'] }}</p>
        </div>
        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Selesai</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-300 tabular-nums">{{ $complaintSummary['resolved'] }}</p>
        </div>
    </section>

    <!-- Daftar Keluhan -->
    <section class="bg-kostay-card rounded-2xl border border-kostay-cardBorder overflow-hidden shadow-lg shadow-black/20">
        <div class="px-5 py-4 border-b border-kostay-cardBorder flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base font-bold text-kostay-tertiary">Daftar Tiket Keluhan Penghuni</h1>
                <p class="text-xs text-kostay-subtext mt-0.5">Tindak lanjuti laporan kendala fasilitas kamar kost.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('admin.complaints.index') }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === '' ? 'bg-kostay-primary text-kostay-neutral border-kostay-primary' : 'bg-kostay-surface text-kostay-subtext border-kostay-cardBorder hover:text-kostay-tertiary' }}">
                    Semua
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'Diajukan']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ in_array($statusFilter, ['Diajukan', 'Menunggu'], true) ? 'bg-kostay-primary text-kostay-neutral border-kostay-primary' : 'bg-kostay-surface text-kostay-subtext border-kostay-cardBorder hover:text-kostay-tertiary' }}">
                    Menunggu
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'Diproses']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === 'Diproses' ? 'bg-kostay-primary text-kostay-neutral border-kostay-primary' : 'bg-kostay-surface text-kostay-subtext border-kostay-cardBorder hover:text-kostay-tertiary' }}">
                    Diproses
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'Selesai']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === 'Selesai' ? 'bg-kostay-primary text-kostay-neutral border-kostay-primary' : 'bg-kostay-surface text-kostay-subtext border-kostay-cardBorder hover:text-kostay-tertiary' }}">
                    Selesai
                </a>
            </div>
        </div>

        <div class="divide-y divide-kostay-cardBorder/80">
            @forelse ($complaints as $complaint)
                @php
                    $badgeClass = match ($complaint['raw_status']) {
                        'Selesai' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                        'Diproses' => 'bg-kostay-secondary/15 text-kostay-secondaryLight border-kostay-secondary/35',
                        default => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                    };
                @endphp
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-kostay-cardHover/50 transition-colors">
                    <div class="space-y-1 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                {{ $complaint['status'] }}
                            </span>
                            <span class="text-xs font-semibold text-kostay-subtext">
                                Kamar {{ $complaint['room_number'] }} ({{ $complaint['room_type'] }}) &middot; {{ $complaint['date_formatted'] }}
                            </span>
                        </div>
                        <h2 class="text-sm font-bold text-kostay-tertiary">{{ $complaint['title'] }}</h2>
                        <p class="text-xs text-kostay-subtext leading-relaxed">{{ $complaint['description'] }}</p>
                        <p class="text-[11px] font-medium text-kostay-secondaryLight">Pelapor: {{ $complaint['tenant_name'] }}</p>
                    </div>

                    <div class="shrink-0">
                        @if ($complaint['is_database'])
                            <form action="{{ route('admin.complaints.updateStatus', $complaint['id']) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="px-3 py-1.5 rounded-lg bg-kostay-neutral border border-kostay-cardBorder text-xs font-semibold text-white focus:outline-none focus:border-kostay-primary">
                                    <option value="Diajukan" @selected($complaint['raw_status'] === 'Diajukan')>Menunggu</option>
                                    <option value="Diproses" @selected($complaint['raw_status'] === 'Diproses')>Diproses</option>
                                    <option value="Selesai" @selected($complaint['raw_status'] === 'Selesai')>Selesai</option>
                                </select>
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral cursor-pointer transition-colors">
                                    Simpan
                                </button>
                            </form>
                        @else
                            <span class="text-[11px] font-medium text-kostay-subtext px-3 py-1.5 rounded-lg bg-kostay-surface border border-kostay-cardBorder">
                                Data Contoh
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-kostay-subtext">
                    Tidak ada keluhan pada kategori ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection
