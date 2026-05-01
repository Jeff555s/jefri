<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: /toko_mas_FINAL_FIX/index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/database.php';
    include 'includes/functions.php';

    $email = $_POST['email'] ?? '';

    if (empty($email)) {
        $error = 'Email harus diisi';
    } else {
        // Check if email exists
        $email_safe = $db->real_escape_string($email);
        $sql = "SELECT id FROM users WHERE email='$email_safe'";
        $result = $db->query($sql);

        if ($result && $result->num_rows > 0) {
            // Generate reset token
            $token = generateResetToken($email, $db);
            
            if ($token) {
                // In production, send email with reset link
                $reset_link = "http://localhost/toko_mas_FINAL_FIX/reset_password.php?token=" . $token;
                
                // For demo, show the link
                $success = 'Link reset password telah dikirim ke email Anda. <br><br><strong>Demo Link:</strong> <a href="' . $reset_link . '" target="_blank">' . $reset_link . '</a>';
            } else {
                $error = 'Terjadi kesalahan saat membuat token reset';
            }
        } else {
            $error = 'Email tidak ditemukan';
        }
    }
}

$page_title = "Lupa Password - Toko Mas Uda";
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
        .forgot-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50, #34495e);
        }

        .forgot-card {
            background: white;
            padding: 3rem;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        .forgot-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .forgot-header h1 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .forgot-header .logo-icon {
            font-size: 3rem;
            color: #e74c3c;
            margin-bottom: 1rem;
        }

        .forgot-header p {
            color: #7f8c8d;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }

        .forgot-btn {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .forgot-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }

        .back-link a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .alert {
            margin-bottom: 1.5rem;
        }

        .alert a {
            color: inherit;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-card">
            <div class="forgot-header">
                <div class="logo-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h1>Lupa Password?</h1>
                <p>Masukkan email Anda untuk reset password</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <strong>✗</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <strong>✓</strong> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Akun Anda
                    </label>
                    <input type="email" id="email" name="email" required>
                </div>

                <button type="submit" class="forgot-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Link Reset
                </button>
            </form>
            <?php endif; ?>

            <div class="back-link">
                <p><a href="/toko_mas_FINAL_FIX/login.php"><i class="fas fa-arrow-left"></i> Kembali ke Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
