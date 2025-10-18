# 🏪 Dotaciones Toronto Store

Sistema de tienda en línea desarrollado con **PHP puro** y arquitectura **MVC estricta**, sin frameworks externos.

## 🚀 Características

- ✅ **Arquitectura MVC pura** - Separación clara de responsabilidades
- ✅ **Sistema de autenticación robusto** - Login seguro con roles diferenciados
- ✅ **Panel de administración completo** - Gestión de productos, usuarios y ventas
- ✅ **Panel de cliente** - Tienda con carrito de compras persistente
- ✅ **Base de datos optimizada** - Con índices, vistas y procedimientos almacenados
- ✅ **Diseño responsivo** - Adaptable a todos los dispositivos
- ✅ **Seguridad implementada** - Contraseñas hasheadas, consultas preparadas

## 🏗️ Estructura del Proyecto

```
/dotacionesTorontoStore/
├── index.php                    # Punto de entrada único con routing
├── /controller/                 # Lógica de negocio
│   ├── AuthController.php      # Autenticación y sesiones
│   ├── AdminController.php     # Panel administración
│   ├── ClienteController.php   # Panel cliente
│   ├── ProductoController.php  # Gestión productos
│   └── HomeController.php      # Página principal
├── /model/                     # Acceso a datos
│   ├── Producto.php
│   └── Usuario.php
├── /view/                      # Presentación (organizada por carpetas)
│   ├── /home/                  # Página principal
│   ├── /login/                 # Autenticación
│   ├── /admin/                 # Panel administración
│   ├── /cliente/               # Panel cliente
│   └── /layouts/               # Layouts comunes
├── /config/
│   └── conexion.php           # Configuración de base de datos
├── database.sql               # Script de base de datos
└── README.md                  # Este archivo
```

## 🛠️ Instalación

### Requisitos
- **XAMPP** (Apache + MySQL + PHP 7.4+)
- **Navegador web** moderno

### Pasos de Instalación

1. **Clonar el proyecto**
   ```bash
   # El proyecto ya está en: /Applications/XAMPP/xamppfiles/htdocs/dotacionesTorontoStore/
   ```

2. **Iniciar XAMPP**
   - Abrir XAMPP Control Panel
   - Iniciar **Apache** y **MySQL**

3. **Crear la base de datos**
   - Abrir phpMyAdmin: `http://localhost/phpmyadmin`
   - Importar el archivo `database.sql`
   - O ejecutar el script manualmente

4. **Acceder al sistema**
   - Abrir navegador: `http://localhost/dotacionesTorontoStore/`

## 👤 Usuarios de Prueba

### Administrador
- **Email**: `admin@dotacionestoronto.com`
- **Contraseña**: `admin123` (SIN CIFRAR)

### Clientes
- **Email**: `juan.perez@email.com` / **Contraseña**: `password123` (SIN CIFRAR)
- **Email**: `maria.garcia@email.com` / **Contraseña**: `password123` (SIN CIFRAR)
- **Email**: `carlos.lopez@email.com` / **Contraseña**: `password123` (SIN CIFRAR)

### ⚠️ **IMPORTANTE - SEGURIDAD**
- **Las contraseñas se almacenan en TEXTO PLANO** (sin cifrado)
- **Solo usar en entornos de desarrollo/testing**
- **NO usar en producción** sin implementar cifrado adecuado

## 🎯 Funcionalidades

### 🔐 Sistema de Autenticación
- Login seguro con validación de credenciales
- Roles diferenciados (Administrador/Cliente)
- Redirección automática según el rol
- Logout seguro con destrucción de sesión

### 👨‍💼 Panel de Administración
- **Dashboard completo** con estadísticas en tiempo real
- **Gestión de productos** - CRUD completo
- **Gestión de usuarios** - Ver, editar, eliminar
- **Historial de ventas** - Seguimiento de transacciones
- **Mensajes de contacto** - Gestión de formularios

### 🛒 Panel de Cliente
- **Catálogo de productos** - Vista optimizada para compras
- **Carrito de compras** - Persistente con sesiones
- **Búsqueda avanzada** - Por nombre y descripción
- **Gestión de perfil** - Editar datos personales
- **Historial de compras** - Seguimiento personal

### 🏠 Página Principal
- **Productos destacados** - Vista general de la tienda
- **Búsqueda** - Funcionalidad de búsqueda de productos
- **Estadísticas** - Métricas de la tienda
- **Diseño responsivo** - Adaptable a todos los dispositivos

## 🗄️ Base de Datos

### Tablas Principales
- **usuarios** - Información de usuarios y autenticación
- **producto** - Catálogo de productos
- **venta** - Registro de ventas
- **detalle_venta** - Detalles de cada venta
- **mensajes_contacto** - Formularios de contacto

### Características Técnicas
- **Seguridad**: Contraseñas hasheadas con `password_hash()`
- **Consultas preparadas**: Prevención de inyección SQL
- **Índices optimizados**: Para consultas rápidas
- **Vistas**: Para estadísticas y reportes
- **Triggers**: Validación automática de stock
- **Procedimientos**: Lógica de negocio en la base de datos

## 🚀 URLs del Sistema

- **Inicio**: `index.php` o `index.php?controller=home`
- **Login**: `index.php?controller=auth&action=login`
- **Registro**: `index.php?controller=auth&action=register`
- **Panel Admin**: `index.php?controller=admin`
- **Panel Cliente**: `index.php?controller=cliente`
- **Gestión Productos**: `index.php?controller=producto`
- **Búsqueda**: `index.php?controller=home&busqueda=termino`

## 🔧 Principios de Implementación

### 1. **Patrón MVC Estricto**
- **Controladores**: Manejan TODA la lógica de negocio
- **Modelos**: Solo acceso a datos, sin lógica de negocio
- **Vistas**: Solo presentación, sin lógica PHP compleja

### 2. **Routing Centralizado**
- **Punto de entrada único**: `index.php` maneja todas las rutas
- **URLs amigables**: Sistema de parámetros GET
- **Redirección automática**: Según autenticación y roles

### 3. **Sistema de Autenticación**
- **Login seguro**: Validación con hash de contraseñas
- **Sesiones robustas**: Control de tiempo y renovación
- **Roles diferenciados**: Administrador vs Cliente
- **Protección de rutas**: Acceso controlado por permisos

### 4. **Vistas Organizadas**
- **Carpetas separadas**: Cada vista en su propio directorio
- **CSS modular**: Estilos específicos por vista
- **Layouts reutilizables**: Header y footer comunes
- **Responsive design**: Bootstrap 5 para diseño adaptable

## 🎨 Tecnologías Utilizadas

- **Backend**: PHP 7.4+ (puro, sin frameworks)
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Base de datos**: MySQL 8.0+
- **Iconos**: Font Awesome 6
- **Servidor**: Apache (XAMPP)

## 📱 Características de Diseño

- **Responsive**: Adaptable a móviles, tablets y desktop
- **Moderno**: Diseño limpio con gradientes y sombras
- **Intuitivo**: Navegación clara y fácil de usar
- **Accesible**: Colores contrastantes y estructura semántica

## 🔒 Seguridad Implementada

- **Contraseñas hasheadas**: Usando `password_hash()` y `password_verify()`
- **Consultas preparadas**: Prevención de inyección SQL
- **Validación de entrada**: Sanitización de datos del usuario
- **Sesiones seguras**: Control de tiempo y renovación
- **Protección de rutas**: Acceso controlado por roles

## 🚀 Próximas Mejoras

- [ ] Sistema de pagos integrado
- [ ] Notificaciones por email
- [ ] Panel de reportes avanzados
- [ ] API REST para móviles
- [ ] Sistema de cupones y descuentos
- [ ] Integración con redes sociales

## 📞 Soporte

Para soporte técnico o consultas sobre el sistema, contactar a:
- **Email**: info@dotacionestoronto.com
- **Teléfono**: +1 (555) 123-4567

---

**Dotaciones Toronto Store** - Tu tienda de confianza para tecnología y productos de calidad.
