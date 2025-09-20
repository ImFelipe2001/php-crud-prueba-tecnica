<?php
session_start();
require_once __DIR__ . '/../classes/Empleado.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash'] = ['type'=>'warning','message'=>'ID inválido'];
    header('Location: index.php'); exit;
}

$empleadoModel = new Empleado();
$e = $empleadoModel->find($id);
if (!$e){
    $_SESSION['flash'] = ['type'=>'danger','message'=>'Registro no encontrado'];
    header('Location: index.php'); exit;
}
$habilidades_arr = $e['habilidades'] ? explode(',', $e['habilidades']) : [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar Empleado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<div class="container py-4">
  <h1>Editar Empleado</h1>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type']); ?>">
      <?php echo htmlspecialchars($_SESSION['flash']['message']); unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>

  <form id="empleadoForm" action="update.php" method="post" novalidate>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($e['id']); ?>">

    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="100" value="<?php echo htmlspecialchars($e['nombre']); ?>">
    </div>
    <div class="mb-3">
      <label for="correo" class="form-label">Correo</label>
      <input type="email" class="form-control" id="correo" name="correo" required maxlength="150" value="<?php echo htmlspecialchars($e['correo']); ?>">
    </div>
    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción</label>
      <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($e['descripcion']); ?></textarea>
    </div>
    <div class="mb-3">
      <label for="area" class="form-label">Área</label>
      <select id="area" name="area" class="form-select" required>
        <option value="">-- Seleccione --</option>
        <?php
        $areas = ['Administración','Ventas','Calidad','Producción'];
        foreach ($areas as $a) {
            $sel = $e['area'] === $a ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($a) . "\" $sel>" . htmlspecialchars($a) . "</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Sexo</label>
      <div>
        <?php
        $sexos = ['M'=>'Masculino','F'=>'Femenino','O'=>'Otro'];
        foreach ($sexos as $k=>$v){
            $ch = $e['sexo'] === $k ? 'checked' : '';
            echo "<div class=\"form-check form-check-inline\">";
            echo "<input class=\"form-check-input\" type=\"radio\" name=\"sexo\" id=\"sexo$k\" value=\"$k\" $ch required>";
            echo "<label class=\"form-check-label\" for=\"sexo$k\">$v</label>";
            echo "</div>";
        }
        ?>
      </div>
    </div>
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="boletin" name="boletin" value="1" <?php echo $e['boletin'] ? 'checked' : ''; ?>>
      <label class="form-check-label" for="boletin">Deseo recibir boletín</label>
    </div>
    <div class="mb-3">
      <label class="form-label">Habilidades</label>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="PHP" id="h1" name="habilidades[]" <?php echo in_array('PHP', $habilidades_arr) ? 'checked' : ''; ?>>
        <label class="form-check-label" for="h1">PHP</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="MySQL" id="h2" name="habilidades[]" <?php echo in_array('MySQL', $habilidades_arr) ? 'checked' : ''; ?>>
        <label class="form-check-label" for="h2">MySQL</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="JS" id="h3" name="habilidades[]" <?php echo in_array('JS', $habilidades_arr) ? 'checked' : ''; ?>>
        <label class="form-check-label" for="h3">JavaScript</label>
      </div>
    </div>

    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
