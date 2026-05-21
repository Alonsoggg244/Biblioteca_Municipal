<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Municipal</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
<header>
    <div class="header-inner">
        <h1>Biblioteca Municipal</h1>
        <nav>
            <a href="/index.php" class="<?= $paginaActual == 'index.php' ? 'active' : '' ?>">Inicio</a>
            <a href="/socis.php" class="<?= $paginaActual == 'socis.php' ? 'active' : '' ?>">Socios</a>
            <a href="/llibres.php" class="<?= $paginaActual == 'llibres.php' ? 'active' : '' ?>">Libros</a>
            <a href="/prestecs.php" class="<?= $paginaActual == 'prestecs.php' ? 'active' : '' ?>">Préstamos</a>
            <a href="/resum.php" class="<?= $paginaActual == 'resum.php' ? 'active' : '' ?>">Resumen</a>
        </nav>
    </div>
</header>
<main>
