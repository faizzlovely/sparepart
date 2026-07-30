<?php
require_once '../includes/functions.php';
startSession();

if (isLoggedIn()) {
    redirect(BASE_URL . '/customer/dashboard.php');
}

$errors = [];
$data = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token tidak valid.';
    } else {
        $data['name']     = sanitize($_POST['name'] ?? '');
        $data['email']    = trim($_POST['email'] ?? '');
        $data['phone']    = sanitize($_POST['phone'] ?? '');
        $password         = $_POST['password'] ?? '';
        $confirmPassword  = $_POST['confirm_password'] ?? '';
        $agreeTerms       = isset($_POST['agree_terms']);

        if (strlen($data['name']) < 3) $errors[] = 'Nama minimal 3 karakter.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
        if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
        if ($password !== $confirmPassword) $errors[] = 'Password dan konfirmasi tidak cocok.';
        if (!$agreeTerms) $errors[] = 'Anda harus menyetujui syarat dan ketentuan.';

        if (empty($errors)) {
            $pdo = getDB();
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkEmail->execute([$data['email']]);
            if ($checkEmail->fetch()) {
                $errors[] = 'Email sudah terdaftar. Gunakan email lain atau login.';
            } else {
                $hashedPwd = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'customer')");
                $stmt->execute([$data['name'], $data['email'], $hashedPwd, $data['phone']]);

                $userId = $pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user_id'] = $userId;
                $_SESSION['name'] = $data['name'];
                $_SESSION['email'] = $data['email'];
                $_SESSION['role'] = 'customer';
                $_SESSION['avatar'] = 'default-avatar.png';

                setFlash('success', 'Selamat datang di ARTgarage, ' . $data['name'] . '!');
                redirect(BASE_URL . '/customer/dashboard.php');
            }
        }
    }
}

$csrfToken = generateCSRF();
$pageTitle = 'Daftar - ARTgarage';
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
</head>
<body>
<div class="auth-decor d1"></div>
<div class="auth-decor d2"></div>

<div class="auth-page">
    <div class="auth-container" style="max-width: 500px">
        <div class="auth-card">
            <div class="auth-logo">
                <a href="<?= BASE_URL ?>">
                    <span class="auth-brand"><span style="color:#F97316">ART</span><span style="color:white">garage</span></span>
                    <div class="auth-tagline">Performance Racing Parts</div>
                </a>
            </div>

            <h2 class="auth-title"><i class="fas fa-user-plus me-2" style="color:#F97316"></i>Buat Akun</h2>
            <p class="auth-subtitle">Bergabung dengan komunitas racing ARTgarage</p>

            <?php if (!empty($errors)): ?>
            <div class="alert mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:10px;color:#FCA5A5;font-size:0.85rem">
                <?php foreach ($errors as $err): ?>
                <div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <label class="form-label-dark">Nama Lengkap</label>
                        <div class="input-group input-group-dark">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Nama lengkap Anda"
                                   value="<?= htmlspecialchars($data['name']) ?>"
                                   required minlength="3">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Email</label>
                        <div class="input-group input-group-dark">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control"
                                   placeholder="email@artgarage.com"
                                   value="<?= htmlspecialchars($data['email']) ?>"
                                   required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Nomor WhatsApp</label>
                        <div class="input-group input-group-dark">
                            <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                            <input type="tel" name="phone" class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   value="<?= htmlspecialchars($data['phone']) ?>">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Password</label>
                        <div class="input-group input-group-dark">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" id="pwdInput" class="form-control"
                                   placeholder="Minimal 8 karakter"
                                   required minlength="8"
                                   oninput="checkStrength(this.value)">
                            <button type="button" class="toggle-password" onclick="togglePwd('pwdInput','eyeIcon1')">
                                <i class="fas fa-eye" id="eyeIcon1"></i>
                            </button>
                        </div>
                        <div class="password-strength mt-1">
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="strength-text" id="strengthText">Masukkan password</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Konfirmasi Password</label>
                        <div class="input-group input-group-dark">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="confirm_password" id="confirmPwd" class="form-control"
                                   placeholder="Ulangi password"
                                   required>
                            <button type="button" class="toggle-password" onclick="togglePwd('confirmPwd','eyeIcon2')">
                                <i class="fas fa-eye" id="eyeIcon2"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="agree_terms" id="agreeTerms" required>
                    <label class="form-check-label" for="agreeTerms" style="color:#94A3B8;font-size:0.8rem">
                        Saya menyetujui <a href="#" style="color:#F97316">Syarat & Ketentuan</a> dan <a href="#" style="color:#F97316">Kebijakan Privasi</a> ARTgarage
                    </label>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="fas fa-user-plus me-2"></i>DAFTAR SEKARANG
                </button>
            </form>

            <div class="auth-footer mt-3">
                Sudah punya akun? <a href="login.php">Masuk Sekarang</a>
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
function togglePwd(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

function checkStrength(val) {
    const bar = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { class: '', label: 'Masukkan password' },
        { class: 'strength-weak', label: '⚠️ Lemah' },
        { class: 'strength-fair', label: '😐 Cukup' },
        { class: 'strength-good', label: '👍 Bagus' },
        { class: 'strength-strong', label: '🔒 Sangat Kuat' }
    ];
    const level = val.length === 0 ? 0 : Math.max(1, score);
    bar.className = 'strength-bar ' + (levels[level]?.class || '');
    text.textContent = levels[level]?.label || '';
}
</script>
</body>
</html>
