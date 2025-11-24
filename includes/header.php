<?php
// includes/header.php
if (!isset($pageTitle)) {
    $pageTitle = "FinGoal";
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isAuthPage  = in_array($currentPage, ['login.php', 'register.php']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body class="<?= $isAuthPage ? 'fg-auth-body' : 'bg-main text-light' ?>">
