<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class OwnerDashboardService
{
    /**
     * Bangun seluruh data ringkasan untuk halaman utama Dashboard Pemilik Kost.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $roomSummary = $this->getRoomSummary();
        $tenantSummary = $this->getTenantSummary();
        $financeSummary = $this->getFinanceSummary($roomSummary);
        $complaintSummary = $this->getComplaintSummary();

        return [
            'roomSummary' => $roomSummary,
            'tenantSummary' => $tenantSummary,
            'financeSummary' => $financeSummary,
            'complaintSummary' => $complaintSummary,
            'notifications' => $this->buildNotifications($financeSummary, $complaintSummary),
        ];
    }

    /**
     * Ambil ringkasan ketersediaan kamar berdasarkan database aktual,
     * dengan fallback konsisten sesuai data kamar koStay (30 unit).
     *
     * @return array<string, mixed>
     */
    public function getRoomSummary(): array
    {
        $rooms = Room::orderBy('room_number')->get();

        if ($rooms->isEmpty()) {
            return [
                'total' => 30,
                'occupied' => 7,
                'available' => 21,
                'unidentified' => 2,
                'occupancyRate' => 23,
                'standar' => [
                    'total' => 20,
                    'available' => 15,
                    'occupied' => 4,
                    'unidentified' => 1,
                ],
                'eksklusif' => [
                    'total' => 10,
                    'available' => 6,
                    'occupied' => 3,
                    'unidentified' => 1,
                ],
                'rooms' => collect(),
            ];
        }

        $standar = $rooms->where('room_type', 'Standar');
        $eksklusif = $rooms->where('room_type', 'Eksklusif');

        $total = $rooms->count();
        $occupied = $rooms->where('status', 'Terisi')->count();
        $available = $rooms->where('status', 'Tersedia')->count();
        $unidentified = $rooms->whereNotIn('status', ['Tersedia', 'Terisi'])->count();

        return [
            'total' => $total,
            'occupied' => $occupied,
            'available' => $available,
            'unidentified' => $unidentified,
            'occupancyRate' => $total > 0 ? (int) round(($occupied / $total) * 100) : 0,
            'standar' => [
                'total' => $standar->count(),
                'available' => $standar->where('status', 'Tersedia')->count(),
                'occupied' => $standar->where('status', 'Terisi')->count(),
                'unidentified' => $standar->whereNotIn('status', ['Tersedia', 'Terisi'])->count(),
            ],
            'eksklusif' => [
                'total' => $eksklusif->count(),
                'available' => $eksklusif->where('status', 'Tersedia')->count(),
                'occupied' => $eksklusif->where('status', 'Terisi')->count(),
                'unidentified' => $eksklusif->whereNotIn('status', ['Tersedia', 'Terisi'])->count(),
            ],
            'rooms' => $rooms,
        ];
    }

    /**
     * Hitung penghuni aktif berdasarkan data kontrak & pengguna aktual di database.
     * Tidak menyamakan secara otomatis dengan jumlah kamar terisi apabila data penghuni belum lengkap.
     *
     * @return array<string, mixed>
     */
    public function getTenantSummary(): array
    {
        $activeContracts = RentalContract::with(['user', 'room'])
            ->where('status', 'Aktif')
            ->orderByDesc('start_date')
            ->get();

        $activeTenantIds = $activeContracts->pluck('user_id')->unique()->filter();
        $registeredTenants = User::where('role', 'tenant')
            ->with(['rentalContracts.room'])
            ->orderBy('name')
            ->get();

        $activeTenantsCount = $activeTenantIds->count();
        $registeredTenantsCount = $registeredTenants->count();

        // Jika belum ada kontrak aktif sama sekali namun sudah ada akun penghuni, tampilkan informasi akun terdaftar.
        $displayCount = $activeTenantsCount > 0 ? $activeTenantsCount : $registeredTenantsCount;

        return [
            'activeCount' => $displayCount,
            'activeContractsCount' => $activeContracts->count(),
            'registeredTenantsCount' => $registeredTenantsCount,
            'activeContracts' => $activeContracts,
            'registeredTenants' => $registeredTenants,
            'subtitle' => $activeContracts->count() > 0
                ? "{$activeContracts->count()} kontrak aktif · {$registeredTenantsCount} akun terdaftar"
                : ($registeredTenantsCount > 0 ? 'Akun terdaftar belum terikat kontrak' : 'Belum ada data penghuni aktif'),
        ];
    }

    /**
     * Bangun ringkasan keuangan dan daftar tagihan belum lunas.
     * Menggunakan data database apabila sudah terisi lengkap, atau fallback realistis yang mudah diganti.
     *
     * @param  array<string, mixed>  $roomSummary
     * @return array<string, mixed>
     */
    public function getFinanceSummary(array $roomSummary): array
    {
        $allInvoices = Invoice::with(['contract.user', 'contract.room', 'payments'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->orderBy('due_date')
            ->get();

        // Jika database sudah memiliki data tagihan yang memadai (> 1 tagihan atau sudah ada yang lunas),
        // gunakan 100% data database aktual.
        $hasRichDatabaseFinance = $allInvoices->count() > 1 || $allInvoices->where('status', 'Lunas')->isNotEmpty();

        if ($hasRichDatabaseFinance) {
            $latestPeriod = $allInvoices->first();
            $periodInvoices = $latestPeriod
                ? $allInvoices->where('period_year', $latestPeriod->period_year)
                    ->where('period_month', $latestPeriod->period_month)
                : $allInvoices;

            $periodLabel = $latestPeriod
                ? Carbon::create($latestPeriod->period_year, $latestPeriod->period_month, 1)->locale('id')->translatedFormat('F Y')
                : Carbon::now()->locale('id')->translatedFormat('F Y');

            $totalIncome = (float) $periodInvoices->where('status', 'Lunas')->sum('amount_due');
            $targetIncome = (float) $periodInvoices->sum('amount_due');
            $progressPercent = $targetIncome > 0 ? (int) min(100, round(($totalIncome / $targetIncome) * 100)) : 0;

            $paidCount = $periodInvoices->where('status', 'Lunas')->count();
            $unpaidInvoices = $allInvoices->where('status', '!=', 'Lunas')->values();

            return [
                'isSampleData' => false,
                'periodLabel' => mb_strtoupper($periodLabel),
                'totalIncome' => $totalIncome,
                'targetIncome' => $targetIncome,
                'progressPercent' => $progressPercent,
                'paidCount' => $paidCount,
                'unpaidCount' => $unpaidInvoices->count(),
                'unpaidBills' => $this->mapInvoicesToBillRows($unpaidInvoices),
                'allBills' => $this->mapInvoicesToBillRows($allInvoices),
            ];
        }

        return $this->buildSampleFinanceSummary($allInvoices, $roomSummary);
    }

    /**
     * Bangun ringkasan keluhan dan daftar keluhan terbaru.
     * Menggunakan data database apabila tersedia memadai, atau fallback dummy realistis.
     *
     * @return array<string, mixed>
     */
    public function getComplaintSummary(): array
    {
        $dbComplaints = Complaint::with(['user', 'room'])->latest()->get();

        if ($dbComplaints->count() > 1) {
            $waiting = $dbComplaints->where('status', 'Diajukan')->count();
            $inProgress = $dbComplaints->where('status', 'Diproses')->count();
            $resolved = $dbComplaints->where('status', 'Selesai')->count();
            $total = $dbComplaints->count();

            return [
                'isSampleData' => false,
                'total' => $total,
                'waiting' => $waiting,
                'inProgress' => $inProgress,
                'resolved' => $resolved,
                'recent' => $this->mapComplaintsToRows($dbComplaints->take(5)),
                'all' => $this->mapComplaintsToRows($dbComplaints),
            ];
        }

        return $this->buildSampleComplaintSummary($dbComplaints);
    }

    /**
     * Ambil daftar keluhan untuk badge sidebar di seluruh halaman admin.
     */
    public function getPendingComplaintsBadgeCount(): int
    {
        $dbComplaints = Complaint::all();
        if ($dbComplaints->count() > 1) {
            return $dbComplaints->where('status', 'Diajukan')->count();
        }

        return 2;
    }

    /**
     * @param  Collection<int, Invoice>  $invoices
     * @return Collection<int, array<string, mixed>>
     */
    private function mapInvoicesToBillRows(Collection $invoices): Collection
    {
        $today = Carbon::today();

        return $invoices->map(function (Invoice $invoice) use ($today) {
            $tenantName = $invoice->contract?->user?->name ?? 'Penghuni';
            $roomNumber = $invoice->contract?->room?->room_number ?? '-';
            $roomType = $invoice->contract?->room?->room_type ?? 'Standar';
            $isOverdue = $invoice->status === 'Belum Lunas' && $invoice->due_date->copy()->startOfDay()->lt($today);

            $displayStatus = match (true) {
                $invoice->status === 'Lunas' => 'Lunas',
                $invoice->status === 'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                $isOverdue => 'Terlambat',
                default => 'Belum Lunas',
            };

            return [
                'id' => $invoice->id,
                'is_database' => true,
                'invoice_code' => $invoice->invoice_code,
                'tenant_name' => $tenantName,
                'initials' => $this->extractInitials($tenantName),
                'room_number' => $roomNumber,
                'room_type' => $roomType,
                'due_date' => $invoice->due_date,
                'due_date_formatted' => $invoice->due_date->locale('id')->translatedFormat('j M Y'),
                'amount' => (float) $invoice->amount_due,
                'status' => $displayStatus,
                'raw_status' => $invoice->status,
            ];
        });
    }

    /**
     * @param  Collection<int, Complaint>  $complaints
     * @return Collection<int, array<string, mixed>>
     */
    private function mapComplaintsToRows(Collection $complaints): Collection
    {
        return $complaints->map(function (Complaint $complaint) {
            $tenantName = $complaint->user?->name ?? 'Penghuni';
            $roomNumber = $complaint->room?->room_number ?? '-';
            $roomType = $complaint->room?->room_type ?? 'Standar';

            return [
                'id' => $complaint->id,
                'is_database' => true,
                'title' => $complaint->title,
                'description' => $complaint->description,
                'tenant_name' => $tenantName,
                'room_number' => $roomNumber,
                'room_type' => $roomType,
                'date_formatted' => $complaint->created_at?->locale('id')->translatedFormat('j M Y') ?? '-',
                'status' => $complaint->status === 'Diajukan' ? 'Menunggu' : $complaint->status,
                'raw_status' => $complaint->status,
            ];
        });
    }

    /**
     * Data keuangan sementara yang konsisten dengan tarif koStay (Standar Rp 1.550.000 & Eksklusif Rp 2.000.000)
     * dan kamar terisi (4 Standar + 3 Eksklusif = target Rp 12.200.000).
     *
     * @param  Collection<int, Invoice>  $dbInvoices
     * @param  array<string, mixed>  $roomSummary
     * @return array<string, mixed>
     */
    private function buildSampleFinanceSummary(Collection $dbInvoices, array $roomSummary): array
    {
        $dbUnpaidRows = $this->mapInvoicesToBillRows($dbInvoices->where('status', '!=', 'Lunas'));

        $sampleUnpaid = collect([
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-A07',
                'tenant_name' => 'Reza Maulana',
                'initials' => 'RM',
                'room_number' => 'A07',
                'room_type' => 'Standar',
                'due_date' => Carbon::create(2026, 11, 25),
                'due_date_formatted' => '25 Nov 2026',
                'amount' => 1550000.00,
                'status' => 'Terlambat',
                'raw_status' => 'Belum Lunas',
            ],
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-B04',
                'tenant_name' => 'Siti Rahma',
                'initials' => 'SR',
                'room_number' => 'B04',
                'room_type' => 'Eksklusif',
                'due_date' => Carbon::create(2026, 12, 5),
                'due_date_formatted' => '5 Des 2026',
                'amount' => 2000000.00,
                'status' => 'Belum Lunas',
                'raw_status' => 'Belum Lunas',
            ],
        ]);

        // Gabungkan tagihan asli dari database (mis. Panji Setiadarma di B01) agar tetap sinkron.
        $existingCodes = $dbUnpaidRows->pluck('room_number')->all();
        $mergedUnpaid = $dbUnpaidRows->concat(
            $sampleUnpaid->reject(fn ($item) => in_array($item['room_number'], $existingCodes, true))
        )->values();

        // Jika database belum memiliki invoice sama sekali, sertakan B01 sebagai bagian dari contoh.
        if ($dbUnpaidRows->isEmpty()) {
            $mergedUnpaid->prepend([
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202611-0001',
                'tenant_name' => 'Panji Setiadarma',
                'initials' => 'PS',
                'room_number' => 'B01',
                'room_type' => 'Eksklusif',
                'due_date' => Carbon::create(2026, 11, 10),
                'due_date_formatted' => '10 Nov 2026',
                'amount' => 2000000.00,
                'status' => 'Terlambat',
                'raw_status' => 'Belum Lunas',
            ]);
        }

        $samplePaid = collect([
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-A03',
                'tenant_name' => 'Dion Arya Wijaya',
                'initials' => 'DA',
                'room_number' => 'A03',
                'room_type' => 'Standar',
                'due_date' => Carbon::create(2026, 12, 1),
                'due_date_formatted' => '1 Des 2026',
                'amount' => 1550000.00,
                'status' => 'Lunas',
                'raw_status' => 'Lunas',
            ],
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-A12',
                'tenant_name' => 'Nadira Salsabila',
                'initials' => 'NS',
                'room_number' => 'A12',
                'room_type' => 'Standar',
                'due_date' => Carbon::create(2026, 12, 1),
                'due_date_formatted' => '1 Des 2026',
                'amount' => 1550000.00,
                'status' => 'Lunas',
                'raw_status' => 'Lunas',
            ],
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-A18',
                'tenant_name' => 'Putri Ayu Lestari',
                'initials' => 'PA',
                'room_number' => 'A18',
                'room_type' => 'Standar',
                'due_date' => Carbon::create(2026, 12, 1),
                'due_date_formatted' => '1 Des 2026',
                'amount' => 1550000.00,
                'status' => 'Lunas',
                'raw_status' => 'Lunas',
            ],
            [
                'id' => null,
                'is_database' => false,
                'invoice_code' => 'INV-202612-B08',
                'tenant_name' => 'Muhammad Iqbal',
                'initials' => 'MI',
                'room_number' => 'B08',
                'room_type' => 'Eksklusif',
                'due_date' => Carbon::create(2026, 12, 1),
                'due_date_formatted' => '1 Des 2026',
                'amount' => 2000000.00,
                'status' => 'Lunas',
                'raw_status' => 'Lunas',
            ],
        ]);

        $totalIncome = (float) $samplePaid->sum('amount'); // Rp 6.650.000 (3 Standar + 1 Eksklusif)
        $unpaidAmount = (float) $mergedUnpaid->sum('amount'); // Rp 5.550.000 (1 Standar + 2 Eksklusif)
        $targetIncome = $totalIncome + $unpaidAmount; // Rp 12.200.000 (sesuai 4 Standar + 3 Eksklusif terisi)
        $progressPercent = $targetIncome > 0 ? (int) round(($totalIncome / $targetIncome) * 100) : 0;

        return [
            'isSampleData' => true,
            'periodLabel' => mb_strtoupper(Carbon::now()->locale('id')->translatedFormat('F Y')),
            'totalIncome' => $totalIncome,
            'targetIncome' => $targetIncome,
            'progressPercent' => $progressPercent,
            'paidCount' => $samplePaid->count(),
            'unpaidCount' => $mergedUnpaid->count(),
            'unpaidBills' => $mergedUnpaid,
            'allBills' => $mergedUnpaid->concat($samplePaid)->values(),
        ];
    }

    /**
     * Data keluhan sementara apabila database baru berisi 0-1 keluhan contoh.
     *
     * @param  Collection<int, Complaint>  $dbComplaints
     * @return array<string, mixed>
     */
    private function buildSampleComplaintSummary(Collection $dbComplaints): array
    {
        $dbRows = $this->mapComplaintsToRows($dbComplaints);

        $sampleComplaints = collect([
            [
                'id' => null,
                'is_database' => false,
                'title' => 'AC kamar tidak dingin',
                'description' => 'Suhu AC tidak turun dan terasa kurang sejuk sejak kemarin.',
                'tenant_name' => 'Siti Rahma',
                'room_number' => 'B04',
                'room_type' => 'Eksklusif',
                'date_formatted' => '29 Nov 2026',
                'status' => 'Menunggu',
                'raw_status' => 'Diajukan',
            ],
            [
                'id' => null,
                'is_database' => false,
                'title' => 'Wi-Fi lantai 2 sering putus',
                'description' => 'Koneksi terputus setiap malam di area koridor kamar A.',
                'tenant_name' => 'Nadira Salsabila',
                'room_number' => 'A12',
                'room_type' => 'Standar',
                'date_formatted' => '27 Nov 2026',
                'status' => 'Diproses',
                'raw_status' => 'Diproses',
            ],
            [
                'id' => null,
                'is_database' => false,
                'title' => 'Keran kamar mandi bocor',
                'description' => 'Keran wastafel menetes terus sehingga lantai licin.',
                'tenant_name' => 'Muhammad Iqbal',
                'room_number' => 'B08',
                'room_type' => 'Eksklusif',
                'date_formatted' => '25 Nov 2026',
                'status' => 'Diproses',
                'raw_status' => 'Diproses',
            ],
            [
                'id' => null,
                'is_database' => false,
                'title' => 'Pintu lemari sedikit macet',
                'description' => 'Engsel pintu lemari sebelah kanan berbunyi dan seret.',
                'tenant_name' => 'Dion Arya Wijaya',
                'room_number' => 'A03',
                'room_type' => 'Standar',
                'date_formatted' => '20 Nov 2026',
                'status' => 'Selesai',
                'raw_status' => 'Selesai',
            ],
            [
                'id' => null,
                'is_database' => false,
                'title' => 'Exhaust blower bergetar',
                'description' => 'Suara exhaust cukup keras saat dinyalakan.',
                'tenant_name' => 'Putri Ayu Lestari',
                'room_number' => 'A18',
                'room_type' => 'Standar',
                'date_formatted' => '16 Nov 2026',
                'status' => 'Selesai',
                'raw_status' => 'Selesai',
            ],
        ]);

        if ($dbRows->isEmpty()) {
            $sampleComplaints->prepend([
                'id' => null,
                'is_database' => false,
                'title' => 'Bohlam Lampu Kamar Mandi Padam',
                'description' => 'Bohlam lampu kamar mandi mati sejak kemarin malam.',
                'tenant_name' => 'Panji Setiadarma',
                'room_number' => 'B01',
                'room_type' => 'Eksklusif',
                'date_formatted' => '30 Nov 2026',
                'status' => 'Menunggu',
                'raw_status' => 'Diajukan',
            ]);
            $all = $sampleComplaints;
        } else {
            $all = $dbRows->concat($sampleComplaints)->values();
        }

        return [
            'isSampleData' => true,
            'total' => $all->count(),
            'waiting' => $all->where('raw_status', 'Diajukan')->count(),
            'inProgress' => $all->where('raw_status', 'Diproses')->count(),
            'resolved' => $all->where('raw_status', 'Selesai')->count(),
            'recent' => $all->take(4)->values(),
            'all' => $all,
        ];
    }

    /**
     * @param  array<string, mixed>  $financeSummary
     * @param  array<string, mixed>  $complaintSummary
     * @return array<int, array<string, string>>
     */
    private function buildNotifications(array $financeSummary, array $complaintSummary): array
    {
        $items = [];

        $overdueCount = collect($financeSummary['unpaidBills'])
            ->where('status', 'Terlambat')
            ->count();

        if ($overdueCount > 0) {
            $items[] = [
                'title' => "{$overdueCount} tagihan melewati jatuh tempo",
                'subtitle' => 'Perlu pengingat pembayaran ke penghuni',
                'tone' => 'warning',
                'url' => route('admin.finance.index'),
            ];
        }

        if ($complaintSummary['waiting'] > 0) {
            $items[] = [
                'title' => "{$complaintSummary['waiting']} keluhan menunggu tindakan",
                'subtitle' => 'Segera tinjau dan ubah status penanganan',
                'tone' => 'info',
                'url' => route('admin.complaints.index'),
            ];
        }

        return $items;
    }

    private function extractInitials(string $name): string
    {
        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        return $initials ?: 'P';
    }
}
