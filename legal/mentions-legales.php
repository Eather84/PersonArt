<?php
session_start();
require_once __DIR__ . '/../functions.php';
$config = getConfig();
$legal = $config['legal'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($config['site_title']); ?> | Mentions légales</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>
<body class="legal-page" data-theme="<?php echo htmlspecialchars(($config['theme']['name'] ?? 'original')); ?>" data-mode="<?php echo htmlspecialchars(($config['theme']['mode'] ?? 'dark')); ?>">
  <header class="main-header">
    <div class="header-top">
      <div class="logo-box">
        <a class="logo-text" href="../index.php"><?php echo htmlspecialchars($config['site_title']); ?></a>
      </div>
      <nav class="nav-links">
        <a href="../index.php">Accueil</a>
        <a href="../gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </header>

  <main class="legal-wrap">
    <div class="container">
      <div class="legal-hero">
        <h1>Mentions légales</h1>
        <p class="muted">Informations relatives à l’édition et à l’utilisation du site.</p>
      </div>

      <section class="legal-card">
        <h2>Éditeur du site</h2>
        <ul class="legal-list">
          <li><strong>Nom / Structure :</strong> <?php echo htmlspecialchars($legal['publisher_name'] ?? 'PersonArt'); ?></li>
          <li><strong>Rôle :</strong> <?php echo htmlspecialchars($legal['publisher_role'] ?? 'Artiste / Éditeur du site'); ?></li>
          <li><strong>Localisation :</strong> <?php echo htmlspecialchars($legal['location'] ?? ''); ?></li>
          <li><strong>Contact :</strong> <a href="mailto:<?php echo htmlspecialchars($legal['contact_email'] ?? ''); ?>"><?php echo htmlspecialchars($legal['contact_email'] ?? ''); ?></a></li>
        </ul>
      </section>

      <section class="legal-card">
        <h2>Hébergement</h2>
        <p><?php echo htmlspecialchars($legal['hosting'] ?? ''); ?></p>
        <p class="muted">En environnement de production, renseignez ici le nom et l’adresse de l’hébergeur, ainsi que les informations de contact.</p>
      </section>

      <section class="legal-card">
        <h2>Propriété intellectuelle</h2>
        <p><?php echo htmlspecialchars($legal['intellectual_property'] ?? ''); ?></p>
        <p class="muted">Les visuels présentés peuvent inclure des œuvres originales et des éléments de démonstration. Toute utilisation nécessite une autorisation.</p>
      </section>

      <section class="legal-card">
        <h2>Données personnelles</h2>
        <p><?php echo htmlspecialchars($legal['personal_data'] ?? ''); ?></p>
        <p class="muted">Vous pouvez demander la suppression d’un message envoyé via le formulaire de contact en écrivant à l’éditeur.</p>
      </section>

      <section class="legal-card">
        <h2>Cookies et technologies similaires</h2>
        <p><?php echo htmlspecialchars($legal['cookies'] ?? ''); ?></p>
        <p class="muted">Pour en savoir plus, consultez la page <a href="cookies.php">Cookies</a>.</p>
      </section>

      <section class="legal-card">
        <h2>Responsabilité</h2>
        <p><?php echo htmlspecialchars($legal['liability'] ?? ''); ?></p>
      </section>

      <section class="legal-card">
        <h2>Crédits</h2>
        <p><?php echo htmlspecialchars($legal['credits'] ?? ''); ?></p>
      </section>

      <div class="legal-actions">
        <a class="btn ghost" href="../index.php">Retour à l’accueil</a>
        <a class="btn" href="contact.php">Contacter l’éditeur</a>
      </div>
    </div>
  </main>

  <footer>
    <div class="footer-inner">
      <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($config['site_title']); ?></p>
      <div class="footer-links">
        <a href="mentions-legales.php">Mentions légales</a>
        <span class="dot">•</span>
        <a href="cookies.php">Cookies</a>
      </div>
    </div>
  </footer>
</body>
</html>
