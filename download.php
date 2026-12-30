<?php
require_once __DIR__ . '/includes/functions.php'; require_login();
$s=db()->prepare('SELECT original_name,stored_name FROM backup_files WHERE id=? AND user_id=?');$s->execute([(int)($_GET['id']??0),(int)$_SESSION['user_id']]);$f=$s->fetch();
if(!$f){http_response_code(404);exit('File not found.');}$path=UPLOAD_DIR.'/'.$f['stored_name'];if(!is_file($path)){http_response_code(404);exit('Stored file is missing.');}
header('X-Content-Type-Options: nosniff');header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.str_replace(['"','\\'], '', basename($f['original_name'])).'"');header('Content-Length: '.filesize($path));readfile($path);exit;
