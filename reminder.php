<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/koneksi.php";
require_once "includes/auth_user.php";

$userId = (int)$_SESSION['user_id'];

// tambah reminder
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $title = trim($_POST['title'] ?? '');
    $date  = $_POST['reminder_date'] ?? '';

    if ($title !== '' && $date !== '') {
        $status = 'pending';
        $stmt = mysqli_prepare($conn, "INSERT INTO reminders(user_id, title, reminder_date, status, created_at) VALUES(?,?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "isss", $userId, $title, $date, $status);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: reminder.php");
    exit;
}

// tandai done
if (isset($_GET['done'])) {
    $id = (int)$_GET['done'];
    mysqli_query($conn, "UPDATE reminders SET status='done' WHERE id=$id AND user_id=$userId");
    header("Location: reminder.php");
    exit;
}

// list reminder
$res = mysqli_query($conn, "SELECT * FROM reminders WHERE user_id=$userId ORDER BY status ASC, reminder_date ASC");
$items = [];
while ($row = mysqli_fetch_assoc($res)) { $items[] = $row; }

$pageTitle = "Reminder - FinGoal";
require_once "includes/header.php";
require_once "includes/navbar_user.php";
?>
<div class="container mt-4 mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="fg-card">
                <h5 class="mb-3">Tambah Reminder</h5>
                <form method="post" class="fg-form">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" placeholder="Bayar cicilan, nabung HP..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="reminder_date" class="form-control" required>
                    </div>
                    <button class="fg-btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="fg-card h-100">
                <h5 class="mb-3">Daftar Reminder</h5>
                <?php if (!$items): ?>
                    <p class="text-muted">Belum ada reminder.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($items as $it): ?>
                            <li class="list-group-item bg-transparent text-light d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="<?= $it['status'] === 'done' ? 'text-decoration-line-through text-muted' : '' ?>">
                                        <?= htmlspecialchars($it['title']) ?>
                                    </div>
                                    <small class="text-muted">
                                        Tanggal: <?= htmlspecialchars($it['reminder_date']) ?>
                                    </small>
                                </div>
                                <?php if ($it['status'] !== 'done'): ?>
                                    <a href="?done=<?= $it['id'] ?>" class="btn btn-sm btn-outline-success">Done</a>
                                <?php else: ?>
                                    <span class="badge bg-success">Done</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
