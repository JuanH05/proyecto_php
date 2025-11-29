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

// Creamos una instancia del controlador genérico para la tabla tipo_producto
$tabla = "tipo_producto";
$control = new ControlEntidad($tabla);

// Variables iniciales
$mensaje = "";
$idTipoProducto = "";
$nombre = "";
$descripcion = "";

// CONSULTAR por ID
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['idTipoProducto'] ?? '';

    if (!empty($id)) {
        $resultado = $control->buscarPorId('id', $id);

        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $idTipoProducto = $datos['id'] ?? '';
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

// ELIMINAR por GET (desde la tabla)
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);

    echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = 'vistaTipoProducto.php';
          </script>";
}

// CRUD principal
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $tipoProducto = new Entidad($datos);
            $control->guardar($tipoProducto);
            $mensaje = "Tipo de producto registrado correctamente.";
            break;

        case 'actualizar':
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];

            if (!empty($_POST['idTipoProducto'])) {
                $id = $_POST['idTipoProducto'];
                $tipoProducto = new Entidad($datos);
                $control->modificar('id', $id, $tipoProducto);
                $mensaje = "Tipo de producto actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idTipoProducto'] ?? null;

            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "Tipo de producto eliminado correctamente.";
            } else {
                $mensaje = "Error: no se pudo eliminar el registro, falta el ID.";
            }
            break;
    }
}

// Consultamos todos los registros para la tabla
$listaTipoProducto = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Tipos de Producto</h2>

  <!-- Mensaje de confirmación -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO DE REGISTRO / ACTUALIZACIÓN -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Tipo de Producto</div>
    <div class="card-body">
      <form action="vistaTipoProducto.php" method="POST">

        <!-- Campo para ID -->
        <div class="mb-3">
          <label for="idTipoProducto" class="form-label">ID del Producto:</label>
          <input type="text" class="form-control" id="idTipoProducto" name="idTipoProducto" 
                 value="<?php echo $idTipoProducto; ?>" placeholder="Ingrese el ID para consultar o actualizar">
        </div>

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre del Producto:</label>
          <input type="text" class="form-control" id="nombre" name="nombre" 
                 value="<?php echo $nombre; ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo $descripcion; ?></textarea>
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
    <div class="card-header bg-dark text-white">Listado de Tipos de Producto</div>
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
        if (!empty($listaTipoProducto)) {
            foreach ($listaTipoProducto as $fila) {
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
                                    onclick=\"editarTipoProducto('$id', '$nombre', '$descripcion')\">
                                Editar
                            </button>

                            <form action='vistaTipoProducto.php' method='POST' style='display:inline-block;'>
                                <input type='hidden' name='idTipoProducto' value='$id'>
                                <button type='submit' name='accion' value='eliminar' 
                                        class='btn btn-sm btn-danger'
                                        onclick='return confirm(\"¿Deseas eliminar este tipo de producto?\")'>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay tipos de producto registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT para llenar los campos al editar -->
<script>
function editarTipoProducto(id, nombre, descripcion) {
    document.getElementById('idTipoProducto').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
