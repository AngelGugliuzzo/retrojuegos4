

<?php
require_once "data/productos.php";

$id = isset($_GET['id']) ? $_GET['id'] : FALSE;

$retroJuego = juegos_x_id($id);

?>



<div class="row">
    <?php if (isset($retroJuego)) { ?>
        <h1 class="text-center my-5"> </h1>

        <div class="col">
            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="img/<?= $retroJuego['portada'] ?>" class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">


                            <h5 class="card-title fs-2 text-primary"><?= $retroJuego['titulo'] ?></h5>
                            <p class="card-text"><?= $retroJuego['bajada'] ?></p>
                        <p class="card-text"> <span class="fw-bold">Consola:</span><?= $retroJuego['consola'] ?> </p>
                        <p class="card- text"><span class="fw-bold">Categoria:</span><?= $retroJuego['categoria'] ?></p>
                    <p class="card-text">#<?= $retroJuego ['titulo']?></p>
                    </div>

                    <h2 class="text-center">Puntuacion:</h2>       

                    <div class="d-flex justify-content-center">

                    <div style="width:50px;height: 50px;" class="col-3 bg-success rounded-circle d-flex justify-content-center align-items-center">
                        <p class="fs-4 fw-bold p-5 text-white"><?=$retroJuego['puntuacion']?></p>

                    </div>



                    </div>


                        <div class="card-body">
                          
                            <a href="index.php?sec=contacto" class="btn btn-danger w-100 fw-bold">Consultar</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    <?php } else { ?>
        <h2 class="text-center m-5 text-danger">No se encontro el retrojuego deseado</h2>
    <?php }  ?>


</div>


