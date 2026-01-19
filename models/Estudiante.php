<?php

class Estudiante {
    

    private $estudiantes = [
        1 => [
            'id' => 1,
            'nombre' => 'Juan Pérez',
            'email' => 'juan.perez@universidad.edu',
            'carrera' => 'Ingeniería de Sistemas',
            'fecha_nacimiento' => '2000-05-15',
            'semestre' => 6
        ],
        2 => [
            'id' => 2,
            'nombre' => 'María García',
            'email' => 'maria.garcia@universidad.edu',
            'carrera' => 'Medicina',
            'fecha_nacimiento' => '1999-08-22',
            'semestre' => 8
        ],
        3 => [
            'id' => 3,
            'nombre' => 'Carlos López',
            'email' => 'carlos.lopez@universidad.edu',
            'carrera' => 'Derecho',
            'fecha_nacimiento' => '2001-03-10',
            'semestre' => 4
        ],
        4 => [
            'id' => 4,
            'nombre' => 'Ana Martínez',
            'email' => 'ana.martinez@universidad.edu',
            'carrera' => 'Arquitectura',
            'fecha_nacimiento' => '2000-11-30',
            'semestre' => 5
        ]
    ];
    
    public function obtenerPorId($id) {
        if (isset($this->estudiantes[$id])) {
            return $this->estudiantes[$id];
        }
        return null;
    }
    
    public function obtenerTodos() {
        return $this->estudiantes;
    }
}