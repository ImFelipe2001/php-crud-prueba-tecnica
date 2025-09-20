<?php
session_start();
require_once __DIR__ . '/../classes/Empleado.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0){
    $_SESSION['flash'] = ['type'=>'warning','message'=>'ID inválido'];
    header('Location: index.php'); exit;
}

$empleado = new Empleado();
$ok = $empleado->delete($id);
if ($ok) $_SESSION['flash'] = ['type'=>'success','message'=>'Registro eliminado'];
else $_SESSION['flash'] = ['type'=>'danger','message'=>'No se pudo eliminar'];

header('Location: index.php');
