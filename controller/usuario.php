<?php

require_once __DIR__ . "/../config/auth.php";
require_login("../login.php", true);

header("Content-Type: application/json; charset=utf-8");

$usuario = new Usuario();
$operacion = isset($_GET["op"]) ? $_GET["op"] : "";

switch ($operacion) {
    case "listar":
        $datos = $usuario->get_usuarios();
        $filas = array();

        foreach ($datos as $row) {
            $usu_id = (int) $row["usu_id"];
            $usu_nom = htmlspecialchars($row["usu_nom"], ENT_QUOTES, "UTF-8");
            $usu_sesion = htmlspecialchars($row["usu_sesion"], ENT_QUOTES, "UTF-8");

            $filas[] = array(
                $usu_id,
                $usu_nom,
                $usu_sesion,
                '<button type="button" onclick="editarUsuario(' . $usu_id . ')" class="btn btn-outline-primary btn-icon" aria-label="Editar"><i class="fa fa-edit"></i></button> ' .
                '<button type="button" onclick="eliminarUsuario(' . $usu_id . ')" class="btn btn-outline-danger btn-icon" aria-label="Eliminar"><i class="fa fa-trash"></i></button>'
            );
        }

        echo json_encode(array("data" => $filas), JSON_UNESCAPED_UNICODE);
        break;

    case "mostrar":
        $usu_id = isset($_POST["usu_id"]) ? (int) $_POST["usu_id"] : 0;
        $datos = $usu_id > 0 ? $usuario->get_usuario_x_id($usu_id) : false;

        if (!$datos) {
            http_response_code(404);
            echo json_encode(array("success" => false, "message" => "No se encontró el usuario."));
            break;
        }

        echo json_encode(array("success" => true, "data" => $datos), JSON_UNESCAPED_UNICODE);
        break;

    case "guardaryeditar":
        require_csrf_token(true);
        $usu_id = isset($_POST["usu_id"]) ? (int) $_POST["usu_id"] : 0;
        $usu_nom = isset($_POST["usu_nom"]) ? trim($_POST["usu_nom"]) : "";
        $usu_sesion = isset($_POST["usu_sesion"]) ? trim($_POST["usu_sesion"]) : "";
        $usu_clave = isset($_POST["usu_clave"]) ? $_POST["usu_clave"] : "";

        if ($usu_nom === "" || $usu_sesion === "") {
            http_response_code(400);
            echo json_encode(array("success" => false, "message" => "El nombre y el usuario de inicio de sesión son obligatorios."));
            break;
        }

        if ($usu_id <= 0 && $usu_clave === "") {
            http_response_code(400);
            echo json_encode(array("success" => false, "message" => "La contraseña es obligatoria para crear un usuario."));
            break;
        }

        if ($usu_id > 0) {
            $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);
            $mensaje = "Usuario actualizado correctamente.";
        } else {
            $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
            $mensaje = "Usuario creado correctamente.";
        }

        echo json_encode(array("success" => true, "message" => $mensaje), JSON_UNESCAPED_UNICODE);
        break;

    case "eliminar":
        require_csrf_token(true);
        $usu_id = isset($_POST["usu_id"]) ? (int) $_POST["usu_id"] : 0;
        if ($usu_id <= 0) {
            http_response_code(400);
            echo json_encode(array("success" => false, "message" => "El identificador del usuario no es válido."));
            break;
        }

        $usuario->delete_usuario($usu_id);
        echo json_encode(array("success" => true, "message" => "Usuario eliminado correctamente."));
        break;

    default:
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Operación no válida."));
        break;
}

?>
