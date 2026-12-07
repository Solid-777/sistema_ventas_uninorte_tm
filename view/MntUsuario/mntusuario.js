var tablaUsuarios;

$(document).ready(function(){
    tablaUsuarios = $('#usuario_data').DataTable({
        ajax: {
            url: "../../controller/usuario.php?op=listar",
            type: "GET",
            dataSrc: "data",
            error: function(xhr){
                console.error(xhr.responseText);
                Swal.fire('Error', 'No se pudieron cargar los usuarios.', 'error');
            }
        },
        columnDefs: [
            { targets: 3, orderable: false, searchable: false }
        ],
        order: [[0, "desc"]],
        pageLength: 10,
        responsive: true,
        language: {
            sProcessing: "Procesando...",
            sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados",
            sEmptyTable: "No hay usuarios registrados",
            sInfo: "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
            sInfoEmpty: "Mostrando 0 usuarios",
            sInfoFiltered: "(filtrado de _MAX_ usuarios)",
            sSearch: "Buscar:",
            oPaginate: {
                sFirst: "Primero",
                sLast: "Último",
                sNext: "Siguiente",
                sPrevious: "Anterior"
            }
        }
    });

    $('#btnnuevo_usuario').on('click', function(){
        $('#usuario_form')[0].reset();
        $('#usu_id').val('');
        $('#usu_clave').prop('required', true);
        $('#ayuda_clave').text('Obligatoria para crear el usuario.');
        $('#titulo_usuario').text('Nuevo usuario');
        $('#modalusuario').modal('show');
    });

    $('#usuario_form').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: "../../controller/usuario.php?op=guardaryeditar",
            type: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respuesta){
                if (!respuesta.success) {
                    Swal.fire('Error', respuesta.message || 'No se pudo guardar el usuario.', 'error');
                    return;
                }

                $('#usuario_form')[0].reset();
                $('#modalusuario').modal('hide');
                tablaUsuarios.ajax.reload();
                Swal.fire('Listo', respuesta.message, 'success');
            },
            error: function(xhr){
                console.error(xhr.responseText);
                var mensaje = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'No se pudo guardar el usuario.';
                Swal.fire('Error', mensaje, 'error');
            }
        });
    });
});

function editarUsuario(usu_id){
    $.ajax({
        url: "../../controller/usuario.php?op=mostrar",
        type: "POST",
        data: {
            usu_id: usu_id,
            csrf_token: $('#csrf_token').val()
        },
        dataType: "json",
        success: function(respuesta){
            if (!respuesta.success) {
                Swal.fire('Error', respuesta.message || 'No se encontró el usuario.', 'error');
                return;
            }

            $('#usuario_form')[0].reset();
            $('#usu_id').val(respuesta.data.usu_id);
            $('#usu_nom').val(respuesta.data.usu_nom);
            $('#usu_sesion').val(respuesta.data.usu_sesion);
            $('#usu_clave').prop('required', false).val('');
            $('#ayuda_clave').text('Deja este campo vacío para conservar la contraseña actual.');
            $('#titulo_usuario').text('Editar usuario');
            $('#modalusuario').modal('show');
        },
        error: function(xhr){
            console.error(xhr.responseText);
            Swal.fire('Error', 'No se pudo cargar el usuario.', 'error');
        }
    });
}

function eliminarUsuario(usu_id){
    Swal.fire({
        title: '¿Eliminar usuario?',
        text: 'El usuario quedará inactivo y no aparecerá en el listado.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(function(resultado){
        if (!resultado.isConfirmed) {
            return;
        }

        $.ajax({
            url: "../../controller/usuario.php?op=eliminar",
            type: "POST",
            data: {usu_id: usu_id},
            dataType: "json",
            success: function(respuesta){
                if (!respuesta.success) {
                    Swal.fire('Error', respuesta.message || 'No se pudo eliminar el usuario.', 'error');
                    return;
                }

                tablaUsuarios.ajax.reload();
                Swal.fire('Eliminado', respuesta.message, 'success');
            },
            error: function(xhr){
                console.error(xhr.responseText);
                Swal.fire('Error', 'No se pudo eliminar el usuario.', 'error');
            }
        });
    });
}
