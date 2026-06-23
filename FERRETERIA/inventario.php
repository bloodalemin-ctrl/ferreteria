<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    try {
        $sql_insert = "INSERT INTO productos (sku, codigo_barras, nombre, id_presentacion, stock_minimo, precio_venta, precio_mayoreo, id_marca, id_categoria, es_perecedero) VALUES (:sku, :codigo, :nombre, :presentacion, :stock, :p_venta, :p_mayoreo, :marca, :categoria, :perecedero)";
        $stmt_in = $pdo->prepare($sql_insert);
        $stmt_in->execute(['sku' => $_POST['sku'], 'codigo' => $_POST['codigo_barras'], 'nombre' => $_POST['nombre'], 'presentacion' => $_POST['id_presentacion'], 'stock' => $_POST['stock_minimo'], 'p_venta' => $_POST['precio_venta'], 'p_mayoreo' => $_POST['precio_mayoreo'], 'marca' => $_POST['id_marca'], 'categoria' => $_POST['id_categoria'], 'perecedero' => $_POST['es_perecedero']]);
        header("Location: inventario.php?success=1"); exit;
    } catch (PDOException $e) { $error_msg = "Error al guardar: " . $e->getMessage(); }
}

$productos = $pdo->query("SELECT p.*, m.nombre AS marca, c.nombre AS categoria, pr.nombre AS presentacion FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca LEFT JOIN categorias c ON p.id_categoria = c.id_categoria LEFT JOIN presentaciones pr ON p.id_presentacion = pr.id_presentacion ORDER BY p.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$marcas = $pdo->query("SELECT * FROM marcas ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$presentaciones = $pdo->query("SELECT * FROM presentaciones ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - Ferretería Toño</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo"><div class="logo-icon">FT</div><h2>Ferretería Toño</h2></div>
        <div class="user-info"><div class="user-icon">👤</div><span>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span><a href="logout.php" class="logout-btn">Salir</a></div>
    </header>

    <aside>
        <h3><?php echo htmlspecialchars($_SESSION['usuario_rol']); ?></h3><p>Menú Principal</p>
        <nav>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-usuarios')" style="cursor: pointer;"><span>👥 Usuarios</span> <span>▼</span></div><ul class="submenu" id="menu-usuarios"><li><a href="#">▶ Empleados</a></li><li><a href="usuarios.php">▶ Listar Usuarios</a></li><li><a href="#">▶ Tipo de Usuario</a></li></ul></li>
                
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-almacen')" style="cursor: pointer;"><span>📦 Almacen</span> <span>▼</span></div><ul class="submenu" id="menu-almacen" style="display:block;"><li style="background-color: #e8daef; font-weight: bold;"><a href="inventario.php">▶ Inventario</a></li><li><a href="#">▶ Marcas / Categorías</a></li></ul></li>
                
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-compras')"><span>📥 Compras</span> <span>▼</span></div><ul class="submenu" id="menu-compras"><li><a href="#">▶ Historial Compras</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-ventas')"><span>🛒 Ventas</span> <span>▼</span></div><ul class="submenu" id="menu-ventas"><li><a href="#">▶ Clientes</a></li><li><a href="nueva_venta.php">▶ Nueva Venta</a></li><li><a href="#">▶ Historial de Ventas</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-caja')"><span>💵 Caja</span> <span>▼</span></div><ul class="submenu" id="menu-caja"><li><a href="#">▶ Control de Caja</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-apartados')"><span>📑 Apartados</span> <span>▼</span></div><ul class="submenu" id="menu-apartados"><li><a href="#">▶ Control Apartados</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-reportes')"><span>📈 Reportes</span> <span>▼</span></div><ul class="submenu" id="menu-reportes"><li><a href="#">▶ Generar Reportes</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-config')"><span>⚙️ Configuración</span> <span>▼</span></div><ul class="submenu" id="menu-config"><li><a href="#">▶ Ajustes</a></li></ul></li>
            </ul>
        </nav>
    </aside>

    <main>
        <div class="header-actions">
            <div><h1>Gestión de Inventario</h1><p>Productos en BD: <strong><?php echo count($productos); ?></strong></p></div>
            <button class="btn-azul" onclick="abrirModal()">+ Agregar Producto</button>
        </div>
        <div style="background: white; border: 1px solid #ddd; padding: 10px; max-height: 65vh; overflow-y: auto;">
            <table style="min-width:1100px;">
                <thead><tr><th>SKU</th><th>Código Barras</th><th>Producto</th><th>Marca</th><th>Categoría</th><th>Precio Venta</th><th>Min.</th></tr></thead>
                <tbody>
                    <?php foreach ($productos as $prod): ?>
                    <tr><td><strong><?php echo $prod['sku']; ?></strong></td><td><?php echo $prod['codigo_barras'] ?? 'N/A'; ?></td><td><?php echo $prod['nombre']; ?></td><td><?php echo $prod['marca']; ?></td><td><?php echo $prod['categoria']; ?></td><td style="color:#27ae60; font-weight:bold;">$<?php echo number_format($prod['precio_venta'],2); ?></td><td class="low-stock"><?php echo $prod['stock_minimo']; ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalProducto" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2>Nuevo Producto</h2><span class="close-btn" onclick="cerrarModal()">&times;</span></div>
            <form action="inventario.php" method="POST">
                <input type="hidden" name="add_product" value="1">
                <div class="form-grid">
                    <div class="form-group"><label>Nombre del producto:</label><input type="text" name="nombre" required></div>
                    <div class="form-group"><label>Código del producto (SKU):</label><input type="text" name="sku" required></div>
                    <div class="form-group"><label>Presentación:</label><select name="id_presentacion" required><?php foreach($presentaciones as $p): ?><option value="<?php echo $p['id_presentacion']; ?>"><?php echo $p['nombre']; ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Código de barras:</label><input type="text" name="codigo_barras"></div>
                    <div class="form-group"><label>Precio Venta:</label><input type="number" step="0.01" name="precio_venta" required></div>
                    <div class="form-group"><label>P. Mayoreo:</label><input type="number" step="0.01" name="precio_mayoreo" required></div>
                    <div class="form-group"><label>Marca:</label><select name="id_marca" required><?php foreach($marcas as $m): ?><option value="<?php echo $m['id_marca']; ?>"><?php echo $m['nombre']; ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Categoría:</label><select name="id_categoria" required><?php foreach($categorias as $c): ?><option value="<?php echo $c['id_categoria']; ?>"><?php echo $c['nombre']; ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>S. mínimo:</label><input type="number" name="stock_minimo" required value="5"></div>
                    <div class="form-group"><label>¿Es Perecedero?</label><select name="es_perecedero" required><option value="0">No</option><option value="1">Sí</option></select></div>
                    <div class="form-actions"><button type="button" class="btn-gris" onclick="cerrarModal()">Cancelar</button><button type="submit" class="btn-azul">+ Agregar</button></div>
                </div>
            </form>
        </div>
    </div>
    <script>
        var modal = document.getElementById("modalProducto");
        function abrirModal() { modal.style.display = "block"; }
        function cerrarModal() { modal.style.display = "none"; }
        function toggleSubmenu(id) { var sub = document.getElementById(id); sub.style.display = (sub.style.display === "none" || sub.style.display === "") ? "block" : "none"; }
    </script>
</body>
</html>