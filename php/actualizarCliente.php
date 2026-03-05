<?php
include 'db.php';

$id = $_POST['id'];
$nombre = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$rol = $_POST['rol'];



$sql = "BEGIN ACTUALIZAR_USUARIO(:id, :nombre_completo, :correo, :telefono, :rol); END;";


$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ':id', $id);
oci_bind_by_name($stmt, ':nombre_completo', $nombre);
oci_bind_by_name($stmt, ':correo', $correo);
oci_bind_by_name($stmt, ':telefono', $telefono);
oci_bind_by_name($stmt, ':rol', $rol);

if (oci_execute($stmt)) {
    // Redirigir a la lista de clientes después de actualizar
    header('Location: clientes.php');
    exit;
} else {
    echo "Error al actualizar el cliente";
}
