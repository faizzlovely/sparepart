<?php
require_once '../includes/functions.php';
startSession();

if (isLoggedIn()) {
    redirect(isAdmin() ? BASE_URL . '/admin/' : BASE_URL . '/customer/dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token tidak valid. Silakan refresh halaman.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if (empty($email) || empty($password)) {
            $errors[] = 'Email dan password wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        } else {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['avatar'] = $user['avatar'] ?? 'default-avatar.png';

                if ($remember) {
                    setcookie('artgarage_email', $email, time() + 86400 * 30, '/', '', false, true);
                }

                $redirect = $_GET['redirect'] ?? '';
                if (!empty($redirect) && strpos($redirect, BASE_URL) !== false) {
                    redirect($redirect);
                }
                redirect($user['role'] === 'admin' ? BASE_URL . '/admin/' : BASE_URL . '/customer/dashboard.php');
            } else {
                $errors[] = 'Email atau password salah. Silakan coba lagi.';
            }
        }
    }
}

$csrfToken = generateCSRF();
$rememberedEmail = $_COOKIE['artgarage_email'] ?? $email;
$pageTitle = 'Login - ARTgarage';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Poppins:wght@400;500;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animation.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
    <input type="hidden" id="base_url" value="<?= BASE_URL ?>">
</head>
<body>
<div class="auth-decor d1"></div>
<div class="auth-decor d2"></div>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <!-- Logo -->
            <div class="auth-logo">
                <a href="<?= BASE_URL ?>">
                    <span class="auth-brand">
                        <span style="color:#F97316">ART</span><span style="color:white">garage</span>
                    </span>
                    <div class="auth-tagline">Performance Racing Parts</div>
                </a>
            </div>

            <h2 class="auth-title"><i class="fas fa-sign-in-alt me-2 text-orange" style="color:#F97316"></i>Masuk Akun</h2>
            <p class="auth-subtitle">Selamat datang kembali, racer!</p>

            <?php if (!empty($errors)): ?>
            <div class="alert" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:10px;color:#FCA5A5;font-size:0.85rem">
                <?php foreach ($errors as $err): ?>
                <div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                <div class="mb-3">
                    <label class="form-label-dark">Email</label>
                    <div class="input-group input-group-dark">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               placeholder="email@artgarage.com"
                               value="<?= htmlspecialchars($rememberedEmail) ?>"
                               required autocomplete="email">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-dark">Password</label>
                    <div class="input-group input-group-dark">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control"
                               placeholder="••••••••"
                               required autocomplete="current-password">
                        <button type="button" class="toggle-password" onclick="togglePwd()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label" for="rememberMe" style="color:#94A3B8;font-size:0.8rem">Ingat saya</label>
                    </div>
                    <a href="#" style="color:#F97316;font-size:0.8rem;text-decoration:none">Lupa password?</a>
                </div>

                <button type="submit" class="btn-auth" id="loginBtn">
                    <i class="fas fa-sign-in-alt me-2"></i>MASUK
                </button>
            </form>

            <div class="auth-divider">atau</div>

            <!-- Demo Login Info -->
            <div style="background:rgba(249,115,22,0.05);border:1px solid rgba(249,115,22,0.2);border-radius:12px;padding:0.75rem;margin-bottom:1rem;font-size:0.75rem;color:#94A3B8">
                <div class="mb-1"><strong style="color:#F97316">Demo Admin:</strong> admin@artgarage.com | admin123</div>
                <div><strong style="color:#10B981">Demo Customer:</strong> rizky@gmail.com | password</div>
            </div>

            <div class="auth-footer">
                Belum punya akun? <a href="register.php">Daftar Sekarang</a>
            </div>

            <div class="auth-footer mt-1">
                <a href="<?= BASE_URL ?>" style="color:#475569;font-size:0.8rem;text-decoration:none">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>MEMPROSES...';
    btn.disabled = true;
    setTimeout(() => {
        btn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>MASUK';
        btn.disabled = false;
    }, 5000);
});
</script>
</body>
</html>
