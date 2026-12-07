<?php

require_once __DIR__ . "/config/auth.php";
require_login("login.php");

$nombreUsuario = htmlspecialchars($_SESSION["usu_nom"], ENT_QUOTES, "UTF-8");
$csrfToken = csrf_token();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard | Sistema de ventas UniNorte</title>
    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/bracket.css">
</head>
<body>
    <div class="br-logo">
        <a href="index.php"><span>[</span>VENTAS<span>]</span></a>
    </div>

    <div class="br-sideleft overflow-y-auto">
        <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
        <div class="br-sideleft-menu">
            <a href="index.php" class="br-menu-link active">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                    <span class="menu-item-label">Dashboard</span>
                </div>
            </a>
            <a href="view/MntProducto/index.php" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-pricetags-outline tx-22"></i>
                    <span class="menu-item-label">Productos</span>
                </div>
            </a>
            <a href="view/MntUsuario/index.php" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-people-outline tx-22"></i>
                    <span class="menu-item-label">Usuarios</span>
                </div>
            </a>
        </div>
        <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Sistema Ventas UniNorte</label>
    </div>

    <div class="br-header">
        <div class="br-header-left">
            <div class="navicon-left hidden-md-down">
                <a id="btnLeftMenu" href="#"><i class="icon ion-navicon-round"></i></a>
            </div>
            <div class="navicon-left hidden-lg-up">
                <a id="btnLeftMenuMobile" href="#"><i class="icon ion-navicon-round"></i></a>
            </div>
        </div>
        <div class="br-header-right d-flex align-items-center pd-r-20">
            <span class="mg-r-15"><?php echo $nombreUsuario; ?></span>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <div class="br-mainpanel">
        <div class="br-pageheader pd-y-15 pd-l-20">
            <nav class="breadcrumb pd-0 mg-0 tx-12">
                <span class="breadcrumb-item active">Dashboard</span>
            </nav>
        </div>

        <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
            <h4 class="tx-gray-800 mg-b-5">Bienvenido, <?php echo $nombreUsuario; ?></h4>
            <p class="mg-b-0">Resumen de productos registrados en el sistema.</p>
        </div>

        <div class="br-pagebody mg-t-5 pd-x-20 pd-sm-x-30">
            <div id="dashboardError" class="alert alert-danger d-none" role="alert"></div>
            <div class="row row-sm">
                <div class="col-sm-6 col-xl-4">
                    <div class="bg-teal rounded overflow-hidden">
                        <div class="pd-25 d-flex align-items-center">
                            <i class="ion ion-bag tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-20">
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos registrados</p>
                                <p id="productosRegistrados" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                                <span class="tx-11 tx-roboto tx-white-6">Total en el sistema</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
                    <div class="bg-primary rounded overflow-hidden">
                        <div class="pd-25 d-flex align-items-center">
                            <i class="ion ion-checkmark-circled tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-20">
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos activos</p>
                                <p id="productosActivos" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                                <span class="tx-11 tx-roboto tx-white-6">Disponibles en el catálogo</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
                    <div class="bg-danger rounded overflow-hidden">
                        <div class="pd-25 d-flex align-items-center">
                            <i class="ion ion-close-circled tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-20">
                                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos inactivos</p>
                                <p id="productosInactivos" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                                <span class="tx-11 tx-roboto tx-white-6">Desactivados, no eliminados</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="public/lib/jquery/jquery.js"></script>
    <script src="public/lib/popper.js/popper.js"></script>
    <script src="public/lib/bootstrap/bootstrap.js"></script>
    <script src="public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="public/lib/moment/moment.js"></script>
    <script src="public/lib/jquery-ui/jquery-ui.js"></script>
    <script src="public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
    <script src="public/lib/peity/jquery.peity.js"></script>
    <script src="public/js/bracket.js"></script>
    <script src="public/js/dashboard-resumen.js"></script>
</body>
</html>
