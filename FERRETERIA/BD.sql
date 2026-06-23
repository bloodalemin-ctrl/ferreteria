-- ========================================================
-- SISTEMA DE CONTROL DE INVENTARIO Y VENTAS (FERRETERÍA)
-- MÉTODO: PEPS (Primeras Entradas, Primeras Salidas)
-- MOTOR: MySQL (InnoDB)
-- ========================================================

CREATE DATABASE IF NOT EXISTS ferreteria_peps CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE ferreteria_peps;

-- ========================================================
-- 1. MÓDULO BASE (DIRECCIONES Y ENTIDADES EXTERNAS)
-- ========================================================

-- Catálogo de Estados de la República (Para direcciones)
CREATE TABLE catalogo_estados_republica (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Catálogo de Tipos de Persona (Para proveedores/clientes: Física o Moral)
CREATE TABLE catalogo_tipo_persona (
    id_tipo_persona INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabla centralizada para Direcciones (Reusable)
CREATE TABLE direcciones (
    id_direccion INT AUTO_INCREMENT PRIMARY KEY,
    calle VARCHAR(150) NOT NULL,
    no_ext VARCHAR(20) NOT NULL,
    no_int VARCHAR(20) NULL,
    cp VARCHAR(10) NOT NULL,
    colonia VARCHAR(100) NOT NULL,
    alcaldia VARCHAR(100) NOT NULL,
    id_estado INT NOT NULL,
    FOREIGN KEY (id_estado) REFERENCES catalogo_estados_republica(id_estado)
) ENGINE=InnoDB;

-- Tabla PERSONA (Directorio Central: Absorbe los teléfonos y RFC del proveedor)
CREATE TABLE persona (
    id_persona INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(100) NULL,
    telefono_1 VARCHAR(20) NULL,
    telefono_2 VARCHAR(20) NULL,
    rfc VARCHAR(13) NULL,
    id_direccion INT NULL,
    FOREIGN KEY (id_direccion) REFERENCES direcciones(id_direccion) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ========================================================
-- 2. MÓDULO: USUARIOS, EMPLEADOS Y PROVEEDORES
-- ========================================================

-- Catálogo de Tipos de Usuario (Roles de sistema)
CREATE TABLE tipo_usuario (
    id_tipo_usuario INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- Tabla de Usuarios (Credenciales)
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    contrasena VARCHAR(60) NOT NULL,
    id_tipo_usuario INT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tipo_usuario) REFERENCES tipo_usuario(id_tipo_usuario)
) ENGINE=InnoDB;

-- Catálogo de Tipos de Empleado (Puestos de trabajo)
CREATE TABLE tipo_empleado (
    id_tipo_empleado INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- Tabla Central de Empleados
CREATE TABLE empleados (
    id_empleado INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_tipo_empleado INT NOT NULL,
    id_persona INT NOT NULL,
    curp VARCHAR(18) NOT NULL UNIQUE, -- El CURP se pasa exclusivamente al Empleado
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_tipo_empleado) REFERENCES tipo_empleado(id_tipo_empleado),
    FOREIGN KEY (id_persona) REFERENCES persona(id_persona) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla Principal de Proveedores
CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    id_persona INT NOT NULL, -- Vinculado al directorio central (Persona)
    id_tipo_persona INT NOT NULL, -- Se mueve aquí el tipo (Física/Moral)
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_persona) REFERENCES persona(id_persona) ON DELETE RESTRICT,
    FOREIGN KEY (id_tipo_persona) REFERENCES catalogo_tipo_persona(id_tipo_persona)
) ENGINE=InnoDB;

-- ========================================================
-- 3. MÓDULO: ALMACÉN (CATÁLOGOS BASE)
-- ========================================================

CREATE TABLE marcas (
    id_marca INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- CATEGORÍAS RECURSIVAS (Permite infinitas subcategorías)
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    id_categoria_padre INT NULL, -- NULL significa que es categoría principal (Nivel 1)
    FOREIGN KEY (id_categoria_padre) REFERENCES categorias(id_categoria) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Presentación (Unidad de medida en la que se vende: Pieza, Cajas, Metros, Kilos)
CREATE TABLE presentaciones (
    id_presentacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE 
) ENGINE=InnoDB;

-- CATÁLOGO MAESTRO DE PRODUCTOS
CREATE TABLE productos (
    sku VARCHAR(50) PRIMARY KEY,
    codigo_barras VARCHAR(100) NULL,
    nombre VARCHAR(150) NOT NULL,
    id_presentacion INT NOT NULL, -- Unidad en la que se vende
    stock_minimo INT NOT NULL DEFAULT 0,
    precio_venta DECIMAL(10,2) NOT NULL,
    precio_mayoreo DECIMAL(10,2) NOT NULL,
    id_marca INT NOT NULL,
    id_categoria INT NOT NULL, -- Apunta a la categoría o subcategoría específica
    es_perecedero TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (id_presentacion) REFERENCES presentaciones(id_presentacion),
    FOREIGN KEY (id_marca) REFERENCES marcas(id_marca),
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
) ENGINE=InnoDB;

-- ========================================================
-- 4. MÓDULO: COMPRAS (EL INGRESO AL PEPS)
-- ========================================================

-- Historial general de la factura de compra
CREATE TABLE compras_historial (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_proveedor INT NOT NULL,
    id_usuario INT NOT NULL, -- Usuario que registró la compra
    fecha_compra TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_compra DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- MOTOR PEPS: TABLA DE LOTES (Aquí se controla el inventario real y el costo)
CREATE TABLE lotes_inventario (
    id_lote INT AUTO_INCREMENT PRIMARY KEY,
    sku_producto VARCHAR(50) NOT NULL,
    id_compra INT NULL, -- NULL si es ajuste de inventario inicial
    fecha_ingreso TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_caducidad DATE NULL, -- Aplica a perecederos (cemento, químicos, etc.)
    costo_compra_unitario DECIMAL(10,2) NOT NULL,
    cantidad_inicial INT NOT NULL,
    cantidad_disponible INT NOT NULL, -- ESTE CAMPO BAJA CON LAS VENTAS
    FOREIGN KEY (sku_producto) REFERENCES productos(sku) ON DELETE RESTRICT,
    FOREIGN KEY (id_compra) REFERENCES compras_historial(id_compra)
) ENGINE=InnoDB;

-- ========================================================
-- 5. MÓDULO: VENTAS Y CLIENTES (LA SALIDA DEL PEPS)
-- ========================================================

-- Catálogo de Métodos de Pago
CREATE TABLE catalogo_metodo_pago (
    id_metodo_pago INT AUTO_INCREMENT PRIMARY KEY,
    metodo VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NULL,
    rfc VARCHAR(13) NULL,
    correo VARCHAR(100) NULL,
    id_direccion INT NULL, 
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_direccion) REFERENCES direcciones(id_direccion) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ventas_historial (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NULL, -- NULL para "Público en General"
    id_usuario INT NOT NULL, -- Cajero que hizo la venta
    fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_venta DECIMAL(10,2) NOT NULL,
    id_metodo_pago INT NOT NULL, 
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_metodo_pago) REFERENCES catalogo_metodo_pago(id_metodo_pago)
) ENGINE=InnoDB;

-- DETALLE DE VENTAS (Con vínculo directo al lote para costeo PEPS)
CREATE TABLE ventas_detalle (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    sku_producto VARCHAR(50) NOT NULL,
    id_lote INT NOT NULL, -- Identifica exactamente de qué lote salió la pieza
    cantidad INT NOT NULL,
    precio_venta_unitario DECIMAL(10,2) NOT NULL,
    costo_compra_unitario DECIMAL(10,2) NOT NULL, -- Se guarda aquí para reportes de utilidades
    FOREIGN KEY (id_venta) REFERENCES ventas_historial(id_venta) ON DELETE CASCADE,
    FOREIGN KEY (sku_producto) REFERENCES productos(sku),
    FOREIGN KEY (id_lote) REFERENCES lotes_inventario(id_lote)
) ENGINE=InnoDB;

-- ========================================================
-- 6. MÓDULO: CAJA Y APARTADOS
-- ========================================================

-- Catálogo de Tipos de Movimiento de Caja
CREATE TABLE catalogo_tipo_movimiento (
    id_tipo_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    movimiento VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Catálogo de Estados de Apartado
CREATE TABLE catalogo_estado_apartado (
    id_estado_apartado INT AUTO_INCREMENT PRIMARY KEY,
    estado VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE caja_control (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_tipo_movimiento INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    descripcion TEXT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_tipo_movimiento) REFERENCES catalogo_tipo_movimiento(id_tipo_movimiento)
) ENGINE=InnoDB;

CREATE TABLE apartados (
    id_apartado INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha_inicio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_limite DATE NOT NULL,
    total_apartado DECIMAL(10,2) NOT NULL,
    saldo_pendiente DECIMAL(10,2) NOT NULL,
    id_estado_apartado INT NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_estado_apartado) REFERENCES catalogo_estado_apartado(id_estado_apartado)
) ENGINE=InnoDB;

-- Detalle de apartados congelando stock
CREATE TABLE apartados_detalle (
    id_apartado_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_apartado INT NOT NULL,
    sku_producto VARCHAR(50) NOT NULL,
    id_lote INT NOT NULL, -- Reserva la mercancía del lote
    cantidad INT NOT NULL,
    FOREIGN KEY (id_apartado) REFERENCES apartados(id_apartado) ON DELETE CASCADE,
    FOREIGN KEY (sku_producto) REFERENCES productos(sku),
    FOREIGN KEY (id_lote) REFERENCES lotes_inventario(id_lote)
) ENGINE=InnoDB;