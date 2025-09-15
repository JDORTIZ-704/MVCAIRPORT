<?php
// Modelo de Reservas: creación, listado, cancelación (unitaria y en lote) y pasajeros.
require_once "conexion.php";

class ModeloReservas
{
    // Obtiene una reserva y la fecha de salida de su vuelo
    public static function mdlObtener($id)
    {
        // Trae la reserva con la fecha de salida del vuelo asociado
        $stmt = Conexion::conectar()->prepare("SELECT r.*, v.salida, v.id AS vuelo_id FROM reservas r JOIN vuelos v ON r.vuelo_id=v.id WHERE r.id=:id LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    // Crea una reserva con lista de pasajeros opcional (usa transacción)
    public static function mdlCrear($datos)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            $stmt = $db->prepare("INSERT INTO reservas(localizador,usuario_id,vuelo_id,pasajeros,total,estado) VALUES(:loc,:uid,:vid,:pas,:total,:estado)");
            $stmt->bindParam(":loc", $datos["localizador"], PDO::PARAM_STR);
            $stmt->bindParam(":uid", $datos["usuario_id"], PDO::PARAM_INT);
            $stmt->bindParam(":vid", $datos["vuelo_id"], PDO::PARAM_INT);
            $stmt->bindParam(":pas", $datos["pasajeros"], PDO::PARAM_INT);
            $stmt->bindParam(":total", $datos["total"], PDO::PARAM_STR);
            $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
            if (!$stmt->execute()) { $db->rollBack(); return "error"; }

            $reserva_id = $db->lastInsertId();
            if (!empty($datos["lista_pasajeros"])) {
                $ins = $db->prepare("INSERT INTO reserva_pasajeros(reserva_id,nombre,documento,contacto) VALUES(:rid,:nombre,:doc,:cont)");
                foreach ($datos["lista_pasajeros"] as $p) {
                    $ins->bindParam(":rid", $reserva_id, PDO::PARAM_INT);
                    $ins->bindParam(":nombre", $p["nombre"], PDO::PARAM_STR);
                    $ins->bindParam(":doc", $p["documento"], PDO::PARAM_STR);
                    $ins->bindParam(":cont", $p["contacto"], PDO::PARAM_STR);
                    if (!$ins->execute()) { $db->rollBack(); return "error"; }
                }
            }
            $db->commit();
            return "ok";
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return "error";
        }
    }

    // Lista reservas (por usuario o todas, con datos de vuelo y usuario)
    public static function mdlListar($usuario_id = null)
    {
        if ($usuario_id) {
            $stmt = Conexion::conectar()->prepare("SELECT r.*, v.codigo, v.salida, v.llegada FROM reservas r JOIN vuelos v ON r.vuelo_id=v.id WHERE r.usuario_id=:uid ORDER BY r.creada_en DESC");
            $stmt->bindParam(":uid", $usuario_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT r.*, v.codigo, v.salida, v.llegada, u.email FROM reservas r JOIN vuelos v ON r.vuelo_id=v.id JOIN usuarios u ON r.usuario_id=u.id ORDER BY r.creada_en DESC");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

    // Marca una reserva como cancelada (sin reponer cupos)
    public static function mdlCancelar($id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE reservas SET estado='cancelada' WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute()?"ok":"error";
    }

    // Cancela una reserva y repone cupos al vuelo (transacción)
    public static function mdlCancelarConReposicion($id)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            $sel = $db->prepare("SELECT r.id, r.vuelo_id, r.pasajeros, r.estado, v.salida FROM reservas r JOIN vuelos v ON r.vuelo_id=v.id WHERE r.id=:id FOR UPDATE");
            $sel->bindParam(":id", $id, PDO::PARAM_INT);
            if (!$sel->execute()) { $db->rollBack(); return "error"; }
            $res = $sel->fetch();
            if (!$res) { $db->rollBack(); return "error"; }
            if ($res['estado']==='cancelada') { $db->commit(); return "ok"; }
            $updR = $db->prepare("UPDATE reservas SET estado='cancelada' WHERE id=:id");
            $updR->bindParam(":id", $id, PDO::PARAM_INT);
            if (!$updR->execute()) { $db->rollBack(); return "error"; }
            $updV = $db->prepare("UPDATE vuelos SET cupo_disponible = cupo_disponible + :pas WHERE id=:vid");
            $updV->bindParam(":pas", $res['pasajeros'], PDO::PARAM_INT);
            $updV->bindParam(":vid", $res['vuelo_id'], PDO::PARAM_INT);
            if (!$updV->execute()) { $db->rollBack(); return "error"; }
            $db->commit();
            return "ok";
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return "error";
        }
    }

    // Lista los pasajeros de una reserva
    public static function mdlPasajerosList($reserva_id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM reserva_pasajeros WHERE reserva_id=:rid ORDER BY id ASC");
        $stmt->bindParam(":rid", $reserva_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Guarda los pasajeros de una reserva (sobrescribe la lista)
    public static function mdlGuardarPasajeros($reserva_id, $lista)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            $del = $db->prepare("DELETE FROM reserva_pasajeros WHERE reserva_id=:rid");
            $del->bindParam(":rid", $reserva_id, PDO::PARAM_INT);
            if (!$del->execute()) { $db->rollBack(); return "error"; }
            $ins = $db->prepare("INSERT INTO reserva_pasajeros(reserva_id,nombre,documento,contacto) VALUES(:rid,:nombre,:doc,:cont)");
            foreach ($lista as $p) {
                $ins->bindParam(":rid", $reserva_id, PDO::PARAM_INT);
                $ins->bindParam(":nombre", $p["nombre"], PDO::PARAM_STR);
                $ins->bindParam(":doc", $p["documento"], PDO::PARAM_STR);
                $ins->bindParam(":cont", $p["contacto"], PDO::PARAM_STR);
                if (!$ins->execute()) { $db->rollBack(); return "error"; }
            }
            $db->commit();
            return "ok";
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return "error";
        }
    }

    // Cancela todas las reservas confirmadas de un vuelo y repone cupos
    public static function mdlCancelarTodasPorVuelo($vuelo_id)
    {
        $db = Conexion::conectar();
        try {
            $db->beginTransaction();
            $sum = $db->prepare("SELECT COALESCE(SUM(pasajeros),0) FROM reservas WHERE vuelo_id=:vid AND estado='confirmada' FOR UPDATE");
            $sum->bindParam(":vid", $vuelo_id, PDO::PARAM_INT);
            if (!$sum->execute()) { $db->rollBack(); return "error"; }
            $pas = (int)$sum->fetchColumn();
            $updR = $db->prepare("UPDATE reservas SET estado='cancelada' WHERE vuelo_id=:vid AND estado='confirmada'");
            $updR->bindParam(":vid", $vuelo_id, PDO::PARAM_INT);
            if (!$updR->execute()) { $db->rollBack(); return "error"; }
            if ($pas > 0) {
                $updV = $db->prepare("UPDATE vuelos SET cupo_disponible = cupo_disponible + :pas WHERE id=:vid");
                $updV->bindParam(":pas", $pas, PDO::PARAM_INT);
                $updV->bindParam(":vid", $vuelo_id, PDO::PARAM_INT);
                if (!$updV->execute()) { $db->rollBack(); return "error"; }
            }
            $db->commit();
            return "ok";
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return "error";
        }
    }
}
