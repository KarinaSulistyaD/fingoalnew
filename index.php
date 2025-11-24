<?php
// index.php
session_start();
$pageTitle = "FinGoal - Start Now";
require_once "includes/header.php";
?>
<div class="fg-hero">
    <div class="container text-center">
        <img src="assets/img/fingoal.png" alt="FinGoal" width="80" class="mb-4">
        <h1 class="fw-bold mb-3" style="font-size: 2.6rem;">
            Fin<span class="text-brand">Goal</span>
        </h1>
        <p class="text-light mb-5" style="max-width: 420px; margin: 0 auto;">
            Let’s start your finance plan to reach your goals.
        </p>
        <a href="login.php" class="fg-btn-primary text-decoration-none">start now</a>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
