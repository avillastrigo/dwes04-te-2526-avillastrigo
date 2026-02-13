<?php

class ReservaDTO implements JsonSerializable {
    public function __construct(
        public $id,
        public $cliente_nombre,
        public $cliente_email,
        public $clase_id,
        public $nombre_actividad = null 
    ) {}

    public function jsonSerialize(): mixed {
        return [
            'id'               => $this->id,
            'cliente_nombre'   => $this->cliente_nombre,
            'cliente_email'    => $this->cliente_email,
            'clase_id'         => $this->clase_id,
            'nombre_actividad' => $this->nombre_actividad
        ];
    }
}