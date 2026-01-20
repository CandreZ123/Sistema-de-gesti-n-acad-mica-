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
		var url = '/proyecto SIAD/docentes/informe_estudiantes/busca_evaluacionE.php';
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
	var url = '/proyecto SIAD/docentes/informe_estudiantes/agrega_evaluacionE.php';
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
	var url = '/proyecto SIAD/docentes/informe_estudiantes/elimina_evaluacionE.php';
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
    alert("Editar registro con ID: " + id); // <-- Agregar esta línea para probar
    $('#formulario')[0].reset();
    var url = '/proyecto SIAD/docentes/informe_estudiantes/edita_evaluacionE.php';
    $.ajax({
        type:'POST',
        url:url,
        data:'id='+id,
        success: function(valores){
            alert("AJAX ejecutado con éxito"); // <-- Otra alerta de prueba
            var datos = eval(valores);
            $('#reg').hide();
            $('#edi').show();
            $('#pro').val('Edicion');
            $('#id-registro').val(id);
            $('#observaciones').val(datos[0]);
            $('#grupo').val(datos[1]);
            $('#estudiante_id').val(datos[2]);
            $('#asignatura_id').val(datos[3]);
            $('#unidad').val(datos[4]);
            $('#tarea').val(datos[5]);
            $('#puntaje').val(datos[6]);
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
	var url = '/proyecto SIAD/docentes/informe_estudiantes/paginar_evaluacionE.php';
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