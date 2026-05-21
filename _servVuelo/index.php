<?php
require_once 'bd/Basedatos.php';
require_once "./_servVuelo/modelos/PasajeModel.php";
require_once "./_servVuelo/modelos/VueloModel.php";
require_once "./_servVuelo/modelos/PasajeroModel.php";  

@header("Content-type: application/json");

$model = isset($_GET['model']) ? $_GET['model'] : null;

if (!$model) {
    http_response_code(400);
    exit();
}

switch ($model) {
    case 'pasaje':
        atenderPasaje();
        break;
    case 'vuelo':
        atenderVuelo();
        break;
    case 'pasajero':
        atenderPasajero();
        break;
    default:
        http_response_code(400);
        exit();
}

function atenderPasaje()
{
    $pasajeModel = new PasajeModel();


        // Recibe pasaje, recibe objeto
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $post = json_decode(file_get_contents('php://input'), true);
        
        if (!$post) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos inválidos']);
            exit();
        }

        $p = (object) $post;
        $res = $pasajeModel->guardar($p);
        $resul['resultado'] = $res;
        echo json_encode($resul);
        exit();
    }
        //Borrar pasaje
      if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Se requiere id']);
            exit();
        }

        $id = $_GET['id'];
        $res = $pasajeModel->borrarPasaje($id);
        $resul['resultado'] = $res;
        echo json_encode($resul);
        exit();
    }
        //actualizar
    if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
        $post = json_decode(file_get_contents('php://input'), true);
        
        if (!$post) {
            http_response_code(400);
            echo json_encode(['error' => 'Datos inválidos']);
            exit();
        }

        $p = (object) $post;
        $res = $pasajeModel->actualizarPasaje($p);
        $resul['resultado'] = $res;
        echo json_encode($resul);
        exit();
    }

  

    http_response_code(400);
    echo json_encode(['error' => 'Método HTTP no permitido']);
    exit();
}

function atenderVuelo()
{
    $vueloModel = new VueloModel();

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        if (isset($_GET['id'])) {
            $res = $vueloModel->getVuelo($_GET['id']);
            echo json_encode($res);
            exit();
        } else {
            $res = $vueloModel->getAll();
            echo json_encode($res);
            exit();
        }
    }

    http_response_code(400);
    echo json_encode(['error' => 'Para vuelos solo se permite GET']);
    exit();
}

function atenderPasajero()
{
    $pasajeroModel = new PasajeroModel();

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        if (isset($_GET['id'])) {
            $res = $pasajeroModel->getPasajero($_GET['id']);
            echo json_encode($res);
            exit();
        } else {
            $res = $pasajeroModel->getAll();
            echo json_encode($res);
            exit();
        }
    }

    http_response_code(400);
    echo json_encode(['error' => 'Para pasajeros solo se permite GET']);
    exit();
}

http_response_code(400);
echo json_encode(['error' => 'Bad Request']);

