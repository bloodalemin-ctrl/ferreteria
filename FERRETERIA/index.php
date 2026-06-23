<?php session_start(); 
if(isset($_SESSION['usuario_id'])) { header("Location: dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Ferretería Toño</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="container">
            <div class="logo-icon" style="margin: 0 auto 15px auto; width: 60px; height: 60px; font-size: 24px;">FT</div>
            <h2>Ferretería Toño</h2>
            <?php if(isset($_GET['error'])) echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>"; ?>
            <form action="login_process.php" method="POST">
                <input type="text" name="usuario" placeholder="Usuario" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>