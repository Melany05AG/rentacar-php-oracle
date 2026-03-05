<?php
include 'db.php';

$id = $_POST['id'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$year = $_POST['year'];
$disponible = $_POST['disponible'];
$id_tipo = $_POST['id_tipo'];
$precio_dia = $_POST['precio_dia'];

// Procesar imagen si se subió una nueva
$imagen = null;

if (isset($_FILES['nueva_imagen']) && $_FILES['nueva_imagen']['error'] == UPLOAD_ERR_OK) {
    $nombre_imagen = basename($_FILES['nueva_imagen']['name']);
    $ruta_temporal = $_FILES['nueva_imagen']['tmp_name'];
    $ruta_destino = 'img_vehiculos/' . $nombre_imagen;

    if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
        $imagen = $ruta_destino;
    }
}

if (!$imagen) {
    // Usa la imagen ya registrada en la base de datos
    $sql_actual = "SELECT IMAGEN FROM VEHICULO WHERE ID_VEHICULO = :id";
    $stmt_img = oci_parse($conn, $sql_actual);
    oci_bind_by_name($stmt_img, ':id', $id);
    oci_execute($stmt_img);
    $row_img = oci_fetch_assoc($stmt_img);
    $imagen = $row_img['IMAGEN'];
}


$sql = "BEGIN ACTUALIZAR_VEHICULO(:id, :marca, :modelo, :year, :disponible, :id_tipo, :precio_dia, :imagen); END;";
$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ':id', $id);
oci_bind_by_name($stmt, ':marca', $marca);
oci_bind_by_name($stmt, ':modelo', $modelo);
oci_bind_by_name($stmt, ':year', $year);
oci_bind_by_name($stmt, ':disponible', $disponible);
oci_bind_by_name($stmt, ':id_tipo', $id_tipo);
oci_bind_by_name($stmt, ':precio_dia', $precio_dia);
oci_bind_by_name($stmt, ':imagen', $imagen); // puede ser null

if (oci_execute($stmt)) {
    header('Location: vehiculos.php');
    exit;
} else {
    $e = oci_error($stmt);
    echo "Error al actualizar el vehículo: " . $e['message'];
}
?>