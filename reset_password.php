<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = 'Token tidak valid';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/database.php';
    include 'includes/functions.php';

    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($password) || empty($password_confirm)) {
        $error = 'Password harus diisi';
    } elseif ($password !== $password_confirm) {
        $error = 'Password tidak sesuai';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } else {
        // Verify token
        $user = verifyResetToken($token, $db);
        if (!$user) {
            $error = 'Token tidak valid atau sudah kadaluarsa';
        } else {
            if (resetPassword($token, $password, $db)) {
                $success = 'Password berhasil direset! Silakan login dengan password baru Anda.';
                $token = '';
            } else {
                $error = 'Terjadi kesalahan saat reset password';
            }
        }
    }
}

$page_title = "Reset Password - Toko Mas Uda";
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
        .reset-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50, #34495e);
        }

        .reset-card {
            background: white;
            padding: 3rem;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .reset-header h1 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .reset-header .logo-icon {
            font-size: 3rem;
            color: #e74c3c;
            margin-bottom: 1rem;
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

        .reset-btn {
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

        .reset-btn:hover {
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

        .alert {
            margin-bottom: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <div class="logo-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Reset Password</h1>
                <p>Buat password baru Anda</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <strong>✗</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <strong>✓</strong> <?php echo htmlspecialchars($success); ?>
                    <br><a href="/toko_mas_FINAL_FIX/login.php">Klik di sini untuk login</a>
                </div>
            <?php endif; ?>

            <?php if (!$success && !$error): ?>
            <form method="POST" action="">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password Baru
                        </label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">
                            <i class="fas fa-lock"></i> Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirm" name="password_confirm" required>
                    </div>
                </div>

                <button type="submit" class="reset-btn">
                    <i class="fas fa-check"></i> Reset Password
                </button>
            </form>
            <?php endif; ?>

            <div class="back-link">
                <p><a href="/toko_mas_FINAL_FIX/login.php"><i class="fas fa-sign-in-alt"></i> Kembali ke Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
