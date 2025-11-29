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
$controlMeta = new ControlEntidad("meta_estrategica");
$controlObjetivo = new ControlEntidad("objetivo_estrategico"); // Para el select de objetivos

// Variables
$id = $id_obj = $titulo = $descripcion = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlMeta->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();
        $id = $datos['id'];
        $id_obj = $datos['id_obj'];
        $titulo = $datos['titulo'];
        $descripcion = $datos['descripcion'];
        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mesaje = "No se encontró una meta con ese ID.";
    }
}

// ---- CREAR, ACTUALIZAR, ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'id_obj' => $_POST['id_obj'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion']
            ];
            $meta = new Entidad($datos);
            $controlMeta->guardar($meta);
            $mensaje = "✅ Meta registrada correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $datos = [
                    'id_obj' => $_POST['id_obj'],
                    'titulo' => $_POST['titulo'],
                    'descripcion' => $_POST['descripcion']
                ];
                $meta = new Entidad($datos);
                $controlMeta->modificar('id', $id, $meta);
                $mensaje = "✅ Meta actualizada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlMeta->borrar('id', $id);
                $mensaje = "🗑️ Meta eliminada correctamente.";
            } else {
                $mensaje = "⚠️ Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaMetas = $controlMeta->listar();
$listaObjetivos = $controlObjetivo->listar(); // Para el select
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Metas Estratégicas</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Meta Estratégica</div>
    <div class="card-body">
      <form action="vistaMetaEstrategica.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_obj" class="form-label">Objetivo Estratégico:</label>
          <select class="form-select" id="id_obj" name="id_obj" required>
            <option value="">Seleccione un objetivo</option>
            <?php
              foreach ($listaObjetivos as $obj) {
                  $datosObj = $obj->obtenerPropiedades();
                  $selected = ($id_obj == $datosObj['id']) ? 'selected' : '';
                  echo "<option value='{$datosObj['id']}' $selected>{$datosObj['titulo']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="titulo" class="form-label">Título:</label>
          <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $titulo ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $descripcion ?></textarea>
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
    <div class="card-header bg-dark text-white">Listado de Metas Estratégicas</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Objetivo Estratégico</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaMetas)) {
            foreach ($listaMetas as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['id_obj']}</td>
                        <td>{$datos['titulo']}</td>
                        <td>{$datos['descripcion']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarMeta('{$datos['id']}', '{$datos['id_obj']}', '{$datos['titulo']}', '{$datos['descripcion']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No hay metas registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarMeta(id, id_obj, titulo, descripcion) {
    document.getElementById('id').value = id;
    document.getElementById('id_obj').value = id_obj;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>



