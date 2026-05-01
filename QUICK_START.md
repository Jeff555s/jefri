# 🚀 QUICK START GUIDE - TOKO MAS UDA

## ⚡ Setup Instan (5 Menit)

### Langkah 1: Copy Folder
Pastikan folder `toko_mas_FINAL_FIX` sudah di: `C:\xampp\htdocs\`

### Langkah 2: Start XAMPP
- Buka XAMPP Control Panel
- Klik "Start" pada Apache ✓
- Klik "Start" pada MySQL ✓
- Tunggu hingga status hijau

### Langkah 3: Setup Otomatis
- Buka browser: **http://localhost/toko_mas_FINAL_FIX/setup.php**
- Klik tombol "Mulai Setup Sekarang"
- Tunggu sampai selesai (database & sample data siap)

### Langkah 4: Login
- URL: **http://localhost/toko_mas_FINAL_FIX/login.php**
- Gunakan akun: **owner / admin123**

---

## 🎯 Akses Cepat

| Role | Username | Password | URL Dashboard |
|------|----------|----------|---|
| Owner | owner | admin123 | `/pages/owner/dashboard.php` |
| Admin | admin | admin123 | `/pages/admin/dashboard.php` |
| Customer | customer | admin123 | `/pages/customer/shop.php` |

---

## 📱 Navigasi Utama

### URL Penting
```
Login              : http://localhost/toko_mas_FINAL_FIX/login.php
Register           : http://localhost/toko_mas_FINAL_FIX/register.php
Forgot Password    : http://localhost/toko_mas_FINAL_FIX/forgot_password.php
Setup              : http://localhost/toko_mas_FINAL_FIX/setup.php
Dokumentasi        : http://localhost/toko_mas_FINAL_FIX/README.md
```

---

## 🎓 30 Detik - Apa yang Bisa Dilakukan?

### Owner
1. ✓ Dashboard dengan statistik penjualan real-time
2. ✓ Manage produk (tambah, edit, hapus)
3. ✓ Generate & print barcode
4. ✓ Manage user (admin & customer)
5. ✓ Export laporan penjualan (harian/mingguan/bulanan)

### Admin  
1. ✓ Dashboard dengan low stock alert
2. ✓ Buat transaksi penjualan manual
3. ✓ Kelola produk & stok
4. ✓ Lihat laporan penjualan
5. ✓ Scan barcode untuk input cepat

### Customer
1. ✓ Belanja produk online
2. ✓ Search produk real-time
3. ✓ Keranjang belanja interaktif
4. ✓ Checkout multi-metode pembayaran
5. ✓ Lihat riwayat pesanan & invoice

---

## 🎁 Fitur Utama

### 🏪 Manajemen Produk
- ✅ Tambah/edit/hapus produk
- ✅ Kategori produk
- ✅ **Barcode generator otomatis**
- ✅ Tracking stok real-time
- ✅ Notifikasi stok rendah

### 💳 Penjualan
- ✅ Transaksi online (customer)
- ✅ Transaksi manual (admin)
- ✅ Keranjang belanja
- ✅ Invoice otomatis
- ✅ Multiple metode bayar

### 📊 Laporan & Analytics
- ✅ Dashboard dengan charts
- ✅ Laporan harian/mingguan/bulanan
- ✅ Export CSV
- ✅ Print-friendly format

### 🔐 Keamanan
- ✅ Login dengan username/email
- ✅ **Forgot password dengan token reset**
- ✅ Password hashing BCrypt
- ✅ Role-based access control
- ✅ Session management

### 🎨 User Interface
- ✅ Modern responsive design
- ✅ Beautiful gradient colors
- ✅ Interactive animations
- ✅ Real-time search
- ✅ Mobile-friendly

---

## 💡 Contoh Workflow

### Contoh 1: Owner - Atur Produk & Laporan

**Step 1: Login sebagai Owner**
- Username: owner
- Password: admin123

**Step 2: Buka Manajemen Produk**
- Menu → Produk
- Klik "Tambah Produk"

**Step 3: Tambah Produk Baru**
- Kode: MAS-011
- Nama: Serabi Kuah
- Kategori: Makanan Tradisional
- Harga: 15000
- Stok: 50
- Klik Simpan

**Step 4: Generate Barcode**
- Klik tombol barcode
- Barcode otomatis: MAS-00000011
- Klik print untuk cetak

**Step 5: Lihat Laporan**
- Menu → Laporan
- Pilih periode: Hari Ini
- Lihat penjualan & profit
- Export CSV untuk analisis

---

### Contoh 2: Customer - Belanja Online

**Step 1: Login sebagai Customer**
- Username: customer
- Password: admin123

**Step 2: Browsing Produk**
- URL: `/pages/customer/shop.php`
- Lihat semua produk dalam grid
- Harga, stok, kategori tampil jelas

**Step 3: Search Produk**
- Cari "Keripik"
- Hasil real-time langsung tampil

**Step 4: Tambah ke Keranjang**
- Pilih produk
- Ubah kuantitas (misal: 2)
- Klik "Tambah ke Keranjang"
- Notifikasi sukses

**Step 5: Checkout**
- Klik Cart (icon keranjang)
- Lihat ringkasan: subtotal, pajak, total
- Pilih pembayaran: Tunai / Transfer / Kartu
- Klik Checkout
- Invoice otomatis dibuat!

**Step 6: Lihat Riwayat**
- Menu → Riwayat Pesanan
- Lihat semua pembelian sebelumnya
- Klik lihat untuk detail & print invoice

---

### Contoh 3: Admin - Penjualan Manual & Stok

**Step 1: Login sebagai Admin**
- Username: admin
- Password: admin123

**Step 2: Buat Penjualan Manual (POS)**
- Menu → Penjualan
- Klik "Buat Penjualan"
- Scan barcode atau pilih produk
- Masukkan kuantitas
- Sistem hitung otomatis
- Pilih metode bayar
- Simpan = Transaksi OK!

**Step 3: Check Low Stock**
- Dashboard ada alert
- Produk dengan stok < minimum
- Klik "Restock" untuk edit stok

**Step 4: Edit Stok Produk**
- Menu → Inventory
- Cari produk
- Klik Edit
- Update stok
- Sistem tracking otomatis

---

## ❓ FAQ Cepat

### Q: Bagaimana jika lupa password?
**A**: Klik "Lupa password?" di login, masukkan email, ikuti link reset

### Q: Bisa scan barcode?
**A**: Ya! Beli barcode scanner USB, scan langsung di halaman penjualan

### Q: Data aman?
**A**: Password terenkripsi BCrypt, SSL ready, database terstruktur

### Q: Bisa tambah user baru?
**A**: Owner bisa di menu "Kelola User", atau orang bisa register sendiri

### Q: Export laporan ke Excel?
**A**: Ya, menu Laporan → Export CSV, buka di Excel

### Q: Gambar produk bisa diupload?
**A**: Ya, saat edit produk, ada field upload gambar

### Q: Multiple warehouse?
**A**: Fitur coming soon, saat ini 1 warehouse

---

## 📖 Dokumentasi Lengkap

### File Dokumentasi:
1. **README.md** - Dokumentasi teknis lengkap
2. **USER_GUIDE.md** - Panduan pengguna detail
3. **API_DOCUMENTATION.md** - API endpoints reference
4. **QUICK_START.md** - File ini!

### Akses:
```
http://localhost/toko_mas_FINAL_FIX/README.md
http://localhost/toko_mas_FINAL_FIX/USER_GUIDE.md
http://localhost/toko_mas_FINAL_FIX/API_DOCUMENTATION.md
```

---

## 🐛 Troubleshooting Cepat

| Problem | Solusi |
|---------|--------|
| Database error | Jalankan `/setup.php` lagi |
| Login fail | Gunakan akun demo atau register baru |
| Produk tidak tampil | Load sample: `/init_sample_data.php` |
| Print tidak jalan | Refresh F5, atau pakai Ctrl+P |
| Email tidak terkirim | Demo mode, link ditampilkan di layar |

---

## 🎯 Next Steps

1. **Explore Dashboard**: Lihat statistik & chart
2. **Add Products**: Buat produk sendiri, test barcode
3. **Make Sales**: Buat transaksi (customer atau admin)
4. **Check Reports**: Lihat laporan penjualan
5. **Manage Users**: Tambah user baru

---

## 📞 Support

**Email**: info@tokomasuda.com  
**Telepon**: +62 812-3456-789  
**Lokasi**: Cilegon, Banten

---

## 🎉 Selamat!

Sistem Informasi Penjualan Toko Mas Uda sudah siap digunakan!

**Happy selling! 🚀**

---

Version 1.0 | 2026 | MIT License
