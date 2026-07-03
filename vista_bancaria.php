<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include 'conn.php';
$sql = "SELECT Clientes.nombre, Cuentas.num_cuenta 
        FROM Clientes 
        INNER JOIN Cuentas ON Clientes.id_cliente = Cuentas.id_cliente 
        ORDER BY Cuentas.id_cuenta DESC LIMIT 1";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vista Bancaria</title>
</head>
<body>
    <h1>Información Bancaria</h1>
    <?php
    if ($fila = $resultado->fetch_assoc()) {
        echo "Cliente: " . $fila['nombre'] . "<br>";
        echo "Cuenta: " . $fila['num_cuenta'];
    } else {
        echo "No hay registros disponibles.";
    }
    ?>
    <br><br>
    <a href="login.php">Cerrar sesión</a>
</body>
</html>