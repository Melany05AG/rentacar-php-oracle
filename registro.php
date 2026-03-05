<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Renta Car</title>
  <meta name="description" content="Renta Car.">
  <meta name="author" content="Melany Arias Guadamuz">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <div class="form-wrapper">
    <form action="php/registroCliente.php" method="POST" class="registro-form">
      <h2>Crear una cuenta</h2>

      <div class="social-icons">
        <img src="img_portada/icono.webp" alt="Logo" width="40">
      </div>

      <p class="form-subtext">Crear una cuenta gratis</p>

      <input type="number" name="id_cliente" placeholder="Código" required>
      <input type="text" name="nombre_completo" placeholder="Nombre completo" required>
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="number" name="telefono" placeholder="Teléfono" required>
      <input type="password" name="contrasena" placeholder="Contraseña" required>

      <button type="submit" class="btn-registrarse">Registrarse</button>

      <p class="form-footer">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </form>
  </div>

</body>
</html>
