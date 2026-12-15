<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$pdo = obtenerConexion();

$modelo = new UsuarioModel($pdo);
$controlador = new AuthController($modelo);

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$accion = isset($_GET['accion']) ? strtolower(trim((string) $_GET['accion'])) : '';

$cuerpoRaw = file_get_contents('php://input');
$cuerpo = [];
if ($cuerpoRaw !== false && trim($cuerpoRaw) !== '') {
    $decodificado = json_decode($cuerpoRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decodificado)) {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => false,
            'mensaje' => 'JSON mal formado en el cuerpo de la petición.',
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
    $cuerpo = $decodificado;
}

switch ($accion) {
    case 'login':
        if ($metodo !== 'POST') {
            responderMetodoNoPermitido('POST');
            return;
        }
        $controlador->login($cuerpo);
        break;

    case 'register':
        if ($metodo !== 'POST') {
            responderMetodoNoPermitido('POST');
            return;
        }
        $controlador->register($cuerpo);
        break;

    case 'logout':
        if (!in_array($metodo, ['POST', 'GET'], true)) {
            responderMetodoNoPermitido('POST');
            return;
        }
        $controlador->logout();
        break;

    case 'me':
        if ($metodo !== 'GET') {
            responderMetodoNoPermitido('GET');
            return;
        }
        $controlador->me();
        break;

    default:
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => false,
            'mensaje' => 'Acción de autenticación no válida. Use login, register, logout o me.',
        ], JSON_UNESCAPED_UNICODE);
        break;
}

function responderMetodoNoPermitido(string $esperado): void
{
    http_response_code(405);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'mensaje' => "Método HTTP no permitido. Use {$esperado}.",
    ], JSON_UNESCAPED_UNICODE);
}