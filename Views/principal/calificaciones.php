<?php include_once 'Views/principal-template/header-alumno-calificaciones.php'; ?>
<main class="main-content-area">
    <h1>Consulta de Calificaciones</h1>

    <div class="alumno-info-block">
        <p><strong>Número de Control:</strong> <span id="num-control"><?php echo $data['alumno']['id']; ?></span></p>
        <p><strong>Nombre del Alumno:</strong> <span id="nombre-alumno"><?php echo $data['alumno']['nombre']; ?></span></p>
        <p><strong>Grupo:</strong> <span id="grupo-alumno"><?php echo $data['infoAlumno']['nombre_grupo'] ?? 'Grupo ' . $data['alumno']['grupo']; ?></span></p>
    </div>
    
    <div class="table-section">
        <h2>Historial Académico por Unidades</h2>
        
        <?php if (!empty($data['calificaciones'])): ?>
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
                    // Organizar las calificaciones por materia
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
                            <?php for ($unidad = 1; $unidad <= 4; $unidad++): ?>
                                <td>
                                    <?php 
                                    // Buscar la calificación para esta materia y unidad
                                    $calificacion = 0;
                                    foreach ($data['calificaciones'] as $cal) {
                                        if ($cal['unidad'] == $unidad) {
                                            $calificacion = $cal[$key] ?? 0;
                                            break;
                                        }
                                    }
                                    echo $calificacion > 0 ? $calificacion : '0';
                                    ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background-color: #f8f9fa; border-radius: 8px;">
                <p>No se encontraron calificaciones registradas.</p>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>