<?php
namespace App\router;

use Config\Jwt\Jwt;
use Config\utils\CustomExceptions as exc;
use App\controllers\PropertyController;

class Router
{
    private static $routes = [
        "GET" => [
            '/properties'    => [PropertyController::class, 'getAll', 1],
            '/properties/my' => [PropertyController::class, 'getMine', 1],
            '/properties/detail' => [PropertyController::class, 'getOne', 1],
        ],
        "POST" => [
            '/properties' => [PropertyController::class, 'create', 1],
        ],
        "PUT" => [
            '/properties' => [PropertyController::class, 'update', 1],
        ],
        "DELETE" => [
            '/properties' => [PropertyController::class, 'delete', 1],
        ],
    ];

    public static function handle(string $method, string $uri, array $HEADERS)
    {
        header('Content-Type: application/json');

        try {
            // 1. Validar existencia de la ruta
            if (!isset(self::$routes[$method][$uri])) {
                throw new exc('001'); 
            }

            // 2. Normalizar Headers (Convertir claves a minúsculas)
            // Esto evita errores si llega "Authorization" en lugar de "authorization"
            $headersLower = array_change_key_case($HEADERS, CASE_LOWER);

            $routeConfig = self::$routes[$method][$uri];
            $typeauth    = $routeConfig[2] ?? null;

            if (is_null($typeauth)) throw new exc('001');

            // 3. Validar Seguridad
            if ($typeauth === 0) {
                // Auth Simple
                if (!isset($headersLower['simple']) || $headersLower['simple'] !== md5('password')) throw new exc('006');
            
            } elseif ($typeauth === 1) {
                // NIVEL 1: AUTH JWT
                
                // A. Verificar que exista el header
                if (!isset($headersLower['authorization'])) {
                    throw new exc('006');
                }

                // B. Limpiar el token (Quitar la palabra 'Bearer ')
                $authHeader = $headersLower['authorization'];
                $token = str_replace('Bearer ', '', $authHeader);
                $token = trim($token); // Quitar espacios extra

                // C. Validar el token limpio
                if (!Jwt::Check($token)) {
                    throw new exc('006');
                }
            }

            // 4. Ejecutar Controlador
            $ControllerClass = $routeConfig[0];
            $methodName      = $routeConfig[1];

            if (!class_exists($ControllerClass)) throw new exc('002');
            
            $ControllerInstance = new $ControllerClass();
            if (!method_exists($ControllerInstance, $methodName)) throw new exc('003');

            $requestData = self::getRequestData($method);
            $response = call_user_func([$ControllerInstance, $methodName], $requestData);

        } catch (exc $e) {
            echo json_encode($e->GetOptions());
        } catch (\Throwable $th) {
            echo json_encode([
                "error"      => true,
                "msg"        => $th->getMessage(),
                "error_code" => $th->getCode() !== 0 ? $th->getCode() : 500
            ]);
        }
    }

    private static function getRequestData(string $REQUEST_METHOD)
    {
        if ($REQUEST_METHOD === 'GET') {
            $requestData = $_GET['params'] ?? null;
            return $requestData ? json_decode($requestData) : (object)[];
        } else {
            $requestData = file_get_contents("php://input");
            return $requestData ? json_decode($requestData) : (object)[];
        }
    }
}