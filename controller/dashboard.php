<?php

require_once __DIR__ . "/../config/auth.php";
require_login("../login.php", true);
require_once __DIR__ . "/../model/Producto.php";

header("Content-Type: application/json; charset=utf-8");

$operacion = isset($_GET["op"]) ? $_GET["op"] : "";

if ($operacion !== "resumen") {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Operación no válida."));
    exit;
}

$producto = new Producto();
echo json_encode(
    array("success" => true, "data" => $producto->get_resumen_productos()),
    JSON_UNESCAPED_UNICODE
);

?>
