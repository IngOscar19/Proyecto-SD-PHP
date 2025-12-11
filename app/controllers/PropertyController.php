<?php
namespace App\controllers;

use App\services\PropertyService;
use Config\Jwt\Jwt; // 👈 CORRECCIÓN: Mayúsculas correctas (antes decia Config\jwt\jwt)

class PropertyController {
    private $service;

    public function __construct() {
        $this->service = new PropertyService();
    }

    // POST /properties
    public function create() {
        $headers = getallheaders(); 
        $headers = array_change_key_case($headers, CASE_LOWER);
        $token = isset($headers['authorization']) ? str_replace('Bearer ', '', $headers['authorization']) : '';

        // Obtenemos los datos del token
        $userData = \Config\Jwt\Jwt::GetData($token); 
        
        if (!$userData) {
            $this->sendResponse(401, ['error' => true, 'msg' => 'No autorizado']);
            return;
        }

        $input = json_decode(file_get_contents("php://input"), true);
        
        // Convertimos a objeto por si acaso
        $userObj = is_object($userData) ? $userData : (object)$userData;

        // 1. Inyectamos el ID (como antes)
        $input['usuario_registro'] = $userObj->id;

        // 2. 👇 INYECTAMOS EL NOMBRE COMPLETO
        // Asumiendo que tu token tiene "nombre" y "apellidos"
        $nombre = isset($userObj->nombre) ? $userObj->nombre : '';
        $apellidos = isset($userObj->apellidos) ? $userObj->apellidos : '';
        
        $input['usuario_nombre'] = trim("$nombre $apellidos");

        // Llamamos al servicio
        $result = $this->service->createProperty($input);
        
        $code = $result['error'] ? 400 : 201;
        $this->sendResponse($code, $result);
    }

    
    public function update() {
        // 1. Obtener Token
        $headers = getallheaders();
        $headers = array_change_key_case($headers, CASE_LOWER);
        $token = isset($headers['authorization']) ? str_replace('Bearer ', '', $headers['authorization']) : '';

        // 2. Obtener Usuario
        $user = Jwt::GetData($token);
        if (!$user) {
            $this->sendResponse(401, ['error' => true, 'msg' => 'No autorizado']);
            return;
        }
        $userId = is_object($user) ? $user->id : $user['id'];

        // 3. Obtener Datos
        $input = json_decode(file_get_contents("php://input"), true);

        // 4. Llamar al servicio
        $result = $this->service->updateProperty($input, $userId);
        
        $code = $result['error'] ? 400 : 200;
        $this->sendResponse($code, $result);
    }

    // GET /properties
    public function getAll() {
        $result = $this->service->getAllProperties();
        $this->sendResponse(200, $result);
    }

    // GET /properties/my
    public function getMine() {
        $headers = getallheaders();
        $headers = array_change_key_case($headers, CASE_LOWER);
        
        $token = isset($headers['authorization']) 
                 ? str_replace('Bearer ', '', $headers['authorization']) 
                 : '';

        $user = Jwt::GetData($token);

        if (!$user) {
            $this->sendResponse(401, ['error' => true, 'msg' => 'No autorizado']);
            return;
        }

        $userId = is_object($user) ? $user->id : $user['id'];

        $result = $this->service->getMyProperties($userId);
        $this->sendResponse(200, $result);
    }

    public function getOne($data) {
        if (!isset($data->id)) {
            $this->sendResponse(400, ['error' => true, 'msg' => 'Falta el ID']);
            return;
        }

       
        $result = $this->service->getPropertyById($data->id);
        
        $code = $result['error'] ? 404 : 200;
        $this->sendResponse($code, $result);
    }

    // DELETE /properties
    public function delete($data) {
        // Obtenemos token manualmente para validar usuario si fuera necesario, 
       
        
        // Validar que venga el ID
        if (!isset($data->id)) {
            $this->sendResponse(400, ['error' => true, 'msg' => 'Falta el ID de la propiedad']);
            return;
        }

        $result = $this->service->deleteProperty($data->id);
        
        $code = $result['error'] ? 400 : 200;
        $this->sendResponse($code, $result);
    }

    // Helper
    private function sendResponse($code, $data) {
        header("Content-Type: application/json; charset=UTF-8");
        http_response_code($code);
        echo json_encode($data);
    }
}