<?php
// Controlador de Aviones: orquesta CRUD y validaciones de uso
class ControladorAviones
{
    public static function ctrListar($item=null,$valor=null){ return ModeloAviones::mdlMostrar('aviones',$item,$valor);}    
    public static function ctrCrear($datos){ return ModeloAviones::mdlCrear('aviones',$datos);}    
    public static function ctrEditar($datos){ return ModeloAviones::mdlEditar('aviones',$datos);}    
    public static function ctrEliminar($id){ return ModeloAviones::mdlEliminar('aviones',$id);}    
}
