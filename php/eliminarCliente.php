<?php
// archivo: /php/vehiculos.php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        $sql = "BEGIN ELIMINAR_USUARIO(:id); END;";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':id', $id);

        if (oci_execute($stmt)) {
            header("Location: clientes.php?msg=eliminado");
            exit();
        } else {
            $error = oci_error($stmt);
            echo "Error al eliminar el usuario: " . $error['message'];
            exit();
        }
    }
} else {
    header("Location: clientes.php");
    exit();
}
?>
