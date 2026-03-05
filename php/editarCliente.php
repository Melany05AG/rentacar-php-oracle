<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: clientes.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT ID_USUARIO, NOMBRE_COMPLETO, CORREO, ROL, TELEFONO FROM USUARIO WHERE ID_USUARIO = :id";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':id', $id);
oci_execute($stmt);

$cliente = oci_fetch_assoc($stmt);

if (!$cliente) {
    echo "Cliente no encontrado";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2 class="mb-4">Modificar Cliente</h2>

    <form method="POST" action="actualizarCliente.php">
        <input type="hidden" name="id" value="<?= $cliente['ID_USUARIO'] ?>">

        <div class="mb-2">
            <label class="form-label">ID del Cliente</label>
            <input type="text" class="form-control" value="<?= $cliente['ID_USUARIO'] ?>" readonly>
        </div>

        <div class="mb-2">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="nombre_completo" class="form-control" value="<?= $cliente['NOMBRE_COMPLETO'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" value="<?= $cliente['CORREO'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Teléfono</label>
            <input type="number"  name="telefono" class="form-control" value="<?= $cliente['TELEFONO'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-control" required>
                <option value="cliente" <?= $cliente['ROL'] == 'cliente' ? 'selected' : '' ?>>Cliente</option>
                <option value="administrador" <?= $cliente['ROL'] == 'administrador' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>