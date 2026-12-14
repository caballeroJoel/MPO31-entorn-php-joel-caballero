-- =====================================================
--  50 productos extra para reSell (ejecutar después de datos_ejemplo.sql)
--  Sin imágenes: solo hay fotos para los productos de ejemplo (src/prods/1..20.jpg)
--  Si se lanza dos veces, los productos se duplican
-- =====================================================
USE resell_db;

SET @demo = (SELECT IdUsuario FROM Usuarios WHERE Email = 'demo@resell.test');
SET @joel = COALESCE((SELECT IdUsuario FROM Usuarios WHERE Nombre = 'Joel' LIMIT 1), @demo);

-- Categorías por tipo + nombre ('Casual' existe en Bambas y en Camiseta)
SET @running    = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Bambas'   AND c.Nombre = 'Running');
SET @casual     = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Bambas'   AND c.Nombre = 'Casual');
SET @basket     = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Bambas'   AND c.Nombre = 'Baloncesto');
SET @elegante   = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Bambas'   AND c.Nombre = 'Elegante');
SET @chanclas   = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Bambas'   AND c.Nombre = 'Chanclas');
SET @deporte    = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Camiseta' AND c.Nombre = 'Deporte');
SET @camcasual  = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Camiseta' AND c.Nombre = 'Casual');
SET @vintage    = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Camiseta' AND c.Nombre = 'Vintage');
SET @basica     = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Camiseta' AND c.Nombre = 'Básica');
SET @retro      = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Consola'  AND c.Nombre = 'Retro');
SET @sobremesa  = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Consola'  AND c.Nombre = 'Sobremesa');
SET @portatil   = (SELECT c.IdCategoria FROM Categorias c JOIN TiposProducto t ON t.IdTipo = c.IdTipo WHERE t.Nombre = 'Consola'  AND c.Nombre = 'Portátil');

INSERT INTO Productos (Nombre, Descripcion, Marca, Talla, Precio, EstadoArticulo, EstadoAnuncio, FechaPublicacion, FechaVenta, IdUsuario, IdCategoria) VALUES
-- Bambas · Running
('Pegasus 39', 'Zapatilla de running neutra, unos 300 km de uso. Suela en buen estado.', 'Nike', '42', 45.00, 'buen estado', 'disponible', '2026-09-03 10:15:00', NULL, @demo, @running),
('Clifton 9', 'Muy amortiguadas, ideales para tiradas largas. Solo usadas en cinta.', 'Hoka', '41', 75.00, 'como nuevo', 'disponible', '2026-09-12 18:40:00', NULL, @joel, @running),
('Fresh Foam 1080 v12', 'Talla grande, me quedaban justas. Con caja.', 'New Balance', '44', 90.00, 'como nuevo', 'reservado', '2026-10-01 09:05:00', NULL, @demo, @running),
('Kayano 29', 'Estabilidad para pisada pronadora. Algo de desgaste en el talón.', 'Asics', '43', 40.00, 'usado', 'vendido', '2026-08-20 12:00:00', '2026-08-28 19:30:00', @joel, @running),
('Kiprun KS500', 'Running económica, perfecta para empezar.', 'Decathlon', '40', 20.00, 'buen estado', 'disponible', '2026-10-14 08:20:00', NULL, @demo, @running),
('Endorphin Speed 3', 'Placa de nylon, muy reactivas. Usadas en dos carreras.', 'Saucony', '42.5', 85.00, 'como nuevo', 'disponible', '2026-11-02 21:10:00', NULL, @joel, @running),
-- Bambas · Casual
('Air Force 1', 'Blancas clásicas, limpias y sin arrugas marcadas.', 'Nike', '41', 55.00, 'buen estado', 'disponible', '2026-09-05 17:45:00', NULL, @demo, @casual),
('Samba OG', 'Negras con suela de goma. Regalo que no me quedaba bien.', 'Adidas', '39', 80.00, 'nuevo', 'disponible', '2026-11-20 11:30:00', NULL, @joel, @casual),
('Club C 85', 'Piel blanca y verde, estilo retro.', 'Reebok', '43', 35.00, 'buen estado', 'vendido', '2026-08-11 16:00:00', '2026-08-15 10:00:00', @demo, @casual),
('Suede Classic', 'Ante azul marino, poco uso.', 'Puma', '42', 30.00, 'como nuevo', 'disponible', '2026-10-22 13:25:00', NULL, @demo, @casual),
('550', 'Blanco y gris, muy cómodas para el día a día.', 'New Balance', '40', 70.00, 'buen estado', 'reservado', '2026-11-08 19:00:00', NULL, @joel, @casual),
('Authentic', 'Lona negra, algo descoloridas.', 'Vans', '38', 15.00, 'usado', 'disponible', '2026-07-30 09:50:00', NULL, @demo, @casual),
-- Bambas · Baloncesto
('LeBron XX', 'Buen agarre en pista cubierta. Una temporada de uso.', 'Nike', '45', 70.00, 'buen estado', 'disponible', '2026-09-18 20:15:00', NULL, @joel, @basket),
('Dame 8', 'Ligeras y con buena sujeción de tobillo.', 'Adidas', '44', 50.00, 'buen estado', 'disponible', '2026-10-05 15:35:00', NULL, @demo, @basket),
('Air Jordan 11 Retro', 'Charol negro, edición clásica. Solo para colección.', 'Nike', '43', 180.00, 'nuevo', 'disponible', '2026-11-25 22:00:00', NULL, @joel, @basket),
('Way of Wade 10', 'Suela algo gastada pero todavía agarra bien.', 'Li-Ning', '46', 45.00, 'usado', 'vendido', '2026-08-02 11:10:00', '2026-08-09 18:45:00', @demo, @basket),
-- Bambas · Elegante
('Oxford piel marrón', 'Zapato de vestir, usado en una boda.', 'Massimo Dutti', '42', 60.00, 'como nuevo', 'disponible', '2026-09-27 10:40:00', NULL, @demo, @elegante),
('Mocasín negro', 'Piel lisa, suela de cuero.', 'Pikolinos', '41', 35.00, 'buen estado', 'disponible', '2026-10-30 12:55:00', NULL, @joel, @elegante),
('Blucher ante azul', 'Muy cómodos, sin uso apenas.', 'Zara', '44', 25.00, 'como nuevo', 'reservado', '2026-11-12 17:05:00', NULL, @demo, @elegante),
-- Bambas · Chanclas
('Chanclas Slide', 'Chanclas de piscina, talla única ajustable.', 'Adidas', '42', 12.00, 'buen estado', 'disponible', '2026-07-10 14:00:00', NULL, @joel, @chanclas),
('Chanclas brasileñas', 'Originales, sin estrenar.', 'Havaianas', '39', 15.00, 'nuevo', 'disponible', '2026-07-22 09:30:00', NULL, @demo, @chanclas),
('Arizona EVA', 'Sandalias ligeras, resistentes al agua.', 'Birkenstock', '40', 25.00, 'buen estado', 'vendido', '2026-06-15 10:20:00', '2026-06-20 16:00:00', @joel, @chanclas),
-- Camiseta · Deporte
('Camiseta Real Madrid 22/23', 'Primera equipación, sin dorsal.', 'Adidas', 'L', 35.00, 'buen estado', 'disponible', '2026-09-09 19:20:00', NULL, @demo, @deporte),
('Camiseta Dri-FIT running', 'Transpirable, color naranja flúor.', 'Nike', 'M', 12.00, 'como nuevo', 'disponible', '2026-10-11 07:45:00', NULL, @joel, @deporte),
('Camiseta compresión manga larga', 'Para entrenar en frío.', 'Under Armour', 'S', 18.00, 'buen estado', 'disponible', '2026-11-03 20:30:00', NULL, @demo, @deporte),
('Camiseta Lakers James 23', 'Réplica de baloncesto, sin uso.', 'Nike', 'XL', 45.00, 'nuevo', 'reservado', '2026-11-28 13:10:00', NULL, @joel, @deporte),
('Camiseta ciclismo', 'Con bolsillos traseros y cremallera.', 'Castelli', 'M', 30.00, 'buen estado', 'vendido', '2026-08-14 08:00:00', '2026-08-21 12:30:00', @demo, @deporte),
-- Camiseta · Casual
('Camiseta rayas marinera', 'Algodón grueso, blanco y azul.', 'Zara', 'M', 8.00, 'buen estado', 'disponible', '2026-09-14 11:15:00', NULL, @joel, @camcasual),
('Camiseta oversize negra', 'Corte amplio, algodón orgánico.', 'Pull&Bear', 'L', 10.00, 'como nuevo', 'disponible', '2026-10-19 18:50:00', NULL, @demo, @camcasual),
('Polo piqué azul', 'Polo clásico con logo bordado.', 'Ralph Lauren', 'M', 30.00, 'buen estado', 'disponible', '2026-11-15 16:25:00', NULL, @joel, @camcasual),
('Camiseta lino beige', 'Fresca para verano, algo arrugada.', 'Mango', 'S', 9.00, 'usado', 'disponible', '2026-07-05 12:40:00', NULL, @demo, @camcasual),
-- Camiseta · Vintage
('Camiseta Nirvana 1992', 'Estampado original agrietado, auténtica de época.', NULL, 'L', 60.00, 'usado', 'disponible', '2026-09-21 21:00:00', NULL, @joel, @vintage),
('Camiseta Champion años 90', 'Logo bordado en el pecho.', 'Champion', 'M', 25.00, 'buen estado', 'disponible', '2026-10-08 10:05:00', NULL, @demo, @vintage),
('Camiseta Coca-Cola retro', 'Roja, estampado desgastado.', 'Coca-Cola', 'S', 14.00, 'usado', 'vendido', '2026-08-25 15:15:00', '2026-09-02 11:00:00', @joel, @vintage),
('Camiseta Harley-Davidson', 'Negra, estampado trasero grande.', 'Harley-Davidson', 'XL', 35.00, 'buen estado', 'disponible', '2026-11-18 19:45:00', NULL, @demo, @vintage),
-- Camiseta · Básica
('Pack 2 camisetas negras', 'Sin estrenar, con etiqueta.', 'H&M', 'L', 12.00, 'nuevo', 'disponible', '2026-09-30 09:00:00', NULL, @joel, @basica),
('Camiseta gris cuello pico', 'Básica de algodón.', 'Primark', 'M', 4.00, 'buen estado', 'disponible', '2026-10-25 14:20:00', NULL, @demo, @basica),
('Camiseta Supima blanca', 'Algodón de calidad, muy suave.', 'Uniqlo', 'S', 8.00, 'como nuevo', 'disponible', '2026-11-22 17:35:00', NULL, @joel, @basica),
('Camiseta manga larga blanca', 'Perfecta para llevar debajo.', 'Zara', 'XL', 6.00, 'buen estado', 'reservado', '2026-12-01 10:10:00', NULL, @demo, @basica),
-- Consola · Retro
('Nintendo 64', 'Con un mando y cable AV. Funciona perfectamente.', 'Nintendo', NULL, 110.00, 'buen estado', 'disponible', '2026-09-07 20:40:00', NULL, @joel, @retro),
('Game Boy Color', 'Color morado transparente, pantalla sin rayas.', 'Nintendo', NULL, 65.00, 'buen estado', 'disponible', '2026-10-03 12:30:00', NULL, @demo, @retro),
('PlayStation 2 Slim', 'Con memory card de 8 MB y dos mandos.', 'Sony', NULL, 70.00, 'usado', 'vendido', '2026-08-18 18:00:00', '2026-08-24 20:15:00', @joel, @retro),
('Dreamcast', 'Incluye mando y VMU. Lector algo ruidoso.', 'Sega', NULL, 90.00, 'usado', 'disponible', '2026-11-06 16:50:00', NULL, @demo, @retro),
('NES Classic Mini', 'Con 30 juegos preinstalados, en caja.', 'Nintendo', NULL, 55.00, 'como nuevo', 'disponible', '2026-11-30 11:45:00', NULL, @joel, @retro),
-- Consola · Sobremesa
('PlayStation 5', 'Edición con lector, un mando DualSense.', 'Sony', NULL, 380.00, 'como nuevo', 'disponible', '2026-09-24 22:10:00', NULL, @demo, @sobremesa),
('Xbox Series X', '1 TB, con caja y cables originales.', 'Microsoft', NULL, 350.00, 'buen estado', 'reservado', '2026-10-17 19:25:00', NULL, @joel, @sobremesa),
('PlayStation 4 Pro', '1 TB, ventilador limpiado recientemente.', 'Sony', NULL, 160.00, 'buen estado', 'disponible', '2026-11-10 13:00:00', NULL, @demo, @sobremesa),
-- Consola · Portátil
('Nintendo Switch OLED', 'Pantalla con protector desde el primer día.', 'Nintendo', NULL, 240.00, 'como nuevo', 'disponible', '2026-09-16 17:30:00', NULL, @joel, @portatil),
('Steam Deck 512 GB', 'Con funda oficial. Batería en perfecto estado.', 'Valve', NULL, 390.00, 'como nuevo', 'disponible', '2026-10-28 21:40:00', NULL, @demo, @portatil),
('Nintendo 3DS XL', 'Con cargador y 3 juegos.', 'Nintendo', NULL, 95.00, 'usado', 'vendido', '2026-08-08 10:00:00', '2026-08-12 17:20:00', @joel, @portatil);

-- Foto principal de los productos sin imagen: src/prods/<IdProducto>.jpg
-- (hay que dejar el .jpg con ese nombre en src/prods)
INSERT IGNORE INTO ImagenesProducto (IdProducto, Ruta, Orden)
SELECT p.IdProducto, CONCAT('src/prods/', p.IdProducto, '.jpg'), 1
FROM Productos p
LEFT JOIN ImagenesProducto i ON i.IdProducto = p.IdProducto
WHERE i.IdImagen IS NULL;
