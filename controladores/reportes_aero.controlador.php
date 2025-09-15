<?php
// Controlador de reportes (aerolínea): expone consultas agregadas para vistas.
class ControladorReportesAero
{
    public static function resumen($desde, $hasta) { return ModeloReportesAero::mdlResumen($desde,$hasta); }
    public static function ocupacion($desde, $hasta) { return ModeloReportesAero::mdlOcupacionPorVuelo($desde,$hasta); }
    public static function topDestinos($desde, $hasta) { return ModeloReportesAero::mdlTopDestinos($desde,$hasta); }
}
