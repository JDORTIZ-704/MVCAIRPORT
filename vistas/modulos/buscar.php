<?php 
// Vista: Búsqueda de vuelos (cliente). Lista todos los disponibles por defecto; permite filtrar.
$aeropuertos = ControladorAeropuertos::ctrListar(null,null);
$resultados = [];
if (!empty($_GET['origen_id']) && !empty($_GET['destino_id']) && !empty($_GET['fecha'])) {
  $resultados = ControladorVuelos::ctrBuscar((int)$_GET['origen_id'], (int)$_GET['destino_id'], $_GET['fecha']);
} else {
  // Mostrar todos los vuelos disponibles por defecto (programados y con cupo)
  $todos = ControladorVuelos::ctrListar(null,null) ?: [];
  $resultados = array_values(array_filter($todos, function($v){
    return ($v['estado'] === 'programado') && ((int)$v['cupo_disponible'] > 0);
  }));
}
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header"><strong>Buscar vuelos</strong></div>
<div class="card-body">
  <form method="get" class="mb-3">
    <input type="hidden" name="ruta" value="buscar">
    <div class="form-row">
      <div class="col"><select class="form-control" name="origen_id"><option value="">Origen</option><?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>" <?= (isset($_GET['origen_id'])&&$_GET['origen_id']==$a['id'])?'selected':''; ?>><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?></select></div>
      <div class="col"><select class="form-control" name="destino_id"><option value="">Destino</option><?php foreach($aeropuertos as $a): ?><option value="<?= $a['id'] ?>" <?= (isset($_GET['destino_id'])&&$_GET['destino_id']==$a['id'])?'selected':''; ?>><?= $a['codigo_iata'].' - '.$a['ciudad'] ?></option><?php endforeach; ?></select></div>
      <div class="col"><input type="date" class="form-control" name="fecha" value="<?= htmlspecialchars($_GET['fecha']??'') ?>" ></div>
      <div class="col-auto"><button class="btn btn-primary">Buscar</button></div>
    </div>
  </form>
  <?php if ($resultados): ?>
  <table class="table table-bordered table-striped">
    <thead><tr><th>Código</th><th>Ruta</th><th>Salida</th><th>Llegada</th><th>Precio</th><th>Disponibles</th><th>Reservar</th></tr></thead>
    <tbody>
      <?php foreach($resultados as $v): ?>
        <tr>
          <td><?= htmlspecialchars($v['codigo']) ?></td>
          <td><?= htmlspecialchars($v['origen_iata'].' → '.$v['destino_iata']) ?></td>
          <td><?= htmlspecialchars($v['salida']) ?></td>
          <td><?= htmlspecialchars($v['llegada']) ?></td>
          <td>$ <?= number_format($v['precio'],0) ?></td>
          <td><?= (int)$v['cupo_disponible'] ?></td>
          <td>
            <form method="post" action="index.php?ruta=reservas">
              <input type="hidden" name="vuelo_id" value="<?= $v['id'] ?>">
              <input type="number" name="pasajeros" class="form-control" min="1" max="<?= (int)$v['cupo_disponible'] ?>" value="1" style="width:90px;display:inline-block">
              <button class="btn btn-success btn-sm" type="submit">Reservar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php elseif(isset($_GET['fecha'])): ?>
    <div class="alert alert-info">Sin resultados para los filtros.</div>
  <?php endif; ?>
</div></div></div></div></div></div>
