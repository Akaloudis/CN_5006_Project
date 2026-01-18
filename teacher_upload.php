<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/session.php';

require_role('teacher');

$success = "";
$error = "";

if (isset($_POST["action"]) && $_POST["action"] === "upload") {
    $title = trim($_POST["title"]);
    $body  = trim($_POST["body"]);
    $teacher_id = $_SESSION["user_id"];
    $uploaded_file_path = null;
    $uploaded_file_name = null;

    if (!empty($_FILES["file"]["name"])) {
        $allowed_extensions = ["pdf", "docx", "png", "jpg", "jpeg", "zip"];
        $file_name = $_FILES["file"]["name"];
        $file_tmp  = $_FILES["file"]["tmp_name"];

        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_extensions)) {
            $error = "Μη επιτρεπτός τύπος αρχείου.";
        } else {
            $new_name = uniqid("file_", true) . "." . $ext;
            $dest = __DIR__ . "/uploads/" . $new_name;

            if ($_FILES["file"]["size"] > 10 * 1024 * 1024) {  // 10MB
    $error = "Το αρχείο είναι πολύ μεγάλο (μέγιστο 10MB).";
}

            if (move_uploaded_file($file_tmp, $dest)) {
                $uploaded_file_path = "uploads/" . $new_name;
                $uploaded_file_name = $file_name;
            } else {
                $error = "Αποτυχία στο ανέβασμα αρχείου!";
            }
        }
    }

    if (empty($error)) {
        $stmt = $pdo->prepare("
            INSERT INTO content (title, body, file_path, file_name, teacher_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $body, $uploaded_file_path, $uploaded_file_name, $teacher_id]);

        $success = "Το περιεχόμενο ανέβηκε επιτυχώς!";
    }
}


if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];

    $stmt = $pdo->prepare("SELECT file_path FROM content WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $item = $stmt->fetch();

    if ($item) {
        if (!empty($item['file_path']) && file_exists(__DIR__ . '/' . $item['file_path'])) {
            unlink(__DIR__ . '/' . $item['file_path']);
        }

         $pdo->prepare("DELETE FROM content WHERE id = ?")->execute([$id]);
        $success = "Η ανάρτηση διαγράφηκε.";
    }
}

if (isset($_POST["action"]) && $_POST["action"] === "edit") {
    $id = (int)$_POST["id"];
    $title = trim($_POST["title"]);
    $body  = trim($_POST["body"]);

    $stmt = $pdo->prepare("UPDATE content SET title = ?, body = ? WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$title, $body, $id, $_SESSION['user_id']]);

    $success = "Η ανάρτηση ενημερώθηκε!";
}

$stmt = $pdo->prepare("SELECT * FROM content WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
$uploads = $stmt->fetchAll();

$edit_id = $_GET["edit"] ?? null;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Ανέβασμα Περιεχομένου</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<main class="section">
    <h1 class="dashboard-title">Ανέβασμα Περιεχομένου</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

     <div class="upload-card">
        <form method="POST" enctype="multipart/form-data" class="upload-form">
            <input type="hidden" name="action" value="upload">

            <label>Τίτλος
                <input type="text" name="title" required placeholder="Π.χ. Ανακοίνωση, άσκηση...">
            </label>

            <label>Περιεχόμενο
                <textarea name="body" rows="6" placeholder="Γράψτε κείμενο εδώ..."></textarea>
            </label>

            <label>Αρχείο (προαιρετικό)
                <input type="file" name="file">
            </label>

            <button type="submit" class="btn primary large">Ανέβασμα</button>
        </form>
    </div>

    <h2 style="margin-top:40px;">Οι Αναρτήσεις Μου</h2>
    <div class="content-grid">
        <?php foreach ($uploads as $u): ?>
            <div class="content-card">

                <?php if ($edit_id == $u['id']): ?>

                    <form method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">

                        <label>Τίτλος
                            <input type="text" name="title" value="<?= htmlspecialchars($u['title']) ?>" required>
                        </label>

                        <label>Περιεχόμενο
                            <textarea name="body" rows="5"><?= htmlspecialchars($u['body']) ?></textarea>
                        </label>

                        <button type="submit" class="btn primary">Αποθήκευση</button>
                        <a href="teacher_upload.php" class="btn">Άκυρο</a>
                    </form>

                <?php else: ?>

                    <h3><?= htmlspecialchars($u['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($u['body'])) ?></p>

                    <?php if (!empty($u['file_path'])): ?>
                        <a href="<?= $u['file_path'] ?>" class="btn small secondary" download>
                            📎 Κατέβασμα: <?= htmlspecialchars($u['file_name']) ?>
                        </a>
                    <?php endif; ?>

                    <div style="margin-top:10px;">
                        <a href="teacher_upload.php?edit=<?= $u['id'] ?>" class="btn small primary">✏ Επεξεργασία</a>

                        <a href="teacher_upload.php?delete=<?= $u['id'] ?>"
                           class="btn small"
                           style="background:#dc2626;color:white;"
                           onclick="return confirm('Σίγουρα θέλετε να το διαγράψετε;');">
                            🗑 Διαγραφή
                        </a>
                    </div>

                    <small class="note">Ανέβηκε: <?= $u['created_at'] ?></small>

                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</main>

</body>
</html>
