<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

// Consulta para listar clientes
$sql = "SELECT ID_USUARIO, NOMBRE_COMPLETO, CORREO, ROL, TELEFONO FROM USUARIO WHERE ROL='cliente'";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body class="container mt-4">
    <h2>Clientes Registrados</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Rol</th>
                <th colspan="2" class="text-center">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $hayResultados = false; 
            while ($row = oci_fetch_assoc($stmt)): 
                $hayResultados = true;
            ?>
                <tr>
                    <td><?= $row['ID_USUARIO'] ?></td>
                    <td><?= $row['NOMBRE_COMPLETO'] ?></td>
                    <td><?= $row['CORREO'] ?></td>
                    <td><?= $row['ROL'] ?></td>
                    <td><?= $row['TELEFONO'] ?></td>
                    <td>
                        <form method="POST" action="eliminarCliente.php" class="d-inline">
                            <input type="hidden" name="id" value="<?= $row['ID_USUARIO'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                        <form method="GET" action="editarCliente.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $row['ID_USUARIO'] ?>">
                                <button type="submit" class="btn btn-warning btn-sm">Modificar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>

            <?php if (!$hayResultados): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">No hay clientes registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="../admin.php" class="btn btn-secondary mb-2">Volver al Panel</a>
</body>
</html>