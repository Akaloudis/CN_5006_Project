<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/session.php";

require_role("teacher");

$teacher_id = $_SESSION["user_id"];
$success = "";
$error = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];

    $stmt = $pdo->prepare("SELECT file_path FROM content WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$id, $teacher_id]);
    $item = $stmt->fetch();

    if ($item) {
        if (!empty($item["file_path"]) && file_exists(__DIR__ . "/" . $item["file_path"])) {
            unlink(__DIR__ . "/" . $item["file_path"]);
        }

        $pdo->prepare("DELETE FROM content WHERE id = ?")->execute([$id]);
        $success = "Η ανάρτηση διαγράφηκε.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_id"])) {
    $id = (int)$_POST["edit_id"];
    $title = trim($_POST["title"]);
    $body  = trim($_POST["body"]);

    $stmt = $pdo->prepare("UPDATE content SET title=?, body=? WHERE id=? AND teacher_id=?");
    $stmt->execute([$title, $body, $id, $teacher_id]);

    $success = "Επιτυχής ενημέρωση!";
}

$stmt = $pdo->prepare("SELECT * FROM content WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$teacher_id]);
$uploads = $stmt->fetchAll();

$edit_id = $_GET["edit"] ?? null;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Διαχείριση Αναρτήσεων</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<main class="section">
    <h1 class="dashboard-title">Οι Αναρτήσεις Μου</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="content-grid">
        <?php foreach ($uploads as $u): ?>
            <div class="content-card">

                <?php if ($edit_id == $u['id']): ?>

                    <form method="POST">
                        <label>Τίτλος
                            <input type="text" name="title" value="<?= htmlspecialchars($u['title']) ?>" required>
                        </label>

                        <label>Περιεχόμενο
                            <textarea name="body" rows="4"><?= htmlspecialchars($u['body']) ?></textarea>
                        </label>

                        <input type="hidden" name="edit_id" value="<?= $u['id'] ?>">
                        <button class="btn primary small" type="submit">Αποθήκευση</button>
                        <a href="teacher_manage.php" class="btn small">Άκυρο</a>
                    </form>

                <?php else: ?>

                    <h3><?= htmlspecialchars($u['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($u['body'])) ?></p>

                    <?php if ($u["file_path"]): ?>
                        <a href="<?= $u["file_path"] ?>" download class="btn small secondary">📎 Κατέβασμα αρχείου</a>
                    <?php endif; ?>

                    <div style="margin-top:10px;">
                        <a href="?edit=<?= $u['id'] ?>" class="btn small primary">✏ Επεξεργασία</a>
                        <a href="?delete=<?= $u['id'] ?>"
                           class="btn small"
                           style="background:#dc2626;color:white;"
                           onclick="return confirm('Διαγραφή;');">🗑 Διαγραφή</a>
                    </div>

                    <small class="note">Ανέβηκε: <?= $u["created_at"] ?></small>

                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

</main>

</body>
</html>
