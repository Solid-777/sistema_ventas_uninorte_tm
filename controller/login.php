<?php

require_once __DIR__ . "/../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$token = isset($_POST["csrf_token"]) && is_string($_POST["csrf_token"])
    ? $_POST["csrf_token"]
    : "";
$usu_sesion = isset($_POST["usu_sesion"]) && is_string($_POST["usu_sesion"])
    ? trim($_POST["usu_sesion"])
    : "";
$usu_clave = isset($_POST["usu_clave"]) && is_string($_POST["usu_clave"])
    ? $_POST["usu_clave"]
    : "";

if (!validar_csrf_token($token) || $usu_sesion === "" || $usu_clave === "") {
    header("Location: ../login.php?error=1");
    exit;
}

$usuario = new Usuario();
$datos = $usuario->get_usuario_para_login($usu_sesion);

if (!$datos || !password_verify($usu_clave, $datos["usu_clave"])) {
    header("Location: ../login.php?error=1");
    exit;
}

session_regenerate_id(true);
unset($_SESSION["csrf_token"]);
$_SESSION["usu_id"] = (int) $datos["usu_id"];
$_SESSION["usu_nom"] = $datos["usu_nom"];
$_SESSION["usu_sesion"] = $datos["usu_sesion"];
csrf_token();

header("Location: ../index.php");
exit;

?>
