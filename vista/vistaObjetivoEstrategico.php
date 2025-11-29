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

// Nombre de la tabla
$tabla = "objetivo_estrategico";
$control = new ControlEntidad($tabla);

// Variables iniciales
$mensaje = "";
$id = "";
$id_var = "";
$titulo = "";
$descripcion = "";

// CONSULTAR por ID
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $resultado = $control->buscarPorId('id', $id);

        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $id = $datos['id'];
            $id_var = $datos['id_var'];
            $titulo = $datos['titulo'];
            $descripcion = $datos['descripcion'];

            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('idObjetivo').value = '$id';
                    document.getElementById('id_var').value = '$id_var';
                    document.getElementById('titulo').value = '$titulo';
                    document.getElementById('descripcion').value = `$descripcion`;
                });
                $mensaje = 'Consulta exitosa. Registro encontrado.';
            </script>";
        } else {
            $mensaje = "No se encontró un registro con ese ID.";
        }
    }
}

// ELIMINAR por GET
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $control->borrar('id', $id);
        echo "<script>
                alert('Registro eliminado correctamente');
                window.location.href = 'vistaObjetivoEstrategico.php';
              </script>";
    }
}

// CREAR / ACTUALIZAR / ELIMINAR por POST
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'id_var' => $_POST['id_var'] ?? '',
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $obj = new Entidad($datos);
            $control->guardar($obj);
            $mensaje = "Objetivo estratégico registrado correctamente.";
            break;

        case 'actualizar':
            $id = $_POST['idObjetivo'] ?? null;
            if ($id) {
                $datos = [
                    'id_var' => $_POST['id_var'] ?? '',
                    'titulo' => $_POST['titulo'] ?? '',
                    'descripcion' => $_POST['descripcion'] ?? ''
                ];
                $obj = new Entidad($datos);
                $control->modificar('id', $id, $obj);
                $mensaje = "Objetivo estratégico actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idObjetivo'] ?? null;
            if ($id) {
                $control->borrar('id', $id);
                $mensaje = "Objetivo estratégico eliminado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// Listar todos los registros
$listaObjetivos = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Objetivos Estratégicos</h2>

  <!-- Mensaje de confirmación -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Objetivo Estratégico</div>
    <div class="card-body">
      <form action="vistaObjetivoEstrategico.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?? '' ?>" >
        </div>

        <input type="hidden" name="idObjetivo" id="idObjetivo" value="<?= $id ?? '' ?>">

        <div class="mb-3">
          <label for="id_var" class="form-label">ID Variable:</label>
          <input type="text" class="form-control" id="id_var" name="id_var" value="<?= $id_var ?? '' ?>">
        </div>

        <div class="mb-3">
          <label for="titulo" class="form-label">Título:</label>
          <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $titulo ?? '' ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $descripcion ?? '' ?></textarea>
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
    <div class="card-header bg-dark text-white">Listado de Objetivos Estratégicos</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>ID Variable</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaObjetivos)) {
            foreach ($listaObjetivos as $fila) {
                $datos = $fila->obtenerPropiedades();
                $id = $datos['id'] ?? '';
                $id_var = $datos['id_var'] ?? '';
                $titulo = $datos['titulo'] ?? '';
                $descripcion = $datos['descripcion'] ?? '';

                echo "<tr>
                        <td>$id</td>
                        <td>$id_var</td>
                        <td>$titulo</td>
                        <td>$descripcion</td>
                        <td class='text-center'>
                          <button class='btn btn-sm btn-primary' 
                                  onclick=\"editarObjetivo('$id', '$id_var', '$titulo', '$descripcion')\">
                            Editar
                          </button>
                          <form action='vistaObjetivoEstrategico.php' method='POST' style='display:inline-block;'>
                              <input type='hidden' name='idObjetivo' value='$id'>
                              <button type='submit' name='accion' value='eliminar' 
                                      class='btn btn-sm btn-danger'
                                      onclick='return confirm(\"¿Deseas eliminar este objetivo estratégico?\")'>
                                Eliminar
                              </button>
                          </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No hay objetivos registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT para llenar los campos al editar -->
<script>
function editarObjetivo(id, id_var, titulo, descripcion) {
    document.getElementById('idObjetivo').value = id;
    document.getElementById('id').value = id;
    document.getElementById('id_var').value = id_var;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
