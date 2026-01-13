<?php
session_start();
if (!isset($_SESSION["Id"]) || 
    ($_SESSION["Nivel"] !== 'Colaborador' && $_SESSION["Nivel"] !== 'Administrador')) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>Area administrativa - Business Center Academy</title>
        
        <!-- Estilos -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="CSS/MENU.css">
        <link rel="stylesheet" href="CSS/INSCRIPCIONES.css">

        
        <!-- Sripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="https://kit.fontawesome.com/174047bc34.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js" crossorigin="anonymous"></script>
        <script src="/JS/MENU.js"></script>
        <script src="/JS/inscripciones_code11.js"></script>
        
    </head>
    <body>
        <div class="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar">
            <div class="h-100">
                <div class="sidebar-logo">
                    <a href="administracion.php"><img style="height: 100%; width: 100%;" src="/MEDIA/LOGO%20BC.png"></a>
                </div>
                <!-- Sidebar Navigation -->
                <ul class="sidebar-nav">
                    <li class="sidebar-header">
                        Herramientas y componentes
                    </li>
                    <li class="sidebar-item">
                        <a href="inscripciones.php" class="sidebar-link">
                            <i class="fas fa-user-plus fa-xl"></i>
                            Inscripciones
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link">
                            <i class="fa-solid fa-id-card fa-xl"></i>
                            Perfil
                        </a>
                    </li>
                    <!--<li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#pages"
                            aria-expanded="false" aria-controls="pages">
                            <i class="fa-regular fa-file-lines pe-2"></i>
                            Pages
                        </a>
                        <ul id="pages" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Analytics</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Ecommerce</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Crypto</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#dashboard"
                            aria-expanded="false" aria-controls="dashboard">
                            <i class="fa-solid fa-sliders pe-2"></i>
                            Dashboard
                        </a>
                        <ul id="dashboard" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Dashboard Analytics</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Dashboard Ecommerce</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#auth"
                            aria-expanded="false" aria-controls="auth">
                            <i class="fa-regular fa-user pe-2"></i>
                            Auth
                        </a>
                        <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Login</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Register</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-header">
                        Multi Level Nav
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#multi"
                            aria-expanded="false" aria-controls="multi">
                            <i class="fa-solid fa-share-nodes pe-2"></i>
                            Multi Level
                        </a>
                        <ul id="multi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#multi-two" aria-expanded="false" aria-controls="multi-two">
                                    Two Links
                                </a>
                                <ul id="multi-two" class="sidebar-dropdown list-unstyled collapse">
                                    <li class="sidebar-item">
                                        <a href="#" class="sidebar-link">Link 1</a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="#" class="sidebar-link">Link 2</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li-->
                </ul>
            </div>
        </aside>
        <!-- Main Component -->
        <div class="main">
            <nav class="navbar navbar-expand px-3 border-bottom">
                <!-- Button for sidebar toggle -->
                <button class="btn" type="button" style="color: #DEE75B; background-color: #112236; border-color: #DEE75B;">
                    <i class="fa-solid fa-bars"></i>
                </button>
                
                <!-- FOTO DE USUARIO Y BOTON DE SALIDA-->
                <div>
                    
                </div>
            </nav>
            <main class="content px-3 py-2">
                <h2 class="titulo_pagina divider line glow">Inscripciones Acádemicas</h2>
                <div class="container-fluid">
                    
                    
                    <div class="row" style="padding-bottom: 1.5em;">
                            <div class="col-md">
                                <input type="text" class="form-control" id="busqueda" placeholder="Buscar...">
                            </div>
                            <div class="col-md">
                                <select class="form-select" id="select_ciudad">
                                    <option value="">Todas las ciudades</option>
                                </select>
                            </div>
                            <div class="col-md">
                                <select class="form-select" id="select_curso">
                                    <option value="">Todos los cursos</option>
                                </select>
                            </div>
                        </div>

                    
                    
                    
                    
                    
                    <div class="row">
                        <div class="col-md-12 table-responsive" id="div_tabla"></div>
                    </div>
                    
                    <div id="paginacion" class="text-center mt-3"></div>

                    
                    <div class="row">
                        <div class="col-md-2">
                            <center>
                                <button id="btn_pdf" type="button" class="btn btn-outline-primary btn-lg">Generar PDF <i class="fa-regular fa-file-pdf"></i></button>
                            </center>
                        </div>
                        <div class="col-md-2">
                            <center>
                                <button id="btn_costos" type="button" class="btn btn-outline-info btn-lg">Asignar Costos <i class="fa-solid fa-hand-holding-dollar"></i></button>
                            </center>   
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>


    <!-- Modal para asignar costos -->
            <div class="modal fade" id="modalCostos" tabindex="-1" aria-labelledby="modalCostosLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCostosLabel">Asignar Costos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formCostos">
                    <input type="hidden" id="alumnoId" name="alumnoId">
                    <div class="mb-3">
                        <label for="costoInscripcion" class="form-label">Costo de Inscripción</label>
                        <input type="number" class="form-control" id="costoInscripcion" name="costoInscripcion" required>
                    </div>
                    <div class="mb-3">
                        <label for="costoMensualidad" class="form-label">Costo de Mensualidad</label>
                        <input type="number" class="form-control" id="costoMensualidad" name="costoMensualidad" required>
                    </div>
                   <!-- Campo corregido en el modal -->
                    <div class="mb-3">
                        <label for="pagoUnico" class="form-label">Pago Único</label>
                        <input type="number" class="form-control" id="pagoUnico" name="pagoUnico" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


                    
    </body>
</html>