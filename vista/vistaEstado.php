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

// Creamos una instancia del controlador genérico para la tabla estado
$tabla = "estado"; 
$control = new ControlEntidad($tabla);

// Variables iniciales
$mensaje = "";
$id = "";
$nombre = "";
$descripcion = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['idEstado'];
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
}

// ---- ELIMINAR (desde GET) ----
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);
    echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = 'vistaEstado.php';
          </script>";
}

// ---- CREAR, ACTUALIZAR, ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $estado = new Entidad($datos);
            $control->guardar($estado);
            $mensaje = "Estado registrado correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['idEstado'])) {
                $id = $_POST['idEstado'];
                $datos = [
                    'nombre' => $_POST['nombre'] ?? '',
                    'descripcion' => $_POST['descripcion'] ?? ''
                ];
                $estado = new Entidad($datos);
                $control->modificar('id', $id, $estado);
                $mensaje = "Estado actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idEstado'] ?? null;
            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "Estado eliminado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaEstado = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Estados</h2>

  <!-- Mensaje -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Estado</div>
    <div class="card-body">
      <form action="vistaEstado.php" method="POST">

        <div class="mb-3">
          <label for="idEstado" class="form-label">ID del Estado:</label>
          <input type="text" class="form-control" id="idEstado" name="idEstado" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre del Estado:</label>
          <input type="text" class="form-control" id="nombre" name="nombre" 
                 value="<?= $nombre ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $descripcion ?></textarea>
        </div>

        <button type="submit" name="accion" value="crear" class="btn btn-success">Guardar</button>
        <button type="submit" name="accion" value="actualizar" class="btn btn-warning">Actualizar</button>
        <button type="reset" class="btn btn-secondary">Limpiar</button>
        <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
      </form>
    </div>
  </div>

  <!-- TABLA -->
  <div class="card shadow">
    <div class="card-header bg-dark text-white">Listado de Estados</div>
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
        if (!empty($listaEstado)) {
            foreach ($listaEstado as $fila) {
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
                                    onclick=\"editarEstado('$id', '$nombre', '$descripcion')\">
                                Editar
                            </button>

                            <form action='vistaEstado.php' method='POST' style='display:inline-block;'>
                                <input type='hidden' name='idEstado' value='$id'>
                                <button type='submit' name='accion' value='eliminar'
                                        class='btn btn-sm btn-danger'
                                        onclick='return confirm(\"¿Deseas eliminar este estado?\")'>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay estados registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
function editarEstado(id, nombre, descripcion) {
    document.getElementById('idEstado').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
