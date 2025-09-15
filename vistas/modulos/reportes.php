<?php
// Vista: Reportes (admin). Filtros por fecha y tablas de resumen/ocupación/top destinos.
if (!isset($_SESSION['rol']) || $_SESSION['rol']!=='admin') { echo '<script>window.location="inicio";</script>'; return; }
$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$resumen = ControladorReportesAero::resumen($desde,$hasta);
$ocupacion = ControladorReportesAero::ocupacion($desde,$hasta);
$top = ControladorReportesAero::topDestinos($desde,$hasta);
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header"><strong>Reportes</strong></div>
<div class="card-body">
  <form method="get" class="mb-3">
    <input type="hidden" name="ruta" value="reportes">
    <div class="form-row">
      <div class="col"><input type="date" name="desde" value="<?= htmlspecialchars($desde) ?>" class="form-control"></div>
      <div class="col"><input type="date" name="hasta" value="<?= htmlspecialchars($hasta) ?>" class="form-control"></div>
      <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
      <div class="col-auto"><a class="btn btn-success" href="vistas/modulos/reportes.php?reporte=reservas">Exportar reservas</a></div>
    </div>
  </form>
  <div class="row mb-3">
    <div class="col"><div class="alert alert-info">Reservas: <strong><?= (int)$resumen['reservas'] ?></strong></div></div>
    <div class="col"><div class="alert alert-info">Pasajeros: <strong><?= (int)$resumen['pasajeros'] ?></strong></div></div>
    <div class="col"><div class="alert alert-info">Ingresos: <strong>$ <?= number_format($resumen['ingresos']??0,0) ?></strong></div></div>
  </div>
  <h5>Ocupación por vuelo</h5>
  <table class="table table-bordered table-striped">
    <thead><tr><th>Vuelo</th><th>Vendidos</th><th>Cupo total</th><th>Ocupación</th></tr></thead>
    <tbody>
      <?php foreach($ocupacion as $o): $pct = ($o['cupo_total']>0)? round($o['vendidos']*100/$o['cupo_total']):0; ?>
        <tr>
          <td><?= htmlspecialchars($o['codigo']) ?></td>
          <td><?= (int)$o['vendidos'] ?></td>
          <td><?= (int)$o['cupo_total'] ?></td>
          <td><?= $pct ?>%</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <h5>Top destinos</h5>
  <table class="table table-bordered table-striped">
    <thead><tr><th>Destino</th><th>Reservas</th></tr></thead>
    <tbody>
      <?php foreach($top as $t): ?>
        <tr><td><?= htmlspecialchars($t['destino']) ?></td><td><?= (int)$t['reservas'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div></div></div></div></div>
