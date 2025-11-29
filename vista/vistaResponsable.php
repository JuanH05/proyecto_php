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
$controlResponsable = new ControlEntidad("responsable");
$controlTipoResponsable = new ControlEntidad("tipo_responsable");
$controlUsuario = new ControlEntidad("usuario");

// Variables
$id = $id_tipo_responsable = $id_usuario = $nombre = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlResponsable->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_tipo_responsable = $datos['id_tipo_responsable'];
        $id_usuario = $datos['id_usuario'];
        $nombre = $datos['nombre'];

        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mesaje = "No se encontró un responsable con ese ID.";
    }
}

// ---- CREAR, ACTUALIZAR, ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'id_tipo_responsable' => $_POST['id_tipo_responsable'],
                'id_usuario' => $_POST['id_usuario'],
                'nombre' => $_POST['nombre']
            ];
            $responsable = new Entidad($datos);
            $controlResponsable->guardar($responsable);
            $mensaje = "✅ Responsable registrado correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'id_tipo_responsable' => $_POST['id_tipo_responsable'],
                    'id_usuario' => $_POST['id_usuario'],
                    'nombre' => $_POST['nombre']
                ];
                $responsable = new Entidad($datos);
                $controlResponsable->modificar('id', $id, $responsable);
                $mensaje = "✅ Responsable actualizado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlResponsable->borrar('id', $id);
                $mensaje = "🗑️ Responsable eliminado correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR ----
$listaResponsables = $controlResponsable->listar();
$listaTipos = $controlTipoResponsable->listar();
$listaUsuarios = $controlUsuario->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Responsables</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Responsable</div>
    <div class="card-body">
      <form action="vistaResponsable.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_tipo_responsable" class="form-label">Tipo de Responsable:</label>
          <select class="form-select" id="id_tipo_responsable" name="id_tipo_responsable" required>
            <option value="">Seleccione un tipo</option>
            <?php
              foreach ($listaTipos as $tipo) {
                  $datosTipo = $tipo->obtenerPropiedades();
                  $selected = ($id_tipo_responsable == $datosTipo['id']) ? 'selected' : '';
                  echo "<option value='{$datosTipo['id']}' $selected>{$datosTipo['titulo']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_usuario" class="form-label">Usuario:</label>
          <select class="form-select" id="id_usuario" name="id_usuario" required>
            <option value="">Seleccione un usuario</option>
            <?php
              foreach ($listaUsuarios as $usuario) {
                  $datosUsu = $usuario->obtenerPropiedades();
                  $selected = ($id_usuario == $datosUsu['id']) ? 'selected' : '';
                  echo "<option value='{$datosUsu['id']}' $selected>{$datosUsu['nombre']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre del Responsable:</label>
          <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $nombre ?>">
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
    <div class="card-header bg-dark text-white">Listado de Responsables</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Tipo Responsable</th>
            <th>Usuario</th>
            <th>Nombre</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaResponsables)) {
            foreach ($listaResponsables as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['id_tipo_responsable']}</td>
                        <td>{$datos['id_usuario']}</td>
                        <td>{$datos['nombre']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarResponsable('{$datos['id']}', '{$datos['id_tipo_responsable']}', '{$datos['id_usuario']}', '{$datos['nombre']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No hay responsables registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarResponsable(id, id_tipo_responsable, id_usuario, nombre) {
    document.getElementById('id').value = id;
    document.getElementById('id_tipo_responsable').value = id_tipo_responsable;
    document.getElementById('id_usuario').value = id_usuario;
    document.getElementById('nombre').value = nombre;
}
</script>

<?php include "../vista/basePie.html"; ?>
