<?php

require_once __DIR__ . '/../app/Controllers/EjercicioController.php';

class Router {
    public function iniciar(){
        $controller = new EjercicioController();
        $metodo = $_SERVER['REQUEST_METHOD'];
        $ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $ruta = substr($ruta, strlen($basePath));
        $ruta = rtrim($ruta, '/');

        if($ruta === ''){
            $ruta = '/';
        }

        if($ruta !== '/api/ejercicios' && !str_starts_with($ruta, '/api/ejercicios/')){
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(404);

            $respuesta = [
                "status" => "error",
                "code" => 404,
                "message" => "Ruta no encontrada",
                "data" => null
            ];
            echo json_encode($respuesta);
            return;
        }
        
        $partes = explode("/", $ruta);
        $id = $partes[3] ?? null;


        if(count($partes) !== 3 && count($partes) !== 4 ){
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(404);
            $respuesta = [
                "status" => "error",
                "code" => 404,
                "message" => "Ruta no encontrada",
                "data" => null
            ];
            echo json_encode($respuesta);
            return;
        }

        if($id !== null && !ctype_digit($id)){
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(400);

            $respuesta = [
                "status" => "error",
                "code" => 400,
                "message" => "El ID debe ser numérico",
                "data" => null
            ];
            
            echo json_encode($respuesta);
            return;

        }
        if($metodo === "POST" && $id !== null) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(405);
            
            $respuesta = [
                "status" => "error",
                "code" => 405,
                "message" => "Método no permitido para esta ruta",
                "data" => null
            ];
            echo json_encode($respuesta);
            return;
        }   
        if(($metodo === "PUT" || $metodo === "DELETE") && $id === null) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(405);

            $respuesta = [
                "status" => "error",
                "code" => 405,
                "message" => "Método no permitido para esta ruta",
                "data" => null
            ];
            echo json_encode($respuesta);
            return;
        }   
        if ($metodo === "GET") {
            if ($id === null) {
                $controller->obtenerTodos();
            }else {
                $controller->obtenerPorId($id);
            }    
        }
        elseif($metodo === "PUT"){
            $controller->actualizar($id);
        }

        elseif($metodo === "POST" ){
            $controller->crear();
        }

        elseif ($metodo === "DELETE") {
            $controller->eliminar($id);
        } 
        else{
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(405);
            $respuesta = [
                "status" => "error",
                "code" => 405,
                "message" => "Método HTTP no permitido",
                "data" => null
            ];
            echo json_encode($respuesta);
            
        }    

    }
    
}