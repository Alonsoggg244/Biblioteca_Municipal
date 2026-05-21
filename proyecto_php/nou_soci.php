<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom']);
    $telefon = trim($_POST['telefon']);
    $email   = trim($_POST['email']) ?: null;
    $alta    = $_POST['data_alta'];
    $actiu   = isset($_POST['actiu']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO Socis (nom, telefon, email, data_alta, actiu) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $telefon, $email, $alta, $actiu]);
    header("Location: socis.php?msg=created");
    exit;
}

require 'header.php';
?>

<h2>Nuevo Socio</h2>
<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Nombre *</label>
            <input type="text" name="nom" required maxlength="100">
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefon" maxlength="15">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" maxlength="100">
        </div>
        <div class="form-group">
            <label>Fecha de alta *</label>
            <input type="date" name="data_alta" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="actiu" checked> Socio activo</label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="socis.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
