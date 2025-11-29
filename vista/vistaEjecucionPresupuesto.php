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
$controlEjecucion = new ControlEntidad("ejecucion_presupuesto");
$controlPresupuesto = new ControlEntidad("presupuesto"); // Para el select

// Variables
$id = $presupuesto_id = $anio = $monto_planeado = $monto_ejecutado = $observaciones = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlEjecucion->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $presupuesto_id = $datos['presupuesto_id'];
        $anio = $datos['anio'];
        $monto_planeado = $datos['monto_planeado'];
        $monto_ejecutado = $datos['monto_ejecutado'];
        $observaciones = $datos['observaciones'];

        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mesaje = "No se encontró un registro con ese ID.";
    }
}

// ---- CREAR, ACTUALIZAR, ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'presupuesto_id' => $_POST['presupuesto_id'],
                'anio' => $_POST['anio'],
                'monto_planeado' => $_POST['monto_planeado'],
                'monto_ejecutado' => $_POST['monto_ejecutado'],
                'observaciones' => $_POST['observaciones']
            ];
            $entidad = new Entidad($datos);
            $controlEjecucion->guardar($entidad);
            $mensaje = "✅ Ejecución registrada correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'presupuesto_id' => $_POST['presupuesto_id'],
                    'anio' => $_POST['anio'],
                    'monto_planeado' => $_POST['monto_planeado'],
                    'monto_ejecutado' => $_POST['monto_ejecutado'],
                    'observaciones' => $_POST['observaciones']
                ];
                $entidad = new Entidad($datos);
                $controlEjecucion->modificar('id', $id, $entidad);
                $mensaje = "✅ Ejecución actualizada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlEjecucion->borrar('id', $id);
                $mensaje = "🗑️ Ejecución eliminada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaEjecuciones = $controlEjecucion->listar();
$listaPresupuestos = $controlPresupuesto->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Ejecución Presupuestal</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Ejecución</div>
    <div class="card-body">
      <form action="vistaEjecucionPresupuesto.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="presupuesto_id" class="form-label">Presupuesto:</label>
          <select class="form-select" id="presupuesto_id" name="presupuesto_id" >
            <option value="">Seleccione un presupuesto</option>
            <?php
              foreach ($listaPresupuestos as $p) {
                  $datosP = $p->obtenerPropiedades();
                  $selected = ($presupuesto_id == $datosP['id']) ? 'selected' : '';
                  echo "<option value='{$datosP['id']}' $selected>{$datosP['id']} - {$datosP['descripcion']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="anio" class="form-label">Año:</label>
            <input type="number" class="form-control" id="anio" name="anio" value="<?= $anio ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label for="monto_planeado" class="form-label">Monto Planeado:</label>
            <input type="number" step="0.01" class="form-control" id="monto_planeado" name="monto_planeado" value="<?= $monto_planeado ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="monto_ejecutado" class="form-label">Monto Ejecutado:</label>
            <input type="number" step="0.01" class="form-control" id="monto_ejecutado" name="monto_ejecutado" value="<?= $monto_ejecutado ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label for="observaciones" class="form-label">Observaciones:</label>
            <input type="text" class="form-control" id="observaciones" name="observaciones" value="<?= $observaciones ?>">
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
    <div class="card-header bg-dark text-white">Listado de Ejecuciones Presupuestales</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Presupuesto</th>
            <th>Año</th>
            <th>Monto Planeado</th>
            <th>Monto Ejecutado</th>
            <th>Observaciones</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaEjecuciones)) {
            foreach ($listaEjecuciones as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['presupuesto_id']}</td>
                        <td>{$datos['anio']}</td>
                        <td>{$datos['monto_planeado']}</td>
                        <td>{$datos['monto_ejecutado']}</td>
                        <td>{$datos['observaciones']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarEjecucion('{$datos['id']}', '{$datos['presupuesto_id']}', '{$datos['anio']}', '{$datos['monto_planeado']}', '{$datos['monto_ejecutado']}', '{$datos['observaciones']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No hay ejecuciones registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarEjecucion(id, presupuesto_id, anio, planeado, ejecutado, obs) {
    document.getElementById('id').value = id;
    document.getElementById('presupuesto_id').value = presupuesto_id;
    document.getElementById('anio').value = anio;
    document.getElementById('monto_planeado').value = planeado;
    document.getElementById('monto_ejecutado').value = ejecutado;
    document.getElementById('observaciones').value = obs;
}
</script>

<?php include "../vista/basePie.html"; ?>
