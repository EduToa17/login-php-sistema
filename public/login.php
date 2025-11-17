<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validación CSRF
    if (!isset($_POST['csrf']) || !verificar_csrf($_POST['csrf'])) {
        $errors[] = "Token CSRF inválido.";
    }

    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['password'] ?? '';

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Correo inválido.";
    }

    if (empty($pass)) {
        $errors[] = "La contraseña es obligatoria.";
    }

    if (empty($errors)) {
        // Buscar usuario por correo
        $stmt = $mysqli->prepare("SELECT id, nombre, contraseña FROM users WHERE correo = ?");
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $stmt->bind_result($id, $nombre, $hash);

        if ($stmt->fetch()) {
            // Verificar contraseña
            if (password_verify($pass, $hash)) {

                // ÉXITO: iniciar sesión
                session_regenerate_id(true); // seguridad
                $_SESSION['user_id']   = $id;
                $_SESSION['user_name'] = $nombre;

                // Redirigir a página protegida
                header("Location: protected.php");
                exit;

            } else {
                $errors[] = "Correo o contraseña incorrectos.";
            }
        } else {
            $errors[] = "Correo o contraseña incorrectos.";
        }

        $stmt->close();
    }
}

$csrf = obtener_csrf();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Iniciar sesión</h2>

<?php if (!empty($errors)): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $e): ?>
            <li><?= e($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label>Correo:<br>
        <input type="email" name="correo" value="<?= e($_POST['correo'] ?? '') ?>">
    </label>
    <br><br>

    <label>Contraseña:<br>
        <input type="password" name="password">
    </label>
    <br><br>

    <button type="submit">Entrar</button>
</form>

<p><a href="register.php">Crear cuenta nueva</a></p>

</div>
</body>
</html>