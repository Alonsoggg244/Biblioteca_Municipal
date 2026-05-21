<?php
require 'db.php';
require 'header.php';

// Estadísticas de socios
$socisActius = $pdo->query("SELECT COUNT(*) FROM Socis WHERE actiu = 1")->fetchColumn();
$socisBaixa  = $pdo->query("SELECT COUNT(*) FROM Socis WHERE actiu = 0")->fetchColumn();

// Estadísticas de libros
$totalLlibres = $pdo->query("SELECT COUNT(*) FROM Llibres")->fetchColumn();
$llibresEnPrestec = $pdo->query("SELECT COUNT(DISTINCT id_llibre) FROM Prestecs WHERE data_retorn_real IS NULL")->fetchColumn();

// Préstamos activos ordenados por devolución más próxima
$prestecActius = $pdo->query("
    SELECT p.*, s.nom AS nom_soci, l.titol AS titol_llibre,
           DATEDIFF(p.data_retorn_prevista, CURDATE()) AS dies_restants
    FROM Prestecs p
    JOIN Socis s ON p.id_soci = s.id
    JOIN Llibres l ON p.id_llibre = l.id
    WHERE p.data_retorn_real IS NULL
    ORDER BY p.data_retorn_prevista ASC
")->fetchAll();

// Top 3 libros más prestados
$topLlibres = $pdo->query("
    SELECT l.titol, l.autor, COUNT(p.id) AS total_prestecs
    FROM Prestecs p
    JOIN Llibres l ON p.id_llibre = l.id
    GROUP BY l.id
    ORDER BY total_prestecs DESC
    LIMIT 3
")->fetchAll();
?>

<h2>Resumen y Estadísticas</h2>

<div class="stats-grid">
    <div class="stat-card">
        <div class="number"><?= $socisActius ?></div>
        <div class="label">Socios activos</div>
    </div>
    <div class="stat-card red">
        <div class="number"><?= $socisBaixa ?></div>
        <div class="label">Socios de baja</div>
    </div>
    <div class="stat-card green">
        <div class="number"><?= $totalLlibres ?></div>
        <div class="label">Libros en catálogo</div>
    </div>
    <div class="stat-card orange">
        <div class="number"><?= $llibresEnPrestec ?></div>
        <div class="label">Libros en préstamo</div>
    </div>
</div>

<div class="section-block">
    <h3>📋 Préstamos activos — ordenados por devolución más próxima</h3>
    <?php if (empty($prestecActius)): ?>
        <p style="color:#777">No hay préstamos activos en este momento.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Socio</th>
                <th>Libro</th>
                <th>Fecha préstamo</th>
                <th>Devolución prevista</th>
                <th>Días restantes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prestecActius as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nom_soci']) ?></td>
                <td><?= htmlspecialchars($p['titol_llibre']) ?></td>
                <td><?= $p['data_prestec'] ?></td>
                <td><?= $p['data_retorn_prevista'] ?></td>
                <td>
                    <?php if ($p['dies_restants'] < 0): ?>
                        <span class="badge badge-danger"><?= abs($p['dies_restants']) ?> días de retraso</span>
                    <?php elseif ($p['dies_restants'] <= 3): ?>
                        <span class="badge badge-warning"><?= $p['dies_restants'] ?> días</span>
                    <?php else: ?>
                        <span class="badge badge-success"><?= $p['dies_restants'] ?> días</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="section-block">
    <h3>🏆 Top 3 libros más prestados</h3>
    <?php if (empty($topLlibres)): ?>
        <p style="color:#777">Aún no hay datos de préstamos.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Total préstamos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topLlibres as $i => $l): ?>
            <tr>
                <td><?= ['🥇','🥈','🥉'][$i] ?></td>
                <td><?= htmlspecialchars($l['titol']) ?></td>
                <td><?= htmlspecialchars($l['autor']) ?></td>
                <td><strong><?= $l['total_prestecs'] ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
