# PANDUAN PENGGUNA - TOKO MAS UDA

## Daftar Isi
1. [Panduan Umum](#panduan-umum)
2. [Panduan Owner](#panduan-owner)
3. [Panduan Admin](#panduan-admin)
4. [Panduan Customer](#panduan-customer)
5. [Fitur Khusus](#fitur-khusus)
6. [Troubleshooting](#troubleshooting)

---

## Panduan Umum

### Akses Sistem

**URL Utama**: `http://localhost/toko_mas_FINAL_FIX/`

### Halaman Penting
- **Login**: `/login.php`
- **Register**: `/register.php`
- **Forgot Password**: `/forgot_password.php`
- **Setup**: `/setup.php` (untuk setup awal)

### Akun Demo

| Role | Username | Password | Akses |
|------|----------|----------|-------|
| Owner | owner | admin123 | Dashboard, Laporan, Manajemen User, Produk |
| Admin | admin | admin123 | Dashboard, Penjualan, Produk, Inventory, Laporan |
| Customer | customer | admin123 | Belanja, Keranjang, Checkout, Riwayat Pesanan |

---

## Panduan Owner

### Dashboard Owner

**URL**: `/pages/owner/dashboard.php`

#### Fitur Utama:
1. **Statistics Cards**
   - Penjualan Hari Ini: Total revenue hari ini
   - Transaksi Hari Ini: Jumlah transaksi
   - Total Produk: Jumlah produk di sistem
   - Total Stok: Total stok semua produk
   - Pelanggan: Jumlah pelanggan terdaftar

2. **Sales Chart**: Grafik penjualan 7 hari terakhir

3. **Penjualan Terbaru**: List 10 transaksi terakhir

#### Menu Owner:
- **Dashboard**: Ringkasan bisnis Anda
- **Laporan**: Export laporan penjualan
- **Kelola User**: Tambah/edit/hapus user (admin, customer)
- **Produk**: Kelola semua produk
- **Penjualan**: Lihat detail semua penjualan
- **Pengaturan**: Konfigurasi sistem

### Manajemen Produk (Owner)

**URL**: `/pages/owner/products.php`

#### Cara Menambah Produk:
1. Klik tombol "Tambah Produk"
2. Isi form:
   - Kode Produk (misal: MAS-001)
   - Nama Produk
   - Kategori
   - Deskripsi
   - Harga (Rp)
   - Stok
   - Stok Minimum
3. Klik "Simpan"

#### Barcode Generator:
1. Untuk setiap produk, klik tombol barcode
2. Barcode otomatis digenerate dengan format: MAS-[8 digit ID]
3. Barcode bisa dilihat di kolom tabel

#### Edit/Hapus Produk:
- **Edit**: Klik tombol "Edit", ubah data, simpan
- **Hapus**: Klik tombol "Hapus", konfirmasi

### Kelola User (Owner)

**URL**: `/pages/owner/users.php`

#### Tambah User Admin:
1. Klik "Tambah User"
2. Isi:
   - Username (unik)
   - Email (unik)
   - Password
   - Nama Lengkap
   - Role: Admin
   - Status: Active
3. Klik Simpan

#### Tambah User Customer:
- Customer bisa daftar sendiri via halaman Register
- Owner bisa membuat manual jika perlu

#### Edit/Hapus User:
- Klik Edit untuk ubah status atau data
- Klik Hapus untuk nonaktifkan user

### Laporan (Owner)

**URL**: `/pages/owner/reports.php`

#### Laporan Tersedia:
1. **Laporan Harian**: Penjualan per hari
2. **Laporan Mingguan**: Penjualan 7 hari
3. **Laporan Bulanan**: Penjualan sebulan penuh
4. **Laporan Tahunan**: Penjualan setahun penuh

#### Export Laporan:
- Pilih periode tanggal
- Klik "Export CSV"
- Download file untuk analisis lebih lanjut
- Buka di Excel atau aplikasi spreadsheet lainnya

#### Print Laporan:
- Klik "Print"
- Gunakan print dialog browser
- Laporan akan terformat rapi untuk dicetak

---

## Panduan Admin

### Dashboard Admin

**URL**: `/pages/admin/dashboard.php`

#### Fitur Utama:
1. **Statistics**: Penjualan hari ini, transaksi, produk, stok
2. **Low Stock Alert**: Notifikasi produk stok rendah
3. **Recent Sales**: List penjualan terbaru
4. **Quick Actions**: Tombol akses cepat

### Kelola Penjualan (Admin)

**URL**: `/pages/admin/sales.php`

#### Membuat Penjualan Manual:
1. Klik "Buat Penjualan"
2. Pilih customer (atau buat transaksi offline)
3. Scan/pilih produk menggunakan barcode atau dropdown
4. Masukkan kuantitas
5. Sistem otomatis hitung total
6. Pilih metode pembayaran
7. Konfirmasi dan simpan

#### Lihat Detail Penjualan:
1. Klik "Lihat" pada penjualan
2. Lihat:
   - Nomor Invoice
   - Tanggal & waktu
   - Item yang dibeli
   - Harga satuan & subtotal
   - Total pembayaran
   - Metode pembayaran

### Kelola Produk (Admin)

**URL**: `/pages/admin/products.php`

#### Edit Stok Produk:
1. Klik Edit pada produk
2. Ubah nilai stok
3. Sistem otomatis tracking perubahan stok
4. Notifikasi jika stok di bawah minimum

#### View Barcode:
1. Klik ikon barcode
2. Tampil barcode dengan print option

### Inventory (Admin)

**URL**: `/pages/admin/inventory.php`

#### Fitur:
- Lihat stok semua produk
- Filter berdasarkan kategori
- Sortir berdasarkan stok
- Lihat history pergerakan stok

---

## Panduan Customer

### Halaman Belanja (Storefront)

**URL**: `/pages/customer/shop.php`

#### Fitur Belanja:
1. **Search**: Cari produk dengan nama, kategori, atau barcode
2. **Browse**: Lihat semua produk dalam grid
3. **Produk Card**: Lihat gambar, nama, harga, stok

#### Membeli Produk:
1. Lihat produk yang diinginkan
2. Masukkan kuantitas (input box)
3. Klik "Tambah ke Keranjang"
4. Notifikasi: "Produk berhasil ditambahkan"
5. Lanjut berbelanja atau buka keranjang

### Keranjang Belanja

**URL**: `/pages/customer/cart.php`

#### Di Keranjang:
- Lihat semua produk yang ditambahkan
- Lihat harga satuan dan subtotal
- Lihat total belanja + pajak 10%

#### Edit Keranjang:
1. Klik "Hapus" untuk menghapus item
2. Keranjang otomatis update

#### Checkout:
1. Pilih metode pembayaran:
   - Tunai
   - Transfer Bank
   - Kartu Kredit
2. Klik "Checkout"
3. Sistem buat invoice otomatis
4. Redirect ke halaman konfirmasi

### Konfirmasi Pesanan

**URL**: `/pages/customer/order_confirmation.php`

#### Informasi:
- Nomor Invoice
- Detail produk yang dibeli
- Total pembayaran
- Metode pembayaran
- Status: Completed

#### Aksi:
- Print Invoice
- Download Invoice (PDF)
- Kembali ke belanja

### Riwayat Pesanan

**URL**: `/pages/customer/order_history.php`

#### Lihat Riwayat:
- Semua pesanan yang pernah dibuat
- Invoice number
- Tanggal pesanan
- Total pembayaran
- Status pembayaran

#### Lihat Detail:
1. Klik "Lihat" pada pesanan
2. Lihat detail lengkap pembelian
3. Print atau download invoice

---

## Fitur Khusus

### 🎟️ Barcode System

#### Generate Barcode:
1. Owner/Admin membuka Kelola Produk
2. Klik tombol barcode di setiap produk
3. Barcode auto-generate: MAS-[8-digit ID]
4. Contoh: MAS-00000001

#### Print Barcode:
1. Klik "View Barcode" pada produk
2. Halaman tampil dengan 4 copy barcode
3. Klik Print
4. Format siap cetak & potong

#### Scan Barcode (POS):
1. Di halaman belanja atau penjualan manual
2. Scan barcode dengan barcode scanner
3. Produk auto-add ke keranjang
4. Update kuantitas otomatis

### 📧 Forgot Password

#### Lupa Password:
1. Buka `/forgot_password.php`
2. Masukkan email terdaftar
3. Klik "Kirim Link Reset"
4. Email terkirim dengan link reset (demo: link ditampilkan di layar)
5. Buka link, masukkan password baru
6. Password berhasil direset, login dengan password baru

### 🔐 Security Features

#### Password Security:
- Minimal 6 karakter
- BCrypt hashing (aman)
- Tidak bisa dilihat dalam database

#### Session Security:
- Session auto-logout setelah inaktif
- Session token unique per login
- Role-based access control

---

## Troubleshooting

### Database Connection Error

**Problem**: "Connection failed" saat akses sistem

**Solusi**:
1. Pastikan XAMPP berjalan
   - Buka Control Panel XAMPP
   - Klik "Start" untuk Apache dan MySQL
2. Tunggu hingga keduanya berwarna hijau
3. Refresh browser
4. Jika masih error, jalankan setup: `/setup.php`

### Login Gagal

**Problem**: Username/password tidak diterima

**Solusi**:
- Gunakan akun demo: owner / admin123
- Pastikan Caps Lock tidak aktif
- Cek email untuk Forgot Password jika lupa
- Buat akun baru di halaman Register

### Produk Tidak Muncul

**Problem**: Produk tidak tampil di toko

**Solusi**:
1. Admin login, buka Kelola Produk
2. Tambah produk dengan "Tambah Produk"
3. Atau jalankan `/init_sample_data.php` untuk load sample
4. Refresh halaman belanja (F5)

### Stok Error

**Problem**: Stok negatif atau tidak update

**Solusi**:
- Jangan menghapus transaksi setelah checkout
- Stok auto-update saat checkout
- Admin bisa manual adjust stok di edit produk

### Print Tidak Bekerja

**Problem**: Print invoice atau barcode tidak jalan

**Solusi**:
1. Buka Developer Tools (F12)
2. Cek Console untuk error
3. Pastikan JavaScript enabled
4. Refresh halaman dan coba lagi

### Gambar Produk Tidak Tampil

**Problem**: Upload image error

**Solusi**:
- Folder `uploads/products/` harus readable/writable
- Set permission folder ke 777 (di file manager)
- Cek ukuran file < 5MB
- Format: JPG, PNG, GIF

### Forgot Password Email Tidak Terkirim

**Problem**: Email reset tidak diterima

**Solusi** (Demo Mode):
- Link reset ditampilkan langsung di layar
- Copy link dan buka di browser
- Masukkan password baru
- Untuk production, setup SMTP email terlebih dahulu

---

## Tips & Trik

### ⚡ Tips Owner
- Check dashboard setiap hari untuk melihat penjualan
- Set stok minimum untuk reminder restock
- Export laporan bulanan untuk analisis
- Backup database secara berkala

### 💡 Tips Admin
- Gunakan barcode scanner untuk input cepat
- Check low stock alert setiap pagi
- Update stok sesuai dengan penjualan real
- Catat catatan di field notes untuk referensi

### 🛍️ Tips Customer
- Gunakan search untuk menemukan produk cepat
- Review keranjang sebelum checkout
- Simpan invoice untuk referensi
- Cek riwayat pesanan untuk track pembelian

---

## Fitur yang Akan Datang

- ✅ Mobile app
- ✅ Email notification
- ✅ Loyalitas program
- ✅ Multi-warehouse
- ✅ Advanced analytics
- ✅ Integration payment gateway

---

**Version**: 1.0  
**Last Updated**: 2026  
**Support**: info@tokomasuda.com

Terima kasih telah menggunakan Sistem Informasi Penjualan Toko Mas Uda!
