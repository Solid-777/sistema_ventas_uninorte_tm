<?php

require_once __DIR__ . "/config/auth.php";

if (isset($_SESSION["usu_id"])) {
    header("Location: index.php");
    exit;
}

$token = csrf_token();
$mostrarError = isset($_GET["error"]);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Iniciar sesión | Sistema ventas</title>
    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/bracket.css">
</head>
<body>
    <main class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">
        <section class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
            <div class="signin-logo tx-center tx-28 tx-bold tx-inverse">
                <span class="tx-normal">[</span> VENTAS <span class="tx-normal">]</span>
            </div>
            <div class="tx-center mg-b-30">Sistema de ventas UniNorte</div>

            <?php if ($mostrarError): ?>
                <div class="alert alert-danger" role="alert">
                    Usuario o contraseña incorrectos, o cuenta inactiva.
                </div>
            <?php endif; ?>

            <form method="post" action="controller/login.php" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, "UTF-8"); ?>">
                <div class="form-group">
                    <label class="sr-only" for="usu_sesion">Nombre de usuario</label>
                    <input type="text" class="form-control" id="usu_sesion" name="usu_sesion"
                           placeholder="Nombre de usuario" autocomplete="username" required autofocus>
                </div>
                <div class="form-group">
                    <label class="sr-only" for="usu_clave">Contraseña</label>
                    <input type="password" class="form-control" id="usu_clave" name="usu_clave"
                           placeholder="Contraseña" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-info btn-block">Iniciar sesión</button>
            </form>
        </section>
    </main>
</body>
</html>
