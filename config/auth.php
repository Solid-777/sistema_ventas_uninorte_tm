<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params(array(
        "lifetime" => $cookieParams["lifetime"],
        "path" => $cookieParams["path"],
        "domain" => $cookieParams["domain"],
        "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ));
    session_start();
}

require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/../model/Usuario.php";

function csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function validar_csrf_token($token)
{
    return is_string($token)
        && isset($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $token);
}

function require_csrf_token($jsonResponse = false)
{
    $token = isset($_POST["csrf_token"]) && is_string($_POST["csrf_token"])
        ? $_POST["csrf_token"]
        : "";

    if ($_SERVER["REQUEST_METHOD"] === "POST" && validar_csrf_token($token)) {
        return;
    }

    http_response_code(403);
    if ($jsonResponse) {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(array("success" => false, "message" => "La solicitud no es válida."));
    }
    exit;
}

function destruir_sesion()
{
    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $cookieParams = session_get_cookie_params();
        setcookie(session_name(), "", array(
            "expires" => time() - 42000,
            "path" => $cookieParams["path"],
            "domain" => $cookieParams["domain"],
            "secure" => $cookieParams["secure"],
            "httponly" => $cookieParams["httponly"],
            "samesite" => $cookieParams["samesite"]
        ));
    }

    session_destroy();
}

function require_login($loginUrl, $jsonResponse = false)
{
    static $sesionValidada = false;
    if ($sesionValidada) {
        return;
    }

    $autenticado = false;

    if (isset($_SESSION["usu_id"])) {
        $usuario = new Usuario();
        $autenticado = $usuario->usuario_activo((int) $_SESSION["usu_id"]);
    }

    if ($autenticado) {
        $sesionValidada = true;
        return;
    }

    if (isset($_SESSION["usu_id"])) {
        destruir_sesion();
    }

    if ($jsonResponse) {
        http_response_code(401);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(array("success" => false, "message" => "La sesión no está activa."));
    } else {
        header("Location: " . $loginUrl);
    }

    exit;
}

?>
