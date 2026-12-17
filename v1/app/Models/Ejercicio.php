<?php
//Representa un ejercicio.

class Ejercicio{ 
    //Vamos a crear las tres variables y q sean privada para q solo se pueda acceder los metodos de la clase.

    private $id;
    private $nombre;
    private $descripcion;

    public function __construct($id, $nombre, $descripcion){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    public function getId(){
        return $this->id;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getDescripcion(){
        return $this->descripcion;
    }

}