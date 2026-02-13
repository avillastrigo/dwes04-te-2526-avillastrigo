<?php
require_once __DIR__ . '/../src/Controllers/GymController.php';

$controller = new GymController();

$metodo   = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? 'clases';
$id       = $_GET['id'] ?? null;
$datos    = json_decode(file_get_contents('php://input'), true);

if ($resource === 'clases') {
    $controller->gestionarClases($metodo, $id, $datos);
} elseif ($resource === 'reservas') {
    $controller->gestionarReservas($metodo, $id, $datos);
} else {
    header("Content-Type: application/json");
    echo json_encode(["error" => "Recurso no encontrado"]);
}