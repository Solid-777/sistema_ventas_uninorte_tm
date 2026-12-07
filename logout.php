<?php

require_once __DIR__ . "/config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit;
}

$token = isset($_POST["csrf_token"]) && is_string($_POST["csrf_token"])
    ? $_POST["csrf_token"]
    : "";

if (!validar_csrf_token($token)) {
    http_response_code(400);
    exit;
}

destruir_sesion();
header("Location: login.php");
exit;

?>
