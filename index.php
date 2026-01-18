<?php
session_start();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Αρχική Σελίδα - Orama Hellenic College</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
</head>
<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<main>
    <section class="hero">
        <div class="hero-text">
            <p class="hero-kicker">Σύγχρονο Ακαδημαϊκό Περιβάλλον</p>
            <h1>Καλωσήρθατε στο Orama Hellenic College</h1>
            <p class="hero-subtitle">
                Προγράμματα σπουδών με έμφαση στην καινοτομία, την έρευνα και την πραγματική εμπειρία φοιτητή.
            </p>
            <div class="hero-actions">
                <a href="register.php" class="btn primary">Γίνε μέλος</a>
                <a href="campus.php" class="btn ghost">Δες το campus</a>
            </div>

            <div class="hero-highlights">
                <div class="hero-highlight">
                    <span class="hero-highlight-number">30+</span>
                    <span class="hero-highlight-label">Προγράμματα σπουδών</span>
                </div>
                <div class="hero-highlight">
                    <span class="hero-highlight-number">95%</span>
                    <span class="hero-highlight-label">Απασχολησιμότητα αποφοίτων</span>
                </div>
                <div class="hero-highlight">
                    <span class="hero-highlight-number">3</span>
                    <span class="hero-highlight-label">Σύγχρονα campuses</span>
                </div>
            </div>
        </div>

        <div class="hero-image">
            <div class="hero-image-card">
                <img src="pictures/campus1.jpg.webp" alt="Κεντρικό κτίριο campus">
                <div class="hero-image-caption">
                    Κεντρικό Campus – Βιβλιοθήκη & Αμφιθέατρα
                </div>
            </div>
        </div>
    </section>

    <section class="section section-narrow">
        <h2 class="section-title">Τι προσφέρει το Orama Hellenic College</h2>
        <p class="section-subtitle">
            Ένα ολοκληρωμένο περιβάλλον σπουδών, που συνδυάζει ακαδημαϊκή ποιότητα, σύγχρονες υποδομές και στήριξη καριέρας.
        </p>

        <div class="cards-grid">
            <article class="info-card">
                <h3>Ακαδημαϊκή Αριστεία</h3>
                <p>
                    Προπτυχιακά και μεταπτυχιακά προγράμματα σε Πληροφορική, Μηχανικούς, Διοίκηση,
                    Ψυχολογία και άλλα επιστημονικά πεδία.
                </p>
                <ul>
                    <li>Μοντέρνα προγράμματα σπουδών</li>
                    <li>Διδάσκοντες με ακαδημαϊκή & επαγγελματική εμπειρία</li>
                    <li>Διαρκής ανανέωση ύλης</li>
                </ul>
            </article>

            <article class="info-card">
                <h3>Campus & Φοιτητική Ζωή</h3>
                <p>
                    Σύγχρονες αίθουσες, βιβλιοθήκη, χώροι συνεργασίας και φοιτητικές λέσχες που
                    υποστηρίζουν την καθημερινότητα των φοιτητών.
                </p>
                <ul>
                    <li>Εργαστήρια Η/Υ & Makerspaces</li>
                    <li>Χώροι μελέτης & συνεργατικής εργασίας</li>
                    <li>Φοιτητικοί σύλλογοι & events</li>
                </ul>
            </article>

            <article class="info-card">
                <h3>Σύνδεση με την Αγορά Εργασίας</h3>
                <p>
                    Στενή συνεργασία με εταιρείες και οργανισμούς, πρακτική άσκηση και υποστήριξη
                    στην ανάπτυξη καριέρας.
                </p>
                <ul>
                    <li>Επαγγελματικός προσανατολισμός</li>
                    <li>Workshops & guest lectures</li>
                    <li>Career office & mentoring</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section section-cta">
        <div class="section-cta-inner">
            <div>
                <h2>Ενδιαφέρεσαι για σπουδές στο Orama Hellenic College;</h2>
                <p>Δημιούργησε λογαριασμό φοιτητή ή καθηγητή και απέκτησε πρόσβαση στο σύστημα.</p>
            </div>
            <div class="section-cta-actions">
                <a href="register.php" class="btn primary large">Εγγραφή τώρα</a>
                <a href="login.php" class="btn ghost large">Έχω ήδη λογαριασμό</a>
            </div>
        </div>
    </section>
</main>

<footer class="main-footer">
    <p>&copy; <?= date('Y') ?> Orama Hellenic College. All rights reserved.</p>
</footer>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
