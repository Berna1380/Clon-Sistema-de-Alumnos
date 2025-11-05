<?php include_once 'Views/principal-template/header-profesor-tablas2.php'; ?>
<main class="main-content-area">
    <h1>Pantalla Maestros Grupos</h1>

    <div class="table-section">
        <h2>Alumnos Asignados</h2>
        <table class="data-table alumnos-table">
            <thead>
                <tr>
                    <th>Alumno ID</th>
                    <th>Alumno</th>
                    <th>Grupo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data['alumnos'])): ?>
                    <?php foreach ($data['alumnos'] as $alumno): ?>
                    <tr>
                        <td><?php echo $alumno['id_alumno']; ?></td>
                        <td>
                            <a href="<?php echo BASE_URL . 'principal/calificarAlumno?alumno_id=' . $alumno['id_alumno'] . '&alumno_nombre=' . urlencode($alumno['nombre_alumno']); ?>" 
                               class="nombre-alumno-link">
                                <?php echo $alumno['nombre_alumno']; ?>
                            </a>
                        </td>
                        <td><?php echo $alumno['nombre_grupo']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">No hay alumnos asignados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <br><br>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>