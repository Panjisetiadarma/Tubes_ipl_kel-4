<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Services\OwnerDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('admin.profile', array_merge($this->baseContext($request, $data), $data));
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
