<?php

require_once __DIR__ . '/Database.php';

class Empleado
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Obtener todos los empleados 
    public function all($limit = 500)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empleados ORDER BY id DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Buscar por id
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empleados WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Crear nuevo empleado
    public function create($data)
    {
        $sql = "INSERT INTO empleados
            (nombre, correo, descripcion, area, sexo, boletin, habilidades, created_at)
            VALUES (:nombre, :correo, :descripcion, :area, :sexo, :boletin, :habilidades, NOW())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':correo' => $data['correo'],
            ':descripcion' => $data['descripcion'],
            ':area' => $data['area'],
            ':sexo' => $data['sexo'],
            ':boletin' => $data['boletin'],
            ':habilidades' => $data['habilidades']
        ]);
    }

    // Actualizar empleado
    public function update($id, $data)
    {
        $sql = "UPDATE empleados SET
            nombre = :nombre,
            correo = :correo,
            descripcion = :descripcion,
            area = :area,
            sexo = :sexo,
            boletin = :boletin,
            habilidades = :habilidades,
            updated_at = NOW()
            WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':correo' => $data['correo'],
            ':descripcion' => $data['descripcion'],
            ':area' => $data['area'],
            ':sexo' => $data['sexo'],
            ':boletin' => $data['boletin'],
            ':habilidades' => $data['habilidades'],
            ':id' => $id
        ]);
    }

    // Eliminar empleado
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM empleados WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
