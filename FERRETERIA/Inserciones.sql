USE ferreteria;

-- ========================================================
-- 1. INSERCIONES EN CATÁLOGO DE MARCAS (20 Inserciones)
-- ========================================================
INSERT INTO marcas (id_marca, nombre) VALUES
(1, 'URREA'),
(2, 'TRUPER'),
(3, 'FOSET'),
(4, 'PRETUL'),
(5, 'VOLTECK'),
(6, 'FIERO'),
(7, 'HERMEX'),
(8, 'KLINTEK'),
(9, 'DICA'),
(10, 'ROTOPLAS'),
(11, 'CEMEX'),
(12, 'CRUZ AZUL'),
(13, 'RESISTOL'),
(14, 'SIKA'),
(15, '3M'),
(16, 'BOSCH'),
(17, 'MAKITA'),
(18, 'DEWALT'),
(19, 'COMEX'),
(20, 'GENÉRICO');

-- ========================================================
-- 2. INSERCIONES EN PRESENTACIONES / UNIDADES (16 Inserciones)
-- ========================================================
INSERT INTO presentaciones (id_presentacion, nombre) VALUES
(1, 'Pieza'),
(2, 'Caja'),
(3, 'Paquete'),
(4, 'Metro'),
(5, 'Juego'),
(6, 'Bulto'),
(7, 'Kilo'),
(8, 'Bolsa'),
(9, 'Par'),
(10, 'Litro'),
(11, 'Cubeta'),
(12, 'Galón'),
(13, 'Rollo'),
(14, 'Tramo'),
(15, 'Lata'),
(16, 'Gramo');

-- ========================================================
-- 3. INSERCIONES EN CATEGORÍAS Y SUBCATEGORÍAS (25 Inserciones)
-- ========================================================
-- Categorías de Nivel 1 (Principales)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(1, 'Plomería', NULL),
(2, 'Herramientas', NULL),
(3, 'Material Eléctrico', NULL),
(4, 'Construcción y Obra', NULL),
(5, 'Pinturas y Adhesivos', NULL),
(6, 'Cerrajería y Herrajes', NULL),
(7, 'Jardinería', NULL),
(8, 'Fijación y Soportería', NULL);

-- Subcategorías (Nivel 2) vinculadas a sus padres
-- Hijos de Plomería (Padre 1)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(9, 'Tubería y Conexiones', 1),
(10, 'Muebles de Baño y Accesorios', 1),
(11, 'Calentadores Solares y de Gas', 1),
(12, 'Bombas y Tinacos', 1);

-- Hijos de Herramientas (Padre 2)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(13, 'Herramientas Manuales', 2),
(14, 'Herramientas Eléctricas', 2),
(15, 'Refacciones y Consumibles', 2);

-- Hijos de Material Eléctrico (Padre 3)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(16, 'Cables y Conductores', 3),
(17, 'Iluminación y Focos', 3),
(18, 'Placas, Apagadores y Contactos', 3);

-- Hijos de Construcción (Padre 4)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(19, 'Cementos y Agregados', 4),
(20, 'Aceros y Perfiles', 4);

-- Hijos de Pinturas y Adhesivos (Padre 5)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(21, 'Pinturas Vinílicas y Esmaltes', 5),
(22, 'Impermeabilizantes', 5),
(23, 'Adhesivos, Pegamentos y Silicones', 5);

-- Hijos de Cerrajería (Padre 6) y Jardinería (Padre 7)
INSERT INTO categorias (id_categoria, nombre, id_categoria_padre) VALUES
(24, 'Cerraduras y Candados', 6),
(25, 'Herramientas de Jardín', 7);

-- ========================================================
-- 4. INSERCIONES EN PRODUCTOS (50 Inserciones Variadas)
-- ========================================================
-- Notas sobre los inserts:
-- Se agrega el campo 'codigo' y 'caracteristicas' en formato JSON.
-- Se respeta 'es_perecedero = 1' para productos con caducidad.

INSERT INTO productos (sku, codigo, nombre, caracteristicas, id_presentacion, stock_minimo, precio_venta, precio_mayoreo, id_marca, id_categoria, es_perecedero) VALUES

-- --- ÁREA: PLOMERÍA (Urrea, Foset, Rotoplas) ---
('PLOM-001', '750123450001', 'Manguera para WC de acero inoxidable', '{"material": "Acero Inox", "longitud": "35 cm", "tuercas": "Latón"}', 1, 20, 85.00, 75.00, 1, 9, 0),
('PLOM-002', '750123450002', 'Válvula de esfera de latón 1/2"', '{"medida": "1/2 pulgada", "presion_maxima": "400 WOG", "cierre": "Esfera"}', 1, 15, 125.00, 105.00, 1, 9, 0),
('PLOM-003', '750123450003', 'Tubo de cobre rígido tipo M 1/2" x 6m', '{"tipo": "M", "medida": "1/2 pulgada", "longitud": "6 metros"}', 14, 20, 380.00, 340.00, 1, 9, 0),
('PLOM-004', '750624065411', 'Cinta teflón para plomería 1/2" x 7m', '{"ancho": "1/2 pulgada", "largo": "7 metros", "espesor": "0.075 mm"}', 13, 100, 8.50, 6.80, 3, 9, 0),
('PLOM-005', '750624065401', 'Calentador solar de baja presión 8 tubos', '{"capacidad": "80 Litros", "tubos": 8, "tipo_presion": "Baja"}', 1, 2, 3850.00, 3400.00, 3, 11, 0),
('PLOM-006', '750624065402', 'Tubo de repuesto para calentador solar 58mm', '{"diametro": "58 mm", "longitud": "1.80 metros", "material": "Cristal Borosilicato"}', 1, 10, 269.00, 215.00, 3, 11, 0),
('PLOM-007', '750123450007', 'Tinaco tricapa 1100 Litros con accesorios', '{"capacidad": "1100 L", "capas": 3, "color": "Beige"}', 1, 3, 2150.00, 1950.00, 10, 12, 0),
('PLOM-008', '750123450008', 'Bomba de agua periférica 1/2 HP', '{"potencia": "1/2 HP", "voltaje": "127 V", "flujo_maximo": "40 L/min"}', 1, 5, 850.00, 780.00, 2, 12, 0),
('PLOM-009', '750123450009', 'Tubo PVC Hidráulico Cédula 40 1/2" x 6m', '{"material": "PVC", "cedula": 40, "longitud": "6 metros", "diametro": "1/2 pulgada"}', 14, 50, 75.00, 62.00, 20, 9, 0),

-- --- ÁREA: QUÍMICOS Y PERECEDEROS (Cemento, Pegamento, Pintura - es_perecedero = 1) ---
('QUIM-001', '750120668999', 'Pegamento para PVC de 500 ml', '{"color": "Transparente", "secado": "Rápido", "viscosidad": "Media"}', 15, 10, 110.00, 95.00, 3, 23, 1),
('QUIM-002', '750120668998', 'Silicón sellador multiusos transparente 280 ml', '{"color": "Transparente", "uso": "Multiusos", "antihongos": "Sí"}', 1, 15, 85.00, 72.00, 3, 23, 1),
('QUIM-003', '750111111111', 'Cemento Gris Tolteca Extra 50 Kg', '{"tipo": "CPC 30R", "peso": "50 Kg", "fraguado": "Normal"}', 6, 50, 210.00, 190.00, 11, 19, 1),
('QUIM-004', '750222222222', 'Cemento Cruz Azul Mortero 50 Kg', '{"tipo": "Mortero", "peso": "50 Kg"}', 6, 40, 185.00, 165.00, 12, 19, 1),
('QUIM-005', '750333333333', 'Pegamento Resistol 850 Profesional 1 Litro', '{"base": "Agua / PVA", "uso": "Madera", "secado": "Lento"}', 10, 12, 145.00, 130.00, 13, 23, 1),
('QUIM-006', '750444444444', 'Impermeabilizante Acrílico 5 años Blanco 19L', '{"duracion": "5 Años", "color": "Blanco", "rendimiento": "1 m2 por litro"}', 11, 5, 1150.00, 980.00, 19, 22, 1),

-- --- ÁREA: HERRAMIENTAS MANUALES Y ELÉCTRICAS ---
('HERR-001', '750120668001', 'Martillo uña curva 16 oz mango de madera', '{"peso": "16 oz", "mango": "Madera Hickory", "cabeza": "Forjada"}', 1, 10, 145.00, 124.00, 2, 13, 0),
('HERR-002', '750120668002', 'Flexómetro Gripper 5 metros cinta 19mm', '{"largo": "5 m", "ancho_cinta": "19 mm", "carcasa": "Anti-impacto"}', 1, 20, 88.00, 74.00, 2, 13, 0),
('HERR-003', '750120668003', 'Pinzas de presión 10" mordaza curva', '{"tamaño": "10 pulgadas", "tipo_mordaza": "Curva con corta alambre"}', 1, 10, 195.00, 165.00, 2, 13, 0),
('HERR-004', '750120668004', 'Arco para segueta profesional 12"', '{"medida": "12 pulgadas", "tension": "Alta", "mango": "Ergonómico"}', 1, 8, 165.00, 138.00, 2, 13, 0),
('HERR-005', '750120668005', 'Segueta para arco 12" 18 dpp (Paquete 50)', '{"dientes": "18 dpp", "material": "Bi-metálica", "corte": "Metal grueso"}', 3, 5, 900.00, 750.00, 2, 15, 0),
('HERR-006', '750555555555', 'Esmeriladora Angular 4-1/2" 800W', '{"potencia": "800 W", "disco": "4-1/2 pulgada", "rpm": "11000"}', 1, 3, 1100.00, 950.00, 17, 14, 0),
('HERR-007', '750666666666', 'Taladro Percutor Inalámbrico 20V', '{"voltaje": "20V MAX", "bateria": "Iones de Litio 2Ah", "broquero": "1/2 pulgada"}', 1, 2, 3450.00, 3100.00, 18, 14, 0),
('HERR-008', '750120668008', 'Juego de llaves Allen milimétricas 9 piezas', '{"piezas": 9, "medidas": "1.5mm a 10mm", "estuche": "Plástico organizador"}', 5, 12, 135.00, 112.00, 2, 13, 0),
('HERR-009', '750120668009', 'Guantes de carniza para soldador (Par)', '{"material": "Carnaza premium", "talla": "Unitalla", "refuerzo": "Doble costura"}', 9, 20, 120.00, 95.00, 8, 15, 0),

-- --- ÁREA: MATERIAL ELÉCTRICO ---
('ELEC-001', '750777777777', 'Cable THW calibre 12 AWG Cobre (Rollo 100m) Rojo', '{"calibre": "12 AWG", "color": "Rojo", "material": "100% Cobre", "longitud": "100 m"}', 13, 5, 1250.00, 1100.00, 5, 16, 0),
('ELEC-002', '750777777778', 'Cable THW calibre 14 AWG Cobre (Rollo 100m) Blanco', '{"calibre": "14 AWG", "color": "Blanco", "material": "100% Cobre", "longitud": "100 m"}', 13, 5, 950.00, 820.00, 5, 16, 0),
('ELEC-003', '750777777779', 'Foco LED 9W Luz Blanca E27', '{"potencia": "9W", "equivalencia": "60W", "luz": "Blanca Fría 6500K", "base": "E27"}', 1, 50, 28.00, 22.00, 5, 17, 0),
('ELEC-004', '750777777780', 'Cinta de aislar negra 18m', '{"color": "Negro", "largo": "18 m", "ancho": "19 mm", "espesor": "0.18 mm"}', 13, 100, 25.00, 19.50, 5, 15, 0),
('ELEC-005', '750777777781', 'Placa armada con 2 contactos aterrizados', '{"color": "Blanco", "modulos": "2 contactos", "corriente": "15A / 127V"}', 1, 30, 45.00, 36.00, 5, 18, 0),

-- --- ÁREA: CERRAJERÍA, JARDINERÍA Y FIJACIÓN ---
('CERR-001', '750888888888', 'Candado de latón sólido 50mm', '{"medida": "50 mm", "llaves": 3, "gancho": "Acero endurecido"}', 1, 15, 140.00, 115.00, 7, 24, 0),
('CERR-002', '750888888889', 'Cerradura de perilla para recámara satín', '{"acabado": "Acero Inoxidable / Satín", "funcion": "Recámara/Baño", "llaves": 2}', 1, 10, 210.00, 180.00, 7, 24, 0),
('JARD-001', '750999999999', 'Manguera armada para jardín 3 capas 15m', '{"largo": "15 metros", "diametro": "1/2 pulgada", "conexiones": "Latón maquinado"}', 1, 10, 285.00, 245.00, 2, 25, 0),
('JARD-002', '750999999998', 'Tijera para podar a dos manos tubular', '{"corte": "Bypass", "mangos": "Tubulares de acero", "capacidad_corte": "1-1/2 pulgada"}', 1, 5, 340.00, 290.00, 2, 25, 0),
('FIJA-001', '750000000001', 'Pija multiusos cabeza plana 8 x 1" (Bolsa 100pz)', '{"tipo": "Pija Multiusos", "medida": "No. 8 x 1 pulgada", "cabeza": "Plana Phillips"}', 8, 20, 35.00, 28.00, 6, 8, 0),
('FIJA-002', '750000000002', 'Clavo para concreto galvanizado 2" (Kilo)', '{"medida": "2 pulgadas", "material": "Acero Galvanizado", "cabeza": "Lisa"}', 7, 15, 65.00, 52.00, 6, 8, 0);