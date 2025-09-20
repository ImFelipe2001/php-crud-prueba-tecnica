<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Crear Empleado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<div class="container py-4">
  <h1>Crear Empleado</h1>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type']); ?>">
      <?php echo htmlspecialchars($_SESSION['flash']['message']); unset($_SESSION['flash']); ?>
    </div>
  <?php endif; ?>

  <form id="empleadoForm" action="save.php" method="post" novalidate>
    <!-- Text: nombre -->
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="100">
      <div class="invalid-feedback">Por favor ingresa el nombre (máx 100 caracteres).</div>
    </div>

    <!-- Text: correo -->
    <div class="mb-3">
      <label for="correo" class="form-label">Correo</label>
      <input type="email" class="form-control" id="correo" name="correo" required maxlength="150">
      <div class="invalid-feedback">Por favor ingresa un correo válido.</div>
    </div>

    <!-- Textarea: descripcion -->
    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción</label>
      <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
      <div class="invalid-feedback">Por favor ingresa una descripción.</div>
    </div>

    <!-- Select: area -->
    <div class="mb-3">
      <label for="area" class="form-label">Área</label>
      <select id="area" name="area" class="form-select" required>
        <option value="">-- Seleccione --</option>
        <option value="Administración">Administración</option>
        <option value="Ventas">Ventas</option>
        <option value="Calidad">Calidad</option>
        <option value="Producción">Producción</option>
      </select>
      <div class="invalid-feedback">Selecciona un área.</div>
    </div>

    <!-- Radio: sexo -->
    <div class="mb-3">
      <label class="form-label">Sexo</label>
      <div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="sexo" id="sexoM" value="M" required>
          <label class="form-check-label" for="sexoM">Masculino</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="sexo" id="sexoF" value="F">
          <label class="form-check-label" for="sexoF">Femenino</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="sexo" id="sexoO" value="O">
          <label class="form-check-label" for="sexoO">Otro</label>
        </div>
      </div>
      <div class="invalid-feedback d-block" id="sexoFeedback">Selecciona el sexo.</div>
    </div>

    <!-- Checkbox: boletin -->
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="boletin" name="boletin" value="1">
      <label class="form-check-label" for="boletin">Deseo recibir boletín</label>
    </div>

    <!-- Checkbox multiple: habilidades -->
    <div class="mb-3">
      <label class="form-label">Habilidades</label>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="PHP" id="h1" name="habilidades[]">
        <label class="form-check-label" for="h1">PHP</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="MySQL" id="h2" name="habilidades[]">
        <label class="form-check-label" for="h2">MySQL</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="JS" id="h3" name="habilidades[]">
        <label class="form-check-label" for="h3">JavaScript</label>
      </div>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
