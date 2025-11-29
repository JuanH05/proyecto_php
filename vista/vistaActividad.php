<?php
// Iniciamos sesión para validar que el usuario esté logueado
session_start();
if ($_SESSION['email'] == null) header('Location: ../index.php');

// Incluimos las partes comunes del diseño
include "../vista/base_ini_head.html";
include "../vista/base_ini_body.html";

// Incluimos las clases necesarias
include '../controlador/configBd.php';
include '../controlador/ControlConexionPdo.php';
include '../controlador/ControlEntidad.php';
include '../modelo/Entidad.php';

// Controladores genéricos
$controlActividad = new ControlEntidad("actividad");
$controlEntregable = new ControlEntidad("entregable"); // Para el select de entregables

// Variables
$id = $id_entregable = $titulo = $descripcion = $fecha_inicio = $fecha_fin_prevista = $fecha_modificacion = $fecha_finalizacion = $prioridad = $porcentaje_avance = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlActividad->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_entregable = $datos['id_entregable'];
        $titulo = $datos['titulo'];
        $descripcion = $datos['descripcion'];
        $fecha_inicio = $datos['fecha_inicio'];
        $fecha_fin_prevista = $datos['fecha_fin_prevista'];
        $fecha_modificacion = $datos['fecha_modificacion'];
        $fecha_finalizacion = $datos['fecha_finalizacion'];
        $prioridad = $datos['prioridad'];
        $porcentaje_avance = $datos['porcentaje_avance'];

        echo "<script>alert('Consulta exitosa. Registro encontrado.');</script>";
    } else {
        echo "<script>alert('No se encontró un registro con ese ID.');</script>";
    }
}

// ---- CREAR, ACTUALIZAR, ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'id_entregable' => $_POST['id_entregable'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'fecha_modificacion' => $_POST['fecha_modificacion'],
                'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                'prioridad' => $_POST['prioridad'],
                'porcentaje_avance' => $_POST['porcentaje_avance']
            ];
            $actividad = new Entidad($datos);
            $controlActividad->guardar($actividad);
            $mensaje = "✅ Actividad registrada correctamente.";
            break;

        case 'actualizar':
            $datos = [
                'id_entregable' => $_POST['id_entregable'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'fecha_modificacion' => $_POST['fecha_modificacion'],
                'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                'prioridad' => $_POST['prioridad'],
                'porcentaje_avance' => $_POST['porcentaje_avance']
            ];

            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $actividad = new Entidad($datos);
                $controlActividad->modificar('id', $id, $actividad);
                $mensaje = "✅ Actividad actualizada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlActividad->borrar('id', $id);
                $mensaje = "🗑️ Actividad eliminada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaActividad = $controlActividad->listar();
$listaEntregables = $controlEntregable->listar(); // Para llenar el select
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Actividades</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Actividad</div>
    <div class="card-body">
      <form action="vistaActividad.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_entregable" class="form-label">Entregable:</label>
          <select class="form-select" id="id_entregable" name="id_entregable" required>
            <option value="">Seleccione un entregable</option>
            <?php
              foreach ($listaEntregables as $entregable) {
                  $datosEnt = $entregable->obtenerPropiedades();
                  $selected = ($id_entregable == $datosEnt['id']) ? 'selected' : '';
                  echo "<option value='{$datosEnt['id']}' $selected>{$datosEnt['titulo']} ({$datosEnt['codigo']})</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="titulo" class="form-label">Título:</label>
          <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $titulo ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $descripcion ?></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="fecha_inicio" class="form-label">Fecha Inicio:</label>
            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?= $fecha_inicio ?>">
          </div>

          <div class="col-md-6 mb-3">
            <label for="fecha_fin_prevista" class="form-label">Fecha Fin Prevista:</label>
            <input type="date" class="form-control" id="fecha_fin_prevista" name="fecha_fin_prevista" value="<?= $fecha_fin_prevista ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="fecha_modificacion" class="form-label">Fecha Modificación:</label>
            <input type="date" class="form-control" id="fecha_modificacion" name="fecha_modificacion" value="<?= $fecha_modificacion ?>">
          </div>

          <div class="col-md-6 mb-3">
            <label for="fecha_finalizacion" class="form-label">Fecha Finalización:</label>
            <input type="date" class="form-control" id="fecha_finalizacion" name="fecha_finalizacion" value="<?= $fecha_finalizacion ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="prioridad" class="form-label">Prioridad:</label>
            <select class="form-select" id="prioridad" name="prioridad">
              <option value="Alta" <?= ($prioridad == "Alta") ? "selected" : "" ?>>Alta</option>
              <option value="Media" <?= ($prioridad == "Media") ? "selected" : "" ?>>Media</option>
              <option value="Baja" <?= ($prioridad == "Baja") ? "selected" : "" ?>>Baja</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label for="porcentaje_avance" class="form-label">Porcentaje de Avance:</label>
            <input type="number" class="form-control" id="porcentaje_avance" name="porcentaje_avance" min="0" max="100" value="<?= $porcentaje_avance ?>">
          </div>
        </div>

        <button type="submit" name="accion" value="crear" class="btn btn-success">Guardar</button>
        <button type="submit" name="accion" value="actualizar" class="btn btn-warning">Actualizar</button>
        <button type="submit" name="accion" value="eliminar" class="btn btn-danger">Eliminar</button>
        <button type="reset" class="btn btn-secondary">Limpiar</button>
        <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
      </form>
    </div>
  </div>

  <!-- TABLA -->
  <div class="card shadow">
    <div class="card-header bg-dark text-white">Listado de Actividades</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Entregable</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Inicio</th>
            <th>Fin Prevista</th>
            <th>Modificación</th>
            <th>Finalización</th>
            <th>Prioridad</th>
            <th>Avance (%)</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaActividad)) {
            foreach ($listaActividad as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['id_entregable']}</td>
                        <td>{$datos['titulo']}</td>
                        <td>{$datos['descripcion']}</td>
                        <td>{$datos['fecha_inicio']}</td>
                        <td>{$datos['fecha_fin_prevista']}</td>
                        <td>{$datos['fecha_modificacion']}</td>
                        <td>{$datos['fecha_finalizacion']}</td>
                        <td>{$datos['prioridad']}</td>
                        <td>{$datos['porcentaje_avance']}%</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarActividad('{$datos['id']}', '{$datos['id_entregable']}', '{$datos['titulo']}', '{$datos['descripcion']}', '{$datos['fecha_inicio']}', '{$datos['fecha_fin_prevista']}', '{$datos['fecha_modificacion']}', '{$datos['fecha_finalizacion']}', '{$datos['prioridad']}', '{$datos['porcentaje_avance']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='11' class='text-center'>No hay actividades registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarActividad(id, id_entregable, titulo, descripcion, fi, ffp, fm, ff, prioridad, avance) {
    document.getElementById('id').value = id;
    document.getElementById('id_entregable').value = id_entregable;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
    document.getElementById('fecha_inicio').value = fi;
    document.getElementById('fecha_fin_prevista').value = ffp;
    document.getElementById('fecha_modificacion').value = fm;
    document.getElementById('fecha_finalizacion').value = ff;
    document.getElementById('prioridad').value = prioridad;
    document.getElementById('porcentaje_avance').value = avance;
}
</script>

<?php include "../vista/basePie.html"; ?>
