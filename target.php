<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/koneksi.php";
require_once "includes/auth_user.php";

$userId = (int)$_SESSION['user_id'];

// handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $title    = trim($_POST['title'] ?? '');
    $target   = (float)($_POST['target_amount'] ?? 0);
    $deadline = $_POST['deadline'] ?: null;
    // enum di DB: 'low','medium','high' → pastikan lower case
    $priority = strtolower($_POST['priority'] ?? 'medium');
    if (!in_array($priority, ['low','medium','high'])) {
        $priority = 'medium';
    }

    if ($title && $target > 0) {
        $sql = "INSERT INTO goals
                (user_id, title, target_amount, current_amount, deadline, priority, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = mysqli_prepare($conn, $sql);
        $zero = 0.0;

        // i = int, s = string, d = double
        // user_id (i), title (s), target_amount (d), current_amount (d), deadline (s), priority (s)
        mysqli_stmt_bind_param($stmt, "isddss",
            $userId,
            $title,
            $target,
            $zero,
            $deadline,
            $priority
        );

        if (!mysqli_stmt_execute($stmt)) {
            // kalau mau debug:
            // echo "ERROR: ".mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }
    header("Location: target.php");
    exit;
}

// handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM goals WHERE id=$id AND user_id=$userId");
    header("Location: target.php");
    exit;
}

// fetch goals
$res = mysqli_query($conn, "SELECT * FROM goals WHERE user_id=$userId ORDER BY created_at DESC");
$goals = [];
while ($row = mysqli_fetch_assoc($res)) {
    $goals[] = $row;
}

$pageTitle = "Plan - FinGoal";
require_once "includes/header.php";
require_once "includes/navbar_user.php";
?>

<div class="container mt-4 mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="fg-card">
                <h5 class="mb-3">Tambah Goal Baru</h5>
                <form method="post" class="fg-form">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Judul Goal</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Nominal (Rp)</label>
                        <input type="number" name="target_amount" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prioritas</label>
                        <select name="priority" class="form-select">
                            <option>Low</option>
                            <option selected>Medium</option>
                            <option>High</option>
                        </select>
                    </div>
                    <button type="submit" class="fg-btn-primary w-100">Simpan Goal</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="fg-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Daftar Goal</h5>
                    <small class="text-muted">Total: <?= count($goals) ?> goal</small>
                </div>
                <div class="row g-3">
                    <?php foreach ($goals as $g):
                        $percent = $g['target_amount'] > 0
                            ? min(100, round($g['current_amount'] / $g['target_amount'] * 100))
                            : 0;
                        $badgeClass = 'badge-priority-medium';
                        if (strtolower($g['priority']) === 'high') $badgeClass = 'badge-priority-high';
                        if (strtolower($g['priority']) === 'low') $badgeClass = 'badge-priority-low';
                    ?>
                    <div class="col-md-6">
                        <div class="fg-card-soft h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fg-goal-title"><?= htmlspecialchars($g['title']) ?></div>
                                    <span class="badge <?= $badgeClass ?> text-uppercase" style="font-size:.7rem;"><?= strtoupper($g['priority']) ?></span>
                                </div>
                                <small class="d-block text-muted">Target: Rp <?= number_format($g['target_amount'],0,',','.') ?></small>
                                <small class="d-block text-muted">Terkumpul: Rp <?= number_format($g['current_amount'],0,',','.') ?></small>
                                <small class="d-block text-muted mb-2"><?= $percent ?>% complete</small>
                                <div class="fg-progress mb-2">
                                    <div class="fg-progress-bar" style="width: <?= $percent ?>%;"></div>
                                </div>
                                <small class="text-muted">Deadline: <?= htmlspecialchars($g['deadline']) ?: '-' ?></small>
                            </div>
                            <div class="mt-3 text-end">
                                <a href="?delete=<?= $g['id'] ?>" data-confirm="Hapus goal ini?" class="btn btn-sm btn-outline-danger">Hapus</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (!$goals): ?>
                        <p class="text-muted mt-2">Belum ada goal, tambah dulu di sebelah kiri.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
