@extends('layouts.admin')

@section('title', 'Keuangan & Tagihan')
@section('breadcrumb', 'Keuangan')

@section('content')
    <!-- Ringkasan Keuangan -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-kostay-neutral text-white p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-primary">Pemasukan {{ $financeSummary['periodLabel'] }}</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums">Rp {{ number_format($financeSummary['totalIncome'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-[#9DB2B5]">{{ $financeSummary['progressPercent'] }}% dari target Rp {{ number_format($financeSummary['targetIncome'], 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-kostay-cardBorder p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Sudah Lunas</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-neutral tabular-nums">{{ $financeSummary['paidCount'] }} tagihan</p>
            <p class="mt-1 text-xs text-kostay-secondary font-medium">Pembayaran telah terverifikasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-kostay-cardBorder p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Belum Lunas / Terlambat</p>
            <p class="mt-2 text-2xl font-extrabold text-kostay-neutral tabular-nums">{{ $financeSummary['unpaidCount'] }} tagihan</p>
            <p class="mt-1 text-xs text-[#A8651E] font-medium">Memerlukan tindak lanjut penagihan</p>
        </div>
    </section>

    <!-- Daftar Seluruh Tagihan -->
    <section class="bg-white rounded-2xl border border-kostay-cardBorder overflow-hidden shadow-[0_1px_2px_rgba(13,25,27,0.03)]">
        <div class="px-5 py-4 border-b border-kostay-cardBorder flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base font-bold text-kostay-neutral">Daftar Tagihan Sewa</h1>
                <p class="text-xs text-kostay-muted mt-0.5">Monitoring status pembayaran tagihan sewa kamar Standar &amp; Eksklusif.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('admin.finance.index') }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === '' ? 'bg-kostay-neutral text-white border-kostay-neutral' : 'bg-white text-kostay-muted border-kostay-cardBorder hover:text-kostay-neutral' }}">
                    Semua
                </a>
                <a href="{{ route('admin.finance.index', ['status' => 'Terlambat']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === 'Terlambat' ? 'bg-kostay-neutral text-white border-kostay-neutral' : 'bg-white text-kostay-muted border-kostay-cardBorder hover:text-kostay-neutral' }}">
                    Terlambat
                </a>
                <a href="{{ route('admin.finance.index', ['status' => 'Belum Lunas']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === 'Belum Lunas' ? 'bg-kostay-neutral text-white border-kostay-neutral' : 'bg-white text-kostay-muted border-kostay-cardBorder hover:text-kostay-neutral' }}">
                    Belum Lunas
                </a>
                <a href="{{ route('admin.finance.index', ['status' => 'Lunas']) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold border {{ $statusFilter === 'Lunas' ? 'bg-kostay-neutral text-white border-kostay-neutral' : 'bg-white text-kostay-muted border-kostay-cardBorder hover:text-kostay-neutral' }}">
                    Lunas
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-kostay-canvas text-[11px] font-bold uppercase tracking-wider text-kostay-muted border-b border-kostay-cardBorder">
                    <tr>
                        <th class="px-5 py-3">Kode Tagihan</th>
                        <th class="px-5 py-3">Penghuni</th>
                        <th class="px-5 py-3">Kamar</th>
                        <th class="px-5 py-3">Jatuh Tempo</th>
                        <th class="px-5 py-3">Nominal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-kostay-cardBorder/70">
                    @forelse ($bills as $bill)
                        @php
                            $badgeClass = match ($bill['status']) {
                                'Lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Terlambat' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'Menunggu Verifikasi' => 'bg-kostay-secondary/12 text-[#2E5D61] border-kostay-secondary/30',
                                default => 'bg-kostay-tertiary/70 text-[#965819] border-kostay-primary/40',
                            };
                        @endphp
                        <tr class="hover:bg-kostay-canvas/60 transition-colors">
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-kostay-neutral">{{ $bill['invoice_code'] }}</td>
                            <td class="px-5 py-3.5 font-semibold text-kostay-neutral">{{ $bill['tenant_name'] }}</td>
                            <td class="px-5 py-3.5 text-xs text-kostay-muted">
                                Kamar {{ $bill['room_number'] }} &middot; {{ $bill['room_type'] }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-kostay-muted">{{ $bill['due_date_formatted'] }}</td>
                            <td class="px-5 py-3.5 font-bold text-kostay-neutral tabular-nums">Rp {{ number_format($bill['amount'], 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $bill['status'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($bill['is_database'] && $bill['status'] !== 'Lunas')
                                    <form action="{{ route('admin.finance.verify', $bill['id']) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral cursor-pointer transition-colors">
                                            Tandai Lunas
                                        </button>
                                    </form>
                                @elseif ($bill['status'] === 'Lunas')
                                    <span class="text-xs text-kostay-muted">Terverifikasi</span>
                                @else
                                    <span class="text-[11px] text-kostay-muted">Data Contoh</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-xs text-kostay-muted">
                                Tidak ada data tagihan pada filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
