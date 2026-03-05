<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'cliente') {
    header("Location: index.php");
    exit();
}
?>
<?php
include 'php/db.php';

$sql = "SELECT * FROM VEHICULO WHERE DISPONIBLE = 'Y'";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente - Rent a Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <nav class="navbar navbar-dark navbar-transparent fixed-top px-4">
        <a class="navbar-brand logo" href="#">Renta Car</a>
        <div class="d-flex">
            <a href="php/reservas.php" class="btn btn-outline-light me-2">Reservar Vehículo</a>
            <a href="php/historialReservas.php" class="btn btn-light">Ver Historial</a>
        </div>
    </nav>

    <header class="hero">
    <div class="hero-content">
      <h1>Bienvenido Cliente</h1>
      <p>Tenemos los mejores vehículos</p>
      <a href="php/logout.php" class="btn btn-outline-light me-2">Cerrar sesión</a>
    </div>
  </header>

  <div class="container py-5">
    <h2 class="text-center mb-5">Catálogo de Vehículos</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">

    <?php while ($row = oci_fetch_assoc($stmt)): ?>
      <div class="col">
        <div class="card text-white">
          <img src="php/<?= $row['IMAGEN'] ?>" class="card-img-top" alt="Imagen del vehículo">
          <div class="card-body text-center">
            <h5 class="card-title"><?= $row['MARCA'] . ' ' . $row['MODELO'] ?></h5>
            <p class="card-text"><?= $row['YEAR'] ?> • <?= $row['ID_TIPO'] ?></p>
            <p class="card-text"><strong>₡<?= number_format($row['PRECIO_DIA']) ?></strong> / día</p>
            
            <a href="php/reservas.php?id=<?= $row['ID_VEHICULO'] ?>" class="btn btn-outline-light">Rentar</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Renta Car. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
