<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$roleLabel = "";
if (isset($_SESSION["role_name"])) {
    if ($_SESSION["role_name"] === "teacher") $roleLabel = "Καθηγητής";
    if ($_SESSION["role_name"] === "student") $roleLabel = "Φοιτητής";
}
?>
<header class="main-header">
    <div class="logo">
        <a href="index.php">Orama Hellenic College</a>
    </div>

    <nav class="main-nav">

        <a href="index.php">Αρχική</a>
        <a href="about.php">Το Πανεπιστήμιο</a>
        <a href="campus.php">Campus</a>
        <a href="contact.php">Επικοινωνία</a>

        <?php if (!isset($_SESSION["user_id"])): ?>
            <a href="login.php" class="btn small">Σύνδεση</a>
            <a href="register.php" class="btn small secondary">Εγγραφή</a>

        <?php else: ?>

            <span class="user-tag">
                👤 <?= htmlspecialchars($_SESSION["username"]) ?>
                (<?= $roleLabel ?>)
            </span>

            <?php if ($_SESSION["role_name"] === "teacher"): ?>
                <a href="dashboard_teacher.php" class="btn small">Πίνακας</a>
            <?php else: ?>
                <a href="dashboard_student.php" class="btn small">Πίνακας</a>
            <?php endif; ?>

            <a href="logout.php" class="btn small danger">Αποσύνδεση</a>

        <?php endif; ?>

    </nav>
</header>
