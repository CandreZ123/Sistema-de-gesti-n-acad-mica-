$(document).ready(function() {
    // Inicializar paginación
    pagination(1);
    
    // Incluir SweetAlert2 si no está incluido
    if (typeof Swal === 'undefined') {
        $('head').append('<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">');
        $('body').append('<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>');
    }

    // Botón nuevo producto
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

    // Búsqueda en tiempo real
    $('#bs-prod').on('keyup', function() {
        var dato = $('#bs-prod').val();
        var url = 'planificacion_tareas/busca_planificacion.php';
        
        $.ajax({
            type: 'POST',
            url: url,
            data: {dato: dato},  // Cambiado a objeto para mejor formato
            beforeSend: function() {
                $('#agrega-registros').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');
            },
            success: function(datos) {
                $('#agrega-registros').html(datos);
            },
            error: function() {
                $('#agrega-registros').html('<div class="alert alert-danger">Error al realizar la búsqueda</div>');
            }
        });
    });

    // Envío del formulario - Versión simplificada
    $("#formulario").on("submit", function(event) {
        event.preventDefault();

        var formData = new FormData(this);
        
        $.ajax({
            type: 'POST',
            url: 'planificacion_tareas/agrega_planificacion.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function() {
                // Operación exitosa silenciosa
                $('#registra-datos').modal('hide');
                pagination(1);
                $('#formulario')[0].reset();
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al guardar los datos'
                });
            }
        });
    });
});

// Función para eliminar registro
function eliminarRegistro(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: "¡No podrá revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            var url = 'planificacion_tareas/elimina_planificacion.php';
            
            $.ajax({
                type: 'POST',
                url: url,
                data: {id: id},  // Cambiado a objeto
                beforeSend: function() {
                    Swal.fire({
                        title: 'Eliminando',
                        html: 'Por favor espere...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function() {
                    Swal.fire(
                        '¡Eliminado!',
                        'El registro ha sido eliminado.',
                        'success'
                    ).then(() => {
                        pagination(1);
                    });
                },
                error: function() {
                    Swal.fire(
                        'Error',
                        'No se pudo eliminar el registro',
                        'error'
                    );
                }
            });
        }
    });
}

// Función para editar registro
function editarRegistro(id) {
    $('#formulario')[0].reset();
    var url = 'planificacion_tareas/edita_planificacion.php';
    
    Swal.fire({
        title: 'Cargando datos',
        html: 'Por favor espere...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        type: 'POST',
        url: url,
        data: {id: id},  // Cambiado a objeto
        success: function(valores) {
            Swal.close();
            try {
                var datos = JSON.parse(valores);
                $('#reg').hide();
                $('#edi').show();
                $('#pro').val('Edicion');
                $('#id-registro').val(id);
                $('#numero').val(datos[0]);
                $('#asignatura').val(datos[1]);
                $('#unidad').val(datos[2]);
                $('#descripcionU').val(datos[3]);
                $('#tarea').val(datos[4]);
                $('#descripcionT').val(datos[5]);
                $('#fecha').val(datos[6]);
                $('#codigo').val(datos[7]);
                
                $('#registra-datos').modal({
                    show: true,
                    backdrop: 'static'
                });
            } catch (e) {
                Swal.fire(
                    'Error',
                    'No se pudieron cargar los datos para editar',
                    'error'
                );
            }
        },
        error: function() {
            Swal.fire(
                'Error',
                'No se pudo conectar al servidor',
                'error'
            );
        }
    });
}

// Función para paginación

function pagination(partida) {
    var url = 'planificacion_tareas/paginar_planificacion.php';
    
    $.ajax({
        type: 'POST',
        url: url,
        data: {partida: partida},
        beforeSend: function() {
            $('#agrega-registros').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');
        },
        success: function(data) {
            try {
                var array = JSON.parse(data);
                if(array && array.length >= 2) {
                    $('#agrega-registros').html(array[0]);
                    $('#pagination').html(array[1]);
                }
            } catch (e) {
                // No mostrar mensaje de error explícito
                console.error('Error al procesar datos:', e);
            }
        },
        error: function(xhr, status, error) {
            // No mostrar mensaje de error al usuario
            console.error('Error en la solicitud:', status, error);
        }
    });
}