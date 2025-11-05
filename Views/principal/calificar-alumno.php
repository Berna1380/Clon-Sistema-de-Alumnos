<?php include_once 'Views/principal-template/header-profesor-tablas2.php'; ?>

<main class="main-content-area">
    <h1>Consulta de Calificaciones</h1>

    <div class="alumno-info-block">
        <p><strong>Número de Control:</strong> <span id="num-control"><?php echo $data['alumno_id']; ?></span></p>
        <p><strong>Nombre del Alumno:</strong> <span id="nombre-alumno"><?php echo $data['alumno_nombre']; ?></span></p>
        <p><strong>Grupo:</strong> <span id="semestre-alumno"><?php echo $data['infoAlumno']['nombre_grupo'] ?? 'Grupo ' . $data['infoAlumno']['id_grupo']; ?></span></p>
    </div>
    
    <div class="table-section">
        <h2>Historial Académico por Unidades</h2>
        <table class="data-table calificaciones-table">
            <thead>
                <tr>
                    <th>Materia</th>
                    <th>Unidad 1</th>
                    <th>Unidad 2</th>
                    <th>Unidad 3</th>
                    <th>Unidad 4</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $materias = [
                    'español' => 'Español',
                    'matemáticas' => 'Matemáticas', 
                    'biología' => 'Biología',
                    'física' => 'Física',
                    'química' => 'Química',
                    'historia' => 'Historia',
                    'geografía' => 'Geografía',
                    'civismo' => 'Civismo',
                    'lengua_extranjera' => 'Lengua Extranjera',
                    'informática' => 'Informática',
                    'artes' => 'Artes'
                ];
                
                foreach ($materias as $key => $nombreMateria): 
                ?>
                    <tr>
                        <td><?php echo $nombreMateria; ?></td>
                        <?php for ($unidad = 1; $unidad <= 4; $unidad++): 
                            $calificacion = 0;
                            foreach ($data['calificaciones'] as $cal) {
                                if ($cal['unidad'] == $unidad) {
                                    $calificacion = $cal[$key] ?? 0;
                                    break;
                                }
                            }
                        ?>
                            <td><?php echo $calificacion > 0 ? $calificacion : '-'; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Botón Modificar -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="<?php echo BASE_URL . 'principal/modificar?alumno_id=' . $data['alumno_id'] . '&alumno_nombre=' . urlencode($data['alumno_nombre']); ?>" 
               style="background-color: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px; display: inline-block;">
                📝 Modificar Calificaciones
            </a>
        </div>
    </div>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>