<?php
// Endpoint warisan dinonaktifkan demi keamanan.
// Silakan gunakan api.php dengan token otentikasi resmi.
http_response_code(403);
header('Content-Type: application/json; charset=utf-8');
die(json_encode(array(
    'success' => false,
    'msg' => 'Akses ditolak: Endpoint warisan telah dinonaktifkan. Silakan gunakan endpoint resmi api.php'
)));