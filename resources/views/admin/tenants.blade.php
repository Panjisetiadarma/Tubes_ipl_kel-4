@extends('layouts.admin')

@section('title', 'Data Penghuni & Kamar')
@section('breadcrumb', 'Data Penghuni')

@section('content')
    <!-- Ringkasan Singkat Penghuni & Kamar -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Penghuni Aktif</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-tertiary tabular-nums">{{ $tenantSummary['activeCount'] }} orang</p>
            <p class="mt-1 text-xs text-kostay-subtext">{{ $tenantSummary['subtitle'] }}</p>
        </div>

        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Tipe Standar (20 Unit)</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-tertiary tabular-nums">{{ $roomSummary['standar']['occupied'] }} terisi</p>
            <p class="mt-1 text-xs text-kostay-subtext">{{ $roomSummary['standar']['available'] }} kosong &middot; {{ $roomSummary['standar']['unidentified'] }} status lain</p>
        </div>

        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Tipe Eksklusif (10 Unit)</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-tertiary tabular-nums">{{ $roomSummary['eksklusif']['occupied'] }} terisi</p>
            <p class="mt-1 text-xs text-kostay-subtext">{{ $roomSummary['eksklusif']['available'] }} kosong &middot; {{ $roomSummary['eksklusif']['unidentified'] }} status lain</p>
        </div>

        <div class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-4 sm:p-5 shadow-lg shadow-black/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight">Total Unit Properti</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-tertiary tabular-nums">{{ $roomSummary['total'] }} kamar</p>
            <p class="mt-1 text-xs text-kostay-subtext">{{ $roomSummary['available'] }} tersedia &middot; {{ $roomSummary['unidentified'] }} status lain</p>
        </div>
    </section>

    <!-- Daftar Penghuni Terdaftar & Kontrak -->
    <section class="bg-kostay-card rounded-2xl border border-kostay-cardBorder overflow-hidden shadow-lg shadow-black/20">
        <div class="px-5 py-4 border-b border-kostay-cardBorder flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base font-bold text-kostay-tertiary">Daftar Penghuni Kost</h1>
                <p class="text-xs text-kostay-subtext mt-0.5">Data akun penghuni dan kontrak sewa yang tercatat di sistem.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                {{ $tenantSummary['registeredTenantsCount'] }} Akun Penghuni
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-kostay-surface text-[11px] font-bold uppercase tracking-wider text-kostay-secondaryLight border-b border-kostay-cardBorder">
                    <tr>
                        <th class="px-5 py-3">Penghuni</th>
                        <th class="px-5 py-3">Kontak</th>
                        <th class="px-5 py-3">Kamar</th>
                        <th class="px-5 py-3">Periode Kontrak</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-kostay-cardBorder/80">
                    @forelse ($tenantSummary['registeredTenants'] as $tenant)
                        @php
                            $contract = $tenant->rentalContracts
                                ->sortByDesc(fn ($item) => sprintf('%d-%s', $item->status === 'Aktif' ? 1 : 0, $item->start_date?->format('Y-m-d') ?? '0000-00-00'))
                                ->first();
                        @endphp
                        <tr class="hover:bg-kostay-cardHover/60 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-kostay-tertiary">{{ $tenant->name }}</p>
                                <p class="text-xs text-kostay-subtext">{{ $tenant->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-white font-medium">{{ $tenant->phone_number }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                @if ($contract?->room)
                                    <span class="font-semibold text-kostay-tertiary">Kamar {{ $contract->room->room_number }}</span>
                                    <span class="block text-kostay-subtext">{{ $contract->room->room_type }}</span>
                                @else
                                    <span class="text-kostay-subtext">Belum ditetapkan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-kostay-subtext">
                                @if ($contract)
                                    {{ $contract->start_date->locale('id')->translatedFormat('j M Y') }} &ndash; {{ $contract->end_date->locale('id')->translatedFormat('j M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($contract && $contract->status === 'Aktif')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-kostay-secondary/20 text-kostay-secondaryLight border border-kostay-secondary/40">
                                        <span class="w-1.5 h-1.5 rounded-full bg-kostay-secondaryLight"></span>
                                        Aktif
                                    </span>
                                @elseif ($contract)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-kostay-surface text-kostay-subtext border border-kostay-cardBorder">
                                        {{ $contract->status }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-kostay-primary/15 text-kostay-primary border border-kostay-primary/30">
                                        Belum Berkamar
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-kostay-subtext">
                                Belum ada data akun penghuni pada database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Peta Status Kamar (30 Unit) -->
    @if ($roomSummary['rooms']->isNotEmpty())
        <section class="bg-kostay-card rounded-2xl border border-kostay-cardBorder p-5 sm:p-6 shadow-lg shadow-black/20">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-kostay-tertiary">Status Unit Kamar (A01&ndash;A20 &amp; B01&ndash;B10)</h2>
                    <p class="text-xs text-kostay-subtext mt-0.5">Rekapitulasi ketersediaan 30 unit kamar sesuai database koStay.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-kostay-subtext">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-kostay-secondaryLight"></span> Tersedia ({{ $roomSummary['available'] }})</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-kostay-secondary"></span> Terisi ({{ $roomSummary['occupied'] }})</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-kostay-primary"></span> Perbaikan / Lainnya ({{ $roomSummary['unidentified'] }})</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-10 gap-2.5">
                @foreach ($roomSummary['rooms'] as $room)
                    @php
                        $chipClass = match ($room->status) {
                            'Tersedia' => 'bg-kostay-surface border-kostay-cardBorder text-kostay-secondaryLight',
                            'Terisi' => 'bg-kostay-secondary/20 border-kostay-secondary/40 text-kostay-tertiary',
                            default => 'bg-kostay-primary/15 border-kostay-primary/35 text-kostay-primary',
                        };
                    @endphp
                    <div class="p-2.5 rounded-xl border text-center {{ $chipClass }}">
                        <p class="text-xs font-extrabold">{{ $room->room_number }}</p>
                        <p class="text-[10px] font-medium opacity-80">{{ $room->room_type }}</p>
                        <p class="text-[10px] font-bold mt-1">{{ $room->status }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
