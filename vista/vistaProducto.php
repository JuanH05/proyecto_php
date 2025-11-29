<?php
session_start();
if ($_SESSION['email'] == null) header('Location: ../index.php');

// Incluimos las partes del diseño
include "../vista/base_ini_head.html";
include "../vista/base_ini_body.html";

// Clases y controladores
include '../controlador/configBd.php';
include '../controlador/ControlConexionPdo.php';
include '../controlador/ControlEntidad.php';
include '../modelo/Entidad.php';

// Controladores
$controlProducto = new ControlEntidad("producto");
$controlTipoProducto = new ControlEntidad("tipo_producto"); // Para el select

// Variables
$id = $id_tipo_producto = $codigo = $titulo = $descripcion = $fecha_inicio = $fecha_fin_prevista = $fecha_modificacion = $fecha_finalizacion = $ruta_logo = "";
$mensaje = "";

// ---- CONSULTAR POR ID ----
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['id'];
    $resultado = $controlProducto->buscarPorId('id', $id);

    if ($resultado) {
        $datos = $resultado->obtenerPropiedades();

        $id = $datos['id'];
        $id_tipo_producto = $datos['id_tipo_producto'];
        $codigo = $datos['codigo'];
        $titulo = $datos['titulo'];
        $descripcion = $datos['descripcion'];
        $fecha_inicio = $datos['fecha_inicio'];
        $fecha_fin_prevista = $datos['fecha_fin_prevista'];
        $fecha_modificacion = $datos['fecha_modificacion'];
        $fecha_finalizacion = $datos['fecha_finalizacion'];
        $ruta_logo = $datos['ruta_logo'];

        $mensaje = "Consulta exitosa. Registro encontrado.";
    } else {
        $mensaje = "No se encontró un registro con ese ID.";
    }
}

// ---- CREAR / ACTUALIZAR / ELIMINAR ----
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'id_tipo_producto' => $_POST['id_tipo_producto'],
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'fecha_modificacion' => $_POST['fecha_modificacion'],
                'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                'ruta_logo' => $_POST['ruta_logo']
            ];
            $producto = new Entidad($datos);
            $controlProducto->guardar($producto);
            $mensaje = "✅ Producto registrado correctamente.";
            break;

        case 'actualizar':
            if (!empty($_POST['id'])) {
                $datos = [
                    'id_tipo_producto' => $_POST['id_tipo_producto'],
                    'codigo' => $_POST['codigo'],
                    'titulo' => $_POST['titulo'],
                    'descripcion' => $_POST['descripcion'],
                    'fecha_inicio' => $_POST['fecha_inicio'],
                    'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                    'fecha_modificacion' => $_POST['fecha_modificacion'],
                    'fecha_finalizacion' => $_POST['fecha_finalizacion'],
                    'ruta_logo' => $_POST['ruta_logo']
                ];
                $id = $_POST['id'];
                $producto = new Entidad($datos);
                $controlProducto->modificar('id', $id, $producto);
                $mensaje = "✅ Producto actualizado correctamente.";
            } else {
                $mensaje = "⚠️ Debe ingresar un ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if (!empty($id)) {
                $controlProducto->borrar('id', $id);
                $mensaje = "🗑️ Producto eliminado correctamente.";
            } else {
                $mensaje = "⚠️ Debe ingresar un ID para eliminar.";
            }
            break;
    }
}

// ---- LISTAR ----
$listaProductos = $controlProducto->listar();
$listaTipoProducto = $controlTipoProducto->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Productos</h2>

  <?php if ($mensaje != ""): ?>
    <div class="alert alert-info text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Producto</div>
    <div class="card-body">
      <form action="vistaProducto.php" method="POST">
        <div class="mb-3">
          <label for="id" class="form-label">ID:</label>
          <input type="text" class="form-control" id="id" name="id" value="<?= $id ?>">
        </div>

        <div class="mb-3">
          <label for="id_tipo_producto" class="form-label">Tipo de Producto:</label>
          <select class="form-select" id="id_tipo_producto" name="id_tipo_producto" >
            <option value="">Seleccione un tipo</option>
            <?php
            if (!empty($listaTipoProducto)) {
              foreach ($listaTipoProducto as $tipo) {
                $datosTipo = $tipo->obtenerPropiedades();
                $selected = ($id_tipo_producto == $datosTipo['id']) ? 'selected' : '';
                echo "<option value='{$datosTipo['id']}' $selected>{$datosTipo['nombre']}</option>";
              }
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
    <div class="card-header bg-dark text-white">Listado de Productos</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Tipo Producto</th>
            <th>Código</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Inicio</th>
            <th>Fin Prevista</th>
            <th>Modificación</th>
            <th>Finalización</th>
            <th>Ruta Logo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($listaProductos)) {
          foreach ($listaProductos as $fila) {
            $datos = $fila->obtenerPropiedades();
            echo "<tr>
                    <td>{$datos['id']}</td>
                    <td>{$datos['id_tipo_producto']}</td>
                    <td>{$datos['codigo']}</td>
                    <td>{$datos['titulo']}</td>
                    <td>{$datos['descripcion']}</td>
                    <td>{$datos['fecha_inicio']}</td>
                    <td>{$datos['fecha_fin_prevista']}</td>
                    <td>{$datos['fecha_modificacion']}</td>
                    <td>{$datos['fecha_finalizacion']}</td>
                    <td>{$datos['ruta_logo']}</td>
                    <td class='text-center'>
                        <button class='btn btn-sm btn-primary'
                            onclick=\"editarProducto('{$datos['id']}', '{$datos['id_tipo_producto']}', '{$datos['codigo']}', '{$datos['titulo']}', '{$datos['descripcion']}', '{$datos['fecha_inicio']}', '{$datos['fecha_fin_prevista']}', '{$datos['fecha_modificacion']}', '{$datos['fecha_finalizacion']}', '{$datos['ruta_logo']}')\">
                            Editar
                        </button>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='11' class='text-center'>No hay productos registrados.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function editarProducto(id, id_tipo_producto, codigo, titulo, descripcion, fi, ffp, fm, ff, ruta) {
  document.getElementById('id').value = id;
  document.getElementById('id_tipo_producto').value = id_tipo_producto;
  document.getElementById('codigo').value = codigo;
  document.getElementById('titulo').value = titulo;
  document.getElementById('descripcion').value = descripcion;
  document.getElementById('fecha_inicio').value = fi;
  document.getElementById('fecha_fin_prevista').value = ffp;
  document.getElementById('fecha_modificacion').value = fm;
  document.getElementById('fecha_finalizacion').value = ff;
  document.getElementById('ruta_logo').value = ruta;
}
</script>

<?php include "../vista/basePie.html"; ?>
