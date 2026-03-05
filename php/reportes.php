<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - Rent a Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Reportes</h2>
    <a href="../admin.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <h4>Vehículos más rentados</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Vehículo</th>
                <th>Modelo</th>
                <th>Veces Rentado</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT V.MARCA, V.MODELO, COUNT(*) AS CANTIDAD
                    FROM RESERVA R
                    JOIN VEHICULO V ON R.ID_VEHICULO = V.ID_VEHICULO
                    GROUP BY V.MARCA, V.MODELO
                    ORDER BY CANTIDAD DESC FETCH FIRST 5 ROWS ONLY";
            $stmt = oci_parse($conn, $sql);
            oci_execute($stmt);
            while ($row = oci_fetch_assoc($stmt)) {
                echo "<tr><td>{$row['MARCA']}</td><td>{$row['MODELO']}</td><td>{$row['CANTIDAD']}</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <h4>Clientes frecuentes</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Reservas Realizadas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT U.NOMBRE_COMPLETO, U.CORREO, COUNT(*) AS RESERVAS
                    FROM RESERVA R
                    JOIN USUARIO U ON R.ID_USUARIO = U.ID_USUARIO
                    GROUP BY U.NOMBRE_COMPLETO, U.CORREO
                    ORDER BY RESERVAS DESC FETCH FIRST 5 ROWS ONLY";
            $stmt = oci_parse($conn, $sql);
            oci_execute($stmt);
            while ($row = oci_fetch_assoc($stmt)) {
                echo "<tr><td>{$row['NOMBRE_COMPLETO']}</td><td>{$row['CORREO']}</td><td>{$row['RESERVAS']}</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <h4>Reservas Activas</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID Reserva</th>
                <th>Cliente</th>
                <th>Vehículo</th>
                <th>Inicio</th>
                <th>Fin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $fecha_actual = date('Y-m-d');
            $sql = "SELECT R.ID_RESERVA, U.NOMBRE_COMPLETO, V.MODELO, R.FECHA_INICIO, R.FECHA_FIN
                    FROM RESERVA R
                    JOIN USUARIO U ON R.ID_USUARIO = U.ID_USUARIO
                    JOIN VEHICULO V ON R.ID_VEHICULO = V.ID_VEHICULO
                    WHERE R.FECHA_FIN >= TO_DATE(:fecha_actual, 'YYYY-MM-DD')
                    ORDER BY R.FECHA_INICIO";
            $stmt = oci_parse($conn, $sql);
            oci_bind_by_name($stmt, ':fecha_actual', $fecha_actual);
            oci_execute($stmt);
            while ($row = oci_fetch_assoc($stmt)) {
                echo "<tr>
                        <td>{$row['ID_RESERVA']}</td>
                        <td>{$row['NOMBRE_COMPLETO']}</td>
                        <td>{$row['MODELO']}</td>
                        <td>{$row['FECHA_INICIO']}</td>
                        <td>{$row['FECHA_FIN']}</td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
