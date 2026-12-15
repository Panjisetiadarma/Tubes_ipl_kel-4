<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\User;
use App\Services\OwnerDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly OwnerDashboardService $dashboardService,
    ) {
    }

    /**
     * Halaman Utama Dashboard Pemilik Kost.
     */
    public function index(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();

        return view('admin.dashboard', array_merge($this->baseContext($request, $data), $data));
    }

    /**
     * Halaman Data Penghuni & Okupansi Kamar.
     */
    public function tenants(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();

        return view('admin.tenants', array_merge($this->baseContext($request, $data), $data));
    }

    /**
     * Halaman Keuangan & Tagihan Sewa.
     */
    public function finance(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();
        $statusFilter = trim((string) $request->query('status', ''));

        $bills = collect($data['financeSummary']['allBills']);
        if ($statusFilter !== '') {
            $bills = $bills->where('status', $statusFilter)->values();
        }

        return view('admin.finance', array_merge($this->baseContext($request, $data), $data, [
            'bills' => $bills,
            'statusFilter' => $statusFilter,
        ]));
    }

    /**
     * Verifikasi atau tandai lunas tagihan dari database.
     */
    public function verifyInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'Lunas') {
            return back()->with('success', "Tagihan {$invoice->invoice_code} sudah berstatus Lunas.");
        }

        $invoice->update(['status' => 'Lunas']);

        $latestPayment = $invoice->payments()->latest()->first();
        if ($latestPayment && ! $latestPayment->verified_by) {
            $latestPayment->update(['verified_by' => $request->user()->id]);
        }

        return back()->with('success', "Pembayaran {$invoice->invoice_code} berhasil diverifikasi sebagai Lunas.");
    }

    /**
     * Halaman Daftar Keluhan Fasilitas Kost.
     */
    public function complaints(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();
        $statusFilter = trim((string) $request->query('status', ''));

        $complaints = collect($data['complaintSummary']['all']);
        $normalizedFilter = match ($statusFilter) {
            'Menunggu' => 'Diajukan',
            default => $statusFilter,
        };
        if ($normalizedFilter !== '') {
            $complaints = $complaints->where('raw_status', $normalizedFilter)->values();
        }

        return view('admin.complaints', array_merge($this->baseContext($request, $data), $data, [
            'complaints' => $complaints,
            'statusFilter' => $statusFilter,
        ]));
    }

    /**
     * Perbarui status penanganan tiket keluhan di database.
     */
    public function updateComplaintStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Diajukan', 'Diproses', 'Selesai'])],
        ]);

        $complaint->update(['status' => $validated['status']]);

        return back()->with('success', "Status keluhan \"{$complaint->title}\" diperbarui menjadi {$validated['status']}.");
    }

    /**
     * Halaman Profil Pemilik Kost.
     */
    public function profile(Request $request): View
    {
        $data = $this->dashboardService->getDashboardData();

        $availableRooms = Room::where('status', 'Tersedia')
            ->orderBy('room_number')
            ->get();

        $recentTenants = User::where('role', 'tenant')
            ->with(['rentalContracts.room'])
            ->latest()
            ->take(5)
            ->get();

        $verifiedPaymentsCount = $request->user()->verifiedPayments()->count();

        return view('admin.profile', array_merge($this->baseContext($request, $data), $data, [
            'availableRooms' => $availableRooms,
            'recentTenants' => $recentTenants,
            'verifiedPaymentsCount' => $verifiedPaymentsCount,
        ]));
    }

    /**
     * Perbarui profil pemilik kost.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pemilik kost wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return back()->with('success', 'Profil pemilik kost berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi pemilik kost dengan verifikasi kata sandi lama.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'current_password.current_password' => 'Kata sandi lama yang Anda masukkan tidak sesuai.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'new_password.different' => 'Kata sandi baru harus berbeda dari kata sandi lama.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    /**
     * Buat akun penghuni kost baru oleh pemilik kost, dengan opsi langsung menetapkan kamar & kontrak sewa.
     */
    public function storeTenantAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tenant_name' => ['required', 'string', 'max:255'],
            'tenant_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'tenant_phone' => ['required', 'string', 'max:20'],
            'tenant_password' => ['required', 'string', 'min:8', 'confirmed'],
            'room_id' => ['nullable', 'integer', Rule::exists('rooms', 'id')->where('status', 'Tersedia')],
            'start_date' => ['nullable', 'required_with:room_id', 'date'],
            'end_date' => ['nullable', 'required_with:room_id', 'date', 'after:start_date'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
        ], [
            'tenant_name.required' => 'Nama lengkap penghuni wajib diisi.',
            'tenant_email.required' => 'Email penghuni wajib diisi.',
            'tenant_email.email' => 'Format email penghuni tidak valid.',
            'tenant_email.unique' => 'Email tersebut sudah terdaftar di sistem.',
            'tenant_phone.required' => 'Nomor HP / WhatsApp penghuni wajib diisi.',
            'tenant_password.required' => 'Kata sandi awal penghuni wajib diisi.',
            'tenant_password.min' => 'Kata sandi penghuni minimal 8 karakter.',
            'tenant_password.confirmed' => 'Konfirmasi kata sandi penghuni tidak cocok.',
            'room_id.exists' => 'Kamar yang dipilih tidak tersedia atau sudah terisi.',
            'start_date.required_with' => 'Tanggal mulai sewa wajib diisi jika memilih kamar.',
            'end_date.required_with' => 'Tanggal berakhir sewa wajib diisi jika memilih kamar.',
            'end_date.after' => 'Tanggal berakhir sewa harus setelah tanggal mulai sewa.',
            'deposit_amount.numeric' => 'Nominal deposit harus berupa angka.',
            'deposit_amount.min' => 'Nominal deposit tidak boleh negatif.',
        ]);

        $assignedRoomNumber = null;

        DB::transaction(function () use ($validated, &$assignedRoomNumber): void {
            $tenant = User::create([
                'name' => $validated['tenant_name'],
                'email' => $validated['tenant_email'],
                'phone_number' => $validated['tenant_phone'],
                'password' => Hash::make($validated['tenant_password']),
                'role' => 'tenant',
            ]);

            if (! empty($validated['room_id'])) {
                $room = Room::where('id', $validated['room_id'])
                    ->where('status', 'Tersedia')
                    ->lockForUpdate()
                    ->firstOrFail();

                RentalContract::create([
                    'user_id' => $tenant->id,
                    'room_id' => $room->id,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'deposit_amount' => $validated['deposit_amount'] ?? 500000,
                    'status' => 'Aktif',
                ]);

                $room->update(['status' => 'Terisi']);
                $assignedRoomNumber = $room->room_number;
            }
        });

        $message = $assignedRoomNumber
            ? "Akun penghuni {$validated['tenant_name']} berhasil dibuat dan ditempatkan di Kamar {$assignedRoomNumber}."
            : "Akun penghuni {$validated['tenant_name']} berhasil dibuat. Penghuni kini dapat masuk melalui halaman login.";

        return back()->with('success', $message);
    }

    /**
     * Data bersama untuk layout sidebar & topbar admin.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function baseContext(Request $request, array $data): array
    {
        return [
            'owner' => $request->user(),
            'pendingComplaintsBadge' => $data['complaintSummary']['waiting'] ?? 0,
            'totalRoomsBadge' => $data['roomSummary']['total'] ?? 30,
        ];
    }
}
