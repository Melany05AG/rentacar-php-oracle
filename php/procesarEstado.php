<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reserva = $_POST['id_reserva'];
    $accion = $_POST['accion'];

    if ($accion === 'aceptar') {
        $nuevo_estado = 1; // activa
    } elseif ($accion === 'rechazar') {
        $nuevo_estado = 3; // rechazada
    } else {
        exit("Acción no válida.");
    }

    $sql = "BEGIN ACTUALIZAR_ESTADO_RESERVA(:id_reserva, :nuevo_estado); END;";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':id_reserva', $id_reserva);
    oci_bind_by_name($stmt, ':nuevo_estado', $nuevo_estado);

    if (oci_execute($stmt)) {
        header("Location: reservasPendientes.php");
    } else {
        $e = oci_error($stmt);
        echo "Error al actualizar estado: " . htmlentities($e['message']);
    }
}
?>
