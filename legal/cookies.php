<?php
session_start();
require_once __DIR__ . '/../functions.php';
$config = getConfig();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($config['site_title']); ?> | Cookies</title>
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
      <h1>Politique relative aux cookies</h1>
      <p class="muted">Dernière mise à jour : <?php echo date('d/m/Y'); ?></p>

      <h2>1) Qu’est‑ce qu’un cookie ?</h2>
      <p>Un cookie est un petit fichier stocké sur votre appareil. Il permet de mémoriser certaines informations (préférences, statistiques, etc.).</p>

      <h2>2) Cookies utilisés sur PersonArt</h2>
      <p>Le site utilise principalement :</p>
      <ul>
        <li><strong>Cookies techniques</strong> : nécessaires au bon fonctionnement (ex. session admin).</li>
        <li><strong>Stockage local</strong> (localStorage) : utilisé pour empêcher un même visiteur de liker plusieurs fois une œuvre sur un même navigateur.</li>
      </ul>

      <h2>3) Gérer ou supprimer les cookies</h2>
      <p>Vous pouvez supprimer ou bloquer les cookies via les paramètres de votre navigateur. Cela peut impacter certaines fonctionnalités (ex. likes).</p>

      <h2>4) Contact</h2>
      <p>Pour toute question, vous pouvez utiliser la page <a href="contact.php">Contact</a>.</p>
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
