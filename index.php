<?php

require_once 'controllers/EstudianteController.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $controller = new EstudianteController();
    $controller->mostrar($id);
} else {
    $controller = new EstudianteController();
    $controller->listar();
}
