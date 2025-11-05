<?php
class LoginModel {
    private $db;

    public function __construct() {
        $this->db = new Conexion();
    }

    public function validarAlumno($usuario, $password) {
        $sql = "SELECT * FROM Alumnos WHERE usuario = ? AND id_alumno = ?";
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$usuario, $password]);
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function validarProfesor($usuario, $password) {
        $sql = "SELECT * FROM Profesores WHERE usuario = ? AND id_profesor = ?";
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$usuario, $password]);
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    
}
?>