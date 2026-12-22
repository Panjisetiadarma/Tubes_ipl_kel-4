<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantDashboardController extends Controller
{
    /**
     * Pilihan kategori keluhan yang tersedia untuk penghuni.
     *
     * @var list<string>
     */
    private const COMPLAINT_CATEGORIES = [
        'Kerusakan Fasilitas Kamar',
        'Air dan Kamar Mandi',
        'Listrik dan Penerangan',
        'Wi-Fi / Internet – koneksi lambat atau tidak bisa digunakan.',
        'Keamanan dan Ketertiban',
        'Lainnya',
    ];

    /**
     * Pilihan jenis pengajuan yang tersedia untuk penghuni.
     *
     * @var list<string>
     */
    private const SUBMISSION_TYPES = [
        'Pengajuan Keterlambatan Pembayaran',
        'Perpanjangan Waktu Pembayaran',
        'Pengajuan Perbaikan Kamar',
        'Pengajuan Pindah Kamar',
        'Pengajuan Izin Keluar / Pindah Kost',
        'Pengajuan Lainnya',
    ];
    /**
     * Halaman Beranda Dashboard Penghuni.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $context = $this->buildTenantContext($user);

        $allInvoices = $this->tenantInvoicesQuery($user)
            ->with(['contract.room', 'payments'])
            ->get();

        $featuredInvoice = $allInvoices
            ->firstWhere('status', 'Belum Lunas')
            ?? $allInvoices->firstWhere('status', 'Menunggu Verifikasi')
            ?? $allInvoices->first();

        $dueCountdown = $this->formatDueCountdown($featuredInvoice);

        return view('tenant.dashboard', array_merge($context, [
            'featuredInvoice' => $featuredInvoice,
            'dueCountdown' => $dueCountdown,
        ]));
    }

    /**
     * Halaman Profil Penghuni (Tampilan Informasi Hunian & Akun).
     */
    public function profile(Request $request): View
    {
        $user = $request->user();
        $context = $this->buildTenantContext($user);

        $allInvoices = $this->tenantInvoicesQuery($user)
            ->with(['contract.room', 'payments'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->get();

        $featuredInvoice = $allInvoices
            ->firstWhere('status', 'Belum Lunas')
            ?? $allInvoices->firstWhere('status', 'Menunggu Verifikasi')
            ?? $allInvoices->first();

        $paidInvoices = $allInvoices
            ->where('status', 'Lunas')
            ->take(3)
            ->values();

        $recentComplaint = $user->complaints()
            ->with('room')
            ->latest()
            ->first();

        $ownerPhone = User::where('role', 'admin')->value('phone_number') ?? '081234567890';

        return view('tenant.profile', array_merge($context, [
            'featuredInvoice' => $featuredInvoice,
            'paidInvoices' => $paidInvoices,
            'recentComplaint' => $recentComplaint,
            'ownerPhone' => $ownerPhone,
        ]));
    }

    /**
     * Perbarui data profil penghuni (nama, email, no. HP/WhatsApp).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['required', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'phone_number.required' => 'Nomor HP / WhatsApp wajib diisi.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ]);

        return back()->with('success', 'Data profil Anda berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi penghuni dengan verifikasi kata sandi lama.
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
     * Halaman Daftar Tagihan & Pembayaran Penghuni.
     */
    public function invoices(Request $request): View
    {
        $user = $request->user();
        $context = $this->buildTenantContext($user);

        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $query = $this->tenantInvoicesQuery($user)
            ->with(['contract.room', 'payments'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month');

        if ($search !== '') {
            $query->where('invoice_code', 'like', "%{$search}%");
        }

        if (in_array($statusFilter, ['Belum Lunas', 'Menunggu Verifikasi', 'Lunas'], true)) {
            $query->where('status', $statusFilter);
        }

        $invoices = $query->get();

        $allUserInvoices = $this->tenantInvoicesQuery($user)->get();
        $summary = [
            'unpaid_total' => $allUserInvoices->where('status', 'Belum Lunas')->sum('amount_due'),
            'unpaid_count' => $allUserInvoices->where('status', 'Belum Lunas')->count(),
            'pending_count' => $allUserInvoices->where('status', 'Menunggu Verifikasi')->count(),
            'paid_count' => $allUserInvoices->where('status', 'Lunas')->count(),
        ];

        return view('tenant.invoices', array_merge($context, [
            'invoices' => $invoices,
            'summary' => $summary,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]));
    }

    /**
     * Arahkan langsung ke halaman Daftar Tagihan (alur pembayaran disederhanakan tanpa halaman proses tambahan).
     */
    public function paymentGuide(): RedirectResponse
    {
        return redirect()->route('tenant.invoices.index');
    }

    /**
     * Arahkan detail tagihan langsung ke Daftar Tagihan (atau Struk jika sudah Lunas).
     */
    public function showInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $user = $request->user();

        if ((int) $invoice->contract?->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        if ($invoice->status === 'Lunas') {
            return redirect()->route('tenant.invoices.receipt', $invoice);
        }

        $params = $invoice->status === 'Belum Lunas' ? ['bayar' => $invoice->id] : [];

        return redirect()->route('tenant.invoices.index', $params);
    }

    /**
     * Halaman Struk Pembayaran Digital (Siap Cetak).
     */
    public function invoiceReceipt(Request $request, Invoice $invoice): View
    {
        $user = $request->user();

        if ((int) $invoice->contract?->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak mengakses struk tagihan ini.');
        }

        $context = $this->buildTenantContext($user);
        $invoice->load(['contract.room', 'contract.user', 'payments.verifiedByUser']);

        return view('tenant.receipt', array_merge($context, [
            'invoice' => $invoice,
            'latestPayment' => $invoice->payments->sortByDesc('payment_date')->first(),
        ]));
    }

    /**
     * Proses unggah bukti pembayaran tagihan sewa.
     */
    public function payInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $user = $request->user();

        if ((int) $invoice->contract?->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        if ($invoice->status === 'Lunas') {
            return back()->with('error', 'Tagihan ini sudah berstatus Lunas.');
        }

        if ($invoice->status === 'Menunggu Verifikasi') {
            return back()->with('error', 'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:Transfer Bank,QRIS'],
            'payment_date' => ['required', 'date'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran yang tersedia adalah Transfer Bank atau QRIS.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'proof_file.required' => 'Unggah bukti pembayaran terlebih dahulu.',
            'proof_file.mimes' => 'Format bukti harus berupa JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file bukti maksimal 4 MB.',
        ]);

        $path = $request->file('proof_file')->store('payments', 'public');

        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => Carbon::parse($validated['payment_date']),
            'payment_method' => $validated['payment_method'],
            'proof_file' => $path,
            'verified_by' => null,
        ]);

        $invoice->update(['status' => 'Menunggu Verifikasi']);

        return redirect()
            ->route('tenant.invoices.index')
            ->with('success', "Bukti pembayaran untuk {$invoice->invoice_code} berhasil diunggah dan menunggu verifikasi.");
    }

    /**
     * Halaman Keluhan Fasilitas Penghuni.
     */
    public function complaints(Request $request): View
    {
        $user = $request->user();
        $context = $this->buildTenantContext($user);

        $allComplaints = $user->complaints()
            ->with('room')
            ->latest()
            ->get();

        $showAll = $request->boolean('semua');
        $complaints = $showAll ? $allComplaints : $allComplaints->take(5);

        return view('tenant.complaints', array_merge($context, [
            'complaints' => $complaints,
            'totalComplaintsCount' => $allComplaints->count(),
            'showAll' => $showAll,
            'complaintCategories' => self::COMPLAINT_CATEGORIES,
        ]));
    }

    /**
     * Simpan laporan keluhan baru dari penghuni.
     */
    public function storeComplaint(Request $request): RedirectResponse
    {
        $user = $request->user();
        $contract = $this->resolveActiveContract($user);

        if (! $contract) {
            return back()->with('error', 'Anda belum memiliki kontrak kamar aktif untuk mengajukan keluhan.');
        }

        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in(self::COMPLAINT_CATEGORIES)],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ], [
            'category.required' => 'Kategori keluhan wajib dipilih.',
            'category.in' => 'Kategori keluhan yang dipilih tidak valid.',
            'description.required' => 'Deskripsi keluhan wajib diisi.',
            'photo.image' => 'Lampiran harus berupa file gambar.',
            'photo.mimes' => 'Format foto harus berupa JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('complaints', 'public')
            : null;

        Complaint::create([
            'user_id' => $user->id,
            'room_id' => $contract->room_id,
            'title' => $validated['category'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'status' => 'Diajukan',
        ]);

        return back()->with('success', 'Tiket keluhan berhasil dikirim dan akan segera ditindaklanjuti.');
    }

    /**
     * Halaman form Ajukan Pengajuan dari dashboard penghuni.
     */
    public function createRequest(Request $request): View
    {
        $user = $request->user();
        $context = $this->buildTenantContext($user);

        return view('tenant.request-form', array_merge($context, [
            'submissionTypes' => self::SUBMISSION_TYPES,
        ]));
    }

    /**
     * Simpan pengajuan baru beserta bukti lampiran ke daftar keluhan/pengajuan.
     */
    public function storeRequest(Request $request): RedirectResponse
    {
        $user = $request->user();
        $contract = $this->resolveActiveContract($user);

        if (! $contract) {
            return back()
                ->withInput()
                ->with('error', 'Anda belum memiliki kontrak kamar aktif untuk mengirim pengajuan.');
        }

        $validated = $request->validate([
            'submission_type' => ['required', 'string', Rule::in(self::SUBMISSION_TYPES)],
            'description' => ['required', 'string', 'max:2000'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'submission_type.required' => 'Jenis pengajuan wajib dipilih.',
            'submission_type.in' => 'Jenis pengajuan yang dipilih tidak valid.',
            'description.required' => 'Deskripsi pengajuan wajib diisi.',
            'proof_file.required' => 'Bukti pengajuan wajib diunggah.',
            'proof_file.mimes' => 'Format bukti harus berupa JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file bukti maksimal 5 MB.',
        ]);

        $proofPath = $request->file('proof_file')->store('complaints', 'public');

        Complaint::create([
            'user_id' => $user->id,
            'room_id' => $contract->room_id,
            'title' => $validated['submission_type'],
            'description' => $validated['description'],
            'photo_path' => $proofPath,
            'status' => 'Diajukan',
        ]);

        return redirect()
            ->route('tenant.complaints.index')
            ->with('success', "Pengajuan \"{$validated['submission_type']}\" berhasil dikirim dan dapat dipantau di menu Keluhan.");
    }

    /**
     * Bangun data konteks sidebar dan modal yang digunakan bersama oleh seluruh halaman penghuni.
     *
     * @return array<string, mixed>
     */
    private function buildTenantContext(User $user): array
    {
        $activeContract = $this->resolveActiveContract($user);

        $unpaidInvoices = $this->tenantInvoicesQuery($user)
            ->where('status', 'Belum Lunas')
            ->orderBy('due_date')
            ->get();

        $openComplaintsCount = $user->complaints()
            ->whereIn('status', ['Diajukan', 'Diproses'])
            ->count();

        $latestInvoice = $this->tenantInvoicesQuery($user)
            ->orderByDesc('due_date')
            ->first();

        $dueDay = $latestInvoice?->due_date?->day ?? ($activeContract?->start_date?->day ?? 10);

        return [
            'user' => $user,
            'activeContract' => $activeContract,
            'room' => $activeContract?->room,
            'unpaidInvoices' => $unpaidInvoices,
            'unpaidInvoicesCount' => $unpaidInvoices->count(),
            'openComplaintsCount' => $openComplaintsCount,
            'dueDay' => $dueDay,
        ];
    }

    /**
     * Ambil kontrak aktif (atau kontrak terbaru jika belum ada yang aktif) milik penghuni.
     */
    private function resolveActiveContract(User $user): ?RentalContract
    {
        return $user->rentalContracts()
            ->with('room')
            ->orderByRaw("CASE WHEN status = 'Aktif' THEN 0 ELSE 1 END")
            ->latest('start_date')
            ->first();
    }

    /**
     * Query dasar tagihan milik penghuni.
     */
    private function tenantInvoicesQuery(User $user)
    {
        return Invoice::whereHas('contract', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });
    }

    /**
     * Format teks sisa hari jatuh tempo dalam Bahasa Indonesia.
     */
    private function formatDueCountdown(?Invoice $invoice): ?array
    {
        if (! $invoice) {
            return null;
        }

        if ($invoice->status === 'Lunas') {
            return ['text' => 'Sudah Lunas', 'tone' => 'teal'];
        }

        if ($invoice->status === 'Menunggu Verifikasi') {
            return ['text' => 'Bukti sedang diverifikasi', 'tone' => 'amber'];
        }

        $today = Carbon::today();
        $due = $invoice->due_date->copy()->startOfDay();
        $diff = $today->diffInDays($due, false);

        if ($diff > 0) {
            return ['text' => "{$diff} hari lagi", 'tone' => $diff <= 5 ? 'amber' : 'muted'];
        }

        if ($diff === 0) {
            return ['text' => 'Jatuh tempo hari ini', 'tone' => 'coral'];
        }

        $overdue = abs($diff);

        return ['text' => "Terlambat {$overdue} hari", 'tone' => 'coral'];
    }
}
