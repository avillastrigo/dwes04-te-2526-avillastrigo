<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../DTO/ClaseDTO.php';

class ClaseDAO {
    private $db;
    public function __construct() { $this->db = Database::connect(); }

    public function obtenerTodas() {
        $sql = "SELECT * FROM clases";
        $stmt = $this->db->query($sql);
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = new ClaseDTO($row['id'], $row['nombre_actividad'], $row['instructor'], $row['horario'], $row['capacidad_max'], $row['nivel']);
        }
        return $items;
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM clases WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return ["error" => "Clase no encontrada"];
        return new ClaseDTO($row['id'], $row['nombre_actividad'], $row['instructor'], $row['horario'], $row['capacidad_max'], $row['nivel']);
    }

    public function crear($nombre_actividad, $instructor, $horario, $capacidad_max, $nivel) {
        $sql = "INSERT INTO clases (nombre_actividad, instructor, horario, capacidad_max, nivel) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre_actividad, $instructor, $horario, $capacidad_max, $nivel]);
    }

    public function actualizar($id, $nombre_actividad, $instructor, $horario, $capacidad_max, $nivel) {
        $sql = "UPDATE clases SET nombre_actividad = ?, instructor = ?, horario = ?, capacidad_max = ?, nivel = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre_actividad, $instructor, $horario, $capacidad_max, $nivel, $id]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM clases WHERE id = ?");
        return $stmt->execute([$id]);
    }
}