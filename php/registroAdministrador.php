<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_admin'];
    $nombre = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $rol = 'administrador';
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); // Encriptación segura

    $sql = 'BEGIN REGISTRAR_USUARIO(:id_admin, :nombre_completo, :correo, :telefono, :rol, :contrasena); END;';
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ':id_admin', $id);
    oci_bind_by_name($stmt, ':nombre_completo', $nombre);
    oci_bind_by_name($stmt, ':correo', $correo);
    oci_bind_by_name($stmt, ':telefono', $telefono);
    oci_bind_by_name($stmt, ':rol', $rol);
    oci_bind_by_name($stmt, ':contrasena', $contrasena);

    if (oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
        oci_commit($conn);
        echo "<script>alert('Administrador registrado con éxito'); window.location.href='../admin.php';</script>";
    } else {
        $e = oci_error($stmt);
        echo "<div class='alert alert-danger'>Error al registrar: " . htmlentities($e['message']) . "</div>";
    }

    oci_free_statement($stmt);
    oci_close($conn);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Registro de Administrador</h2>
    <form action="" method="POST">
        <div class="mb-3">
            <label for="id_admin" class="form-label">Código de Administrador:</label>
            <input type="number" name="id_admin" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nombre_completo" class="form-label">Nombre Completo:</label>
            <input type="text" name="nombre_completo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">Correo Electrónico:</label>
            <input type="email" name="correo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="number" name="telefono" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="contrasena" class="form-label">Contraseña:</label>
            <input type="password" name="contrasena" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-dark">Registrar Administrador</button>
        <a href="../admin.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
