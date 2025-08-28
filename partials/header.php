<?php
$flash = [
  'ok'  => isset($_GET['ok']) ? (int)$_GET['ok'] : null,
  'msg' => $_GET['msg'] ?? null
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>CRUD Actores • Sakila</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<header class="topbar">
  <div class="container row between center">
    <a class="brand" href="index.php">🎬 Sakila • Actores</a>
    <nav class="nav">
      <a class="btn" href="index.php">Listado</a>
      <a class="btn primary" href="create.php">➕ Nuevo actor</a>
    </nav>
  </div>
</header>

<main class="container">
  <?php if ($flash['ok'] !== null): ?>
    <div class="alert <?php echo $flash['ok'] ? 'success' : 'danger'; ?>">
      <?php echo e($flash['msg'] ?: ($flash['ok'] ? 'Operación exitosa.' : 'Ocurrió un error.')); ?>
    </div>
  <?php endif; ?>
