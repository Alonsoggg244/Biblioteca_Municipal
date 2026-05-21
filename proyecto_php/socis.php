<?php
require 'db.php';
require 'header.php';

$msg = $_GET['msg'] ?? '';
$socis = $pdo->query("SELECT * FROM Socis ORDER BY nom")->fetchAll();
?>

<h2>Gestión de Socios</h2>

<?php if ($msg === 'created'): ?>
    <div class="alert alert-success">Socio creado correctamente.</div>
<?php elseif ($msg === 'updated'): ?>
    <div class="alert alert-success">Socio actualizado correctamente.</div>
<?php elseif ($msg === 'deleted'): ?>
    <div class="alert alert-success">Socio eliminado correctamente.</div>
<?php elseif ($msg === 'fk_error'): ?>
    <div class="alert alert-error">No se puede eliminar: el socio tiene préstamos asociados.</div>
<?php endif; ?>

<div class="toolbar">
    <span><?= count($socis) ?> socios registrados</span>
    <a href="nou_soci.php" class="btn btn-success">+ Nuevo socio</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Alta</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($socis as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['nom']) ?></td>
            <td><?= htmlspecialchars($s['telefon']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td><?= $s['data_alta'] ?></td>
            <td>
                <?php if ($s['actiu']): ?>
                    <span class="badge badge-success">Activo</span>
                <?php else: ?>
                    <span class="badge badge-secondary">Baja</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="editar_soci.php?id=<?= $s['id'] ?>" class="btn btn-warning">Editar</a>
                <a href="borrar_soci.php?id=<?= $s['id'] ?>" class="btn btn-danger"
                onclick="return confirm('¿Eliminar este socio?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
