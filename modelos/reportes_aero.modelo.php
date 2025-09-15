<?php
// Modelo de reportes (aerolínea): resumen, ocupación y top destinos.
require_once "conexion.php";

class ModeloReportesAero
{
    public static function mdlResumen($desde, $hasta)
    {
        $sql = "SELECT COUNT(*) as reservas, COALESCE(SUM(pasajeros),0) as pasajeros, COALESCE(SUM(total),0) as ingresos
                FROM reservas WHERE estado='confirmada' AND DATE(creada_en) BETWEEN :d AND :h";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":d", $desde, PDO::PARAM_STR);
        $stmt->bindParam(":h", $hasta, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function mdlOcupacionPorVuelo($desde, $hasta)
    {
        $sql = "SELECT v.id, v.codigo, v.cupo_total, COALESCE(SUM(r.pasajeros),0) as vendidos
                FROM vuelos v
                LEFT JOIN reservas r ON r.vuelo_id=v.id AND r.estado='confirmada' AND DATE(r.creada_en) BETWEEN :d AND :h
                GROUP BY v.id, v.codigo, v.cupo_total
                ORDER BY vendidos DESC";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":d", $desde, PDO::PARAM_STR);
        $stmt->bindParam(":h", $hasta, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function mdlTopDestinos($desde, $hasta)
    {
        $sql = "SELECT ad.codigo_iata as destino, COUNT(*) as reservas
                FROM reservas r
                JOIN vuelos v ON r.vuelo_id=v.id
                JOIN aeropuertos ad ON v.destino_id=ad.id
                WHERE r.estado='confirmada' AND DATE(r.creada_en) BETWEEN :d AND :h
                GROUP BY ad.codigo_iata
                ORDER BY reservas DESC";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":d", $desde, PDO::PARAM_STR);
        $stmt->bindParam(":h", $hasta, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
