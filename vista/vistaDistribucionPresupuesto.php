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

// Controladores
$controlDistribucion = new ControlEntidad("distribucion_presupuesto");
$controlPresupuesto = new ControlEntidad("presupuesto");
$controlProyecto = new ControlEntidad("proyecto");

// Variables iniciales
$id = $presupuesto_padre_id = $proyecto_hijo_id = $monto_asignado = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlDistribucion->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();
        $id = $datos['id'];
        $presupuesto_padre_id = $datos['presupuesto_padre_id'];
        $proyecto_hijo_id = $datos['proyecto_hijo_id'];
        $monto_asignado = $datos['monto_asignado'];

        
        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mensaje = "No se encontró un registro con ese ID.";
    }
}

// ---- CRUD ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'presupuesto_padre_id' => $_POST['presupuesto_padre_id'],
                'proyecto_hijo_id' => $_POST['proyecto_hijo_id'],
                'monto_asignado' => $_POST['monto_asignado']
            ];
            $entidad = new Entidad($datos);
            $controlDistribucion->guardar($entidad);
            $mensaje = "✅ Distribución registrada correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'presupuesto_padre_id' => $_POST['presupuesto_padre_id'],
                    'proyecto_hijo_id' => $_POST['proyecto_hijo_id'],
                    'monto_asignado' => $_POST['monto_asignado']
                ];
                $entidad = new Entidad($datos);
                $controlDistribucion->modificar('id', $id, $entidad);
                $mensaje = "✅ Distribución actualizada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlDistribucion->borrar('id', $id);
                $mensaje = "🗑️ Distribución eliminada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaDistribucion = $controlDistribucion->listar();
$listaPresupuestos = $controlPresupuesto->listar();
$listaProyectos = $controlProyecto->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Distribución de Presupuesto</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Distribución</div>
    <div class="card-body">
      <form action="vistaDistribucionPresupuesto.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="presupuesto_padre_id" class="form-label">Presupuesto Padre:</label>
          <select class="form-select" id="presupuesto_padre_id" name="presupuesto_padre_id" required>
            <option value="">Seleccione un presupuesto</option>
            <?php
              foreach ($listaPresupuestos as $presupuesto) {
                  $datosPres = $presupuesto->obtenerPropiedades();
                  $selected = ($presupuesto_padre_id == $datosPres['id']) ? 'selected' : '';
                  echo "<option value='{$datosPres['id']}' $selected>{$datosPres['nombre']} (ID: {$datosPres['id']})</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="proyecto_hijo_id" class="form-label">Proyecto Hijo:</label>
          <select class="form-select" id="proyecto_hijo_id" name="proyecto_hijo_id" required>
            <option value="">Seleccione un proyecto</option>
            <?php
              foreach ($listaProyectos as $proyecto) {
                  $datosProy = $proyecto->obtenerPropiedades();
                  $selected = ($proyecto_hijo_id == $datosProy['id']) ? 'selected' : '';
                  echo "<option value='{$datosProy['id']}' $selected>{$datosProy['nombre']} ({$datosProy['codigo']})</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="monto_asignado" class="form-label">Monto Asignado:</label>
          <input type="number" step="0.01" class="form-control" id="monto_asignado" name="monto_asignado" value="<?= $monto_asignado ?>" required>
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
    <div class="card-header bg-dark text-white">Listado de Distribuciones</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Presupuesto Padre</th>
            <th>Proyecto Hijo</th>
            <th>Monto Asignado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaDistribucion)) {
            foreach ($listaDistribucion as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['presupuesto_padre_id']}</td>
                        <td>{$datos['proyecto_hijo_id']}</td>
                        <td>\${$datos['monto_asignado']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarDistribucion('{$datos['id']}', '{$datos['presupuesto_padre_id']}', '{$datos['proyecto_hijo_id']}', '{$datos['monto_asignado']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No hay distribuciones registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarDistribucion(id, presupuesto, proyecto, monto) {
    document.getElementById('id').value = id;
    document.getElementById('presupuesto_padre_id').value = presupuesto;
    document.getElementById('proyecto_hijo_id').value = proyecto;
    document.getElementById('monto_asignado').value = monto;
}
</script>

<?php include "../vista/basePie.html"; ?>
