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

$id = intval($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$area = $_POST['area'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$boletin = isset($_POST['boletin']) ? 1 : 0;
$habilidades = $_POST['habilidades'] ?? [];
$habilidades_csv = implode(',', array_map('trim', $habilidades));

$errors = [];
if ($id <= 0) $errors[] = 'ID inválido.';
if ($nombre === '' || mb_strlen($nombre) > 100) $errors[] = 'Nombre inválido.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errors[] = 'Correo inválido.';
if ($descripcion === '') $errors[] = 'Descripción requerida.';
$allowedAreas = ['Administración','Ventas','Calidad','Producción'];
if (!in_array($area, $allowedAreas)) $errors[] = 'Área inválida.';
if (!in_array($sexo, ['M','F','O'])) $errors[] = 'Sexo inválido.';

if (!empty($errors)){
    setFlash('danger', implode(' ', $errors));
    header('Location: edit.php?id='.$id); exit;
}

$empleado = new Empleado();
$ok = $empleado->update($id, [
    'nombre'=>$nombre,
    'correo'=>$correo,
    'descripcion'=>$descripcion,
    'area'=>$area,
    'sexo'=>$sexo,
    'boletin'=>$boletin,
    'habilidades'=>$habilidades_csv
]);

if ($ok) setFlash('success','Empleado actualizado.');
else setFlash('danger','Error actualizando.');

header('Location: index.php');
