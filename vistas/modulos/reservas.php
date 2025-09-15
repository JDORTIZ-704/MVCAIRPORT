<?php
// Vista: Listado de reservas.
// - Cliente: sus propias reservas; Admin: todas. Permite cancelar y editar pasajeros.
if (!isset($_SESSION['uid'])) { echo '<script>window.location="inicio";</script>'; return; }

// Crear reserva simple (sin detalle de pasajeros individual)
if (!empty($_POST['vuelo_id']) && !empty($_POST['pasajeros'])) {
    $uid = (int)$_SESSION['uid'];
    $vid = (int)$_POST['vuelo_id'];
    $pas = max(1,(int)$_POST['pasajeros']);
    $resp = ControladorReservas::ctrCrear($uid, $vid, $pas, []);
    if ($resp === 'ok') {
        echo '<div class="alert alert-success">Reserva creada</div>';
    } elseif ($resp === 'sin_cupo') {
        echo '<div class="alert alert-warning">No hay cupos suficientes</div>';
    } else {
        echo '<div class="alert alert-danger">No se pudo crear la reserva</div>';
    }
}

// Cancelar: admin siempre; cliente si faltan >=24h
if (isset($_GET['cancel'])) {
    $res = ControladorReservas::ctrCancelar((int)$_GET['cancel']);
    if ($res==='ok') echo '<div class="alert alert-success">Reserva cancelada</div>';
    elseif ($res==='fuera_de_tiempo') echo '<div class="alert alert-warning">No se puede cancelar a menos de 24h de la salida</div>';
    else echo '<div class="alert alert-danger">Error al cancelar</div>';
}

$soloUsuario = $_SESSION['rol'] !== 'admin';
$reservas = ControladorReservas::ctrListar($soloUsuario? (int)$_SESSION['uid'] : null);
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header"><strong>Reservas</strong> <?php if($_SESSION['rol']==='admin'): ?><a class="btn btn-sm btn-success float-right" href="vistas/modulos/exportar.php?reporte=reservas">Exportar Excel</a><?php endif; ?></div>
<div class="card-body">
  <table class="table table-bordered table-striped">
    <thead><tr><th>#</th><th>Localizador</th><th>Vuelo</th><th>Salida</th><th>Pasajeros</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach($reservas as $i=>$r): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($r['localizador']) ?></td>
          <td><?= htmlspecialchars($r['codigo']) ?></td>
          <td><?= htmlspecialchars($r['salida']) ?></td>
          <td><?= (int)$r['pasajeros'] ?></td>
          <td>$ <?= number_format($r['total'],0) ?></td>
          <td><?= htmlspecialchars($r['estado']) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="reservas?edit=<?= $r['id'] ?>">Pasajeros</a>
            <?php
              $permitirCancelar = $_SESSION['rol']==='admin';
              if (!$permitirCancelar) {
                $salida = new DateTime($r['salida']);
                $ahora = new DateTime();
                $permitirCancelar = ($salida->getTimestamp() - $ahora->getTimestamp()) >= 24*3600;
              }
              if ($r['estado']==='confirmada' && $permitirCancelar): ?>
                <a class="btn btn-sm btn-warning" href="reservas?cancel=<?= $r['id'] ?>">Cancelar</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>Para buscar y reservar nuevos vuelos, ve a <a href="buscar">Buscar</a>.</p>

  <?php if (isset($_GET['edit'])): 
      $rid = (int)$_GET['edit'];
      $lista = ControladorReservas::ctrPasajerosList($rid);
      // obtén cantidad esperada de pasajeros de la reserva actual
      $reservaActual = null;
      foreach ($reservas as $tmp) { if ($tmp['id'] == $rid) { $reservaActual = $tmp; break; } }
      $esperados = $reservaActual ? (int)$reservaActual['pasajeros'] : 0;
  ?>
  <hr>
  <h5>Pasajeros de la reserva #<?= $rid ?></h5>
  <form method="post">
    <input type="hidden" name="guardar_pasajeros" value="1">
    <input type="hidden" name="reserva_id" value="<?= $rid ?>">
    <div class="container-fluid">
      <?php for ($i=0; $i<$esperados; $i++): $p = $lista[$i] ?? ["nombre"=>"","documento"=>"","contacto"=>""]; ?>
        <div class="form-row mb-2">
          <div class="col"><input class="form-control" name="pasajeros[<?= $i ?>][nombre]" placeholder="Nombre" value="<?= htmlspecialchars($p['nombre']) ?>" required></div>
          <div class="col"><input class="form-control" name="pasajeros[<?= $i ?>][documento]" placeholder="Documento" value="<?= htmlspecialchars($p['documento']) ?>" required></div>
          <div class="col"><input class="form-control" name="pasajeros[<?= $i ?>][contacto]" placeholder="Contacto" value="<?= htmlspecialchars($p['contacto']) ?>" required></div>
        </div>
      <?php endfor; ?>
      <button class="btn btn-primary">Guardar pasajeros</button>
    </div>
  </form>
  <?php endif; ?>

  <?php
    if (isset($_POST['guardar_pasajeros'])) {
        $rid = (int)$_POST['reserva_id'];
        $lista = array_values($_POST['pasajeros'] ?? []);
        $ok = ControladorReservas::ctrGuardarPasajeros($rid, $lista) === 'ok';
        echo $ok ? '<div class="alert alert-success mt-2">Pasajeros guardados</div>' : '<div class="alert alert-danger mt-2">Error guardando pasajeros</div>';
    }
  ?>
</div></div></div></div></div></div>
