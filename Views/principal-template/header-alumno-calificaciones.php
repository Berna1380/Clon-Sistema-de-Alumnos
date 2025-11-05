<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>AMBAR ALUMNOS</title>
    <link rel="shortcut icon" href="<?php echo BASE_URL . 'assets/img/favicon.ico'; ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL . 'assets/css/main.css'; ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL . 'assets/css/estilos_tablas2.css'; ?>">
</head>

<body>
    <header>
        <div class="header__superior">
            <div class="logo">
                <img src="<?php echo BASE_URL; ?>assets/img/LOGO2.png" alt="ITTLA ORIENTE">
            </div>
        </div>

        <div class="container__menu">
            <nav class="menu">
                <ul>
                    <li><a href="<?php echo BASE_URL . 'principal/alumno'; ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?php echo BASE_URL . 'principal/servicios'; ?>"><i class="fas fa-user-graduate"></i> Servicios Alumnos</a>
                        <ul>
                            <li><a href="<?php echo BASE_URL . 'principal/calificaciones'; ?>"><i class="fas fa-chart-bar"></i> Calificaciones</a></li>
                            <li><a href="<?php echo BASE_URL . 'principal/perfil'; ?>"><i class="fas fa-user"></i> Perfil</a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo BASE_URL . 'principal/materias'; ?>"><i class="fas fa-book"></i> Materias</a></li>
                    <li><a href="<?php echo BASE_URL . 'principal/horario'; ?>"><i class="fas fa-clock"></i> Horario</a></li>
                    <li><a href="<?php echo BASE_URL . 'principal/pagos'; ?>"><i class="fas fa-credit-card"></i> Pagos</a></li>
                    <li><a href="<?php echo BASE_URL . 'login/logout'; ?>"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>