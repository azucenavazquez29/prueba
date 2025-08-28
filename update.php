<?php require 'config.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT actor_id, first_name, last_name FROM actor WHERE actor_id = ?");
$stmt->execute([$id]);
$actor = $stmt->fetch();

if (!$actor) {
    header("Location: index.php?ok=0&msg=" . urlencode("Actor no encontrado"));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');

    if ($first === '' || $last === '') {
        header("Location: update.php?id=".$id."&ok=0&msg=" . urlencode("Nombre y apellido son obligatorios"));
        exit;
    }

    $up = $pdo->prepare("UPDATE actor SET first_name = ?, last_name = ?, last_update = NOW() WHERE actor_id = ?");
    $up->execute([$first, $last, $id]);

    header("Location: index.php?ok=1&msg=" . urlencode("Actor actualizado"));
    exit;
}
?>
<?php include 'partials/header.php'; ?>
<section class="card">
  <h2>Editar actor #<?php echo e($actor['actor_id']); ?></h2>
  <form class="form" method="post">
    <div class="input">
      <label for="first_name">Nombre</label>
      <input id="first_name" name="first_name" type="text" maxlength="45"
             value="<?php echo e($actor['first_name']); ?>" required />
    </div>
    <div class="input">
      <label for="last_name">Apellido</label>
      <input id="last_name" name="last_name" type="text" maxlength="45"
             value="<?php echo e($actor['last_name']); ?>" required />
    </div>
    <div class="row">
      <a class="btn" href="index.php">Cancelar</a>
      <button class="btn primary" type="submit">Actualizar</button>
    </div>
  </form>
</section>
<?php include 'partials/footer.php'; ?>