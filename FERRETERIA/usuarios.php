<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

// --------------------------------------------------------
// LÓGICA PARA GUARDAR EL EMPLEADO / USUARIO COMPLETO
// --------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    try {
        // Iniciar transacción (Si una tabla falla, no se guarda nada a medias)
        $pdo->beginTransaction();

        // 1. Insertar Dirección
        $sql_dir = "INSERT INTO direcciones (calle, no_ext, no_int, cp, colonia, alcaldia, id_estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_dir = $pdo->prepare($sql_dir);
        $stmt_dir->execute([
            $_POST['calle'], $_POST['no_ext'], $_POST['no_int'] ?: null, 
            $_POST['cp'], $_POST['colonia'], $_POST['alcaldia'], $_POST['id_estado']
        ]);
        $id_direccion = $pdo->lastInsertId();

        // 2. Insertar Persona
        $tel1 = $_POST['lada1'] . ' ' . $_POST['telefono_1'];
        $tel2 = (!empty($_POST['lada2']) && !empty($_POST['telefono_2'])) ? $_POST['lada2'] . ' ' . $_POST['telefono_2'] : null;
        
        $sql_per = "INSERT INTO persona (nombre, correo, telefono_1, telefono_2, id_direccion) 
                    VALUES (?, ?, ?, ?, ?)";
        $stmt_per = $pdo->prepare($sql_per);
        $stmt_per->execute([$_POST['nombre'], $_POST['correo'], $tel1, $tel2, $id_direccion]);
        $id_persona = $pdo->lastInsertId();

        // 3. Insertar Usuario (Credenciales)
        $sql_usu = "INSERT INTO usuarios (usuario, contrasena, id_tipo_usuario) VALUES (?, ?, ?)";
        $stmt_usu = $pdo->prepare($sql_usu);
        $stmt_usu->execute([$_POST['usuario'], $_POST['contrasena'], $_POST['id_tipo_usuario']]);
        $id_usuario = $pdo->lastInsertId();

        // 4. Insertar Empleado (Vinculando todo)
        $sql_emp = "INSERT INTO empleados (id_usuario, id_tipo_empleado, id_persona, id_estado_emp, curp) 
                    VALUES (?, ?, ?, ?, ?)";
        $stmt_emp = $pdo->prepare($sql_emp);
        // Por defecto lo ponemos activo (ID 1 de estado_empleado asumiendo que 1 es 'Activo')
        $stmt_emp->execute([$id_usuario, $_POST['id_tipo_empleado'], $id_persona, 1, $_POST['curp']]);

        // Confirmar transacción
        $pdo->commit();
        header("Location: usuarios.php?success=1"); 
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_msg = "Error al guardar: " . $e->getMessage();
    }
}

// --------------------------------------------------------
// CONSULTAS DE CATÁLOGOS PARA EL FORMULARIO
// --------------------------------------------------------
$usuarios_sistema = $pdo->query("SELECT u.usuario, u.contrasena, t.tipo AS tipo_usuario, p.nombre AS nombre_real FROM usuarios u INNER JOIN tipo_usuario t ON u.id_tipo_usuario = t.id_tipo_usuario LEFT JOIN empleados e ON u.id_usuario = e.id_usuario LEFT JOIN persona p ON e.id_persona = p.id_persona ORDER BY u.usuario ASC")->fetchAll(PDO::FETCH_ASSOC);

$tipos_usuario = $pdo->query("SELECT * FROM tipo_usuario ORDER BY tipo ASC")->fetchAll(PDO::FETCH_ASSOC);
$tipos_empleado = $pdo->query("SELECT * FROM tipo_empleado ORDER BY tipo ASC")->fetchAll(PDO::FETCH_ASSOC);
$estados_rep = $pdo->query("SELECT * FROM estados_republica ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);

$user_nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
$user_rol = $_SESSION['usuario_rol'] ?? 'Rol';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios - Ferretería Toño</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo"><div class="logo-icon">FT</div><h2>Ferretería Toño</h2></div>
        <div class="user-info"><div class="user-icon">👤</div><span>Hola, <?php echo htmlspecialchars($user_nombre); ?></span><a href="logout.php" class="logout-btn">Salir</a></div>
    </header>

    <aside>
        <h3><?php echo htmlspecialchars($user_rol); ?></h3><p>Menú Principal</p>
        <nav>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-usuarios')" style="cursor: pointer;"><span>👥 Usuarios</span> <span>▼</span></div><ul class="submenu" id="menu-usuarios" style="display: block;"><li style="background-color: #e8daef; font-weight: bold;"><a href="usuarios.php">▶ Listar Usuarios</a></li><li><a href="#">▶ Empleados</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-almacen')"><span>📦 Almacén</span> <span>▼</span></div><ul class="submenu" id="menu-almacen"><li><a href="inventario.php">▶ Inventario</a></li><li><a href="#">▶ Marcas / Categorías</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-compras')"><span>📥 Compras</span> <span>▼</span></div><ul class="submenu" id="menu-compras"><li><a href="#">▶ Historial Compras</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-ventas')"><span>🛒 Ventas</span> <span>▼</span></div><ul class="submenu" id="menu-ventas"><li><a href="nueva_venta.php">▶ Nueva Venta</a></li><li><a href="#">▶ Clientes</a></li><li><a href="#">▶ Historial de Ventas</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-caja')"><span>💵 Caja</span> <span>▼</span></div><ul class="submenu" id="menu-caja"><li><a href="#">▶ Control de Caja</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-apartados')"><span>📑 Apartados</span> <span>▼</span></div><ul class="submenu" id="menu-apartados"><li><a href="#">▶ Control Apartados</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-reportes')"><span>📈 Reportes</span> <span>▼</span></div><ul class="submenu" id="menu-reportes"><li><a href="#">▶ Generar Reportes</a></li></ul></li>
            </ul>
        </nav>
    </aside>

    <main>
        <div class="header-actions">
            <div><h1>Lista de usuarios</h1><p>Perfiles registrados: <strong><?php echo count($usuarios_sistema); ?></strong></p></div>
            <button class="btn-azul" onclick="abrirModal()">+ Agregar Usuario</button>
        </div>

        <?php if(isset($_GET['success'])): ?><p style="color: green; background: #e8f8f5; padding: 10px;">✅ Usuario registrado con éxito.</p><?php endif; ?>
        <?php if(isset($error_msg)): ?><p style="color: red; background: #fdedec; padding: 10px;">❌ <?php echo $error_msg; ?></p><?php endif; ?>

        <div style="background: white; border: 1px solid #ddd; padding: 10px; max-height: 65vh; overflow-y: auto;">
            <table>
                <thead><tr><th>Nombre Real</th><th>Usuario (Login)</th><th>Contraseña</th><th>Tipo de Usuario</th></tr></thead>
                <tbody>
                    <?php foreach ($usuarios_sistema as $user): ?>
                    <tr><td><?php echo htmlspecialchars($user['nombre_real'] ?? 'Sin empleado vinculado'); ?></td><td><strong><?php echo htmlspecialchars($user['usuario']); ?></strong></td><td>•••••••• (<?php echo htmlspecialchars($user['contrasena']); ?>)</td><td><?php echo htmlspecialchars($user['tipo_usuario']); ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- MODAL NUEVO USUARIO (Conforme al diseño image_b4ac5d.png) -->
    <div id="modalUsuario" class="modal">
        <div class="modal-content" style="max-width: 900px; background-color: #fcfcfc;">
            <div class="modal-header" style="border:none; margin-bottom:0;">
                <h1 style="margin: 0; font-size: 28px;">Nuevo Usuario</h1>
                <span class="close-btn" onclick="cerrarModal()">&times;</span>
            </div>
            
            <form action="usuarios.php" method="POST">
                <input type="hidden" name="add_user" value="1">
                
                <!-- 1. USUARIO / EMPLEADO -->
                <fieldset>
                    <legend>Usuario / Empleado</legend>
                    <div class="row">
                        <div class="col">
                            <label>Usuario:</label>
                            <input type="text" name="usuario" required>
                        </div>
                        <div class="col">
                            <label>Contraseña:</label>
                            <input type="text" name="contrasena" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Tipo de Empleado:</label>
                            <select name="id_tipo_empleado" required>
                                <option value="">Elige una opción</option>
                                <?php foreach($tipos_empleado as $te): ?>
                                    <option value="<?php echo $te['id_tipo_empleado']; ?>"><?php echo htmlspecialchars($te['tipo']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col">
                            <label>Rol de Sistema:</label>
                            <select name="id_tipo_usuario" required>
                                <option value="">Elige el nivel de acceso</option>
                                <?php foreach($tipos_usuario as $tu): ?>
                                    <option value="<?php echo $tu['id_tipo_usuario']; ?>"><?php echo htmlspecialchars($tu['tipo']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <!-- 2. DATOS PERSONALES -->
                <fieldset>
                    <legend>Datos</legend>
                    <div class="row">
                        <div class="col">
                            <label>Nombre del usuario:</label>
                            <input type="text" name="nombre" placeholder="Ingrese nombre del empleado" required style="width: 100%;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Correo electrónico:</label>
                            <input type="email" name="correo" placeholder="Ej. empleado_fulano@gmail.com">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Teléfono 1:</label>
                            <div class="tel-group">
                                + <input type="text" name="lada1" class="lada" placeholder="Lada" required>
                                <input type="text" name="telefono_1" required>
                            </div>
                        </div>
                        <div class="col">
                            <label>Teléfono 2:</label>
                            <div class="tel-group">
                                + <input type="text" name="lada2" class="lada" placeholder="Lada">
                                <input type="text" name="telefono_2" placeholder="Opcional">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col" style="flex: 0.5;">
                            <label>CURP:</label>
                            <input type="text" name="curp" placeholder="Ej. JURM021023HDFRRGE3" required>
                        </div>
                    </div>
                </fieldset>

                <!-- 3. DIRECCIÓN -->
                <fieldset>
                    <legend>Dirección</legend>
                    <div class="row">
                        <div class="col" style="flex: 2;">
                            <label>Calle:</label>
                            <input type="text" name="calle" required>
                        </div>
                        <div class="col" style="flex: 0.5;">
                            <label>C.P.:</label>
                            <input type="text" name="cp" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>No. Ext.:</label>
                            <input type="text" name="no_ext" required>
                        </div>
                        <div class="col">
                            <label>No. Int.:</label>
                            <input type="text" name="no_int">
                        </div>
                        <div class="col">
                            <label>Colonia:</label>
                            <input type="text" name="colonia" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Alcaldía:</label>
                            <input type="text" name="alcaldia" placeholder="Escribe la alcaldía o municipio" required>
                        </div>
                        <div class="col">
                            <label>Estado:</label>
                            <select name="id_estado" required>
                                <option value="">Elige una opción</option>
                                <?php foreach($estados_rep as $est): ?>
                                    <option value="<?php echo $est['id_estado']; ?>"><?php echo htmlspecialchars($est['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <div style="display:flex; justify-content: flex-end; margin-top:20px;">
                    <button type="submit" class="btn-cyan">+ Agregar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        var modal = document.getElementById("modalUsuario");
        function abrirModal() { modal.style.display = "block"; }
        function cerrarModal() { modal.style.display = "none"; }
        function toggleSubmenu(id) { var sub = document.getElementById(id); sub.style.display = (sub.style.display === "none" || sub.style.display === "") ? "block" : "none"; }
    </script>
</body>
</html>