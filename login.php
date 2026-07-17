<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">

        <div class="login-image">
            <img src="img/LOGIN.png" alt="Google Authenticator">
        </div>

        <div class="login-form">

            <div class="card">

                <div class="logo-area">
                    <div class="logo-title">Laboratorio 6 de Software VII</div>
                    <div class="logo-sub">Inicia sesión en tu cuenta</div>
                </div>

                <form action="validar_login.php" method="POST">

                    <label>Correo</label>
                    <input type="email" name="correo" placeholder="usuario@correo.com" required>

                    <label>Contraseña</label>
                    <input type="password" name="contrasena" placeholder="••••••••" required>

                    <button type="submit">Iniciar Sesión</button>

                </form>

                <div class="link-bottom">
                    ¿No tienes cuenta?
                    <a href="registro.php">Regístrate</a>
                </div>

            </div>

        </div>

    </div>

</body>
</html>