<?php
function getConfig() {
    $path = __DIR__ . '/config.json';
    if (!file_exists($path)) {
        return [
            "site_title" => "PersonArt",
            "hero_title" => "Art by PersonArt",
            "hero_subtitle" => "Digital Artist & Designer",
            "home" => []
        ];
    }
    $cfg = json_decode(file_get_contents($path), true);
    if (!is_array($cfg)) $cfg = [];
    return $cfg;
}

function saveConfig($cfg) {
    $path = __DIR__ . '/config.json';
    return file_put_contents($path, json_encode($cfg, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
}

function getMediaFiles() {
    $dir = __DIR__ . '/assets/data/uploads/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $files = glob($dir . "*.{jpg,jpeg,png,gif,mp4,webm}", GLOB_BRACE);
    return $files ? $files : [];
}

/* ---------- Simple JSON storage (with lock) ---------- */
function dataPath($name) {
    $dir = __DIR__ . '/assets/data/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    return $dir . $name;
}

function readJson($filename, $default = []) {
    $path = dataPath($filename);
    if (!file_exists($path)) return $default;
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}

function writeJson($filename, $data) {
    $path = dataPath($filename);
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return true;
}

function isAdmin() {
    return isset($_SESSION['pa']) && $_SESSION['pa'] == 1;
}

function normalizeFilename($fn) {
    $fn = basename($fn);
    // basic allowlist
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $fn)) return '';
    return $fn;
}

function getMeta($fn) {
    $meta = readJson('meta.json', []);
    return $meta[$fn] ?? ["title" => "", "comment" => "", "created" => ""];
}

function setMeta($fn, $payload) {
    $meta = readJson('meta.json', []);
    $meta[$fn] = array_merge($meta[$fn] ?? ["title"=>"","comment"=>"","created"=>""], $payload);
    if (empty($meta[$fn]["created"])) $meta[$fn]["created"] = date('c');
    return writeJson('meta.json', $meta);
}

function getFavorites() {
    $fav = readJson('favorites.json', ["favorites"=>[]]);
    if (!isset($fav["favorites"]) || !is_array($fav["favorites"])) $fav["favorites"] = [];
    return $fav["favorites"];
}

function toggleFavorite($fn) {
    $data = readJson('favorites.json', ["favorites"=>[]]);
    if (!isset($data["favorites"]) || !is_array($data["favorites"])) $data["favorites"] = [];
    if (in_array($fn, $data["favorites"])) {
        $data["favorites"] = array_values(array_diff($data["favorites"], [$fn]));
        writeJson('favorites.json', $data);
        return false;
    } else {
        $data["favorites"][] = $fn;
        $data["favorites"] = array_values(array_unique($data["favorites"]));
        writeJson('favorites.json', $data);
        return true;
    }
}

function likeOnce($fn) {
    $likes = readJson('likes.json', []);
    $vis = $likes[$fn]["visitors"] ?? [];
    $count = intval($likes[$fn]["count"] ?? 0);

    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $key = hash('sha256', $ip . '|' . $ua);

    if (isset($vis[$key])) {
        return ["ok"=>false, "count"=>$count];
    }

    $vis[$key] = time();
    // keep small: prune if > 2000
    if (count($vis) > 2000) {
        // drop oldest
        asort($vis);
        $vis = array_slice($vis, -1500, null, true);
    }

    $count++;
    $likes[$fn] = ["count"=>$count, "visitors"=>$vis];
    writeJson('likes.json', $likes);
    return ["ok"=>true, "count"=>$count];
}

function getLikeCount($fn) {
    $likes = readJson('likes.json', []);
    return intval($likes[$fn]["count"] ?? 0);
}
?>