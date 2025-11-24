<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/koneksi.php";
require_once "includes/auth_user.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

// Jika submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $goal_id = (int)($_POST['goal_id'] ?? 0);
    $amount  = (float)($_POST['amount'] ?? 0);

    if ($goal_id > 0 && $amount > 0) {
        // Update current_amount
        $sql = "UPDATE goals 
                SET current_amount = current_amount + ? 
                WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "dii", $amount, $goal_id, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Progress goal berhasil ditambahkan!";
        } else {
            $message = "Gagal menambah progress: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        $message = "Pilih goal dan nominal yang valid.";
    }
}

// Ambil semua goals user
$goals = [];
$sql = "SELECT id, title, target_amount, current_amount 
        FROM goals 
        WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($res)) {
    $goals[] = $row;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Progress Goal - FinGoal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h3 class="mb-3">Tambah Progress Goal</h3>

    <?php if ($message): ?>
        <div class="alert alert-info py-2"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="card p-3 bg-secondary">
        <div class="mb-3">
            <label class="form-label">Pilih Goal</label>
            <select name="goal_id" class="form-select" required>
                <option value="">-- pilih goal --</option>
                <?php foreach ($goals as $g): ?>
                    <option value="<?php echo $g['id']; ?>">
                        <?php echo htmlspecialchars($g['title']); ?> 
                        (Rp <?php echo number_format($g['current_amount'],0,',','.'); ?>
                        / Rp <?php echo number_format($g['target_amount'],0,',','.'); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nominal Setoran</label>
            <input type="number" name="amount" class="form-control" min="1" required>
        </div>

        <button class="btn btn-info">Tambah Progress</button>
    </form>

    <a href="target.php" class="btn btn-outline-light mt-3">Kembali ke Goal Plan</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
