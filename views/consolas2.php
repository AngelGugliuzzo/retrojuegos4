<?php/
require_once "utils/db_connection.php";
require_once "utils/funciones.php";
$tabla = $_GET["sec"] ? $_GET["sec"]  : FALSE;
//$id = $_GET["id"] ? $_GET["id"] : FALSE;

//$consolas= categoria_particular($conn, $tabla, $id);
$consolas=consolas($conn);

*/
?>

<h1 class="text-center"><?//$tabla?></h1>
<section class="mb-5">
<div class="row">
<?php foreach ($consolas as $c){ ?>
     <div class="container my-4">


<div class="col-4">
        <div class="card mb-4" style="width: 22rem;">
            <img height="400px"  src="img/consolas/<?=$c['imagen']?>" class="card-img-top" alt="">
            <div class="card-body">
                <p class="fs-6 fw-bold text-danger"></p>
                <h5 class="card-title"></h5>
                <p class="card-text"></p>
            </div>
         
            <p class="text-primary"> <b> <?=$c['marca']?> : <?=$c['descripcion']?></b></p>
        </div>
</div>


      </div> <!--class container-->

</div>  <!--  class row-->
</section>
<?php }?>