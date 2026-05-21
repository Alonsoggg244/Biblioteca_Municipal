<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_soci   = (int)$_POST['id_soci'];
    $id_llibre = (int)$_POST['id_llibre'];
    $data_prestec = $_POST['data_prestec'];
    $data_retorn_prevista = date('Y-m-d', strtotime($data_prestec . ' +15 days'));

    $stmt = $pdo->prepare("INSERT INTO Prestecs (data_prestec, data_retorn_prevista, data_retorn_real, id_soci, id_llibre)
                           VALUES (?, ?, NULL, ?, ?)");
    $stmt->execute([$data_prestec, $data_retorn_prevista, $id_soci, $id_llibre]);
    header("Location: prestecs.php?msg=created");
    exit;
}

$socis  = $pdo->query("SELECT id, nom FROM Socis WHERE actiu = 1 ORDER BY nom")->fetchAll();
$llibres = $pdo->query("SELECT id, titol, autor FROM Llibres ORDER BY titol")->fetchAll();

require 'header.php';
?>

<h2>Nuevo Préstamo</h2>
<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Socio *</label>
            <select name="id_soci" required>
                <option value="">— Selecciona un socio —</option>
                <?php foreach ($socis as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Libro *</label>
            <select name="id_llibre" required>
                <option value="">— Selecciona un libro —</option>
                <?php foreach ($llibres as $l): ?>
                    <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['titol']) ?> — <?= htmlspecialchars($l['autor']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Fecha de préstamo *</label>
            <input type="date" name="data_prestec" value="<?= date('Y-m-d') ?>" required>
        </div>
        <p style="color:#777; font-size:0.88rem; margin-top:-0.5rem; margin-bottom:1rem;">
            La fecha de devolución prevista se calculará automáticamente como 15 días después.
        </p>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Registrar préstamo</button>
            <a href="prestecs.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
