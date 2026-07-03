<?php
include 'conn.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conexion->prepare("INSERT INTO Cuentas (num_cuenta, id_cliente) VALUES (?, ?)");
    $stmt->bind_param("si", $_POST['num_cuenta'], $_POST['id_cliente']);
    $stmt->execute();
    header("Location: login.php");
    exit();
}
$resultado = $conexion->query("SELECT id_cliente, nombre FROM Clientes ORDER BY id_cliente DESC LIMIT 1");
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <form method="POST">
        <select name="id_cliente">
            <?php while ($fila = $resultado->fetch_assoc()) { echo "<option value='".$fila['id_cliente']."'>".$fila['nombre']."</option>"; } ?>
        </select>
        <input type="text" name="num_cuenta" placeholder="Número Cuenta" required>
        <button type="submit">Crear Cuenta</button>
    </form>
</body>
</html>