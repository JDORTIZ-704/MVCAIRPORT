<?php
// Modelo de Aeropuertos: CRUD y listados.
require_once "conexion.php";

class ModeloAeropuertos
{
    // Lista aeropuertos (todos o uno por campo/valor)
    public static function mdlMostrar($tabla, $item, $valor)
    {
        if ($item) {
            $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :val");
            $stmt->bindParam(":val", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch();
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY codigo_iata ASC");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }
    // Crea un aeropuerto
    public static function mdlCrear($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo_iata,nombre,ciudad,pais) VALUES(:codigo,:nombre,:ciudad,:pais)");
        $stmt->bindParam(":codigo", $datos["codigo_iata"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":ciudad", $datos["ciudad"], PDO::PARAM_STR);
        $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
        return $stmt->execute()?"ok":"error";
    }
    // Edita un aeropuerto existente
    public static function mdlEditar($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET codigo_iata=:codigo,nombre=:nombre,ciudad=:ciudad,pais=:pais WHERE id=:id");
        $stmt->bindParam(":codigo", $datos["codigo_iata"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":ciudad", $datos["ciudad"], PDO::PARAM_STR);
        $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }
    // Elimina un aeropuerto si no está en uso por vuelos
    public static function mdlEliminar($tabla, $id)
    {
        // Verificar si hay vuelos asociados como origen o destino
        $db = Conexion::conectar();
        $check = $db->prepare("SELECT (SELECT COUNT(*) FROM vuelos WHERE origen_id=:id) + (SELECT COUNT(*) FROM vuelos WHERE destino_id=:id) AS total");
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
