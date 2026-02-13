<?php
require_once __DIR__ . '/../DAO/ClaseDAO.php';
require_once __DIR__ . '/../DAO/ReservaDAO.php';

class GymController {
    private $claseDAO;
    private $reservaDAO;

    public function __construct() {
        $this->claseDAO = new ClaseDAO();
        $this->reservaDAO = new ReservaDAO();
    }

    private function enviarRespuesta($data) {
        header("Content-Type: application/json");
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

   public function gestionarClases($metodo, $id = null, $datos = null) {
    switch ($metodo) {
        case 'GET':    $res = ($id) ? $this->claseDAO->obtenerPorId($id) : $this->claseDAO->obtenerTodas(); break;
        case 'POST':   
            $res = $this->claseDAO->crear($datos['nombre_actividad'], $datos['instructor'], $datos['horario'], $datos['capacidad_max'], $datos['nivel']); 
            break;
        case 'PUT':    
            $res = $this->claseDAO->actualizar($id, $datos['nombre_actividad'], $datos['instructor'], $datos['horario'], $datos['capacidad_max'], $datos['nivel']); 
            break;
        case 'DELETE': $res = $this->claseDAO->eliminar($id); break;
    }
    $this->enviarRespuesta($res);
}


public function gestionarReservas($metodo, $id = null, $datos = null) {
    switch ($metodo) {
        case 'GET':    $res = ($id) ? $this->reservaDAO->obtenerPorId($id) : $this->reservaDAO->obtenerTodas(); break; 
        case 'POST':   
            $res = $this->reservaDAO->crear($datos['cliente_nombre'], $datos['cliente_email'], $datos['clase_id']); 
            break;
        case 'PUT':    
            $res = $this->reservaDAO->actualizar($id, $datos['cliente_nombre'], $datos['cliente_email']); 
            break;
        case 'DELETE': $res = $this->reservaDAO->eliminar($id); break;
    }
    $this->enviarRespuesta($res);
}
}