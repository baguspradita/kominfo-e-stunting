<?php
require 'lib/server/config.php';
$pdo = new PDO('mysql:dbname='.DB_DATA_NAME.';host='.DB_DATA_HOST, DB_DATA_USER, DB_DATA_PASSWORD);
$sql = file_get_contents('migrations/2026_10_07_03_create_landing_banners.sql');
$pdo->exec($sql);
echo 'Migration successful!';
