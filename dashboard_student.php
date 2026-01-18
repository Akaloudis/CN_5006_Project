<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/session.php';

require_role('student');

$stmt = $pdo->query("
    SELECT c.*, u.username 
    FROM content c
    JOIN users u ON c.teacher_id = u.id
    ORDER BY c.created_at DESC
");
$contents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Πίνακας Φοιτητή</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body class="dashboard">
<header class="main-header">
    <div class="logo">Orama Hellenic College</div>
    <nav>
        <span>Συνδεθήκατε ως: <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> (Φοιτητής)</span>
        <a href="logout.php" class="btn small">Αποσύνδεση</a>
    </nav>
</header>

<main class="dashboard-content">
    <h1>Υλικό μαθημάτων</h1>
    <a href="student_content.php" class="btn primary">Δείτε το υλικό από τους καθηγητές</a>
    


    <?php if (empty($contents)): ?>
        <p>Δεν υπάρχει διαθέσιμο περιεχόμενο.</p>
    <?php else: ?>
        <?php foreach ($contents as $c): ?>
            <div class="card" style="margin-bottom:20px; padding:15px; background:white; border-radius:10px;">
                <h2><?= htmlspecialchars($c['title']) ?></h2>
                <p><?= nl2br(htmlspecialchars($c['body'])) ?></p>

                <?php if (!empty($c['file_path'])): ?>
                    <a href="<?= htmlspecialchars($c['file_path']) ?>" class="btn primary" download>
                        Κατέβασμα αρχείου
                    </a>
                <?php endif; ?>

                <p style="font-size:14px; color:#777;">
                    Αναρτήθηκε από τον καθηγητή: <b><?= htmlspecialchars($c['username']) ?></b><br>
                    <?= htmlspecialchars($c['created_at']) ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
</body>
</html>
