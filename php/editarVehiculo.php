<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: vehiculos.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM VEHICULO WHERE ID_VEHICULO = :id";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':id', $id);
oci_execute($stmt);

$vehiculo = oci_fetch_assoc($stmt);

if (!$vehiculo) {
    echo "<div class='alert alert-danger'>Vehículo no encontrado</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Vehículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2 class="mb-4">Modificar Vehículo</h2>

    <form method="POST" action="actualizarVehiculo.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $vehiculo['ID_VEHICULO'] ?>">

        <div class="mb-2">
            <label class="form-label">ID del Vehículo</label>
            <input type="text" class="form-control" value="<?= $vehiculo['ID_VEHICULO'] ?>" readonly>
        </div>

        <div class="mb-2">
            <label class="form-label">Marca</label>
            <input type="text" name="marca" class="form-control" value="<?= $vehiculo['MARCA'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Modelo</label>
            <input type="text" name="modelo" class="form-control" value="<?= $vehiculo['MODELO'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Año</label>
            <input type="number" name="year" class="form-control" value="<?= $vehiculo['YEAR'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Disponible</label>
            <select name="disponible" class="form-control" required>
                <option value="Y" <?= $vehiculo['DISPONIBLE'] == 'Y' ? 'selected' : '' ?>>Sí</option>
                <option value="N" <?= $vehiculo['DISPONIBLE'] == 'N' ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Tipo</label>
            <input type="text" name="id_tipo" class="form-control" value="<?= $vehiculo['ID_TIPO'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Precio por Día</label>
            <input type="number" name="precio_dia" class="form-control" step="1000" min="0" value="<?= $vehiculo['PRECIO_DIA'] ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Imagen Actual</label><br>
            <?php if (!empty($vehiculo['IMAGEN'])): ?>
                <img src="<?= htmlspecialchars($vehiculo['IMAGEN']) ?>" style="width: 150px; height: auto;">
            <?php else: ?>
                <span class="text-muted">Sin imagen</span><br>
            <?php endif; ?>
            <label class="form-label">Cambiar Imagen</label>
            <input type="file" name="nueva_imagen" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="vehiculos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
