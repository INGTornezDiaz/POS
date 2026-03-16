-- =====================================================
-- Punto de Venta (ATD) - Esquema MySQL
-- Basado en Notas.txt - Crear base de datos y tablas
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Crear base de datos (opcional: comenta si ya existe)
-- CREATE DATABASE IF NOT EXISTS atd_punto_venta
--   DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE atd_punto_venta;

-- -----------------------------------------------------
-- Tabla: roles (opcional, para ampliar permisos)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
    id          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: usuarios
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(100) NOT NULL,
    usuario       VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol           ENUM('administrador', 'cajero') NOT NULL DEFAULT 'cajero',
    activo        TINYINT(1) NOT NULL DEFAULT 1,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_usuario (usuario),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: categorias
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) DEFAULT NULL,
    activo      TINYINT(1) NOT NULL DEFAULT 1,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: proveedores
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS proveedores (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre    VARCHAR(150) NOT NULL,
    contacto  VARCHAR(100) DEFAULT NULL,
    telefono  VARCHAR(30) DEFAULT NULL,
    email     VARCHAR(100) DEFAULT NULL,
    direccion VARCHAR(255) DEFAULT NULL,
    activo    TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: productos
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS productos (
    id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo_barras        VARCHAR(50) DEFAULT NULL,
    nombre               VARCHAR(150) NOT NULL,
    descripcion          VARCHAR(500) DEFAULT NULL,
    categoria_id         INT UNSIGNED DEFAULT NULL,
    proveedor_id         INT UNSIGNED DEFAULT NULL,
    precio_venta        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    precio_compra       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    stock_actual        INT NOT NULL DEFAULT 0,
    stock_minimo        INT NOT NULL DEFAULT 0,
    descuento_porcentaje DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    activo              TINYINT(1) NOT NULL DEFAULT 1,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_codigo_barras (codigo_barras),
    KEY idx_categoria (categoria_id),
    KEY idx_proveedor (proveedor_id),
    KEY idx_activo (activo),
    KEY idx_nombre (nombre),
    KEY idx_stock (stock_actual, stock_minimo),
    CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id) ON DELETE SET NULL,
    CONSTRAINT fk_productos_proveedor FOREIGN KEY (proveedor_id) REFERENCES proveedores (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: sesiones_caja (apertura / cierre de caja)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS sesiones_caja (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id     INT UNSIGNED NOT NULL,
    fecha_apertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    monto_inicial  DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    fecha_cierre   DATETIME DEFAULT NULL,
    monto_cierre   DECIMAL(12,2) DEFAULT NULL,
    monto_esperado DECIMAL(12,2) DEFAULT NULL,
    diferencia     DECIMAL(12,2) DEFAULT NULL,
    estado         ENUM('abierta', 'cerrada') NOT NULL DEFAULT 'abierta',
    observaciones  VARCHAR(500) DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_usuario (usuario_id),
    KEY idx_estado (estado),
    KEY idx_fecha_apertura (fecha_apertura),
    CONSTRAINT fk_sesiones_caja_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: ventas
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS ventas (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id       INT UNSIGNED NOT NULL,
    sesion_caja_id   INT UNSIGNED DEFAULT NULL,
    fecha_hora       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    descuento_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total           DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    estado          ENUM('completada', 'anulada') NOT NULL DEFAULT 'completada',
    tipo_comprobante ENUM('ticket', 'factura') NOT NULL DEFAULT 'ticket',
    numero_ticket   VARCHAR(50) DEFAULT NULL,
    observaciones   VARCHAR(255) DEFAULT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_usuario (usuario_id),
    KEY idx_sesion_caja (sesion_caja_id),
    KEY idx_fecha (fecha_hora),
    KEY idx_estado (estado),
    KEY idx_numero_ticket (numero_ticket),
    CONSTRAINT fk_ventas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE RESTRICT,
    CONSTRAINT fk_ventas_sesion_caja FOREIGN KEY (sesion_caja_id) REFERENCES sesiones_caja (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: ventas_detalle
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS ventas_detalle (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    venta_id       INT UNSIGNED NOT NULL,
    producto_id    INT UNSIGNED NOT NULL,
    cantidad       DECIMAL(10,2) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    descuento      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    subtotal       DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_venta (venta_id),
    KEY idx_producto (producto_id),
    CONSTRAINT fk_ventas_detalle_venta FOREIGN KEY (venta_id) REFERENCES ventas (id) ON DELETE CASCADE,
    CONSTRAINT fk_ventas_detalle_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: devoluciones
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS devoluciones (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    venta_id        INT UNSIGNED NOT NULL,
    usuario_id      INT UNSIGNED NOT NULL,
    fecha_hora      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motivo          VARCHAR(255) DEFAULT NULL,
    total_devuelto  DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    estado          ENUM('completada', 'anulada') NOT NULL DEFAULT 'completada',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_venta (venta_id),
    KEY idx_usuario (usuario_id),
    CONSTRAINT fk_devoluciones_venta FOREIGN KEY (venta_id) REFERENCES ventas (id) ON DELETE RESTRICT,
    CONSTRAINT fk_devoluciones_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: devoluciones_detalle
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS devoluciones_detalle (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    devolucion_id   INT UNSIGNED NOT NULL,
    producto_id     INT UNSIGNED NOT NULL,
    cantidad        DECIMAL(10,2) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal        DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_devolucion (devolucion_id),
    KEY idx_producto (producto_id),
    CONSTRAINT fk_devoluciones_detalle_devolucion FOREIGN KEY (devolucion_id) REFERENCES devoluciones (id) ON DELETE CASCADE,
    CONSTRAINT fk_devoluciones_detalle_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: movimientos_caja (ingresos y egresos)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS movimientos_caja (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    sesion_caja_id  INT UNSIGNED NOT NULL,
    tipo            ENUM('ingreso', 'egreso') NOT NULL,
    monto           DECIMAL(12,2) NOT NULL,
    concepto        VARCHAR(255) NOT NULL,
    referencia      VARCHAR(100) DEFAULT NULL COMMENT 'ej: venta_id, gasto, etc.',
    usuario_id      INT UNSIGNED NOT NULL,
    fecha_hora      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sesion (sesion_caja_id),
    KEY idx_tipo (tipo),
    KEY idx_fecha (fecha_hora),
    CONSTRAINT fk_movimientos_sesion FOREIGN KEY (sesion_caja_id) REFERENCES sesiones_caja (id) ON DELETE CASCADE,
    CONSTRAINT fk_movimientos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: log_actividad (historial del sistema)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS log_actividad (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id     INT UNSIGNED DEFAULT NULL,
    accion         VARCHAR(100) NOT NULL,
    tabla_afectada VARCHAR(50) DEFAULT NULL,
    registro_id    INT UNSIGNED DEFAULT NULL,
    detalles       JSON DEFAULT NULL,
    ip             VARCHAR(45) DEFAULT NULL,
    fecha_hora     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_usuario (usuario_id),
    KEY idx_fecha (fecha_hora),
    KEY idx_tabla (tabla_afectada),
    CONSTRAINT fk_log_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: promociones (opcional)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS promociones (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(100) NOT NULL,
    tipo         ENUM('porcentaje', 'monto_fijo', 'cantidad') NOT NULL,
    valor        DECIMAL(10,2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin    DATE NOT NULL,
    activo       TINYINT(1) NOT NULL DEFAULT 1,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_fechas (fecha_inicio, fecha_fin),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: promociones_productos (relación N:N)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS promociones_productos (
    promocion_id INT UNSIGNED NOT NULL,
    producto_id  INT UNSIGNED NOT NULL,
    PRIMARY KEY (promocion_id, producto_id),
    KEY idx_producto (producto_id),
    CONSTRAINT fk_promociones_prod_promo FOREIGN KEY (promocion_id) REFERENCES promociones (id) ON DELETE CASCADE,
    CONSTRAINT fk_promociones_prod_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Tabla: configuracion (opciones del sistema)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS configuracion (
    clave   VARCHAR(80) NOT NULL,
    valor   TEXT,
    PRIMARY KEY (clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------
-- Datos iniciales opcionales
-- -----------------------------------------------------

-- Configuración por defecto
INSERT INTO configuracion (clave, valor) VALUES
('nombre_tienda', 'Punto de Venta'),
('imprimir_ticket_auto', '0'),
('usar_lector_barras', '1'),
('moneda', 'MXN')
ON DUPLICATE KEY UPDATE valor = VALUES(valor);

-- Usuario administrador por defecto (cambiar contraseña en producción)
-- Contraseña: password (generar nuevo hash con password_hash('tu_clave', PASSWORD_DEFAULT) en PHP)
INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES
('Administrador', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador', 1)
ON DUPLICATE KEY UPDATE usuario = usuario;
