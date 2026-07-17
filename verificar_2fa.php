<?php
session_start();
if (!isset($_SESSION["2fa_usuario_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación 2FA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="logo-area">
            <div class="logo-icon"><img src="img/Shield_Logo" alt="Shield Logo" width="36" height="36"></div>
            <div class="logo-title">Verificación 2FA</div>
            <div class="logo-sub">Abre Google Authenticator</div>
        </div>
        <p class="hint">Ingresa el código de 6 dígitos de tu app</p>
        <form action="confirmar_2fa.php" method="POST">
            <label>Código</label>
            <input type="text" name="codigo" placeholder="000000" maxlength="6" required autofocus>
            <button type="submit">Verificar código</button>
        </form>
        <div class="link-bottom">
            <a href="login.php">← Volver al login</a>
        </div>
    </div>
</body>
</html>