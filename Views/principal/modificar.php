<?php include_once 'Views/principal-template/header-profesor-tablas.php'; ?>
<main class="main-content-area">
    <h1>Modificar Calificaciones - <?php echo $data['alumno_nombre']; ?></h1>

    <div class="alumno-info-block">
        <p><strong>Número de Control:</strong> <?php echo $data['alumno_id']; ?></p>
        <p><strong>Nombre del Alumno:</strong> <?php echo $data['alumno_nombre']; ?></p>
        <p><strong>Grupo:</strong> <?php echo $data['infoAlumno']['nombre_grupo'] ?? 'Grupo ' . $data['infoAlumno']['id_grupo']; ?></p>
    </div>

    <div class="table-section">
        <h2>Calificaciones por Unidad</h2>
        <form method="POST" action="<?php echo BASE_URL . 'principal/guardarCalificaciones'; ?>">
            <input type="hidden" name="alumno_id" value="<?php echo $data['alumno_id']; ?>">
            
            <table class="data-table carga-academica-table">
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
                                <td>
                                    <input type="number" 
                                           name="calificaciones[<?php echo $key; ?>][<?php echo $unidad; ?>]" 
                                           value="<?php echo $calificacion; ?>" 
                                           min="0" 
                                           max="100"
                                           required>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="form-actions">
                <button type="submit" class="btn-guardar">💾 Guardar Calificaciones</button>
                <a href="<?php echo BASE_URL . 'principal/calificarAlumno?alumno_id=' . $data['alumno_id'] . '&alumno_nombre=' . urlencode($data['alumno_nombre']); ?>" 
                   class="btn-cancelar">❌ Cancelar</a>
            </div>
        </form>
    </div>

    <style>
        .alumno-info-block {
            color: black;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        
        .alumno-info-block p {
            margin: 8px 0;
            font-size: 16px;
        }
        
        .form-actions {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
        }
        
        .btn-guardar {
            background-color: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 15px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-guardar:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .btn-cancelar {
            background-color: #6c757d;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-cancelar:hover {
            background-color: #5a6268;
            color: white;
            transform: translateY(-2px);
        }
        
        .carga-academica-table input[type="number"] {
            width: 80px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
            font-size: 14px;
        }
        
        .carga-academica-table input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
    </style>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>