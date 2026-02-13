<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../DTO/ReservaDTO.php';

class ReservaDAO {
    private $db;
    public function __construct() { $this->db = Database::connect(); }

    public function obtenerTodas() {
        $sql = "SELECT r.id, r.cliente_nombre, r.cliente_email, r.clase_id, c.nombre_actividad 
                FROM reservas r 
                JOIN clases c ON r.clase_id = c.id";
        $stmt = $this->db->query($sql);
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = new ReservaDTO($row['id'], $row['cliente_nombre'], $row['cliente_email'], $row['clase_id'], $row['nombre_actividad']);
        }
        return $items;
    }

    public function obtenerPorId($id) {
        $sql = "SELECT r.id, r.cliente_nombre, r.cliente_email, r.clase_id, c.nombre_actividad 
                FROM reservas r 
                JOIN clases c ON r.clase_id = c.id 
                WHERE r.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return ["error" => "Reserva no encontrada"];
        return new ReservaDTO($row['id'], $row['cliente_nombre'], $row['cliente_email'], $row['clase_id'], $row['nombre_actividad']);
    }

    public function crear($cliente_nombre, $cliente_email, $clase_id) {
        $stmt = $this->db->prepare("INSERT INTO reservas (cliente_nombre, cliente_email, clase_id) VALUES (?, ?, ?)");
        return $stmt->execute([$cliente_nombre, $cliente_email, $clase_id]);
    }

    public function actualizar($id, $cliente_nombre, $cliente_email) {
        $stmt = $this->db->prepare("UPDATE reservas SET cliente_nombre = ?, cliente_email = ? WHERE id = ?");
        return $stmt->execute([$cliente_nombre, $cliente_email, $id]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM reservas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}