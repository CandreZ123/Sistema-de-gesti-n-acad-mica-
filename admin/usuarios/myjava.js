$(document).ready(pagination(1));

$(function () {
  $('#nuevo-producto').on('click', function () {
    $('#formulario')[0].reset();
    $('#pro').val('Registro');
    $('#edi').hide();
    $('#reg').show();
    $('#registra-datos').modal({
      show: true,
      backdrop: 'static'
    });
  });

 $('#bs-prod').on('keyup',function(){
		var dato = $('#bs-prod').val();
		var url = 'usuarios/busca_usuario.php';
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


function agregarRegistro() {
  var url = 'usuarios/agrega_usuario.php';
  $.ajax({
    type: 'POST',
    url: url,
    data: $('#formulario').serialize(),
    success: function (registro) {
      if ($('#pro').val() == 'Registro') {
        $('#formulario')[0].reset();
        $('#mensaje').addClass('bien').html('✅ Registro completado con éxito').show(200).delay(2500).hide(200);
        $('#agrega-registros').html(registro);
      } else {
        $('#mensaje').addClass('bien').html('✏️ Edición completada con éxito').show(200).delay(2500).hide(200);
        $('#agrega-registros').html(registro);
      }
    }
  });
  return false;
}

function eliminarRegistro(id) {
  var url = 'usuarios/elimina_usuario.php';
  var pregunta = confirm('¿Está seguro de eliminar este Registro?');
  if (pregunta == true) {
    $.ajax({
      type: 'POST',
      url: url,
      data: 'id=' + id,
      success: function (registro) {
        $('#agrega-registros').html(registro);
      }
    });
  }
  return false;
}

function editarRegistro(id) {
  $('#formulario')[0].reset();
  var url = 'usuarios/edita_usuario.php';
  $.ajax({
    type: 'POST',
    url: url,
    data: 'id=' + id,
    success: function (valores) {
      var datos = eval(valores);

      $('#reg').hide();
      $('#edi').show();
      $('#pro').val('Edicion');
      $('#id-registro').val(id);

      // Campos que sí existen en tu tabla
      $('#nombre').val(datos[0]);
      $('#pass').val(""); // SIEMPRE vacío (no mostrar hash)
      $('#nivel').val(datos[2]);
      $('#codigo').val(datos[3]);

      $('#registra-datos').modal({
        show: true,
        backdrop: 'static'
      });
    }
  });
  return false;
}

function pagination(partida) {
  var url = 'usuarios/paginar_usuario.php';
  $.ajax({
    type: 'POST',
    url: url,
    data: 'partida=' + partida,
    success: function (data) {
      var array = eval(data);
      $('#agrega-registros').html(array[0]);
      $('#pagination').html(array[1]);
    }
  });
  return false;
}
