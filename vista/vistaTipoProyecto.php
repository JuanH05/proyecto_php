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

// Creamos una instancia del controlador genérico para la tabla tipo_proyecto
$tabla = "tipo_proyecto";
$control = new ControlEntidad($tabla);

// Variables iniciales
$mensaje = "";
$id = "";
$nombre = "";
$descripcion = "";

// --- CONSULTAR POR ID ---
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['idTipoProyecto'] ?? ''; // Toma el ID del campo oculto o visible

    if (!empty($id)) {
        $control = new ControlEntidad('tipo_proyecto');
        $resultado = $control->buscarPorId('id', $id);

        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $id = $datos['id'] ?? '';
            $nombre = $datos['nombre'] ?? '';
            $descripcion = $datos['descripcion'] ?? '';

            $mensaje = "Consulta exitosa. Registro encontrado.";
        } else {
            $mensaje = "No se encontró un registro con ese ID.";
        }
    } else {
        $mensaje = "Debe ingresar un ID para consultar.";
    }
}

// --- ELIMINAR POR GET ---
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);
    echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = 'vistaTipoProyecto.php';
          </script>";
}

// --- ACCIONES POST (crear, actualizar, eliminar) ---
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $tipoProyecto = new Entidad($datos);
            $control->guardar($tipoProyecto);
            $mensaje = "Tipo de proyecto registrado correctamente.";
            break;

        case 'actualizar':
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];

            if (!empty($_POST['idTipoProyecto'])) {
                $id = $_POST['idTipoProyecto'];
                $tipoProyecto = new Entidad($datos);
                $control->modificar('id', $id, $tipoProyecto);
                $mensaje = "Tipo de proyecto actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idTipoProyecto'] ?? null;
            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "Tipo de proyecto eliminado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// --- CONSULTA GENERAL PARA TABLA ---
$listaTipoProyecto = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Tipos de Proyecto</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO DE REGISTRO / CONSULTA / ACTUALIZACIÓN -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Tipo de Proyecto</div>
    <div class="card-body">
      <form action="vistaTipoProyecto.php" method="POST">

        <div class="mb-3">
          <label for="idTipoProyecto" class="form-label">ID del Proyecto:</label>
          <input type="text" class="form-control" id="idTipoProyecto" name="idTipoProyecto"
                 value="<?= htmlspecialchars($id) ?>">
        </div>

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre del Tipo de Proyecto:</label>
          <input type="text" class="form-control" id="nombre" name="nombre"
                 value="<?= htmlspecialchars($nombre) ?>" >
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($descripcion) ?></textarea>
        </div>

        <button type="submit" name="accion" value="crear" class="btn btn-success">Guardar</button>
        <button type="submit" name="accion" value="actualizar" class="btn btn-warning">Actualizar</button>
        <button type="reset" class="btn btn-secondary">Limpiar</button>
        <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
      </form>
    </div>
  </div>

  <!-- TABLA DE REGISTROS -->
  <div class="card shadow">
    <div class="card-header bg-dark text-white">Listado de Tipos de Proyecto</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaTipoProyecto)) {
            foreach ($listaTipoProyecto as $fila) {
                $datos = $fila->obtenerPropiedades();
                $id = $datos['id'] ?? '';
                $nombre = $datos['nombre'] ?? '';
                $descripcion = $datos['descripcion'] ?? '';

                echo "<tr>
                        <td>$id</td>
                        <td>$nombre</td>
                        <td>$descripcion</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                    onclick=\"editarTipoProyecto('$id', '$nombre', '$descripcion')\">
                                Editar
                            </button>

                            <form action='vistaTipoProyecto.php' method='POST' style='display:inline-block;'>
                                <input type='hidden' name='idTipoProyecto' value='$id'>
                                <button type='submit' name='accion' value='eliminar'
                                        class='btn btn-sm btn-danger'
                                        onclick='return confirm(\"¿Deseas eliminar este tipo de proyecto?\")'>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay tipos de proyecto registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT para llenar los campos al editar -->
<script>
function editarTipoProyecto(id, nombre, descripcion) {
    document.getElementById('idTipoProyecto').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
