# Product Requirements Document (PRD) — koStay

**Nama Produk:** **koStay** *(Sistem Informasi Showcase, Manajemen Hunian, dan Pembayaran Kost)*  
**Proyek:** Tugas Besar Mata Kuliah Implementasi Perangkat Lunak (IPL)  
**Institusi:** Program Studi S1 Teknik Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani (UNJANI) — Kelas C (2026)  
**Tim Pengembang (Kelompok 4):**
- **2450081071** — Khansa Humaira Sugiharto
- **2450081076** — Insan Najib
- **2450081083** — Siti Aulia Rahman
- **2450081084** — Naila Putri Ramadhani
- **2450081087** — Panji Setiadarma

**Versi Dokumen:** v1.1 — 15 Des 2026 (disinkronkan dengan implementasi commit `8355c1d`)

**Dokumen Referensi:**
- *Software Requirements Specification (SRS)* — *KostPay / Kost Pondok Khasanah*
- *Software Design Description (SDD)* — *KostPay / Kost Pondok Khasanah*
- Dokumentasi Teknis & Implementasi Aktual Repositori `Tubes_ipl_kel-4`

> [!NOTE]
> **Prinsip Penyelarasan Dokumen:**  
> Dokumen SRS dan SDD disusun pada fase awal perancangan dengan nama awal *KostPay — Kost Pondok Khasanah*. Dalam proses implementasi, produk berkembang menjadi **koStay** dengan sejumlah penyesuaian pada skema basis data, katalog kamar, alur UI, dan batasan teknis. Sesuai kesepakatan pengembangan, **PRD ini disusun mengikuti implementasi sistem yang sudah berjalan**, sementara fitur dari SRS/SDD yang belum dibangun dicatat sebagai *Backlog / Fase Pengembangan Lanjutan*.

---

## 1. Ringkasan Eksekutif & Visi Produk

### 1.1 Latar Belakang Masalah
Pengelolaan operasional kost secara konvensional menghadapi tiga kendala utama:
1. **Pendataan terpisah/manual:** Informasi ketersediaan kamar, identitas penghuni, dan masa berlaku kontrak sewa sulit dipantau secara *real-time*.
2. **Transaksi sewa tidak terintegrasi:** Pencatatan tagihan bulanan, pengumpulan bukti transfer, dan rekapitulasi kas masuk/tunggakan rentan selisih atau tercecer.
3. **Aduan fasilitas lambat tertangani:** Laporan kerusakan kamar dari penghuni melalui chat personal sering tenggelam dan tidak memiliki riwayat status penanganan.

### 1.2 Visi & Tujuan Produk
**koStay** adalah platform web terpusat (*dedicated single-property system*) untuk:
1. **Calon Penghuni (Publik):** Menyediakan *showcase* informasi kost yang transparan (foto kamar tidur & kamar mandi aktual, rincian fasilitas, tarif, dan status ketersediaan tiap nomor kamar *real-time* tanpa login) serta akses cepat konsultasi/survei via WhatsApp.
2. **Penghuni Kost (Tenant):** Menyediakan portal personal untuk memantau kontrak & kamar, melihat rincian tagihan bulanan beserta tenggat waktunya, mengunggah bukti pembayaran, serta mengajukan dan melacak tiket keluhan fasilitas.
3. **Pemilik Kost (Admin):** Menyediakan panel manajemen untuk memantau tingkat okupansi unit, melihat daftar penghuni dan kontrak, memverifikasi pelunasan tagihan berbasis kas riil, menindaklanjuti status tiket keluhan, dan mengelola profil akun pengelola.

---

## 2. Penyelarasan SRS & SDD terhadap Implementasi Aktual

Tabel berikut mendokumentasikan penyesuaian resmi dari rancangan awal SRS/SDD agar selaras 100% dengan sistem **koStay** yang telah dibangun:

| Aspek | Rancangan Awal (SRS / SDD) | Implementasi Aktual (Standar PRD Resmi) |
| :--- | :--- | :--- |
| **Identitas & Branding** | KostPay — Kost Pondok Khasanah | **koStay** (*Modern Living*) |
| **Arsitektur Sistem** | Clean Architecture 3-Tier dengan endpoint REST API `/api/v1/*` | **Monolithic MVC Laravel 13** menggunakan Web Routes (`routes/web.php`), Controller, Service (`OwnerDashboardService`), Eloquent ORM, dan Blade + Tailwind CSS |
| **Database Engine** | PostgreSQL / MySQL | **MySQL** (`kostay_db` pada XAMPP lokal; SQLite `:memory:` untuk automated test) |
| **Kapasitas & Tipe Kamar** | 15 kamar (`01`–`15`), tipe `Standar` / `VIP` (atau `Standar`, `VIP`, `VVIP`) | **30 kamar (`A01`–`A20` & `B01`–`B10`)**, 2 tipe: **`Standar`** (20 unit, Rp 1.550.000/bln) & **`Eksklusif`** (10 unit, Rp 2.000.000/bln) |
| **Pembeda Fasilitas Utama** | Kamar mandi dalam, AC, Wi-Fi | Seluruh kamar memiliki **Kamar Mandi Dalam, Mini Dapur Pribadi, Exhaust Blower, Perabot Lengkap, dan WiFi 512 Mbps (Multi-AP Mesh)**. Pembeda utama: Tipe Standar memakai **Kipas Angin Dinding & Shower Reguler**, sedangkan Tipe Eksklusif dilengkapi **AC Inverter & Water Heater** |
| **Autentikasi** | Login dengan email/nomor HP + issue session token API | Web Session Login (`email` + `password` + *Remember Me*) dengan Laravel Auth & middleware RBAC `EnsureRole` (`admin`, `tenant`) |
| **Skema Kolom & Enum DB** | `role`: `pemilik/penghuni`; `invoices`: `base_amount` + `utility_fee` + `total_amount`, `unpaid/pending/paid`; `payments`: ada `amount_paid` & `status` | `role`: **`admin`/`tenant`**; `invoices`: **`invoice_code`, `period_month`, `period_year`, `amount_due`, `due_date`, status `Belum Lunas`/`Menunggu Verifikasi`/`Lunas`**; `payments`: **`payment_date`, `payment_method` (`Transfer Bank`/`QRIS`, sejak migrasi `2026_12_14_000001`), `proof_file`, `verified_by`** |
| **Unggah Bukti Bayar** | Format gambar maks. **2 MB** | Format **`JPG`, `JPEG`, `PNG`, atau `PDF` maksimal 4 MB** (`payments` disk `public`) |
| **Keluhan Fasilitas** | Ada field kategori (`Kamar/Umum`), catatan teknisi, dan rating penghuni | Field aktual: **`title`, `description`, `photo_path` (opsional, JPG/PNG maks. 4 MB)**, dan `status` (`Diajukan`, `Diproses`, `Selesai`) |
| **Showcase Publik (`/`)** | Foto bangunan, aturan jam malam, peta alamat interaktif | Hero showcase, 6 kartu fasilitas, **2 Card Pilihan Kamar** (foto kamar tidur & kamar mandi tepat di bawahnya), **Pop-up Modal Denah Nomor Kamar Real-time**, Keunggulan, FAQ, CTA WhatsApp, & Footer |
| **Navigasi Admin & Fitur Lanjutan** | Seluruh CRUD kamar/kontrak/tagihan, penolakan bayar, kuitansi PDF, & export laporan PDF/Excel langsung aktif | **Diperbarui 15 Des 2026:** kelima menu sidebar admin sudah aktif; sub-halaman Penghuni, Keuangan, Keluhan, & Profil dapat diakses langsung. Struk pembayaran digital siap cetak sudah tersedia. CRUD Kamar/Kontrak/Generate Invoice, pratinjau & penolakan bukti bayar, serta export PDF/Excel masih **Backlog Fase Lanjutan** |
| **Metode Pembayaran** | Transfer bank manual | **`Transfer Bank` & `QRIS`** (`payments.payment_method`); metode `Kas/Tunai` dihapus pada migrasi `2026_12_14_000001` |
| **Panduan & Tracking Pembayaran** | Tidak dirancang pada SRS/SDD | **`/dashboard/pembayaran`** — panduan metode bayar, tracking status tagihan, daftar seluruh tagihan, dan mode demo bila belum ada tagihan |
| **Struk Pembayaran Digital** | Kuitansi PDF (belum ada di v1.0) | **`/dashboard/tagihan/{invoice}/struk`** — struk siap cetak (CSS `@media print`), kode `STRUK-<invoice_code>` |
| **Form Pengajuan Penghuni** | Hanya tiket keluhan fasilitas | **`/dashboard/pengajuan`** — 6 jenis pengajuan (keterlambatan bayar s.d. izin keluar/pindah kost) yang tersimpan ke tabel `complaints` |
| **Kategori Keluhan** | Field kategori `Kamar/Umum`, catatan teknisi, rating penghuni | **6 kategori tetap** (Kerusakan Fasilitas Kamar, Air dan Kamar Mandi, Listrik dan Penerangan, Wi-Fi/Internet, Keamanan dan Ketertiban, Lainnya) disimpan pada kolom `title`; catatan teknisi & rating belum ada |

---

## 3. Pengguna, Peran, dan Matriks Hak Akses (RBAC)

Sistem membagi pengguna menjadi **3 tingkat akses**:

| Aktor / Peran | Autentikasi | Deskripsi & Kewenangan Utama |
| :--- | :--- | :--- |
| **Pengunjung Publik** | Tanpa Login (`guest`) | Melihat profil koStay, daftar fasilitas, perbandingan 2 tipe kamar, ketersediaan nomor kamar *real-time* (melalui modal), FAQ, informasi kontak, serta menghubungi pengelola via WhatsApp. |
| **Penghuni Kost (`tenant`)** | Login (`auth`, `role:tenant`) | Mengakses portal `/dashboard/*`: melihat detail kontrak & kamar yang ditempati, memantau tenggat & daftar tagihan, mengunggah bukti pembayaran, serta membuat & memantau tiket keluhan fasilitas. |
| **Pemilik Kost (`admin`)** | Login (`auth`, `role:admin`) | Mengakses panel `/admin/*`: memantau KPI properti (okupansi, penghuni aktif, pemasukan kas riil, keluhan), melihat daftar penghuni & peta status 30 kamar, memverifikasi pelunasan tagihan, memperbarui status tiket keluhan, dan mengubah profil/password admin. |

### Matriks Kewenangan Fitur

| Fungsi / Fitur Sistem | Publik | Penghuni (`tenant`) | Pemilik (`admin`) |
| :--- | :---: | :---: | :---: |
| Melihat Landing Page, Fasilitas, & Ketersediaan Kamar | ✅ | ✅ | ✅ |
| Menghubungi Pengelola via Tautan WhatsApp | ✅ | ✅ | ✅ |
| Login & Logout Portal | ✅ (`/login`) | ✅ (`/logout`) | ✅ (`/logout`) |
| Mengakses Beranda Penghuni (`/dashboard`) | ❌ | ✅ | ❌ *(redirect ke `/`)* |
| Melihat Tagihan Pribadi & Unggah Bukti Bayar | ❌ | ✅ *(milik sendiri)* | ❌ |
| Mengajukan & Memantau Tiket Keluhan Pribadi | ❌ | ✅ | ❌ |
| Memantau Panduan Pembayaran & Tracking Tagihan (`/dashboard/pembayaran`) | ❌ | ✅ | ❌ |
| Melihat Detail Tagihan & Struk Digital (`/dashboard/tagihan/{invoice}`, `/struk`) | ❌ | ✅ *(milik sendiri)* | ❌ |
| Mengirim Form Pengajuan Penghuni (`/dashboard/pengajuan`) | ❌ | ✅ | ❌ |
| Melihat Dashboard Rekapitulasi Properti (`/admin/dashboard`) | ❌ | ❌ *(redirect ke `/dashboard`)* | ✅ |
| Melihat Daftar Penghuni & Peta Kamar (`/admin/penghuni`) | ❌ | ❌ | ✅ |
| Verifikasi Tagihan Menjadi Lunas (`/admin/keuangan`) | ❌ | ❌ | ✅ |
| Memperbarui Status Tiket Keluhan (`/admin/keluhan`) | ❌ | ❌ | ✅ |
| Mengubah Profil & Kata Sandi Pemilik (`/admin/profil`) | ❌ | ❌ | ✅ |

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1 Modul Publik & Showcase (`PRD-PUB`)

#### **PRD-PUB-01 — Halaman Utama & Showcase Properti koStay (`/`)**
- **Status:** ✅ Sudah Diimplementasikan (`routes/web.php`, `resources/views/landing.blade.php`)
- **Aktor:** Pengunjung Publik
- **Spesifikasi Fungsional:**
  1. Navbar *glassmorphism* tetap (*sticky*) dengan navigasi ke bagian Beranda, Fasilitas, Pilihan Kamar, Benefit, FAQ, serta tombol CTA **Masuk Portal** (`/login`).
  2. **Hero Section:** Menampilkan proposisi nilai koStay, highlight keunggulan (*100% Full Furnished*, *512 Mbps Multi-AP Mesh*, *24 Jam CCTV & Akses Kunci*, *Portal Web Invoice & Komplain*), CTA eksplor kamar, dan CTA tanya via WhatsApp.
  3. **Grid Fasilitas (6 Kartu):** Menampilkan informasi *Full Furnished & Prabot Lengkap*, *Kamar Mandi Dalam & Water Heater*, *AC Inverter & Ventilasi Sejuk*, *Internet WiFi Dedicated 512 Mbps (Mesh Multi-AP)*, *Mini Dapur Pribadi & Sink Cuci*, dan *Exhaust Blower & Udara Segar*.
  4. **Pilihan Tipe Kamar (2 Card Utama — Dinamis dari Database):**
     - **Card 1 — Tipe Standar (`A01`–`A20`, 20 Unit):** Menampilkan foto kamar tidur di atas (`type1_room.jpg`) dan foto kamar mandi dalam di bawahnya (`type1_bathroom.jpg`) dengan rasio aspek penuh (`510/339` & `510/338`) tanpa terpotong, tarif **Rp 1.550.000 / bln**, serta badge jumlah kamar kosong *real-time* dari tabel `rooms`.
     - **Card 2 — Tipe Eksklusif (`B01`–`B10`, 10 Unit):** Menampilkan foto kamar tidur ber-AC di atas (`type2_room.jpg`) dan foto kamar mandi ber-Water Heater di bawahnya (`type2_bathroom.jpg`), ribbon **AC + Heater**, tarif **Rp 2.000.000 / bln**, dan badge jumlah kamar kosong *real-time*.
  5. **Modal Interaktif Detail & Ketersediaan Kamar (`#roomModal`):** Saat salah satu kartu diklik, modal menampilkan pratinjau ganda foto kamar & kamar mandi, deskripsi lengkap, chip fasilitas, serta grid seluruh nomor kamar (`A01`–`A20` atau `B01`–`B10`) dengan indikator warna status (**Kosong**, **Terisi**, **Perbaikan**). Pengunjung dapat memilih nomor kamar kosong untuk langsung menghasilkan tautan pesan WhatsApp pengelola berisi nomor kamar pilihan.
  6. **Bagian Benefit, FAQ, & Footer:** Menyajikan keunggulan hunian, jawaban atas pertanyaan umum (cara sewa, nominal deposit Rp 500.000, pelaporan kerusakan, dan jadwal jatuh tempo), serta kontak resmi pengelola.

---

### 4.2 Modul Autentikasi & RBAC (`PRD-AUTH`)

#### **PRD-AUTH-01 — Autentikasi Pengguna & Pengalihan Berbasis Peran (`/login`, `/logout`)**
- **Status:** ✅ Sudah Diimplementasikan (`AuthController.php`, `EnsureRole.php`, `bootstrap/app.php`, `resources/views/auth/login.blade.php`)
- **Aktor:** Pengunjung, Penghuni (`tenant`), Pemilik (`admin`)
- **Spesifikasi Fungsional:**
  1. Form login membutuhkan input **`email`** (valid email) dan **`password`** (string) dengan opsi checkbox **`Ingat saya`** (*remember token*) dan tombol *show/hide password*.
  2. Tampilan login menggunakan desain *glassmorphism* gelap sesuai palet koStay serta menyediakan modal bantuan **Lupa Password** dan **Hubungi Pengelola (Belum Punya Akun)** yang terhubung ke WhatsApp Admin (`admin@kostay.com` / `0812-3456-7890`).
  3. Setelah kredensial valid:
     - Akun dengan `role === 'admin'` diarahkan ke `route('admin.dashboard')` (`/admin/dashboard`).
     - Akun dengan `role === 'tenant'` diarahkan ke `route('tenant.dashboard')` (`/dashboard`).
  4. Jika login gagal, sistem menampilkan pesan kesalahan validasi berbahasa Indonesia (`"Email atau kata sandi yang Anda masukkan salah."`) dan mempertahankan input email.
  5. Middleware `EnsureRole` melindungi seluruh route `/dashboard/*` dan `/admin/*`:
     - Tamu (*guest*) diarahkan ke `/login`.
     - Pengguna yang tidak sesuai perannya diarahkan kembali (penghuni ke `/dashboard`, admin ke `/`).
  6. Proses logout (`POST /logout`) mengakhiri sesi, menginvalidasi session, dan meregenerasi CSRF token sebelum kembali ke `/login`.

---

### 4.3 Modul Portal Penghuni / Tenant (`PRD-TEN`)

#### **PRD-TEN-01 — Beranda Portal Penghuni (`/dashboard`)**
- **Status:** ✅ Sudah Diimplementasikan (`TenantDashboardController::index`, `layouts/tenant.blade.php`, `tenant/dashboard.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Sidebar navigasi responsif menampilkan identitas akun, nomor & tipe kamar aktif, badge jumlah tagihan belum lunas, badge jumlah keluhan aktif, informasi tanggal jatuh tempo bulanan, tautan kembali ke beranda publik, dan tombol Logout.
  2. **Ringkasan 3 Kolom Atas:**
     - *Tanggal Masuk Kost* & nomor/tipe kamar dari kontrak aktif (atau terbaru).
     - *Tenggat Pembayaran* beserta status hitung mundur dinamis (`X hari lagi`, `Jatuh tempo hari ini`, `Terlambat X hari`, `Bukti sedang diverifikasi`, atau `Sudah Lunas`).
     - Tombol cepat **`Ajukan + Bukti`** yang membuka modal unggah bukti pembayaran.
  3. **Kartu Tagihan Utama (`$featuredInvoice`):** Memprioritaskan tagihan berstatus `Belum Lunas`, lalu `Menunggu Verifikasi`, lalu tagihan terbaru. Menampilkan periode, kode invoice, nominal, rincian biaya kamar + layanan WiFi 512 Mbps & fasilitas, serta tombol **`Bayar Sekarang`**.
  4. **Kartu Informasi Kost & Kamar:** Menampilkan foto kamar sesuai tipe (`Eksklusif` atau `Standar`), daftar ringkas fasilitas, nama penghuni, kamar & tipe, tanggal masuk, dan tarif sewa bulanan.

#### **PRD-TEN-02 — Daftar Tagihan & Unggah Bukti Pembayaran (`/dashboard/tagihan`)**
- **Status:** ✅ Sudah Diimplementasikan (`TenantDashboardController::invoices`, `TenantDashboardController::payInvoice`, `tenant/invoices.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Ringkasan 3 metrik: *Total Belum Dibayar* (nominal & jumlah tagihan), *Menunggu Verifikasi*, dan *Tagihan Lunas*.
  2. Fitur **Pencarian** berdasarkan kode invoice (`q`) dan **Filter Status** (`Belum Lunas`, `Menunggu Verifikasi`, `Lunas`).
  3. **Unggah Bukti Pembayaran (`POST /dashboard/tagihan/{invoice}/bayar`):**
     - Validasi otorisasi ketat: hanya pemilik kontrak tagihan bersangkutan yang diizinkan membayar (jika bukan pemiliknya, sistem mengembalikan **HTTP 403**).
     - Menolak pembayaran ulang apabila status tagihan sudah `Lunas` atau `Menunggu Verifikasi`.
     - Input wajib: `payment_method` (`Transfer Bank` atau `QRIS`), `payment_date` (`date`), dan `proof_file` (`jpg`, `jpeg`, `png`, `pdf`, maks. **4 MB**). Metode `Kas/Tunai` sudah dihapus sejak migrasi 14 Des 2026, sehingga hanya `Transfer Bank` dan `QRIS` yang valid.
     - File disimpan di `storage/app/public/payments`, membuat baris baru pada tabel `payments` (`verified_by = null`), dan mengubah `invoices.status` menjadi **`Menunggu Verifikasi`**.

#### **PRD-TEN-03 — Tiket Keluhan & Perbaikan Fasilitas (`/dashboard/keluhan`)**
- **Status:** ✅ Sudah Diimplementasikan (`TenantDashboardController::complaints`, `TenantDashboardController::storeComplaint`, `tenant/complaints.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Penghuni dengan kontrak aktif dapat mengisi formulir keluhan: `category` **wajib** dipilih dari 6 kategori resmi (Kerusakan Fasilitas Kamar, Air dan Kamar Mandi, Listrik dan Penerangan, Wi-Fi/Internet, Keamanan dan Ketertiban, Lainnya) yang divalidasi dengan `Rule::in()` lalu disimpan ke kolom `title`; `description` (maks. 2000 karakter); dan `photo` opsional (`jpg`, `jpeg`, `png`, maks. **4 MB** disimpan pada `storage/app/public/complaints`).
  2. Sistem mengikat keluhan secara otomatis ke `user_id` pelapor dan `room_id` dari kontrak aktif dengan status awal **`Diajukan`**. Jika penghuni belum memiliki kontrak aktif, form disembunyikan dan sistem menampilkan pesan informasi.
  3. Kolom kanan menampilkan daftar riwayat tiket keluhan milik penghuni tersebut beserta badge status **`Diajukan`**, **`Diproses`**, atau **`Selesai`**.

---

#### **PRD-TEN-04 — Panduan Metode Pembayaran & Tracking Tagihan (`/dashboard/pembayaran`)** ✅
- **Status:** ✅ Sudah Diimplementasikan (`TenantDashboardController::paymentGuide`, `tenant/payment-detail.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Menampilkan panduan metode pembayaran resmi (**Transfer Bank** dan **QRIS**) beserta instruksi dan penanda metode aktif.
  2. Kartu tracking status tagihan (`Belum Lunas`, `Menunggu Verifikasi`, `Lunas`) untuk seluruh tagihan milik penghuni, diurutkan periode terbaru.
  3. Apabila penghuni belum memiliki tagihan sama sekali, halaman berjalan pada `isDemoMode` dan menampilkan contoh tagihan agar tetap informatif.

#### **PRD-TEN-05 — Detail Tagihan & Struk Pembayaran Digital (`/dashboard/tagihan/{invoice}`, `/struk`)** ✅
- **Status:** ✅ Sudah Diimplementasikan (`showInvoice`, `invoiceReceipt`, `tenant/payment-detail.blade.php`, `tenant/receipt.blade.php`, `tenant/partials/receipt-card.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Kartu detail per tagihan: periode, kode invoice, nominal, tenggat, sisa hari, rincian biaya, metode pembayaran, serta riwayat pembayaran dan nama verifikator.
  2. Halaman struk `STRUK-<invoice_code>` dengan tata letak siap cetak: CSS `@media print` menyembunyikan sidebar, topbar, dan tombol aksi; pengguna dapat menyimpannya sebagai PDF melalui dialog cetak browser.
  3. Otorisasi ketat: tagihan milik penghuni lain menghasilkan **HTTP 403**, baik pada halaman detail maupun struk (`test_tenant_cannot_view_another_tenants_invoice_detail_or_receipt`).

#### **PRD-TEN-06 — Form Pengajuan Penghuni (`/dashboard/pengajuan`)** ✅
- **Status:** ✅ Sudah Diimplementasikan (`createRequest`, `storeRequest`, `tenant/request-form.blade.php`)
- **Aktor:** Penghuni Kost (`tenant`)
- **Spesifikasi Fungsional:**
  1. Enam jenis pengajuan: *Pengajuan Keterlambatan Pembayaran*, *Perpanjangan Waktu Pembayaran*, *Pengajuan Perbaikan Kamar*, *Pengajuan Pindah Kamar*, *Pengajuan Izin Keluar / Pindah Kost*, dan *Pengajuan Lainnya*.
  2. Input wajib: `submission_type` (divalidasi `Rule::in()`), `description` (maks. 2000 karakter), dan `proof_file` (jpg/jpeg/png/pdf, maks. **5 MB**).
  3. Pengajuan disimpan ke tabel `complaints` dengan `title` = jenis pengajuan dan `status` = `Diajukan`, sehingga otomatis terpantau pada menu **Keluhan** penghuni dan panel admin.
  4. Pengajuan ditolak dengan pesan informasi bila penghuni belum memiliki kontrak kamar aktif.

### 4.4 Modul Portal Pemilik Kost / Admin (`PRD-OWN`)

#### **PRD-OWN-01 — Dashboard Ringkasan Pemilik Kost (`/admin/dashboard`)**
- **Status:** ✅ Sudah Diimplementasikan (`AdminDashboardController::index`, `OwnerDashboardService`, `admin/dashboard.blade.php`)
- **Aktor:** Pemilik Kost (`admin`)
- **Spesifikasi Fungsional:**
  1. Topbar memuat breadcrumb, tombol menu mobile, dropdown **Notifikasi Operasional** (tagihan menunggak & keluhan baru), serta avatar & nama pemilik kost.
  2. **4 Kartu Ringkasan Properti:**
     - *Penghuni Aktif*: Jumlah penyewa dengan kontrak berstatus `Aktif` (atau akun terdaftar sebagai fallback deskriptif).
     - *Total Kamar*: Total unit (`30 kamar`: `20 Standar`, `10 Eksklusif`).
     - *Kamar Terisi*: Jumlah unit berstatus `Terisi` beserta persentase okupansi.
     - *Kamar Kosong*: Jumlah unit berstatus `Tersedia` beserta rincian unit berstatus `Perbaikan` (`status lain`).
  3. **Kartu Ringkasan Keuangan:** Menampilkan pemasukan nyata (akumulasi tagihan `Lunas`), target pemasukan periode berjalan, persentase pencapaian, jumlah tagihan lunas vs belum lunas, dan tautan ke `/admin/keuangan`.
  4. **Kartu Ringkasan Keluhan:** Menampilkan total keluhan serta breakdown jumlah & persentase untuk *Menunggu* (`Diajukan`), *Diproses*, dan *Selesai*.
  5. **Preview Daftar Operasional & Quick Actions:** Menampilkan maksimal 5 *Tagihan Belum Lunas*, 4 *Keluhan Terbaru*, dan 3 tombol cepat (**Kelola Penghuni**, **Laporan Keuangan**, **Tindak Lanjut Keluhan**).
  6. **Transisi Data Sample vs Database Penuh:** Selama data invoice/keluhan di database masih minimal (`<= 1` invoice tanpa `Lunas` atau `<= 1` keluhan), layanan melengkapinya dengan *sample rows* berlabel non-database agar dashboard tetap informatif. Saat transaksi di database bertambah (`> 1` invoice atau ada `Lunas`; `> 1` keluhan), sistem beralih ke **100% data database aktual**.

> [!NOTE]
> **Status Sidebar Admin (`layouts/admin.blade.php`) — diperbarui 15 Des 2026:**  
> Seluruh menu sidebar admin (**Dashboard**, **Data Penghuni**, **Keuangan**, **Keluhan**, **Profil**) kini berupa tautan aktif 
> (`<a href="...">`) yang dibangun dari array `$navMenus` lengkap dengan penanda menu aktif serta badge jumlah keluhan menunggu. 
> Catatan placeholder `aria-disabled="true"` pada versi PRD sebelumnya sudah **tidak berlaku**.

#### **PRD-OWN-02 — Data Penghuni & Peta Status 30 Unit Kamar (`/admin/penghuni`)**
- **Status:** ✅ Sudah Diimplementasikan (`AdminDashboardController::tenants`, `admin/tenants.blade.php`)
- **Spesifikasi Fungsional:**
  1. Ringkasan 4 metrik: *Penghuni Aktif*, *Tipe Standar (20 Unit)*, *Tipe Eksklusif (10 Unit)*, dan *Total Unit Properti*.
  2. Tabel daftar akun penghuni (`role = 'tenant'`): menampilkan nama, email, kontak WhatsApp/HP, kamar & tipe dari kontrak terbaru, periode sewa, dan status (`Aktif` / `Belum Berkamar`).
  3. **Peta Status Unit Kamar (`A01`–`A20` & `B01`–`B10`):** Menampilkan grid visual status masing-masing dari 30 kamar (`Tersedia`, `Terisi`, `Perbaikan`) secara langsung dari database.

#### **PRD-OWN-03 — Keuangan, Filter Tagihan & Verifikasi Pembayaran (`/admin/keuangan`)**
- **Status:** ✅ Sudah Diimplementasikan (`AdminDashboardController::finance`, `AdminDashboardController::verifyInvoice`, `admin/finance.blade.php`)
- **Spesifikasi Fungsional:**
  1. 3 kartu ringkasan keuangan: *Pemasukan Periode*, *Sudah Lunas*, dan *Belum Lunas / Terlambat*.
  2. Filter status tagihan: `Semua`, `Terlambat`, `Belum Lunas`, `Lunas`.
  3. Tabel daftar tagihan beserta tombol **`Tandai Lunas`** (`POST /admin/keuangan/tagihan/{invoice}/verifikasi`) untuk tagihan dari database yang belum berstatus `Lunas`.
  4. Saat diverifikasi, sistem memperbarui `invoices.status = 'Lunas'` dan mengisi kolom `payments.verified_by` dengan ID admin yang melakukan verifikasi pada pembayaran terbaru invoice tersebut.

#### **PRD-OWN-04 — Manajemen Tiket Keluhan Penghuni (`/admin/keluhan`)**
- **Status:** ✅ Sudah Diimplementasikan (`AdminDashboardController::complaints`, `AdminDashboardController::updateComplaintStatus`, `admin/complaints.blade.php`)
- **Spesifikasi Fungsional:**
  1. 4 kartu metrik keluhan: *Total Keluhan*, *Menunggu*, *Sedang Ditangani*, dan *Selesai*.
  2. Filter berdasarkan status: `Semua`, `Diajukan` (*Menunggu*), `Diproses`, dan `Selesai`.
  3. Pengelola dapat mengubah status tiket keluhan database melalui dropdown (`Menunggu` / `Diproses` / `Selesai`) dan menekan tombol **`Simpan`** (`PATCH /admin/keluhan/{complaint}/status`).

#### **PRD-OWN-05 — Pengaturan Profil Pemilik Kost (`/admin/profil`)**
- **Status:** ✅ Sudah Diimplementasikan (`AdminDashboardController::profile`, `AdminDashboardController::updateProfile`, `admin/profile.blade.php`)
- **Spesifikasi Fungsional:**
  1. Menampilkan kartu ringkasan profil pemilik kost, nama properti (*Kost koStay*), kapasitas unit, dan rentang tarif sewa (`Rp1.550.000 – Rp2.000.000/bln`).
  2. Form pembaruan akun (`PUT /admin/profil`): mengubah `name`, `email` (unik kecuali milik user sendiri), `phone_number`, serta `password` opsional (minimal 8 karakter dengan konfirmasi `password_confirmation`).

---

## 5. Spesifikasi Data & Arsitektur Sistem Aktual

### 5.1 Arsitektur Aplikasi (MVC Monolitik)
- **Routing (`routes/web.php`):**
  - Publik: `GET /` (`home`)
  - Guest: `GET /login` (`login`), `POST /login` (`login.attempt`)
  - Authenticated: `POST /logout` (`logout`)
  - Tenant (`auth`, `role:tenant`, prefix `/dashboard`): `/`, `/pembayaran`, `/tagihan`, `/tagihan/{invoice}`, `/tagihan/{invoice}/struk`, `/tagihan/{invoice}/bayar` (`POST`), `/keluhan` (`GET`/`POST`), `/pengajuan` (`GET`/`POST`)
  - Admin (`auth`, `role:admin`, prefix `/admin`): `/dashboard`, `/penghuni`, `/keuangan`, `/keuangan/tagihan/{invoice}/verifikasi`, `/keluhan`, `/keluhan/{complaint}/status`, `/profil` (`GET`/`PUT`)
- **Layer Logika:** Controller (`AuthController`, `TenantDashboardController`, `AdminDashboardController`), Service (`OwnerDashboardService`), Middleware (`EnsureRole`), dan Model Eloquent (`User`, `Room`, `RentalContract`, `Invoice`, `Payment`, `Complaint`).

### 5.2 Skema Basis Data (6 Tabel Inti + Tabel Sistem Laravel)

1. **`users`**
   - `id` (PK), `name`, `email` (UNIQUE), `email_verified_at` (nullable), `password` (Hashed Bcrypt), `phone_number` (varchar 20, nullable), `role` (`enum: 'admin', 'tenant'`, default `'tenant'`), `remember_token`, `timestamps`.
   - *Tabel pendamping bawaan Laravel:* `password_reset_tokens`, `sessions`.
2. **`rooms`**
   - `id` (PK), `room_number` (varchar 10, UNIQUE), `room_type` (`enum: 'Standar', 'Eksklusif'`), `monthly_price` (decimal 12,2), `status` (`enum: 'Tersedia', 'Terisi', 'Perbaikan'`, default `'Tersedia'`), `facilities` (text, nullable), `timestamps`.
3. **`rental_contracts`**
   - `id` (PK), `user_id` (FK → `users.id`, `onDelete cascade`), `room_id` (FK → `rooms.id`, `onDelete restrict`), `start_date` (date), `end_date` (date), `deposit_amount` (decimal 12,2, default 0), `status` (`enum: 'Aktif', 'Selesai', 'Dibatalkan'`, default `'Aktif'`), `timestamps`.
4. **`invoices`**
   - `id` (PK), `contract_id` (FK → `rental_contracts.id`, `onDelete cascade`), `invoice_code` (varchar 50, UNIQUE), `period_month` (unsignedTinyInteger), `period_year` (year), `amount_due` (decimal 12,2), `due_date` (date), `status` (`enum: 'Belum Lunas', 'Menunggu Verifikasi', 'Lunas'`, default `'Belum Lunas'`), `timestamps`.
5. **`payments`**
   - `id` (PK), `invoice_id` (FK → `invoices.id`, `onDelete cascade`), `payment_date` (dateTime), `payment_method` (`enum: 'Transfer Bank', 'QRIS'` — diperbarui migrasi `2026_12_14_000001`), `proof_file` (varchar 255), `verified_by` (FK → `users.id`, nullable, `onDelete set null`), `timestamps`.
6. **`complaints`**
   - `id` (PK), `user_id` (FK → `users.id`, `onDelete cascade`), `room_id` (FK → `rooms.id`, `onDelete cascade`), `title` (varchar 255), `description` (text), `photo_path` (varchar 255, nullable), `status` (`enum: 'Diajukan', 'Diproses', 'Selesai'`, default `'Diajukan'`), `timestamps`.

### 5.3 Aturan Integritas Keuangan (Cash-Basis)
- Pemasukan kas nyata (`totalIncome`) **hanya** menjumlahkan `amount_due` dari invoice yang berstatus **`Lunas`**.
- Tagihan berstatus `Belum Lunas`, `Terlambat` (tampilan turunan dari `Belum Lunas` yang melewati `due_date`), atau `Menunggu Verifikasi` **tidak boleh** masuk ke dalam total kas masuk yang telah diterima.

---

## 6. Kebutuhan Non-Fungsional & Standar Antarmuka

### 6.1 Keamanan & Otorisasi
- **Hashing Kredensial:** Seluruh kata sandi disimpan menggunakan hashing standar Laravel (`Hash::make`, Bcrypt) dan tidak pernah disimpan dalam bentuk teks polos.
- **Proteksi Route & Resource:** Middleware `auth` dan `role` memisahkan akses `admin` dan `tenant`; aksi pembayaran tagihan memverifikasi kepemilikan kontrak (`(int) $invoice->contract?->user_id === (int) $user->id`) sebelum memproses data.
- **Keamanan Form & Unggahan:** Setiap form POST/PUT/PATCH dilindungi CSRF token; file bukti pembayaran dibatasi ekstensi `jpg,jpeg,png,pdf` dan foto keluhan `jpg,jpeg,png` maksimal `4096 KB` (4 MB).
- **Perlindungan Konfigurasi:** Kredensial database dan `APP_KEY` dibaca dari `.env` dan dikecualikan dari Git.

### 6.2 Antarmuka Pengguna (Design System koStay)
- **Palet Warna Resmi:**
  - Background Utama (`kostay-neutral`): `#0D191B`
  - Elevated Surface (`kostay-surface`): `#122124`
  - Card Background (`kostay-card`): `#16272B`
  - Border Card (`kostay-cardBorder`): `#20363B` / `#243C42`
  - Primary Accent (`kostay-primary`): `#EAA75D`
  - Secondary Accent (`kostay-secondary`): `#4E878C` (Light: `#72A4A8`)
  - Tertiary / Cream Highlight (`kostay-tertiary`): `#FBE6CD`
- **Tipografi:** `Plus Jakarta Sans` (Google Fonts).
- **Responsivitas:** Mendukung tampilan desktop dan perangkat mobile (*mobile-first responsive grids* serta laci sidebar *slide-over* pada layar kecil untuk portal Tenant maupun Admin).

### 6.3 Integritas & Ketelusuran Data
- Riwayat pembayaran dan tiket keluhan tidak dihapus fisik oleh pengguna akhir untuk menjaga rekam jejak transaksi dan pemeliharaan unit kamar.
- Penghapusan kamar yang memiliki kontrak sewa dilindungi oleh constraint foreign key `onDelete('restrict')`.

---

## 7. Ruang Lingkup di Luar Cakupan (*Out of Scope / Anti-Goals*)

Mengacu pada SRS dan `AGENT_INSTRUCTIONS.md`, koStay **tidak** dirancang untuk:
1. Menjadi marketplace / direktori agregator multi-kost (sistem dikhususkan untuk satu properti kost mandiri: **koStay**).
2. Menjadi sistem booking hotel harian/per jam atau jejaring sosial umum.
3. Menggunakan arsitektur *microservices* terdistribusi atau *raw SQL* yang di-hardcode langsung di controller.
4. Menyediakan fitur *self-registration* bebas untuk publik (akun penghuni ditetapkan/diberikan oleh pengelola).

---

## 8. Roadmap Fitur Belum Diimplementasikan (*Backlog Fase Lanjutan* dari SRS/SDD)

Daftar fitur berikut terdapat pada rancangan awal SRS/SDD. Statusnya diperbarui **15 Des 2026**: **BL-01 dan BL-07 sudah selesai**, **BL-06 selesai sebagian**, sedangkan sisanya masih menjadi backlog fase pengembangan lanjutan:

| ID Backlog | Kebutuhan di SRS / SDD | Keterangan Kondisi Saat Ini |
| :--- | :--- | :--- |
| **BL-01** | Aktivasi Link Sidebar Navigasi Admin | ✅ **SELESAI (15 Des 2026)** — kelima menu sidebar kini tautan aktif (`$navMenus` + `route()`) lengkap dengan penanda menu aktif dan badge keluhan. |
| **BL-02** | CRUD Master Data Kamar via UI Admin (`FR-OWN-01`) | Data 30 kamar saat ini diisi melalui `DatabaseSeeder`; belum ada halaman/form tambah kamar, edit tarif/fasilitas, ubah status kamar manual (`Tersedia`/`Terisi`/`Perbaikan`), maupun hapus kamar di UI Admin. |
| **BL-03** | CRUD Akun Penghuni & Kontrak Sewa via UI Admin (`FR-OWN-01`) | Pendaftaran penghuni baru (termasuk unggah KTP sesuai SRS Data Masukan) dan pembuatan/penutupan `rental_contracts` yang otomatis mengubah status kamar belum tersedia di UI Admin. |
| **BL-04** | Penerbitan Tagihan Bulanan (`invoices`) via UI Admin (`UC_CreateBills`) | Pembuatan invoice bulanan baru (manual/otomatis per kontrak aktif) belum tersedia di panel Admin. |
| **BL-05** | Preview Lampiran & Alasan Penolakan Pembayaran (`FR-OWN-02`) | Halaman `/admin/keuangan` saat ini menyediakan aksi `Tandai Lunas`, belum menampilkan pratinjau file `proof_file`, belum memiliki fitur tolak bukti bayar beserta alasan penolakan, dan halaman `/admin/keluhan` belum menampilkan `photo_path` keluhan atau catatan tindakan teknisi. |
| **BL-06** | Kuitansi Digital PDF & Ekspor Laporan (`FR-TEN-01`, `FR-OWN-02`, `FR-OWN-04`) | 🟡 **SEBAGIAN** — struk pembayaran digital siap cetak sudah tersedia (`/dashboard/tagihan/{invoice}/struk`, CSS `@media print`) dan dapat disimpan sebagai PDF lewat dialog cetak browser; **belum ada** PDF server-side (dompdf/maatwebsite belum terpasang) maupun ekspor laporan keuangan/okupansi PDF/Excel untuk admin. |
| **BL-07** | Sinkronisasi `ExampleTest.php` | ✅ **SELESAI (15 Des 2026)** — trait `RefreshDatabase` sudah ditambahkan; seluruh 22 test lulus (`php artisan test` → 22 passed, 194 assertions). |

---

## 9. Kriteria Penerimaan & Cakupan Pengujian

Aplikasi diverifikasi menggunakan PHPUnit Feature Tests yang telah tersedia di direktori `tests/Feature/`:
1. **`tests/Feature/Auth/LoginTest.php`:** Render halaman `/login` beserta palet warna resmi, login valid dengan pengalihan ke dashboard sesuai role, penolakan password invalid, dan logout aman.
2. **`tests/Feature/TenantDashboardTest.php`:** Proteksi guest (`/dashboard*`), login & tampilan beranda penghuni (kamar & invoice), daftar & unggah bukti pembayaran (perubahan status menjadi `Menunggu Verifikasi` dan pembuatan record `payments`), pencegahan pembayaran tagihan milik penghuni lain (`403`), serta pengajuan & daftar tiket keluhan.
3. **`tests/Feature/AdminDashboardTest.php`:** Proteksi guest & penolakan role `tenant` pada `/admin/*`, tampilan metrik dashboard pemilik kost dengan `DatabaseSeeder` (30 kamar, 7 terisi, 21 kosong, 2 perbaikan, 1 penghuni aktif sesuai DB, tanpa greeting section), akses sub-halaman admin, verifikasi pelunasan invoice, pembaruan status keluhan, dan pembaruan profil admin.

**Hasil eksekusi terakhir (15 Des 2026, basis commit `8355c1d`):** `php artisan test` → **22 passed, 194 assertions**, 0 gagal, durasi ±3,2 detik.
Pengujian tambahan yang ikut berjalan: `test_tenant_can_view_payment_methods_tracking_and_receipt`, `test_tenant_cannot_view_another_tenants_invoice_detail_or_receipt`, `test_tenant_can_pay_with_qris_and_cash_method_is_rejected`, `test_tenant_can_view_and_submit_request_form`, `test_request_form_validates_submission_type_and_proof_file`, dan `test_complaint_requires_valid_category`.


---

## 10. Riwayat Perubahan Dokumen

| Versi | Tanggal | Perubahan |
| :--- | :--- | :--- |
| **v1.0** | 8 Des 2026 | Baseline PRD mengikuti implementasi koStay: 40 poin fungsional (PUB, AUTH, TEN-01..03, OWN-01..05) + 10 NFR, dengan 7 item backlog SRS/SDD. |
| **v1.1** | 15 Des 2026 | Sinkronisasi dengan kode commit `8355c1d`: menambah **PRD-TEN-04** (panduan pembayaran & tracking), **PRD-TEN-05** (detail tagihan & struk digital), **PRD-TEN-06** (form pengajuan 6 jenis); metode bayar menjadi **Transfer Bank/QRIS**; 6 kategori keluhan; sidebar admin aktif (**BL-01 selesai**); **BL-06 sebagian**; **BL-07 selesai** (22 test lulus); migrasi `2026_12_14_000001` sudah dijalankan pada `kostay_db`; 3 berkas model statis warisan KostPay (`profile.php`, `profileibukos.php`, `profilepenghuni.php`) dihapus. |
