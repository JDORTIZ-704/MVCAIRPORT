<?php
// Punto de entrada del MVC.
// Carga controladores y modelos necesarios y delega el render a la plantilla.
require_once "controladores/plantilla.controlador.php";
require_once "controladores/usuarios.controlador.php";
require_once "controladores/aeropuertos.controlador.php";
require_once "controladores/aviones.controlador.php";
require_once "controladores/vuelos.controlador.php";
require_once "controladores/reservas.controlador.php";
require_once "controladores/reportes_aero.controlador.php";

require_once "modelos/usuarios.modelo.php";
require_once "modelos/aeropuertos.modelo.php";
require_once "modelos/aviones.modelo.php";
require_once "modelos/vuelos.modelo.php";
require_once "modelos/reservas.modelo.php";
require_once "modelos/reportes_aero.modelo.php";
require_once "modelos/rutas.php";

$plantilla = new ControladorPlantilla();
$plantilla->ctrPlantilla();


