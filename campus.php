<?php 
require_once __DIR__ . "/includes/session.php"; 
?>
<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<title>Orama Hellenic College</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#campus-map {
width: 100%;
height: 350px;
margin-top: 20px;
border-radius: 10px;
}
.campus-section {
padding: 40px;
background: #f9f9ff;
margin-top: 40px;
border-radius: 10px;
}
.campus-section h2 {
margin-bottom: 15px;
}
.campus-section ul {
margin: 15px 0;
padding-left: 20px;
}
</style>
</head>
<body>
<?php include __DIR__ . "/includes/header.php"; ?>
<main class="section">
<h1>Σχετικά με το Orama Hellenic College</h1>
<p>
Το Orama Hellenic College προσφέρει σύγχρονες υποδομές, καινοτόμα προγράμματα
σπουδών και υψηλού επιπέδου ακαδημαϊκό προσωπικό.
</p>
<section class="campus-section">
<h2>Η Ζωή στο Campus</h2>
<p>
Το campus του Orama Hellenic College είναι σχεδιασμένο για να προσφέρει
ένα σύγχρονο, άνετο και δημιουργικό περιβάλλον μάθησης. Με πλήρως εξοπλισμένες
αίθουσες, μοντέρνα εργαστήρια και χώρους συνεργασίας, οι φοιτητές έχουν όλα
όσα χρειάζονται για να εξερευνήσουν τις δυνατότητές τους.
</p>
<div class="feature-box">
<p>🎓 Πάνω από 95% των αποφοίτων μας βρίσκουν εργασία μέσα στους πρώτους 6 μήνες.</p>
</div>
<div class="feature-box">
<p>🌍 Διεθνές περιβάλλον με φοιτητές από 22+ χώρες.</p>
</div>
<div class="feature-box">
<p>💡 Σύγχρονα εργαστήρια, VR studios, tech hubs και χώροι καινοτομίας.</p>
</div>
<h3>Σύγχρονες Υποδομές</h3>
<ul>
<li>Βιβλιοθήκη με ψηφιακούς πόρους</li>
<li>Εργαστήρια τεχνολογίας & multimedia</li>
<li>Αίθουσες διαλέξεων με σύγχρονο εξοπλισμό</li>
<li>Φοιτητικό lounge & χώροι χαλάρωσης</li>
<li>Καφετέρια και εξωτερικοί χώροι πρασίνου</li>
</ul>
<h3>Φοιτητική Εμπειρία</h3>
<p>
Η καθημερινότητα στο campus συνδυάζει μάθηση, κοινωνικοποίηση και
ανάπτυξη δεξιοτήτων. Οι φοιτητές συμμετέχουν σε συλλόγους, εκδηλώσεις
και δραστηριότητες που ενισχύουν την ακαδημαϊκή και προσωπική τους εξέλιξη.
</p>
<h3>Τοποθεσία Campus</h3>
<div id="campus-map"></div>
</section>
</main>
<footer class="main-footer">
<p>&copy; <?= date('Y') ?> Orama Hellenic College</p>
</footer>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map = L.map('campus-map').setView([37.827640, 23.790240], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
maxZoom: 19,
attribution: '© OpenStreetMap'
}).addTo(map);
L.marker([37.827640, 23.790240])
.addTo(map)
.bindPopup("Orama Hellenic College - Campus")
.openPopup();
</script>
</body>
</html>