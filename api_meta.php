<?php
session_start();
require_once 'functions.php';
header('Content-Type: application/json; charset=utf-8');

$fn = $_GET['file'] ?? '';
$fn = normalizeFilename($fn);
if ($fn === '') { echo json_encode(["ok"=>false,"error"=>"bad_file"]); exit; }

$meta = getMeta($fn);
$likes = getLikeCount($fn);
$favs = getFavorites();
echo json_encode(["ok"=>true,"meta"=>$meta,"likes"=>$likes,"favorite"=>in_array($fn,$favs)], JSON_UNESCAPED_UNICODE);
?>