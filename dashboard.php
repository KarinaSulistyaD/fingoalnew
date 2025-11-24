<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/koneksi.php";
require_once "includes/auth_user.php";

$userId = (int)$_SESSION['user_id'];

// --- Summary Goals ---
$goalsSummary = [
    'total'      => 0,
    'target_sum' => 0,
    'current_sum'=> 0,
];

$sqlGoals = "
    SELECT 
        COUNT(*) AS total,
        COALESCE(SUM(target_amount),0) AS target_sum,
        COALESCE(SUM(current_amount),0) AS current_sum
    FROM goals 
    WHERE user_id = $userId
";

if ($resGoals = mysqli_query($conn, $sqlGoals)) {
    $row = mysqli_fetch_assoc($resGoals);
    if ($row) {
        $goalsSummary = $row;
    }
    mysqli_free_result($resGoals);
}

// --- Summary Cashflow (bulan ini) ---
// pakai tabel `cashflow` dan kolom `tanggal`, `nominal`, `jenis`
$currentMonth = date('Y-m');
$cashSummary = [
    'income'  => 0,
    'outcome' => 0,
];

$sqlCash = "
    SELECT 
        SUM(CASE WHEN jenis = 'income' THEN nominal ELSE 0 END) AS income,
        SUM(CASE WHEN jenis = 'outcome' THEN nominal ELSE 0 END) AS outcome
    FROM cashflow
    WHERE user_id = $userId
      AND DATE_FORMAT(tanggal,'%Y-%m') = '$currentMonth'
";

if ($resCash = mysqli_query($conn, $sqlCash)) {
    $row = mysqli_fetch_assoc($resCash);
    if ($row) {
        $cashSummary = $row;
    }
    mysqli_free_result($resCash);
}

// --- Ambil beberapa goal terakhir ---
$goals = [];
$sqlList = "
    SELECT id, title, target_amount, current_amount, deadline 
    FROM goals 
    WHERE user_id = $userId 
    ORDER BY created_at DESC 
    LIMIT 3
";

if ($resList = mysqli_query($conn, $sqlList)) {
    while ($row = mysqli_fetch_assoc($resList)) {
        $goals[] = $row;
    }
    mysqli_free_result($resList);
}

$pageTitle = "Dashboard - FinGoal";

require_once "includes/header.php";

require_once "includes/navbar_user.php";
?>
<div class="container mt-4 mb-5">
    <style>
    /* kecilkan semua angka dalam quick summary soalnya di css ga jalan*/
    .fg-card-soft .fg-stat-number {
        font-size: 1.2rem !important;   
        font-weight: 600;
        line-height: 1.2;
    }
    </style>

    <div class="fg-card mb-4">
        <div class="fg-banner">
            <h4 class="mb-1">HELLO, <?= strtoupper(htmlspecialchars($_SESSION['name'] ?? 'User')) ?>!</h4>
            <p class="mb-0">Let's start your finance plan to reach your goals.</p>
            <div class="fg-banner-pill">
                Today is <?= date('d M Y') ?>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="fg-card h-100">
                <h5 class="mb-3">Quick summary</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="fg-card-soft">
                            <small class="text-uppercase text-muted">Active goals</small>
                            <div class="fg-stat-number"><?= (int)($goalsSummary['total'] ?? 0) ?></div>
                            <small class="text-muted">total goals you are tracking</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="fg-card-soft">
                            <small class="text-uppercase text-muted">Saved</small>
                            <div class="fg-stat-number">
                                Rp <?= number_format((float)($goalsSummary['current_sum'] ?? 0), 0, ',', '.') ?>
                            </div>
                            <small class="text-muted">accumulated amount</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="fg-card-soft">
                            <small class="text-uppercase text-muted">Target</small>
                            <div class="fg-stat-number">
                                Rp <?= number_format((float)($goalsSummary['target_sum'] ?? 0), 0, ',', '.') ?>
                            </div>
                            <small class="text-muted">total goal target</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="fg-card-soft">
                            <small class="text-uppercase text-muted">Income (this month)</small>
                            <div class="fg-stat-number">
                                Rp <?= number_format((float)($cashSummary['income'] ?? 0), 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="fg-card-soft">
                            <small class="text-uppercase text-muted">Outcome (this month)</small>
                            <div class="fg-stat-number">
                                Rp <?= number_format((float)($cashSummary['outcome'] ?? 0), 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="fg-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Goal plan</h5>
                    <div class="d-flex gap-2">
                        <a href="target.php" class="text-decoration-none">Manage all goals →</a>
                        <a href="payment.php" class="btn btn-sm btn-outline-info">Add Payment</a>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="target.php" class="d-flex justify-content-center align-items-center fg-card-soft text-decoration-none text-muted" style="height:100%;">
                            <div class="text-center">
                                <div class="display-6 mb-1">+</div>
                                <div>add new goal</div>
                            </div>
                        </a>
                    </div>
                    <?php foreach ($goals as $g): 
                        $target  = (float)$g['target_amount'];
                        $current = (float)$g['current_amount'];
                        $percent = $target > 0 ? min(100, round($current / $target * 100)) : 0;
                    ?>
                    <div class="col-md-4">
                        <div class="fg-card-soft">
                            <div class="fg-goal-title mb-1"><?= htmlspecialchars($g['title']) ?></div>
                            <small class="text-muted"><?= $percent ?>% complete</small>
                            <div class="fg-progress my-2">
                                <div class="fg-progress-bar" style="width: <?= $percent ?>%;"></div>
                            </div>
                            <small class="d-block text-muted">
                                Target : Rp <?= number_format($target,0,',','.') ?>
                            </small>
                            <small class="d-block text-muted">
                                Now : Rp <?= number_format($current,0,',','.') ?>
                            </small>
                            <small class="d-block text-muted">
                                Date : <?= htmlspecialchars($g['deadline']) ?>
                            </small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (!count($goals)): ?>
                        <div class="col-md-8">
                            <p class="text-muted mb-0">Belum ada goal. Tambahkan lewat tombol "add new goal".</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="fg-card">
                <h6 class="mb-3">Income vs Outcome (this month)</h6>
                <?php
                $income  = (float)($cashSummary['income'] ?? 0);
                $outcome = (float)($cashSummary['outcome'] ?? 0);
                $totalIO = max($income + $outcome, 1);
                $incomePercent  = round($income / $totalIO * 100);
                $outcomePercent = round($outcome / $totalIO * 100);
                ?>
                <div class="mb-2 small d-flex justify-content-between">
                    <span>Income (this month)</span>
                    <span>Rp <?= number_format($income,0,',','.') ?></span>
                </div>
                <div class="fg-progress mb-3">
                    <div class="fg-progress-bar" style="width: <?= $incomePercent ?>%;"></div>
                </div>
                <div class="mb-2 small d-flex justify-content-between">
                    <span>Outcome (this month)</span>
                    <span>Rp <?= number_format($outcome,0,',','.') ?></span>
                </div>
                <div class="fg-progress mb-2">
                    <div class="fg-progress-bar" style="width: <?= $outcomePercent ?>%; background: linear-gradient(90deg,#ff4b6a,#fb923c);"></div>
                </div>
                <small class="text-muted">
                    Grafik ini menggunakan Bootstrap progress bar untuk menampilkan perbandingan income vs outcome bulan ini.
                </small>
            </div>
        </div>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
