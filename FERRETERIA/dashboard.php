<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$sql_perfil = "SELECT u.usuario, u.fecha_registro, t.tipo as rol, p.nombre as nombre_real, p.correo, p.telefono_1, e.curp
               FROM usuarios u INNER JOIN tipo_usuario t ON u.id_tipo_usuario = t.id_tipo_usuario
               LEFT JOIN empleados e ON u.id_usuario = e.id_usuario LEFT JOIN persona p ON e.id_persona = p.id_persona
               WHERE u.id_usuario = :id_usuario";
$stmt = $pdo->prepare($sql_perfil);
$stmt->execute(['id_usuario' => $_SESSION['usuario_id']]);
$perfil = $stmt->fetch(PDO::FETCH_ASSOC);

$nombre_mostrar = $perfil['nombre_real'] ?? 'No registrado';
$correo_mostrar = $perfil['correo'] ?? 'No registrado';
$telefono_mostrar = $perfil['telefono_1'] ?? 'No registrado';
$curp_mostrar = $perfil['curp'] ?? 'No registrado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Ferretería Toño</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo"><div class="logo-icon">FT</div><h2>Ferretería Toño</h2></div>
        <div class="user-info"><div class="user-icon">👤</div><span>Hola, <?php echo htmlspecialchars($perfil['usuario']); ?></span><a href="logout.php" class="logout-btn">Salir</a></div>
    </header>

    <aside>
        <h3><?php echo htmlspecialchars($perfil['rol']); ?></h3><p>Menú Principal</p>
        <nav>
            <ul>
                <li style="background-color: #e8daef; font-weight: bold;"><a href="dashboard.php">📊 Dashboard</a></li>
                
                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-usuarios')" style="cursor: pointer;">
                        <span>👥 Usuarios</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-usuarios">
                        <li><a href="#">▶ Empleados</a></li>
                        <li><a href="usuarios.php">▶ Listar Usuarios</a></li>
                        <li><a href="#">▶ Tipo de Usuario</a></li>
                    </ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-almacen')" style="cursor: pointer;">
                        <span>📦 Almacen</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-almacen">
                        <li><a href="inventario.php">▶ Inventario</a></li>
                        <li><a href="#">▶ Marcas / Categorías</a></li>
                    </ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-compras')" style="cursor: pointer;">
                        <span>📥 Compras</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-compras">
                        <li><a href="#">▶ Historial Compras</a></li>
                    </ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-ventas')" style="cursor: pointer;">
                        <span>🛒 Ventas</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-ventas"> 
                        <li><a href="#">▶ Clientes</a></li>
                        <li><a href="nueva_venta.php">▶ Nueva Venta</a></li>
                        <li><a href="#">▶ Historial de Ventas</a></li>
                    </ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-caja')" style="cursor: pointer;">
                        <span>💵 Caja</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-caja"><li><a href="#">▶ Control de Caja</a></li></ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-apartados')" style="cursor: pointer;">
                        <span>📑 Apartados</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-apartados"><li><a href="#">▶ Control Apartados</a></li></ul>
                </li>

                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-reportes')" style="cursor: pointer;">
                        <span>📈 Reportes</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-reportes"><li><a href="#">▶ Generar Reportes</a></li></ul>
                </li>
                
                <li>
                    <div class="has-submenu" onclick="toggleSubmenu('menu-config')" style="cursor: pointer;">
                        <span>⚙️ Configuración</span> <span>▼</span>
                    </div>
                    <ul class="submenu" id="menu-config"><li><a href="#">▶ Ajustes</a></li></ul>
                </li>
            </ul>
        </nav>
    </aside>

    <main>
        <h1>Mi Perfil de Usuario</h1>
        <div style="background: #fdfefe; border: 1px solid #d0d3d4; padding: 20px; border-radius: 8px; max-width: 600px;">
            <h3 style="margin-top: 0;">Datos de la Cuenta</h3>
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($perfil['usuario']); ?></p>
            <p><strong>Acceso:</strong> <?php echo htmlspecialchars($perfil['rol']); ?></p>
            <p><strong>Miembro desde:</strong> <?php echo htmlspecialchars($perfil['fecha_registro']); ?></p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            <h3>Información Personal</h3>
            <p><strong>Nombre Real:</strong> <?php echo htmlspecialchars($nombre_mostrar); ?></p>
            <p><strong>Correo:</strong> <?php echo htmlspecialchars($correo_mostrar); ?></p>
            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono_mostrar); ?></p>
            <p><strong>CURP:</strong> <?php echo htmlspecialchars($curp_mostrar); ?></p>
        </div>
    </main>

    <script>
        function toggleSubmenu(id) {
            var submenu = document.getElementById(id);
            submenu.style.display = (submenu.style.display === "none" || submenu.style.display === "") ? "block" : "none";
        }
    </script>
</body>
</html>