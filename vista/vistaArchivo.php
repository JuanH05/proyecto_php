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
$controlArchivo = new ControlEntidad("archivo");
$controlUsuario = new ControlEntidad("usuario"); // Para el select de usuarios

// Variables
$id = $id_usuario = $ruta = $nombre = $tipo = $fecha = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlArchivo->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_usuario = $datos['id_usuario'];
        $ruta = $datos['ruta'];
        $nombre = $datos['nombre'];
        $tipo = $datos['tipo'];
        $fecha = $datos['fecha'];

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
                'id_usuario' => $_POST['id_usuario'],
                'ruta' => $_POST['ruta'],
                'nombre' => $_POST['nombre'],
                'tipo' => $_POST['tipo'],
                'fecha' => $_POST['fecha']
            ];
            $archivo = new Entidad($datos);
            $controlArchivo->guardar($archivo);
            $mensaje = "✅ Archivo registrado correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'id_usuario' => $_POST['id_usuario'],
                    'ruta' => $_POST['ruta'],
                    'nombre' => $_POST['nombre'],
                    'tipo' => $_POST['tipo'],
                    'fecha' => $_POST['fecha']
                ];
                $archivo = new Entidad($datos);
                $controlArchivo->modificar('id', $id, $archivo);
                $mensaje = "✅ Archivo actualizado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlArchivo->borrar('id', $id);
                $mensaje = "🗑️ Archivo eliminado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaArchivos = $controlArchivo->listar();
$listaUsuarios = $controlUsuario->listar(); // Para llenar el select
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Archivos</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Archivo</div>
    <div class="card-body">
      <form action="vistaArchivo.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_usuario" class="form-label">Usuario:</label>
          <select class="form-select" id="id_usuario" name="id_usuario" required>
            <option value="">Seleccione un usuario</option>
            <?php
              foreach ($listaUsuarios as $usuario) {
                  $datosUsu = $usuario->obtenerPropiedades();
                  $selected = ($id_usuario == $datosUsu['id']) ? 'selected' : '';
                  echo "<option value='{$datosUsu['id']}' $selected>{$datosUsu['nombre']} ({$datosUsu['email']})</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="ruta" class="form-label">Ruta del Archivo:</label>
          <input type="text" class="form-control" id="ruta" name="ruta" value="<?= $ruta ?>">
        </div>

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre del Archivo:</label>
          <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $nombre ?>">
        </div>

        <div class="mb-3">
          <label for="tipo" class="form-label">Tipo de Archivo:</label>
          <input type="text" class="form-control" id="tipo" name="tipo" value="<?= $tipo ?>">
        </div>

        <div class="mb-3">
          <label for="fecha" class="form-label">Fecha:</label>
          <input type="date" class="form-control" id="fecha" name="fecha" value="<?= $fecha ?>">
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
    <div class="card-header bg-dark text-white">Listado de Archivos</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Ruta</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaArchivos)) {
            foreach ($listaArchivos as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['id_usuario']}</td>
                        <td>{$datos['ruta']}</td>
                        <td>{$datos['nombre']}</td>
                        <td>{$datos['tipo']}</td>
                        <td>{$datos['fecha']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarArchivo('{$datos['id']}', '{$datos['id_usuario']}', '{$datos['ruta']}', '{$datos['nombre']}', '{$datos['tipo']}', '{$datos['fecha']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No hay archivos registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarArchivo(id, id_usuario, ruta, nombre, tipo, fecha) {
    document.getElementById('id').value = id;
    document.getElementById('id_usuario').value = id_usuario;
    document.getElementById('ruta').value = ruta;
    document.getElementById('nombre').value = nombre;
    document.getElementById('tipo').value = tipo;
    document.getElementById('fecha').value = fecha;
}
</script>

<?php include "../vista/basePie.html"; ?>
