<?php
session_start();
include 'db.php';

// Verificar sesión 
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../index.php");
    exit();
}

$id_cliente = $_SESSION['id'];
$id_vehiculo = $_POST['id_vehiculo'];
$fecha_inicio = $_POST['fecha_inicio'];
$fecha_fin = $_POST['fecha_fin'];

// Validación de fechas
if ($fecha_fin < $fecha_inicio) {
    echo "<script>alert('La fecha final no puede ser anterior a la inicial.'); window.history.back();</script>";
    exit();
}

// Estado "pendiente" = 2 
$id_estado = 2;

$sql = "BEGIN AGREGAR_RESERVA(:id_cliente, :id_vehiculo, :fecha_inicio, :fecha_fin, :id_estado); END;";
$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ':id_cliente', $id_cliente);
oci_bind_by_name($stmt, ':id_vehiculo', $id_vehiculo);
oci_bind_by_name($stmt, ':fecha_inicio', $fecha_inicio);
oci_bind_by_name($stmt, ':fecha_fin', $fecha_fin);
oci_bind_by_name($stmt, ':id_estado', $id_estado);

if (oci_execute($stmt)) {
    echo "<script>alert('Reserva creada exitosamente. Queda pendiente de aprobación.'); window.location.href='reservas.php';</script>";
} else {
    $error = oci_error($stmt);
    echo "<div class='alert alert-danger'>Error al realizar la reserva: " . htmlentities($error['message']) . "</div>";
}
?>
