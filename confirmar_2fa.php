<?php

require "ConexionBaseDeDatos.php";
require 'vendor/autoload.php';
session_start();

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (!isset($_SESSION["2fa_usuario_id"])) {
    header("Location: login.php");
    exit();
}

$codigo = $_POST["codigo"];
$secret = $_SESSION["2fa_secret"];

$g = new GoogleAuthenticator();

if ($g->checkCode($secret, $codigo, 1)) {

    $_SESSION["id"]     = $_SESSION["2fa_usuario_id"];
    $_SESSION["nombre"] = $_SESSION["2fa_nombre"];

    unset($_SESSION["2fa_usuario_id"]);
    unset($_SESSION["2fa_nombre"]);
    unset($_SESSION["2fa_secret"]);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso concedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="text-align:center;">

        <div class="success-icon">✓</div>

        <div class="logo-title" style="margin-bottom:6px;">
            ¡Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!
        </div>
        <div class="logo-sub" style="margin-bottom:24px;">
            Acceso concedido correctamente
        </div>

        <div class="info-row">
            👤 <span><?php echo htmlspecialchars($_SESSION["nombre"]); ?></span>
        </div>
        <div class="info-row">
            <img src="img/Shield_Logo" alt="Shield Logo" width="36" height="36"> <span>Verificación 2FA completada</span>
        </div>
        <div class="info-row">
            🕒 <span><?php echo date('d/m/Y H:i:s'); ?></span>
        </div>

        <div style="margin-top:24px;">
            <a href="login.php" class="btn" 
               style="display:block; text-decoration:none; text-align:center; padding:11px; background:#7f77dd; color:#fff; border-radius:8px;">
                Cerrar sesión
            </a>
        </div>

    </div>
</body>
</html>

<?php

} else {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código incorrecto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="text-align:center;">

        <div class="success-icon" style="background:#6e0f0f;">
            ✗
        </div>

        <div class="logo-title" style="margin-bottom:6px;">
            Código incorrecto
        </div>
        <div class="logo-sub" style="margin-bottom:24px;">
            El código ingresado no es válido o ya expiró
        </div>

        <a href="verificar_2fa.php" 
           style="display:block; text-decoration:none; text-align:center; padding:11px; background:#7f77dd; color:#fff; border-radius:8px; font-weight:600;">
            Intentar de nuevo
        </a>

        <div class="link-bottom">
            <a href="login.php">← Volver al login</a>
        </div>

    </div>
</body>
</html>
<?php
}
?>