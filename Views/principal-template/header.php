<!DOCTYPE html>
<HTML lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title><?php echo TITLE . ' - ' . $data['title'] ; ?></title>
    <link rel="shortcut icon" href="<?php echo BASE_URL . 'assets/img/favicon.ico'; ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL . 'assets/css/main.css'; ?>">
</head>

<body>
    <header>
        <div class="header__superior">
            <div class="logo">
                <img src="<?php echo BASE_URL; ?>assets/img/LOGO2.png" alt="">
            </div>
        </div>
        <div class="container__menu">
            <div class="menu">
                <nav>
                    <ul>
                        <li><a href="<?php echo BASE_URL . 'index.php'; ?>"></a></li>
                        <li><a href="<?php echo BASE_URL; ?>Principal/login">Ingreso a SII</a></li>
                </nav>
            </div>
        </div>
    </header>