<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
} 

//Define base url del proyecto en localhosto
$base_url = '/agenda_escolar'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Escolar</title>

<!-- boostrap css (cdn)-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
 <!-- fullcalendar css (cdn)-->
    <link href ="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
 <!-- estilos propios -->
    <link href ="<?=$base_url ?>/public/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- barra de navegación-->
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= $base_url ?>/index.php"> Agenda Escolar</a>
        <button class="navbar-toggler" type="button" data-bs-toogle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <?php if(!isset($_SESSION['usuario'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/index.php?controller=auth&action=login">Iniciar sesión</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/index.php?controller=auth&action=register">Registrarse</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="<?= $base_url?>/index.php" class="nav-link">Calendario</a>
                </li>

            <?php if ($_SESSION['usuario'] ['rol'] === 'admin'): ?>
                <li class="nav-item">
                    <a href="<?=$base_url?>/index.php?controller=admin&action=dashboard" class="nav-link">Panel Admin</a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <span class="navbar-text text-white me-3">
                    Hola, <?= htmlspecialchars($_SESSION['usuario'] ['nombre']) ?> (<?=$_SESSION['usuario'] ['rol'] ?>)
                </span>
            </li>
            <li class="nav-item">
                <a href="<?=$base_url?>/index.php?controller=auth&action=logout" class="nav-link">Salir</a>
            </li>
            <?php endif; ?>
            </ul>
        </div>    
        </div>
     </nav>
     <div class="container">