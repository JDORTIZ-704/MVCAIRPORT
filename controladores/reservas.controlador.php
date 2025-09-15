<?php
// Controlador de Reservas: creación, listado, cancelación (unitaria y en lote) y gestión de pasajeros.
class ControladorReservas
{
    private static function generarLocalizador()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $loc = '';
        for ($i=0;$i<6;$i++) { $loc .= $chars[random_int(0, strlen($chars)-1)]; }
        return $loc;
    }

    public static function ctrCrear($usuario_id, $vuelo_id, $pasajeros, $lista_pasajeros)
    {
        if ($pasajeros < 1) return "error";
        $vuelo = ModeloVuelos::mdlMostrar('vuelos','id',$vuelo_id);
        if (!$vuelo) return "error";
        $ocupadas = ModeloVuelos::mdlOcuparCupos($vuelo_id, $pasajeros);
        if ($ocupadas <= 0) return "sin_cupo";
        $localizador = self::generarLocalizador();
        $total = (float)$vuelo['precio'] * $pasajeros;
        $datos = [
            "localizador" => $localizador,
            "usuario_id" => $usuario_id,
            "vuelo_id" => $vuelo_id,
            "pasajeros" => $pasajeros,
            "total" => $total,
            "estado" => 'confirmada',
            "lista_pasajeros" => $lista_pasajeros,
        ];
        return ModeloReservas::mdlCrear($datos);
    }

    public static function ctrListar($usuario_id=null)
    {
        return ModeloReservas::mdlListar($usuario_id);
    }

    public static function ctrCancelar($id)
    {
        $res = ModeloReservas::mdlObtener($id);
        if (!$res) return "error";
        // Si es admin, puede cancelar siempre; cliente: solo >= 24h antes
        $esAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
        if (!$esAdmin) {
            $ahora = new DateTime();
            $salida = new DateTime($res['salida']);
            $diff = $salida->getTimestamp() - $ahora->getTimestamp();
            if ($diff < 24*3600) {
                return "fuera_de_tiempo";
            }
        }
        return ModeloReservas::mdlCancelarConReposicion($id);
    }

    public static function ctrPasajerosList($reserva_id)
    {
        return ModeloReservas::mdlPasajerosList($reserva_id);
    }

    public static function ctrGuardarPasajeros($reserva_id, $lista)
    {
        return ModeloReservas::mdlGuardarPasajeros($reserva_id, $lista);
    }

    public static function ctrCancelarTodasPorVuelo($vuelo_id)
    {
        // Solo admin puede ejecutar en lote
        if (!isset($_SESSION['rol']) || $_SESSION['rol']!=='admin') return 'denegado';
        return ModeloReservas::mdlCancelarTodasPorVuelo($vuelo_id);
    }
}
