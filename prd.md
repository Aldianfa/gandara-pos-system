# Product Requirements Document (PRD)
## Gandara BMS — Bakery Order & POS Management System

**Versi:** 1.0 (MVP)
**Tanggal:** 19 Agustus 2026
**Status:** Draft untuk review

---

## 1. Ringkasan Produk

**Gandara BMS** bukan sekadar aplikasi kasir (POS) biasa. Produk ini adalah sistem manajemen order dan pembayaran untuk bisnis bakery yang beroperasi dengan dua jenis transaksi berbeda di banyak outlet sekaligus.

> **Positioning:**
> Mengelola order Walk-in dan Made by Order (MBO) di banyak outlet, mengatur Ready Queue produksi, serta mencatat pembayaran penuh maupun bertahap.

### 1.1 Latar Belakang Masalah

Gandara memiliki dua alur transaksi yang sangat berbeda karakteristiknya:

1. **Walk-in** — customer datang langsung, pesan, tunggu, bayar di kasir.
2. **Made by Order (MBO)** — customer memesan lewat WhatsApp untuk diambil di kemudian hari, sering dengan pembayaran bertahap (DP).

Kedua alur ini tidak bisa dipaksakan mengikuti satu flow status yang sama, dan pembayaran MBO tidak bisa disederhanakan menjadi status tunggal karena sifatnya bisa dicicil.

### 1.2 Tujuan Produk

- Memisahkan secara jelas alur operasional Walk-in dan MBO tanpa membuat sistem menjadi kompleks.
- Mencatat pembayaran secara akurat, termasuk pembayaran bertahap (DP + pelunasan).
- Memberi visibilitas ke staff dapur (baker) mengenai order apa saja yang perlu diproduksi dan kapan.
- Memberi visibilitas ke kasir mengenai antrean Walk-in dan jadwal MBO hari ini dalam satu dashboard.

---

## 2. Tidak Termasuk MVP (Out of Scope)

Untuk menjaga MVP tetap fokus, hal-hal berikut **sengaja tidak dibangun** di tahap ini:

| Item | Alasan |
|---|---|
| Inventory / Stock | Belum menjadi prioritas bisnis inti |
| Recipe / BOM | Kompleksitas tinggi, belum dibutuhkan |
| Product Variant | Disederhanakan dulu ke level produk |
| Production tracking detail | Cukup status READY, tanpa breakdown proses produksi |
| Fitur Call / notification otomatis | Staff memanggil customer secara manual |
| Customer-facing ordering app | Order tetap dicatat manual oleh staff |
| Integrasi WhatsApp otomatis | Staff menerima WA lalu input manual ke sistem; dipertimbangkan lagi jika volume MBO tinggi |

---

## 3. Alur Walk-in (Final)

```text
CUSTOMER DATANG
      ↓
KASIR CREATE ORDER
      ↓
QUEUE NUMBER
      ↓
WAITING + UNPAID
      ↓
BAKER MEMPRODUKSI
      ↓
READY
      ↓
STAFF MEMANGGIL MANUAL
      ↓
CUSTOMER DATANG KE KASIR
      ↓
PAYMENT
      ↓
COMPLETED
```

**Catatan:**
- Tidak ada status `PROCESSING` atau `CALLING`.
- Tidak ada tombol `CALL` atau sistem notifikasi.
- Queue number **wajib** untuk Walk-in (format contoh: `A025`).

---

## 4. Alur MBO (Made by Order)

MBO masuk melalui WhatsApp, namun **semua pencatatan dan pengelolaan dilakukan di sistem Gandara** oleh staff.

### 4.1 Contoh Skenario

Pesan WhatsApp customer:
> "Kak besok pesan 5 Coklat Full dan 3 Keju Full, ambil jam 08.00."

Staff mencatat sebagai Pre-Order dengan detail customer, item, jadwal pickup, dan total harga.

### 4.2 Status Order MBO

Karena MBO bisa dipesan jauh-jauh hari sebelum tanggal produksi, dibutuhkan status tambahan agar order MBO untuk masa depan tidak tercampur dengan order yang sedang diproses hari ini:

```text
SCHEDULED → WAITING → READY → COMPLETED
```

`CANCELLED` dapat terjadi kapan saja sebelum `COMPLETED`, sesuai aturan bisnis.

### 4.3 Perbandingan Status Walk-in vs MBO

```text
        WALK-IN                      PRE-ORDER (MBO)

        WAITING                       SCHEDULED
           ↓                              ↓
         READY                         WAITING
           ↓                              ↓
       COMPLETED                        READY
                                          ↓
                                      COMPLETED
```

### 4.4 Queue Number pada MBO

Queue number **tidak diwajibkan** untuk MBO, karena customer sudah teridentifikasi lewat nomor order (`MBO-xxxxx`), nama, nomor WhatsApp, dan waktu pickup. Fitur ini dapat ditambahkan kelak apabila operasional Gandara memang membutuhkannya.

---

## 5. Model Pembayaran

### 5.1 Prinsip Utama

Pembayaran **tidak dimodelkan sebagai satu jenis tunggal** (`FULL` / `DP` / `PAY_LATER`), melainkan sebagai **kumpulan transaksi pembayaran aktual** yang terkait ke satu order. Ini memberi fleksibilitas penuh untuk skenario pembayaran bertahap.

### 5.2 Tiga Metode Pembayaran yang Didukung

| Metode | Deskripsi |
|---|---|
| **Full Payment** | Dibayar lunas sekaligus |
| **Down Payment (DP)** | Dibayar sebagian di awal, sisanya saat pickup |
| **Pay on Pickup** | Belum ada pembayaran sampai saat pengambilan |

### 5.3 Relasi Order dan Payment

```text
ORDER
  │
  └────< PAYMENTS (one-to-many)
```

Satu order dapat memiliki lebih dari satu record payment. Contoh:

```text
MBO-00125 — Total Rp300.000
       │
       ├── Payment #1: DP — Rp100.000 — QRIS
       └── Payment #2: Pelunasan — Rp200.000 — Cash
```

### 5.4 Status Pembayaran (Derived / untuk kemudahan query & UI)

`payment_status` tetap disimpan sebagai field ringkasan, namun bukan sumber kebenaran utama — nilai aktual selalu dihitung dari total pembayaran yang tercatat.

| Total | Paid | Status |
|---:|---:|---|
| Rp300.000 | Rp0 | `UNPAID` |
| Rp300.000 | Rp100.000 | `PARTIAL` |
| Rp300.000 | Rp300.000 | `PAID` |

---

## 6. Skenario End-to-End (Contoh MBO Lengkap)

**H-1 (19 Agustus):** Customer WhatsApp — "Besok jam 7 saya ambil 10 roti."

Staff membuat order:
```text
MBO-00125 — Budi — Pickup: 20 Aug 2026, 07:00
Status: SCHEDULED | Payment: PARTIAL
Total: Rp400.000 | Paid: Rp200.000 | Remaining: Rp200.000
```

**H (20 Agustus), mulai produksi:**
```text
SCHEDULED → WAITING
```

**Selesai produksi:**
```text
WAITING → READY
```

**Customer datang, melunasi sisa Rp200.000:**
```text
Payment #2: Rp200.000
READY → COMPLETED
```

---

## 7. Data Model

### 7.1 Tabel `orders`

| Field | Keterangan |
|---|---|
| `id` | Primary key |
| `order_number` | Nomor unik order (Walk-in) |
| `queue_number` | Nomor antrean (wajib Walk-in, opsional/null untuk MBO) |
| `outlet_id` | Referensi outlet |
| `customer_id` | Referensi customer |
| `order_type` | `WALK_IN` / `PRE_ORDER` |
| `pickup_date` | Tanggal pengambilan |
| `pickup_time` | Jam pengambilan (khusus MBO) |
| `status` | `SCHEDULED` / `WAITING` / `READY` / `COMPLETED` / `CANCELLED` |
| `payment_status` | `UNPAID` / `PARTIAL` / `PAID` |
| `total_amount` | Total nilai order |
| `ordered_at` | Waktu order dibuat |
| `ready_at` | Waktu order menjadi READY |
| `completed_at` | Waktu order selesai |
| `created_by` | Staff pembuat order |
| `completed_by` | Staff yang menyelesaikan order |
| `created_at` / `updated_at` | Timestamp audit |

**Contoh Walk-in:**
```text
order_number: ORD-SHA-20260819-00125
queue_number: A025
order_type: WALK_IN
pickup_date: 2026-08-19
pickup_time: null
status: WAITING
payment_status: UNPAID
```

**Contoh MBO:**
```text
order_number: MBO-SHA-20260819-00021
queue_number: null
order_type: PRE_ORDER
pickup_date: 2026-08-20
pickup_time: 07:00
status: SCHEDULED
payment_status: PARTIAL
```

### 7.2 Tabel `payments`

| Field | Keterangan |
|---|---|
| `id` | Primary key |
| `order_id` | Referensi ke order |
| `payment_method` | Cash / QRIS / dll |
| `amount` | Nominal pembayaran |
| `payment_type` | `DP` / `FULL_PAYMENT` / `SETTLEMENT` |
| `paid_at` | Waktu pembayaran |
| `received_by` | Staff yang menerima pembayaran |
| `notes` | Catatan tambahan |
| `created_at` / `updated_at` | Timestamp audit |

**Contoh (MBO bertahap):**
```text
Payment #1 — DP — Rp100.000 — QRIS
Payment #2 — SETTLEMENT — Rp200.000 — Cash
```

**Contoh (Walk-in):**
```text
Payment — FULL_PAYMENT — Rp50.000
```

---

## 8. Kebutuhan UI/UX

### 8.1 Halaman Pre-Orders (MBO)

```text
┌───────────────────────────────────────────────────┐
│ PRE-ORDERS                                        │
├───────────────────────────────────────────────────┤
│ [ + NEW PRE-ORDER ]                                │
│                                                     │
│ Tomorrow                                           │
│ MBO-00125 — Budi — 07:00 — 10 items                │
│ Rp400.000 | Paid: Rp200.000 | Remaining: Rp200.000 │
│ Status: SCHEDULED                                  │
└───────────────────────────────────────────────────┘
```

Filter yang dibutuhkan: `Today`, `Tomorrow`, `Upcoming`, `Ready`, `Completed`.

### 8.2 Dashboard Kasir

Dashboard memisahkan secara visual antara **Walk-in Queue** dan **MBO**:

```text
┌─────────────────────────────────────────────┐
│ GANDARA — SOEKARNO HATTA                     │
├─────────────────────────────────────────────┤
│ TODAY                                        │
│ Waiting: 12   Ready: 5   MBO Today: 8        │
├─────────────────────────────────────────────┤
│ READY QUEUE                                  │
│ A104  Coklat Full ×2   Rp60.000              │
│ A108  Keju Half ×2     Rp40.000              │
│ A111  Coklat Full ×1   Rp30.000              │
├─────────────────────────────────────────────┤
│ MBO TODAY                                    │
│ MBO-00125  Budi   07:00  PARTIAL             │
│ MBO-00126  Sinta  08:00  UNPAID               │
└─────────────────────────────────────────────┘
```

---

## 9. Ruang Lingkup Fitur MVP

### 9.1 Master Data
- Outlet
- Product Category
- Product
- Customer
- User (staff/kasir/baker)

### 9.2 Transaksi
- Walk-in Order
- Pre-Order / MBO
- Order Items
- Payments (multi-record per order)

### 9.3 Operasional
- Waiting Orders (antrean produksi)
- Ready Queue
- MBO Schedule (jadwal harian/mendatang)
- Shift

### 9.4 Laporan (Reports)
- Sales
- Product Sales
- Outlet Sales
- Payment
- MBO

---

## 10. Business Rules Utama

1. Order Walk-in **selalu** memiliki `queue_number`; order MBO **tidak wajib** memilikinya.
2. Order MBO untuk tanggal mendatang berstatus `SCHEDULED` dan baru berpindah ke `WAITING` saat mulai diproduksi pada hari-H.
3. `payment_status` adalah field turunan (derived) untuk kemudahan UI/query, bukan sumber kebenaran — nilai selalu dihitung ulang dari total `payments` terkait.
4. Sebuah order dapat memiliki lebih dari satu record `payments` (misalnya DP lalu pelunasan).
5. Order dapat dibatalkan (`CANCELLED`) kapan saja sebelum `COMPLETED`, sesuai aturan bisnis yang berlaku (di luar cakupan teknis PRD ini — perlu didefinisikan lebih lanjut oleh bisnis, misalnya kebijakan refund DP).
6. Tidak ada fitur pemanggilan otomatis (Call/notification) di MVP — pemanggilan customer dilakukan manual oleh staff.

---

## 11. Pertanyaan Terbuka / Untuk Diklarifikasi

- Apakah dibutuhkan kebijakan refund/forfeit untuk DP jika order MBO dibatalkan?
- Apakah nomor antrean tetap dibutuhkan untuk MBO di operasional outlet tertentu (opsional per outlet)?
- Kapan integrasi WhatsApp otomatis akan dipertimbangkan (threshold volume MBO)?
- Apakah dibutuhkan role-based access control antara kasir, baker, dan admin outlet?

---

## 12. Ringkasan Perubahan Positioning Produk

| Sebelumnya | Sekarang |
|---|---|
| POS sederhana | **Gandara BMS = Bakery Order & POS Management System** |
| Fokus transaksi kasir | Fokus mengelola dua workflow order (Walk-in & MBO), antrean produksi, dan pembayaran bertahap di banyak outlet |
