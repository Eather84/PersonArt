<?php
session_start();
require_once 'functions.php';
header('Content-Type: application/json; charset=utf-8');

if (!isAdmin()) { echo json_encode(["ok"=>false,"error"=>"unauthorized"]); exit; }
$fn = $_POST['file'] ?? '';
$fn = normalizeFilename($fn);
if ($fn === '') { echo json_encode(["ok"=>false,"error"=>"bad_file"]); exit; }

$state = toggleFavorite($fn);
echo json_encode(["ok"=>true,"favorite"=>$state], JSON_UNESCAPED_UNICODE);
?>