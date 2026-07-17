<?php

require "ConexionBaseDeDatos.php";
require 'vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Acceso no permitido.");
}

$nombre    = $_POST["nombre"];
$apellido  = $_POST["apellido"];
$correo    = $_POST["correo"];
$contrasena = $_POST["contrasena"];
$sexo      = $_POST["sexo"];

// Encriptar contraseña con cost 13
$options = ['cost' => 13];
$hashMagic = password_hash($contrasena, PASSWORD_BCRYPT, $options);

// Insertar usuario en BD
$sql = "INSERT INTO usuarios (Nombre, Apellido, Correo, HashMagic, Sexo)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nombre, $apellido, $correo, $hashMagic, $sexo]);

// Obtener el id del usuario recién creado
$usuarioId = $pdo->lastInsertId();

// Generar el secret_2fa
$g = new GoogleAuthenticator();
$secret = $g->generateSecret();

// Guardar secret_2fa en BD
$sqlSecret = "UPDATE usuarios SET secret_2fa = ? WHERE id = ?";
$stmtSecret = $pdo->prepare($sqlSecret);
$stmtSecret->execute([$secret, $usuarioId]);

// Generar URL del código QR
$nombreUsuario = $correo;
$nombreApp = 'MiSistemaLogin';
$url = GoogleQrUrl::generate($nombreUsuario, $secret, $nombreApp);
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . $url;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Escanea el código QR</title>
</head>
<body>
    <h2>¡Registro exitoso!</h2>
    <p>Escanea este código QR con <strong>Google Authenticator</strong> para activar el 2FA:</p>

    <img src="<?php echo $qr_url; ?>" alt="Código QR">

    <p>Después de escanearlo, <a href="login.php">inicia sesión</a>.</p>
</body>
</html>