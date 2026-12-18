<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$q=getPDO()->prepare('SELECT file_path,mime_type FROM application_documents WHERE document_id=?');$q->execute([$id]);$d=$q->fetch();
if(!$d||!is_file($d['file_path'])){http_response_code(404);exit('Document not found.');}
$real=realpath($d['file_path']);$root=realpath(DOCUMENT_STORAGE_PATH);if(!$real||!$root||!str_starts_with($real,$root.DIRECTORY_SEPARATOR)){http_response_code(403);exit('Invalid file location.');}
if(!in_array($d['mime_type'],['image/jpeg','image/png','application/pdf'],true)){http_response_code(415);exit('Unsupported type.');}
header('Content-Type: '.$d['mime_type']);header('Content-Disposition: inline; filename="application-document-'.$id.'"');header('X-Content-Type-Options: nosniff');header('Content-Length: '.filesize($real));readfile($real);exit;
