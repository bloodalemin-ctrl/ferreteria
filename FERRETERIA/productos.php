<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// Consulta para traer los productos con sus nombres de marca, categoría y presentación
$sql = "SELECT p.sku, p.nombre, p.precio_venta, p.stock_minimo, 
               m.nombre AS marca, c.nombre AS categoria, pr.nombre AS presentacion 
        FROM productos p
        LEFT JOIN marcas m ON p.id_marca = m.id_marca
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
        LEFT JOIN presentaciones pr ON p.id_presentacion = pr.id_presentacion
        ORDER BY p.nombre ASC";

$stmt = $pdo->query($sql);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos - Ferretería Toño</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <div class="logo">
            <div class="logo-icon">FT</div>
            <h2>Ferretería Toño</h2>
        </div>
        <div class="user-info">
            <div class="user-icon">👤</div>
            <span>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
            <a href="logout.php" class="logout-btn">Salir</a>
        </div>
    </header>

    <aside>
        <h3><?php echo htmlspecialchars($_SESSION['usuario_rol']); ?></h3>
        <p>Menú Principal</p>
        <nav>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="#">🛒 Nueva Venta</a></li>
                <li style="background-color: #f9ebea; font-weight: bold;"><a href="productos.php">📦 Productos (Inventario)</a></li>
                <li><a href="#">👥 Clientes</a></li>
                <li><a href="#">🚚 Proveedores</a></li>
                <li><a href="#">🔙 Devoluciones</a></li>
            </ul>
        </nav>
    </aside>

    <main>
        <h1>Catálogo de Productos</h1>
        <p>Total de productos registrados: <strong><?php echo count($productos); ?></strong></p>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Marca</th>
                        <th>Categoría</th>
                        <th>Presentación</th>
                        <th>Precio Venta</th>
                        <th>Stock Mín.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $prod): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($prod['sku']); ?></strong></td>
                        <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                        <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($prod['presentacion']); ?></td>
                        <td style="color: #27ae60; font-weight: bold;">$<?php echo number_format($prod['precio_venta'], 2); ?></td>
                        <td><?php echo htmlspecialchars($prod['stock_minimo']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>