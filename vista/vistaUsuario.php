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

// Creamos una instancia del controlador genérico para la tabla usuarios
$tabla = "usuario";
$control = new ControlEntidad($tabla);

// Variables
$mensaje = "";
$idUsuario = "";
$email = "";
$contrasena = "";
$ruta_avatar = "";
$activo = "";


// CONSULTAR USUARIO POR ID
if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
    $id = $_POST['idUsuario'] ?? null;

    if (!empty($id)) {
        $resultado = $control->buscarPorId('id', $id);

        if ($resultado) {
            $datos = $resultado->obtenerPropiedades();
            $idUsuario = $datos['id'] ?? '';
            $email = $datos['email'] ?? '';
            $contrasena = $datos['contrasena'] ?? '';
            $ruta_avatar = $datos['ruta_avatar'] ?? '';
            $activo = $datos['activo'] ?? '0';
          

            $mensaje = "Consulta exitosa. Registro encontrado.";
        } else {
            $mensaje = "No se encontró ningún registro con esos datos.";
        }
    } else {
        $mensaje = "Debe ingresar un ID para consultar.";
    }
}

// ELIMINAR USUARIO
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $control->borrar('id', $id);

    echo "<script>
            alert('Usuario eliminado correctamente');
            window.location.href = 'vistaUsuario.php';
          </script>";
}

// CREAR / ACTUALIZAR / ELIMINAR
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
            $datos = [
                'email' => $_POST['email'] ?? '',
                'contrasena' => $_POST['contrasena'] ?? '',
                'ruta_avatar' => $_POST['ruta_avatar'] ?? '',
                'activo' => $_POST['activo'] ?? '0',
                
            ];
            $usuario = new Entidad($datos);
            $control->guardar($usuario);
            $mensaje = "Usuario registrado correctamente.";
            break;

        case 'actualizar':
            $datos = [
                'email' => $_POST['email'] ?? '',
                'contrasena' => $_POST['contrasena'] ?? '',
                'ruta_avatar' => $_POST['ruta_avatar'] ?? '',
                'activo' => $_POST['activo'] ?? '0',
              
            ];

            if (!empty($_POST['idUsuario'])) {
                $id = $_POST['idUsuario'];
                $usuario = new Entidad($datos);
                $control->modificar('id', $id, $usuario);
                $mensaje = "Usuario actualizado correctamente.";
            } else {
                $mensaje = "Error: falta el ID para actualizar.";
            }
            break;

        case 'eliminar':
            $id = $_POST['idUsuario'] ?? null;
            if (!empty($id)) {
                $control->borrar('id', $id);
                $mensaje = "Usuario eliminado correctamente.";
            } else {
                $mensaje = "Error: no se pudo eliminar el registro, falta el ID.";
            }
            break;
    }
}

// Consultamos todos los registros
$listaUsuarios = $control->listar();
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Gestión de Usuarios</h2>

  <!-- Mensaje -->
  <?php if ($mensaje != ""): ?>
    <div class="alert alert-success text-center"><?= $mensaje ?></div>
  <?php endif; ?>

  <!-- FORMULARIO -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">Formulario de Usuario</div>
    <div class="card-body">
      <form action="vistaUsuario.php" method="POST">

        <div class="mb-3">
          <label for="idUsuario" class="form-label">ID del Usuario:</label>
          <input type="text" class="form-control" id="idUsuario" name="idUsuario" value="<?= htmlspecialchars($idUsuario) ?>">
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico:</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" >
        </div>

        <div class="mb-3">
          <label for="contrasena" class="form-label">Contraseña:</label>
          <input type="password" class="form-control" id="contrasena" name="contrasena" value="<?= htmlspecialchars($contrasena) ?>" >
        </div>

        <div class="mb-3">
          <label for="ruta_avatar" class="form-label">Ruta del Avatar:</label>
          <input type="text" class="form-control" id="ruta_avatar" name="ruta_avatar" value="<?= htmlspecialchars($ruta_avatar) ?>">
        </div>

        <div class="mb-3">
          <label for="activo" class="form-label">Activo:</label>
          <select class="form-select" id="activo" name="activo">
            <option value="1" <?= ($activo == '1') ? 'selected' : '' ?>>Sí</option>
            <option value="0" <?= ($activo == '0') ? 'selected' : '' ?>>No</option>
          </select>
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
    <div class="card-header bg-dark text-white">Listado de Usuarios</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Contraseña</th>
            <th>Ruta Avatar</th>
            <th>Activo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($listaUsuarios)) {
              foreach ($listaUsuarios as $fila) {
                  $datos = $fila->obtenerPropiedades();

                  $id = $datos['id'] ?? '';
                  $email = $datos['email'] ?? '';
                  $contrasena = $datos['contrasena'] ?? '';
                  $ruta_avatar = $datos['ruta_avatar'] ?? '';
                  $activoTxt = ($datos['activo'] ?? 0) == 1 ? 'Sí' : 'No';
                  

                  echo "<tr>
                          <td>$id</td>
                          <td>$email</td>
                          <td>$contrasena</td>
                          <td>$ruta_avatar</td>
                          <td>$activoTxt</td>
                          <td class='text-center'>
                            <button class='btn btn-sm btn-primary' 
                                    onclick=\"editarUsuario('$id', '$email', '$contrasena', '$ruta_avatar', '$activoTxt', )\">
                              Editar
                            </button>

                            <form action='vistaUsuario.php' method='POST' style='display:inline-block;'>
                              <input type='hidden' name='idUsuario' value='$id'>
                              <button type='submit' name='accion' value='eliminar' 
                                      class='btn btn-sm btn-danger'
                                      onclick='return confirm(\"¿Deseas eliminar este usuario?\")'>
                                Eliminar
                              </button>
                            </form>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='6' class='text-center'>No hay usuarios registrados.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SCRIPT para llenar los campos al editar -->
<script>
function editarUsuario(id, email, contrasena, ruta_avatar, activo, rol) {
  document.getElementById('idUsuario').value = id;
  document.getElementById('email').value = email;
  document.getElementById('contrasena').value = contrasena;
  document.getElementById('ruta_avatar').value = ruta_avatar;
  document.getElementById('activo').value = (activo === 'Sí') ? '1' : '0';
  
}
</script>

<?php include "../vista/basePie.html"; ?>
