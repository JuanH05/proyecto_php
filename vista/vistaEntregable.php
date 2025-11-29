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

// Controlador genérico para la tabla entregable
$tabla = "entregable";
$control = new ControlEntidad($tabla);

// Variables para mantener datos del formulario
$id = $codigo = $titulo = $descripcion = $fecha_inicio = $fecha_fin_prevista = $fecha_modificacion = $fecha_finalizacion = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $control->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $codigo = $datos['codigo'];
        $titulo = $datos['titulo'];
        $descripcion = $datos['descripcion'];
        $fecha_inicio = $datos['fecha_inicio'];
        $fecha_fin_prevista = $datos['fecha_fin_prevista'];
        $fecha_modificacion = $datos['fecha_modificacion'];
        $fecha_finalizacion = $datos['fecha_finalizacion'];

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
            // Validación de fechas
            if ($_POST['fecha_inicio'] > $_POST['fecha_fin_prevista']) {
                $mensaje = "⚠️ La fecha de inicio no puede ser posterior a la fecha fin prevista.";
                break;
            }

            $datos = [
                'codigo' => $_POST['codigo'] ?? '',
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'] ?? '',
                'fecha_modificacion' => $_POST['fecha_modificacion'] ?? '',
                'fecha_finalizacion' => $_POST['fecha_finalizacion'] ?? ''
            ];
            $entregable = new Entidad($datos);
            $control->guardar($entregable);
            $mensaje = "✅ Entregable registrado correctamente.";
            break;

        case 'actualizar':
            if ($_POST['fecha_inicio'] > $_POST['fecha_fin_prevista']) {
                $mensaje = "⚠️ La fecha de inicio no puede ser posterior a la fecha fin prevista.";
                break;
            }

            $datos = [
                'codigo' => $_POST['codigo'] ?? '',
                'titulo' => $_POST['titulo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'] ?? '',
                'fecha_modificacion' => $_POST['fecha_modificacion'] ?? '',
                'fecha_finalizacion' => $_POST['fecha_finalizacion'] ?? ''
            ];

            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $entregable = new Entidad($datos);
                $control->modificar('id', $id, $entregable);
                $mensaje = "✅ Entregable actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "🗑️ Entregable eliminado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaEntregable = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Entregables</h2>

  <!-- Mensaje -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Entregable</div>
    <div class="card-body">
      <form action="vistaEntregable.php" method="POST" onsubmit="return validarFechas();">

        <!-- Campo ID -->
        <div class="mb-3">
          <label for="id" class="form-label">ID del Entregable:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="codigo" class="form-label">Código:</label>
          <input type="text" class="form-control" id="codigo" name="codigo" value="<?= $codigo ?>">
        </div>

        <div class="mb-3">
          <label for="titulo" class="form-label">Título:</label>
          <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $titulo ?>">
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $descripcion ?></textarea>
        </div>

        <div class="mb-3">
          <label for="fecha_inicio" class="form-label">Fecha de Inicio:</label>
          <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?= $fecha_inicio ?>">
        </div>

        <div class="mb-3">
          <label for="fecha_fin_prevista" class="form-label">Fecha Fin Prevista:</label>
          <input type="date" class="form-control" id="fecha_fin_prevista" name="fecha_fin_prevista" value="<?= $fecha_fin_prevista ?>">
        </div>

        <div class="mb-3">
          <label for="fecha_modificacion" class="form-label">Fecha de Modificación:</label>
          <input type="date" class="form-control" id="fecha_modificacion" name="fecha_modificacion" value="<?= $fecha_modificacion ?>">
        </div>

        <div class="mb-3">
          <label for="fecha_finalizacion" class="form-label">Fecha de Finalización:</label>
          <input type="date" class="form-control" id="fecha_finalizacion" name="fecha_finalizacion" value="<?= $fecha_finalizacion ?>">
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
    <div class="card-header bg-dark text-white">Listado de Entregables</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Inicio</th>
            <th>Fin Prevista</th>
            <th>Modificación</th>
            <th>Finalización</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaEntregable)) {
            foreach ($listaEntregable as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['codigo']}</td>
                        <td>{$datos['titulo']}</td>
                        <td>{$datos['descripcion']}</td>
                        <td>{$datos['fecha_inicio']}</td>
                        <td>{$datos['fecha_fin_prevista']}</td>
                        <td>{$datos['fecha_modificacion']}</td>
                        <td>{$datos['fecha_finalizacion']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                    onclick=\"editarEntregable('{$datos['id']}', '{$datos['codigo']}', '{$datos['titulo']}', '{$datos['descripcion']}', '{$datos['fecha_inicio']}', '{$datos['fecha_fin_prevista']}', '{$datos['fecha_modificacion']}', '{$datos['fecha_finalizacion']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No hay entregables registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
function editarEntregable(id, codigo, titulo, descripcion, fi, ffp, fm, ff) {
    document.getElementById('id').value = id;
    document.getElementById('codigo').value = codigo;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
    document.getElementById('fecha_inicio').value = fi;
    document.getElementById('fecha_fin_prevista').value = ffp;
    document.getElementById('fecha_modificacion').value = fm;
    document.getElementById('fecha_finalizacion').value = ff;
}

// Validación de fechas
function validarFechas() {
    let inicio = document.getElementById("fecha_inicio").value;
    let fin = document.getElementById("fecha_fin_prevista").value;

    if (inicio && fin && inicio > fin) {
        alert("⚠️ La fecha de inicio no puede ser posterior a la fecha fin prevista.");
        return false;
    }
    return true;
}
</script>

<?php include "../vista/basePie.html"; ?>
