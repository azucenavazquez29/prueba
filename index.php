<?php require 'config.php'; ?>
<?php include 'partials/header.php'; ?>
<section class="card">
  <div class="row between center" style="margin-bottom:10px">
    <h2 style="margin:0">Listado de actores</h2>
    <a class="btn primary" href="create.php">➕ Agregar actor</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Actualizado</th>
          <th style="width:200px">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $stmt = $pdo->query("SELECT actor_id, first_name, last_name, last_update FROM actor ORDER BY actor_id DESC LIMIT 500");
          foreach ($stmt as $r):
        ?>
        <tr>
          <td><?php echo e($r['actor_id']); ?></td>
          <td><?php echo e($r['first_name']); ?></td>
          <td><?php echo e($r['last_name']); ?></td>
          <td><?php echo e($r['last_update']); ?></td>
          <td>
            <div class="actions">
              <a class="btn" href="update.php?id=<?php echo e($r['actor_id']); ?>">✏️ Editar</a>
              <a class="btn danger" href="delete.php?id=<?php echo e($r['actor_id']); ?>"
                 onclick="return confirm('¿Eliminar actor #<?php echo e($r['actor_id']); ?>?');">🗑️ Eliminar</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include 'partials/footer.php'; ?>