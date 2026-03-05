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
<body class="container mt-5">
    
    <div class="form-wrapper">
    <form action="php/login.php" method="POST" class="registro-form">
        <h2>Inicia sesion</h2>
    
    <div class="social-icons">
      <img src="img_portada/icono.webp" >
    </div>

    <p class="form-subtext">Para rentar vehículos</p>

    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="contrasena" placeholder="Contraseña" required>

    <button type="submit" class="btn-registrarse">Iniciar seccion</button>
    <p class="form-footer">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>

    </form>
    </div>
</body>
</html>
