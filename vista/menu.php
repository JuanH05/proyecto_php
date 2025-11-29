<?php 
session_start();
if ($_SESSION['email'] == null) header('Location: ../index.php');

?>

<?php include "../vista/base_ini_head.html"; ?>
<?php include "../vista/base_ini_body.html"; ?>

<!-- ESTILOS PERSONALIZADOS -->
<style>
    /* Modal styles */
.modal .modal-dialog {
	max-width: 800px;
}
.modal .modal-header, .modal .modal-body, .modal .modal-footer {
	padding: 20px 30px;
}
.modal .modal-content {
	border-radius: 3px;
	font-size: 14px;
}
.modal .modal-footer {
	background: #ecf0f1;
	border-radius: 0 0 3px 3px;
}
.modal .modal-title {
	display: inline-block;
}
.modal .form-control {
	border-radius: 2px;
	box-shadow: none;
	border-color: #dddddd;
}
.modal textarea.form-control {
	resize: vertical;
}
.modal .btn {
	border-radius: 2px;
	min-width: 100px;
}	
.modal form label {
	font-weight: normal;
}

.seccion-titulo {
    border-left: 4px solid #0d6efd;
    padding-left: 10px;
    margin-bottom: 20px;
    font-weight: bold;
    
}

.menu-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: white;
    padding: 30px 10px;
    border-radius: 15px;
    text-decoration: none;
    color: #333;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
    
}

.menu-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
}

.menu-card i {
    font-size: 40px;
    margin-bottom: 10px;
    color: #0d6efd;
    
}

.menu-card span {
    font-size: 18px;
    font-weight: 500;
    
}

.cards-proyectos {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* o las columnas que estés usando */
    gap: 25px 20px; /* row-gap / column-gap */
}

.fila-abajo {
    margin-top: 30px !important;
}

</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container py-5">

    <h2 class="text-center mb-5 fw-bold text-primary">
        <i class="bi bi-grid-3x3-gap-fill"></i> Panel de Gestión
    </h2>

    <!-- ===========================
           BLOQUE 1 – ADMINISTRACIÓN
    ============================ -->
    <h4 class="mb-3 mt-4 fw-semibold section-title">
        <i class="bi bi-people-fill"></i> Administración
    </h4>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <!-- Usuarios -->
        <div class="col">
            <a href="../vista/vistaUsuario.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-person-lines-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Usuarios</h5>
                </div>
            </a>
        </div>

        <!-- Responsable -->
        <div class="col">
            <a href="../vista/vistaResponsable.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm ">
                    <i class="bi bi-person-check-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Responsable</h5>
                </div>
            </a>
        </div>

        <!-- Tipo Responsable -->
        <div class="col">
            <a href="../vista/vistaTipoResponsable.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-person-workspace fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Tipo Responsable</h5>
                </div>
            </a>
        </div>

        <!-- Estado -->
        <div class="col">
            <a href="../vista/vistaEstado.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-flag-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Estado</h5>
                </div>
            </a>
        </div>

    </div>

    <!-- ===========================
           BLOQUE 2 – PROYECTOS
    ============================ -->
    <h4 class="mb-3 mt-5 fw-semibold section-title ">
        <i class="bi bi-briefcase-fill "></i> Proyectos
    </h4>

    <div class="row row-cols-1 row-cols-md-4 g-4 ">

        <div class="col">
            <a href="../vista/vistaProyecto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-briefcase-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Proyecto</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaTipoProyecto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-diagram-3 fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Tipo Proyecto</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaActividad.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-list-task fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Actividad</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaEntregable.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-folder-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Entregable</h5>
                </div>
            </a>
        </div>

        <div class="col card-menu fila-abajo">
            <a href="../vista/vistaProducto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-box2-heart fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Producto</h5>
                </div>
            </a>
        </div>

        <div class="col card-menu fila-abajo">
            <a href="../vista/vistaTipoProducto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-box-seam fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Tipo Producto</h5>
                </div>
            </a>
        </div>

    </div>

    <!-- ===========================
           BLOQUE 3 – ESTRATEGIA
    ============================ -->
    <h4 class="mb-3 mt-5 fw-semibold section-title">
        <i class="bi bi-bullseye"></i> Estrategia
    </h4>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <div class="col">
            <a href="../vista/vistaObjetivoEstrategico.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-flag fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Objetivo Estratégico</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaMetaEstrategica.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-stars fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Meta Estratégica</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaMetaProyecto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-trophy-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Meta Proyecto</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaVariableEstrategica.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-graph-up fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Variable Estratégica</h5>
                </div>
            </a>
        </div>

    </div>

    <!-- ===========================
           BLOQUE 4 – FINANZAS
    ============================ -->
    <h4 class="mb-3 mt-5 fw-semibold section-title">
        <i class="bi bi-cash-stack"></i> Finanzas
    </h4>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <div class="col">
            <a href="../vista/vistaPresupuesto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-cash-stack fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Presupuesto</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaEjecucionPresupuesto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-bar-chart-line-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Ejecución Presupuesto</h5>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="../vista/vistaDistribucionPresupuesto.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-pie-chart-fill fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Distribución Presupuesto</h5>
                </div>
            </a>
        </div>

    </div>

    <!-- ===========================
           BLOQUE 5 – ARCHIVOS
    ============================ -->
    <h4 class="mb-3 mt-5 fw-semibold section-title">
        <i class="bi bi-archive-fill"></i> Archivos
    </h4>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <div class="col">
            <a href="../vista/vistaArchivo.php" class="text-decoration-none text-dark">
                <div class="card menu-card text-center p-4 h-100 shadow-sm">
                    <i class="bi bi-file-earmark fs-1 text-primary menu-icon"></i>
                    <h5 class="mt-3 fw-semibold">Archivo</h5>
                </div>
            </a>
        </div>

    </div>


    </div>

</div>

<?php include "../vista/basePie.html"; ?>
