<?php
session_start();
require_once __DIR__ . '/../classes/Empleado.php';

$empleadoModel = new Empleado();
$empleados = $empleadoModel->all(500);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listado de Empleados</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<div class="container py-4">
  <h1 class="mb-4">Empleados</h1>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type']); ?>">
      <?php echo htmlspecialchars($_SESSION['flash']['message']); unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>

  <a href="create.php" class="btn btn-primary mb-3">Crear empleado</a>

  <table class="table table-striped table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Área</th>
        <th>Sexo</th>
        <th>Boletín</th>
        <th>Habilidades</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($empleados) === 0): ?>
        <tr><td colspan="8" class="text-center">No hay registros.</td></tr>
      <?php endif; ?>
      <?php foreach ($empleados as $e): ?>
      <tr>
        <td><?php echo htmlspecialchars($e['id']); ?></td>
        <td><?php echo htmlspecialchars($e['nombre']); ?></td>
        <td><?php echo htmlspecialchars($e['correo']); ?></td>
        <td><?php echo htmlspecialchars($e['area']); ?></td>
        <td><?php echo htmlspecialchars($e['sexo']); ?></td>
        <td><?php echo $e['boletin'] ? 'Sí' : 'No'; ?></td>
        <td><?php echo htmlspecialchars($e['habilidades']); ?></td>
        <td>
          <a href="edit.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="delete.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
