<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Rent a Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body class="container mt-5">
    <h2>Bienvenido Administrador</h2>
    <a href="php/logout.php" class="btn btn-danger">Cerrar sesión</a>

    <div class="mt-4">
        <a href="php/vehiculos.php" class="btn btn-primary">Gestionar Vehículos</a>
        <a href="php/clientes.php" class="btn btn-success">Ver Clientes</a>
        <a href="php/registroAdministrador.php" class="btn btn-dark">Ingresar Administrador</a>
        <a href="php/reservasPendientes.php" class="btn btn-warning">Reservas Pendientes</a>
        <a href="php/reportes.php" class="btn btn-info">Reportes</a>
    </div>
</body>
</html>
