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

// Creamos una instancia del controlador genérico para la tabla variable_estrategica
$tabla = "variable_estrategica"; 
$control = new ControlEntidad($tabla);

// Variables para almacenar datos
$id = "";
$titulo = "";
$descripcion = "";
$mensaje = "";

// CONSULTAR por ID
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['idVariableEstrategica'] ?? null;
    if ($id) {
        $resultado = $control->buscarPorId('id', $id);
        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $id = $datos['id'];
            $titulo = $datos['titulo'];
            $descripcion = $datos['descripcion'];
            $mensaje = "Consulta exitosa. Registro encontrado.";
        } else {
            $mensaje = "No se encontró un registro con ese ID.";
        }
    }
}

// ELIMINAR (GET)
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);
    echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = 'vistaVariableEstrategica.php';
          </script>";
}

// CREAR / ACTUALIZAR / ELIMINAR (POST)
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            $variable = new Entidad($datos);
            $control->guardar($variable);
            $mensaje = "Variable estratégica registrada correctamente.";
            break;

        case 'actualizar':
            $id = $_POST['idVariableEstrategica'] ?? null;
            if ($id) {
                $datos = [
                    'titulo' => $_POST['titulo'] ?? '',
                    'descripcion' => $_POST['descripcion'] ?? ''
                ];
                $variable = new Entidad($datos);
                $control->modificar('id', $id, $variable);
                $mensaje = "Variable estratégica actualizada correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idVariableEstrategica'] ?? null;
            if ($id) {
                $control->borrar('id', $id);
                $mensaje = "Variable estratégica eliminada correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// Listar todos los registros
$listaVariables = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Variables Estratégicas</h2>

  <!-- Mensaje de confirmación -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Variable Estratégica</div>
    <div class="card-body">
      <form action="vistaVariableEstrategica.php" method="POST">

        <!-- Campo para el ID -->
        <div class="mb-3">
          <label for="idVariableEstrategica" class="form-label">ID Variable Estratégica:</label>
          <input type="text" class="form-control" id="idVariableEstrategica" name="idVariableEstrategica"
                 value="<?= $id ?>">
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
        <button type="reset" class="btn btn-secondary">Limpiar</button>
        <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
      </form>
    </div>
  </div>

  <!-- TABLA DE REGISTROS -->
  <div class="card shadow">
    <div class="card-header bg-dark text-white">Listado de Variables Estratégicas</div>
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
        if (!empty($listaVariables)) {
            foreach ($listaVariables as $fila) {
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
                                    onclick=\"editarVariableEstrategica('$id', '$titulo', '$descripcion')\">
                                Editar
                            </button>

                            <form action='vistaVariableEstrategica.php' method='POST' style='display:inline-block;'>
                                <input type='hidden' name='idVariableEstrategica' value='$id'>
                                <button type='submit' name='accion' value='eliminar' 
                                        class='btn btn-sm btn-danger'
                                        onclick='return confirm(\"¿Deseas eliminar esta variable estratégica?\")'>
                                    Eliminar
                                </button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center'>No hay variables estratégicas registradas.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT para llenar los campos al editar -->
<script>
function editarVariableEstrategica(id, titulo, descripcion) {
    document.getElementById('idVariableEstrategica').value = id;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
}
</script>

<?php include "../vista/basePie.html"; ?>
