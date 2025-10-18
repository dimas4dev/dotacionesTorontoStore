# 🧭 GuíaMVC — Introducción al Patrón Modelo‑Vista‑Controlador en PHP

Bienvenido/a a esta guía.  
Este documento te ayudará a **entender, modificar y ampliar el proyecto Dotaciones Toronto Store** que sigue el patrón **MVC (Modelo‑Vista‑Controlador)**.  
Su propósito es que puedas trabajar de manera **organizada, secuencial y profesional** con este proyecto específico.

---

## 📘 1. ¿Qué es el patrón MVC?

El patrón **MVC** divide tu aplicación en tres partes:

| Componente | Función principal | Ejemplo en Dotaciones Toronto |
|-------------|------------------|--------------------------------|
| **Modelo (Model)** | Contiene la lógica de datos. Se conecta con la base de datos y realiza consultas (SELECT, INSERT, UPDATE, DELETE). | `Usuario.php`, `Producto.php` |
| **Vista (View)** | Es la parte visual del proyecto: lo que ve el usuario. Muestra información y formularios. | `home.php`, `login.php`, `admin.php` |
| **Controlador (Controller)** | Es el "puente" entre el modelo y la vista. Recibe peticiones, llama al modelo, y pasa los datos a la vista. | `HomeController.php`, `AuthController.php`, `AdminController.php` |

---

## 🧱 2. Estructura del proyecto Dotaciones Toronto Store

Tu carpeta del proyecto PHP se ve así:

```
/dotacionesTorontoStore
│
├── index.php                 # Página principal (Router)
├── database.sql             # Script de base de datos
├── README.md                # Documentación del proyecto
├── /config
│   └── conexion.php          # Conexión a la base de datos
├── /model
│   ├── Usuario.php           # Modelo de usuarios
│   └── Producto.php          # Modelo de productos
├── /controller
│   ├── HomeController.php    # Controlador de inicio
│   ├── AuthController.php    # Controlador de autenticación
│   ├── AdminController.php  # Controlador de administración
│   ├── ClienteController.php # Controlador de cliente
│   └── ProductoController.php# Controlador de productos
└── /view
    ├── /layouts
    │   ├── header.php        # Header común
    │   └── footer.php        # Footer común
    ├── /home
    │   ├── home.php          # Página de inicio
    │   └── /css
    │       └── home.css       # Estilos de home
    ├── /login
    │   ├── login.php         # Página de login
    │   ├── register.php      # Página de registro
    │   └── /css
    │       └── auth.css       # Estilos de autenticación
    ├── /admin
    │   ├── admin.php         # Panel de administración
    │   ├── productos.php     # Gestión de productos
    │   ├── producto_form.php # Formulario de producto
    │   └── /css
    │       └── admin.css      # Estilos de admin
    ├── /cliente
    │   ├── cliente.php       # Panel de cliente
    │   └── /css
    │       └── cliente.css    # Estilos de cliente
    ├── /css
    │   ├── global.css        # Estilos globales
    │   └── components.css     # Componentes reutilizables
    └── /js
        └── main.js           # JavaScript principal
```

Cada carpeta tiene una función específica. Si sabes **en qué carpeta trabajar**, podrás modificar tu proyecto sin perderte.

---

## 🧩 3. Cómo trabajar paso a paso en Dotaciones Toronto Store

Cuando necesites **agregar o modificar algo**, sigue siempre este orden:

### 🔹 Paso 1. Define qué deseas hacer
Ejemplo: "Quiero agregar un nuevo campo 'categoría' a los productos."  
→ Esto implica modificar la base de datos, el modelo, la vista y el controlador.

### 🔹 Paso 2. Modifica la **Base de Datos**
- Abre `database.sql` y agrega el nuevo campo a la tabla `producto`:
```sql
ALTER TABLE producto ADD COLUMN categoria VARCHAR(100) AFTER descripcion;
```

### 🔹 Paso 3. Modifica el **Modelo**
- Ubícate en `/model/Producto.php` y agrega el nuevo campo:
```php
// model/Producto.php
class Producto {
    private $db;

    public function create($data) {
        $sql = "INSERT INTO producto (nombre, descripcion, categoria, precio, stock, imagen) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['categoria'], // Nuevo campo
            $data['precio'],
            $data['stock'],
            $data['imagen']
        ]);
    }
}
```

### 🔹 Paso 4. Modifica el **Controlador**
- En `/controller/ProductoController.php`, maneja el nuevo campo:
```php
// controller/ProductoController.php
class ProductoController {
    public function create() {
        if ($_POST) {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'categoria' => $_POST['categoria'], // Nuevo campo
                'precio' => $_POST['precio'],
                'stock' => $_POST['stock'],
                'imagen' => $_POST['imagen']
            ];
            
            $this->productoModel->create($data);
            // Redirigir o mostrar mensaje
        }
        
        include VIEW_PATH . '/admin/producto_form.php';
    }
}
```

### 🔹 Paso 5. Modifica la **Vista**
- En `/view/admin/producto_form.php`, agrega el campo al formulario:
```php
<!-- view/admin/producto_form.php -->
<div class="form-group">
    <label for="categoria" class="form-label">
        <i class="fas fa-tags"></i> Categoría
    </label>
    <input type="text" class="form-control" id="categoria" name="categoria" required>
</div>
```

### 🔹 Paso 6. El Router maneja todo automáticamente
- El archivo `index.php` ya está configurado para manejar las rutas automáticamente.

---

## 🧠 4. Ejemplo completo (Flujo en Dotaciones Toronto Store)

```
Usuario accede a /index.php?controller=producto&action=create
↓
index.php → Router → ProductoController->create()
↓
ProductoController → usa el → Producto (modelo)
↓
Producto → obtiene/guarda datos de la base de datos
↓
ProductoController → pasa los datos → producto_form.php (vista)
↓
producto_form.php → muestra el formulario en pantalla
```

---

## 🎯 5. Funcionalidades específicas del proyecto

### **🔐 Sistema de Autenticación**
- **Login**: `AuthController->login()`
- **Registro**: `AuthController->register()`
- **Logout**: `AuthController->logout()`
- **Roles**: Administrador y Cliente

### **🏠 Página de Inicio**
- **Hero section**: Presentación de la tienda
- **Productos destacados**: Grid de productos
- **Búsqueda**: Funcionalidad de búsqueda
- **Estadísticas**: Cards con información

### **👨‍💼 Panel de Administración**
- **Dashboard**: Estadísticas generales
- **Gestión de productos**: CRUD completo
- **Gestión de usuarios**: Lista de usuarios
- **Ventas**: Historial de ventas

### **🛒 Panel de Cliente**
- **Tienda**: Catálogo de productos
- **Carrito**: Gestión de compras
- **Perfil**: Información del usuario
- **Historial**: Compras anteriores

---

## 💡 6. Buenas prácticas para Dotaciones Toronto Store

### **📁 Organización de archivos**
- Usa nombres claros para archivos, clases y funciones
- Mantén la estructura MVC
- Separa CSS por vista en carpetas específicas

### **💻 Código**
- Comenta tu código para recordar qué hace cada parte
- No mezcles lógica PHP con HTML en exceso
- Usa las clases CSS del sistema (btn, card, form-control, etc.)

### **🔧 Desarrollo**
- Guarda siempre tu archivo antes de probar
- Si algo no funciona, revisa los **errores en la consola o navegador**
- Mantén una copia de seguridad antes de grandes cambios
- Usa el sistema de CSS modular existente

### **🎨 CSS y JavaScript**
- Usa las clases del sistema (btn, card, form-control, etc.)
- Modifica los archivos CSS específicos de cada vista
- Usa `main.js` para funcionalidades JavaScript

---

## 🚀 7. Retos sugeridos para Dotaciones Toronto Store

1. **Agregar un campo "categoría"** a la tabla `producto` y mostrarlo en todas las vistas.

2. **Crear un sistema de filtros** para productos por categoría, precio o stock.

3. **Agregar funcionalidad de búsqueda avanzada** con múltiples criterios.

4. **Implementar un sistema de notificaciones** para el admin cuando hay nuevos mensajes.

5. **Agregar un sistema de calificaciones** para productos.

6. **Crear un dashboard de estadísticas** más detallado para el admin.

7. **Implementar un sistema de descuentos** y cupones.

8. **Agregar funcionalidad de wishlist** para clientes.

---

## 🎓 8. Conclusión

El patrón **MVC** en Dotaciones Toronto Store te permite:
- **Organizar** tu código de manera profesional
- **Evitar errores** y mantener el proyecto limpio
- **Trabajar en equipo** de manera eficiente
- **Escalar** el proyecto fácilmente

Cada vez que necesites hacer un cambio, recuerda:

> **Primero piensa qué quieres lograr, luego identifica si eso pertenece al Modelo, Controlador o Vista.**

Así te asegurarás de trabajar de forma **limpia, modular y profesional** en Dotaciones Toronto Store.

---

## 📚 9. Recursos adicionales

- **README.md**: Documentación general del proyecto
- **database.sql**: Estructura de la base de datos
- **Sistema CSS**: Archivos organizados por vista
- **JavaScript**: Funcionalidades en `main.js`

**¡Disfruta trabajando con Dotaciones Toronto Store!** 🚀
