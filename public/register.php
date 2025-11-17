<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validación CSRF
    if (!isset($_POST['csrf']) || !verificar_csrf($_POST['csrf'])) {
        $errors[] = "Token CSRF inválido.";
    }

    // Recibir los datos
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password_confirm'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || strlen($nombre) < 2) {
        $errors[] = "El nombre es inválido.";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Correo inválido.";
    }

    if (strlen($pass) < 8) {
        $errors[] = "La contraseña debe tener al menos 8 caracteres.";
    }

    if ($pass !== $pass2) {
        $errors[] = "Las contraseñas no coinciden.";
    }

    // Si no hubo errores, procesamos
    if (empty($errors)) {

        // Verificar si el correo ya existe
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE correo = ?");
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "El correo ya está registrado.";
        } else {

            // Crear hash seguro
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            // Insertar
            $insert = $mysqli->prepare("
                INSERT INTO users (nombre, correo, contraseña)
                VALUES (?, ?, ?)
            ");
            $insert->bind_param('sss', $nombre, $correo, $hash);

            if ($insert->execute()) {
                $success = true;
            } else {
                $errors[] = "Error al insertar el usuario.";
            }
        }
    }
}

$csrf = obtener_csrf();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Registro</h2>

<?php if ($success): ?>
    <p style="color: green;">Registro exitoso. <a href="login.php">Iniciar sesión</a></p>
<?php else: ?>

    <?php if (!empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $e): ?>
                <li><?= e($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <label>Nombre:<br>
            <input type="text" name="nombre" value="<?= e($_POST['nombre'] ?? '') ?>">
        </label>
        <br><br>

        <label>Correo:<br>
            <input type="email" name="correo" value="<?= e($_POST['correo'] ?? '') ?>">
        </label>
        <br><br>

        <label>Contraseña:<br>
            <input type="password" name="password">
        </label>
        <br><br>

        <label>Confirmar contraseña:<br>
            <input type="password" name="password_confirm">
        </label>
        <br><br>

        <button type="submit">Registrarse</button>
    </form>

<?php endif; ?>

<p><a href="login.php">Ya tengo cuenta</a></p>

</div>
</body>
</html>