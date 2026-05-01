<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? 'customer';
    if ($role == 'owner') {
        header("Location: /toko_mas_FINAL_FIX/pages/owner/dashboard.php");
    } elseif ($role == 'admin') {
        header("Location: /toko_mas_FINAL_FIX/pages/admin/dashboard.php");
    } else {
        header("Location: /toko_mas_FINAL_FIX/pages/customer/shop.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Mas Uda - Toko Snack Online Terpercaya</title>
    <link rel="stylesheet" href="/toko_mas_FINAL_FIX/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #2c3e50 0%, #e74c3c 100%);
            color: white;
            padding: 6rem 2rem;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .hero-buttons a {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .hero-buttons .btn-primary {
            background: white;
            color: #e74c3c;
        }
        
        .hero-buttons .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .hero-buttons a:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-card i {
            font-size: 3rem;
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .products-showcase {
            background: #f8f9fa;
            padding: 4rem 2rem;
        }
        
        .products-showcase h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 2rem;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .product-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .product-item:hover {
            transform: scale(1.05);
        }
        
        .product-image {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
        }
        
        .product-info {
            padding: 1rem;
        }
        
        .product-info h4 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .product-info .price {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .cta-section {
            background: #2c3e50;
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: background 0.3s;
        }
        
        .cta-button:hover {
            background: #c0392b;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            padding: 3rem 2rem;
            background: white;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            color: #e74c3c;
            font-weight: bold;
        }
        
        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" style="position: relative; z-index: 100;">
        <div class="navbar-container">
            <div class="navbar-logo">
                <i class="fas fa-store"></i> TOKO MAS UDA
            </div>
            <ul class="navbar-menu">
                <li><a href="#features"><i class="fas fa-info-circle"></i> Tentang</a></li>
                <li><a href="/toko_mas_FINAL_FIX/login.php" style="background: #e74c3c; padding: 8px 15px; border-radius: 5px; color: white;"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="/toko_mas_FINAL_FIX/register.php" style="background: #27ae60; padding: 8px 15px; border-radius: 5px; color: white;"><i class="fas fa-user-plus"></i> Daftar</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1><i class="fas fa-store"></i> Toko Mas Uda</h1>
        <p>Snack Premium Terpercaya di Cilegon, Banten</p>
        <p style="font-size: 1rem; margin-bottom: 2rem;">Belanja snack favorit Anda dengan mudah, cepat, dan aman</p>
        <div class="hero-buttons">
            <a href="/toko_mas_FINAL_FIX/login.php" class="btn-primary">
                <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
            </a>
            <a href="/toko_mas_FINAL_FIX/register.php" class="btn-secondary">
                <i class="fas fa-user-plus"></i> Daftar Member
            </a>
        </div>
    </section>

    <!-- Stats Section -->
    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">Pelanggan Aktif</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Produk Pilihan</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Transaksi Berhasil</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Kepuasan Pelanggan</div>
        </div>
    </div>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="feature-card">
            <i class="fas fa-lock"></i>
            <h3>Keamanan Terjamin</h3>
            <p>Sistem login yang aman dengan enkripsi password BCrypt dan verifikasi token</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-shopping-cart"></i>
            <h3>Belanja Mudah</h3>
            <p>Interface yang user-friendly untuk memudahkan Anda mencari dan membeli produk</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-truck"></i>
            <h3>Pengiriman Cepat</h3>
            <p>Proses checkout yang cepat dengan berbagai metode pembayaran</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-barcode"></i>
            <h3>Barcode System</h3>
            <p>Sistem barcode terintegrasi untuk tracking produk yang akurat</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-chart-bar"></i>
            <h3>Laporan Lengkap</h3>
            <p>Dashboard dengan analitik penjualan untuk owner dan admin</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h3>Dukungan Pelanggan</h3>
            <p>Tim support yang siap membantu Anda 24/7 untuk pertanyaan apapun</p>
        </div>
    </section>

    <!-- Products Showcase -->
    <section class="products-showcase">
        <h2><i class="fas fa-candy"></i> Produk Unggulan</h2>
        <div class="product-grid">
            <div class="product-item">
                <div class="product-image">🍪</div>
                <div class="product-info">
                    <h4>Kue Kering</h4>
                    <p class="price">Rp 15.000 - Rp 25.000</p>
                </div>
            </div>
            
            <div class="product-item">
                <div class="product-image">🍩</div>
                <div class="product-info">
                    <h4>Donat Lezat</h4>
                    <p class="price">Rp 10.000 - Rp 20.000</p>
                </div>
            </div>
            
            <div class="product-item">
                <div class="product-image">🌽</div>
                <div class="product-info">
                    <h4>Snack Jagung</h4>
                    <p class="price">Rp 12.000 - Rp 18.000</p>
                </div>
            </div>
            
            <div class="product-item">
                <div class="product-image">🥜</div>
                <div class="product-info">
                    <h4>Kacang Goreng</h4>
                    <p class="price">Rp 8.000 - Rp 15.000</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Siap untuk Berbelanja?</h2>
        <p>Dapatkan akses ke ribuan snack premium pilihan</p>
        <a href="/toko_mas_FINAL_FIX/register.php" class="cta-button">
            <i class="fas fa-user-plus"></i> Daftar Sekarang - GRATIS
        </a>
    </section>

    <!-- Footer -->
    <?php include '/xampp/htdocs/toko_mas_FINAL_FIX/includes/footer.php'; ?>
</body>
</html>
