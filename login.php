<?php
include 'conn.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $sql = "SELECT * FROM Clientes WHERE nombre = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $_SESSION['usuario'] = $user;
        header("Location: vista_bancaria.php");
    } else {
        echo "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Bancario</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <button type="submit">Acceder</button>
    </form>

    <br>
    <hr>
    <h3>¿Eres nuevo?</h3>
    <a href="registro_cliente.php">Registrar Nuevo Cliente</a><br>
    <a href="registro_cuenta.php">Registrar Nueva Cuenta</a>
</body>
</html>