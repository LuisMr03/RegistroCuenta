<?php
include 'conn.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conexion->prepare("INSERT INTO Clientes (nombre, rfc) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['nombre'], $_POST['rfc']);
    $stmt->execute();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="rfc" placeholder="" required>
        <button type="submit">Guardar Cliente</button>
    </form>
</body>
</html>