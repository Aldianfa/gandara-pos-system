# 🍞 Gandara Bakery - Order & POS Management System

Sistem manajemen penjualan kasir (Point of Sale) dan penjadwalan pemesanan (Pre-Order/Made by Order) terintegrasi yang dirancang khusus untuk toko roti UMKM. Aplikasi ini membantu menjembatani pencatatan kasir depan, antrean oven dapur produksi, hingga pelaporan keuangan terpusat bagi pemilik/admin.

## ✨ Fitur Utama

- **🔑 Manajemen Shift & Kas**:
  - Validasi saldo awal modal kasir sebelum melayani transaksi.
  - Rekonsiliasi saldo fisik akhir otomatis dengan perhitungan selisih/mismatch kas saat tutup shift.
  
- **🛒 Walk-in POS (Kasir Depan)**:
  - Pencatatan transaksi cepat dengan keranjang dinamis.
  - Cetak struk antrean otomatis terintegrasi langsung dengan status oven dapur.
  - Desain UI minimalis (Light Mode) yang intuitif untuk kasir.

- **📅 Penjadwalan Pre-Order / MBO (WhatsApp Booking)**:
  - Penentuan tanggal dan jam rencana pengambilan (*pickup*) roti.
  - Pembayaran bertahap: Pencatatan uang muka (Down Payment / DP) di awal, dan pelunasan sisa bayar saat produk diambil di toko.
  - Fitur ubah pesanan/roti di tempat sesaat sebelum diambil.

- **📊 Laporan & Statistik Penjualan (Halaman Admin)**:
  - Monitor total omzet bersih, uang masuk fisik (DP + Pelunasan), dan rasio transaksi.
  - Tabel peringkat 10 besar varian roti terlaris.
  - Jurnal audit shift kasir harian lengkap dengan selisih nominal kasir.
  
- **🎨 Branding Kustom**:
  - Halaman etalase depan (*landing page*) berdesain hangat bertema roti gandum murni.
  - Integrasi logo dinamis pada navbar utama dan cetak struk antrean.

## 🛠️ Stack Teknologi

- **Backend**: Laravel 11.x (PHP 8.2+)
- **Frontend**: Livewire 3.x, Tailwind CSS, Blade Templates
- **Database**: MySQL 8.x
- **Build Tool**: Vite

## 🚀 Cara Instalasi

1. Clone repositori ini:
   ```bash
   git clone https://github.com/username/pos-booking-management-system.git
   cd pos-booking-management-system
