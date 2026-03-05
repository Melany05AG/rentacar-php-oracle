<?php
// archivo: /php/reservas.php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

$id_cliente = $_SESSION['id'];

// Obtener reservas del cliente
$sql = "SELECT 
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
    ESTADO_RESERVA E ON r.ID_ESTADO = e.ID_ESTADO
WHERE 
    r.ID_USUARIO = :id";

$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':id', $id_cliente);
oci_execute($stmt);
$reservas = [];
while ($row = oci_fetch_assoc($stmt)) {
    $reservas[] = $row;
}

// Obtener vehículos disponibles
$sqlVehiculos = "SELECT ID_VEHICULO, MARCA, MODELO, YEAR, PRECIO_DIA FROM VEHICULO WHERE DISPONIBLE = 'Y'";
$stmtVehiculos = oci_parse($conn, $sqlVehiculos);
oci_execute($stmtVehiculos);
$vehiculos = [];
while ($row = oci_fetch_assoc($stmtVehiculos)) {
    $vehiculos[] = $row;
}

// Procesar reserva directamente desde este archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_vehiculo = $_POST['id_vehiculo'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = 2; // Pendiente

    $sqlInsert = "BEGIN AGREGAR_RESERVA(:id_usuario, :id_vehiculo, TO_DATE(:fecha_inicio, 'YYYY-MM-DD'), TO_DATE(:fecha_fin, 'YYYY-MM-DD'), :estado); END;";
    $stmtInsert = oci_parse($conn, $sqlInsert);
    oci_bind_by_name($stmtInsert, ':id_usuario', $id_cliente);
    oci_bind_by_name($stmtInsert, ':id_vehiculo', $id_vehiculo);
    oci_bind_by_name($stmtInsert, ':fecha_inicio', $fecha_inicio);
    oci_bind_by_name($stmtInsert, ':fecha_fin', $fecha_fin);
    oci_bind_by_name($stmtInsert, ':estado', $estado);

    if (oci_execute($stmtInsert)) {
        echo "<script>alert('Reserva enviada para aprobación'); window.location.href='reservas.php';</script>";
        exit;
    } else {
        $e = oci_error($stmtInsert);
        echo "<div class='alert alert-danger'>Error al reservar: " . htmlentities($e['message']) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="container mt-4">
    <h2>Mis Reservas</h2>

    <a href="../cliente.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th>ID Reserva</th>
                <th>Fecha Reserva</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Tipo</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Precio por Día</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($reservas) > 0): ?>
                <?php foreach ($reservas as $r): ?>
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
                <tr>
                    <td colspan="10" class="text-center text-muted">No hay reservas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>
    <h3>Hacer nueva reserva</h3>
    <form method="POST" class="mb-5">
        <div class="mb-3">
            <label for="id_vehiculo" class="form-label">Vehículo:</label>
            <?php
                $vehiculo_seleccionado = isset($_GET['id']) ? $_GET['id'] : '';
            ?>
            <select name="id_vehiculo" class="form-control" required>
                <option value="" disabled <?= $vehiculo_seleccionado == '' ? 'selected' : '' ?>>Seleccione un vehículo</option>
                <?php foreach ($vehiculos as $v): ?>
                    <option value="<?= $v['ID_VEHICULO'] ?>" <?= $vehiculo_seleccionado == $v['ID_VEHICULO'] ? 'selected' : '' ?>>
                <?= $v['MARCA'] . " " . $v['MODELO'] . " (" . $v['YEAR'] . ") - ₡" . $v['PRECIO_DIA'] . "/día" ?>
                </option>
                <?php endforeach; ?>
            </select>

        </div>
        <div class="mb-3">
            <label for="fecha_inicio" class="form-label">Fecha Inicio:</label>
            <input type="date" name="fecha_inicio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="fecha_fin" class="form-label">Fecha Fin:</label>
            <input type="date" name="fecha_fin" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Reservar</button>
    </form>
</body>
</html>