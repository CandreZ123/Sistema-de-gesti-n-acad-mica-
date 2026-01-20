<?php
       //session_start();

       if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
        $codigo = $_SESSION["Codigo"];
        //include '../admin/conexion.php';
        include $_SERVER['DOCUMENT_ROOT'] . "/Proyecto SIAD/admin/conexion.php";


        
        $recibidas = mysqli_num_rows(mysqli_query($conexion, "
        SELECT entrega_tareas.idEntregaTareas as id, 
               entrega_tareas.CodigoTareaDocente as CodigoDocente, 
               asignaturas.NombreAsignatura as Asignatura, 
               entrega_tareas.Descripcion as Descripcion,  
               entrega_tareas.CodigoEnvioTarea as CodigoTarea, 
               entrega_tareas.Archivo as Archivo,
               estudiantes.NombresEstudiante as Nombres_Estudiante
        FROM entrega_tareas 
        INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante
        INNER JOIN asignaciones ON entrega_tareas.idAsignatura = asignaciones.idAsignatura
        INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura
        WHERE asignaciones.idDocente = '$codigo'
    "));
        $enviadas = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM planificacion_tareas where idAsignatura "));
        $didactico = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM material_didactico where CodigoMaterial "));
        $evaluaciones = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM evaluaciones where asignatura_id "));
        $mensajes = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM mensajes where idMensaje "));
        $publicaciones = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM publicaciones where id "));
?>

<div class="col-md-3">
                <div class="list-group">
                    <a class="list-group-item active list-group-item-success">Catalogo del Directivo</a>
                    
    
    
    <a href="/Proyecto SIAD/directivos/mensajes.php" class="list-group-item"> 
        <i class="glyphicon glyphicon-pencil"></i>   &nbsp;&nbsp; Mensajes
        <span class="label label-warning pull-right"><?php echo $mensajes ?></span>      
    </a>
         
    <a href="/Proyecto SIAD/directivos/cambiar_foto.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-user"></i>   &nbsp;&nbsp; Cambiar Foto
     </a>
         
     <a href="/Proyecto SIAD/directivos/pantalla_reportes.php" class="list-group-item"> 
            <i class="fa fa-bar-chart"></i>   &nbsp;&nbsp; Pantalla de Reportes
    </a>
       <a href="/Proyecto SIAD/directivos/publicaciones.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-list-alt"></i>   &nbsp;&nbsp; Publicaciones
            <span class="label label-warning pull-right"><?php echo $publicaciones ?></span>
    </a>
                 

   </div>
</div>