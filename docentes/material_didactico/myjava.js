$(document).ready(function() {
    pagination(1);
    
    $('#nuevo-producto').on('click', function() {
        $('#formulario')[0].reset();
        $('#pro').val('Registro');
        $('#edi').hide();
        $('#reg').show();
        $('#registra-datos').modal({
            show: true,
            backdrop: 'static'
        });
    });
    
    $('#bs-prod').on('keyup', function() {
        var dato = $('#bs-prod').val();
        console.log("Dato enviado: " + dato); 
        var url = 'material_didactico/busca_material.php';
        $.ajax({
            type: 'POST',
            url: url,
            data: { dato: dato },
            success: function(datos) {
                $('#agrega-registros').html(datos);
            }
        });
        return false;
    });
    
    // Manejo del formulario de material didáctico con AJAX y FormData
    $('#formulario').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        var url = 'material_didactico/recibirSubida.php';
        var metodo = $('#pro').val() === 'Registro' ? 'Registro' : 'Edición';
        
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    if(data.success) {
                        Swal.fire({
                            title: "Éxito",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(function() {
                            $('#formulario')[0].reset();
                            $('#registra-datos').modal('hide');
                            pagination(1); // Recargar la paginación
                        });
                    } else {
                        mostrarError(data.error);
                    }
                } catch (e) {
                    mostrarError("Error al procesar la respuesta del servidor");
                }
            },
            error: function(xhr, status, error) {
                mostrarError("Error en la comunicación con el servidor: " + error);
            }
        });
    });
});

function mostrarError(mensaje) {
    Swal.fire({
        title: "Error",
        text: mensaje,
        icon: "error",
        confirmButtonText: "Aceptar"
    });
}

function agregarRegistro() {
    var url = 'material_didactico/agrega_material.php';
    $.ajax({
        type: 'POST',
        url: url,
        data: $('#formulario').serialize(),
        success: function(registro) {
            if ($('#pro').val() == 'Registro') {
                $('#formulario')[0].reset();
                $('#mensaje').addClass('bien').html('Registro completado con éxito').show(200).delay(2500).hide(200);
                $('#agrega-registros').html(registro);
            } else {
                $('#mensaje').addClass('bien').html('Edición completada con éxito').show(200).delay(2500).hide(200);
                $('#agrega-registros').html(registro);
            }
            pagination(1); // Actualizar la paginación
            return false;
        }
    });
    return false;
}

function eliminarRegistro(id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción eliminará el material permanentemente",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: 'material_didactico/elimina_material.php',
                data: { id: id },
               success: function(response) {
    if (response.success) {
        Swal.fire({
            title: "Eliminado",
            text: response.message,
            icon: "success",
            confirmButtonText: "Aceptar"
        }).then(() => {
            pagination(1); // Recargar la tabla
        });
    } else {
        Swal.fire({
            title: "Error",
            text: response.error,
            icon: "error",
            confirmButtonText: "Aceptar"
        });
    }
},
error: function(xhr, status, error) {
    Swal.fire({
        title: "Error crítico",
        text: "No se pudo conectar con el servidor: " + error,
        icon: "error",
        confirmButtonText: "Aceptar"
    });
}

            });
        }
    });
}

function editarRegistro(id) {
    $('#formulario')[0].reset();
    var url = 'material_didactico/edita_material.php';
    $.ajax({
        type: 'POST',
        url: url,
        data: 'id=' + id,
        success: function(valores) {
            var datos = eval(valores);
            $('#reg').hide();
            $('#edi').show();
            $('#pro').val('Edicion');
            $('#id-registro').val(id);
            $('#nombre').val(datos[0]);
            $('#docente').val(datos[1]);
            $('#asignatura').val(datos[2]);
            $('#grupo').val(datos[3]);
            $('#turno').val(datos[4]);
            $('#horario').val(datos[5]);
            $('#estado').val(datos[6]);
            $('#numero').val(datos[7]);
            $('#registra-datos').modal({
                show: true,
                backdrop: 'static'
            });
            return false;
        }
    });
    return false;
}

function pagination(partida) {
    var url = 'material_didactico/paginar_material.php';
    $.ajax({
        type: 'POST',
        url: url,
        data: 'partida=' + partida,
        success: function(data) {
            var array = eval(data);
            $('#agrega-registros').html(array[0]);
            $('#pagination').html(array[1]);
        }
    });
    return false;
}
