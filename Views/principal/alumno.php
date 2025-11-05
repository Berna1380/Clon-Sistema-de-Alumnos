<?php include_once 'Views/principal-template/header-alumno.php'; ?>
<main>
    <div class="container-portada">
        <div class="capa-gradient"></div>

        <div class="container-details">
            <div class="details">
                <h1>¡BIENVENIDO <?php echo strtoupper($data['alumno']['nombre']); ?> DE ITTLA ORIENTE!</h1>

                <p>Bienvenido a nuestro sistema educativo <?php echo $data['alumno']['nombre']; ?>. Aquí podrás consultar tus calificaciones y gestionar tu proceso académico de forma sencilla y segura.
                    Estamos comprometidos con tu desarrollo en un entorno de eficiencia y apoyo continuo.</p>

                <div class="alumno-info">
                    <br>
                    <p><strong>ID Alumno:</strong> <?php echo $data['alumno']['id']; ?></p>
                    <br>
                    <p><strong>Grupo:</strong> <?php echo $data['alumno']['grupo']; ?></p>
                    <br>
                    <p><strong>Usuario:</strong> <?php echo $data['alumno']['usuario']; ?></p>
                    <br>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include_once 'Views/principal-template/footer.php'; ?>