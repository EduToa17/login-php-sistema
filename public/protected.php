<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

// Verificar si hay sesión activa
if (empty($_SESSION['user_id'])) {
    // Si no hay usuario logueado, redirigimos al login
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['user_name'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Zona protegida</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h2>Bienvenido</h2>

<p>Hola, <strong><?= e($nombre) ?></strong>.</p>

<p><a href="logout.php">Cerrar sesión</a></p>

</div>
</body>
</html>