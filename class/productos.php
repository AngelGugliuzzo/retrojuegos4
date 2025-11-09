<?php


/*CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  portada VARCHAR(150) NOT NULL,
  categoria_id INT UNSIGNED NOT NULL,       
  consola VARCHAR(300) NOT NULL,
  titulo VARCHAR(300) NOT NULL,
  publicacion VARCHAR(300) NOT NULL,
  puntuacion INT NOT NULL,
  bajada TEXT NOT NULL,
  PRIMARY KEY (id),
  INDEX idx_categoria_id (categoria_id),
  CONSTRAINT fk_productos_categorias
    FOREIGN KEY (categoria_id)
    REFERENCES categorias(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE); */
            

class Productos{
 protected $id;
 protected $portada;
 protected $categoria_id;     
 protected $consola;
 protected $titulo;
 protected $publicacion;
 protected $puntuacion;
 protected $bajada;
 // PRIMARY KEY (id),
 // INDEX idx_categoria_id (categoria_id),
 // CONSTRAINT fk_productos_categorias
 //   FOREIGN KEY (categoria_id)
 //   REFERENCES categorias(id)
 //   ON DELETE RESTRICT
 //   ON UPDATE CASCADE); 
}
























  public function getId() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->id;
    }




      public function getPortada() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->portada;
    }



      public function getCategoria_id() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->categoria_id;
    }



      public function getConsola() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->consola;
    }


      public function getTitulo() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->titulo;
    }





      public function getPublicacion() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->publicacion;
    }



      public function getPuntuacion() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->puntuacion;
    }



      public function getBajada() //instalar en casa el getter y el setter de roberto, cierro todo , abro de nuevo, y se instala
    {
        return $this->bajada;
    }



            
?>

