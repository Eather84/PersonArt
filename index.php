<?php
session_start();
require_once 'functions.php';
$config = getConfig();
$home = $config['home'] ?? [];
$favorites = getFavorites();
$files = getMediaFiles();

// Build a map for fast lookup
$byName = [];
foreach($files as $f){ $byName[basename($f)] = $f; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($config['site_title']); ?> | Accueil</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>
<body class="home-page <?php echo (!empty($home['cover_image'])) ? 'has-cover' : ''; ?>" data-theme="<?php echo htmlspecialchars(($config['theme']['name'] ?? 'original')); ?>" data-mode="<?php echo htmlspecialchars(($config['theme']['mode'] ?? 'dark')); ?>">
  <header class="main-header">
    <div class="header-top">
      <div class="logo-box">
        <span class="logo-text">PERSONART</span>
      </div>
    </div>

    <nav class="main-nav">
      <ul>
        <li><a href="index.php" class="active">Accueil</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="legal/contact.php">Contact</a></li>
      </ul>
    </nav>

    <nav class="sub-nav" aria-label="Navigation interne">
      <a href="#intro" data-scroll>Intro</a>
      <a href="#about" data-scroll>À propos</a>
      <a href="#featured" data-scroll>Favoris</a>
      <a href="#process" data-scroll>Process</a>
      <a href="#cta" data-scroll>Contact</a>
    </nav>
  </header>

  <section class="hero" id="intro">
    <div class="hero-bg">
      <?php if(!empty($home['cover_image'])): ?>
        <img class="hero-cover" src="<?php echo htmlspecialchars($home['cover_image']); ?>" alt="Couverture">
      <?php endif; ?>
      <div class="hero-glow"></div>
    </div>

    <div class="hero-content">
      <h1><?php echo htmlspecialchars($config['hero_title']); ?></h1>
      <p class="subtitle"><?php echo htmlspecialchars($config['hero_subtitle']); ?></p>

      <div class="hero-note">
        <h2><?php echo htmlspecialchars($home['intro_title'] ?? 'Portfolio'); ?></h2>
        <p><?php echo htmlspecialchars($home['intro_text'] ?? ''); ?></p>
        <div class="hero-cta">
          <a class="btn" href="gallery.php">Voir la galerie</a>
          <a class="btn ghost" href="legal/contact.php">Me contacter</a>
        </div>
      </div>
    </div>
  

</section>

  <section class="about-section" id="about">
    <div class="container">
      <div class="section-title">
        <h2><?php echo htmlspecialchars($home['about_title'] ?? 'Mon Univers Créatif'); ?></h2>
        <div class="underline"></div>
      </div>

      <div class="services-grid">
        <?php
          $cards = $home['about_cards'] ?? [];
          if(!is_array($cards)) $cards = [];
          foreach($cards as $c):
        ?>
          <div class="service-card">
            <div class="service-icon"><?php echo htmlspecialchars($c['icon'] ?? '✦'); ?></div>
            <h3><?php echo htmlspecialchars($c['title'] ?? ''); ?></h3>
            <p><?php echo htmlspecialchars($c['text'] ?? ''); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="featured-section" id="featured">
    <div class="container">
      <div class="section-title tight">
        <h2>Favoris de l'artiste</h2>
        <p class="section-sub">Une sélection que je mets en avant. (Les favoris sont gérés en mode admin.)</p>
      </div>

      <?php if(empty($favorites)): ?>
        <div class="empty-msg boxed">Aucun favori pour l'instant. L'artiste est en train de construire sa sélection ✦</div>
      <?php else: ?>
        <div class="fav-slider" aria-label="Slider favoris">
          <div class="fav-track">
            <?php
              $shown = 0;
              foreach($favorites as $fn):
                if(!isset($byName[$fn])) continue;
                $meta = getMeta($fn);
                $title = $meta['title'] ?? '';
                $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
                $isVideo = in_array($ext, ['mp4','webm']);
                $shown++;
                if($shown>12) break;
            ?>
              <a class="fav-card" href="gallery.php" title="Ouvrir dans la galerie">
                <div class="fav-media">
                  <?php if($isVideo): ?>
                    <video src="assets/data/uploads/<?php echo htmlspecialchars($fn); ?>" muted></video>
                    <div class="play-overlay small">▶</div>
                  <?php else: ?>
                    <img src="assets/data/uploads/<?php echo htmlspecialchars($fn); ?>" alt="<?php echo htmlspecialchars($title ?: 'Favori'); ?>">
                  <?php endif; ?>
                </div>
                <div class="fav-meta">
                  <div class="fav-title"><?php echo htmlspecialchars($title ?: 'Exposition'); ?></div>
                  <div class="fav-mini">Voir dans la galerie</div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="center-row">
        <a class="btn ghost" href="gallery.php">Explorer toutes les œuvres</a>
      </div>
    </div>
  </section>

  <section class="zigzag-section" id="process">
    <div class="container">
      <div class="section-title">
        <h2>Process & Vision</h2>
        <div class="underline"></div>
      </div>

      <?php
        $zig = $home['zigzag'] ?? [];
        if(!is_array($zig)) $zig = [];
        $i = 0;
        foreach($zig as $z):
          $i++;
          $img = $z['image'] ?? '';
          $flip = ($i % 2 === 0) ? ' flip' : '';
      ?>
        <div class="zig-row<?php echo $flip; ?>">
          <div class="zig-media">
            <?php if(!empty($img)): ?>
              <img src="<?php echo htmlspecialchars($img); ?>" alt="">
            <?php else: ?>
              <div class="zig-placeholder">
                <div class="zig-shape"></div>
                <div class="zig-shape s2"></div>
              </div>
            <?php endif; ?>
          </div>
          <div class="zig-text">
            <h3><?php echo htmlspecialchars($z['title'] ?? ''); ?></h3>
            <p><?php echo htmlspecialchars($z['text'] ?? ''); ?></p>
            <div class="zig-tags">
              <span class="tag">Art</span>
              <span class="tag">Design</span>
              <span class="tag">Narration</span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="cta-section" id="cta">
    <div class="container">
      <div class="cta-card">
        <div class="cta-left">
          <h2><?php echo htmlspecialchars($home['cta_title'] ?? 'Travaillons ensemble'); ?></h2>
          <p><?php echo htmlspecialchars($home['cta_text'] ?? ''); ?></p>
          <div class="cta-actions">
            <a class="btn" href="legal/contact.php"><?php echo htmlspecialchars($home['cta_primary_label'] ?? 'Envoyer un message'); ?></a>
            <a class="btn ghost" href="gallery.php"><?php echo htmlspecialchars($home['cta_secondary_label'] ?? 'Voir les œuvres'); ?></a>
          </div>
        </div>
        <div class="cta-right">
          <div class="cta-badge"><?php echo htmlspecialchars($home['cta_badge'] ?? 'Semi‑pro · Moderne · Artistique'); ?></div>
          <div class="cta-stats">
            <?php
            $stats = $home['cta_stats'] ?? [];
            if(!is_array($stats)) $stats = [];
            foreach($stats as $s):
              $icon = is_array($s) ? ($s['icon'] ?? '✦') : '✦';
              $label = is_array($s) ? ($s['label'] ?? '') : '';
            ?>
              <div class="stat">
                <div class="stat-n"><?php echo htmlspecialchars($icon); ?></div>
                <div class="stat-l"><?php echo htmlspecialchars($label); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  
<button id="backToTop" class="back-to-top" type="button" aria-label="Remonter en haut">
  <svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M6 15l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
</button>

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

  <script>
  // Auto-loop favorites slider (marquee style)
  (function initFavoritesMarquee(){
    const slider = document.querySelector('.fav-slider');
    const track = document.querySelector('.fav-track');
    if(!slider || !track) return;
    const items = Array.from(track.children);
    if(items.length === 0) return;

    // Duplicate items until the track is long enough for a smooth loop
    let guard = 0;
    while(track.scrollWidth < slider.clientWidth * 2 && guard < 6){
      items.forEach(el => track.appendChild(el.cloneNode(true)));
      guard++;
    }

    // One full cycle = half of the duplicated track width
    const distance = track.scrollWidth / 2;
    const speed = 70; // pixels per second (tweakable)
    const duration = Math.max(18, Math.round(distance / speed));

    track.style.setProperty('--marquee-distance', distance + 'px');
    track.style.setProperty('--marquee-duration', duration + 's');
  })();
  </script>

</body>
</html>
