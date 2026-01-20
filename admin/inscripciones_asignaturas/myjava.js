$(document).ready(pagination(1));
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
		var url = 'inscripciones_asignaturas/busca_inscripcion_asignatura.php';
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
	var url = 'inscripciones_asignaturas/agrega_numeroA.php';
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
function eliminarRegistro(id) {
    var url = 'inscripciones_asignaturas/elimina_numeroA.php';
    var pregunta = confirm('¿Está seguro de eliminar este Registro?');
    
    if (pregunta) {
		console.log('ID a eliminar: ' + id);  // Verificar que se está enviando el ID correcto
        $.ajax({
            type: 'POST',
            url: url,
            data: { id: id },
            dataType: 'html', // Asegúrate que esperas HTML
            beforeSend: function() {
                // Opcional: mostrar carga
                $('#agrega-registros').html('<p>Cargando...</p>');
            },
            success: function(registro) {
                $('#agrega-registros').html(registro);
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX:", status, error);
                alert("Error al eliminar. Ver consola para detalles.");
            }
        });
    }
}

function editarRegistro(id) {
	$('#formulario')[0].reset();
	var url = 'inscripciones_asignaturas/edita_numeroA.php';

	$.ajax({
		type: 'POST',
		url: url,
		data: 'id=' + id,
		success: function(valores) {
			var datos = JSON.parse(valores);
			$('#reg').hide();
			$('#edi').show();
			$('#pro').val('Edicion');
			$('#id-registro').val(id);
			$('#carrera').val(datos[0]);
			$('#asignatura').val(datos[1]);
			$('#estudiante').val(datos[2]);
			$('#fecha').val(datos[3]);
			$('#observaciones').val(datos[4]);

			$('#registra-datos').modal({
				show: true,
				backdrop: 'static'
			});
		}
	});
}


function pagination(partida){
	var url = 'inscripciones_asignaturas/paginar_inscripcion_asignatura.php';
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