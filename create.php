<?php require 'config.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');

    if ($first === '' || $last === '') {
        header("Location: create.php?ok=0&msg=" . urlencode("Nombre y apellido son obligatorios"));
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO actor (first_name, last_name, last_update) VALUES (?, ?, NOW())");
    $stmt->execute([$first, $last]);

    header("Location: index.php?ok=1&msg=" . urlencode("Actor creado correctamente"));
    exit;
}
?>
<?php include 'partials/header.php'; ?>
<section class="card">
  <h2>Agregar actor</h2>
  <form class="form" method="post">
    <div class="input">
      <label for="first_name">Nombre</label>
      <input id="first_name" name="first_name" type="text" maxlength="45" required />
    </div>
    <div class="input">
      <label for="last_name">Apellido</label>
      <input id="last_name" name="last_name" type="text" maxlength="45" required />
    </div>
    <div class="row">
      <a class="btn" href="index.php">Cancelar</a>
      <button class="btn primary" type="submit">Guardar</button>
    </div>
  </form>
</section>
<?php include 'partials/footer.php'; ?>