# ÓpticaMiriam

Tienda online de gafas con recomendador facial.
Proyecto final del Grado Superior de Desarrollo de Aplicaciones Web (DAW).

## Descripción

ÓpticaMiriam es una aplicación web de comercioonline de la venta de gafas. Tiene un recomendador facial que analiza la forma de la cara del usuario, con una cámara que no hace falta instalar ninguna aplicación y te suguiere las monturas mas acordes con tu cara.

## Tecnologías utilizadas

- MySQL
- XAMPP (entorno de desarrollo local)
- PHP 8 + PDO
- HTML5 + CSS3 + JavaScript
- Vue.js 3 (recomendador facial)
- face-api.js (detección facial)


## Requisitos

- XAMPP con Apache y MySQL activos
- Navegador moderno con soporte para cámara
- Conexión a internet (para cargar Vue.js y face-api.js)

## Instalación

1. Clona el repositorio en `htdocs` de XAMPP:
   git clone https://github.com/Miriamof/opticamiriam.git

2. Abre phpMyAdmin y crea la base de datos `opticamiriam`

3. Importa el archivo `bd.sql`

4. Abre el navegador y ve a:
   http://localhost/opticamiriam

## Credenciales de prueba

- **Admin:** admin@opticamiriam.com / admin1234
- **Cliente:** regístrate en /registro.php

## Funcionalidades

- Sistema de registro e inicio de sesión
- Catálogo de productos con filtros
- Carrito de compra persistente
- Proceso de checkout y gestión de pedidos
- Recomendador facial con Vue.js y face-api.js
- Panel de administración para gestionar productos y pedidos
- Diseño responsive adaptado a móvil y escritorio

## Autora

Miriam — Proyecto Final DAW