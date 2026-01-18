<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/session.php';

require_role('teacher');
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Πίνακας Καθηγητή</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<main class="section dashboard-content">
    <h1 class="dashboard-title">Πίνακας Καθηγητή</h1>
    <p>Διαχειριστείτε εύκολα το υλικό και τις αναρτήσεις σας.</p>

    <div class="teacher-grid">

        <a href="teacher_upload.php" class="teacher-card">
            <h2>📄 Νέα Ανάρτηση</h2>
            <p>Ανεβάστε νέο εκπαιδευτικό υλικό, ανακοινώσεις ή αρχεία.</p>
        </a>

        <a href="teacher_manage.php" class="teacher-card">
            <h2>📚 Οι Αναρτήσεις Μου</h2>
            <p>Δείτε, επεξεργαστείτε ή διαγράψτε το υλικό που ανεβάσατε.</p>
        </a>

        <a href="student_content.php" class="teacher-card">
            <h2>👨‍🎓 Υλικό που βλέπουν οι φοιτητές</h2>
            <p>Προβολή όλων των δημοσιευμένων αναρτήσεων.</p>
        </a>

    </div>
</main>

</body>
</html>
