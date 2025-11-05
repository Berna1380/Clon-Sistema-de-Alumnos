<?php
class Alumno {
    private $model;

    public function __construct() {
        // Verificar sesión de alumno
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Si no es alumno, redirigir al login
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "login");
            exit();
        }
        
        // Cargar modelo si es necesario
        require_once 'Models/LoginModel.php';
        $this->model = new LoginModel();
    }

    public function index() {
        // Esta vista será específica para el alumno logueado
        $data['title'] = 'Dashboard Alumno';
        $data['alumno'] = $_SESSION['alumno'];
        
        // Aquí puedes cargar más datos específicos del alumno
        include "Views/alumno/dashboard.php";
    }

    public function calificaciones() {
        // Solo las calificaciones de ESTE alumno
        $data['title'] = 'Mis Calificaciones';
        $data['alumno'] = $_SESSION['alumno'];
        include "Views/alumno/calificaciones.php";
    }
}
?>