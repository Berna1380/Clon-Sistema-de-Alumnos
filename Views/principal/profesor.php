<?php include_once 'Views/principal-template/header-profesor.php'; ?>
<main>
    <div class="container-portada">
        <div class="capa-gradient"></div>

        <div class="container-details">
            <div class="details">
                <br>
                <h1>¡BIENVENIDO PROFESOR <?php echo strtoupper($data['profesor']['nombre']); ?>!</h1>
                <br>
                <p>Bienvenido al sistema de gestión académica. Desde aquí podrás gestionar las calificaciones de tus alumnos y realizar seguimiento de su progreso académico.</p>
                <br>
                <div class="profesor-info">
                    <br>
                    <p><strong>ID Profesor:</strong> <?php echo $data['profesor']['id']; ?></p>
                    <br>
                    <p><strong>Grupo asignado:</strong> <?php echo $data['profesor']['grupo']; ?></p>
                    <br>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>