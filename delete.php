<?php require 'config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php?ok=0&msg=" . urlencode("ID inválido"));
    exit;
}

$stmt = $pdo->prepare("DELETE FROM actor WHERE actor_id = ?");
try {
    $stmt->execute([$id]);
    header("Location: index.php?ok=1&msg=" . urlencode("Actor eliminado"));
} catch (Throwable $e) {
    header("Location: index.php?ok=0&msg=" . urlencode("No se pudo eliminar: ".$e->getMessage()));
}
exit;