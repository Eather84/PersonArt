<?php
session_start();
require_once 'functions.php';
header('Content-Type: application/json; charset=utf-8');

$fn = $_POST['file'] ?? '';
$fn = normalizeFilename($fn);
if ($fn === '') { echo json_encode(["ok"=>false,"error"=>"bad_file"]); exit; }

$result = likeOnce($fn);
echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>