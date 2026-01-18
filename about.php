<?php require_once __DIR__ . "/includes/session.php"; ?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Orama Hellenic College</title>
  <link rel="stylesheet" href="assets/css/style.css">

  <!-- Scoped CSS ΜΟΝΟ για about.php -->
  <style>
    .section {
      max-width: 1100px;
      margin: 0 auto;
      padding: 4rem 1.5rem;
    }

    .about-hero {
      background: #f5f7fa;
      padding: 4rem 1.5rem;
    }

    .hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
    }

    .hero-text h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .hero-text p {
      line-height: 1.7;
      color: #444;
    }

    .hero-image img {
      width: 100%;
      max-height: 380px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .about-section {
      margin-bottom: 4rem;
    }

    .about-section h2 {
      margin-bottom: 1rem;
      font-size: 1.9rem;
    }

    .about-section p {
      line-height: 1.7;
      color: #444;
    }

    .about-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 2rem;
      margin: 2rem 0;
    }

    .about-card {
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .about-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
    }

    .program-list {
      list-style: none;
      padding: 0;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1rem;
    }

    .program-list li {
      background: #f5f7fa;
      padding: 1rem 1.2rem;
      border-radius: 8px;
      font-weight: 500;
    }

    @media (max-width: 768px) {
      .hero-inner {
        grid-template-columns: 1fr;
      }

      .hero-text h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<?php include __DIR__ . "/includes/header.php"; ?>

<section class="hero about-hero">
  <div class="hero-inner">
    <div class="hero-text">
      <h1>Orama Hellenic College</h1>
      <p>
        Στο Orama Hellenic College πιστεύουμε ότι κάθε φοιτητής έχει τις δικές του δυνατότητες,
        ταλέντα και όνειρα. Δημιουργούμε ένα σύγχρονο περιβάλλον μάθησης που στηρίζει την
        προσωπική εξέλιξη και τη σύνδεση με την αγορά εργασίας.
      </p>
    </div>

    <div class="hero-image">
      <img src="pictures/campus3.jpg" alt="Orama Hellenic College Campus">
    </div>
  </div>
</section>

<main class="section">
  <section class="about-section">
    <h2>Αποστολή & Όραμα</h2>
    <p>
      Το Orama Hellenic College προσφέρει σύγχρονες υποδομές, καινοτόμα προγράμματα σπουδών
      και υψηλού επιπέδου ακαδημαϊκό προσωπικό με στόχο την επιτυχία των φοιτητών.
    </p>
  </section>

  <section class="about-section">
    <h2>Εγκαταστάσεις</h2>

    <div class="about-grid">
      <figure class="about-card">
        <img src="pictures/campus2.jpg" alt="Campus">
      </figure>
      <figure class="about-card">
        <img src="pictures/library.jpg" alt="Library">
      </figure>
      <figure class="about-card">
        <img src="pictures/labs.jpg" alt="Labs">
      </figure>
    </div>

    <p>
      Διαθέτουμε σύγχρονα εργαστήρια, βιβλιοθήκες και χώρους συνεργασίας που ενισχύουν
      τη μάθηση και την έρευνα.
    </p>
  </section>
<footer class="main-footer">
  <p>&copy; <?= date('Y') ?> Orama Hellenic College</p>
</footer>

</body>
</html>
