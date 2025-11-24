<?php
session_start();
require_once "config/koneksi.php";

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Email dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $errors[] = "Email atau password salah.";
        }
    }
}

$pageTitle = "Login - FinGoal";
require_once "includes/header.php";
?>


<div class="fg-auth-card">
    <div class="fg-auth-logo mb-3 text-center">
    <img src="assets/img/fingoal.png" alt="FinGoal" height="40">
    </div>
    <h4 class="text-center mb-3">Login to FinGoal</h4>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success py-2">
            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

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
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="fg-btn-primary w-100 mt-2">Login</button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.9rem;">
        Belum punya akun? <a href="register.php">Register</a>
    </p>
</div>

<?php require_once "includes/footer.php"; ?>