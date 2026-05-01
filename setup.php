<?php
// Toko Mas Uda - Automatic Setup & Installation

$setup_complete = false;
$setup_message = '';
$setup_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'setup') {
    include 'config/database.php';
    
    try {
        // Run database initialization
        $init_file = file_get_contents('config/init_db.php');
        ob_start();
        eval('?>' . substr($init_file, 5));
        $output = ob_get_clean();
        
        // Load sample data
        $sample_file = file_get_contents('init_sample_data.php');
        ob_start();
        eval('?>' . substr($sample_file, 5));
        $output2 = ob_get_clean();
        
        $setup_complete = true;
        $setup_message = 'Setup berhasil! Database dan data sample telah dibuat.';
    } catch (Exception $e) {
        $setup_error = 'Error: ' . $e->getMessage();
    }
}

$page_title = "Toko Mas Uda - Setup & Installation";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="/toko_mas_FINAL_FIX/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 20px;
        }

        .setup-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 2.5rem;
        }

        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .setup-icon {
            font-size: 4rem;
            color: #e74c3c;
            margin-bottom: 1rem;
        }

        .setup-header h1 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .setup-header p {
            color: #7f8c8d;
        }

        .setup-steps {
            margin: 2rem 0;
        }

        .step {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-left: 4px solid #e74c3c;
            border-radius: 4px;
        }

        .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step-content h4 {
            margin-top: 0;
            color: #2c3e50;
        }

        .setup-button {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #28a745;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #dc3545;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #3498db;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .info-box h4 {
            margin-top: 0;
            color: #2c3e50;
        }

        .info-box ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }

        .info-box li {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card">
            <div class="setup-header">
                <div class="setup-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h1>Selamat Datang ke Toko Mas Uda</h1>
                <p>Sistem Informasi Penjualan Berbasis Website</p>
            </div>

            <?php if ($setup_complete): ?>
                <div class="success-message">
                    <strong><i class="fas fa-check-circle"></i> Setup Berhasil!</strong><br>
                    Database telah dibuat dan data sample telah dimuat. Silakan login untuk memulai.
                </div>

                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Akun Demo Anda:</h4>
                    <ul>
                        <li><strong>Owner</strong>: username=owner, password=admin123</li>
                        <li><strong>Admin</strong>: username=admin, password=admin123</li>
                        <li><strong>Customer</strong>: username=customer, password=admin123</li>
                    </ul>
                </div>

                <div class="setup-button">
                    <a href="/toko_mas_FINAL_FIX/login.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 2rem;">
                        <i class="fas fa-sign-in-alt"></i> Login Sekarang
                    </a>
                </div>
            <?php elseif ($setup_error): ?>
                <div class="error-message">
                    <strong><i class="fas fa-exclamation-circle"></i> Error Setup</strong><br>
                    <?php echo htmlspecialchars($setup_error); ?>
                </div>

                <div class="setup-button">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="setup">
                        <button type="submit" class="btn btn-primary" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                            <i class="fas fa-redo"></i> Coba Lagi
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <p style="color: #7f8c8d; text-align: center; margin-bottom: 2rem;">
                    Untuk memulai menggunakan sistem, silakan klik tombol di bawah untuk melakukan setup otomatis.
                </p>

                <div class="setup-steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Buat Database</h4>
                            <p>Database MySQL dan tabel akan dibuat secara otomatis</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Load Sample Data</h4>
                            <p>10 produk sample akan ditambahkan untuk demo</p>
                        </div>
                    </div>

                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Login & Mulai</h4>
                            <p>Gunakan akun demo untuk login dan eksplorasi sistem</p>
                        </div>
                    </div>
                </div>

                <div class="info-box">
                    <h4><i class="fas fa-tools"></i> Requirement:</h4>
                    <ul>
                        <li>XAMPP berjalan (Apache & MySQL aktif)</li>
                        <li>PHP 7.4+</li>
                        <li>MySQL 5.7+</li>
                    </ul>
                </div>

                <div class="setup-button">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="setup">
                        <button type="submit" class="btn btn-success" style="font-size: 1.1rem; padding: 0.75rem 2rem;">
                            <i class="fas fa-cogs"></i> Mulai Setup Sekarang
                        </button>
                    </form>
                    <a href="/toko_mas_FINAL_FIX/login.php" class="btn btn-secondary" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                        <i class="fas fa-arrow-right"></i> Ke Login
                    </a>
                </div>

                <hr style="margin: 2rem 0; border: none; border-top: 1px solid #eee;">

                <div style="text-align: center; color: #7f8c8d; font-size: 0.9rem;">
                    <p>
                        <strong>Dokumentasi:</strong><br>
                        <a href="/toko_mas_FINAL_FIX/README.md" style="color: #e74c3c;">README.md</a> | 
                        <a href="/toko_mas_FINAL_FIX/API_DOCUMENTATION.md" style="color: #e74c3c;">API Documentation</a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
