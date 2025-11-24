<?php
session_start();
require_once "config/koneksi.php";

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = "Semua field wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if ($password !== $confirm) {
        $errors[] = "Konfirmasi password tidak sama.";
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Email sudah terdaftar.";
        }
        mysqli_stmt_close($stmt);
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $role = 'user';
        $stmt = mysqli_prepare($conn, "INSERT INTO users(name, email, password, role, created_at) VALUES(?,?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $role);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Registrasi berhasil, silakan login.";
            header("Location: login.php");
            exit;
        } else {
            $errors[] = "Gagal menyimpan data.";
        }
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = "Register - FinGoal";
require_once "includes/header.php";
?>


<div class="fg-auth-card">
    <div class="fg-auth-logo mb-3 text-center">
    <img src="assets/img/fingoal.png" alt="FinGoal" height="40">
    </div>

    <h4 class="text-center mb-3">Create your FinGoal account</h4>

    <?php if ($errors): ?>
        <div class="alert alert-danger py-2">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                   required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="fg-btn-primary w-100 mt-2">Register</button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.9rem;">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>

</div>
<?php require_once "includes/footer.php"; ?>

