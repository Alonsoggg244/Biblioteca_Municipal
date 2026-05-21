<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
$soci = $pdo->prepare("SELECT * FROM Socis WHERE id = ?");
$soci->execute([$id]);
$s = $soci->fetch();

if (!$s) {
    header("Location: socis.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom']);
    $telefon = trim($_POST['telefon']);
    $email   = trim($_POST['email']) ?: null;
    $alta    = $_POST['data_alta'];
    $actiu   = isset($_POST['actiu']) ? 1 : 0;

    $stmt = $pdo->prepare("UPDATE Socis SET nom=?, telefon=?, email=?, data_alta=?, actiu=? WHERE id=?");
    $stmt->execute([$nom, $telefon, $email, $alta, $actiu, $id]);
    header("Location: socis.php?msg=updated");
    exit;
}

require 'header.php';
?>

<h2>Editar Socio</h2>
<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Nombre *</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($s['nom']) ?>" required maxlength="100">
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefon" value="<?= htmlspecialchars($s['telefon']) ?>" maxlength="15">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($s['email']) ?>" maxlength="100">
        </div>
        <div class="form-group">
            <label>Fecha de alta *</label>
            <input type="date" name="data_alta" value="<?= $s['data_alta'] ?>" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="actiu" <?= $s['actiu'] ? 'checked' : '' ?>> Socio activo</label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="socis.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
