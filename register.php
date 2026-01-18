<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/config.php';

$errors = [];
$success = '';

$username = $email = $role = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // input sanitize
    $username   = sanitize($_POST['username'] ?? '');
    $email      = sanitize($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $role       = $_POST['role'] ?? '';
    $reg_code   = trim($_POST['reg_code'] ?? '');

    // basic validation
    if ($username === '' || $email === '' || $password === '' || $role === '' || $reg_code === '') {
        $errors[] = 'Όλα τα πεδία είναι υποχρεωτικά.';
    }

    if (!in_array($role, ['student', 'teacher'], true)) {
        $errors[] = 'Μη έγκυρος ρόλος.';
    }

    if ($role === 'student' && $reg_code !== STUDENT_REG_CODE) {
        $errors[] = 'Λάθος κωδικός εγγραφής για φοιτητή.';
    }

    if ($role === 'teacher' && $reg_code !== TEACHER_REG_CODE) {
        $errors[] = 'Λάθος κωδικός εγγραφής για καθηγητή.';
    }

    if (empty($errors)) {

        // check if username OR email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->execute([$email, $username]);

        if ($stmt->fetch()) {
            $errors[] = 'Το username ή email χρησιμοποιείται ήδη.';
        } else {

            // --- FIXED: load roleId from DB using correct column ("name") ---
            $roleStmt = $pdo->prepare("SELECT id FROM roles WHERE name = ? LIMIT 1");
            $roleStmt->execute([$role]);
            $roleRow = $roleStmt->fetch();
            $roleId = $roleRow['id'] ?? null;
            // ----------------------------------------------------------------

            if ($roleId === null) {
                $errors[] = 'Ο ρόλος δεν βρέθηκε στη βάση δεδομένων.';
            } else {

                // insert new user
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insert = $pdo->prepare("
                    INSERT INTO users (username, email, password_hash, role_id)
                    VALUES (?, ?, ?, ?)
                ");

                $insert->execute([$username, $email, $passwordHash, $roleId]);

                $success = 'Η εγγραφή ολοκληρώθηκε με επιτυχία. Μπορείτε να συνδεθείτε.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Εγγραφή Χρήστη - Uni Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <h1>Εγγραφή Χρήστη</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
            <label>
                Username
                <input type="text" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required>
            </label>

            <label>
                Email
                <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
            </label>

            <label>
                Κωδικός πρόσβασης
                <input type="password" name="password" required>
            </label>

            <label>
                Ρόλος
                <select name="role" required>
                    <option value="">-- Επιλέξτε --</option>
                    <option value="student" <?= ($role === 'student') ? 'selected' : '' ?>>Φοιτητής</option>
                    <option value="teacher" <?= ($role === 'teacher') ? 'selected' : '' ?>>Καθηγητής</option>
                </select>
            </label>

            <label>
                Ειδικός κωδικός εγγραφής
                <input type="text" name="reg_code" required>
            </label>

            <button type="submit" class="btn primary">Εγγραφή</button>

            <p class="auth-switch">
                Έχετε ήδη λογαριασμό;
                <a href="login.php">Σύνδεση</a>
            </p>
        </form>
    </div>
</body>
</html>
