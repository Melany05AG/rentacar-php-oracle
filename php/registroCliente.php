<?php
include 'db.php';

$id = $_POST['id_cliente'];
$nombre = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$rol = 'cliente';
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); // Encriptación


$sql = 'BEGIN REGISTRAR_USUARIO(:id_cliente, :nombre_completo, :correo, :telefono, :rol, :contrasena); END;';
$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ':id_cliente', $id);
oci_bind_by_name($stmt, ':nombre_completo', $nombre);
oci_bind_by_name($stmt, ':correo', $correo);
oci_bind_by_name($stmt, ':telefono', $telefono);
oci_bind_by_name($stmt, ':rol', $rol);
oci_bind_by_name($stmt, ':contrasena', $contrasena);

if (oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
    oci_commit($conn);
    echo "<script>alert('Registro exitoso'); window.location.href='../index.php';</script>";
} else {
    $e = oci_error($stmt);
    echo "Error al registrar: " . htmlentities($e['message']);
}

oci_free_statement($stmt);
oci_close($conn);
?>

