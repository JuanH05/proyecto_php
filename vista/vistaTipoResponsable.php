<?php
// Iniciamos sesión para validar que el usuario esté logueado
session_start();
if($_SESSION['email'] == null) header('Location: ../index.php');

// Incluimos las partes comunes del diseño
include "../vista/base_ini_head.html";
include "../vista/base_ini_body.html";

// Incluimos las clases necesarias
include '../controlador/configBd.php';
include '../controlador/ControlConexionPdo.php';
include '../controlador/ControlEntidad.php';
include '../modelo/Entidad.php';

// Creamos una instancia del controlador genérico para la tabla tipo_responsable
$tabla = "tipo_responsable";
$control = new ControlEntidad($tabla);

// Variable para mensajes
$mensaje = "";

// Variables iniciales vacías para llenar los campos del formulario
$idTipo = "";
$titulo = "";
$descripcion = "";
$resultado = null; // ✅ Evita el warning

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        $resultado = $control->buscarPorId('id', $id);

        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $idTipo = $datos['id'] ?? '';
            $titulo = $datos['titulo'] ?? '';
            $descripcion = $datos['descripcion'] ?? '';

            echo "
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('idTipoResponsable').value = '$idTipo';
                    document.getElementById('id').value = '$idTipo';
                    document.getElementById('titulo').value = '$titulo';
                    document.getElementById('descripcion').value = '$descripcion';
                    $mensaje = 'Consulta exitosa. Registro encontrado.';
                });
            </script>";
        } else {
            $mensaje = "No se encontró un registro con ese ID.";
        }
    } else {
        $mensaje = "Debe ingresar un ID para consultar.";
    }
}


// ELIMINAR (por GET)
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);

    echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = 'vistaTipoResponsable.php';
          </script>";
}

// ACCIONES (crear, actualizar, eliminar)
if (isset($_POST['accion']) && $_POST['accion'] != 'consultar') {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $tipoResponsable = new Entidad($datos);
            $control->guardar($tipoResponsable);
            $mensaje = "Tipo de responsable registrado correctamente.";
            break;

        case 'actualizar':
            $datos = [
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];

            if (!empty($_POST['idTipoResponsable'])) {
                $id = $_POST['idTipoResponsable'];
                $tipoResponsable = new Entidad($datos);
                $control->modificar('id', $id, $tipoResponsable);
                $mensaje = "Tipo de responsable actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idTipoResponsable'] ?? null;
            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "Tipo de responsable eliminado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// Consultamos todos los registros
$listaTipoResponsable = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Tipos de Responsable</h2>

  <!-- Mensaje de confirmación -->
  <?php if($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Tipo de Responsable</div>
    <div class="card-body">
        <form action="vistaTipoResponsable.php" method="POST">
            <div class="mb-3">
                <label for="id" class="form-label">Buscar por ID:</label>
                <input type="text" class="form-control" id="id" name="id" 
                       placeholder="Ingrese el ID para consultar"
                       value="<?= htmlspecialchars($idTipo) ?>">
            </div>

            <div class="mb-3">
                <label for="titulo" class="form-label">Buscar por Título:</label>
                <input type="text" class="form-control" id="titulo" name="titulo"
                       placeholder="Ingrese el título o parte del título"
                       value="<?= htmlspecialchars($titulo) ?>">
            </div>

            <input type="hidden" name="idTipoResponsable" id="idTipoResponsable" value="<?= htmlspecialchars($idTipo) ?>">

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($descripcion) ?></textarea>
            </div>

            <button type="submit" name="accion" value="crear" class="btn btn-success">Guardar</button>
            <button type="submit" name="accion" value="actualizar" class="btn btn-warning">Actualizar</button>
            <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
            <button type="reset" class="btn btn-secondary">Limpiar</button>
        </form>
    </div>
  </div>

  <!-- TABLA -->
  <div class="card shadow">
    <div class="card-header bg-dark text-white">Listado de Tipos de Responsable</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaTipoResponsable)) {
            foreach ($listaTipoResponsable as $fila) {
                $datos = $fila->obtenerPropiedades();
                $id = $datos['id'] ?? '';
                $titulo = $datos['titulo'] ?? '';
                $descripcion = $datos['descripcion'] ?? '';

                echo "<tr>
                        <td>$id</td>
                        <td>$titulo</td>
                        <td>$descripcion</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary' 
                                    onclick=\"editarTipoResponsable('$id', '$titulo', '$descripcion')\">
                                Editar
                            </button>

                            <form action='vistaTipoResponsable.php' method='POST' style='display:inline-block;'>
                                <input type='hidden' name='idTipoResponsable' value='$id'>
                                <button type='submit' name='accion' value='eliminar' 
                                        class='btn btn-sm btn-danger'
                                        onclick='return confirm(\"¿Deseas eliminar este tipo de responsable?\")'>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay tipos de responsable registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
function editarTipoResponsable(id, titulo, descripcion) {
    document.getElementById('idTipoResponsable').value = id;
    document.getElementById('id').value = id;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
