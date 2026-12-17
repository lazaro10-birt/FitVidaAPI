<?php   

//Gestiona el CSV.

class EjercicioDataHandler{

    public function obtenerTodos(){

        $ruta = __DIR__ . '/../../data/ejercicios.csv';
        $archivo = fopen($ruta, 'r');

        if($archivo === false){// Si no se puede abrir el archivo, devolvemos false.
            return [];
        }

        $ejercicios = [];//Creamos un array vacio para almacenar los ejercicios.

        fgetcsv($archivo);

        while (($fila = fgetcsv($archivo)) !== false) {
            $ejercicios[] = $fila;
        }

        fclose($archivo);

        return $ejercicios;

    }

    public function obtenerPorId($id){
        $ruta = __DIR__ . '/../../data/ejercicios.csv';
        $archivo = fopen($ruta, 'r');

        if($archivo === false){
            return null;
        }

        fgetcsv($archivo); // Saltar la fila de encabezados

        while (($fila = fgetcsv($archivo)) !== false) { //hacemos el recorrido del archivo hasta encontrar el id que buscamos.
            if ($fila[0] == $id) {
                fclose($archivo);
                return $fila;
            }
        }

        fclose($archivo);
        return null;
    }

    public function crear($ejercicio){

        $ruta = __DIR__ . '/../../data/ejercicios.csv';
        
        $contenido = file_get_contents($ruta);

        if($contenido !== false && !str_ends_with($contenido, "\n") && !str_ends_with($contenido, "\r")) {
            file_put_contents($ruta, "\n", FILE_APPEND);
        }


        $archivo = fopen($ruta, 'a');

        if($archivo === false){// Si no se puede abrir el archivo, devolvemos false.
            return false;
        }

        fputcsv($archivo, [//escribimos en el archivo los datos del ejercicio que recibimos como parametro.
            $ejercicio->getId(), 
            $ejercicio->getNombre(), 
            $ejercicio->getDescripcion()]);
        fclose($archivo);
        return true;
    }

    public function actualizar($id, $nombre, $descripcion){
        $ruta = __DIR__ . '/../../data/ejercicios.csv';
        $archivo = fopen($ruta, 'r');


        if($archivo === false){//si no se puede abrir el archivo, lanzamos una excepción.
            return false;
        }

        $filas = [];
        fgetcsv($archivo); // Saltar la fila de encabezados
        $encontrado = false;

        while(($fila = fgetcsv($archivo)) !== false){
            if($fila[0] == $id){
                $fila[1] = $nombre;
                $fila[2] = $descripcion;
                $encontrado = true;
            }
            $filas[] = $fila;
        }
        fclose($archivo);

        if (!$encontrado) {
            return false;
        }
        $archivo = fopen($ruta, 'w');

        if($archivo === false){//si no se puede abrir el archivo, por «devolvemos false
            return false;
        }
        fputcsv($archivo, ["id", "nombre", "descripcion"]);
    
        foreach($filas as $fila){
            fputcsv($archivo, $fila);
            }

        fclose($archivo);
        return true;
        }
        

    public function eliminar($id){
        $ruta = __DIR__ . '/../../data/ejercicios.csv';
        $archivo = fopen($ruta, 'r');

        if($archivo === false){//si no se puede abrir el archivo, lanzamos una excepción.
            return false;
        }

        $filas = [];
        fgetcsv($archivo); // Saltar la fila de encabezados
        $encontrado = false;

        while(($fila = fgetcsv($archivo)) !== false){
            if ($fila[0] != $id){
                $filas[] = $fila;
            } else {
                $encontrado = true;
            }
        }
        fclose($archivo);

        if(!$encontrado){
            return false;
        }

        $archivo = fopen($ruta, 'w');

        if($archivo === false){//si no se puede abrir el archivo, lanzamos una excepción.
            return false;
        }
        fputcsv($archivo, ["id", "nombre", "descripcion"]);

        foreach($filas as $fila){
            fputcsv($archivo, $fila);
        }
        fclose($archivo);
        return true;

    }    
}
