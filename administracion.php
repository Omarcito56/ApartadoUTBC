<?php
session_start();
if (!isset($_SESSION["Id"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Área administrativa - Business Center Academy</title>

        <!-- Estilos -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="CSS/MENU.css">
        <link rel="stylesheet" href="CSS/ADMINISTRACION.css">

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://kit.fontawesome.com/174047bc34.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
        <script src="/JS/MENU.js"></script>
        <script src="/JS/administracion05.js"></script>
    </head>
    <body>
        <div class="wrapper">
            <!-- Sidebar -->
            <aside id="sidebar">
                <div class="h-100 d-flex flex-column">
                    <div class="sidebar-logo">
                        <a href="administracion.php">
                            <img style="height: 100%; width: 100%;" src="/MEDIA/LOGO%20BC.png">
                        </a>
                    </div>

                    <ul class="sidebar-nav flex-grow-1">
                        <li class="sidebar-header">Herramientas y componentes</li>

                        <li class="sidebar-item">
                            <a href="inscripciones02.php" class="sidebar-link">
                                <i class="fas fa-user-plus fa-xl"></i>
                                <span class="ms-2">Inscripciones</span>
                            </a>
                        </li>

                        <!-- NUEVA OPCIÓN: CURSOS -->
                        <li class="sidebar-item">
                            <a href="cursos.php" class="sidebar-link">
                                <i class="fa-solid fa-book fa-xl"></i>
                                <span class="ms-2">Cursos</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fa-solid fa-id-card fa-xl"></i>
                                <span class="ms-2">Perfil</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="pagos.php" class="sidebar-link">
                                <i class="fas fa-money-check-alt fa-xl"></i>
                                <span class="ms-2">Pagos</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Main Component -->
            <div class="main">
                <!-- Navbar superior -->
                <nav class="navbar navbar-expand justify-content-between px-3 border-bottom" style="background-color: #112236;">
                    <div>
                        <!-- Este botón lo usa tu MENU.js; no se toca id (no tenía), solo clases -->
                        <button class="btn" type="button" style="color: #DEE75B; background-color: #112236; border-color: #DEE75B;">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                    </div>

                    <div class="d-flex align-items-center">
                        <span class="text-white me-3">
                            <i class="fa-solid fa-user-circle"></i> <?php echo $_SESSION["Usuario"]; ?>
                        </span>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                        </a>
                    </div>
                </nav>

                <main class="content px-3 py-2">
                    <h2 class="titulo_pagina divider line glow">Estadísticas Generales</h2>

                    <div class="container-fluid mb-4">
                        <div class="row justify-content-center g-3">
                            <div class="col-md-2 contenedor_estadistica">
                                <p class="titulo_estadistica">Estudiantes</p>
                                <i class="fa-solid fa-graduation-cap fa-4x"></i>
                                <p id="lbl_estudiantes" class="label_estadistica">0</p>
                            </div>

                            <div class="col-md-2 contenedor_estadistica">
                                <p class="titulo_estadistica">Cursos</p>
                                <i class="fa-solid fa-book-open fa-4x"></i>
                                <p id="lbl_cursos" class="label_estadistica">0</p>
                            </div>

                            <div class="col-md-2 contenedor_estadistica">
                                <p class="titulo_estadistica">Prospectos</p>
                                <i class="fa-solid fa-address-book fa-4x"></i>
                                <p id="lbl_prospectos" class="label_estadistica">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row justify-content-center g-3">
                            <div class="col-md-2 contenedor_estadistica">
                                <p class="titulo_estadistica">Ventas</p>
                                <i class="fa-solid fa-dollar-sign fa-4x"></i>
                                <p id="lbl_ventas" class="label_ventas">$00000.00</p>
                            </div>

                            <div class="col-md-2 contenedor_estadistica">
                                <p class="titulo_estadistica">Ventas Anuales</p>
                                <i class="fa-solid fa-sack-dollar fa-4x"></i>
                                <p id="lbl_ventas_anuales" class="label_ventas">$00000.00</p>
                            </div>

                            <div class="col-md-5 div_cursoMasVendido">
                                <p class="label_curso">Curso más vendido</p>
                                <p id="cursoMasVendido"></p>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
