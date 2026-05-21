<?php
require 'db.php';
require 'header.php';

$msg = $_GET['msg'] ?? '';

$llibres = $pdo->query("
    SELECT l.*, 
           COUNT(CASE WHEN p.data_retorn_real IS NULL THEN 1 END) AS en_prestec
    FROM Llibres l
    LEFT JOIN Prestecs p ON l.id = p.id_llibre
    GROUP BY l.id
    ORDER BY l.titol
")->fetchAll();
?>

<h2>Catálogo de Libros</h2>

<?php if ($msg === 'created'): ?>
    <div class="alert alert-success">Libro añadido correctamente.</div>
<?php elseif ($msg === 'updated'): ?>
    <div class="alert alert-success">Libro actualizado correctamente.</div>
<?php elseif ($msg === 'deleted'): ?>
    <div class="alert alert-success">Libro eliminado correctamente.</div>
<?php elseif ($msg === 'fk_error'): ?>
    <div class="alert alert-error">No se puede eliminar: el libro tiene préstamos asociados.</div>
<?php endif; ?>

<div class="toolbar">
    <span><?= count($llibres) ?> libros en catálogo</span>
    <a href="nou_llibre.php" class="btn btn-success">+ Nuevo libro</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>ISBN</th>
            <th>Año</th>
            <th>Ejemplares</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($llibres as $l): ?>
        <tr>
            <td><?= $l['id'] ?></td>
            <td><?= htmlspecialchars($l['titol']) ?></td>
            <td><?= htmlspecialchars($l['autor']) ?></td>
            <td><?= htmlspecialchars($l['isbn']) ?></td>
            <td><?= $l['any_publicacio'] ?></td>
            <td><?= $l['num_exemplars'] ?></td>
            <td>
                <?php if ($l['en_prestec'] > 0): ?>
                    <span class="badge badge-warning">En préstamo</span>
                <?php else: ?>
                    <span class="badge badge-success">Disponible</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="editar_llibre.php?id=<?= $l['id'] ?>" class="btn btn-warning">Editar</a>
                <a href="borrar_llibre.php?id=<?= $l['id'] ?>" class="btn btn-danger"
                onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
