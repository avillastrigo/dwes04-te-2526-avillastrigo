<?php

class ClaseDTO implements JsonSerializable {
    public function __construct(
        public $id,
        public $nombre_actividad,
        public $instructor,
        public $horario,
        public $capacidad_max,
        public $nivel
    ) {}

    public function jsonSerialize(): mixed {
        return [
            'id'               => $this->id,
            'nombre_actividad' => $this->nombre_actividad,
            'instructor'       => $this->instructor,
            'horario'          => $this->horario,
            'capacidad_max'    => $this->capacidad_max,
            'nivel'            => $this->nivel
        ];
    }
}