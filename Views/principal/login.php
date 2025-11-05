<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITLE . ' - ' . $data['title']; ?></title>
    <link rel="shortcut icon" href="<?php echo BASE_URL . 'assets/img/favicon.ico'?>">
    <link rel="stylesheet" href="<?php echo BASE_URL . 'assets/css/login.css'; ?>">
    <style>
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            border: 1px solid #ffcdd2;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="login-page-container">
        <!-- Login para Estudiantes -->
        <div class="login-container student-login">
            <div class="logo-container">
                <img src="<?php echo BASE_URL; ?>assets/img/LOGO2.png" alt="Logo Tecnológico Nacional de México" class="logo">
            </div>
            <div class="login-box">
                <h2 class="title">SII ESTUDIANTES</h2>
                <p class="subtitle">Bienvenido, ingresa tus credenciales para acceder a la plataforma</p>
                
                <?php if (isset($error) && isset($tipo) && $tipo == 'alumno'): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form class="login-form" method="POST" action="<?php echo BASE_URL; ?>login/loginAlumno">
                    <input type="hidden" name="tipo" value="alumno">
                    <div class="input-group">
                        <label for="student-control-number">Usuario</label>
                        <input type="text" id="student-control-number" name="usuario" placeholder="Ej: 547201pedro" required>
                    </div>
                    <div class="input-group">
                        <label for="student-password">Contraseña (ID Alumno)</label>
                        <input type="password" id="student-password" name="password" placeholder="Ej: 1001" required>
                        <span class="password-icon">👁️</span>
                    </div>
                    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                </form>
                <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-secondary">
                    <span class="icon">?</span> Soporte SII
                </a>
            </div>
        </div>

        <!-- Login para Maestros -->
        <div class="login-container teacher-login">
            <div class="logo-container">
                <img src="<?php echo BASE_URL; ?>assets/img/LOGO2.png" alt="Logo Tecnológico Nacional de México" class="logo">
            </div>
            <div class="login-box">
                <h2 class="title">SII MAESTROS</h2>
                <p class="subtitle">Bienvenido, ingresa tus credenciales para acceder a la plataforma</p>
                
                <?php if (isset($error) && isset($tipo) && $tipo == 'profesor'): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form class="login-form" method="POST" action="<?php echo BASE_URL; ?>login/loginProfesor">
                    <input type="hidden" name="tipo" value="profesor">
                    <div class="input-group">
                        <label for="teacher-control-number">Usuario</label>
                        <input type="text" id="teacher-control-number" name="usuario" placeholder="Ej: 2082juan" required>
                    </div>
                    <div class="input-group">
                        <label for="teacher-password">Contraseña (ID Profesor)</label>
                        <input type="password" id="teacher-password" name="password" placeholder="Ej: 1111" required>
                        <span class="password-icon">👁️</span>
                    </div>
                    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                </form>
                <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-secondary">
                    <span class="icon">?</span> Soporte SII
                </a>
            </div>
        </div>
    </div>

    <div class="footer">
        <p class="copyright">Copyright © 2024 by <a href="#">Fii</a> - <a href="#">Política de Privacidad</a></p>
    </div>

    <script>
        document.querySelectorAll('.password-icon').forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling;
                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = '🙈';
                } else {
                    input.type = 'password';
                    this.textContent = '👁️';
                }
            });
        });
    </script>
</body>
</html>