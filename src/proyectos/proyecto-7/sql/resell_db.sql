-- Adminer 6.0.1 MySQL 8.0.46 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `Categorias`;
CREATE TABLE `Categorias` (
  `IdCategoria` int unsigned NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(50) NOT NULL,
  `IdTipo` int unsigned NOT NULL,
  PRIMARY KEY (`IdCategoria`),
  UNIQUE KEY `uq_categoria_tipo` (`IdTipo`,`Nombre`),
  CONSTRAINT `fk_categoria_tipo` FOREIGN KEY (`IdTipo`) REFERENCES `TiposProducto` (`IdTipo`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `Categorias` (`IdCategoria`, `Nombre`, `IdTipo`) VALUES
(9,	'Baloncesto',	1),
(8,	'Casual',	1),
(2,	'Chanclas',	1),
(3,	'Elegante',	1),
(1,	'Running',	1),
(11,	'Básica',	2),
(5,	'Casual',	2),
(4,	'Deporte',	2),
(10,	'Vintage',	2),
(7,	'Portátil',	3),
(6,	'Retro',	3),
(12,	'Sobremesa',	3)
ON DUPLICATE KEY UPDATE `IdCategoria` = VALUES(`IdCategoria`), `Nombre` = VALUES(`Nombre`), `IdTipo` = VALUES(`IdTipo`);

DROP TABLE IF EXISTS `ImagenesProducto`;
CREATE TABLE `ImagenesProducto` (
  `IdImagen` int unsigned NOT NULL AUTO_INCREMENT,
  `IdProducto` int unsigned NOT NULL,
  `Ruta` varchar(255) NOT NULL,
  `Orden` tinyint unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`IdImagen`),
  UNIQUE KEY `uq_imagen_orden` (`IdProducto`,`Orden`),
  CONSTRAINT `fk_imagen_producto` FOREIGN KEY (`IdProducto`) REFERENCES `Productos` (`IdProducto`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `ImagenesProducto` (`IdImagen`, `IdProducto`, `Ruta`, `Orden`) VALUES
(4,	4,	'src/prods/4.jpg',	1),
(5,	5,	'src/prods/5.jpg',	1),
(6,	6,	'src/prods/6.jpg',	1),
(7,	7,	'src/prods/7.jpg',	1),
(8,	8,	'src/prods/8.jpg',	1),
(9,	9,	'src/prods/9.jpg',	1),
(10,	10,	'src/prods/10.jpg',	1),
(11,	11,	'src/prods/11.jpg',	1),
(13,	13,	'src/prods/13.jpg',	1),
(16,	16,	'src/prods/16.jpg',	1),
(17,	17,	'src/prods/17.jpg',	1),
(19,	19,	'src/prods/19.jpg',	1),
(20,	20,	'src/prods/20.jpg',	1),
(21,	22,	'src/prods/22.jpg',	1),
(22,	24,	'src/prods/24.jpg',	1),
(23,	26,	'src/prods/26.jpg',	1),
(24,	28,	'src/prods/28.jpg',	1),
(25,	30,	'src/prods/30.jpg',	1),
(26,	31,	'src/prods/31.jpg',	1),
(27,	33,	'src/prods/33.jpg',	1),
(28,	35,	'src/prods/35.jpg',	1),
(29,	37,	'src/prods/37.jpg',	1),
(30,	38,	'src/prods/38.jpg',	1),
(31,	40,	'src/prods/40.jpg',	1),
(32,	42,	'src/prods/42.jpg',	1),
(33,	44,	'src/prods/44.jpg',	1),
(34,	46,	'src/prods/46.jpg',	1),
(35,	48,	'src/prods/48.jpg',	1),
(36,	50,	'src/prods/50.jpg',	1),
(37,	52,	'src/prods/52.jpg',	1),
(38,	54,	'src/prods/54.jpg',	1),
(39,	56,	'src/prods/56.jpg',	1),
(40,	58,	'src/prods/58.jpg',	1),
(41,	60,	'src/prods/60.jpg',	1),
(42,	62,	'src/prods/62.jpg',	1),
(43,	64,	'src/prods/64.jpg',	1),
(44,	66,	'src/prods/66.jpg',	1),
(45,	68,	'src/prods/68.jpg',	1),
(46,	70,	'src/prods/70.jpg',	1),
(47,	23,	'src/prods/23.jpg',	1),
(48,	25,	'src/prods/25.jpg',	1),
(49,	27,	'src/prods/27.jpg',	1),
(50,	29,	'src/prods/29.jpg',	1),
(51,	32,	'src/prods/32.jpg',	1),
(52,	34,	'src/prods/34.jpg',	1),
(53,	36,	'src/prods/36.jpg',	1),
(54,	39,	'src/prods/39.jpg',	1),
(55,	41,	'src/prods/41.jpg',	1),
(56,	43,	'src/prods/43.jpg',	1),
(57,	45,	'src/prods/45.jpg',	1),
(58,	47,	'src/prods/47.jpg',	1),
(59,	49,	'src/prods/49.jpg',	1),
(60,	51,	'src/prods/51.jpg',	1),
(61,	53,	'src/prods/53.jpg',	1),
(62,	55,	'src/prods/55.jpg',	1),
(63,	57,	'src/prods/57.jpg',	1),
(64,	59,	'src/prods/59.jpg',	1),
(65,	61,	'src/prods/61.jpg',	1),
(66,	63,	'src/prods/63.jpg',	1),
(67,	65,	'src/prods/65.jpg',	1),
(68,	67,	'src/prods/67.jpg',	1),
(69,	69,	'src/prods/69.jpg',	1),
(70,	71,	'src/prods/71.jpg',	1)
ON DUPLICATE KEY UPDATE `IdImagen` = VALUES(`IdImagen`), `IdProducto` = VALUES(`IdProducto`), `Ruta` = VALUES(`Ruta`), `Orden` = VALUES(`Orden`);

DROP TABLE IF EXISTS `Productos`;
CREATE TABLE `Productos` (
  `IdProducto` int unsigned NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(100) NOT NULL,
  `Descripcion` text,
  `Marca` varchar(50) DEFAULT NULL,
  `Talla` varchar(10) DEFAULT NULL,
  `Precio` decimal(10,2) NOT NULL,
  `EstadoArticulo` enum('nuevo','como nuevo','buen estado','usado') NOT NULL,
  `EstadoAnuncio` enum('disponible','reservado','vendido') NOT NULL DEFAULT 'disponible',
  `FechaPublicacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `FechaVenta` datetime DEFAULT NULL,
  `IdUsuario` int unsigned NOT NULL,
  `IdCategoria` int unsigned NOT NULL,
  PRIMARY KEY (`IdProducto`),
  KEY `fk_producto_usuario` (`IdUsuario`),
  KEY `fk_producto_categoria` (`IdCategoria`),
  CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`IdCategoria`) REFERENCES `Categorias` (`IdCategoria`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_producto_usuario` FOREIGN KEY (`IdUsuario`) REFERENCES `Usuarios` (`IdUsuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_fechas` CHECK (((`FechaVenta` is null) or (`FechaVenta` >= `FechaPublicacion`))),
  CONSTRAINT `chk_precio` CHECK ((`Precio` >= 0)),
  CONSTRAINT `chk_venta` CHECK ((((`EstadoAnuncio` = _utf8mb4'vendido') and (`FechaVenta` is not null)) or ((`EstadoAnuncio` <> _utf8mb4'vendido') and (`FechaVenta` is null))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `Productos` (`IdProducto`, `Nombre`, `Descripcion`, `Marca`, `Talla`, `Precio`, `EstadoArticulo`, `EstadoAnuncio`, `FechaPublicacion`, `FechaVenta`, `IdUsuario`, `IdCategoria`) VALUES
(4,	'Old Skool',	'Nuevas con caja, talla pequeña para mí.',	'Vans',	'39',	50.00,	'nuevo',	'disponible',	'2026-10-07 18:00:00',	NULL,	1,	8),
(5,	'Stan Smith',	'Blancas, se han limpiado bien.',	'Adidas',	'40',	35.00,	'buen estado',	'disponible',	'2026-10-09 11:45:00',	NULL,	1,	8),
(6,	'Chuck Taylor All Star',	'Negras de bota, con algo de uso.',	'Converse',	'44',	25.00,	'usado',	'vendido',	'2026-10-10 16:20:00',	'2026-10-15 19:00:00',	1,	8),
(7,	'Air Jordan 1 Mid',	'Colorway Chicago, sin marcas.',	'Nike',	'45',	120.00,	'como nuevo',	'disponible',	'2026-10-12 20:10:00',	NULL,	1,	9),
(8,	'Curry Flow 10',	'Usadas en pista una temporada.',	'Under Armour',	'44',	600.00,	'buen estado',	'disponible',	'2026-10-14 13:00:00',	NULL,	1,	9),
(9,	'Super Nintendo',	'Con 2 mandos y el Super Mario World.',	'Nintendo',	NULL,	95.00,	'buen estado',	'disponible',	'2026-10-02 17:30:00',	NULL,	1,	6),
(10,	'Mega Drive II',	'Funciona perfecta, sin caja.',	'Sega',	NULL,	60.00,	'usado',	'disponible',	'2026-10-06 10:40:00',	NULL,	1,	6),
(11,	'PlayStation 1',	'Modelo SCPH-1002, lee todos los discos.',	'Sony',	NULL,	45.00,	'usado',	'vendido',	'2026-10-08 08:50:00',	'2026-10-11 12:00:00',	1,	6),
(13,	'Xbox Series S',	'Precintada, regalo repetido.',	'Microsoft',	NULL,	230.00,	'nuevo',	'reservado',	'2026-10-17 14:05:00',	NULL,	1,	12),
(16,	'Camiseta FC Barcelona 23/24',	'Oficial, sin dorsal.',	'Nike',	'M',	40.00,	'como nuevo',	'disponible',	'2026-10-04 15:00:00',	NULL,	1,	4),
(17,	'Camiseta técnica running',	'Tejido transpirable, sin uso.',	'Decathlon',	'L',	10.00,	'nuevo',	'disponible',	'2026-10-13 07:45:00',	NULL,	1,	4),
(19,	'Camiseta Levi\'s logo',	'Logo batwing clásico.',	'Levi\'s',	'S',	15.00,	'buen estado',	'disponible',	'2026-10-18 12:00:00',	NULL,	1,	10),
(20,	'Pack 3 camisetas blancas',	'Algodón 100%, nunca usadas.',	'Uniqlo',	'M',	18.00,	'nuevo',	'disponible',	'2026-10-21 10:10:00',	NULL,	1,	11),
(22,	'Pegasus 39',	'Zapatilla de running neutra, unos 300 km de uso. Suela en buen estado.',	'Nike',	'42',	45.00,	'buen estado',	'disponible',	'2026-09-03 10:15:00',	NULL,	1,	1),
(23,	'Clifton 9',	'Muy amortiguadas, ideales para tiradas largas. Solo usadas en cinta.',	'Hoka',	'41',	75.00,	'como nuevo',	'disponible',	'2026-09-12 18:40:00',	NULL,	10,	1),
(24,	'Fresh Foam 1080 v12',	'Talla grande, me quedaban justas. Con caja.',	'New Balance',	'44',	90.00,	'como nuevo',	'reservado',	'2026-10-01 09:05:00',	NULL,	1,	1),
(25,	'Kayano 29',	'Estabilidad para pisada pronadora. Algo de desgaste en el talón.',	'Asics',	'43',	40.00,	'usado',	'vendido',	'2026-08-20 12:00:00',	'2026-08-28 19:30:00',	10,	1),
(26,	'Kiprun KS500',	'Running económica, perfecta para empezar.',	'Decathlon',	'40',	20.00,	'buen estado',	'disponible',	'2026-10-14 08:20:00',	NULL,	1,	1),
(27,	'Endorphin Speed 3',	'Placa de nylon, muy reactivas. Usadas en dos carreras.',	'Saucony',	'42.5',	85.00,	'como nuevo',	'disponible',	'2026-11-02 21:10:00',	NULL,	10,	1),
(28,	'Air Force 1',	'Blancas clásicas, limpias y sin arrugas marcadas.',	'Nike',	'41',	55.00,	'buen estado',	'disponible',	'2026-09-05 17:45:00',	NULL,	1,	8),
(29,	'Samba OG',	'Negras con suela de goma. Regalo que no me quedaba bien.',	'Adidas',	'39',	80.00,	'nuevo',	'disponible',	'2026-11-20 11:30:00',	NULL,	10,	8),
(30,	'Club C 85',	'Piel blanca y verde, estilo retro.',	'Reebok',	'43',	35.00,	'buen estado',	'vendido',	'2026-08-11 16:00:00',	'2026-08-15 10:00:00',	1,	8),
(31,	'Suede Classic',	'Ante azul marino, poco uso.',	'Puma',	'42',	30.00,	'como nuevo',	'disponible',	'2026-10-22 13:25:00',	NULL,	1,	8),
(32,	'550',	'Blanco y gris, muy cómodas para el día a día.',	'New Balance',	'40',	70.00,	'buen estado',	'reservado',	'2026-11-08 19:00:00',	NULL,	10,	8),
(33,	'Authentic',	'Lona negra, algo descoloridas.',	'Vans',	'38',	15.00,	'usado',	'disponible',	'2026-07-30 09:50:00',	NULL,	1,	8),
(34,	'LeBron XX',	'Buen agarre en pista cubierta. Una temporada de uso.',	'Nike',	'45',	70.00,	'buen estado',	'disponible',	'2026-09-18 20:15:00',	NULL,	10,	9),
(35,	'Dame 8',	'Ligeras y con buena sujeción de tobillo.',	'Adidas',	'44',	50.00,	'buen estado',	'disponible',	'2026-10-05 15:35:00',	NULL,	1,	9),
(36,	'Air Jordan 11 Retro',	'Charol negro, edición clásica. Solo para colección.',	'Nike',	'43',	180.00,	'nuevo',	'disponible',	'2026-11-25 22:00:00',	NULL,	10,	9),
(37,	'Way of Wade 10',	'Suela algo gastada pero todavía agarra bien.',	'Li-Ning',	'46',	45.00,	'usado',	'vendido',	'2026-08-02 11:10:00',	'2026-08-09 18:45:00',	1,	9),
(38,	'Oxford piel marrón',	'Zapato de vestir, usado en una boda.',	'Massimo Dutti',	'42',	60.00,	'como nuevo',	'disponible',	'2026-09-27 10:40:00',	NULL,	1,	3),
(39,	'Mocasín negro',	'Piel lisa, suela de cuero.',	'Pikolinos',	'41',	35.00,	'buen estado',	'disponible',	'2026-10-30 12:55:00',	NULL,	10,	3),
(40,	'Blucher ante azul',	'Muy cómodos, sin uso apenas.',	'Zara',	'44',	25.00,	'como nuevo',	'reservado',	'2026-11-12 17:05:00',	NULL,	1,	3),
(41,	'Chanclas Slide',	'Chanclas de piscina, talla única ajustable.',	'Adidas',	'42',	12.00,	'buen estado',	'disponible',	'2026-07-10 14:00:00',	NULL,	10,	2),
(42,	'Chanclas brasileñas',	'Originales, sin estrenar.',	'Havaianas',	'39',	15.00,	'nuevo',	'disponible',	'2026-07-22 09:30:00',	NULL,	1,	2),
(43,	'Arizona EVA',	'Sandalias ligeras, resistentes al agua.',	'Birkenstock',	'40',	25.00,	'buen estado',	'vendido',	'2026-06-15 10:20:00',	'2026-06-20 16:00:00',	10,	2),
(44,	'Camiseta Real Madrid 22/23',	'Primera equipación, sin dorsal.',	'Adidas',	'L',	35.00,	'buen estado',	'disponible',	'2026-09-09 19:20:00',	NULL,	1,	4),
(45,	'Camiseta Dri-FIT running',	'Transpirable, color naranja flúor.',	'Nike',	'M',	12.00,	'como nuevo',	'disponible',	'2026-10-11 07:45:00',	NULL,	10,	4),
(46,	'Camiseta compresión manga larga',	'Para entrenar en frío.',	'Under Armour',	'S',	18.00,	'buen estado',	'disponible',	'2026-11-03 20:30:00',	NULL,	1,	4),
(47,	'Camiseta Lakers James 23',	'Réplica de baloncesto, sin uso.',	'Nike',	'XL',	45.00,	'nuevo',	'reservado',	'2026-11-28 13:10:00',	NULL,	10,	4),
(48,	'Camiseta ciclismo',	'Con bolsillos traseros y cremallera.',	'Castelli',	'M',	30.00,	'buen estado',	'vendido',	'2026-08-14 08:00:00',	'2026-08-21 12:30:00',	1,	4),
(49,	'Camiseta rayas marinera',	'Algodón grueso, blanco y azul.',	'Zara',	'M',	8.00,	'buen estado',	'disponible',	'2026-09-14 11:15:00',	NULL,	10,	5),
(50,	'Camiseta oversize negra',	'Corte amplio, algodón orgánico.',	'Pull&Bear',	'L',	10.00,	'como nuevo',	'disponible',	'2026-10-19 18:50:00',	NULL,	1,	5),
(51,	'Polo piqué azul',	'Polo clásico con logo bordado.',	'Ralph Lauren',	'M',	30.00,	'buen estado',	'disponible',	'2026-11-15 16:25:00',	NULL,	10,	5),
(52,	'Camiseta lino beige',	'Fresca para verano, algo arrugada.',	'Mango',	'S',	9.00,	'usado',	'disponible',	'2026-07-05 12:40:00',	NULL,	1,	5),
(53,	'Camiseta Nirvana 1992',	'Estampado original agrietado, auténtica de época.',	NULL,	'L',	60.00,	'usado',	'disponible',	'2026-09-21 21:00:00',	NULL,	10,	10),
(54,	'Camiseta Champion años 90',	'Logo bordado en el pecho.',	'Champion',	'M',	25.00,	'buen estado',	'disponible',	'2026-10-08 10:05:00',	NULL,	1,	10),
(55,	'Camiseta Coca-Cola retro',	'Roja, estampado desgastado.',	'Coca-Cola',	'S',	14.00,	'usado',	'vendido',	'2026-08-25 15:15:00',	'2026-09-02 11:00:00',	10,	10),
(56,	'Camiseta Harley-Davidson',	'Negra, estampado trasero grande.',	'Harley-Davidson',	'XL',	35.00,	'buen estado',	'disponible',	'2026-11-18 19:45:00',	NULL,	1,	10),
(57,	'Pack 2 camisetas negras',	'Sin estrenar, con etiqueta.',	'H&M',	'L',	12.00,	'nuevo',	'disponible',	'2026-09-30 09:00:00',	NULL,	10,	11),
(58,	'Camiseta gris cuello pico',	'Básica de algodón.',	'Primark',	'M',	4.00,	'buen estado',	'disponible',	'2026-10-25 14:20:00',	NULL,	1,	11),
(59,	'Camiseta Supima blanca',	'Algodón de calidad, muy suave.',	'Uniqlo',	'S',	8.00,	'como nuevo',	'disponible',	'2026-11-22 17:35:00',	NULL,	10,	11),
(60,	'Camiseta manga larga blanca',	'Perfecta para llevar debajo.',	'Zara',	'XL',	6.00,	'buen estado',	'reservado',	'2026-12-01 10:10:00',	NULL,	1,	11),
(61,	'Nintendo 64',	'Con un mando y cable AV. Funciona perfectamente.',	'Nintendo',	NULL,	110.00,	'buen estado',	'disponible',	'2026-09-07 20:40:00',	NULL,	10,	6),
(62,	'Game Boy Color',	'Color morado transparente, pantalla sin rayas.',	'Nintendo',	NULL,	65.00,	'buen estado',	'disponible',	'2026-10-03 12:30:00',	NULL,	1,	6),
(63,	'PlayStation 2 Slim',	'Con memory card de 8 MB y dos mandos.',	'Sony',	NULL,	70.00,	'usado',	'vendido',	'2026-08-18 18:00:00',	'2026-08-24 20:15:00',	10,	6),
(64,	'Dreamcast',	'Incluye mando y VMU. Lector algo ruidoso.',	'Sega',	NULL,	90.00,	'usado',	'disponible',	'2026-11-06 16:50:00',	NULL,	1,	6),
(65,	'NES Classic Mini',	'Con 30 juegos preinstalados, en caja.',	'Nintendo',	NULL,	55.00,	'como nuevo',	'disponible',	'2026-11-30 11:45:00',	NULL,	10,	6),
(66,	'PlayStation 5',	'Edición con lector, un mando DualSense.',	'Sony',	NULL,	380.00,	'como nuevo',	'disponible',	'2026-09-24 22:10:00',	NULL,	1,	12),
(67,	'Xbox Series X',	'1 TB, con caja y cables originales.',	'Microsoft',	NULL,	350.00,	'buen estado',	'reservado',	'2026-10-17 19:25:00',	NULL,	10,	12),
(68,	'PlayStation 4 Pro',	'1 TB, ventilador limpiado recientemente.',	'Sony',	NULL,	160.00,	'buen estado',	'disponible',	'2026-11-10 13:00:00',	NULL,	1,	12),
(69,	'Nintendo Switch OLED',	'Pantalla con protector desde el primer día.',	'Nintendo',	NULL,	240.00,	'como nuevo',	'disponible',	'2026-09-16 17:30:00',	NULL,	10,	7),
(70,	'Steam Deck 512 GB',	'Con funda oficial. Batería en perfecto estado.',	'Valve',	NULL,	390.00,	'como nuevo',	'disponible',	'2026-10-28 21:40:00',	NULL,	1,	7),
(71,	'Nintendo 3DS XL',	'Con cargador y 3 juegos.',	'Nintendo',	NULL,	95.00,	'usado',	'vendido',	'2026-08-08 10:00:00',	'2026-08-12 17:20:00',	10,	7)
ON DUPLICATE KEY UPDATE `IdProducto` = VALUES(`IdProducto`), `Nombre` = VALUES(`Nombre`), `Descripcion` = VALUES(`Descripcion`), `Marca` = VALUES(`Marca`), `Talla` = VALUES(`Talla`), `Precio` = VALUES(`Precio`), `EstadoArticulo` = VALUES(`EstadoArticulo`), `EstadoAnuncio` = VALUES(`EstadoAnuncio`), `FechaPublicacion` = VALUES(`FechaPublicacion`), `FechaVenta` = VALUES(`FechaVenta`), `IdUsuario` = VALUES(`IdUsuario`), `IdCategoria` = VALUES(`IdCategoria`);

DROP TABLE IF EXISTS `TiposProducto`;
CREATE TABLE `TiposProducto` (
  `IdTipo` int unsigned NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`IdTipo`),
  UNIQUE KEY `Nombre` (`Nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `TiposProducto` (`IdTipo`, `Nombre`) VALUES
(1,	'Bambas'),
(2,	'Camiseta'),
(3,	'Consola')
ON DUPLICATE KEY UPDATE `IdTipo` = VALUES(`IdTipo`), `Nombre` = VALUES(`Nombre`);

DROP TABLE IF EXISTS `Usuarios`;
CREATE TABLE `Usuarios` (
  `IdUsuario` int unsigned NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(50) NOT NULL,
  `Apellido` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Passwd` varchar(255) NOT NULL,
  `FechaNacimiento` date NOT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  `Ciudad` varchar(100) DEFAULT NULL,
  `CodigoPostal` varchar(10) DEFAULT NULL,
  `Avatar` varchar(255) DEFAULT NULL,
  `Rol` enum('usuario','admin') NOT NULL DEFAULT 'usuario',
  `FechaRegistro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdUsuario`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `Usuarios` (`IdUsuario`, `Nombre`, `Apellido`, `Email`, `Passwd`, `FechaNacimiento`, `Telefono`, `Ciudad`, `CodigoPostal`, `Avatar`, `Rol`, `FechaRegistro`) VALUES
(1,	'Demo',	'Ejemplo',	'demo@resell.test',	'$2y$10$hashderellenohashderellenohashderellenohashderelleno',	'2000-01-01',	NULL,	'Barcelona',	'08001',	NULL,	'admin',	'2026-11-27 14:39:50'),
(9,	'admin',	'admin',	'admin@gmail.com',	'$2y$10$IqgomA4X40/YA0yLZeelneUS48L2YC0KPmnldYxjVVl.ZMACiMdei',	'2000-01-01',	NULL,	NULL,	NULL,	NULL,	'admin',	'2026-12-14 14:16:14'),
(10,	'Joel',	'Caballero',	'joel@gmail.com',	'$2y$10$qa/Hk4LHC1a3tmotqXFAsO1feCTL6jzfrBJfynoIXalhV9.L9zSAm',	'2005-08-01',	NULL,	NULL,	NULL,	NULL,	'usuario',	'2026-12-14 14:41:11')
ON DUPLICATE KEY UPDATE `IdUsuario` = VALUES(`IdUsuario`), `Nombre` = VALUES(`Nombre`), `Apellido` = VALUES(`Apellido`), `Email` = VALUES(`Email`), `Passwd` = VALUES(`Passwd`), `FechaNacimiento` = VALUES(`FechaNacimiento`), `Telefono` = VALUES(`Telefono`), `Ciudad` = VALUES(`Ciudad`), `CodigoPostal` = VALUES(`CodigoPostal`), `Avatar` = VALUES(`Avatar`), `Rol` = VALUES(`Rol`), `FechaRegistro` = VALUES(`FechaRegistro`);

-- 2026-12-14 16:40:45 UTC
