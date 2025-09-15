<?php
// Controlador de Vuelos: orquesta llamadas del modelo
class ControladorVuelos
{
    public static function ctrListar($item=null,$valor=null){ return ModeloVuelos::mdlMostrar('vuelos',$item,$valor);}    
    public static function ctrBuscar($origen_id,$destino_id,$fecha){ return ModeloVuelos::mdlBuscar($origen_id,$destino_id,$fecha);}    
    public static function ctrCrear($datos){ return ModeloVuelos::mdlCrear($datos);}    
    public static function ctrEditar($datos){ return ModeloVuelos::mdlEditar($datos);}    
    public static function ctrEliminar($id){ return ModeloVuelos::mdlEliminar($id);}    
}
