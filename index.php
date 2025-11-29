<?php
ob_start();
session_start();

include_once 'controlador/configBd.php';
include_once 'controlador/ControlEntidad.php';
include_once 'controlador/ControlConexionPdo.php';
include_once 'modelo/Entidad.php';

$email = "";
$contrasena = "";
$boton = "";

if (isset($_POST['txtEmail'])) $email = $_POST['txtEmail'];
if (isset($_POST['txtContrasena'])) $contrasena = $_POST['txtContrasena'];
if (isset($_POST['btnLogin'])) $boton = $_POST['btnLogin'];

if (isset($_POST['btnLogin'])) {

    $sql = "SELECT * FROM usuario WHERE email=? AND contrasena=?";
    $objControlEntidad = new ControlEntidad('usuario');
    $objUsuario = $objControlEntidad->consultar($sql, [$email, $contrasena]);

    if ($objUsuario) {

        // Guardamos el email
        $_SESSION['email'] = $email;

        // Consultar roles del usuario
        $objControlRol = new ControlEntidad('rol_usuario');
        $sqlRoles = "SELECT rol.id, rol.nombre 
                     FROM rol_usuario 
                     INNER JOIN rol ON rol_usuario.fkidrol = rol.id
                     WHERE fkemail = ?";
        $listaRoles = $objControlRol->consultar($sqlRoles, [$email]);

        // Guardar roles en sesión
        $_SESSION['listaRolesDelUsuario'] = $listaRoles;

        // Validar que tenga roles asignados
        if (count($listaRoles) == 0) {
            header("Location: index.php?error=sinrol");
            exit();
        }

        // Login correcto → ir al menú
        header('Location: ./vista/menu.php');
        exit();

    } else {
        header('Location: index.php?error=login');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4c6ef5, #15aabf);
        }
        .login-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.7s ease-in-out;
        }
        .login-title {
            font-weight: 700;
            color: #343a40;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
        }
        #btnLogin {
            border-radius: 12px;
            font-weight: bold;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-5">

        <div class="login-card">

            <h2 class="text-center login-title mb-4">
                <i class="bi bi-shield-lock-fill text-primary"></i>  
                Iniciar Sesión
            </h2>

            <?php 
            if (isset($_GET['error'])) {
                if ($_GET['error'] == "login")
                    echo "<div class='alert alert-danger'>Correo o contraseña incorrectos</div>";
                if ($_GET['error'] == "sinrol")
                    echo "<div class='alert alert-warning'>Tu usuario no tiene roles asignados</div>";
            }
            ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="txtEmail" id="txtEmail" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="txtContrasena" id="txtContrasena" class="form-control" required>
                    </div>
                </div>

                <div class="d-grid">
                    <input type="submit" name="btnLogin" id="btnLogin" value="Ingresar" class="btn btn-primary btn-lg">
                </div>

            </form>

        </div>

    </div>
</div>

</body>
</html>

<?php
ob_end_flush();
?>
