<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

// Obtener las reservas pendientes
$sql = "SELECT 
    r.ID_RESERVA,
    u.NOMBRE_COMPLETO AS CLIENTE,
    v.MARCA,
    v.MODELO,
    r.FECHA_INICIO,
    r.FECHA_FIN,
    r.ID_VEHICULO
FROM RESERVA r
JOIN USUARIO u ON r.ID_USUARIO = u.ID_USUARIO
JOIN VEHICULO v ON r.ID_VEHICULO = v.ID_VEHICULO
WHERE r.ID_ESTADO = 2"; // pendiente

$stmt = oci_parse($conn, $sql);
oci_execute($stmt);

$reservas = [];
while ($row = oci_fetch_assoc($stmt)) {
    $reservas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas Pendientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Reservas Pendientes</h2>
    <a href="../admin.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>ID Reserva</th>
                <th>Cliente</th>
                <th>Vehículo</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($reservas) > 0): ?>
            <?php foreach ($reservas as $r): ?>
                <tr>
                    <td><?= $r['ID_RESERVA'] ?></td>
                    <td><?= $r['CLIENTE'] ?></td>
                    <td><?= $r['MARCA'] . " " . $r['MODELO'] ?></td>
                    <td><?= $r['FECHA_INICIO'] ?></td>
                    <td><?= $r['FECHA_FIN'] ?></td>
                    <td>
                        <form action="procesarEstado.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id_reserva" value="<?= $r['ID_RESERVA'] ?>">
                            <input type="hidden" name="accion" value="aceptar">
                            <button class="btn btn-success btn-sm" type="submit">Aceptar</button>
                        </form>
                        <form action="procesarEstado.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id_reserva" value="<?= $r['ID_RESERVA'] ?>">
                            <input type="hidden" name="accion" value="rechazar">
                            <button class="btn btn-danger btn-sm" type="submit">Rechazar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-muted">No hay reservas pendientes.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
