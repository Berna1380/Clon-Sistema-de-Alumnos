<?php
class GruposModel {
    private $db;

    public function __construct() {
        $this->db = new Conexion();
    }

    public function getAlumnosPorProfesor($id_profesor) {
        $sql = "SELECT a.id_alumno, a.nombre_alumno, a.id_grupo, g.nombre_grupo
                FROM Alumnos a 
                INNER JOIN Grupo g ON a.id_grupo = g.id_grupo 
                INNER JOIN Profesores p ON g.id_grupo = p.id_grupo 
                WHERE p.id_profesor = ?
                ORDER BY a.id_alumno ASC";  // <- CAMBIO AQUÍ
        
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$id_profesor]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGrupoProfesor($id_profesor) {
        $sql = "SELECT g.id_grupo, g.nombre_grupo 
                FROM Grupo g 
                INNER JOIN Profesores p ON g.id_grupo = p.id_grupo 
                WHERE p.id_profesor = ?";
        
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$id_profesor]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalAlumnosPorGrupo($id_profesor) {
        $sql = "SELECT g.id_grupo, g.nombre_grupo, COUNT(a.id_alumno) as total_alumnos
                FROM Grupo g 
                INNER JOIN Profesores p ON g.id_grupo = p.id_grupo 
                LEFT JOIN Alumnos a ON g.id_grupo = a.id_grupo 
                WHERE p.id_profesor = ?
                GROUP BY g.id_grupo, g.nombre_grupo";
        
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$id_profesor]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>