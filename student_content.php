<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/session.php';


if (!isset($_SESSION['role_name']) || 
   ($_SESSION['role_name'] !== 'student' && $_SESSION['role_name'] !== 'teacher')) {
    die("Δεν έχετε πρόσβαση σε αυτή τη σελίδα.");
}

$stmt = $pdo->prepare("SELECT c.*, u.username 
                       FROM content c
                       JOIN users u ON c.teacher_id = u.id
                       ORDER BY c.created_at DESC");
$stmt->execute();
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Περιεχόμενο από Καθηγητές</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<main class="section">
    <h1 class="dashboard-title">Περιεχόμενο από Καθηγητές</h1>

    <?php if ($_SESSION['role_name'] === 'teacher'): ?>
        <div class="alert alert-info">Βλέπετε το υλικό όπως το βλέπουν οι φοιτητές.</div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p>Δεν υπάρχει διαθέσιμο περιεχόμενο.</p>
    <?php else: ?>

        <div class="content-grid">
            <?php foreach ($items as $c): ?>
                <div class="content-card">

                    <h3><?= htmlspecialchars($c['title']) ?></h3>
                    <small class="note">Ανέβασε: <?= htmlspecialchars($c['username']) ?> • <?= $c['created_at'] ?></small>

                    <p><?= nl2br(htmlspecialchars($c['body'])) ?></p>

                    <?php if (!empty($c["file_path"])): ?>
                        <a href="<?= $c["file_path"] ?>" download class="btn small secondary">
                            📎 Κατέβασμα: <?= htmlspecialchars($c["file_name"]) ?>
                        </a>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
