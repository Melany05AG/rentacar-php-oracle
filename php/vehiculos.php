<?php
// archivo: /php/vehiculos.php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
include 'db.php';

// Procesamiento de formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];

    if ($accion == 'agregar') {
        $id_vehiculo = $_POST['id_vehiculo'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $year = $_POST['year'];
        $disponible = $_POST['disponible'];
        $tipo = $_POST['tipo'];
        $precio_dia = $_POST['precio_dia'];

        // Procesar imagen
        $nombre_imagen = $_FILES['imagen']['name'];
        $ruta_temporal = $_FILES['imagen']['tmp_name'];
        $ruta_destino = 'img_vehiculos/' . $nombre_imagen;

        // Mover imagen
        move_uploaded_file($ruta_temporal, $ruta_destino);

        $sql = "BEGIN AGREGAR_VEHICULO(:id_vehiculo, :marca, :modelo, :year, :disponible, :tipo, :precio_dia, :imagen); END;";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':id_vehiculo', $id_vehiculo);
        oci_bind_by_name($stmt, ':marca', $marca);
        oci_bind_by_name($stmt, ':modelo', $modelo);
        oci_bind_by_name($stmt, ':year', $year);
        oci_bind_by_name($stmt, ':disponible', $disponible);
        oci_bind_by_name($stmt, ':tipo', $tipo);
        oci_bind_by_name($stmt, ':precio_dia', $precio_dia);
        oci_bind_by_name($stmt, ':imagen', $ruta_destino);
        oci_execute($stmt);

    } elseif ($accion == 'eliminar') {
        $id = $_POST['id'];
        $sql = "BEGIN ELIMINAR_VEHICULO(:id); END;";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':id', $id);
        oci_execute($stmt);
    }
}

// Consulta para listar vehículos
$sql = "SELECT * FROM VEHICULO";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body class="container mt-4">
    <h2>Vehículos Registrados</h2>
    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th>ID</th>
                <th>MARCA</th>
                <th>Modelo</th>
                <th>AÑO</th>
                <th>DISPONIBILIDAD</th>
                <th>TIPO</th>
                <th>Precio x Día</th>
                <th>Imagen</th>
                <th colspan="2" class="text-center">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $hayResultados = false; 
            while ($row = oci_fetch_assoc($stmt)): 
                $hayResultados = true;
            ?>
                <tr class="text-center">
                    <td><?= $row['ID_VEHICULO'] ?></td>
                    <td><?= $row['MARCA'] ?></td>
                    <td><?= $row['MODELO'] ?></td>
                    <td><?= $row['YEAR'] ?></td>
                    <td><?= $row['DISPONIBLE'] ?></td>
                    <td><?= $row['ID_TIPO'] ?></td>
                    <td><?= $row['PRECIO_DIA'] ?></td>
                    <td>
                        <?php if (!empty($row['IMAGEN'])): ?>
                        <img src="<?= $row['IMAGEN'] ?>" alt="Vehículo" style="width: 100px; height: auto;">
                        <?php else: ?>
                        <span class="text-muted">Sin imagen</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?= $row['ID_VEHICULO'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                        <form method="GET" action="editarVehiculo.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $row['ID_VEHICULO'] ?>">
                                <button type="submit" class="btn btn-warning btn-sm">Modificar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (!$hayResultados): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">No hay vehículos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Agregar Nuevo Vehículo</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="agregar">
        <div class="mb-2">
            <label>ID del Vehiculo:</label>
            <input type="text" name="id_vehiculo" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Marca:</label>
            <input type="text" name="marca" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Modelo:</label>
            <input type="text" name="modelo" class="form-control" required>
        </div>        
        <div class="mb-2">
            <label>Año:</label>
            <input type="number" name="year" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Disponible:</label>  
            <select name="disponible" class="form-control">
                <option value="Y">Sí</option>
                <option value="N">No</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Tipo:</label>
            <input type="text" name="tipo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Precio por Día:</label>
            <input type="number" step="1000" name="precio_dia" class="form-control" required min="0">
        </div>
        <div class="mb-3">
            <label>Imagen del Vehículo:</label>
            <input type="file" name="imagen" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary mb-2">Agregar Vehículo</button>
        <a href="../admin.php" class="btn btn-secondary mb-2">Volver al Panel</a>
    </form>
</body>
</html>
