<?php
// includes/config.php
// Ajusta según tu entorno
$db_host = 'localhost';
$db_name = 'login_demo';
$db_user = 'root';
$db_pass = ''; // si tu MySQL tiene contraseña, ponla aquí

// Conexión usando mysqli
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("Error en conexión a BD: " . $mysqli->connect_error);
}

// Seguridad de sesión
ini_set('session.use_strict_mode', 1);
session_name('mi_sesion_login');
session_start();
