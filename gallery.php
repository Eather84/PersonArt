<?php
session_start();
require_once 'functions.php';
$config = getConfig();
$files = getMediaFiles();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie | <?php echo htmlspecialchars($config['site_title']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body class="gallery-page" data-theme="<?php echo htmlspecialchars(($config['theme']['name'] ?? 'original')); ?>" data-mode="<?php echo htmlspecialchars(($config['theme']['mode'] ?? 'dark')); ?>">
    <header class="main-header">
        <div class="header-top">
            <div class="logo-box">
                <span class="logo-text">PERSONART</span>
            </div>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="gallery.php" class="active">Gallery</a></li>
                <li><a href="legal/contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="gallery-container">
        <div class="gallery-grid">
            <?php if(empty($files)): ?>
                <p class="empty-msg">La galerie est actuellement vide. L'artiste prépare ses prochaines pièces.</p>
            <?php else: ?>
                <?php foreach($files as $file): 
                    $fn = basename($file);
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $isVideo = in_array($ext, ['mp4', 'webm']);
                    $meta = getMeta($fn);
                    $title = $meta['title'] ?? '';
                    $likesCount = getLikeCount($fn);
                    $favList = getFavorites();
                    $isFav = in_array($fn, $favList);
                ?>
                <div class="gallery-item" data-file="<?php echo htmlspecialchars($fn); ?>" onclick="openLightbox('assets/data/uploads/<?php echo $fn; ?>', <?php echo $isVideo?'true':'false'; ?>, '<?php echo htmlspecialchars(addslashes($fn)); ?>')">
                    <?php if($isVideo): ?>
                        <video src="assets/data/uploads/<?php echo $fn; ?>" muted></video>
                        <div class="play-overlay">▶</div>
                    <?php else: ?>
                        <img src="assets/data/uploads/<?php echo $fn; ?>" alt="<?php echo htmlspecialchars($title ?: 'Artwork'); ?>">
                    <?php endif; ?>

                    <div class="item-overlay" onclick="event.stopPropagation()">
                        <button class="btn-like" type="button" data-file="<?php echo htmlspecialchars($fn); ?>" aria-label="J'aime">
                            <span class="thumb">👍</span>
                            <span class="like-count" id="like-count-<?php echo htmlspecialchars($fn); ?>"><?php echo intval($likesCount); ?></span>
                        </button>

                        <?php if(isAdmin()): ?>
                        <button class="btn-fav <?php echo $isFav ? 'is-fav' : ''; ?>" type="button" data-file="<?php echo htmlspecialchars($fn); ?>" aria-label="Favori">
                            ★
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <div id="lightbox" onclick="closeLightbox()">
        <span class="close-lightbox">&times;</span>
        <div id="lightbox-inner" onclick="event.stopPropagation()"></div>
        <div id="lightbox-meta" onclick="event.stopPropagation()">
            <div class="lb-head">
                <div class="lb-txt">
                    <h3 id="lb-title">Exposition</h3>
                    <p id="lb-comment">—</p>
                </div>
                <div class="lb-actions">
                    <button id="lb-like" class="btn-like lb-like" type="button" aria-label="J\'aime"><span class="thumb">👍</span><span id="lb-like-count" class="like-count">0</span></button>
                    <button id="lb-fav" class="btn-fav lb-fav" type="button" aria-label="Favori">★</button>
                </div>
            </div>
        </div>
    </div>

    <footer>
  <div class="footer-inner">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($config['site_title']); ?></p>
    <div class="footer-links">
      <a href="legal/mentions-legales.php">Mentions légales</a>
      <span class="dot">•</span>
      <a href="legal/cookies.php">Cookies</a>
    </div>
  </div>
</footer>

    <script>window.PA_IS_ADMIN = <?php echo isset($_SESSION['pa']) ? 'true' : 'false'; ?>;</script>
<script src="assets/js/scripts.js"></script>
</body>
</html>