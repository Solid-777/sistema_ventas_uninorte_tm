$(document).ready(function(){
    $.ajax({
        url: "controller/dashboard.php?op=resumen",
        type: "GET",
        dataType: "json",
        success: function(respuesta){
            if (!respuesta.success) {
                mostrarErrorDashboard(respuesta.message || "No se pudo cargar el resumen.");
                return;
            }

            $("#productosRegistrados").text(respuesta.data.registrados);
            $("#productosActivos").text(respuesta.data.activos);
            $("#productosInactivos").text(respuesta.data.inactivos);
        },
        error: function(xhr){
            console.error(xhr.responseText);
            mostrarErrorDashboard("No se pudieron cargar las cantidades de productos.");
        }
    });
});

function mostrarErrorDashboard(mensaje){
    $("#dashboardError").text(mensaje).removeClass("d-none");
    $("#productosRegistrados, #productosActivos, #productosInactivos").text("—");
}
