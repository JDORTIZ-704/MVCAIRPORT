<?php 
// Vista: Gestión de aeropuertos (admin). Alta/Edición/Eliminación con feedback.
$lista = ControladorAeropuertos::ctrListar(null,null);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$actual = $editId ? ControladorAeropuertos::ctrListar('id',$editId) : null;
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header d-flex justify-content-between"><strong>Aeropuertos</strong></div>
<div class="card-body">
  <form method="post" class="mb-3">
    <div class="form-row">
      <?php if ($actual): ?>
        <input type="hidden" name="id_edit" value="<?= (int)$actual['id'] ?>">
        <div class="col"><input class="form-control" name="codigo_iata" value="<?= htmlspecialchars($actual['codigo_iata']) ?>" maxlength="3" required></div>
        <div class="col"><input class="form-control" name="nombre" value="<?= htmlspecialchars($actual['nombre']) ?>" required></div>
        <div class="col"><input class="form-control" name="ciudad" value="<?= htmlspecialchars($actual['ciudad']) ?>" required></div>
        <div class="col"><input class="form-control" name="pais" value="<?= htmlspecialchars($actual['pais']) ?>" required></div>
        <div class="col-auto"><button class="btn btn-warning">Guardar</button> <a class="btn btn-secondary" href="aeropuertos">Cancelar</a></div>
      <?php else: ?>
        <div class="col"><input class="form-control" name="codigo_iata" placeholder="IATA (3 letras)" maxlength="3" required></div>
        <div class="col"><input class="form-control" name="nombre" placeholder="Nombre" required></div>
        <div class="col"><input class="form-control" name="ciudad" placeholder="Ciudad" required></div>
        <div class="col"><input class="form-control" name="pais" placeholder="País" required></div>
        <div class="col-auto"><button class="btn btn-primary">Agregar</button></div>
      <?php endif; ?>
    </div>
    <?php
    if (isset($_POST['id_edit'])) {
      $data=[
        'id'=>(int)$_POST['id_edit'],
        'codigo_iata'=>strtoupper(trim($_POST['codigo_iata'])),
        'nombre'=>trim($_POST['nombre']),
        'ciudad'=>trim($_POST['ciudad']),
        'pais'=>trim($_POST['pais'])
      ];
      if (ControladorAeropuertos::ctrEditar($data)==='ok') {
        echo '<script>swal({type:"success",title:"Actualizado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aeropuertos"; } });</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error actualizando",confirmButtonText:"Cerrar"});</script>';
      }
    } else if (!empty($_POST['codigo_iata'])) {
      $data=[
        'codigo_iata'=>strtoupper(trim($_POST['codigo_iata'])),
        'nombre'=>trim($_POST['nombre']),
        'ciudad'=>trim($_POST['ciudad']),
        'pais'=>trim($_POST['pais'])
      ];
      if (ControladorAeropuertos::ctrCrear($data)==='ok') {
        echo '<script>swal({type:"success",title:"Creado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aeropuertos"; } });</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error creando",confirmButtonText:"Cerrar"});</script>';
      }
    }
    if (isset($_GET['del'])) {
      $resp = ControladorAeropuertos::ctrEliminar((int)$_GET['del']);
      if ($resp==='ok') {
        echo '<script>swal({type:"success",title:"Eliminado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aeropuertos"; } });</script>';
      } else if ($resp==='en_uso') {
        echo '<script>swal({type:"warning",title:"No se puede eliminar: asociado a vuelos",confirmButtonText:"Cerrar"});</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error al eliminar",confirmButtonText:"Cerrar"});</script>';
      }
    }
    ?>
  </form>
  <table class="table table-bordered table-striped">
    <thead><tr><th>#</th><th>IATA</th><th>Nombre</th><th>Ciudad</th><th>País</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($lista as $i=>$a): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($a['codigo_iata']) ?></td>
          <td><?= htmlspecialchars($a['nombre']) ?></td>
          <td><?= htmlspecialchars($a['ciudad']) ?></td>
          <td><?= htmlspecialchars($a['pais']) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="aeropuertos?edit=<?= $a['id'] ?>">Editar</a>
            <a class="btn btn-sm btn-danger" href="aeropuertos?del=<?= $a['id'] ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div></div></div></div></div>
