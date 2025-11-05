<?php
class CalificacionesModel {
    private $db;

    public function __construct() {
        $this->db = new Conexion();
    }

    public function getCalificacionesAlumno($id_alumno) {
        $sql = "SELECT m.unidad, m.español, m.matemáticas, m.biología, m.física, m.química, 
                       m.historia, m.geografía, m.civismo, m.lengua_extranjera, 
                       m.informática, m.artes
                FROM Materias m 
                WHERE m.id_alumno = ? 
                ORDER BY m.unidad";
        
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$id_alumno]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInfoAlumno($id_alumno) {
        $sql = "SELECT a.id_alumno, a.nombre_alumno, a.id_grupo, g.nombre_grupo
                FROM Alumnos a 
                LEFT JOIN Grupo g ON a.id_grupo = g.id_grupo 
                WHERE a.id_alumno = ?";
        
        $stmt = $this->db->conect()->prepare($sql);
        $stmt->execute([$id_alumno]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function guardarCalificaciones($id_alumno, $calificaciones) {
    try {
        // Iniciar transacción
        $this->db->conect()->beginTransaction();
        
        // Para cada unidad (1-4)
        for ($unidad = 1; $unidad <= 4; $unidad++) {
            // Verificar si ya existe un registro para esta unidad
            $sqlCheck = "SELECT id FROM Materias WHERE id_alumno = ? AND unidad = ?";
            $stmtCheck = $this->db->conect()->prepare($sqlCheck);
            $stmtCheck->execute([$id_alumno, $unidad]);
            $existe = $stmtCheck->fetch();
            
            // Preparar datos para esta unidad
            $datosUnidad = [
                'id_alumno' => $id_alumno,
                'unidad' => $unidad
            ];
            
            // Agregar calificaciones de cada materia
            foreach ($calificaciones as $materia => $unidades) {
                $datosUnidad[$materia] = $unidades[$unidad] ?? 0;
            }
            
            if ($existe) {
                // Actualizar registro existente
                $sqlUpdate = "UPDATE Materias SET 
                            español = ?, matemáticas = ?, biología = ?, física = ?, química = ?,
                            historia = ?, geografía = ?, civismo = ?, lengua_extranjera = ?, 
                            informática = ?, artes = ?
                            WHERE id_alumno = ? AND unidad = ?";
                
                $stmtUpdate = $this->db->conect()->prepare($sqlUpdate);
                $stmtUpdate->execute([
                    $datosUnidad['español'], $datosUnidad['matemáticas'], $datosUnidad['biología'],
                    $datosUnidad['física'], $datosUnidad['química'], $datosUnidad['historia'],
                    $datosUnidad['geografía'], $datosUnidad['civismo'], $datosUnidad['lengua_extranjera'],
                    $datosUnidad['informática'], $datosUnidad['artes'], $id_alumno, $unidad
                ]);
            } else {
                // Insertar nuevo registro
                $sqlInsert = "INSERT INTO Materias 
                            (id_alumno, unidad, español, matemáticas, biología, física, química,
                            historia, geografía, civismo, lengua_extranjera, informática, artes)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmtInsert = $this->db->conect()->prepare($sqlInsert);
                $stmtInsert->execute([
                    $id_alumno, $unidad, $datosUnidad['español'], $datosUnidad['matemáticas'],
                    $datosUnidad['biología'], $datosUnidad['física'], $datosUnidad['química'],
                    $datosUnidad['historia'], $datosUnidad['geografía'], $datosUnidad['civismo'],
                    $datosUnidad['lengua_extranjera'], $datosUnidad['informática'], $datosUnidad['artes']
                ]);
            }
        }
        
        // Confirmar transacción
        $this->db->conect()->commit();
        return true;
        
    } catch (Exception $e) {
        // Revertir en caso de error
        $this->db->conect()->rollBack();
        error_log("Error al guardar calificaciones: " . $e->getMessage());
        return false;
    }
}
}
?>