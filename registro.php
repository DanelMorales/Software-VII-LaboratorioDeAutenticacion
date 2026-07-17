<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-center">

        <div class="card">

            <div class="logo-area">
                <div class="logo-icon">👤</div>
                <div class="logo-title">Crear cuenta</div>
                <div class="logo-sub">Completa tus datos</div>
            </div>

            <form action="registrar.php" method="POST">

                <label>Nombre</label>
                <input type="text" name="nombre" placeholder="Tu nombre" required>

                <label>Apellido</label>
                <input type="text" name="apellido" placeholder="Tu apellido" required>

                <label>Correo</label>
                <input type="email" name="correo" placeholder="usuario@correo.com" required>

                <label>Contraseña</label>
                <input type="password" name="contrasena" placeholder="••••••••" required>

                <label>Sexo</label>
                <select name="sexo" required>
                    <option value="">Seleccione...</option>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </select>

                <button type="submit">Registrarse</button>

            </form>

            <div class="link-bottom">
                ¿Ya tienes cuenta?
                <a href="login.php">Inicia sesión</a>
            </div>

        </div>

    </div>

</body>
</html>