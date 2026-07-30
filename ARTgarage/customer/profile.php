<?php
require_once '../includes/functions.php';
startSession();
requireCustomer();

$pdo = getDB();
$userId = $_SESSION['user_id'];
$errors = [];
$message = '';

$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction = sanitize($_POST['form_action'] ?? '');

    if ($formAction === 'update_profile') {
        $name    = sanitize($_POST['name'] ?? '');
        $phone   = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $city    = sanitize($_POST['city'] ?? '');
        $prov    = sanitize($_POST['province'] ?? '');

        if (empty($name)) $errors[] = 'Nama tidak boleh kosong.';

        $newAvatar = $user['avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            $uploaded = uploadImage($_FILES['avatar'], 'avatars');
            if ($uploaded) $newAvatar = $uploaded;
            else $errors[] = 'Gagal upload foto profil.';
        }

        if (empty($errors)) {
            $pdo->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, province=?, avatar=? WHERE id=?")
                ->execute([$name, $phone, $address, $city, $prov, $newAvatar, $userId]);
            $_SESSION['name'] = $name;
            $_SESSION['avatar'] = $newAvatar;
            $message = 'Profil berhasil diperbarui!';
            $user['name'] = $name; $user['phone'] = $phone; $user['address'] = $address;
            $user['city'] = $city; $user['province'] = $prov; $user['avatar'] = $newAvatar;
        }
    }

    if ($formAction === 'change_password') {
        $currentPwd = $_POST['current_password'] ?? '';
        $newPwd     = $_POST['new_password'] ?? '';
        $confirmPwd = $_POST['confirm_password'] ?? '';

        if (!password_verify($currentPwd, $user['password'])) $errors[] = 'Password lama tidak sesuai.';
        if (strlen($newPwd) < 8) $errors[] = 'Password baru minimal 8 karakter.';
        if ($newPwd !== $confirmPwd) $errors[] = 'Konfirmasi password tidak cocok.';

        if (empty($errors)) {
            $hashed = password_hash($newPwd, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $userId]);
            $message = 'Password berhasil diubah!';
        }
    }
}

$pageTitle = 'Edit Profil - ARTgarage';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Poppins:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
</head>
<body class="bg-dark-custom">
<div class="dashboard-wrapper">
    <?php include '../includes/customer-sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb"><span class="current-page">Edit Profil</span></div>
            </div>
        </div>
        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
            <div class="alert mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;color:#FCA5A5">
                <?php foreach ($errors as $e): ?><div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Profile Update -->
                <div class="col-lg-7">
                    <div class="admin-card">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-user-edit"></i>Informasi Profil</div></div>
                        <div class="admin-card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="form_action" value="update_profile">

                                <!-- Avatar -->
                                <div class="text-center mb-4">
                                    <img src="<?= getAvatarImage($user['avatar']) ?>" id="avatarPreview"
                                         style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid #F97316"
                                         onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'">
                                    <div class="mt-2">
                                        <label for="avatarInput" class="btn btn-sm btn-outline-orange" style="cursor:pointer">
                                            <i class="fas fa-camera me-1"></i>Ganti Foto
                                        </label>
                                        <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*" onchange="previewAvatar(this)">
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label-dark">Nama Lengkap *</label>
                                        <input type="text" name="name" class="form-control form-control-dark" value="<?= htmlspecialchars($user['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-dark">Nomor WhatsApp</label>
                                        <input type="tel" name="phone" class="form-control form-control-dark" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label-dark">Email <small class="text-muted">(tidak bisa diubah)</small></label>
                                        <input type="email" class="form-control form-control-dark" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label-dark">Alamat Lengkap</label>
                                        <textarea name="address" class="form-control form-control-dark" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-dark">Kota</label>
                                        <input type="text" name="city" class="form-control form-control-dark" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-dark">Provinsi</label>
                                        <input type="text" name="province" class="form-control form-control-dark" value="<?= htmlspecialchars($user['province'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-orange px-4">
                                        <i class="fas fa-save me-2"></i>Simpan Profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="col-lg-5">
                    <div class="admin-card">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-lock"></i>Ganti Password</div></div>
                        <div class="admin-card-body">
                            <form method="POST">
                                <input type="hidden" name="form_action" value="change_password">
                                <div class="mb-3">
                                    <label class="form-label-dark">Password Lama</label>
                                    <input type="password" name="current_password" class="form-control form-control-dark" placeholder="••••••••" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label-dark">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control form-control-dark" placeholder="Min. 8 karakter" required minlength="8">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label-dark">Konfirmasi Password</label>
                                    <input type="password" name="confirm_password" class="form-control form-control-dark" placeholder="Ulangi password baru" required>
                                </div>
                                <button type="submit" class="btn btn-orange w-100">
                                    <i class="fas fa-key me-2"></i>Ganti Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
