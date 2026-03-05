# 🛒 E-Commerce Web Application (PHP)

Aplicación web de **comercio electrónico** desarrollada con **PHP y MySQL**, que permite a los usuarios explorar productos, gestionar un carrito de compras y completar el proceso de compra.
El sistema incluye autenticación de usuarios, gestión de pedidos y funcionalidades administrativas para la gestión del catálogo.

Este proyecto fue desarrollado con el objetivo de practicar el desarrollo de aplicaciones web completas utilizando **PHP nativo**, integración con base de datos y arquitectura modular.

---

## 🚀 Características principales

### 👤 Usuarios

* Registro y autenticación de usuarios
* Gestión de perfil
* Visualización de productos
* Carrito de compras
* Proceso de checkout
* Historial de pedidos

### 🛍️ Catálogo

* Listado de productos
* Detalle de producto
* Navegación por categorías
* Paginación de productos

### 💳 Proceso de compra

* Gestión del carrito
* Confirmación de pedido
* Integración de pago

### ⚙️ Administración

* Panel de administración
* Gestión de productos
* Gestión de pedidos
* Control de usuarios

---

## 📂 Estructura del Proyecto
Basado en la arquitectura del repositorio, el proyecto se organiza de la siguiente manera:

ajax/: Controladores que procesan las peticiones asíncronas.

config/: Archivos de configuración global y conexión a la base de datos.

db/: Scripts SQL y archivos relacionados con el esquema de la base de datos.

modelos/: Clases PHP que gestionan la lógica de datos (CRUD).

vistas/: Contiene las interfaces de usuario (PHP/HTML) y la lógica del lado del cliente.

scripts/: Archivos JavaScript específicos para cada vista.

public/: Recursos estáticos (CSS, imágenes, librerías JS).

reportes/: Lógica para la generación de reportes e integración con FPDF.

---

## 🧰 Tecnologías utilizadas

**Backend**

* PHP
* MySQL

**Frontend**

* HTML5
* CSS3
* JavaScript
* Bootstrap

**Herramientas**

* XAMPP / Apache
* phpMyAdmin
* Git
* Sublime Text
---

## ⚙️ Instalación

1️⃣ Clonar el repositorio

```bash
git clone https://github.com/NoeliaPodmoguilny/e-commerce-php.git
```

2️⃣ Mover el proyecto al servidor local

Ejemplo con **XAMPP**:

```
C:\xampp\htdocs\e-commerce-php
```

3️⃣ Crear la base de datos

En **phpMyAdmin**:

```
CREATE DATABASE ecommerce;
```

4️⃣ Importar el script SQL

```
ecommerce.sql
```

5️⃣ Configurar la conexión a la base de datos

Archivo:

```
server/connection.php
```

Ejemplo:

```php
$conn = mysqli_connect("localhost", "root", "", "ecommerce");
```

6️⃣ Ejecutar el proyecto

Abrir en el navegador:

```
http://localhost/e-commerce-php
```

---

## 📸 Funcionalidades del sistema

* 🛍️ Exploración de productos
* 🔐 Autenticación de usuarios
* 🛒 Carrito de compras dinámico
* 📦 Gestión de pedidos
* ⚙️ Panel administrativo
---

## 👩‍💻 Autora

**Noelia Podmoguilny**

## 📄 Licencia

Este proyecto fue desarrollado con fines educativos y de práctica en desarrollo web.
