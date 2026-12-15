<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\RentalContract;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Ibu Sri Wahyuni',
            'email' => 'sri@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'admin',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/penghuni')->assertRedirect('/login');
        $this->get('/admin/keuangan')->assertRedirect('/login');
        $this->get('/admin/keluhan')->assertRedirect('/login');
        $this->get('/admin/profil')->assertRedirect('/login');
    }

    public function test_tenant_cannot_access_admin_dashboard(): void
    {
        $tenant = User::create([
            'name' => 'Panji Setiadarma',
            'email' => 'panji@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '089876543210',
            'role' => 'tenant',
        ]);

        $this->actingAs($tenant)->get('/admin/dashboard')->assertRedirect('/dashboard');
    }

    public function test_admin_can_login_and_view_owner_dashboard_with_seeded_room_counts_and_no_greeting(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        $loginResponse = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/admin/dashboard');

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        // Identitas visual dark theme resmi koStay & sidebar terstruktur
        $response->assertSee('#EAA75D');
        $response->assertSee('#4E878C');
        $response->assertSee('#FBE6CD');
        $response->assertSee('#0D191B');
        $response->assertSee('bg-kostay-neutral', false);
        $response->assertSee('bg-kostay-card', false);
        $response->assertDontSee('bg-white', false);
        $response->assertSee('w-[260px]', false);
        $response->assertSee('width="20" height="20" class="w-5 h-5', false);
        $response->assertSee('Modern Living');
        $response->assertSee('Pemilik Kost');
        $response->assertSee('Data Penghuni');
        $response->assertSee('Keuangan');
        $response->assertSee('Keluhan');
        $response->assertSee('Profil');
        $response->assertDontSee('aria-disabled="true"', false);
        $response->assertSee(route('admin.tenants.index'), false);
        $response->assertSee(route('admin.finance.index'), false);
        $response->assertSee(route('admin.complaints.index'), false);
        $response->assertSee(route('admin.profile.index'), false);
        $response->assertSee('Kost koStay');
        $response->assertSee('Logout');

        // Summary cards tanpa greeting section
        $response->assertDontSee('Selamat pagi');
        $response->assertDontSee('Selamat siang');
        $response->assertDontSee('Selamat sore');
        $response->assertDontSee('Selamat malam');

        // Data kamar konsisten: 30 total, 7 terisi, 21 kosong, 2 status lain; penghuni aktif sesuai DB (1 orang, bukan disamakan 7)
        $response->assertSee('1 orang');
        $response->assertSee('30 kamar');
        $response->assertSee('7 kamar');
        $response->assertSee('21 kamar');
        $response->assertSee('20 Standar');
        $response->assertSee('10 Eksklusif');
        $response->assertSee('2 status lain');

        // Bagian utama dashboard (tanpa 3 tombol navigasi cepat di bawah)
        $response->assertSee('Ringkasan Keluhan');
        $response->assertSee('Tagihan Belum Lunas');
        $response->assertSee('Keluhan Terbaru');
        $response->assertDontSee('Kelola Penghuni');
        $response->assertDontSee('Laporan Keuangan');
        $response->assertDontSee('Tindak Lanjut Keluhan');
        $response->assertDontSee('Data Contoh');
    }

    public function test_all_owner_subpages_render_and_admin_can_verify_invoice_and_update_complaint(): void
    {
        $admin = $this->createAdmin();

        $tenant1 = User::create([
            'name' => 'Panji Setiadarma',
            'email' => 'panji@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '089876543210',
            'role' => 'tenant',
        ]);
        $tenant2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '087712345678',
            'role' => 'tenant',
        ]);

        $room1 = Room::create([
            'room_number' => 'B01',
            'room_type' => 'Eksklusif',
            'monthly_price' => 2000000,
            'status' => 'Terisi',
            'facilities' => 'AC Inverter, Water Heater',
        ]);
        $room2 = Room::create([
            'room_number' => 'A03',
            'room_type' => 'Standar',
            'monthly_price' => 1550000,
            'status' => 'Terisi',
            'facilities' => 'Kipas Angin',
        ]);

        $c1 = RentalContract::create([
            'user_id' => $tenant1->id,
            'room_id' => $room1->id,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-31',
            'deposit_amount' => 500000,
            'status' => 'Aktif',
        ]);
        $c2 = RentalContract::create([
            'user_id' => $tenant2->id,
            'room_id' => $room2->id,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-31',
            'deposit_amount' => 500000,
            'status' => 'Aktif',
        ]);

        $inv1 = Invoice::create([
            'contract_id' => $c1->id,
            'invoice_code' => 'INV-202612-0001',
            'period_month' => 12,
            'period_year' => 2026,
            'amount_due' => 2000000,
            'due_date' => '2026-11-25',
            'status' => 'Belum Lunas',
        ]);
        Invoice::create([
            'contract_id' => $c2->id,
            'invoice_code' => 'INV-202612-0002',
            'period_month' => 12,
            'period_year' => 2026,
            'amount_due' => 1550000,
            'due_date' => '2026-12-05',
            'status' => 'Lunas',
        ]);

        $comp1 = Complaint::create([
            'user_id' => $tenant1->id,
            'room_id' => $room1->id,
            'title' => 'AC Kurang Dingin',
            'description' => 'Mohon cek freon AC.',
            'status' => 'Diajukan',
        ]);
        Complaint::create([
            'user_id' => $tenant2->id,
            'room_id' => $room2->id,
            'title' => 'Keran Bocor',
            'description' => 'Keran kamar mandi menetes.',
            'status' => 'Diproses',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->assertSee('2 orang')->assertSee('Rp 1.550.000');
        $this->actingAs($admin)->get('/admin/penghuni')->assertStatus(200)->assertSee('Panji Setiadarma');
        $this->actingAs($admin)->get('/admin/keuangan')->assertStatus(200)->assertSee('INV-202612-0001')->assertSee('INV-202612-0002');
        $this->actingAs($admin)->get('/admin/keuangan?status=Terlambat')->assertStatus(200)->assertSee('INV-202612-0001')->assertDontSee('INV-202612-0002');
        $this->actingAs($admin)->get('/admin/keuangan?status=Lunas')->assertStatus(200)->assertSee('INV-202612-0002')->assertDontSee('INV-202612-0001');
        $this->actingAs($admin)->get('/admin/keluhan')->assertStatus(200)->assertSee('AC Kurang Dingin')->assertSee('Keran Bocor');
        $this->actingAs($admin)->get('/admin/keluhan?status=Diajukan')->assertStatus(200)->assertSee('AC Kurang Dingin')->assertDontSee('Keran Bocor');
        $this->actingAs($admin)->get('/admin/keluhan?status=Diproses')->assertStatus(200)->assertSee('Keran Bocor')->assertDontSee('AC Kurang Dingin');
        $this->actingAs($admin)->get('/admin/profil')->assertStatus(200)->assertSee('Ibu Sri Wahyuni');

        $this->actingAs($admin)
            ->post("/admin/keuangan/tagihan/{$inv1->id}/verifikasi")
            ->assertRedirect();
        $this->assertEquals('Lunas', $inv1->fresh()->status);

        $this->actingAs($admin)
            ->patch("/admin/keluhan/{$comp1->id}/status", ['status' => 'Selesai'])
            ->assertRedirect();
        $this->assertEquals('Selesai', $comp1->fresh()->status);

        $this->actingAs($admin)
            ->put('/admin/profil', [
                'name' => 'Ibu Sri Wahyuni Updated',
                'email' => 'sri@kostay.com',
                'phone_number' => '081299998888',
            ])
            ->assertRedirect();
        $this->assertEquals('Ibu Sri Wahyuni Updated', $admin->fresh()->name);
    }

    public function test_admin_can_update_password_and_create_tenant_account_with_optional_room_contract(): void
    {
        $admin = $this->createAdmin();

        $availableRoom = Room::create([
            'room_number' => 'A05',
            'room_type' => 'Standar',
            'monthly_price' => 1550000,
            'status' => 'Tersedia',
            'facilities' => 'Kipas Angin, Kamar Mandi Dalam',
        ]);

        // Pastikan halaman profil bersih dari elemen preview/rute akses/mode admin utama
        $profileResponse = $this->actingAs($admin)->get('/admin/profil');
        $profileResponse->assertStatus(200)
            ->assertSee('Ubah Data')
            ->assertSee('Buat Akun Penghuni')
            ->assertDontSee('Preview Mode Penghuni')
            ->assertDontSee('Info Rute Akses')
            ->assertDontSee('Mode: Admin Utama');

        // Ganti password gagal jika password lama salah
        $this->actingAs($admin)
            ->put('/admin/profil/password', [
                'current_password' => 'salah123',
                'new_password' => 'newsecret123',
                'new_password_confirmation' => 'newsecret123',
            ])
            ->assertSessionHasErrors('current_password');

        // Ganti password berhasil dengan password lama valid
        $this->actingAs($admin)
            ->put('/admin/profil/password', [
                'current_password' => 'password123',
                'new_password' => 'newsecret123',
                'new_password_confirmation' => 'newsecret123',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertTrue(Hash::check('newsecret123', $admin->fresh()->password));

        // Buat akun penghuni + langsung tetapkan kamar kosong & kontrak sewa aktif
        $this->actingAs($admin)
            ->post('/admin/profil/penghuni', [
                'tenant_name' => 'Dion Arya Wijaya',
                'tenant_email' => 'dion@kostay.com',
                'tenant_phone' => '085690123303',
                'tenant_password' => 'tenant1234',
                'tenant_password_confirmation' => 'tenant1234',
                'room_id' => $availableRoom->id,
                'start_date' => '2026-12-01',
                'end_date' => '2027-12-01',
                'deposit_amount' => 500000,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $tenant = User::where('email', 'dion@kostay.com')->first();
        $this->assertNotNull($tenant);
        $this->assertEquals('tenant', $tenant->role);
        $this->assertEquals('Terisi', $availableRoom->fresh()->status);
        $this->assertDatabaseHas('rental_contracts', [
            'user_id' => $tenant->id,
            'room_id' => $availableRoom->id,
            'status' => 'Aktif',
        ]);
    }
}
