<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("UPDATE Prestecs SET data_retorn_real = CURDATE() WHERE id = ? AND data_retorn_real IS NULL");
$stmt->execute([$id]);

header("Location: prestecs.php?msg=returned");
exit;
