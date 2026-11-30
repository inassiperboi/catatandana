# CatatanDana - Sistem Rekening Koran, Neraca & Arsip PT Perbulan (Laravel 11)

Aplikasi web pencatatan dana terstruktur dengan sistem **Rekening Koran Dinamis**, **Neraca & Rekapitulasi Multivalas**, **Konsolidasi Induk-Anak Perusahaan**, **Arsip Dokumen PT Perbulan**, serta **Sistem Hak Akses (RBAC) Dinamis Superadmin**.

Dibangun menggunakan framework resmi **Laravel 11** (PHP 8.3+) dengan database MySQL **`dana`** (kompatibel dengan Laragon / XAMPP / MariaDB), arsitektur REST API terintegrasi, dan antarmuka modern yang responsif dan interaktif.

---

## 🚀 Cara Menjalankan Aplikasi

### Cara Paling Cepat (1-Klik di Windows):
Cukup klik ganda salah satu file peluncur berikut:
- **`run.bat`** (Batch script)
- **`run.ps1`** (PowerShell script)

Script akan otomatis membuka browser di `http://127.0.0.1:8000` dan menyalakan server Laravel.

### Cara Manual via Terminal:
```bash
# Masuk ke direktori proyek
cd e:\CatatanDana

# Jalankan server bawaan Laravel
php artisan serve --host=127.0.0.1 --port=8000
```
Buka browser dan akses: **`http://127.0.0.1:8000`**

---

## 🔑 Akun Bawaan (Default Credentials)

| Username | Password | Role | Deskripsi Hak Akses |
|---|---|---|---|
| **`superadmin`** | **`admin123`** | **Superadmin** | Akses penuh ke seluruh menu, kelola user & toggle hak akses tanpa batas. |
| **`user_a`** | **`user123`** | **Staff / User** | Akses dibatasi sesuai izin dinamis yang diatur Superadmin. |

---

## 🌟 Fitur Utama & Kesesuaian Kebutuhan

### 1. Tiga Modul Utama Setelah Login
Setelah login berhasil, pengguna disambut dashboard dengan 3 kartu menu utama:
1. **Pribadi**: Mutasi rekening koran dan neraca keuangan pribadi, rekening bank multinasional, multivalas.
2. **Perusahaan**: Mutasi dan neraca keuangan korporasi dengan struktur holding (induk) dan anak perusahaan.
3. **PT Perbulan**: Ruang arsip penyimpanan dokumen bulanan (PDF, Excel, Word, PNG, JPG) per entitas.

---

### 2. Modul Pribadi & Rekening Koran Multinasional
*Berdasarkan contoh dokumen mutasi rekening OCBC, HSBC Premier, Bank Mayapada, dan SMBC*:
- **Multi-Bank Multinasional**: Pengguna pribadi dapat mengelola banyak bank (OCBC NISP, HSBC Premier, SMBC / Sumitomo Mitsui, Bank Mayapada, Mandiri, BCA, dll.).
- **Multivalas (Multi-Currency)**: Mendukung IDR, USD, SGD, CAD, EUR, GBP, CNY, AUD, JPY, dll.
- **Input Tanggal Bebas (Harian / Range)**:
  - Input tanggal tunggal (misal `2026-11-01`)
  - Input rentang tanggal bebas sesuai catatan (misal `1-3 Nov`, `1-5 Nov 2026`).
- **Input Kurs Manual & Kalkulasi Otomatis (Sesuai Sketsa Tulisan Tangan)**:
  - Tersedia kolom input **"Kurs Valas Manual (Diisi Kita Sendiri)"**
  - Kalkulasi instan realtime: `Total IDR = Nominal * Kurs`
  - Contoh: *1-3 Nov makan SGD 1.000 x Kurs 11.850 = Rp 11.850.000*.
- **Keterangan / Catatan Fleksibel**:
  - Kolom keterangan dapat diedit sewaktu-waktu meskipun transaksi telah tersimpan.
  - Tersedia tombol edit cepat pada setiap baris mutasi rekening.
- **Flow Tracking "Dari Siapa" & "Untuk Siapa"**:
  - Setiap transaksi mencatat pihak pengirim dan penerima.
  - Rekapitulasi otomatis per pihak, misalnya:
    - *Inas*: Rp 1.000.000 (Makan)
    - *Nisa*: Rp 2.000.000 (Gaji)
- **Otomatisasi Debit, Kredit & Running Balance**:
  - Saldo awal (*Initial Balance*) dapat diisi diawal.
  - Sistem otomatis menghitung debit, kredit, dan saldo akhir berjalan (*running balance*).
- **Harta Properti Pribadi (Tanah & Bangunan)**:
  - Pencatatan aset tanah, rumah, ruko, NOP PBB, nilai NJOPKP, luas tanah (bumi), luas bangunan, tahun/nilai perolehan, dan atas nama pemilik (Wiwien Indarto / Endang Hartanti).
  - Contoh lokasi terdata: Graha Famili SS23-25 & U6, WR Supratman, Dukuh Kupang, Samkai Merauke, Ruko Tangerang, Jembrana Bali, dll.
- **Harta Kendaraan Pribadi (Mobil & Motor)**:
  - Pencatatan nomor polisi, nomor mesin, masa berlaku STNK/pajak, NIK, nama pengguna, atas nama BPKB/STNK, dan PKB.
  - Contoh unit terdata: L33NZO, L1052BAD, H1624WF, DK1980ADR, L1192ZY, DD1168LLL, L1328AAX.
- **Modal, Bagi Hasil & Prive di CV**:
  - Pencatatan saldo awal modal, penambahan modal, pendapatan bagi hasil (profit share), pengembalian modal, **prive (penarikan dana pribadi)**, dan saldo akhir modal di berbagai CV (CV Trans Mega Kasih, CV Tirta Megah Karunia, CV Tunggal Mandiri Kini, dll.) per tahun pembukuan (2025 & 2024).

---

### 3. Modul Perusahaan (Hierarki Induk & Anak Perusahaan)
- **Struktur Holding & Subsidiaries**:
  - Mendukung banyak perusahaan induk dan banyak anak perusahaan.
- **Logika Hubungan & Isolasi**:
  - **Anak terhubung ke Induk**: Laporan neraca Induk dapat menampilkan data konsolidasi seluruh anak perusahaan.
  - **Anak ke Anak tidak ada hubungan**: Data transaksi antar anak perusahaan terisolasi secara logis dan mandiri.
- **Master Akun Bank Perusahaan**: Tiap entitas perusahaan memiliki daftar rekening bank operasional masing-masing.

---

### 4. Laporan Neraca & Ringkasan Dana
- **Neraca Saldo Per Bank**: Ringkasan saldo awal, total mutasi debit (masuk), total mutasi kredit (keluar), dan saldo akhir per rekening.
- **Neraca Multivalas Terkonversi**: Konversi nilai valas ke IDR untuk gambaran total kekayaan bersih (*Net Worth*).
- **Grafik & Visualisasi Keuangan**: Visualisasi ringkasan debit vs kredit per bulan menggunakan Chart.js.
- **Rekapitulasi Pihak Terkait**: Tab khusus rincian pengeluaran/penerimaan untuk melacak alokasi dana per nama pihak.

---

### 5. Modul PT Perbulan (Arsip Dokumen)
- Tempat upload dokumen pembukuan bulanan per entitas.
- Mendukung format: **PDF, XLSX, XLS, DOCX, DOC, PNG, JPG, JPEG**.
- Dilengkapi pencatatan ukuran file, tanggal upload, keterangan, tombol unduh (*download*), dan hapus dokumen.

---

### 6. Modul Cicilan, Bunga & Piutang (Skema ATS & ELI)
*Sesuai contoh pembukuan nyata dari arsip Excel*:
- **Skema ATS (Tabel Cicilan Ditentukan Diawal)**:
  - Tabel jadwal cicilan tetap Bulan 1 s/d N (contoh: PT. Armada Tambang Sentosa BRI 5M dan 1.5M).
  - Kolom otomatis: Pokok, Bunga P (0.5%), BuPot PPh 23 (-15%), Cicilan P, Bunga NP (1.0%), Total Cicilan, Sisa Hutang Pokok (*Outstanding*).
  - Kolom realisasi: Rekening Penampung, Tanggal Bayar, Tanggal Cek, Bank Cek, Nomor Cek, Rekening NP, Nomor Bukti Potong PPh 23, Tanggal Bupot.
  - Tombol edit realisasi pembayaran untuk memperbarui nomor cek dan bupot kapan saja.
- **Skema ELI (Bunga Berjalan Dihitung Pasca Pelunasan Pokok Bertahap)**:
  - Contoh: PT. Evezo Lintas Indonesia (DP 2 BG. Optimus Prime Rp 3,685 Miliar).
  - Formula kalkulasi otomatis:
    - $\text{Hari Berjalan} = \text{Tanggal Bayar Sekarang} - \text{Tanggal Transaksi Pokok Terakhir}$
    - $\text{Bunga Gross} = \text{Sisa Pokok Sebelumnya} \times 6.1\% \times \frac{\text{Hari}}{360}$
    - $\text{Potongan PPh 23} = 15\% \times \text{Bunga Gross}$
    - $\text{Setoran Bunga Bersih} = \text{Bunga Gross} - \text{Potongan PPh 23}$
    - $\text{Sisa Pokok Baru} = \text{Sisa Pokok Sebelumnya} - \text{Pokok Disetor}$
  - **Aturan Pelunasan Bunga (Menjawab Pertanyaan Anda)**:
    - *Jika pokok sudah lunas (Rp 0), apakah masih berbunga?*
    - **TIDAK.** Saat sisa pokok mencapai Rp 0, pengali bunga adalah nol ($0 \times 6.1\% \times \text{hari} = 0$). Bunga pokok berhenti secara otomatis, dan yang tersisa hanyalah pembayaran akumulasi bunga tertunggak jika ada.
- **Rekap Portofolio Piutang**:
  - Tabel rekapitulasi seluruh peminjam (Robertus Armada, Ourground, Wendy Indarto, Eduardus Armada, PT TSIL, PT ATS, PT ELI, dll.) lengkap dengan total nominal plafon dan total sisa piutang.
- **Matriks Saldo Bank Bulanan (Jan - Des)**:
  - Matriks pergerakan saldo akhir bank bulanan 12 bulan per nomor rekening dan per mata uang (Mandiri, Mayapada, Maybank, SMBC, HSBC, OCBC, Danamon, Mega, Permata, BCA).

---

### 7. Struktur Kepemilikan Saham & Modal
- Tampilan struktur permodalan perusahaan (PT Sarana Logistik Indonesia, PT Sarana Armada Beton, PT Evezo Magnus Indonesia, PT Evezo Lintas Indonesia, CV-CV, PT Centercourt, dll.).
- Rincian kolom: Nama Pemegang Saham, Jabatan, Persentase Kepemilikan (%), Modal Dasar, Modal Ditempatkan / Disetor, Lembar Saham, Piutang Pemegang Saham, Modal Belum Diaktekan, dan Total Nilai Kepemilikan.

---

### 8. Master Data Management
Superadmin dapat menambah, mengubah, dan menghapus master data langsung dari web:
- **Master Akun Bank**: Tambah bank baru (nama bank, nomor rekening, pemilik, jenis produk, mata uang, saldo awal).
- **Master Profil Pribadi & Perusahaan**: Tambah profil pribadi baru atau entitas perusahaan (lengkap dengan pilihan induk holding).
- **Master Mata Uang (Currencies)**: Kelola daftar mata uang dunia beserta simbolnya.
- **Master Pihak (Parties)**: Kelola daftar pihak (karyawan, rekanan, keluarga, vendor).
- **Master Kategori Transaksi**: Kelola kategori pemasukan & pengeluaran.

---

### 9. Kelola User & Hak Akses Dinamis (Dynamic RBAC)
- Khusus menu **Superadmin**:
  - Tambah user baru (username, nama lengkap, email, password, role).
  - **Toggle Hak Akses Tanpa Ubah Kode**:
    - Akses Modul Pribadi (ON/OFF)
    - Akses Modul Perusahaan (ON/OFF)
    - Akses Modul PT Perbulan (ON/OFF)
    - Akses Master Data (ON/OFF)
    - Izin Edit Transaksi (ON/OFF)
    - Izin Hapus Data (ON/OFF)
  - Fitur nonaktifkan user (*Suspend/Activate*).

---

## 📂 Struktur Direktori Proyek

```
e:\CatatanDana\
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php             # Login, logout, session check
│   │   ├── UserController.php             # Manajemen user & permission RBAC
│   │   ├── MasterController.php           # CRUD Master Bank, Perusahaan, Profil, Kurs, dll.
│   │   ├── TransactionController.php      # Mutasi rekening koran, kalkulasi saldo & kurs
│   │   ├── ReportController.php           # Neraca saldo & rekap pihak
│   │   └── MonthlyDocumentController.php  # Upload & kelola dokumen PT Perbulan
│   └── Models/
│       ├── User.php
│       ├── UserPermission.php
│       ├── PersonalProfile.php
│       ├── Company.php
│       ├── BankAccount.php
│       ├── Currency.php
│       ├── Party.php
│       ├── Category.php
│       ├── Transaction.php
│       └── MonthlyDocument.php
├── database/
│   ├── migrations/                        # Skema database relasional (kompatibel MySQL/MariaDB)
│   └── seeders/DatabaseSeeder.php         # Data awal (sample mutasi, bank OCBC/HSBC/SMBC, user)
├── public/
│   ├── css/style.css                      # Styling UI modern, clean, dan profesional
│   ├── js/app.js                          # Frontend SPA vanilla controller (Fetch API, modals, charts)
│   └── uploads/documents/                 # Tempat penyimpanan file upload PT Perbulan
├── resources/
│   └── views/
│       └── app.blade.php                  # Template Blade utama aplikasi
├── routes/
│   └── web.php                            # Definisi rute web dan API Laravel
├── run.bat                                # Launcher 1-klik Windows (cmd)
├── run.ps1                                # Launcher 1-klik Windows (powershell)
└── README.md                              # Dokumentasi lengkap
```

---

## 🛠 Perintah Artisan Bermanfaat

Jika ingin me-reset atau menginisialisasi ulang data contoh:
```bash
# Migrasi ulang tabel dan isi dengan seeder lengkap
php artisan migrate:fresh --seed

# Cek daftar rute aktif
php artisan route:list
```
