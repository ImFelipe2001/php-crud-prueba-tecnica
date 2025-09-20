<?php
session_start();
require_once __DIR__ . '/../classes/Empleado.php';

function setFlash($type, $message){
    $_SESSION['flash'] = ['type'=>$type,'message'=>$message];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    setFlash('warning','Acción inválida.');
    header('Location: index.php'); exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$area = $_POST['area'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$boletin = isset($_POST['boletin']) ? 1 : 0;
$habilidades = $_POST['habilidades'] ?? [];
$habilidades_csv = implode(',', array_map('trim', $habilidades));

// Validaciones servidor
$errors = [];
if ($nombre === '' || mb_strlen($nombre) > 100) $errors[] = 'Nombre inválido.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errors[] = 'Correo inválido.';
if ($descripcion === '') $errors[] = 'Descripción requerida.';
$allowedAreas = ['Administración','Ventas','Calidad','Producción'];
if (!in_array($area, $allowedAreas)) $errors[] = 'Área inválida.';
if (!in_array($sexo, ['M','F','O'])) $errors[] = 'Sexo inválido.';

if (!empty($errors)){
    setFlash('danger', implode(' ', $errors));
    header('Location: create.php'); exit;
}

// Guardar
$empleado = new Empleado();
$ok = $empleado->create([
    'nombre'=>$nombre,
    'correo'=>$correo,
    'descripcion'=>$descripcion,
    'area'=>$area,
    'sexo'=>$sexo,
    'boletin'=>$boletin,
    'habilidades'=>$habilidades_csv
]);

if ($ok) {
    setFlash('success', 'Empleado creado correctamente.');
} else {
    setFlash('danger', 'Error creando el empleado.');
}
header('Location: index.php');
