<?php
$host = "localhost";
$bd = "company_info";
$usuario = "miUsuario";      // ← tu nuevo usuario
$contrasena = "miContrasena123";  // ← tu nueva contraseña
try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$bd;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}

?>