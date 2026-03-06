<?php
require 'config.php'; $id = intval($_GET['id'] ?? 0); if ($id <= 0) { header('HTTP/1.1 404 Not Found'); exit('No image'); }
$stmt = $pdo->prepare('SELECT cover_image FROM books WHERE id = ?'); $stmt->execute([$id]); $row = $stmt->fetch();
if (!$row || !$row['cover_image']) { header('Content-Type: image/svg+xml'); echo '<?xml version="1.0" encoding="UTF-8"?><svg xmlns="http://www.w3.org/2000/svg" width="400" height="600"><rect width="100%" height="100%" fill="#ddd"/><text x="50%" y="50%" font-size="20" text-anchor="middle">No cover</text></svg>'; exit; }
$data = $row['cover_image']; $mime = 'application/octet-stream';
if (function_exists('finfo_open')) { $f = finfo_open(FILEINFO_MIME_TYPE); $det = finfo_buffer($f, $data); if ($det) $mime = $det; finfo_close($f); }
else { if (strpos($data, '<svg') !== false) $mime = 'image/svg+xml'; elseif (strpos($data, '%PNG') !== false) $mime = 'image/png'; elseif (strpos($data, 'JFIF') !== false) $mime = 'image/jpeg'; }
header('Content-Type: ' . $mime); header('Content-Length: ' . strlen($data)); header('Cache-Control: public, max-age=86400'); echo $data; ?>