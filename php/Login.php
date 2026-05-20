<?php
session_start();
include("conexion.php");
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $correo = $_POST['correo'];
    $password = $_POST['password'];
 
    $sql = "SELECT * FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
   
    $resultado = $stmt->get_result();
 
if ($usuario = $resultado->fetch_assoc()) {
 
    if (password_verify($password, $usuario['password'])) {
 
    $_SESSION['usuario_id'] = $usuario['usuario_ID'];
    $_SESSION['nombre'] = $usuario['Nombre'];
    $_SESSION['rol'] = $usuario['rol'];
 
    // REDIRECCIONES (IMPORTANTE POR LA CARPETA /php)
   if (strtolower($usuario['rol']) == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit();
 
    } else {
        echo "Contraseña incorrecta";
    }
    } else {
        echo "Usuario no encontrado";
    }
}
?>
 