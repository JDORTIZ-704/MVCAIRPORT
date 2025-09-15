<?php
// Modelo de Vuelos: CRUD, búsqueda y control de cupos.
require_once "conexion.php";

class ModeloVuelos
{
    // Lista vuelos con datos enriquecidos (IATA y avión)
    public static function mdlMostrar($tabla, $item, $valor)
    {
        if ($item) {
            $stmt = Conexion::conectar()->prepare("SELECT v.*, ao.codigo_iata as origen_iata, ad.codigo_iata as destino_iata, a.matricula, a.modelo
                FROM $tabla v
                JOIN aeropuertos ao ON v.origen_id=ao.id
                JOIN aeropuertos ad ON v.destino_id=ad.id
                JOIN aviones a ON v.avion_id=a.id
                WHERE v.$item = :val");
            $stmt->bindParam(":val", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch();
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT v.*, ao.codigo_iata as origen_iata, ad.codigo_iata as destino_iata, a.matricula, a.modelo
                FROM $tabla v
                JOIN aeropuertos ao ON v.origen_id=ao.id
                JOIN aeropuertos ad ON v.destino_id=ad.id
                JOIN aviones a ON v.avion_id=a.id
                ORDER BY v.salida ASC");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

    // Busca vuelos por origen/destino/fecha (solo programados con cupo)
    public static function mdlBuscar($origen_id, $destino_id, $fecha)
    {
        $sql = "SELECT v.*, ao.codigo_iata as origen_iata, ad.codigo_iata as destino_iata, a.matricula, a.modelo
                FROM vuelos v
                JOIN aeropuertos ao ON v.origen_id=ao.id
                JOIN aeropuertos ad ON v.destino_id=ad.id
                JOIN aviones a ON v.avion_id=a.id
                WHERE v.origen_id=:origen AND v.destino_id=:destino AND DATE(v.salida)=:fecha AND v.estado='programado' AND v.cupo_disponible>0
                ORDER BY v.salida ASC";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":origen", $origen_id, PDO::PARAM_INT);
        $stmt->bindParam(":destino", $destino_id, PDO::PARAM_INT);
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Crea un vuelo
    public static function mdlCrear($datos)
    {
        $sql = "INSERT INTO vuelos(codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
                VALUES(:codigo,:origen,:destino,:avion,:salida,:llegada,:precio,:cupo_total,:cupo_disponible,:estado)";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":origen", $datos["origen_id"], PDO::PARAM_INT);
        $stmt->bindParam(":destino", $datos["destino_id"], PDO::PARAM_INT);
        $stmt->bindParam(":avion", $datos["avion_id"], PDO::PARAM_INT);
        $stmt->bindParam(":salida", $datos["salida"], PDO::PARAM_STR);
        $stmt->bindParam(":llegada", $datos["llegada"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":cupo_total", $datos["cupo_total"], PDO::PARAM_INT);
        $stmt->bindParam(":cupo_disponible", $datos["cupo_disponible"], PDO::PARAM_INT);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
        return $stmt->execute()?"ok":"error";
    }

    // Edita un vuelo existente
    public static function mdlEditar($datos)
    {
        $sql = "UPDATE vuelos SET codigo=:codigo, origen_id=:origen, destino_id=:destino, avion_id=:avion, salida=:salida, llegada=:llegada, precio=:precio, cupo_total=:cupo_total, cupo_disponible=:cupo_disponible, estado=:estado WHERE id=:id";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":origen", $datos["origen_id"], PDO::PARAM_INT);
        $stmt->bindParam(":destino", $datos["destino_id"], PDO::PARAM_INT);
        $stmt->bindParam(":avion", $datos["avion_id"], PDO::PARAM_INT);
        $stmt->bindParam(":salida", $datos["salida"], PDO::PARAM_STR);
        $stmt->bindParam(":llegada", $datos["llegada"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":cupo_total", $datos["cupo_total"], PDO::PARAM_INT);
        $stmt->bindParam(":cupo_disponible", $datos["cupo_disponible"], PDO::PARAM_INT);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }

    // Elimina un vuelo (solo si no tiene reservas confirmadas; borra canceladas)
    public static function mdlEliminar($id)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            // Reservas confirmadas asociadas impiden eliminar
            $check = $db->prepare("SELECT COUNT(*) FROM reservas WHERE vuelo_id=:id AND estado='confirmada'");
            $check->bindParam(":id", $id, PDO::PARAM_INT);
            $check->execute();
            if ((int)$check->fetchColumn() > 0) {
                $db->rollBack();
                return "en_uso";
            }
            // Eliminar reservas canceladas para liberar FK
            $delRes = $db->prepare("DELETE FROM reservas WHERE vuelo_id=:id AND estado='cancelada'");
            $delRes->bindParam(":id", $id, PDO::PARAM_INT);
            if (!$delRes->execute()) {
                $db->rollBack();
                return "error";
            }
            // Eliminar vuelo
            $stmt = $db->prepare("DELETE FROM vuelos WHERE id=:id");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                $db->rollBack();
                return "error";
            }
            $db->commit();
            return "ok";
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return "error";
        }
    }

    // Resta cupos disponibles (durante reserva)
    public static function mdlOcuparCupos($vuelo_id, $cant)
    {
        $sql = "UPDATE vuelos SET cupo_disponible = cupo_disponible - :cant WHERE id=:id AND cupo_disponible >= :cant";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":cant", $cant, PDO::PARAM_INT);
        $stmt->bindParam(":id", $vuelo_id, PDO::PARAM_INT);
        return $stmt->execute()? $stmt->rowCount() : 0;
    }

    // Suma cupos disponibles (al cancelar)
    public static function mdlLiberarCupos($vuelo_id, $cant)
    {
        $sql = "UPDATE vuelos SET cupo_disponible = cupo_disponible + :cant WHERE id=:id";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":cant", $cant, PDO::PARAM_INT);
        $stmt->bindParam(":id", $vuelo_id, PDO::PARAM_INT);
        return $stmt->execute()? $stmt->rowCount() : 0;
    }
}
