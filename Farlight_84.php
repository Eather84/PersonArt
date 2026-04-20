<?php
session_start();
require_once 'functions.php';
$config = getConfig();

$k = $_GET['k'] ?? '';
if ($k !== ($config['admin_login_key'] ?? '')) {
  http_response_code(404);
  echo '<!doctype html><html><head><meta charset="utf-8"><title>404</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="notfound"><div class="nf"><h1>404</h1><p>Page introuvable.</p></div></body></html>';
  exit;
}

$error = '';
if(isset($_POST['p'])) {
  $p = $_POST['p'];
  if ($p === ($config['admin_password'] ?? 'admin2024')) {
    $_SESSION['pa']=1;
    header('Location: admin.php');
    exit;
  } else {
    $error = 'Clé incorrecte.';
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accès admin | PersonArt</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-auth">
  <form method="POST" class="auth-card">
    <div class="auth-brand">
      <div class="auth-mark">PERSONART</div>
      <div class="auth-sub">Espace administrateur</div>
    </div>
    <?php if($error): ?><div class="auth-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <label class="auth-label">Clé d'administration</label>
    <input class="auth-input" type="password" name="p" placeholder="••••••••" required>
    <button class="btn full" type="submit">Se connecter</button>
    <div class="auth-hint">Cette page est protégée.</div>
  </form>
</body>
</html>
