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
$controlPresupuesto = new ControlEntidad("presupuesto");
$controlProyecto = new ControlEntidad("proyecto"); // Para el select de proyectos

// Variables iniciales
$id = $id_proyecto = $monto_solicitado = $estado = $monto_aprobado = $periodo_anio = $fecha_solicitud = $fecha_aprobacion = $observaciones = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlPresupuesto->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_proyecto = $datos['id_proyecto'];
        $monto_solicitado = $datos['monto_solicitado'];
        $estado = $datos['estado'];
        $monto_aprobado = $datos['monto_aprobado'];
        $periodo_anio = $datos['periodo_anio'];
        $fecha_solicitud = $datos['fecha_solicitud'];
        $fecha_aprobacion = $datos['fecha_aprobacion'];
        $observaciones = $datos['observaciones'];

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
                'id_proyecto' => $_POST['id_proyecto'],
                'monto_solicitado' => $_POST['monto_solicitado'],
                'estado' => $_POST['estado'],
                'monto_aprobado' => $_POST['monto_aprobado'],
                'periodo_anio' => $_POST['periodo_anio'],
                'fecha_solicitud' => $_POST['fecha_solicitud'],
                'fecha_aprobacion' => $_POST['fecha_aprobacion'],
                'observaciones' => $_POST['observaciones']
            ];
            $presupuesto = new Entidad($datos);
            $controlPresupuesto->guardar($presupuesto);
            $mensaje = "✅ Presupuesto registrado correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'id_proyecto' => $_POST['id_proyecto'],
                    'monto_solicitado' => $_POST['monto_solicitado'],
                    'estado' => $_POST['estado'],
                    'monto_aprobado' => $_POST['monto_aprobado'],
                    'periodo_anio' => $_POST['periodo_anio'],
                    'fecha_solicitud' => $_POST['fecha_solicitud'],
                    'fecha_aprobacion' => $_POST['fecha_aprobacion'],
                    'observaciones' => $_POST['observaciones']
                ];
                $presupuesto = new Entidad($datos);
                $controlPresupuesto->modificar('id', $id, $presupuesto);
                $mensaje = "✅ Presupuesto actualizado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlPresupuesto->borrar('id', $id);
                $mensaje = "🗑️ Presupuesto eliminado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaPresupuesto = $controlPresupuesto->listar();
$listaProyectos = $controlProyecto->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Presupuestos</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Presupuesto</div>
    <div class="card-body">
      <form action="vistaPresupuesto.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_proyecto" class="form-label">Proyecto:</label>
          <select class="form-select" id="id_proyecto" name="id_proyecto" required>
            <option value="">Seleccione un proyecto</option>
            <?php
              foreach ($listaProyectos as $proyecto) {
                  $datosP = $proyecto->obtenerPropiedades();
                  $selected = ($id_proyecto == $datosP['id']) ? 'selected' : '';
                  echo "<option value='{$datosP['id']}' $selected>{$datosP['nombre']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="monto_solicitado" class="form-label">Monto Solicitado:</label>
            <input type="number" class="form-control" id="monto_solicitado" name="monto_solicitado" value="<?= $monto_solicitado ?>" step="0.01">
          </div>
          <div class="col-md-6 mb-3">
            <label for="monto_aprobado" class="form-label">Monto Aprobado:</label>
            <input type="number" class="form-control" id="monto_aprobado" name="monto_aprobado" value="<?= $monto_aprobado ?>" step="0.01">
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="estado" class="form-label">Estado:</label>
            <select class="form-select" id="estado" name="estado">
              <option value="Pendiente" <?= ($estado == "Pendiente") ? "selected" : "" ?>>Pendiente</option>
              <option value="Aprobado" <?= ($estado == "Aprobado") ? "selected" : "" ?>>Aprobado</option>
              <option value="Rechazado" <?= ($estado == "Rechazado") ? "selected" : "" ?>>Rechazado</option>
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label for="periodo_anio" class="form-label">Periodo Año:</label>
            <input type="number" class="form-control" id="periodo_anio" name="periodo_anio" value="<?= $periodo_anio ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="fecha_solicitud" class="form-label">Fecha Solicitud:</label>
            <input type="date" class="form-control" id="fecha_solicitud" name="fecha_solicitud" value="<?= $fecha_solicitud ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label for="fecha_aprobacion" class="form-label">Fecha Aprobación:</label>
            <input type="date" class="form-control" id="fecha_aprobacion" name="fecha_aprobacion" value="<?= $fecha_aprobacion ?>">
          </div>
        </div>

        <div class="mb-3">
          <label for="observaciones" class="form-label">Observaciones:</label>
          <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= $observaciones ?></textarea>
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
    <div class="card-header bg-dark text-white">Listado de Presupuestos</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Proyecto</th>
            <th>Monto Solicitado</th>
            <th>Monto Aprobado</th>
            <th>Estado</th>
            <th>Periodo Año</th>
            <th>Fecha Solicitud</th>
            <th>Fecha Aprobación</th>
            <th>Observaciones</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaPresupuesto)) {
            foreach ($listaPresupuesto as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['id_proyecto']}</td>
                        <td>{$datos['monto_solicitado']}</td>
                        <td>{$datos['monto_aprobado']}</td>
                        <td>{$datos['estado']}</td>
                        <td>{$datos['periodo_anio']}</td>
                        <td>{$datos['fecha_solicitud']}</td>
                        <td>{$datos['fecha_aprobacion']}</td>
                        <td>{$datos['observaciones']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarPresupuesto('{$datos['id']}', '{$datos['id_proyecto']}', '{$datos['monto_solicitado']}', '{$datos['estado']}', '{$datos['monto_aprobado']}', '{$datos['periodo_anio']}', '{$datos['fecha_solicitud']}', '{$datos['fecha_aprobacion']}', '{$datos['observaciones']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='10' class='text-center'>No hay presupuestos registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarPresupuesto(id, id_proyecto, monto_solicitado, estado, monto_aprobado, periodo_anio, fecha_solicitud, fecha_aprobacion, observaciones) {
    document.getElementById('id').value = id;
    document.getElementById('id_proyecto').value = id_proyecto;
    document.getElementById('monto_solicitado').value = monto_solicitado;
    document.getElementById('estado').value = estado;
    document.getElementById('monto_aprobado').value = monto_aprobado;
    document.getElementById('periodo_anio').value = periodo_anio;
    document.getElementById('fecha_solicitud').value = fecha_solicitud;
    document.getElementById('fecha_aprobacion').value = fecha_aprobacion;
    document.getElementById('observaciones').value = observaciones;
}
</script>

<?php include "../vista/basePie.html"; ?>
