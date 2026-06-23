<?php
session_start();
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // En producción se usa password_verify, aquí comparación directa por rapidez del maquetado
    $stmt = $pdo->prepare("SELECT u.id_usuario, u.usuario, t.tipo as rol 
                           FROM usuarios u 
                           INNER JOIN tipo_usuario t ON u.id_tipo_usuario = t.id_tipo_usuario 
                           WHERE u.usuario = :usuario AND u.contrasena = :contrasena");
    
    $stmt->execute(['usuario' => $usuario, 'contrasena' => $contrasena]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['usuario_id'] = $user['id_usuario'];
        $_SESSION['usuario_nombre'] = $user['usuario'];
        $_SESSION['usuario_rol'] = $user['rol'];
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=1");
    }
}
?>