<?php

session_start();
include 'db.php';

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT ID_USUARIO, CONTRASENA, ROL FROM USUARIO WHERE CORREO = :correo";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':correo', $correo);
oci_execute($stmt);

$row = oci_fetch_assoc($stmt);

if ($row && password_verify($contrasena, $row['CONTRASENA'])) {
    $_SESSION['id'] = $row['ID_USUARIO'];
    $_SESSION['rol'] = $row['ROL'];

    if ($row['ROL'] == 'administrador') {
       echo "<script>alert('Ha ingresado correctamente como ADMINISTRADOR'); window.location.href='../admin.php';</script>";
    } else{
        echo "<script>alert('Ha ingresado correctamente como CLIENTE'); window.location.href='../cliente.php';</script>";
    }
} else {
    echo "<script>alert('Credenciales incorrectas'); window.location.href='../index.php';</script>";
}

oci_free_statement($stmt);
oci_close($conn);



?>
