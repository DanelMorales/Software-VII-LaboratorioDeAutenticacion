<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require "ConexionBaseDeDatos.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Acceso no permitido.");
}

$correo    = $_POST["correo"];
$contrasena = $_POST["contrasena"];

$sql  = "SELECT * FROM usuarios WHERE Correo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$correo]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($contrasena, $usuario["HashMagic"])) {

    // Guardar datos en sesión temporalmente
    $_SESSION["2fa_usuario_id"] = $usuario["id"];
    $_SESSION["2fa_nombre"]     = $usuario["Nombre"];
    $_SESSION["2fa_secret"]     = $usuario["secret_2fa"];

    // Redirigir a pantalla de verificación 2FA
    header("Location: verificar_2fa.php");
    exit();

} else {
    echo "Correo o contraseña incorrectos.";
}
?>