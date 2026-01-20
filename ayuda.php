<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>ITST Zapatoca</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
       <link rel="shortcut icon" href="imagenes/Logo_ITST.png" type="image/x-icon">

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>

</head>

<body>

<?php include('includes/menuPublico.php') ?>
    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
      <div class="row">
        <br><br><br>
            <div class="col-lg-12">
                <h1 class="page-header">Ayuda
                </h1>
                <ol class="breadcrumb">
                    <li><a href="index.php">Inicio</a>
                    </li>
                    <li class="active">Ayuda</li>
                </ol>
            </div>
        </div>
     
<div class="manual-flex">
  <div class="manual-item">
    <h3>Plan institucional para matrícula</h3>
    <img src="imagenes/manual.png" alt="Manual 1">
    <form action="includes/help.php" method="post" target="_blank">
      <input type="submit" value="Estudiantes nuevos y antiguos" class="btn btn-primary">
    </form>
  </div>

  <div class="manual-item">
    <h3>Requisitos matrícula</h3>
    <img src="imagenes/manual.png" alt="Manual 2">
    <form action="includes/help1.php" method="post" target="_blank">
      <input type="submit" value=" Estudiantes nuevos" class="btn btn-primary">
    </form>
  </div>
</div>
        
        
        <br><br><br><br><br><br>
        <!-- /.row -->
        <hr>
    </div>
    <br>
  <?php
  
   include('includes/footer.php');
 ?>

 <style>
  .manual-flex {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 40px;
  margin-top: 30px;
}

.manual-item {
  background-color: #f9f9f9;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  text-align: center;
  width: 300px;
  transition: transform 0.3s ease;
}

.manual-item:hover {
  transform: scale(1.03);
}

.manual-item img {
  width: 100%;
  height: 200px;
  object-fit: contain;
  margin-bottom: 15px;
}

.manual-item h3 {
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  font-size: 1.2rem;
  margin-bottom: 10px;
}

.manual-item .btn {
  background-color: #2c3e50;
  color: #fff;
  border: none;
  padding: 10px 15px;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.manual-item .btn:hover {
  background-color: #34495e;
}

@media (max-width: 700px) {
  .manual-flex {
    flex-direction: column;
    align-items: center;
  }

  .manual-item {
    width: 90%;
  }
}

</style>
</body>

</html>
