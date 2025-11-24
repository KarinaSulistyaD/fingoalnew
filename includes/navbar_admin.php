<?php
// includes/navbar_admin.php
$adminName = $_SESSION['name'] ?? 'Admin';
?>
<nav class="navbar navbar-expand-lg navbar-dark fg-nav">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <img src="../assets/img/fingoal.png" alt="FinGoal" height="28" class="me-2">
            <span class="text-brand">Fin</span>Goal Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fgNavbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="fgNavbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'complain') !== false ? 'active' : '' ?>" href="complain_list.php">Complains</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="small d-none d-md-inline"><?= htmlspecialchars($adminName) ?></span>
                <a href="../profile/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>
