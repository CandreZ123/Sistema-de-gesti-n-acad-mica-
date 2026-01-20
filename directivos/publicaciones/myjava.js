/*$(document).ready(pagination(1));
$(function(){
	$('#nuevo-producto').on('click',function(){
		$('#formulario')[0].reset();
		$('#pro').val('Registro');
		$('#edi').hide();
		$('#reg').show();
		$('#registra-datos').modal({
			show:true,
			backdrop:'static'
		});
	});	
	$('#bs-prod').on('keyup',function(){
		var dato = $('#bs-prod').val();
		var url = 'mensajes/busca_mensaje.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});	
});
function agregarRegistro(){
	var url = 'mensajes/agrega_cuatrimestre.php';
	$.ajax({
		type:'POST',
		url:url,
		data:$('#formulario').serialize(),
		success: function(registro){
			if ($('#pro').val() == 'Registro'){
			$('#formulario')[0].reset();
			$('#mensaje').addClass('bien').html('Registro completado con exito').show(200).delay(2500).hide(200);
			$('#agrega-registros').html(registro);
			return false;
			}else{
			$('#mensaje').addClass('bien').html('Edicion completada con exito').show(200).delay(2500).hide(200);
			$('#agrega-registros').html(registro);
			return false;
			}
		}
	});
	return false;
}
function eliminarRegistro(id){
	var url = 'mensajes/elimina_mensaje.php';
	var pregunta = confirm('¿Esta seguro de eliminar este Registro?');
	if(pregunta==true){
		$.ajax({
		type:'POST',
		url:url,
		data:'id='+id,
		success: function(registro){
			$('#agrega-registros').html(registro);
			return false;
		}
	});
	return false;
	}else{
		return false;
	}
}
function editarRegistro(id){
	$('#formulario')[0].reset();
	var url = 'mensajes/edita_cuatrimestre.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'id='+id,
		success: function(valores){
				var datos = eval(valores);
				$('#reg').hide();
				$('#edi').show();
				$('#pro').val('Edicion');
				$('#id-registro').val(id);
				$('#nombre').val(datos[0]);
				$('#registra-datos').modal({
					show:true,
					backdrop:'static'
				});
			return false;
		}
	});
	return false;
}

function pagination(partida){
	var url = 'mensajes/paginar_cuatrimestre.php';
	$.ajax({
		type:'POST',
		url:url,
		data:'partida='+partida,
		success:function(data){
			var array = eval(data);
			$('#agrega-registros').html(array[0]);
			$('#pagination').html(array[1]);
		}
	});
	return false;
}
*/
$(document).ready(function() {
    // Función para renderizar filas de publicaciones
    function renderizarPublicacion(pub) {
        return `
        <tr id="pub-${pub.id}">
            <td>${pub.autor}</td>
            <td class="titulo">${pub.titulo}</td>
            <td class="contenido">${pub.contenido.substring(0, 50)}${pub.contenido.length > 50 ? '...' : ''}</td>
            <td class="tipo">${pub.tipo || 'General'}</td>
            <td>${pub.fecha}</td>
            <td class="archivo" data-archivo="${pub.archivo || ''}">
                ${pub.archivo ? 
                    `<a href="${pub.archivo}" target="_blank" class="btn btn-xs btn-info">
                        <i class="fa fa-eye"></i> Ver
                    </a>` : 
                    '<span class="text-muted">Ninguno</span>'}
            </td>
            <td>
                <div class="btn-group btn-group-xs">
                    <button class="btn btn-warning btn-editar" data-id="${pub.id}">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-eliminar" data-id="${pub.id}">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>`;
    }

    // Modal de edición (dinámico)
    const modalEdicion = `
    <div class="modal fade" id="modalEditarPublicacion" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-edit"></i> Editar Publicación</h4>
                </div>
                <div class="modal-body">
                    <form id="formEditarPublicacion" method="POST" enctype="multipart/form-data">
                        <input type="hidden" id="editar_id" name="id">
                        <div class="form-group">
                            <label>Título:</label>
                            <input type="text" class="form-control" id="editar_titulo" name="titulo" required>
                        </div>
                        <div class="form-group">
                            <label>Contenido:</label>
                            <textarea class="form-control" id="editar_contenido" name="contenido" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Archivo actual:</label>
                            <div id="archivo-actual" class="well well-sm"></div>
                            <label>Cambiar archivo (opcional):</label>
                            <input type="file" class="form-control" id="editar_archivo" name="imagen">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>`;
    
    $('body').append(modalEdicion);

    // Envío del formulario de creación
    $('#formCrearPublicacion').on('submit', function(e) {
        e.preventDefault();
        procesarFormulario($(this), '/Proyecto SIAD/directivos/publicaciones/crear_mensaje.php', 'Publicación creada con éxito');
    });

    // Envío del formulario de edición
    $('#formEditarPublicacion').on('submit', function(e) {
        e.preventDefault();
        procesarFormulario($(this), '/proyecto SIAD/directivos/publicaciones/editar_publicacion.php', 'Publicación actualizada');
    });

    // Función genérica para procesar formularios
    function procesarFormulario(form, url, mensajeExito) {
        var formData = new FormData(form[0]);
        var btn = form.find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Procesando...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function(response) {
            if(response.status === 'success') {
                form.closest('.modal').modal('hide');
                form[0].reset();
                
                if(url.includes('editar')) {
                    $('#pub-'+response.publicacion.id).replaceWith(renderizarPublicacion(response.publicacion));
                } else {
                    if($('#tabla-publicaciones').length) {
                        $('#tabla-publicaciones tbody').prepend(renderizarPublicacion(response.publicacion));
                    } else {
                        $('#agrega-registros').html(`
                            <table id="tabla-publicaciones" class="table table-striped">
                                <thead>...</thead>
                                <tbody>
                                    ${renderizarPublicacion(response.publicacion)}
                                </tbody>
                            </table>
                        `);
                    }
                }
                
                actualizarContador(url.includes('editar') ? 0 : 1);
                swal("Éxito", mensajeExito, "success");
            }
        }).fail(function(xhr) {
            swal("Error", "Ocurrió un error: " + xhr.statusText, "error");
        }).always(function() {
            btn.prop('disabled', false).html(form.find('[type="submit"]').html());
        });
    }

    $(document).on('click', '.btn-editar', function() {
        const id = $(this).data('id');
        console.log("ID a enviar:", id);
    
        $.ajax({
            url: '/proyecto SIAD/directivos/publicaciones/editar_publicacion.php',
            type: 'POST',
            dataType: 'json',
            data: { id: id },
            success: function(response) {
                console.log("Respuesta del servidor:", response);
    
                if (response.status === 'success') {
                    const mensaje = response.data;
                    $('#edit-id').val(mensaje.id);
                    $('#edit-titulo').val(mensaje.titulo);
                    $('#edit-contenido').val(mensaje.contenido);
    
                    // Mostrar imagen si existe
                    if (mensaje.imagen && mensaje.imagen !== '') {
                        $('#edit-archivo').after(`<p id="archivo-actual"><a href="/proyecto SIAD/directivos/${mensaje.imagen}" target="_blank">Ver imagen actual</a></p>`);
                    } else {
                        $('#archivo-actual').remove();
                    }
    
                    $('#modalEditarPublicacion').modal('show');
                } else {
                    alert('Error al obtener los datos: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX:", error);
                console.log("Respuesta:", xhr.responseText);
                alert('Ocurrió un error al obtener los datos.');
            }
        });
    });

    function actualizarContador(incremento) {
        var $contador = $('#contador-registros');
        $contador.text(parseInt($contador.text()) + incremento);
    }
});
