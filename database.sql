-- ================================================================================
-- AURA E-COMMERCE — SCRIPT DE BASE DE DATOS
-- Versión: 1.0
-- Motor: MySQL 5.7+ / MariaDB 10.3+
-- Descripción: Crea la base de datos, tablas y datos semilla del sistema AURA.
-- ================================================================================

CREATE DATABASE IF NOT EXISTS `aura_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `aura_db`;


-- ================================================================================
-- TABLA: usuarios
-- Almacena los datos de autenticación y perfil de todos los usuarios del sistema.
-- ================================================================================

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id`         INT(11)       NOT NULL AUTO_INCREMENT,
    `nombre`     VARCHAR(100)  NOT NULL,
    `email`      VARCHAR(150)  NOT NULL,
    `password`   VARCHAR(255)  NOT NULL,
    `rol`        ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',
    `creado_en`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================
-- TABLA: productos
-- Catálogo completo de productos disponibles en la tienda AURA.
-- ================================================================================

CREATE TABLE IF NOT EXISTS `productos` (
    `id`          INT(11)         NOT NULL AUTO_INCREMENT,
    `slug`        VARCHAR(150)    NOT NULL,
    `nombre`      VARCHAR(200)    NOT NULL,
    `descripcion` TEXT            NOT NULL,
    `precio`      DECIMAL(10, 2)  NOT NULL DEFAULT '0.00',
    `categoria`   VARCHAR(100)    NOT NULL,
    `stock`       INT(11)         NOT NULL DEFAULT 0,
    `imagen`      VARCHAR(255)    NOT NULL DEFAULT 'placeholder.jpg',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================
-- TABLA: pedidos
-- Registro de órdenes de compra generadas por los clientes.
-- ================================================================================

CREATE TABLE IF NOT EXISTS `pedidos` (
    `id`          INT(11)        NOT NULL AUTO_INCREMENT,
    `usuario_id`  INT(11)        NOT NULL,
    `total`       DECIMAL(10,2)  NOT NULL DEFAULT '0.00',
    `estado`      ENUM('pendiente','procesando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
    `creado_en`   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_pedido_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================
-- TABLA: pedido_items
-- Detalle de los productos incluidos en cada pedido.
-- ================================================================================

CREATE TABLE IF NOT EXISTS `pedido_items` (
    `id`          INT(11)        NOT NULL AUTO_INCREMENT,
    `pedido_id`   INT(11)        NOT NULL,
    `producto_id` INT(11)        NOT NULL,
    `cantidad`    INT(11)        NOT NULL DEFAULT 1,
    `precio_unit` DECIMAL(10,2)  NOT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_item_pedido`   FOREIGN KEY (`pedido_id`)   REFERENCES `pedidos`   (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_item_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================
-- SEEDERS: USUARIOS DE PRUEBA
-- Las contraseñas están hasheadas con bcrypt (password_hash en PHP).
-- Contraseña del admin:   admin123
-- Contraseña del cliente: cliente123
-- ================================================================================

INSERT INTO `usuarios` (`nombre`, `email`, `password`, `rol`) VALUES
(
    'Administrador AURA',
    'admin@aura.com',
    '$2y$12$U6n3B6i4vOntJhxL7y7/0Ov/IAWm6R7lk1S5zErDs0uREd1zzMSkq',
    'admin'
),
(
    'Ana Morales',
    'ana@cliente.com',
    '$2y$12$aHKsWjZwVO0Gnt9sF6wXh.t9ylQ1mWdnZaVWMzfP9q8hkmvDdWPSu',
    'cliente'
);


-- ================================================================================
-- SEEDERS: CATÁLOGO DE PRODUCTOS — ROPA CASUAL MINIMALISTA AURA
-- 10 productos distribuidos en 3 categorías: Básicos, Lino, Accesorios
-- DIVISA: Soles Peruanos (S/.)
-- ================================================================================

INSERT INTO `productos` (`slug`, `nombre`, `descripcion`, `precio`, `categoria`, `stock`, `imagen`) VALUES

(
    'camisa-lino-blanco',
    'Camisa de Lino Blanco',
    'Corte relajado, confeccionada en lino 100% natural de primera calidad. Respirable y ligera, diseñada para el verano urbano. Cuello mao y botones de nácar.',
    329.00, 'Lino', 45, 'placeholder.jpg'
),
(
    'pantalon-chino-beige',
    'Pantalón Chino Beige',
    'Pantalón de corte recto con tela gabardina de algodón suave. Tiro medio y bolsillos funcionales. El básico infaltable de cualquier guardarropa cápsula.',
    279.00, 'Básicos', 60, 'placeholder.jpg'
),
(
    'vestido-algodon-natural',
    'Vestido de Algodón Natural',
    'Vestido midi de silueta fluida en algodón orgánico sin tintes. Escote en V delicado y espalda con botones. Ideal para el día a día con un look effortless.',
    409.00, 'Básicos', 30, 'placeholder.jpg'
),
(
    'camiseta-basica-gris',
    'Camiseta Básica Gris Melange',
    'Camiseta de cuello redondo en mezcla de algodón y modal. Textura suave al tacto, lavado enzimático para acabado vintage. El básico definitivo.',
    129.00, 'Básicos', 120, 'placeholder.jpg'
),
(
    'camisa-lino-arena',
    'Camisa de Lino Arena',
    'Variante en tono arena de nuestra camisa insignia. Confección artesanal con costuras reforzadas y botones en tono hueso. Perfecta para looks monocromáticos.',
    329.00, 'Lino', 38, 'placeholder.jpg'
),
(
    'pantalon-lino-marfil',
    'Pantalón de Lino Marfil',
    'Pantalón wide-leg de lino premium. Cintura elástica oculta y cintas de ajuste laterales. Fluidez y comodidad para jornadas largas. Lavable a máquina.',
    349.00, 'Lino', 25, 'placeholder.jpg'
),
(
    'hoodie-terry-crema',
    'Hoodie Terry Crema',
    'Sudadera de tejido terry rizado en tono crema cálido. Interior cepillado ultra-suave. Capucha de doble capa y cordón plano. Oversize con caída perfecta.',
    449.00, 'Básicos', 50, 'placeholder.jpg'
),
(
    'bolso-tote-lona',
    'Bolso Tote de Lona Natural',
    'Bolso de mano en lona 100% algodón sin blanquear. Asas largas reforzadas, interior con bolsillo de cierre. Tamaño XL para el día a día. Diseño sin branding.',
    199.00, 'Accesorios', 80, 'placeholder.jpg'
),
(
    'gorra-bucket-beige',
    'Gorra Bucket Beige',
    'Sombrero tipo bucket en algodón lavado. Ala de 5 cm, interior con cinta de sudor desmontable. Plegable para llevar en bolso. Unisex, talla única ajustable.',
    149.00, 'Accesorios', 65, 'placeholder.jpg'
),
(
    'cinturon-cuero-natural',
    'Cinturón de Cuero Natural',
    'Cinturón de cuero vacuno curtido al vegetal. Hebilla en latón mate. Mejora con el uso, desarrollando pátina única. Disponible en 3 tallas. Sin colorantes artificiales.',
    239.00, 'Accesorios', 40, 'placeholder.jpg'
);
