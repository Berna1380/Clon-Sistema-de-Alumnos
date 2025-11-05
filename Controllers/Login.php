<?php
class Login {
    private $model;

    public function __construct() {
        require_once 'Models/LoginModel.php';
        $this->model = new LoginModel();
        
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        if (isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/alumno");
            exit();
        }
        if (isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/profesor");
            exit();
        }
        
        header("Location: " . BASE_URL . "principal/login");
        exit();
    }

    public function loginAlumno() {
        if ($_POST) {
            $usuario = trim($_POST['usuario']);
            $password = trim($_POST['password']);

            if (empty($usuario) || empty($password)) {
                $error = "Todos los campos son obligatorios";
                $tipo = 'alumno';
                include "Views/principal/login.php";
                return;
            }

            $alumno = $this->model->validarAlumno($usuario, $password);

            if ($alumno) {
                $_SESSION['alumno'] = [
                    'id' => $alumno['id_alumno'],
                    'nombre' => $alumno['nombre_alumno'],
                    'grupo' => $alumno['id_grupo'],
                    'usuario' => $alumno['usuario'],
                    'tipo' => 'alumno'
                ];
                header("Location: " . BASE_URL . "principal/alumno");
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos";
                $tipo = 'alumno';
                include "Views/principal/login.php";
            }
        } else {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }
    }

    public function loginProfesor() {
        if ($_POST) {
            $usuario = trim($_POST['usuario']);
            $password = trim($_POST['password']);

            if (empty($usuario) || empty($password)) {
                $error = "Todos los campos son obligatorios";
                $tipo = 'profesor';
                include "Views/principal/login.php";
                return;
            }

            $profesor = $this->model->validarProfesor($usuario, $password);

            if ($profesor) {
                $_SESSION['profesor'] = [
                    'id' => $profesor['id_profesor'],
                    'nombre' => $profesor['nombre_profesor'],
                    'grupo' => $profesor['id_grupo'],
                    'usuario' => $profesor['usuario'],
                    'tipo' => 'profesor'
                ];
                header("Location: " . BASE_URL . "principal/profesor");
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos";
                $tipo = 'profesor';
                include "Views/principal/login.php";
            }
        } else {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }
    }

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "principal/login");
        exit();
    }
}
?>