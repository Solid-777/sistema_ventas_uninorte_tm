# sistema_ventas_uninorte_tm
sistema de punto de venta construido con HTML ,  CSS , JAVASCRIPT , PHP  Y  MySQL  

## Módulo de usuarios

El CRUD de usuarios está disponible en `view/MntUsuario/index.php` y utiliza la tabla `tm_usuario` de la base `ventas`. Las contraseñas nuevas o modificadas se guardan con `password_hash`; al editar, deja la contraseña vacía para conservar la actual. La eliminación es lógica (`est = 0`).

El dashboard presenta el total de productos registrados y los conteos de productos activos e inactivos, consultados desde `tm_producto`.

## Acceso

Inicia sesión desde `login.php` con un usuario activo de `tm_usuario`; la contraseña se valida con `password_verify`. El dashboard y los módulos de productos y usuarios requieren una sesión activa. La sesión se cierra con el botón «Cerrar sesión».

No hay registro público desde el login. Para el primer acceso debe existir previamente al menos un usuario activo creado desde el CRUD de usuarios.
