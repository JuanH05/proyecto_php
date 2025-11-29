<?php
// Iniciamos sesión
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
$controlProyecto = new ControlEntidad("proyecto");
$controlTipoProyecto = new ControlEntidad("tipo_proyecto");
$controlTipoResponsable = new ControlEntidad("tipo_responsable");

// Variables iniciales
//para que no lance error de variable no definida
$id = $id_proyecto_padre = $id_responsable = $id_tipo_proyecto = $codigo = $titulo = $descripcion = $fecha_inicio = $fecha_fin_prevista = $fecha_modificacion = $fecha_finalizacion = $ruta_logo = "";
$mensaje = "";

// ---- CONSULTAR POR ID ---- 
// 
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlProyecto->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_proyecto_padre = $datos['id_proyecto_padre'];
        $id_responsable = $datos['id_responsable'];
        $id_tipo_proyecto = $datos['id_tipo_proyecto'];
        $codigo = $datos['codigo'];
        $titulo = $datos['titulo'];
        $descripcion = $datos['descripcion'];
        $fecha_inicio = $datos['fecha_inicio'];
        $fecha_fin_prevista = $datos['fecha_fin_prevista'];
        $fecha_modificacion = $datos['fecha_modificacion'];
        $fecha_finalizacion = $datos['fecha_finalizacion'];
        $ruta_logo = $datos['ruta_logo'];

        $mensaje = "✅ Consulta exitosa. Proyecto encontrado.";
    } else {
        $mensaje = "⚠️ No se encontró un proyecto con ese ID.";
    }
}

// ---- CRUD: CREAR / ACTUALIZAR / ELIMINAR ----

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            if (empty($_POST['id_proyecto_padre'])) $_POST['id_proyecto_padre'] = null;

            $datos = [
                'id_proyecto_padre' => $_POST['id_proyecto_padre'],
                'id_responsable' => $_POST['id_responsable'],
                'id_tipo_proyecto' => $_POST['id_tipo_proyecto'],
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'fecha_modificacion' => $_POST['fecha_modificacion'],
                'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                'ruta_logo' => $_POST['ruta_logo']
            ];

            $proyecto = new Entidad($datos);
            $controlProyecto->guardar($proyecto);
            $mensaje = "✅ Proyecto creado correctamente.";
            break;

        case 'actualizar':
            if (empty($_POST['id_proyecto_padre'])) $_POST['id_proyecto_padre'] = null;

            $datos = [
                'id_proyecto_padre' => $_POST['id_proyecto_padre'],
                'id_responsable' => $_POST['id_responsable'],
                'id_tipo_proyecto' => $_POST['id_tipo_proyecto'],
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'fecha_modificacion' => $_POST['fecha_modificacion'],
                'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                'ruta_logo' => $_POST['ruta_logo']
            ];

            if (!empty($_POST['id'])) {
                $id = $_POST['id'];
                $proyecto = new Entidad($datos);
                $controlProyecto->modificar('id', $id, $proyecto);
                $mensaje = "✅ Proyecto actualizado correctamente.";
            } else {
                $mensaje = "⚠️ Debe ingresar un ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlProyecto->borrar('id', $id);
                $mensaje = "🗑️ Proyecto eliminado correctamente.";
            } else {
                $mensaje = "⚠️ Debe ingresar un ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR TODOS ----
$listaProyecto = $controlProyecto->listar();
$listaTiposProyecto = $controlTipoProyecto->listar();
$listaResponsables = $controlTipoResponsable->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Proyectos</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Proyecto</div>
    <div class="card-body">
      <form action="vistaProyecto.php" method="POST">

        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <!-- Campo agregado: Proyecto Padre -->
        <div class="mb-3">
          <label for="id_proyecto_padre" class="form-label">Proyecto Padre:</label>
          <select class="form-select" id="id_proyecto_padre" name="id_proyecto_padre">
            <option value="">Seleccione proyecto padre</option>
            <?php
              foreach ($listaProyecto as $p) {
                  $datosP = $p->obtenerPropiedades();
                  $selected = ($id_proyecto_padre == $datosP['id']) ? 'selected' : '';
                  echo "<option value='{$datosP['id']}' $selected>{$datosP['titulo']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_tipo_proyecto" class="form-label">Tipo de Proyecto:</label>
          <select class="form-select" id="id_tipo_proyecto" name="id_tipo_proyecto">
            <option value="">Seleccione tipo</option>
            <?php
              foreach ($listaTiposProyecto as $tp) {
                  $datosTp = $tp->obtenerPropiedades();
                  $selected = ($id_tipo_proyecto == $datosTp['id']) ? 'selected' : '';
                  echo "<option value='{$datosTp['id']}' $selected>{$datosTp['nombre']}</option>";
              }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_responsable" class="form-label">Responsable:</label>
          <select class="form-select" id="id_responsable" name="id_responsable">
            <option value="">Seleccione responsable</option>
            <?php
              foreach ($listaResponsables as $resp) {
                  $datosR = $resp->obtenerPropiedades();
                  $selected = ($id_responsable == $datosR['id']) ? 'selected' : '';
                  echo "<option value='{$datosR['id']}' $selected>{$datosR['titulo']}</option>";
              }
            ?>
          </select>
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

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="fecha_inicio" class="form-label">Fecha Inicio:</label>
            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?= $fecha_inicio ?>">
          </div>

          <div class="col-md-6 mb-3">
            <label for="fecha_fin_prevista" class="form-label">Fecha Fin Prevista:</label>
            <input type="date" class="form-control" id="fecha_fin_prevista" name="fecha_fin_prevista" value="<?= $fecha_fin_prevista ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="fecha_modificacion" class="form-label">Fecha Modificación:</label>
            <input type="date" class="form-control" id="fecha_modificacion" name="fecha_modificacion" value="<?= $fecha_modificacion ?>">
          </div>

          <div class="col-md-6 mb-3">
            <label for="fecha_finalizacion" class="form-label">Fecha Finalización:</label>
            <input type="date" class="form-control" id="fecha_finalizacion" name="fecha_finalizacion" value="<?= $fecha_finalizacion ?>">
          </div>
        </div>

        <div class="mb-3">
          <label for="ruta_logo" class="form-label">Ruta del Logo:</label>
          <input type="text" class="form-control" id="ruta_logo" name="ruta_logo" value="<?= $ruta_logo ?>">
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
    <div class="card-header bg-dark text-white">Listado de Proyectos</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Tipo Proyecto</th>
            <th>Responsable</th>
            <th>Inicio</th>
            <th>Fin Prevista</th>
            <th>Finalización</th>
            <th>Logo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaProyecto)) {
            foreach ($listaProyecto as $fila) {
                $datos = $fila->obtenerPropiedades();
                echo "<tr>
                        <td>{$datos['id']}</td>
                        <td>{$datos['codigo']}</td>
                        <td>{$datos['titulo']}</td>
                        <td>{$datos['descripcion']}</td>
                        <td>{$datos['id_tipo_proyecto']}</td>
                        <td>{$datos['id_responsable']}</td>
                        <td>{$datos['fecha_inicio']}</td>
                        <td>{$datos['fecha_fin_prevista']}</td>
                        <td>{$datos['fecha_finalizacion']}</td>
                        <td>{$datos['ruta_logo']}</td>
                        <td class='text-center'>
                            <button class='btn btn-sm btn-primary'
                                onclick=\"editarProyecto('{$datos['id']}', '{$datos['id_proyecto_padre']}', '{$datos['id_responsable']}', '{$datos['id_tipo_proyecto']}', '{$datos['codigo']}', '{$datos['titulo']}', '{$datos['descripcion']}', '{$datos['fecha_inicio']}', '{$datos['fecha_fin_prevista']}', '{$datos['fecha_modificacion']}', '{$datos['fecha_finalizacion']}', '{$datos['ruta_logo']}')\">
                                Editar
                            </button>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='11' class='text-center'>No hay proyectos registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarProyecto(id, id_proyecto_padre, id_responsable, id_tipo_proyecto, codigo, titulo, descripcion, fi, ffp, fm, ff, logo) {
    document.getElementById('id').value = id;
    document.getElementById('id_proyecto_padre').value = id_proyecto_padre;
    document.getElementById('id_responsable').value = id_responsable;
    document.getElementById('id_tipo_proyecto').value = id_tipo_proyecto;
    document.getElementById('codigo').value = codigo;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descripcion').value = descripcion;
    document.getElementById('fecha_inicio').value = fi;
    document.getElementById('fecha_fin_prevista').value = ffp;
    document.getElementById('fecha_modificacion').value = fm;
    document.getElementById('fecha_finalizacion').value = ff;
    document.getElementById('ruta_logo').value = logo;
}
</script>

<?php include "../vista/basePie.html"; ?>
