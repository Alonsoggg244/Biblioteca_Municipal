<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$check = $pdo->prepare("SELECT COUNT(*) FROM Prestecs WHERE id_llibre = ?");
$check->execute([$id]);
if ($check->fetchColumn() > 0) {
    header("Location: llibres.php?msg=fk_error");
    exit;
}

$stmt = $pdo->prepare("DELETE FROM Llibres WHERE id = ?");
$stmt->execute([$id]);
header("Location: llibres.php?msg=deleted");
exit;
