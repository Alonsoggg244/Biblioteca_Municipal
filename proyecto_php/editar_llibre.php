<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM Llibres WHERE id = ?");
$stmt->execute([$id]);
$l = $stmt->fetch();

if (!$l) {
    header("Location: llibres.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titol    = trim($_POST['titol']);
    $autor    = trim($_POST['autor']);
    $isbn     = trim($_POST['isbn']) ?: null;
    $any      = $_POST['any_publicacio'] ?: null;
    $exemplars = (int)$_POST['num_exemplars'];

    $stmt = $pdo->prepare("UPDATE Llibres SET titol=?, autor=?, isbn=?, any_publicacio=?, num_exemplars=? WHERE id=?");
    $stmt->execute([$titol, $autor, $isbn, $any, $exemplars, $id]);
    header("Location: llibres.php?msg=updated");
    exit;
}

require 'header.php';
?>

<h2>Editar Libro</h2>
<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Título *</label>
            <input type="text" name="titol" value="<?= htmlspecialchars($l['titol']) ?>" required maxlength="200">
        </div>
        <div class="form-group">
            <label>Autor *</label>
            <input type="text" name="autor" value="<?= htmlspecialchars($l['autor']) ?>" required maxlength="150">
        </div>
        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn" value="<?= htmlspecialchars($l['isbn']) ?>" maxlength="20">
        </div>
        <div class="form-group">
            <label>Año de publicación</label>
            <input type="number" name="any_publicacio" value="<?= $l['any_publicacio'] ?>" min="1000" max="<?= date('Y') ?>">
        </div>
        <div class="form-group">
            <label>Número de ejemplares *</label>
            <input type="number" name="num_exemplars" value="<?= $l['num_exemplars'] ?>" min="1" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="llibres.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
