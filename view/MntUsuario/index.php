<?php
require_once __DIR__ . "/../../config/auth.php";
require_login("../../login.php");
$csrfToken = csrf_token();
$nombreUsuario = htmlspecialchars($_SESSION["usu_nom"], ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Mantenimiento de usuarios | Sistema ventas</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
</head>
<body>
    <div class="br-logo"><a href="../../index.php"><span>[</span>VENTAS<span>]</span></a></div>

    <div class="br-sideleft overflow-y-auto">
        <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
        <div class="br-sideleft-menu">
            <a href="../../index.php" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                    <span class="menu-item-label">Dashboard</span>
                </div>
            </a>
            <a href="../MntProducto/index.php" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-pricetags-outline tx-22"></i>
                    <span class="menu-item-label">Productos</span>
                </div>
            </a>
            <a href="index.php" class="br-menu-link active">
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
            <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href="#"><i class="icon ion-navicon-round"></i></a></div>
            <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href="#"><i class="icon ion-navicon-round"></i></a></div>
        </div>
        <div class="br-header-right d-flex align-items-center pd-r-20">
            <span class="mg-r-15"><?php echo $nombreUsuario; ?></span>
            <form method="post" action="../../logout.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <div class="br-mainpanel">
        <div class="br-pageheader pd-y-15 pd-l-20">
            <nav class="breadcrumb pd-0 mg-0 tx-12">
                <a class="breadcrumb-item" href="../MntProducto/index.php">Mantenimiento</a>
                <span class="breadcrumb-item active">Usuarios</span>
            </nav>
        </div>
        <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
            <h4 class="tx-gray-800 mg-b-5">Mantenimiento de usuarios</h4>
            <p class="mg-b-0">Registra, consulta, modifica y desactiva usuarios.</p>
        </div>

        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <button id="btnnuevo_usuario" type="button" class="btn btn-oblong btn-primary mg-b-10">Nuevo usuario</button>
                <div class="table-wrapper">
                    <table id="usuario_data" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Usuario de inicio de sesión</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php require_once("modalmantenimiento.php"); ?>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="../../public/lib/moment/moment.js"></script>
    <script src="../../public/lib/jquery-ui/jquery-ui.js"></script>
    <script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
    <script src="../../public/lib/peity/jquery.peity.js"></script>
    <script src="../../public/lib/datatables/jquery.dataTables.js"></script>
    <script src="../../public/lib/datatables-responsive/dataTables.responsive.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="../../public/js/bracket.js"></script>
    <script src="mntusuario.js"></script>
</body>
</html>
