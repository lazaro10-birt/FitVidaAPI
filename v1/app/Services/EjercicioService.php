<?php 

//Aplica la logica de negocio.

require_once __DIR__ . '/EjercicioDataHandler.php';//Luego llamamos a la clase que gestiona el csv.
require_once __DIR__ . '/../Models/Ejercicio.php';//Luego llamamos a la clase que representa un ejercicio.



class EjercicioService{

    private $dataHandler;

    public function __construct(){
        $this->dataHandler = new EjercicioDataHandler();
    
    }

    public function obtenerTodos(){
        $filas = $this->dataHandler->obtenerTodos();//llamamos al metodo obtenerTodos de la clase EjercicioDataHandler para obtener todas las filas del csv.
        $ejercicios = [];//Creamos un array vacio para almacenar los ejercicios.
        foreach($filas as $fila){
            $ejercicios[] = new Ejercicio(
                $fila[0],//id
                $fila[1],//nombre
                $fila[2]//descripcion
            );
        }
        return $ejercicios;
    }

    public function obtenerPorId($id){
        $fila = $this->dataHandler->obtenerPorId($id);//llamamos al metodo obtenerPorId de la clase EjercicioDataHandler para obtener la fila del csv que corresponde al id que buscamos.
        if($fila === null){
            return null;
        }
        return new Ejercicio(
            $fila[0],//id
            $fila[1],//nombre
            $fila[2]//descripcion
        );
    }

    public function crear($nombre, $descripcion){

        $ejercicios = $this->obtenerTodos();//llamamos al metodo obtenerTodos de la clase EjercicioService para obtener todos los ejercicios.

        $ids = [];//Creamos un array vacio para almacenar los ids de los ejercicios.

        foreach($ejercicios as $ejercicio){//hacemos un recorrido por todos los ejercicios para obtener sus ids.
            $ids[] = $ejercicio->getId();
        }

        if(empty($ids)){
            $id = 1;
        } else {
            $id = max($ids) + 1;
        }
        
        $nuevoEjercicio = new Ejercicio($id, $nombre, $descripcion);//Creamos un nuevo objeto de la clase Ejercicio con los datos que recibimos como parametro.
        $guardado = $this->dataHandler->crear($nuevoEjercicio);//llamamos al metodo crear de la clase EjercicioDataHandler para guardar el nuevo ejercicio en el csv.

        if($guardado){
            return $nuevoEjercicio;
        } else {
            return null;
        }
    }

    public function actualizar($id, $nombre, $descripcion){
        $ejercicioExistente = $this->obtenerPorId($id);//llamamos al metodo obtenerPorId de la clase EjercicioService para obtener el ejercicio que queremos actualizar.

        if($ejercicioExistente === null){//si el ejercicio no existe, devolvemos null.
            return null;
        }

        $actualizado = $this->dataHandler->actualizar($id, $nombre, $descripcion);//llamamos al metodo actualizar de la clase EjercicioDataHandler para actualizar el ejercicio en el csv.

        if($actualizado){
            return new Ejercicio($id, $nombre, $descripcion);
        } else {
            return null;
        }
    }

    public function eliminar($id){
        $ejercicioExistente = $this->obtenerPorId($id);//llamamos al metodo obtenerPorId de la clase EjercicioService para obtener el ejercicio que queremos eliminar.

        if($ejercicioExistente === null){//si el ejercicio no existe, devolvemos null.
            return null;
        }
        $eliminado = $this->dataHandler->eliminar($id);//llamamos al metodo eliminar de la clase EjercicioDataHandler para eliminar el ejercicio del csv.
        
        return $eliminado;
    }
}