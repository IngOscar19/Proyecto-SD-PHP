<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\router\Router;

header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With, simple"); // Agregué 'Authorization' y 'simple'
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS'); // Agregué OPTIONS

// Manejo de Pre-flight (CORS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$HEADER = getallheaders(); // O apache_request_headers() si getallheaders no existe en tu entorno
$httpMethod = $_SERVER['REQUEST_METHOD'];

// Procesamos la URL
$requestUri = rute(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Llamamos al Router (Solo con los 3 argumentos que definimos en Router.php)
Router::handle($httpMethod, $requestUri, $HEADER);

function rute(string $url)
{
    // 1. Quitamos slashes iniciales/finales para limpiar
    $url = trim($url, '/');

    $parts = explode('/', $url);
    $publicIndex = array_search('public', $parts);

    if ($publicIndex !== false) {
        // Si la URL tiene 'public' (ej: /mi-proyecto/public/properties), cortamos lo anterior
        $routeParts = array_slice($parts, $publicIndex + 1);
        $cleanUrl = implode('/', $routeParts);
    } else {
        $cleanUrl = $url;
    }

    // 2. CORRECCIÓN CLAVE:
    // El Router espera '/properties', así que forzamos que siempre empiece con '/'
    return '/' . $cleanUrl;
}