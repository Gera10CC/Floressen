# � Floressen - Perfumería E-commerce

Plataforma de comercio electrónico desarrollada con Laravel para la venta de fragancias y perfumes de autor.

## 🎨 Características

- **Gestión de Catálogo**: CRUD completo de productos con soporte para múltiples imágenes
- **Integración con Cloudinary**: Almacenamiento y optimización automática de imágenes
- **Sistema de Inventario**: Control de stock con alertas de productos bajos
- **Gestión de Pedidos**: Sistema completo de órdenes con diferentes estados
- **Carrito de Compras**: Gestión de productos con soporte para encargos
- **Múltiples Métodos de Pago**: SIMPE Móvil y Efectivo contra entrega
- **Múltiples Métodos de Envío**: Uber Flash, Correos de Costa Rica, Retiro en tienda
- **Panel de Administración**: Dashboard intuitivo con estadísticas
- **Diseño Minimalista**: Diseño limpio y elegante adaptado a perfumería de autor
- **Paleta de Colores Personalizada**: Diseño acorde a la marca Floressen

## 🎨 Paleta de Colores

- **Púrpura Principal**: `#58355E` - Color principal de marca
- **Verde Claro**: `#C4D6B0` - Acentos suaves y destacados
- **Púrpura Oscuro**: `#2D1B33` - Textos y fondos oscuros
- **Verde Muy Claro**: `#E8F0DC` - Fondos suaves y elementos secundarios
- **Blanco**: `#FFFFFF` - Fondos principales
- **Negro**: `#000000` - Textos principales

## 📋 Requisitos

- PHP >= 8.1
- Composer
- Node.js >= 18
- MySQL >= 8.0
- Cuenta de Cloudinary (gratuita)

## 🚀 Instalación

1. **Instalar dependencias de PHP**
```bash
composer install
```

2. **Instalar dependencias de Node**
```bash
npm install
```

3. **Configurar variables de entorno**

Editar `.env` y configurar:

```env
APP_NAME="Floressen"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Floressen
DB_USERNAME=root
DB_PASSWORD=tu_password

# Cloudinary - Obtener credenciales en https://cloudinary.com
CLOUDINARY_URL=cloudinary://your_api_key:your_api_secret@your_cloud_name
```

4. **Crear base de datos**
```bash
mysql -u root -p
CREATE DATABASE Floressen;
exit;
```

5. **Ejecutar migraciones**
```bash
php artisan migrate
```

6. **Compilar assets**
```bash
npm run dev
```

7. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en: `http://localhost:8000`

## 📁 Estructura del Proyecto

```
Floressen/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Controladores del panel admin
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   └── CheckoutController.php
│   └── Models/             # Modelos Eloquent
├── database/
│   └── migrations/         # Migraciones de base de datos
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   └── floressen.css   # Estilos personalizados
│   └── views/
│       ├── layouts/       # Layouts de la aplicación
│       ├── home.blade.php
│       ├── products/      # Vistas de productos
│       ├── cart/          # Vistas del carrito
│       ├── checkout/      # Vistas del checkout
│       └── admin/         # Vistas del panel admin
└── routes/
    └── web.php            # Rutas de la aplicación
```

## 🔑 Configuración de Cloudinary

1. Crear cuenta gratuita en [Cloudinary](https://cloudinary.com)
2. Obtener las credenciales del Dashboard
3. Configurar en `.env` la variable `CLOUDINARY_URL`

## 🛒 Uso del Sistema

### Panel de Administración

Acceder a: `http://localhost:8000/login`

**Funcionalidades:**
- **Dashboard**: Resumen de ventas y estadísticas
- **Productos**: Crear, editar y eliminar productos con imágenes
- **Categorías**: Gestionar categorías de productos
- **Sliders**: Gestionar banners del home
- **Pedidos**: Ver y actualizar estado de pedidos

### Frontend (Tienda)

- **Home**: Slider principal, categorías y productos destacados
- **Catálogo**: Listado de productos con filtros
- **Detalle de Producto**: Galería de imágenes, descripción, opción de compra o encargo
- **Carrito**: Gestión de productos seleccionados
- **Checkout**: Proceso de pago con métodos locales

## 💳 Métodos de Pago

- **SIMPE Móvil**: Cliente sube comprobante de pago
- **Efectivo contra Entrega**: Pago al recibir el producto

## 📦 Métodos de Envío

- **Uber Flash**: Entrega rápida
- **Correos de Costa Rica**: Envío estándar
- **Retiro en Tienda**: Cliente recoge en dirección física

## 🎯 Características Especiales

### Sistema de Encargos
Cuando un producto está agotado (stock = 0):
- Se muestra badge "AGOTADO"
- Aparece botón "ENCARGAR"
- Se utiliza el "Precio de Encargo"

### Integración con Cloudinary
- Subida automática de imágenes
- Optimización y redimensionamiento on-the-fly
- Eliminación automática al borrar productos

## 🔧 Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Compilar assets para producción
npm run build

# Ver rutas disponibles
php artisan route:list
```

## 📝 Base de Datos

El sistema incluye las siguientes tablas:

- `users` - Administradores
- `customers` - Clientes
- `categories` - Categorías de productos
- `products` - Productos del catálogo
- `product_images` - Imágenes adicionales de productos
- `sliders` - Banners del home
- `orders` - Pedidos
- `order_items` - Items de cada pedido

## 🆘 Solución de Problemas

**Error de conexión a base de datos:**
- Verificar credenciales en `.env`
- Verificar que MySQL está corriendo
- Verificar que la base de datos existe

**Imágenes no se suben:**
- Verificar credenciales de Cloudinary en `.env`

---

**¡Desarrollado con ❤️ para Floressen! 🌺**
