CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,          -- bcrypt hash
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(100),
    codigo_postal VARCHAR(10),
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    foto_perfil VARCHAR(255),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1
);
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,          
    descripcion TEXT,
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1
);
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    precio_oferta DECIMAL(10,2),             -- NULL si no tiene oferta
    stock INT DEFAULT 0,
    categoria_id INT,
    material ENUM('acetato','metal','titanio','madera','plastico'),
    genero ENUM('hombre','mujer','unisex') DEFAULT 'unisex',
    imagen_principal VARCHAR(255),
    destacado TINYINT(1) DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);
CREATE TABLE producto_imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    orden INT DEFAULT 0,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
);
CREATE TABLE formas_cara (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,            
    imagen_ejemplo VARCHAR(255)
);
CREATE TABLE producto_forma_cara (
    producto_id INT NOT NULL,
    forma_cara_id INT NOT NULL,
    nivel_recomendacion TINYINT DEFAULT 3,   
    PRIMARY KEY (producto_id, forma_cara_id),
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (forma_cara_id) REFERENCES formas_cara(id)
);
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente','pagado','enviado','entregado','cancelado') DEFAULT 'pendiente',
    total DECIMAL(10,2) NOT NULL,
    direccion_envio TEXT NOT NULL,
    ciudad_envio VARCHAR(100),
    cp_envio VARCHAR(10),
    notas TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
CREATE TABLE detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,  
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);
CREATE TABLE reseñas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    producto_id INT NOT NULL,
    puntuacion TINYINT NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    aprobada TINYINT(1) DEFAULT 0,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);
CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT DEFAULT 1,
    fecha_añadido DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unico_item (usuario_id, producto_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);




INSERT INTO formas_cara (nombre, descripcion) VALUES
('ovalada', 'Frente ligeramente más ancha que la mandíbula, mejillas prominentes'),
('redonda', 'Ancho y largo del rostro similares, mandíbula suave'),
('cuadrada', 'Frente, pómulos y mandíbula de ancho similar, ángulos marcados'),
('corazon', 'Frente ancha que se estrecha hacia una barbilla puntiaguda'),
('alargada', 'Rostro más largo que ancho, frente alta');


INSERT INTO categorias (nombre) VALUES
('Gafas de Sol'),
('Gafas Graduadas'),
('Gafas Deportivas'),
('Gafas Infantiles');