<?php 
// Vista: Gestión de aviones (admin). Alta/Edición/Eliminación con feedback.
$lista = ControladorAviones::ctrListar(null,null);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$actual = $editId ? ControladorAviones::ctrListar('id',$editId) : null;
?>
<div class="content"><div class="animated fadeIn"><div class="row"><div class="col-md-12">
<div class="card"><div class="card-header d-flex justify-content-between"><strong>Aviones</strong></div>
<div class="card-body">
  <form method="post" class="mb-3">
    <div class="form-row">
      <?php if ($actual): ?>
        <input type="hidden" name="id_edit" value="<?= (int)$actual['id'] ?>">
        <div class="col"><input class="form-control" name="matricula" value="<?= htmlspecialchars($actual['matricula']) ?>" required></div>
        <div class="col"><input class="form-control" name="modelo" value="<?= htmlspecialchars($actual['modelo']) ?>" required></div>
        <div class="col"><input type="number" class="form-control" name="asientos" value="<?= (int)$actual['asientos'] ?>" min="1" required></div>
        <div class="col-auto"><button class="btn btn-warning">Guardar</button> <a class="btn btn-secondary" href="aviones">Cancelar</a></div>
      <?php else: ?>
        <div class="col"><input class="form-control" name="matricula" placeholder="Matrícula" required></div>
        <div class="col"><input class="form-control" name="modelo" placeholder="Modelo" required></div>
        <div class="col"><input type="number" class="form-control" name="asientos" placeholder="Asientos" min="1" required></div>
        <div class="col-auto"><button class="btn btn-primary">Agregar</button></div>
      <?php endif; ?>
    </div>
    <?php
    if (isset($_POST['id_edit'])) {
      $data=[ 'id'=>(int)$_POST['id_edit'], 'matricula'=>trim($_POST['matricula']), 'modelo'=>trim($_POST['modelo']), 'asientos'=>(int)$_POST['asientos'] ];
      if (ControladorAviones::ctrEditar($data)==='ok') {
        echo '<script>swal({type:"success",title:"Actualizado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aviones"; } });</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error actualizando",confirmButtonText:"Cerrar"});</script>';
      }
    } else if (!empty($_POST['matricula'])) {
      $data=[ 'matricula'=>trim($_POST['matricula']), 'modelo'=>trim($_POST['modelo']), 'asientos'=>(int)$_POST['asientos'] ];
      if (ControladorAviones::ctrCrear($data)==='ok') {
        echo '<script>swal({type:"success",title:"Creado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aviones"; } });</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error creando",confirmButtonText:"Cerrar"});</script>';
      }
    }
    if (isset($_GET['del'])) {
      $resp = ControladorAviones::ctrEliminar((int)$_GET['del']);
      if ($resp==='ok') {
        echo '<script>swal({type:"success",title:"Eliminado",confirmButtonText:"Cerrar"}).then(function(r){ if(r.value){ window.location="aviones"; } });</script>';
      } else if ($resp==='en_uso') {
        echo '<script>swal({type:"warning",title:"No se puede eliminar: tiene vuelos",confirmButtonText:"Cerrar"});</script>';
      } else {
        echo '<script>swal({type:"error",title:"Error al eliminar",confirmButtonText:"Cerrar"});</script>';
      }
    }
    ?>
  </form>
  <table class="table table-bordered table-striped">
    <thead><tr><th>#</th><th>Matrícula</th><th>Modelo</th><th>Asientos</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($lista as $i=>$a): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($a['matricula']) ?></td>
          <td><?= htmlspecialchars($a['modelo']) ?></td>
          <td><?= htmlspecialchars($a['asientos']) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="aviones?edit=<?= $a['id'] ?>">Editar</a>
            <a class="btn btn-sm btn-danger" href="aviones?del=<?= $a['id'] ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div></div></div></div></div>
