<?php

session_start();

$config = json_decode(file_get_contents("config.json"), true);

// Vérifie la clé secrète dans l'URL
$key = $_GET['k'] ?? '';

if ($key === ($config['admin_login_key'] ?? '')) {
    $_SESSION['admin'] = true;
}

// Bloque l'accès si pas connecté
if (!isset($_SESSION['admin'])) {
    http_response_code(404);
    echo "<h1>404</h1><p>Page introuvable.</p>";
    exit;
}

require_once 'functions.php';
if(!isAdmin()) {
  $cfg = getConfig();
  $k = $cfg['admin_login_key'] ?? '';
  header('Location: Farlight_84.php?k=' . urlencode($k));
  exit;
}

$config = getConfig();
$page = $_GET['page'] ?? 'dashboard';
$page = preg_replace('/[^a-z]/', '', $page);

$flash = '';

/* -------- Save CTA badge & stats (Home) -------- */
if(isset($_POST['save_home_badge']) && isAdmin()){
  $cfg = getConfig();
  $badge = trim($_POST['cta_badge'] ?? '');
  $cfg['home']['cta_badge'] = $badge !== '' ? $badge : 'Semi‑pro · Moderne · Artistique';

  $icons = $_POST['cta_stat_icon'] ?? [];
  $labels = $_POST['cta_stat_label'] ?? [];
  $stats = [];
  for($i=0; $i<3; $i++){
    $ic = (is_array($icons) && isset($icons[$i])) ? trim($icons[$i]) : '';
    $lb = (is_array($labels) && isset($labels[$i])) ? trim($labels[$i]) : '';
    if($ic === '') $ic = (['✦','⚡','🎯'][$i] ?? '✦');
    if($lb === '') $lb = (['Sélection soignée','Réponse rapide','Brief clair'][$i] ?? '');
    $stats[] = ['icon'=>$ic, 'label'=>$lb];
  }
  $cfg['home']['cta_stats'] = $stats;
  saveConfig($cfg);
  $config = $cfg;
  $flash = 'Bloc "Semi‑pro · Moderne · Artistique" mis à jour.';
}


function uploadErrorMessage($code) {
  switch ($code) {
    case UPLOAD_ERR_OK: return '';
    case UPLOAD_ERR_INI_SIZE: return "Fichier trop volumineux (limite serveur).";
    case UPLOAD_ERR_FORM_SIZE: return "Fichier trop volumineux (limite formulaire).";
    case UPLOAD_ERR_PARTIAL: return "Upload incomplet. Réessayez.";
    case UPLOAD_ERR_NO_FILE: return "Aucun fichier sélectionné.";
    case UPLOAD_ERR_NO_TMP_DIR: return "Dossier temporaire manquant (serveur).";
    case UPLOAD_ERR_CANT_WRITE: return "Impossible d'écrire le fichier (droits).";
    case UPLOAD_ERR_EXTENSION: return "Upload bloqué par une extension PHP.";
    default: return "Erreur d'upload (code: " . $code . ").";
  }
}


/* -------- Upload artwork with meta -------- */
if(isset($_POST['action']) && $_POST['action']==='upload' && isset($_FILES['f'])) {
  if(($_FILES['f']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    $flash = uploadErrorMessage($_FILES['f']['error']);
  } else {
    $original = $_FILES['f']['name'] ?? '';
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    // basic allowlist
    if(!in_array($ext, ['jpg','jpeg','png','gif','mp4','webm'], true)) {
      $flash = 'Format non supporté.';
    } else {
      // safe filename (keep ascii + dashes)
      $base = pathinfo($original, PATHINFO_FILENAME);
      $base = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $base);
      $base = trim($base, '-');
      if($base === '') $base = 'media';
      $name = $base . '-' . date('YmdHis') . '.' . $ext;

      $targetDir = __DIR__ . '/assets/data/uploads/';
      if(!is_dir($targetDir)) @mkdir($targetDir, 0777, true);

      if(!is_dir($targetDir) || !is_writable($targetDir)) {
        $flash = "Dossier d'upload non accessible (droits).";
      } else {
        $target = $targetDir . $name;

        if(@move_uploaded_file($_FILES['f']['tmp_name'], $target)) {
          $title = trim($_POST['title'] ?? '');
          $comment = trim($_POST['comment'] ?? '');
          setMeta($name, ["title"=>$title, "comment"=>$comment]);

          if(isset($_POST['fav']) && $_POST['fav']==='1') {
            toggleFavorite($name);
          }

          $flash = 'Upload réussi.';
        } else {
          $flash = "Erreur lors de l'upload (déplacement impossible).";
        }
      }
    }
  }
}


/* -------- Delete artwork -------- */
if(isset($_GET['delete'])) {
  $fn = normalizeFilename($_GET['delete']);
  if($fn){
    $path = __DIR__ . '/assets/data/uploads/' . $fn;
    if(file_exists($path)) unlink($path);

    // cleanup meta/fav/likes
    $meta = readJson('meta.json', []);
    unset($meta[$fn]);
    writeJson('meta.json', $meta);

    $fav = readJson('favorites.json', ["favorites"=>[]]);
    $fav["favorites"] = array_values(array_diff($fav["favorites"], [$fn]));
    writeJson('favorites.json', $fav);

    $likes = readJson('likes.json', []);
    unset($likes[$fn]);
    writeJson('likes.json', $likes);

    header('Location: admin.php?page=works');
    exit;
  }
}

/* -------- Save homepage content -------- */
if(isset($_POST['action']) && $_POST['action']==='save_home') {
  $cfg = getConfig();
  $cfg['hero_title'] = trim($_POST['hero_title'] ?? $cfg['hero_title']);
  $cfg['hero_subtitle'] = trim($_POST['hero_subtitle'] ?? $cfg['hero_subtitle']);

  $cfg['home']['intro_title'] = trim($_POST['intro_title'] ?? '');
  $cfg['home']['intro_text'] = trim($_POST['intro_text'] ?? '');
  $cfg['home']['about_title'] = trim($_POST['about_title'] ?? '');

  // cards
  $cards = [];
  for($i=1;$i<=3;$i++){
    $cards[] = [
      "icon" => trim($_POST["c{$i}_icon"] ?? ''),
      "title" => trim($_POST["c{$i}_title"] ?? ''),
      "text" => trim($_POST["c{$i}_text"] ?? '')
    ];
  }
  $cfg['home']['about_cards'] = $cards;

  // zigzag
  $zig = [];
  for($i=1;$i<=3;$i++){
    $zig[] = [
      "image" => trim($_POST["z{$i}_image"] ?? ''),
      "title" => trim($_POST["z{$i}_title"] ?? ''),
      "text" => trim($_POST["z{$i}_text"] ?? '')
    ];
  }
  $cfg['home']['zigzag'] = $zig;

  $cfg['home']['cta_title'] = trim($_POST['cta_title'] ?? '');
  $cfg['home']['cta_text'] = trim($_POST['cta_text'] ?? '');
  $cfg['home']['cta_primary_label'] = trim($_POST['cta_primary_label'] ?? ($cfg['home']['cta_primary_label'] ?? 'Envoyer un message'));
  $cfg['home']['cta_secondary_label'] = trim($_POST['cta_secondary_label'] ?? ($cfg['home']['cta_secondary_label'] ?? 'Voir les œuvres'));

  saveConfig($cfg);
  $flash = 'Accueil mis à jour.';
  $config = $cfg;
}

/* -------- Upload cover / decorative images -------- */
if(isset($_POST['action']) && $_POST['action']==='upload_home_image' && isset($_FILES['img'])) {
  $type = $_POST['img_type'] ?? 'cover';
  $type = in_array($type, ['cover','z1','z2','z3']) ? $type : 'cover';

  $name = basename($_FILES['img']['name']);
  if(!preg_match('/\.(jpg|jpeg|png|gif)$/i', $name)) {
    $flash = 'Image non supportée.';
  } else {
    $targetDir = __DIR__ . '/assets/home/';
    if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $safe = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]+/', '_', $name);
    $target = $targetDir . $safe;

    if(move_uploaded_file($_FILES['img']['tmp_name'], $target)) {
      $rel = 'assets/home/' . $safe;
      $cfg = getConfig();
      if($type==='cover') $cfg['home']['cover_image'] = $rel;
      if($type==='z1') $cfg['home']['zigzag'][0]['image'] = $rel;
      if($type==='z2') $cfg['home']['zigzag'][1]['image'] = $rel;
      if($type==='z3') $cfg['home']['zigzag'][2]['image'] = $rel;
      saveConfig($cfg);
      $flash = 'Image mise à jour.';
      $config = $cfg;
    } else {
      $flash = 'Erreur upload image.';
    }
  }
}

/* -------- Save Legal (Mentions légales) -------- */
if(isset($_POST['save_legal_mentions']) && isAdmin()){
  $cfg = getConfig();
  if(!isset($cfg['legal']) || !is_array($cfg['legal'])) $cfg['legal'] = [];
  $cfg['legal']['publisher_name'] = trim($_POST['publisher_name'] ?? '');
  $cfg['legal']['publisher_role'] = trim($_POST['publisher_role'] ?? '');
  $cfg['legal']['contact_email'] = trim($_POST['contact_email'] ?? '');
  $cfg['legal']['location'] = trim($_POST['location'] ?? '');
  $cfg['legal']['hosting'] = trim($_POST['hosting'] ?? '');
  $cfg['legal']['intellectual_property'] = trim($_POST['intellectual_property'] ?? '');
  $cfg['legal']['personal_data'] = trim($_POST['personal_data'] ?? '');
  $cfg['legal']['cookies'] = trim($_POST['cookies_text'] ?? '');
  $cfg['legal']['liability'] = trim($_POST['liability'] ?? '');
  $cfg['legal']['credits'] = trim($_POST['credits'] ?? '');
  saveConfig($cfg);
  $config = $cfg;
  $flash = 'Mentions légales mises à jour.';
}

/* -------- Save Theme -------- */
if(isset($_POST['save_theme']) && isAdmin()){
  $cfg = getConfig();
  $name = $_POST['theme_name'] ?? 'original';
  $mode = $_POST['theme_mode'] ?? 'dark';
  $allowed = ['original','nebula','forest','sunset'];
  $name = in_array($name, $allowed) ? $name : 'original';
  $mode = in_array($mode, ['dark','light']) ? $mode : 'dark';
  $cfg['theme'] = ['name'=>$name,'mode'=>$mode];
  saveConfig($cfg);
  $config = $cfg;
  $flash = 'Thème du site mis à jour.';
}


/* -------- Data for pages -------- */
$files = getMediaFiles();
$favorites = getFavorites();
$metaAll = readJson('meta.json', []);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | PersonArt</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-page" data-theme="<?php echo htmlspecialchars(($config['theme']['name'] ?? 'original')); ?>" data-mode="<?php echo htmlspecialchars(($config['theme']['mode'] ?? 'dark')); ?>">
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <div class="admin-logo">PERSONART</div>
        <div class="admin-chip">ADMIN</div>
      </div>
      <nav class="admin-nav">
        <a class="<?php echo $page==='dashboard'?'active':''; ?>" href="admin.php?page=dashboard">Tableau de bord</a>
        <a class="<?php echo $page==='works'?'active':''; ?>" href="admin.php?page=works">Gestion des œuvres</a>
        <a class="<?php echo $page==='home'?'active':''; ?>" href="admin.php?page=home">Contenu Accueil</a>
        <a class="<?php echo $page==='settings'?'active':''; ?>" href="admin.php?page=settings">Paramètres</a>
        <a class="danger" href="admin_logout.php">Déconnexion</a>
      </nav>

      <div class="admin-note">
        <div class="admin-note-title">Lien secret de connexion</div>
        <div class="admin-note-code">/Farlight_84.php?k=<?php echo htmlspecialchars($config['admin_login_key'] ?? ''); ?></div>
      </div>
    </aside>

    <main class="admin-main">
      <header class="admin-topbar">
        <div class="admin-top-left">
          <h1>
            <?php
              if($page==='dashboard') echo 'Tableau de bord';
              if($page==='works') echo 'Gestion des œuvres';
              if($page==='home') echo 'Contenu de la page d\'accueil';
              if($page==='settings') echo 'Paramètres';
            ?>
          </h1>
          <p class="admin-sub">Interface claire, semi‑pro, orientée portfolio.</p>
        </div>
      </header>

      <?php if($flash): ?>
        <div class="admin-flash"><?php echo htmlspecialchars($flash); ?></div>
      <?php endif; ?>

      <?php if($page==='dashboard'): ?>
        <section class="admin-grid">
          <div class="admin-card">
            <div class="admin-card-title">Œuvres</div>
            <div class="admin-kpi"><?php echo count($files); ?></div>
            <div class="admin-muted">Images / vidéos dans la galerie</div>
          </div>
          <div class="admin-card">
            <div class="admin-card-title">Favoris</div>
            <div class="admin-kpi"><?php echo count($favorites); ?></div>
            <div class="admin-muted">Affichés en slider sur l'accueil</div>
          </div>
          <div class="admin-card">
            <div class="admin-card-title">Dernière mise à jour</div>
            <div class="admin-kpi"><?php echo date('d/m/Y'); ?></div>
            <div class="admin-muted">Pense à vérifier l'accueil</div>
          </div>
        </section>

        <section class="admin-card wide">
          <div class="admin-card-title">Actions rapides</div>
          <div class="admin-actions">
            <a class="btn" href="admin.php?page=works">Ajouter / modifier une œuvre</a>
            <a class="btn ghost" href="admin.php?page=home">Modifier l'accueil</a>
            <a class="btn ghost" href="gallery.php" target="_blank">Ouvrir la galerie</a>
          </div>
        </section>

      <?php elseif($page==='works'): ?>
        <section class="admin-card">
          <div class="admin-card-title">Uploader une œuvre</div>
          <form method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="action" value="upload">
            <div class="form-row">
              <label>Fichier</label>
              <input type="file" name="f" required>
            </div>
            <div class="form-grid-2">
              <div class="form-row">
                <label>Titre (optionnel)</label>
                <input type="text" name="title" placeholder="Ex: Portrait — Nuit">
              </div>
              <div class="form-row">
                <label>Mettre en favori</label>
                <select name="fav">
                  <option value="0">Non</option>
                  <option value="1">Oui</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <label>Commentaire / description (affiché dans l'exposition)</label>
              <textarea name="comment" rows="3" placeholder="Ajoute un texte court : inspiration, technique, histoire..."></textarea>
            </div>
            <button class="btn" type="submit">Uploader</button>
          </form>
        </section>

        <section class="admin-card">
          <div class="admin-card-title">Liste des œuvres</div>
          <?php if(empty($files)): ?>
            <div class="admin-muted">Aucune œuvre pour l'instant.</div>
          <?php else: ?>
            <div class="works-list">
              <?php foreach($files as $f):
                $fn = basename($f);
                $m = $metaAll[$fn] ?? ["title"=>"","comment"=>""];
                $isFav = in_array($fn, $favorites);
                $likes = getLikeCount($fn);
              ?>
                <div class="work-row">
                  <div class="work-thumb">
                    <?php
                      $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
                      $isVideo = in_array($ext, ['mp4','webm']);
                      if($isVideo){
                        echo '<div class="work-video">VIDEO</div>';
                      } else {
                        echo '<img src="assets/data/uploads/'.htmlspecialchars($fn).'" alt="">';
                      }
                    ?>
                  </div>
                  <div class="work-info">
                    <div class="work-title"><?php echo htmlspecialchars($m['title'] ?: $fn); ?></div>
                    <div class="work-meta">
                      <span class="pill"><?php echo $isFav ? '★ Favori' : '—'; ?></span>
                      <span class="pill">👍 <?php echo intval($likes); ?></span>
                    </div>
                    <div class="work-desc"><?php echo htmlspecialchars(mb_strimwidth($m['comment'] ?? '', 0, 140, '…')); ?></div>

                    <form class="work-edit" method="POST" action="api_update_meta.php" onsubmit="return PA_adminSaveMeta(event, '<?php echo htmlspecialchars($fn); ?>')">
                      <input type="hidden" name="file" value="<?php echo htmlspecialchars($fn); ?>">
                      <div class="form-grid-2">
                        <input type="text" name="title" value="<?php echo htmlspecialchars($m['title']); ?>" placeholder="Titre">
                        <input type="text" name="comment" value="<?php echo htmlspecialchars($m['comment']); ?>" placeholder="Commentaire">
                      </div>
                      <div class="work-actions">
                        <button class="btn ghost" type="button" onclick="PA_toggleFav('<?php echo htmlspecialchars($fn); ?>', this)"><?php echo $isFav ? 'Retirer favori' : 'Mettre en favori'; ?></button>
                        <button class="btn" type="submit">Enregistrer</button>
                        <a class="btn danger" href="admin.php?page=works&delete=<?php echo urlencode($fn); ?>" onclick="return confirm('Supprimer cette œuvre ?')">Supprimer</a>
                      </div>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

      <?php elseif($page==='home'): ?>
  <section class="admin-card admin-home-hero">
    <div class="admin-card-title">Contenu Accueil</div>
    <p class="admin-muted">Modifie l’accueil par blocs : images, textes, section “Travaillons ensemble”, badge, thème et mentions légales.</p>
    <div class="admin-section-nav">
      <a href="#home-images">Images</a>
      <a href="#home-texts">Textes</a>
      <a href="#home-cta">Travaillons ensemble</a>
      <a href="#home-badge">Badge</a>
      <a href="#home-theme">Thèmes</a>
      <a href="#home-legal">Mentions légales</a>
    </div>
  </section>

  <section class="admin-card" id="home-images">
    <div class="admin-card-title">Images de l’accueil</div>
    <div class="admin-form-grid admin-image-grid">
      <form method="POST" enctype="multipart/form-data" class="admin-form admin-image-card">
        <input type="hidden" name="action" value="upload_home_image">
        <input type="hidden" name="img_type" value="cover">
        <label>Couverture (Hero)</label>
        <input type="file" name="img" required>
        <button class="btn" type="submit">Uploader</button>
        <?php if(!empty($config['home']['cover_image'])): ?>
          <div class="admin-help">Actuel : <code><?php echo htmlspecialchars($config['home']['cover_image']); ?></code></div>
        <?php endif; ?>
      </form>

      <form method="POST" enctype="multipart/form-data" class="admin-form admin-image-card">
        <input type="hidden" name="action" value="upload_home_image">
        <input type="hidden" name="img_type" value="z1">
        <label>Zigzag 1</label>
        <input type="file" name="img" required>
        <button class="btn" type="submit">Uploader</button>
        <?php if(!empty($config['home']['zigzag'][0]['image'])): ?>
          <div class="admin-help">Actuel : <code><?php echo htmlspecialchars($config['home']['zigzag'][0]['image']); ?></code></div>
        <?php endif; ?>
      </form>

      <form method="POST" enctype="multipart/form-data" class="admin-form admin-image-card">
        <input type="hidden" name="action" value="upload_home_image">
        <input type="hidden" name="img_type" value="z2">
        <label>Zigzag 2</label>
        <input type="file" name="img" required>
        <button class="btn" type="submit">Uploader</button>
        <?php if(!empty($config['home']['zigzag'][1]['image'])): ?>
          <div class="admin-help">Actuel : <code><?php echo htmlspecialchars($config['home']['zigzag'][1]['image']); ?></code></div>
        <?php endif; ?>
      </form>

      <form method="POST" enctype="multipart/form-data" class="admin-form admin-image-card">
        <input type="hidden" name="action" value="upload_home_image">
        <input type="hidden" name="img_type" value="z3">
        <label>Zigzag 3</label>
        <input type="file" name="img" required>
        <button class="btn" type="submit">Uploader</button>
        <?php if(!empty($config['home']['zigzag'][2]['image'])): ?>
          <div class="admin-help">Actuel : <code><?php echo htmlspecialchars($config['home']['zigzag'][2]['image']); ?></code></div>
        <?php endif; ?>
      </form>
    </div>
  </section>

  <section class="admin-card" id="home-texts">
    <div class="admin-card-title">Textes de l’accueil</div>
    <form method="POST" class="admin-form">
      <input type="hidden" name="action" value="save_home">

      <div class="admin-two">
        <div>
          <label>Titre Hero</label>
          <input type="text" name="hero_title" value="<?php echo htmlspecialchars($config['hero_title'] ?? ''); ?>">
        </div>
        <div>
          <label>Sous-titre Hero</label>
          <input type="text" name="hero_subtitle" value="<?php echo htmlspecialchars($config['hero_subtitle'] ?? ''); ?>">
        </div>
      </div>

      <hr class="admin-hr">

      <label>Titre Intro</label>
      <input type="text" name="intro_title" value="<?php echo htmlspecialchars($config['home']['intro_title'] ?? ''); ?>">
      <label>Texte Intro</label>
      <textarea name="intro_text" rows="3"><?php echo htmlspecialchars($config['home']['intro_text'] ?? ''); ?></textarea>

      <hr class="admin-hr">

      <label>Titre “Mon Univers Créatif”</label>
      <input type="text" name="about_title" value="<?php echo htmlspecialchars($config['home']['about_title'] ?? ''); ?>">

      <div class="admin-grid-3">
        <?php $cards = $config['home']['about_cards'] ?? []; ?>
        <?php for($i=1;$i<=3;$i++):
          $c = $cards[$i-1] ?? ['icon'=>'','title'=>'','text'=>''];
        ?>
          <div class="admin-box">
            <div class="admin-box-title">Carte <?php echo $i; ?></div>
            <label>Icône</label>
            <input type="text" name="c<?php echo $i; ?>_icon" value="<?php echo htmlspecialchars($c['icon'] ?? ''); ?>" placeholder="🎨">
            <label>Titre</label>
            <input type="text" name="c<?php echo $i; ?>_title" value="<?php echo htmlspecialchars($c['title'] ?? ''); ?>">
            <label>Texte</label>
            <textarea name="c<?php echo $i; ?>_text" rows="3"><?php echo htmlspecialchars($c['text'] ?? ''); ?></textarea>
          </div>
        <?php endfor; ?>
      </div>

      <hr class="admin-hr">

      <div class="admin-grid-3">
        <?php $zig = $config['home']['zigzag'] ?? []; ?>
        <?php for($i=1;$i<=3;$i++):
          $z = $zig[$i-1] ?? ['image'=>'','title'=>'','text'=>''];
        ?>
          <div class="admin-box">
            <div class="admin-box-title">Zigzag <?php echo $i; ?></div>
            <label>Chemin image</label>
            <input type="text" name="z<?php echo $i; ?>_image" value="<?php echo htmlspecialchars($z['image'] ?? ''); ?>" placeholder="assets/home/xxx.jpg">
            <label>Titre</label>
            <input type="text" name="z<?php echo $i; ?>_title" value="<?php echo htmlspecialchars($z['title'] ?? ''); ?>">
            <label>Texte</label>
            <textarea name="z<?php echo $i; ?>_text" rows="3"><?php echo htmlspecialchars($z['text'] ?? ''); ?></textarea>
          </div>
        <?php endfor; ?>
      </div>

      <button class="btn" type="submit" style="margin-top:12px;">Enregistrer les textes</button>
    </form>
  </section>

  <section class="admin-card" id="home-cta">
    <div class="admin-card-title">Section “Travaillons ensemble”</div>
    <p class="admin-muted">Titre, texte et libellés des boutons de la section CTA en bas de l’accueil.</p>
    <form method="POST" class="admin-form">
      <input type="hidden" name="action" value="save_home">

      <div class="admin-two">
        <div>
          <label>Titre CTA</label>
          <input type="text" name="cta_title" value="<?php echo htmlspecialchars($config['home']['cta_title'] ?? ''); ?>">
        </div>
        <div>
          <label>Texte CTA</label>
          <input type="text" name="cta_text" value="<?php echo htmlspecialchars($config['home']['cta_text'] ?? ''); ?>">
        </div>
      </div>

      <div class="admin-two">
        <div>
          <label>Libellé bouton principal</label>
          <input type="text" name="cta_primary_label" value="<?php echo htmlspecialchars($config['home']['cta_primary_label'] ?? 'Envoyer un message'); ?>">
        </div>
        <div>
          <label>Libellé bouton secondaire</label>
          <input type="text" name="cta_secondary_label" value="<?php echo htmlspecialchars($config['home']['cta_secondary_label'] ?? 'Voir les œuvres'); ?>">
        </div>
      </div>

      <button class="btn" type="submit" style="margin-top:12px;">Enregistrer la section CTA</button>
    </form>
  </section>

  <section class="admin-card" id="home-badge">
    <div class="admin-card-title">Bloc “Semi‑pro · Moderne · Artistique”</div>
    <form method="post" class="admin-form">
      <input type="hidden" name="save_home_badge" value="1">
      <label>Badge</label>
      <input type="text" name="cta_badge" value="<?php echo htmlspecialchars(($config['home']['cta_badge'] ?? 'Semi‑pro · Moderne · Artistique')); ?>">

      <div class="admin-grid-3" style="margin-top:12px;">
        <?php $stats = $config['home']['cta_stats'] ?? []; ?>
        <?php for($i=0;$i<3;$i++):
          $ic = $stats[$i]['icon'] ?? (['✦','⚡','🎯'][$i] ?? '✦');
          $lb = $stats[$i]['label'] ?? (['Sélection soignée','Réponse rapide','Brief clair'][$i] ?? '');
        ?>
          <div class="admin-box">
            <div class="admin-box-title">Élément <?php echo $i+1; ?></div>
            <label>Icône</label>
            <input type="text" name="cta_stat_icon[]" value="<?php echo htmlspecialchars($ic); ?>">
            <label>Texte</label>
            <input type="text" name="cta_stat_label[]" value="<?php echo htmlspecialchars($lb); ?>">
          </div>
        <?php endfor; ?>
      </div>
      <button class="btn" type="submit" style="margin-top:12px;">Enregistrer le badge</button>
    </form>
  </section>

  <section class="admin-card" id="home-theme">
    <div class="admin-card-title">Thèmes du site</div>
    <form method="post" class="admin-form compact">
      <input type="hidden" name="save_theme" value="1">
      <label>Thème</label>
      <?php $t = $config['theme']['name'] ?? 'original'; ?>
      <select name="theme_name">
        <option value="original" <?php echo ($t==='original')?'selected':''; ?>>Original</option>
        <option value="nebula" <?php echo ($t==='nebula')?'selected':''; ?>>Nebula</option>
        <option value="forest" <?php echo ($t==='forest')?'selected':''; ?>>Forest</option>
        <option value="sunset" <?php echo ($t==='sunset')?'selected':''; ?>>Sunset</option>
      </select>

      <label>Mode</label>
      <?php $mm = $config['theme']['mode'] ?? 'dark'; ?>
      <select name="theme_mode">
        <option value="dark" <?php echo ($mm==='dark')?'selected':''; ?>>Sombre</option>
        <option value="light" <?php echo ($mm==='light')?'selected':''; ?>>Clair</option>
      </select>

      <button class="btn" type="submit">Appliquer le thème</button>
    </form>
  </section>

  <section class="admin-card" id="home-legal">
    <div class="admin-card-title">Mentions légales</div>
    <?php $legal = $config['legal'] ?? []; ?>
    <form method="post" class="admin-form">
      <input type="hidden" name="save_legal_mentions" value="1">

      <div class="admin-two">
        <div>
          <label>Nom / Structure</label>
          <input type="text" name="publisher_name" value="<?php echo htmlspecialchars($legal['publisher_name'] ?? ''); ?>">
        </div>
        <div>
          <label>Rôle</label>
          <input type="text" name="publisher_role" value="<?php echo htmlspecialchars($legal['publisher_role'] ?? ''); ?>">
        </div>
      </div>

      <div class="admin-two">
        <div>
          <label>Email de contact</label>
          <input type="email" name="contact_email" value="<?php echo htmlspecialchars($legal['contact_email'] ?? ''); ?>">
        </div>
        <div>
          <label>Localisation</label>
          <input type="text" name="location" value="<?php echo htmlspecialchars($legal['location'] ?? ''); ?>">
        </div>
      </div>

      <label>Hébergement</label>
      <input type="text" name="hosting" value="<?php echo htmlspecialchars($legal['hosting'] ?? ''); ?>">
      <label>Propriété intellectuelle</label>
      <textarea name="intellectual_property" rows="3"><?php echo htmlspecialchars($legal['intellectual_property'] ?? ''); ?></textarea>
      <label>Données personnelles</label>
      <textarea name="personal_data" rows="3"><?php echo htmlspecialchars($legal['personal_data'] ?? ''); ?></textarea>
      <label>Cookies</label>
      <textarea name="cookies_text" rows="3"><?php echo htmlspecialchars($legal['cookies'] ?? ''); ?></textarea>
      <label>Responsabilité</label>
      <textarea name="liability" rows="3"><?php echo htmlspecialchars($legal['liability'] ?? ''); ?></textarea>
      <label>Crédits</label>
      <textarea name="credits" rows="2"><?php echo htmlspecialchars($legal['credits'] ?? ''); ?></textarea>

      <button class="btn" type="submit" style="margin-top:12px;">Enregistrer les mentions légales</button>
    </form>
  </section>

<?php elseif($page==='settings'): ?>
  <section class="admin-card">
    <div class="admin-card-title">Paramètres & sécurité</div>
    <div class="admin-muted">
      Le mot de passe admin est défini dans <code>config.json</code> (champ <code>admin_password</code>).
      Tu peux le modifier manuellement si tu veux.
    </div>
  </section>
<section class="admin-card">
          <div class="admin-card-title">Sécurité</div>
          <div class="admin-muted">
            Pour l'instant : le mot de passe admin est défini dans <code>config.json</code> (champ <code>admin_password</code>).
            Tu peux le modifier manuellement si tu veux.
          </div>
        </section>

      <?php endif; ?>
    </main>
  </div>

  <script>
    async function PA_toggleFav(file, btn){
      const fd = new FormData();
      fd.append('file', file);
      const res = await fetch('api_favorite.php', {method:'POST', body: fd});
      const data = await res.json();
      if(data && data.ok){
        btn.textContent = data.favorite ? 'Retirer favori' : 'Mettre en favori';
      }
    }
    async function PA_adminSaveMeta(e, file){
      e.preventDefault();
      const form = e.target;
      const fd = new FormData(form);
      const res = await fetch('api_update_meta.php', {method:'POST', body: fd});
      const data = await res.json();
      if(data && data.ok){
        form.closest('.work-row').classList.add('saved');
        setTimeout(()=>form.closest('.work-row').classList.remove('saved'), 900);
      }
      return false;
    }
  </script>
</body>
</html>
