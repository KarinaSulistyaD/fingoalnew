<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/koneksi.php";
require_once "includes/auth_user.php";

$userId = (int)$_SESSION['user_id'];

// --- state untuk edit form ---
$editId   = null;
$editRow  = null;

// jika klik tombol Edit (GET)
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM cashflow WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $editId, $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $editRow = mysqli_fetch_assoc($res) ?: null;
    mysqli_stmt_close($stmt);
}

// handle submit ADD / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? 'add';
    $id      = (int)($_POST['id'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $nominal = (float)($_POST['nominal'] ?? 0);
    $jenis   = $_POST['jenis'] ?? '';
    $kategori= trim($_POST['kategori'] ?? '');

    if ($nominal > 0 && in_array($jenis, ['income', 'outcome'], true)) {
        if ($action === 'update' && $id > 0) {
            // UPDATE
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE cashflow 
                 SET tanggal = ?, nominal = ?, jenis = ?, kategori = ?
                 WHERE id = ? AND user_id = ?"
            );
            mysqli_stmt_bind_param($stmt, "sdssii",
                $tanggal, $nominal, $jenis, $kategori, $id, $userId
            );
        } else {
            // INSERT (ADD)
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO cashflow(user_id, tanggal, nominal, jenis, kategori, created_at)
                 VALUES(?,?,?,?,?,NOW())"
            );
            mysqli_stmt_bind_param($stmt, "isdss",
                $userId, $tanggal, $nominal, $jenis, $kategori
            );
        }

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: cashflow.php");
    exit;
}

// delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM cashflow WHERE id=$id AND user_id=$userId");
    header("Location: cashflow.php");
    exit;
}

// data list per bulan (versi yang sudah kita buat sebelumnya)
$res = mysqli_query($conn, "
    SELECT * 
    FROM cashflow 
    WHERE user_id = $userId 
    ORDER BY tanggal DESC, id DESC
");

$rowsByMonth = [];
$monthStats  = [];

while ($r = mysqli_fetch_assoc($res)) {
    $ts       = strtotime($r['tanggal']);
    $monthKey = date('Y-m', $ts);

    $rowsByMonth[$monthKey][] = $r;

    if (!isset($monthStats[$monthKey])) {
        $monthStats[$monthKey] = ['income' => 0, 'outcome' => 0];
    }
    if ($r['jenis'] === 'income') {
        $monthStats[$monthKey]['income']  += (float)$r['nominal'];
    } else {
        $monthStats[$monthKey]['outcome'] += (float)$r['nominal'];
    }
}
krsort($rowsByMonth);

function bulanIndo($monthKey) {
    static $bulan = [
        '01' => 'Januari','02' => 'Februari','03' => 'Maret','04' => 'April',
        '05' => 'Mei','06' => 'Juni','07' => 'Juli','08' => 'Agustus',
        '09' => 'September','10' => 'Oktober','11' => 'November','12' => 'Desember',
    ];
    [$year, $m] = explode('-', $monthKey);
    return ($bulan[$m] ?? $monthKey) . " " . $year;
}

// summary bulan ini (punyamu tadi, termasuk incomePercent/outcomePercent)
$currentMonth = date('Y-m');
$q = mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN jenis='income' THEN nominal ELSE 0 END) AS income,
        SUM(CASE WHEN jenis='outcome' THEN nominal ELSE 0 END) AS outcome
    FROM cashflow
    WHERE user_id=$userId AND DATE_FORMAT(tanggal,'%Y-%m')='$currentMonth'
");
$sum     = mysqli_fetch_assoc($q);
$income  = (float)($sum['income'] ?? 0);
$outcome = (float)($sum['outcome'] ?? 0);

if ($income > 0) {
    $incomePercent  = 100;
    $outcomePercent = round($outcome / $income * 100);
} else {
    $incomePercent = 0;
    $outcomePercent = 0;
}

// ==== form state (prefill kalau edit) ====
$formTanggal  = $editRow['tanggal']  ?? date('Y-m-d');
$formNominal  = $editRow['nominal']  ?? '';
$formJenis    = $editRow['jenis']    ?? '';
$formKategori = $editRow['kategori'] ?? '';
$isEditing    = $editRow !== null;
$pageTitle = "Cashflow - FinGoal";

require_once "includes/header.php";
require_once "includes/navbar_user.php";
?>

<div class="container mt-4 mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="fg-card">
                <h5 class="mb-3">Input Cashflow</h5>
                <p class="text-muted small mb-3">Template form Bootstrap sederhana.</p>
                <form method="post" class="fg-form">
                <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'add' ?>">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="id" value="<?= (int)$editRow['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="<?= htmlspecialchars($formTanggal) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" min="1"
                        value="<?= htmlspecialchars($formNominal) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis</label>
                    <select name="jenis" class="form-select" required>
                        <option value="">-- pilih --</option>
                        <option value="income"  <?= $formJenis === 'income'  ? 'selected' : '' ?>>IN (Income)</option>
                        <option value="outcome" <?= $formJenis === 'outcome' ? 'selected' : '' ?>>OUT (Outcome)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori (opsional)</label>
                    <input type="text" name="kategori" class="form-control"
                        placeholder="gaji, makan, hiburan..."
                        value="<?= htmlspecialchars($formKategori) ?>">
                </div>

                <button type="submit" class="fg-btn-primary w-100">
                    <?= $isEditing ? 'Update' : 'Simpan' ?>
                </button>

                <?php if ($isEditing): ?>
                    <div class="text-center mt-2">
                        <a href="cashflow.php" class="text-muted small">Batal edit</a>
                    </div>
                <?php endif; ?>
            </form>

                <div class="fg-card-soft mt-4">
                    <h6 class="mb-2">Ringkasan Bulan Ini</h6>
                    <p class="text-muted small mb-2">Template progress bar dari Bootstrap style.</p>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Income</span><span><?= $incomePercent ?>%</span>
                    </div>
                    <div class="fg-progress mb-3">
                        <div class="fg-progress-bar" style="width: <?= $incomePercent ?>%;"></div>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Outcome</span><span><?= $outcomePercent ?>%</span>
                    </div>
                    <div class="fg-progress">
                        <div class="fg-progress-bar" style="width: <?= $outcomePercent ?>%; background: linear-gradient(90deg,#ff4b6a,#fb923c);"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="fg-card h-100">
                <h5 class="mb-3">Riwayat Cashflow</h5>
                <p class="small text-muted">Tabel sederhana Bootstrap.</p>
                <?php if ($rowsByMonth): ?>

                <?php foreach ($rowsByMonth as $monthKey => $rowsInMonth): 
                    $label    = bulanIndo($monthKey);
                    $inMonth  = $monthStats[$monthKey]['income']  ?? 0;
                    $outMonth = $monthStats[$monthKey]['outcome'] ?? 0;
                ?>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <h6 class="mb-0"><?= htmlspecialchars($label) ?></h6>
                            <small class="text-muted">
                                Income: Rp <?= number_format($inMonth,0,',','.') ?> &nbsp; | &nbsp;
                                Outcome: Rp <?= number_format($outMonth,0,',','.') ?>
                            </small>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-dark table-striped align-middle fg-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Kategori</th>
                                        <th>Nominal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($rowsInMonth as $r): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($r['tanggal']) ?></td>
                                        <td>
                                            <?php if ($r['jenis'] === 'income'): ?>
                                                <span class="badge bg-success">IN</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">OUT</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($r['kategori'] ?: '-') ?></td>
                                        <td>Rp <?= number_format($r['nominal'],0,',','.') ?></td>
                                        <td class="text-end">
                                            <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-outline-light me-1">Edit</a>
                                            <a href="?delete=<?= $r['id'] ?>" 
                                            data-confirm="Hapus transaksi ini?" 
                                            class="btn btn-sm btn-outline-danger">Hapus</a>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>

    <p class="text-muted">Belum ada data cashflow.</p>

<?php endif; ?>

            </div>
        </div>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
