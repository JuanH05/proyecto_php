<?php
// Validar sesión
session_start();
if ($_SESSION['email'] == null) header('Location: ../index.php');

// Estructura base
include "../vista/base_ini_head.html";
include "../vista/base_ini_body.html";

// Clases necesarias
include '../controlador/configBd.php';
include '../controlador/ControlConexionPdo.php';
include '../controlador/ControlEntidad.php';
include '../modelo/Entidad.php';

// Controladores
$controlMetaProyecto = new ControlEntidad("meta_proyecto");
$controlMeta = new ControlEntidad("meta_estrategica");
$controlProyecto = new ControlEntidad("proyecto");

// Variables
$id_meta = $id_proyecto = $fecha_asociacion = "";
$mensaje = "";

// ---- CONSULTAR ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id_meta = $_POST['id_meta'];
    $resultado = $controlMetaProyecto->buscarPorId('id_meta', $id_meta);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();
        $id_meta = $datos['id_meta'];
        $id_proyecto = $datos['id_proyecto'];
        $fecha_asociacion = $datos['fecha_asociacion'];
        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mesnaje = "No se encontró un registro con ese ID de meta.";
    }
}

// ---- CRUD ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    switch ($accion) {
        case 'crear':
            $datos = [
                'id_meta' => $_POST['id_meta'],
                'id_proyecto' => $_POST['id_proyecto'],
                'fecha_asociacion' => $_POST['fecha_asociacion']
            ];
            $metaProyecto = new Entidad($datos);
            $controlMetaProyecto->guardar($metaProyecto);
            $mensaje = "✅ Asociación registrada correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id_meta'])) {
                $id_meta = $_POST['id_meta'];
                $datos = [
                    'id_proyecto' => $_POST['id_proyecto'],
                    'fecha_asociacion' => $_POST['fecha_asociacion']
                ];
                $metaProyecto = new Entidad($datos);
                $controlMetaProyecto->modificar('id_meta', $id_meta, $metaProyecto);
                $mensaje = "✅ Asociación actualizada correctamente.";
            } else {
                $mensaje = "⚠️ Debe indicar el ID de meta para actualizar.";
            }
            break;

        case 'eliminar':
            $id_meta = $_POST['id_meta'] ?? null;
            if (!empty($id_meta)) {
                $controlMetaProyecto->borrar('id_meta', $id_meta);
                $mensaje = "🗑️ Asociación eliminada correctamente.";
            } else {
                $mensaje = "⚠️ Falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR ----
$listaMetaProyecto = $controlMetaProyecto->listar();
$listaMetas = $controlMeta->listar();
$listaProyectos = $controlProyecto->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Asociación Meta - Proyecto</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Asociación</div>
    <div class="card-body">
      <form action="vistaMetaProyecto.php" method="POST">

        <div class="mb-3">
          <label for="id_meta" class="form-label">Meta Estratégica:</label>
          <select class="form-select" id="id_meta" name="id_meta" required>
            <option value="">Seleccione una meta</option>
            <?php
              foreach ($listaMetas as $meta) {
                  $datosMeta = $meta->obtenerPropiedades();
                  $selected = ($id_meta == $datosMeta['id']) ? 'selected' : '';
                  echo "<option value='{$datosMeta['id']}' $selected>{$datosMeta['nombre']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_proyecto" class="form-label">Proyecto:</label>
          <select class="form-select" id="id_proyecto" name="id_proyecto" required>
            <option value="">Seleccione un proyecto</option>
            <?php
              foreach ($listaProyectos as $proy) {
                  $datosProy = $proy->obtenerPropiedades();
                  $selected = ($id_proyecto == $datosProy['id']) ? 'selected' : '';
                  echo "<option value='{$datosProy['id']}' $selected>{$datosProy['nombre']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="fecha_asociacion" class="form-label">Fecha de Asociación:</label>
          <input type="date" class="form-control" id="fecha_asociacion" name="fecha_asociacion" value="<?= $fecha_asociacion ?>">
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
    <div class="card-header bg-dark text-white">Listado de Asociaciones</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Meta Estratégica</th>
            <th>Proyecto</th>
            <th>Fecha Asociación</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaMetaProyecto)) {
            foreach ($listaMetaProyecto as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id_meta']}</td>
                        <td>{$datos['id_proyecto']}</td>
                        <td>{$datos['fecha_asociacion']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarMetaProyecto('{$datos['id_meta']}', '{$datos['id_proyecto']}', '{$datos['fecha_asociacion']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay asociaciones registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarMetaProyecto(id_meta, id_proyecto, fecha_asociacion) {
    document.getElementById('id_meta').value = id_meta;
    document.getElementById('id_proyecto').value = id_proyecto;
    document.getElementById('fecha_asociacion').value = fecha_asociacion;
}
</script>

<?php include "../vista/basePie.html"; ?>
