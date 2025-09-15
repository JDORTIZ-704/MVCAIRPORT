<?php
// Modelo de Aviones: CRUD y validaciones de uso.
require_once "conexion.php";

class ModeloAviones
{
    // Lista aviones (todos o filtrado por campo)
    public static function mdlMostrar($tabla, $item, $valor)
    {
        if ($item) {
            $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :val");
            $stmt->bindParam(":val", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch();
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY id DESC");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }
    // Crea un avión
    public static function mdlCrear($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(matricula,modelo,asientos) VALUES(:matricula,:modelo,:asientos)");
        $stmt->bindParam(":matricula", $datos["matricula"], PDO::PARAM_STR);
        $stmt->bindParam(":modelo", $datos["modelo"], PDO::PARAM_STR);
        $stmt->bindParam(":asientos", $datos["asientos"], PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }
    // Edita un avión existente
    public static function mdlEditar($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET matricula=:matricula,modelo=:modelo,asientos=:asientos WHERE id=:id");
        $stmt->bindParam(":matricula", $datos["matricula"], PDO::PARAM_STR);
        $stmt->bindParam(":modelo", $datos["modelo"], PDO::PARAM_STR);
        $stmt->bindParam(":asientos", $datos["asientos"], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }
    // Elimina un avión si no tiene vuelos asociados
    public static function mdlEliminar($tabla, $id)
    {
        // Verificar si hay vuelos asociados a este avión
        $db = Conexion::conectar();
        $check = $db->prepare("SELECT COUNT(*) FROM vuelos WHERE avion_id = :id");
        $check->bindParam(":id", $id, PDO::PARAM_INT);
        $check->execute();
        if ((int)$check->fetchColumn() > 0) {
            return "en_uso";
        }
        $stmt = $db->prepare("DELETE FROM $tabla WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }
}
