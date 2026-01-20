$(document).ready(function() {
    // Configuración de la búsqueda
    $('#asignatura').on('keyup', function() {
        var searchTerm = $(this).val().trim();
        
        // Muestra loading
        $('#agrega-registros').html('<tr><td colspan="6" class="text-center"><i class="fa fa-spinner fa-spin"></i> Buscando...</td></tr>');
        
        // Ruta ABSOLUTAMENTE CORRECTA según tu estructura
        var url = '/Proyecto SIAD/docentes/entrega_tareas_estudiantes/busca_entrega_tarea.php';
        
        $.ajax({
            type: 'POST',
            url: url,
            data: { 
                busqueda: searchTerm,
                codigo_docente: $('#codigo-docente').val() // Asegúrate de tener este campo
            },
            success: function(response) {
                $('#agrega-registros').html(response);
            },
            error: function(xhr, status, error) {
                console.error("Error en búsqueda:", error);
                $('#agrega-registros').html('<tr><td colspan="6">Error al cargar los datos. Ruta intentada: '+url+'</td></tr>');
            }
        });
    });
});
// Función para agregar/editar registro
function agregarRegistro() {
    var url = $('#pro').val() === 'Registro' 
        ? 'material_didactico/agrega_material.php' 
        : 'material_didactico/edita_material.php';
    
    $.ajax({
        type: 'POST',
        url: url,
        data: $('#formulario').serialize(),
        success: function(registro) {
            var mensaje = $('#pro').val() === 'Registro' 
                ? 'Registro completado con éxito' 
                : 'Edición completada con éxito';
            
            $('#mensaje').addClass('bien').html(mensaje).show(200).delay(2500).hide(200);
            $('#agrega-registros').html(registro);
            $('#formulario')[0].reset();
            $('#registra-datos').modal('hide');
        },
        error: function(xhr, status, error) {
            console.error("Error al guardar: " + error);
            $('#mensaje').addClass('error').html('Error al procesar la solicitud').show(200).delay(2500).hide(200);
        }
    });
    return false;
}

// Función para eliminar registro
function eliminarRegistro(id) {
    if(!confirm('¿Está seguro de eliminar este registro?')) {
        return false;
    }
    
    $.ajax({
        type: 'POST',
        url: 'material_didactico/elimina_material.php',
        data: { id: id },
        success: function(registro) {
            $('#agrega-registros').html(registro);
            $('#mensaje').addClass('bien').html('Registro eliminado con éxito').show(200).delay(2500).hide(200);
        },
        error: function(xhr, status, error) {
            console.error("Error al eliminar: " + error);
            $('#mensaje').addClass('error').html('Error al eliminar el registro').show(200).delay(2500).hide(200);
        }
    });
    return false;
}

// Función para editar registro
function editarRegistro(id) {
    $.ajax({
        type: 'POST',
        url: 'material_didactico/edita_material.php',
        data: { id: id },
        dataType: 'json',
        success: function(datos) {
            if(datos) {
                $('#formulario')[0].reset();
                $('#reg').hide();
                $('#edi').show();
                $('#pro').val('Edicion');
                $('#id-registro').val(id);
                
                // Llenar campos del formulario
                $('#nombre').val(datos.nombre || '');
                $('#docente').val(datos.docente || '');
                $('#asignatura').val(datos.asignatura || '');
                $('#grupo').val(datos.grupo || '');
                $('#turno').val(datos.turno || '');
                $('#horario').val(datos.horario || '');
                $('#estado').val(datos.estado || '');
                $('#numero').val(datos.numero || '');
                
                $('#registra-datos').modal({
                    show: true,
                    backdrop: 'static'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar datos: " + error);
            $('#mensaje').addClass('error').html('Error al cargar datos para edición').show(200).delay(2500).hide(200);
        }
    });
    return false;
}

// Función para paginación
function pagination(partida) {
    $.ajax({
        type: 'POST',
        url: 'entrega_tareas_estudiantes/paginar_entrega_tarea.php',
        data: { partida: partida },
        dataType: 'json',
        success: function(data) {
            if(data && data.length >= 2) {
                $('#agrega-registros').html(data[0]);
                $('#pagination').html(data[1]);
            }
        },
        error: function(xhr, status, error) {
            console.error("Error en paginación: " + error);
        }
    });
    return false;
}