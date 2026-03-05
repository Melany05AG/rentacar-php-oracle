<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

$id_cliente = $_SESSION['id'];

// Reservas Pendientes
$sqlPendientes = "SELECT 
    r.ID_RESERVA,
    v.MARCA,
    v.MODELO,
    v.YEAR,
    t.DESCRIPCION AS TIPO_VEHICULO,
    r.FECHA_RESERVA,
    r.FECHA_INICIO,
    r.FECHA_FIN,
    v.PRECIO_DIA,
    e.DESCRIPCION AS ESTADO_RESERVA
FROM 
    RESERVA r
JOIN 
    VEHICULO v ON r.ID_VEHICULO = v.ID_VEHICULO
JOIN
    TIPO_VEHICULO t ON v.ID_TIPO = t.ID_TIPO
JOIN
    ESTADO_RESERVA e ON r.ID_ESTADO = e.ID_ESTADO
WHERE 
    r.ID_USUARIO = :id AND r.ID_ESTADO = 2"; 
$stmt = oci_parse($conn, $sqlPendientes);
oci_bind_by_name($stmt, ':id', $id_cliente);
oci_execute($stmt);
$reservasPendientes = [];
while ($row = oci_fetch_assoc($stmt)) {
    $reservasPendientes[] = $row;
}

// Reservas Aprobadas
$sqlAprobadas = "SELECT 
    r.ID_RESERVA,
    v.MARCA,
    v.MODELO,
    v.YEAR,
    t.DESCRIPCION AS TIPO_VEHICULO,
    r.FECHA_RESERVA,
    r.FECHA_INICIO,
    r.FECHA_FIN,
    v.PRECIO_DIA,
    e.DESCRIPCION AS ESTADO_RESERVA
FROM 
    RESERVA r
JOIN 
    VEHICULO v ON r.ID_VEHICULO = v.ID_VEHICULO
JOIN
    TIPO_VEHICULO t ON v.ID_TIPO = t.ID_TIPO
JOIN
    ESTADO_RESERVA e ON r.ID_ESTADO = e.ID_ESTADO
WHERE 
    r.ID_USUARIO = :id AND r.ID_ESTADO = 1";

$stmt2 = oci_parse($conn, $sqlAprobadas);
oci_bind_by_name($stmt2, ':id', $id_cliente);
oci_execute($stmt2);
$reservasAprobadas = [];
while ($row = oci_fetch_assoc($stmt2)) {
    $reservasAprobadas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Historial de Reservas</h2>
    <a href="../cliente.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <h4 class="text-warning">Reservas Pendientes</h4>
    <table class="table table-bordered">
        <thead class="table-warning text-center">
            <tr>
                <th>ID</th><th>Fecha Reserva</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Tipo</th>
                <th>Inicio</th><th>Fin</th><th>Precio por Día</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($reservasPendientes) > 0): ?>
                <?php foreach ($reservasPendientes as $r): ?>
                    <tr class="text-center">
                        <td><?= $r['ID_RESERVA'] ?></td>
                        <td><?= $r['FECHA_RESERVA'] ?></td>
                        <td><?= $r['MARCA'] ?></td>
                        <td><?= $r['MODELO'] ?></td>
                        <td><?= $r['YEAR'] ?></td>
                        <td><?= $r['TIPO_VEHICULO'] ?></td>
                        <td><?= $r['FECHA_INICIO'] ?></td>
                        <td><?= $r['FECHA_FIN'] ?></td>
                        <td>₡<?= $r['PRECIO_DIA'] ?></td>
                        <td><?= $r['ESTADO_RESERVA'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="10" class="text-center text-muted">No hay reservas pendientes.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h4 class="text-success mt-5">Reservas Aprobadas</h4>
    <table class="table table-bordered">
        <thead class="table-success text-center">
            <tr>
                <th>ID</th><th>Fecha Reserva</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Tipo</th>
                <th>Inicio</th><th>Fin</th><th>Precio por Día</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($reservasAprobadas) > 0): ?>
                <?php foreach ($reservasAprobadas as $r): ?>
                    <tr class="text-center">
                        <td><?= $r['ID_RESERVA'] ?></td>
                        <td><?= $r['FECHA_RESERVA'] ?></td>
                        <td><?= $r['MARCA'] ?></td>
                        <td><?= $r['MODELO'] ?></td>
                        <td><?= $r['YEAR'] ?></td>
                        <td><?= $r['TIPO_VEHICULO'] ?></td>
                        <td><?= $r['FECHA_INICIO'] ?></td>
                        <td><?= $r['FECHA_FIN'] ?></td>
                        <td>₡<?= $r['PRECIO_DIA'] ?></td>
                        <td><?= $r['ESTADO_RESERVA'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="10" class="text-center text-muted">No hay reservas aprobadas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

