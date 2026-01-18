<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/session.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Συμπληρώστε email και κωδικό.';
    } else {

        $stmt = $pdo->prepare(
            'SELECT u.id, u.username, u.password_hash, u.role_id
             FROM users u
             WHERE u.email = ?
             LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Λάθος διαπιστευτήρια.';
        } else {

            $stmt2 = $pdo->prepare("SELECT name FROM roles WHERE id = ?");
            $stmt2->execute([$user['role_id']]);
            $roleName = $stmt2->fetchColumn();

            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role_id']   = (int)$user['role_id'];
            $_SESSION['role_name'] = $roleName; 

            if ($roleName === 'student') {
                redirect('dashboard_student.php');
            } else {
                redirect('dashboard_teacher.php');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Σύνδεση - Uni Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <h1>Σύνδεση</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
            <label>
                Email
                <input type="email" name="email" required>
            </label>

            <label>
                Κωδικός πρόσβασης
                <input type="password" name="password" required>
            </label>

            <button type="submit" class="btn primary">Είσοδος</button>

            <p class="auth-switch">
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφή</a>
            </p>
        </form>
    </div>
</body>
</html>
