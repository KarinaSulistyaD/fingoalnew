<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$showComplainButton = isset($_SESSION['user_id'])
    && (($_SESSION['role'] ?? '') === 'user')
    && $currentPage === 'dashboard.php';
?>

<?php if ($showComplainButton): ?>
    <a href="/fingoalnew/complains/complain_list.php" class="fg-help-btn">
        <img src="/fingoalnew/assets/img/qna.png" alt="Complain / Help">
    </a>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/fingoalnew/assets/js/main.js"></script>
</body>
</html>
