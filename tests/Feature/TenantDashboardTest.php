<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TenantDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantWithContract(): array
    {
        $tenant = User::create([
            'name' => 'Panji Setiadarma',
            'email' => 'panji@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '089876543210',
            'role' => 'tenant',
        ]);

        $room = Room::create([
            'room_number' => 'B01',
            'room_type' => 'Eksklusif',
            'monthly_price' => 2000000.00,
            'status' => 'Terisi',
            'facilities' => 'AC Inverter, Water Heater, Kamar Mandi Dalam, WiFi 512 Mbps',
        ]);

        $contract = RentalContract::create([
            'user_id' => $tenant->id,
            'room_id' => $room->id,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-31',
            'deposit_amount' => 500000.00,
            'status' => 'Aktif',
        ]);

        $invoice = Invoice::create([
            'contract_id' => $contract->id,
            'invoice_code' => 'INV-202611-0001',
            'period_month' => 11,
            'period_year' => 2026,
            'amount_due' => 2000000.00,
            'due_date' => '2026-11-10',
            'status' => 'Belum Lunas',
        ]);

        return compact('tenant', 'room', 'contract', 'invoice');
    }

    public function test_guest_is_redirected_to_login_from_tenant_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/tagihan')->assertRedirect('/login');
        $this->get('/dashboard/keluhan')->assertRedirect('/login');
        $this->get('/dashboard/pengajuan')->assertRedirect('/login');
    }

    public function test_tenant_can_login_and_view_beranda_dashboard(): void
    {
        ['tenant' => $tenant] = $this->createTenantWithContract();

        $loginResponse = $this->post('/login', [
            'email' => 'panji@kostay.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($tenant);

        $response = $this->actingAs($tenant)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Panji Setiadarma');
        $response->assertSee('Kamar B01');
        $response->assertSee('INV-202611-0001');
        $response->assertSee('Rp 2.000.000');
        $response->assertSee('Bayar Sekarang');
        $response->assertSee('Ajukan + Bukti');
    }

    public function test_admin_cannot_access_tenant_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin koStay',
            'email' => 'admin@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/');
    }

    public function test_tenant_can_view_invoices_and_upload_payment_proof(): void
    {
        Storage::fake('public');
        ['tenant' => $tenant, 'invoice' => $invoice] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->get('/dashboard/tagihan')
            ->assertStatus(200)
            ->assertSee('INV-202611-0001');

        $file = UploadedFile::fake()->create('bukti-transfer.jpg', 250, 'image/jpeg');

        $response = $this->actingAs($tenant)->post("/dashboard/tagihan/{$invoice->id}/bayar", [
            'payment_method' => 'Transfer Bank',
            'payment_date' => '2026-11-08',
            'proof_file' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $invoice->refresh();
        $this->assertEquals('Menunggu Verifikasi', $invoice->status);
        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'payment_method' => 'Transfer Bank',
        ]);
    }

    public function test_tenant_cannot_pay_another_tenants_invoice(): void
    {
        Storage::fake('public');
        ['invoice' => $invoice] = $this->createTenantWithContract();

        $otherTenant = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '087712345678',
            'role' => 'tenant',
        ]);

        $file = UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg');

        $this->actingAs($otherTenant)
            ->post("/dashboard/tagihan/{$invoice->id}/bayar", [
                'payment_method' => 'Transfer Bank',
                'payment_date' => '2026-11-08',
                'proof_file' => $file,
            ])
            ->assertStatus(403);
    }

    public function test_tenant_can_view_and_submit_complaint(): void
    {
        Storage::fake('public');
        ['tenant' => $tenant, 'room' => $room] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->get('/dashboard/keluhan')
            ->assertStatus(200)
            ->assertSee('Buat Tiket Keluhan Baru')
            ->assertSee('Riwayat Keluhan Anda')
            ->assertSee('Kerusakan Fasilitas Kamar')
            ->assertSee('Air dan Kamar Mandi')
            ->assertSee('Listrik dan Penerangan')
            ->assertSee('Wi-Fi / Internet')
            ->assertSee('Keamanan dan Ketertiban')
            ->assertSee('Lainnya');

        $photo = UploadedFile::fake()->create('lampu.png', 200, 'image/png');

        $response = $this->actingAs($tenant)->post('/dashboard/keluhan', [
            'category' => 'Listrik dan Penerangan',
            'description' => 'Lampu kamar mandi padam sejak kemarin malam.',
            'photo' => $photo,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'user_id' => $tenant->id,
            'room_id' => $room->id,
            'title' => 'Listrik dan Penerangan',
            'status' => 'Diajukan',
        ]);
    }

    public function test_complaint_requires_valid_category(): void
    {
        ['tenant' => $tenant] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->post('/dashboard/keluhan', [
                'category' => 'Kategori Tidak Valid',
                'description' => 'Uji validasi kategori keluhan.',
            ])
            ->assertSessionHasErrors('category');
    }

    public function test_tenant_payment_flow_goes_directly_to_invoice_list_and_modal(): void
    {
        ['tenant' => $tenant, 'invoice' => $invoice] = $this->createTenantWithContract();

        // Route lama /dashboard/pembayaran langsung mengarahkan ke Daftar Tagihan tanpa halaman proses tambahan
        $this->actingAs($tenant)
            ->get('/dashboard/pembayaran')
            ->assertRedirect(route('tenant.invoices.index'));

        // Halaman Daftar Tagihan langsung menampilkan tagihan dan modal Kirim Bukti Pembayaran (Transfer Bank & QRIS saja)
        $this->actingAs($tenant)
            ->get('/dashboard/tagihan')
            ->assertStatus(200)
            ->assertSee('Daftar Tagihan Sewa')
            ->assertSee('INV-202611-0001 — Rp 2.000.000')
            ->assertSee('Kirim Bukti Pembayaran')
            ->assertSee('Metode Pembayaran')
            ->assertSee('Transfer Bank')
            ->assertSee('BCA (8172-9634-5677)')
            ->assertSee('QRIS')
            ->assertSee('qris-kostay.jpg')
            ->assertSee('Pilih file (JPG, PNG, PDF maks. 4MB)')
            ->assertDontSee('Pelacakan Pembayaran')
            ->assertDontSee('Metode & Contoh Bayar')
            ->assertDontSee('Kas/Tunai')
            ->assertDontSee('Kas / Tunai');

        // Akses detail tagihan belum lunas langsung diarahkan kembali ke Daftar Tagihan
        $this->actingAs($tenant)
            ->get("/dashboard/tagihan/{$invoice->id}")
            ->assertRedirect(route('tenant.invoices.index', ['bayar' => $invoice->id]));

        $admin = User::create([
            'name' => 'Admin koStay',
            'email' => 'admin-verif@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'admin',
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => '2026-11-08 10:30:00',
            'payment_method' => 'Transfer Bank',
            'proof_file' => 'payments/bukti.jpg',
            'verified_by' => $admin->id,
        ]);
        $invoice->update(['status' => 'Lunas']);

        $this->actingAs($tenant)
            ->get("/dashboard/tagihan/{$invoice->id}/struk")
            ->assertStatus(200)
            ->assertSee('LUNAS & TERVERIFIKASI')
            ->assertSee('STRUK-INV-202611-0001')
            ->assertSee('Admin koStay');
    }

    public function test_tenant_cannot_view_another_tenants_invoice_detail_or_receipt(): void
    {
        ['invoice' => $invoice] = $this->createTenantWithContract();

        $otherTenant = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti-other@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '087712345678',
            'role' => 'tenant',
        ]);

        $this->actingAs($otherTenant)
            ->get("/dashboard/tagihan/{$invoice->id}")
            ->assertStatus(403);

        $this->actingAs($otherTenant)
            ->get("/dashboard/tagihan/{$invoice->id}/struk")
            ->assertStatus(403);
    }

    public function test_tenant_can_pay_with_qris_and_cash_method_is_rejected(): void
    {
        Storage::fake('public');
        ['tenant' => $tenant, 'invoice' => $invoice] = $this->createTenantWithContract();

        $file = UploadedFile::fake()->create('bukti-qris.jpg', 200, 'image/jpeg');

        $this->actingAs($tenant)
            ->post("/dashboard/tagihan/{$invoice->id}/bayar", [
                'payment_method' => 'Kas/Tunai',
                'payment_date' => '2026-11-08',
                'proof_file' => $file,
            ])
            ->assertSessionHasErrors('payment_method');

        $this->actingAs($tenant)
            ->post("/dashboard/tagihan/{$invoice->id}/bayar", [
                'payment_method' => 'QRIS',
                'payment_date' => '2026-11-08',
                'proof_file' => $file,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'payment_method' => 'QRIS',
        ]);
    }

    public function test_tenant_can_view_and_submit_request_form(): void
    {
        Storage::fake('public');
        ['tenant' => $tenant, 'room' => $room] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->get('/dashboard/pengajuan')
            ->assertStatus(200)
            ->assertSee('Ajukan Pengajuan')
            ->assertSee('Pengajuan Keterlambatan Pembayaran')
            ->assertSee('Perpanjangan Waktu Pembayaran')
            ->assertSee('Pengajuan Perbaikan Kamar')
            ->assertSee('Pengajuan Pindah Kamar')
            ->assertSee('Pengajuan Izin Keluar / Pindah Kost')
            ->assertSee('Pengajuan Lainnya');

        $pdf = UploadedFile::fake()->create('surat-pengajuan.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($tenant)->post('/dashboard/pengajuan', [
            'submission_type' => 'Perpanjangan Waktu Pembayaran',
            'description' => 'Mohon perpanjangan jatuh tempo hingga tanggal 15 karena jadwal gajian mundur.',
            'proof_file' => $pdf,
        ]);

        $response->assertRedirect(route('tenant.complaints.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'user_id' => $tenant->id,
            'room_id' => $room->id,
            'title' => 'Perpanjangan Waktu Pembayaran',
            'status' => 'Diajukan',
        ]);

        $this->actingAs($tenant)
            ->get('/dashboard/keluhan')
            ->assertStatus(200)
            ->assertSee('Perpanjangan Waktu Pembayaran')
            ->assertSee('Lihat Lampiran Bukti (PDF)');
    }

    public function test_request_form_validates_submission_type_and_proof_file(): void
    {
        Storage::fake('public');
        ['tenant' => $tenant] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->post('/dashboard/pengajuan', [
                'submission_type' => 'Tipe Tidak Valid',
                'description' => 'Uji validasi.',
            ])
            ->assertSessionHasErrors(['submission_type', 'proof_file']);
    }

    public function test_tenant_can_view_and_update_profile_and_password(): void
    {
        ['tenant' => $tenant] = $this->createTenantWithContract();

        $this->actingAs($tenant)
            ->get('/dashboard/profil')
            ->assertStatus(200)
            ->assertSee('Profil Penghuni')
            ->assertSee('Panji Setiadarma')
            ->assertSee('Ubah Data')
            ->assertSee('Hubungi Ibu Kost')
            ->assertSee('INV-202611-0001');

        // Update data profil penghuni
        $this->actingAs($tenant)
            ->put('/dashboard/profil', [
                'name' => 'Panji Setiadarma Updated',
                'email' => 'panji.updated@kostay.com',
                'phone_number' => '081233334444',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('Panji Setiadarma Updated', $tenant->fresh()->name);
        $this->assertEquals('panji.updated@kostay.com', $tenant->fresh()->email);
        $this->assertEquals('081233334444', $tenant->fresh()->phone_number);

        // Ganti password gagal jika password lama salah
        $this->actingAs($tenant)
            ->put('/dashboard/profil/password', [
                'current_password' => 'passwordsalah',
                'new_password' => 'rahasiaBaru123',
                'new_password_confirmation' => 'rahasiaBaru123',
            ])
            ->assertSessionHasErrors('current_password');

        // Ganti password berhasil dengan password lama valid
        $this->actingAs($tenant)
            ->put('/dashboard/profil/password', [
                'current_password' => 'password123',
                'new_password' => 'rahasiaBaru123',
                'new_password_confirmation' => 'rahasiaBaru123',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('rahasiaBaru123', $tenant->fresh()->password));
    }
}
