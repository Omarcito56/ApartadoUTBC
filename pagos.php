<?php
session_start();
if (!isset($_SESSION["Id"]) || 
    ($_SESSION["Nivel"] !== 'Colaborador' && $_SESSION["Nivel"] !== 'Administrador')) {
    echo "Acceso denegado.";
    return;
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Area administrativa - Business Center Academy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Estilos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/MENU.css">
    <link rel="stylesheet" href="CSS/ADMINISTRACION.css">

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://kit.fontawesome.com/174047bc34.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>

            <script src="/JS/MENU.js"></script>

</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar">
            <div class="h-100">
                <div class="sidebar-logo">
                    <a href="administracion.php"><img style="height: 100%; width: 100%;" src="/MEDIA/LOGO%20BC.png"></a>
                </div>
                <ul class="sidebar-nav">
                    <li class="sidebar-header">Herramientas y componentes</li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link">
                            <i class="fa-solid fa-id-card fa-xl"></i> Perfil
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main -->
        <div class="main">
            <nav class="navbar navbar-expand justify-content-between px-3 border-bottom" style="background-color: #112236;">
                <div>
                    <button class="btn" type="button" style="color: #DEE75B; background-color: #112236; border-color: #DEE75B;">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3">
                        <i class="fa-solid fa-user-circle"></i> <?php echo $_SESSION["Usuario"]; ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesion
                    </a>
                </div>
            </nav>

            <main class="content px-3 py-2">
                <h2 class="mb-4">Listado de Pagos</h2>

                <!-- Filtros -->
                <form id="formFiltros" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label for="fechaInicio" class="form-label">Desde</label>
                        <input type="date" id="fechaInicio" name="fechaInicio" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="fechaFin" class="form-label">Hasta</label>
                        <input type="date" id="fechaFin" name="fechaFin" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select id="estado" name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="APROBADA">APROBADA</option>
                            <option value="RECHAZADA">RECHAZADA</option>
                            <option value="PENDIENTE">PENDIENTE</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                </form>

                <!-- Tabla -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Curso</th>
                                <th>Monto</th>
                                <th>Mensaje</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody id="tablaPagos"></tbody>
                    </table>
                </div>

                <!-- Paginaci¨®n -->
                <nav>
                    <ul id="paginacion" class="pagination justify-content-center"></ul>
                </nav>
            </main>
        </div>
    </div>
        <script src="/JS/pagos.js"></script> <!-- Script para vista de pagos -->
</body>
</html>
