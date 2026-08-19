# Implementation Plan - Gandara BMS: Bakery Order & POS Management System

Dokumen ini mendokumentasikan langkah-langkah implementasi (fase-fase development) per fitur/module untuk Gandara BMS dengan pola arsitektur **Service-Repository** (Contract -> Repository -> Service -> Livewire -> View) di Laravel 13, Livewire, dan MySQL.

---

## 📅 Rencana Pengembangan per Module (Step-by-Step)

### 🔴 FASE 1: Setup Proyek & Database (SELESAI)
- [x] **1.1 Konfigurasi Environment & DB**
  - Mengarahkan ke database MySQL `pos-booking-management-system`.
- [x] **1.2 Setup Autentikasi**
  - Menginstal Laravel Breeze (Blade/Livewire stack) untuk menyediakan sistem login.
- [x] **1.3 Membuat Migrasi Database (Sesuai ERD)**
  - Outlets, Users (enum role: ADMIN, KASIR, BAKER), Product Categories, Products, Customers, Shifts, Orders, Order Items, Payments.
- [x] **1.4 Database Seeding**
  - Seeders untuk data dummy awal (Outlets, Users, Categories, Products, Customers).

---

### 🔑 MODULE 1: Shift & Authentication Management
Tujuan: Mengelola login staff berdasarkan role, pembukaan shift kasir (input saldo awal), dan penutupan shift (input saldo akhir).

- [x] **M1.1 Domain Layer (Shift)**
  - Contract: `App\Contracts\Repositories\ShiftRepositoryInterface`
  - Repository: `App\Repositories\EloquentShiftRepository`
  - Service: `App\Services\ShiftService` (logika bisnis `openShift`, `closeShift`, cek status shift aktif kasir).
- [x] **M1.2 Register Service Binding**
  - Daftarkan repository di `App\Providers\RepositoryServiceProvider`.
- [x] **M1.3 UI & Livewire (Buka/Tutup Shift)**
  - Halaman Dashboard Kasir untuk mendeteksi apakah shift sudah dibuka. Jika belum, tampilkan form Buka Shift (Input Saldo Awal).
  - Fitur Tutup Shift (Kasir menginput saldo fisik akhir).
  - Batasan Role: Kasir/Admin bisa mengelola shift, Baker tidak.

---

### 🗂️ MODULE: Master Data Management (SELESAI)
Tujuan: Admin dapat mengelola entitas master (Outlets, Categories, Products, Customers, Users/Staff) melalui CRUD interaktif.

- [x] **M_MD.1 Domain Layer (Contracts, Repositories, Services)**
  - Contracts & Repositories: `Outlet`, `ProductCategory`, `Product`, `Customer`, `User`.
  - Services: `OutletService`, `ProductCategoryService`, `ProductService`, `CustomerService`, `UserService`.
  - Binding terdaftar di `RepositoryServiceProvider`.
- [x] **M_MD.2 Livewire CRUD Components & Views**
  - CRUD Outlet (`master/outlets`)
  - CRUD Kategori Produk (`master/categories`)
  - CRUD Produk (`master/products`)
  - CRUD Pelanggan (`master/customers`)
  - CRUD Staff & Hak Akses (`master/users`)
- [x] **M_MD.3 Routing & Navigation Links**
  - Menu Navigasi dinamis (hanya muncul untuk akun bertipe `ADMIN`).

---

### 🛒 MODULE 2: Walk-In POS (Kasir Penjualan Langsung)
Tujuan: Kasir bisa melayani pembelian langsung di toko (Walk-in), memilih produk, generate nomor antrean otomatis, dan bayar lunas langsung.

- [x] **M2.1 Domain Layer (Products & Orders Walk-in)**
  - Contracts: `ProductRepositoryInterface`, `OrderRepositoryInterface`
  - Repositories: `EloquentProductRepository`, `EloquentOrderRepository`
  - Service: `OrderService` (fungsi `createWalkInOrder` -> auto-generate `queue_number` format `A001` dst, resep snapshot `product_name` & `unit_price`, set status order `WAITING` dan status bayar `PAID`).
- [x] **M2.2 UI POS (Livewire POS)**
  - Layout POS Kasir: Panel kiri (katalog produk dengan filter kategori & search), Panel kanan (keranjang belanja, input cash received, tombol bayar).
  - Integrasi Shift: Mencegah kasir membuat transaksi sebelum membuka shift.
  - Cetak struk/nomor antrean sederhana di screen setelah transaksi sukses.

---

### 📅 MODULE 3: Pre-Order / MBO (Made by Order) Management
Tujuan: Staff mencatat pesanan pre-order masuk via WhatsApp untuk pickup di masa depan, mendukung pencatatan data customer, DP (Down Payment), dan estimasi waktu pickup.

- [x] **M3.1 Domain Layer (Customers & Payments MBO)**
  - Contracts: `CustomerRepositoryInterface`, `PaymentRepositoryInterface`
  - Repositories: `EloquentCustomerRepository`, `EloquentPaymentRepository`
  - Service: `OrderService` (fungsi `createPreOrder` -> status default `SCHEDULED`, tanpa queue number, hitung total) & `PaymentService` (catat payment tipe `DP` atau `FULL_PAYMENT` / `SETTLEMENT`, update otomatis `payment_status` order menjadi `PARTIAL` atau `PAID` secara derived).
- [x] **M3.2 UI Scheduler Pre-Order (Livewire)**
  - Halaman kelola customer (cari atau tambah baru).
  - Form Pembuatan Pre-Order MBO: tanggal pickup, jam pickup, pilihan produk, pencatatan pembayaran DP, dan metode bayar (CASH, QRIS, TRANSFER).

---

### 🍳 MODULE 4: Baker Kitchen Dashboard (Antrean Dapur)
Tujuan: Memberikan visibilitas ke staff dapur (Baker) mengenai antrean produksi hari ini (Walk-in & MBO) dan menyelesaikan produksi.

- [/] **M4.1 Domain Layer (Kitchen Status Updates)**
  - Service: `OrderService` (fungsi `startProduction` -> status `WAITING`, `markAsReady` -> status `READY`, mencatat `ready_at`).
- [ ] **M4.2 UI Dapur Baker (Livewire)**
  - Halaman antrean dapur khusus role `BAKER` & `ADMIN`.
  - Pemisahan antrean: Walk-in (diurutkan berdasarkan nomor antrean) dan MBO (diurutkan berdasarkan jam pickup hari ini).
  - Tombol aksi "Mark as Ready" saat roti selesai diproduksi.

---

### 💰 MODULE 5: Cashier Dashboard & MBO Settlement
Tujuan: Kasir memantau antrean pesanan siap ambil (`READY Queue`), memanggil customer, melunasi pembayaran sisa DP (Settlement), dan menyerahkan pesanan.

- [x] **M5.1 Domain Layer (Settlement)**
  - Service: `PaymentService` (fungsi `processPayment` -> mencatat pelunasan, ubah `payment_status` ke `PAID`, ubah status order ke `COMPLETED`, mencatat `completed_at` & `completed_by`).
- [x] **M5.2 UI Dashboard Kasir (Livewire)**
  - Dashboard utama kasir memantau list order Walk-in Ready (siap panggil) dan list MBO hari ini yang siap diambil.
  - Tombol pelunasan untuk order MBO bertatus `PARTIAL` / `UNPAID` (kasir menginput nominal pelunasan, mencatat sisa bayar, cetak struk akhir).

---

### 📊 MODULE 6: Reports & Statistics
Tujuan: Admin/Owner dapat memantau pendapatan total, performa penjualan per outlet, produk terlaris, dan rincian transaksi kasir per shift.

- [x] **M6.1 Domain Layer & UI Laporan**
  - Rekapitulasi keuangan shift saat ditutup.
  - Laporan Penjualan (Harian, Bulanan, per Outlet, per Kategori).
  - Laporan Produk Terlaris.
