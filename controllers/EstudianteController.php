<?php

require_once 'models/Estudiante.php';

class EstudianteController {
    
    public function listar() {
        
        $estudianteModel = new Estudiante();
        
        
        $estudiantes = $estudianteModel->obtenerTodos();
        
        
        require_once 'views/estudiantes/lista.php';
    }
    
    
    public function mostrar($id) {
        
        $estudianteModel = new Estudiante();
        
        
        $estudiante = $estudianteModel->obtenerPorId($id);
        
        
        if ($estudiante === null) {
            http_response_code(404);
            echo "Estudiante no encontrado";
            return;
        }
        
    
        require_once 'views/estudiantes/perfil.php';
    }
}