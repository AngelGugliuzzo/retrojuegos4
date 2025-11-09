<?php

$secciones_validas = [

    "home" => [
        "titulo" => "Bienvenidos"
    ],

    "nosotros" => [
        "titulo" => "Nosotros"
    ],

    "contacto" => [
        "titulo" => "contacto"
    ],

    "creditos" => [
        "titulo" => "Creditos"
    ],

    "juegos" => [
        "titulo" => "Accion"
    ],

    "particular" => [
        "titulo" => "Accion"
    ],

    "consolas" => [
        "titulo" => "consolas"
    ],

];



$seccion = isset($_GET['sec']) ? $_GET['sec'] : "home";


if (!array_key_exists($seccion, $secciones_validas)) {
    $vista = "404";
    $titulo = "404 - Página no encontrada";
} else {
    $vista = $seccion;
    $titulo = $secciones_validas[$seccion]['titulo'];
}
// ==========================================================
// AÑADIR ESTA LÍNEA AQUÍ PARA INCLUIR LA CLASE CONEXION
require_once "class/conexion.php";
// AÑADIR ESTA LÍNEA AQUÍ PARA INCLUIR LA CLASE CONSOLA
require_once "class/consola.php"; 
// ==========================================================



?>

<!doctype html>
<html lang="es">

<head>
    <meta char+set="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RetroJuegos - <?= $titulo  ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg " style="background-color:#0D5EA6;" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Retro Games</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="index.php?sec=home">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=nosotros">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=consolas">Consolas</a>
                        </li>


                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categorias</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=accion">Accion</a></li>
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=aventura">Aventura</a></li>
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=pelea">Pelea</a></li>
                            </ul>
                        </li>


                         <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=contacto">Contactenos</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link  text-white" href="index.php?sec=creditos">Creditos</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>













<?php

/*
-------------------------------------------------------------------------------------------------------
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> VOLVER AL FUTURO </title>
  <!--1 link css-->


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!--2 custom css-->
  <link rel="stylesheet" href="css/estilos.css">


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!--favicon-->
  <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">




</head>

<body>

  <body style="background-color: black;">
    <nav class="navbar navbar-expand-lg" style="background-color: #58A0C8 ;">

      <!-- <nav class="navbar navbar-expand-lg bg-body-tertiary"> este es el color cambiar-->


      <div class="container-fluid">



        <a class="navbar-brand"><img src="img/peliculas/vaflog1.jpg" class="d-block w-100" alt="..."> </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">

              <a class="nav-link active" aria-current="page" href="index.php">INICIO</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="peliculas2.php?categoria=peliculas">PELICULAS</a>

            <li class="nav-item">
              <a class="nav-link" href="personajes2.php?categoria=personajes">PERSONAJES</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="vehiculos2.php?categoria=vehiculos">VEHÍCULOS</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="temporales2.php?categoria=temporales">LINEAS TEMPORALES</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="creditos2.php?categoria=creditos">CREDITOS</a>
            </li>


          </ul>


          <form action="busqueda.php" method="GET" class="d-flex" role="search">
            <input class="form-control me-2" type="search" name="q" placeholder="Search" aria-label="Search" />
            <button class="btn btn-outline-success" type="submit">BUSCAR</button>

          </form>
        </div>
      </div>
    </nav>
*/
    ?>
