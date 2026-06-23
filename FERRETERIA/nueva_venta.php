<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$productos_db = $pdo->query("SELECT sku, nombre, precio_venta FROM productos ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$productos_json = json_encode($productos_db);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta - Ferretería Toño</title>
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
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-almacen')" style="cursor: pointer;"><span>📦 Almacen</span> <span>▼</span></div><ul class="submenu" id="menu-almacen"><li><a href="inventario.php">▶ Inventario</a></li><li><a href="#">▶ Marcas / Categorías</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-compras')"><span>📥 Compras</span> <span>▼</span></div><ul class="submenu" id="menu-compras"><li><a href="#">▶ Historial Compras</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-ventas')" style="cursor: pointer;"><span>🛒 Ventas</span> <span>▼</span></div><ul class="submenu" id="menu-ventas" style="display:block;"><li><a href="#">▶ Clientes</a></li><li style="background-color: #e8daef; font-weight: bold;"><a href="nueva_venta.php">▶ Nueva Venta</a></li><li><a href="#">▶ Historial de Ventas</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-caja')"><span>💵 Caja</span> <span>▼</span></div><ul class="submenu" id="menu-caja"><li><a href="#">▶ Control de Caja</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-apartados')"><span>📑 Apartados</span> <span>▼</span></div><ul class="submenu" id="menu-apartados"><li><a href="#">▶ Control Apartados</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-reportes')"><span>📈 Reportes</span> <span>▼</span></div><ul class="submenu" id="menu-reportes"><li><a href="#">▶ Generar Reportes</a></li></ul></li>
                <li><div class="has-submenu" onclick="toggleSubmenu('menu-config')"><span>⚙️ Configuración</span> <span>▼</span></div><ul class="submenu" id="menu-config"><li><a href="#">▶ Ajustes</a></li></ul></li>
            </ul>
        </nav>
    </aside>

    <main>
        <h1>Nueva Venta</h1>
        <div class="pos-container">
            <div class="pos-main">
                <div class="search-bar">
                    <div class="form-group" style="flex:0.3;"><label>Cliente:</label><select><option>Público General</option></select></div>
                    <div class="form-group"><label>Buscar Producto:</label><input type="text" id="buscador_producto" list="lista_productos" placeholder="Ingrese nombre del producto"><datalist id="lista_productos"><?php foreach($productos_db as $p): ?><option value="<?php echo $p['sku']; ?> | <?php echo htmlspecialchars($p['nombre']); ?>"><?php endforeach; ?></datalist></div>
                    <button class="btn-azul" onclick="agregarProducto()" style="background-color:#5c6bc0;">Agregar</button>
                </div>
                <table>
                    <thead><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Acción</th></tr></thead>
                    <tbody id="cuerpo_carrito"><tr id="fila_vacia"><td colspan="5" style="text-align:center; color:#ccc;">El carrito está vacío</td></tr></tbody>
                </table>
            </div>
            <div class="pos-sidebar">
                <h3>Resumen de venta</h3>
                <div class="summary-row"><span>Subtotal</span><span id="resumen_subtotal">$ 0.00</span></div>
                <div class="summary-row total-row" style="border:none; margin:0; padding:0; font-size:18px;"><span>Total</span><span id="resumen_total" style="color:#e74c3c;">$ 0.00</span></div>
                <button class="btn-azul" style="background:#e74c3c; width:100%; margin-top:20px; padding:12px;" onclick="location.reload();">Cancelar</button>
                <button class="btn-azul" style="background:#2ecc71; width:100%; margin-top:10px; padding:12px;" onclick="alert('Venta procesada con éxito');">Confirmar Pago</button>
            </div>
        </div>
    </main>
    <script>
        const catalogo = <?php echo $productos_json; ?>; let carrito = [];
        function agregarProducto() {
            const input = document.getElementById('buscador_producto').value; if(!input) return;
            const sku = input.split(" | ")[0]; const prod = catalogo.find(p => p.sku === sku);
            if(!prod) return alert("No encontrado");
            const idx = carrito.findIndex(i => i.sku === sku);
            if(idx !== -1) { carrito[idx].cantidad++; } else { carrito.push({sku: prod.sku, nombre: prod.nombre, precio: parseFloat(prod.precio_venta), cantidad: 1}); }
            document.getElementById('buscador_producto').value = ''; actualizarUI();
        }
        function cambiarCantidad(idx, d) { carrito[idx].cantidad += d; if(carrito[idx].cantidad <= 0) carrito.splice(idx,1); actualizarUI(); }
        function actualizarUI() {
            const tbody = document.getElementById('cuerpo_carrito'); tbody.innerHTML = ''; if(carrito.length===0) { tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:#ccc;">El carrito está vacío</td></tr>'; document.getElementById('resumen_subtotal').innerText='$ 0.00'; document.getElementById('resumen_total').innerText='$ 0.00'; return; }
            let sub = 0; carrito.forEach((item, idx) => {
                sub += item.precio * item.cantidad; tbody.innerHTML += `<tr><td>${item.sku}</td><td>${item.nombre}</td><td>$${item.precio.toFixed(2)}</td><td><button onclick="cambiarCantidad(${idx},-1)">-</button> ${item.cantidad} <button onclick="cambiarCantidad(${idx},1)">+</button></td><td><button onclick="carrito.splice(${idx},1);actualizarUI();" style="background:#e74c3c; color:white; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;">Eliminar</button></td></tr>`;
            });
            document.getElementById('resumen_subtotal').innerText = '$ ' + sub.toFixed(2); document.getElementById('resumen_total').innerText = '$ ' + sub.toFixed(2);
        }
        function toggleSubmenu(id) { var sub = document.getElementById(id); sub.style.display = (sub.style.display === "none" || sub.style.display === "") ? "block" : "none"; }
    </script>
</body>
</html>