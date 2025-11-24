<?php
// includes/navbar_user.php
$userName = $_SESSION['name'] ?? 'User';
?>
<nav class="navbar navbar-expand-lg navbar-dark fg-nav">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="/fingoalnew/dashboard.php">
            <img src="/fingoalnew/assets/img/fingoal.png" alt="FinGoal" height="30" class="me-1">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fgNavbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="fgNavbarUser">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>"
                       href="/fingoalnew/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'target.php' ? 'active' : '' ?>"
                       href="/fingoalnew/target.php">Plan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'cashflow.php' ? 'active' : '' ?>"
                       href="/fingoalnew/cashflow.php">Cashflow</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'reminder.php' ? 'active' : '' ?>"
                       href="/fingoalnew/reminder.php">Reminder</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="/fingoalnew/profile/settings.php"
                   class="text-decoration-none text-light small d-none d-md-inline">
                    Hi, <?= htmlspecialchars($userName) ?>
                </a>
                <div class="fg-avatar text-uppercase">
                    <?= strtoupper(substr($userName, 0, 1)) ?>
                </div>
            </div>
        </div>
    </div>
</nav>
