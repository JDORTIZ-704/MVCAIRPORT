<?php 
// Vista: Gestión de vuelos (admin). Alta/Edición, cancelar reservas en lote y eliminar.
$aeropuertos = ControladorAeropuertos::ctrListar(null,null);
$aviones = ControladorAviones::ctrListar(null,null);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$actual = $editId ? ControladorVuelos::ctrListar('id',$editId) : null;
if (isset($_POST['id_edit'])) {
  $datos = [
    'id'=>(int)$_POST['id_edit'],
    'codigo'=>trim($_POST['codigo']),
    'origen_id'=>(int)$_POST['origen_id'],
    'destino_id'=>(int)$_POST['destino_id'],
    'avion_id'=>(int)$_POST['avion_id'],
    'salida'=>trim($_POST['salida']),
    'llegada'=>trim($_POST['llegada']),
    'precio'=>trim($_POST['precio']),
    'cupo_total'=>(int)$_POST['cupo_total'],
    'cupo_disponible'=>(int)$_POST['cupo_disponible'],
    'estado'=>trim($_POST['estado'])
  ];
  if (ControladorVuelos::ctrEditar($datos)==='ok') {
    echo '<script>swal({type:"success",title:"Vuelo actualizado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="vuelos"; } });</script>';
  } else {
    echo '<script>swal({type:"error",title:"Error actualizando",confirmButtonText:"Cerrar"});</script>';
  }
} else if (!empty($_POST['codigo'])) {
  $datos = [
    'codigo'=>trim($_POST['codigo']),
    'origen_id'=>(int)$_POST['origen_id'],
    'destino_id'=>(int)$_POST['destino_id'],
    'avion_id'=>(int)$_POST['avion_id'],
    'salida'=>trim($_POST['salida']),
    'llegada'=>trim($_POST['llegada']),
    'precio'=>trim($_POST['precio']),
    'cupo_total'=>(int)$_POST['cupo_total'],
    'cupo_disponible'=>(int)$_POST['cupo_total'],
    'estado'=>'programado'
  ];
  if (ControladorVuelos::ctrCrear($datos)==='ok') {
    echo '<script>swal({type:"success",title:"Vuelo creado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="vuelos"; } });</script>';
  } else {
    echo '<script>swal({type:"error",title:"Error creando",confirmButtonText:"Cerrar"});</script>';
  }
}
if (isset($_GET['del'])) {
  $resp = ControladorVuelos::ctrEliminar((int)$_GET['del']);
  if ($resp==='ok') {
    echo '<script>swal({type:"success",title:"Eliminado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="vuelos"; } });</script>';
  } else if ($resp==='en_uso') {
    echo '<script>swal({type:"warning",title:"No se puede eliminar: tiene reservas",confirmButtonText:"Cerrar"});</script>';
  } else {
    echo '<script>swal({type:"error",title:"Error al eliminar",confirmButtonText:"Cerrar"});</script>';
  }
}
// Cancelar todas las reservas de un vuelo (admin)
if (isset($_GET['cancel_all'])) {
  $rid = (int)$_GET['cancel_all'];
  $res = ControladorReservas::ctrCancelarTodasPorVuelo($rid);
  if ($res==='ok') {
    echo '<script>swal({type:"success",title:"Reservas canceladas",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="vuelos"; } });</script>';
  } else if ($res==='denegado') {
    echo '<script>swal({type:"error",title:"No autorizado",confirmButtonText:"Cerrar"});</script>';
  } else {
    echo '<script>swal({type:"error",title:"No se pudieron cancelar",confirmButtonText:"Cerrar"});</script>';
  }
}
$vuelos = ControladorVuelos::ctrListar(null,null);
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header d-flex justify-content-between"><strong>Vuelos</strong></div>
<div class="card-body">
  <form method="post" class="mb-3">
    <div class="form-row">
      <?php if ($actual): ?>
        <input type="hidden" name="id_edit" value="<?= (int)$actual['id'] ?>">
        <div class="col"><input class="form-control" name="codigo" value="<?= htmlspecialchars($actual['codigo']) ?>" required></div>
        <div class="col">
          <select class="form-control" name="origen_id" required>
            <option value="">Origen</option>
            <?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>" <?= ($a['id']==$actual['origen_id'])?'selected':''; ?>><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <select class="form-control" name="destino_id" required>
            <option value="">Destino</option>
            <?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>" <?= ($a['id']==$actual['destino_id'])?'selected':''; ?>><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <select class="form-control" name="avion_id" required>
            <option value="">Avión</option>
            <?php foreach($aviones as $vv): ?><option value="<?= $vv['id'] ?>" <?= ($vv['id']==$actual['avion_id'])?'selected':''; ?>><?= $vv['matricula'].' - '.$vv['modelo'] ?></option><?php endforeach; ?>
          </select>
        </div>
      <?php else: ?>
        <div class="col"><input class="form-control" name="codigo" placeholder="Código" required></div>
        <div class="col">
          <select class="form-control" name="origen_id" required>
            <option value="">Origen</option>
            <?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>"><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <select class="form-control" name="destino_id" required>
            <option value="">Destino</option>
            <?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>"><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col">
          <select class="form-control" name="avion_id" required>
            <option value="">Avión</option>
            <?php foreach($aviones as $vv): ?><option value="<?= $vv['id'] ?>"><?= $vv['matricula'].' - '.$vv['modelo'] ?></option><?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
    </div>
    <div class="form-row mt-2">
      <?php if ($actual): ?>
        <div class="col"><input type="datetime-local" class="form-control" name="salida" value="<?= str_replace(' ','T',substr($actual['salida'],0,16)) ?>" required></div>
        <div class="col"><input type="datetime-local" class="form-control" name="llegada" value="<?= str_replace(' ','T',substr($actual['llegada'],0,16)) ?>" required></div>
        <div class="col"><input type="number" class="form-control" name="precio" value="<?= htmlspecialchars($actual['precio']) ?>" min="0" step="0.01" required></div>
        <div class="col"><input type="number" class="form-control" name="cupo_total" value="<?= (int)$actual['cupo_total'] ?>" min="1" required></div>
        <div class="col"><input type="number" class="form-control" name="cupo_disponible" value="<?= (int)$actual['cupo_disponible'] ?>" min="0" required></div>
        <div class="col">
          <select class="form-control" name="estado">
            <option value="programado" <?= $actual['estado']==='programado'?'selected':''; ?>>programado</option>
            <option value="cancelado" <?= $actual['estado']==='cancelado'?'selected':''; ?>>cancelado</option>
          </select>
        </div>
        <div class="col-auto"><button class="btn btn-warning">Guardar</button> <a class="btn btn-secondary" href="vuelos">Cancelar</a></div>
      <?php else: ?>
        <div class="col"><input type="datetime-local" class="form-control" name="salida" required></div>
        <div class="col"><input type="datetime-local" class="form-control" name="llegada" required></div>
        <div class="col"><input type="number" class="form-control" name="precio" placeholder="Precio" min="0" step="0.01" required></div>
        <div class="col"><input type="number" class="form-control" name="cupo_total" placeholder="Cupo total" min="1" required></div>
        <div class="col-auto"><button class="btn btn-primary">Agregar</button></div>
      <?php endif; ?>
    </div>
  </form>
  <table class="table table-bordered table-striped">
    <thead><tr><th>#</th><th>Código</th><th>Origen</th><th>Destino</th><th>Salida</th><th>Llegada</th><th>Precio</th><th>Cupo</th><th>Disp.</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach($vuelos as $i=>$v): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($v['codigo']) ?></td>
          <td><?= htmlspecialchars($v['origen_iata']) ?></td>
          <td><?= htmlspecialchars($v['destino_iata']) ?></td>
          <td><?= htmlspecialchars($v['salida']) ?></td>
          <td><?= htmlspecialchars($v['llegada']) ?></td>
          <td>$ <?= number_format($v['precio'],0) ?></td>
          <td><?= (int)$v['cupo_total'] ?></td>
          <td><?= (int)$v['cupo_disponible'] ?></td>
          <td><?= htmlspecialchars($v['estado']) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="vuelos?edit=<?= $v['id'] ?>">Editar</a>
            <a class="btn btn-sm btn-warning" href="vuelos?cancel_all=<?= $v['id'] ?>">Cancelar reservas</a>
            <a class="btn btn-sm btn-danger" href="vuelos?del=<?= $v['id'] ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div></div></div></div></div>
