<?php
require_once __DIR__ . "/../../config/auth.php";
require_login("../../login.php");
?>
<div id="modalusuario" class="modal fade" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="usuario_form" autocomplete="off">
                <div class="modal-header">
                    <h4 class="modal-title" id="titulo_usuario"></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="csrf_token" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">
                    <input type="hidden" id="usu_id" name="usu_id">

                    <div class="form-group">
                        <label class="form-label" for="usu_nom">Nombre</label>
                        <input type="text" class="form-control" id="usu_nom" name="usu_nom" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="usu_sesion">Usuario de inicio de sesión</label>
                        <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="usu_clave">Contraseña</label>
                        <input type="password" class="form-control" id="usu_clave" name="usu_clave" maxlength="150" autocomplete="new-password">
                        <small class="form-text text-muted" id="ayuda_clave">Obligatoria para crear el usuario.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-rounded btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
