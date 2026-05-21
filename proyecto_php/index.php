<?php require 'header.php'; ?>

<h2>Bienvenido a la Biblioteca Municipal</h2>
<p style="color:#555; margin-bottom:2rem;">Gestiona los socios, el catálogo de libros y los préstamos activos desde el menú superior.</p>

<?php
require 'db.php';
$totalSocis   = $pdo->query("SELECT COUNT(*) FROM Socis WHERE actiu=1")->fetchColumn();
$totalLlibres = $pdo->query("SELECT COUNT(*) FROM Llibres")->fetchColumn();
$prestActius  = $pdo->query("SELECT COUNT(*) FROM Prestecs WHERE data_retorn_real IS NULL")->fetchColumn();
$prestTotals  = $pdo->query("SELECT COUNT(*) FROM Prestecs")->fetchColumn();
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="number"><?= $totalSocis ?></div>
        <div class="label">Socios activos</div>
    </div>
    <div class="stat-card green">
        <div class="number"><?= $totalLlibres ?></div>
        <div class="label">Libros en catálogo</div>
    </div>
    <div class="stat-card orange">
        <div class="number"><?= $prestActius ?></div>
        <div class="label">Préstamos activos</div>
    </div>
    <div class="stat-card red">
        <div class="number"><?= $prestTotals ?></div>
        <div class="label">Préstamos totales</div>
    </div>
</div>

<?php require 'footer.php'; ?>
