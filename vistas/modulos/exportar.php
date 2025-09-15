<?php
// Script de exportación a Excel por tabla (reservas)
require_once "../../controladores/reportes.controlador.php";
require_once "../../modelos/reportes.modelo.php";
require_once "../../controladores/aeropuertos.controlador.php";
require_once "../../modelos/aeropuertos.modelo.php";
require_once "../../controladores/vuelos.controlador.php";
require_once "../../modelos/vuelos.modelo.php";

$reporte = new ControladorReportes();
$reporte->ctrDescargarReporte();
