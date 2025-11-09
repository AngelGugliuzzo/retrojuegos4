<?php

    require_once "data/productos.php";   //exportacion de los datos de la carpeta data

    $claseDeJuego = isset($_GET['ser']) ? $_GET['ser'] : FALSE; //operador ternario, $GET es una veriable global si esta ser, que viene del index, le da true, sino, con la llave  

   //$juego= catalogo_todos_juegos($claseDeJuego);
   $juego= x_clase_juego($claseDeJuego);
   
    

   
    $tituloJuego =  $claseDeJuego ? ucwords($claseDeJuego) : FALSE; //reemplaza los _ por blancos

    /* COUNT: que va encontrar los productos que estan dentro de mi array , >0 trae algun producto */

?>


<h1 class="text-center my-5">Juegos de  <?= $tituloJuego ?> </h1> <!--preguntar-->


<div class="row">
    <?php  if(count($juego)){  ?>
    <?php foreach($juego as  $retroJuego){  ?>
    <div class="col-3">
        <div class="card mb-3">
            <img height="400px" src="img/<?=   $retroJuego['portada'] ?>" class="card-img-top" alt="<?=  $retroJuego['categoria'] ?>">
            <div class="card-body">
               
                <h5 class="card-title fs-3"><?=  ucwords($retroJuego['titulo'] ) ?></h5>
                <p > <span class="fw-bold text-success fs-6 ">Lanzamiento:</span>  <?=   $retroJuego['publicacion'] ?></p>
            </div>
         
            <div class="card-body">

                <a href="index.php?sec=particular&id=<?= $retroJuego['id']  ?>" class="btn btn-danger w-100 fw-bold">Ver mas</a>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php }else{ ?>
        <div class="col-12">
            <h2 class="text-center text-danger mb-5"> No se encontraron mas retrojuegos</h2>
        </div>
    
    <?php } ?>   

</div>