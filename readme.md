# 🚀 Prueba Técnica - WordPress Theme + Plugin

## 📌 Descripción

Este proyecto consiste en el desarrollo de un **tema personalizado para WordPress** junto con un **plugin de gestión de leads**, cumpliendo con los requerimientos de maquetación, dinamismo de contenido y almacenamiento de datos.

---

## 🧩 Estructura del Proyecto

```
prueba-tecnica-wordpress/
 ├── mi-theme/
 │   ├── assets/
 │   │   ├── css/
 │   │   │   └── main.css
 │   │   ├── js/
 │   │   │   └── main.js
 │   │   └── img/
 │   ├── template-parts/
 │   │   ├── hero.php
 │   │   ├── about.php
 │   │   ├── services.php
 │   │   ├── form.php
 │   │   └── footer.php
 │   ├── header.php
 │   ├── index.php
 │   ├── functions.php
 │   └── style.css
 │
 ├── leads-manager/
 │   └── leads-manager.php
 │
 └── README.md
```

---

## 🎨 Tema WordPress

El tema fue desarrollado desde cero sin uso de builders, replicando el diseño proporcionado en Figma.

### ✔ Características:

* Maquetación con HTML, CSS y JS puro
* Uso de variables CSS globales
* Diseño responsive usando `rem` y `vw`
* Estructura modular con `template-parts`
* Animaciones con CSS y JavaScript

---

## ⚙️ Contenido dinámico (ACF)

Se integró **Advanced Custom Fields (ACF)** para permitir la edición del contenido desde el panel de administración.

### Campos implementados:

* Hero:

  * Imagen (`hero_image`)
  * Subtítulo (`hero_subtitle`)

El contenido cuenta con fallback en caso de no existir datos, evitando errores visuales.

---

## 🧾 Plugin - Leads Manager

Se desarrolló un plugin personalizado para la gestión de leads.

### ✔ Funcionalidades:

* Creación automática de tabla en base de datos (`wp_leads`)
* Guardado de datos mediante AJAX
* Estado por defecto: `pendiente`
* Panel en administrador de WordPress
* CRUD completo:

  * Editar
  * Eliminar
  * Cambiar estado (pendiente, contactado, descartado)

### ✔ Seguridad:

* Sanitización de datos
* Uso de nonces en formularios
* Validación de permisos

---

## 🛠️ Instalación

### 1. Instalar WordPress

Instalar una instancia limpia de WordPress.

---

### 2. Instalar el tema

Copiar la carpeta:

```
mi-theme/
```

en:

```
/wp-content/themes/
```

Luego activar desde:
**Apariencia → Temas**

---

### 3. Instalar el plugin

Copiar la carpeta:

```
leads-manager/
```

en:

```
/wp-content/plugins/
```

Luego activar desde:
**Plugins → Activar**

---

### 4. Configurar ACF

Instalar el plugin:
**Advanced Custom Fields**

Crear los siguientes campos:

#### Grupo: Hero

* `hero_image` → Tipo: Imagen (Return: Image Array)
* `hero_subtitle` → Tipo: Texto

Asignar a:

* Página de inicio (Home)

---

### 5. Página de inicio

Ir a:

**Ajustes → Lectura**

* Seleccionar: *Una página estática*
* Elegir la página de inicio

---

## 📬 Formulario

El formulario envía datos vía AJAX y los almacena en la base de datos.

Los leads pueden gestionarse desde:
**Panel de administración → Leads**

---

## 🎯 Consideraciones

* No se utilizó ningún page builder
* Código modular y organizado
* Separación clara entre lógica (plugin) y presentación (theme)
* Implementación enfocada en buenas prácticas de WordPress

---

## 👨‍💻 Autor

Daniel Amaya

---
