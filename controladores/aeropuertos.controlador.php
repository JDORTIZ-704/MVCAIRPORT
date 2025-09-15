<?php
// Controlador de Aeropuertos: orquesta CRUD
class ControladorAeropuertos
{
    public static function ctrListar($item=null,$valor=null){ return ModeloAeropuertos::mdlMostrar('aeropuertos',$item,$valor);}    
    public static function ctrCrear($datos){ return ModeloAeropuertos::mdlCrear('aeropuertos',$datos);}    
    public static function ctrEditar($datos){ return ModeloAeropuertos::mdlEditar('aeropuertos',$datos);}    
    public static function ctrEliminar($id){ return ModeloAeropuertos::mdlEliminar('aeropuertos',$id);}    
}
