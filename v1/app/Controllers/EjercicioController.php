<?php

//Gestiona las peticiones y respuesta 

require_once __DIR__ . '/../Services/EjercicioService.php';//Cargamos el archivo del Service.

class EjercicioController {

    private $service;

    public function __construct(){
        $this->service = new EjercicioService();
    }

    public function obtenerTodos() {

        header('Content-Type: application/json; charset=utf-8');
        http_response_code(200);

        $ejercicios = $this->service->obtenerTodos();

        $datos = [];
        foreach ($ejercicios as $ejercicio){
            $datos[] = [
                "id" => $ejercicio->getId(),
                "nombre" => $ejercicio->getNombre(),
                "descripcion" => $ejercicio->getDescripcion()
            ];

        }
        

        $respuesta =  [
        "status" => "success",
        "code" => 200,
        "message" => "Ejercicios obtenidos correctamente",
        "data" => $datos
        ];

        echo json_encode($respuesta);
    }

    public function obtenerPorId($id){
        header('Content-Type: application/json; charset=utf-8');
        $ejercicio = $this->service->obtenerPorId($id);        

        if($ejercicio === null){
            http_response_code(404);

            $respuesta = [
                "status" => "error",
                "code" => 404,
                "message" => "Ejercicio no encontrado",
                "data" => null
            ];

            echo json_encode($respuesta);
            return;
        }

        http_response_code(200);
        $respuesta =  [
        "status" => "success",
        "code" => 200,
        "message" => "Ejercicio obtenido correctamente",
        "data" => [
            "id" => $ejercicio->getId(),
            "nombre" => $ejercicio->getNombre(),
            "descripcion" => $ejercicio->getDescripcion()
        ]
        ];

        echo json_encode($respuesta);
    }

    public function crear(){
        header('Content-Type: application/json; charset=utf-8');

        $datos = json_decode(file_get_contents('php://input'), true);

        if(is_array($datos) && isset($datos['nombre']) && isset($datos['descripcion'])) {
            $ejercicio = $this->service->crear(
                $datos['nombre'],
                $datos['descripcion']
            );
            if($ejercicio !== null){
                http_response_code(201);

                $respuesta = [
                "status" => "success",
                "code" => 201,
                "message" => "Ejercicio creado correctamente",
                "data" => [
                    "id" => $ejercicio->getId(),
                    "nombre" => $ejercicio->getNombre(),
                    "descripcion" => $ejercicio->getDescripcion()
                ]
            ];
            }else{
                http_response_code(500);
                $respuesta = [
                    "status" => "error",
                    "code" => 500,
                    "message" => "Error al crear el ejercicio",
                    "data" => null
                ];
            }
            
        } else {
            http_response_code(400);
            $respuesta = [
                "status" => "error",
                "code" => 400,
                "message" => "Datos inválidos para crear el ejercicio",
                "data" => null
            ];
        }
        echo json_encode($respuesta);
    }

    public function actualizar($id){
        header('Content-Type: application/json; charset=utf-8');

        $datos = json_decode(file_get_contents('php://input'), true);

        if(is_array($datos) && isset($datos['nombre']) && isset($datos['descripcion'])) {
            $ejercicio = $this->service->actualizar($id, $datos['nombre'], $datos['descripcion']);//llamamos al metodo actualizar de la clase EjercicioService para actualizar el ejercicio con los datos que recibimos como parametro.
            
        if($ejercicio !== null){

        http_response_code(200);
        $respuesta = [
            "status" => "success",
            "code" => 200,
            "message" => "Ejercicio actualizado correctamente",
            "data" => [
                "id" => $id,
                "nombre" => $datos['nombre'],
                "descripcion" => $datos['descripcion']
            ]
        ];
        }else{
            http_response_code(404);
            $respuesta = [
                "status" => "error",
                "code" => 404,
                "message" => "Ejercicio no encontrado",
                "data" => null
            ];
        }
        }
        else {
            http_response_code(500);
            $respuesta = [
                "status" => "error",
                "code" => 500,
                "message" => "Error al actualizar el ejercicio",
                "data" => null
            ];
        }
        echo json_encode($respuesta);
    }

    public function eliminar($id){

        $eliminado = $this->service->eliminar($id);//llamamos al metodo eliminar de la clase EjercicioService para eliminar el ejercicio con el id que recibimos como parametro.

        if($eliminado === null){
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(404);

            $respuesta = [
                "status" => "error",
                "code" => 404,
                "message" => "Ejercicio no encontrado",
                "data" => null
            ];

            echo json_encode($respuesta);      
        }
        elseif($eliminado){
            http_response_code(204);
        }
        else{
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);

            $respuesta = [
                "status" => "error",
                "code" => 500,
                "message" => "Error al eliminar el ejercicio",
                "data" => null
            ];
            echo json_encode($respuesta);
        }       
        
    }
}