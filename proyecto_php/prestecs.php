<?php
require 'db.php';
require 'header.php';

$msg = $_GET['msg'] ?? '';

$prestecs = $pdo->query("
    SELECT p.*, s.nom AS nom_soci, l.titol AS titol_llibre
    FROM Prestecs p
    JOIN Socis s ON p.id_soci = s.id
    JOIN Llibres l ON p.id_llibre = l.id
    ORDER BY p.data_retorn_real IS NOT NULL, p.data_retorn_prevista ASC
")->fetchAll();
?>

<h2>Gestión de Préstamos</h2>

<?php if ($msg === 'created'): ?>
    <div class="alert alert-success">Préstamo registrado correctamente.</div>
<?php elseif ($msg === 'returned'): ?>
    <div class="alert alert-success">Libro marcado como devuelto.</div>
<?php endif; ?>

<div class="toolbar">
    <span><?= count($prestecs) ?> préstamos en total</span>
    <a href="nou_prestec.php" class="btn btn-success">+ Nuevo préstamo</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Socio</th>
            <th>Libro</th>
            <th>Fecha préstamo</th>
            <th>Devolución prevista</th>
            <th>Devolución real</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($prestecs as $p): ?>
        <?php
            $actiu = ($p['data_retorn_real'] === null);
            $vencido = $actiu && ($p['data_retorn_prevista'] < date('Y-m-d'));
        ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nom_soci']) ?></td>
            <td><?= htmlspecialchars($p['titol_llibre']) ?></td>
            <td><?= $p['data_prestec'] ?></td>
            <td><?= $p['data_retorn_prevista'] ?></td>
            <td><?= $p['data_retorn_real'] ?? '—' ?></td>
            <td>
                <?php if (!$actiu): ?>
                    <span class="badge badge-success">Devuelto</span>
                <?php elseif ($vencido): ?>
                    <span class="badge badge-danger">Vencido</span>
                <?php else: ?>
                    <span class="badge badge-warning">En préstamo</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($actiu): ?>
                    <a href="retornar_prestec.php?id=<?= $p['id'] ?>"
                       class="btn btn-info"
                       onclick="return confirm('¿Marcar como devuelto?')">Devolver</a>
                <?php else: ?>
                    <span style="color:#aaa; font-size:0.85rem">Completado</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
