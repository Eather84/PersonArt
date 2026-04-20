<?php
// Page contact corrigée
// Chargement de la configuration avec vérification de sécurité
$config_path = __DIR__ . "/../config.json";
$config = [];

if (file_exists($config_path)) {
    $json_content = file_get_contents($config_path);
    $config = json_decode($json_content, true) ?? [];
}

// Valeurs par défaut pour éviter les erreurs "Undefined index"
$theme_name = $config['theme']['name'] ?? 'original';
$theme_mode = $config['theme']['mode'] ?? 'dark';
$site_title = $config['site_title'] ?? 'PersonArt';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact | <?php echo htmlspecialchars($site_title); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&display=swap" rel="stylesheet">
</head>
<body class="gallery-page" data-theme="<?php echo htmlspecialchars($theme_name); ?>" data-mode="<?php echo htmlspecialchars($theme_mode); ?>">

    <header class="main-header">
        <div class="header-top">
            <div class="logo-box">
                <span class="logo-text">PERSONART</span>
            </div>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="../gallery.php">Gallery</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="gallery-container">
        <div class="container" style="max-width: 900px;">
            <div class="section-title" style="margin-top: 26px;">
                <h2>Prêt à donner vie à vos idées ?</h2>
                <div class="underline"></div>
            </div>

            <div class="empty-msg" style="text-align:center;">
                <p style="font-size:1.05rem; margin:0 0 12px;">Me contacter pour une collaboration :</p>
                <p style="font-size:1.5rem; margin:0 0 10px; font-weight:900; color: var(--text-dark);">
                    <span style="border-bottom: 2px solid rgba(0,255,136,.35); padding-bottom: 2px;">
                        andryandreass234hz@gmail.com
                    </span>
                </p>
                <p style="margin:0; color: var(--muted-dark);">Disponible au : <strong style="color: var(--text-dark);">+261 38 38 003 48</strong></p>

                <div style="margin-top:18px;">
                    <a class="btn-primary" href="../index.php">Retour</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_title); ?></p>
            <div class="footer-links">
                <a href="../legal/mentions-legales.php">Mentions légales</a>
                <span class="dot">•</span>
                <a href="../legal/cookies.php">Cookies</a>
            </div>
        </div>
    </footer>

</body>
</html>