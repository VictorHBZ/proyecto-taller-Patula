# 📜 Planificación del Proyecto: Santería Patula

Este documento detalla la arquitectura, el diseño y la estructura técnica del sitio web para la **Santería Patula** (Corrientes, Argentina), desarrollado para la materia **Taller**.

---

## 1. Concepto y Temática
*   **Negocio:** Santería Patula - Venta de artículos religiosos y regionales.
*   **Ubicación:** Corrientes, Argentina.
*   **Identidad Visual:** Una estética que combina lo espiritual con lo tradicional. 
*   **Paleta de Colores:** Verde Bosque (Serenidad, esperanza, naturaleza) con acentos en Dorado Viejo (Divinidad, tradición, calidad).

---

## 2. Arquitectura Técnica (Laravel MVC)

El proyecto utiliza el framework **Laravel 13**, siguiendo el patrón de diseño Modelo-Vista-Controlador (MVC) y el motor de plantillas **Blade**.

### Cumplimiento de Requisitos Académicos:
-   **Bootstrap 5 Local:** No se utilizan CDNs. Los archivos CSS y JS están alojados en `public/assets/`.
-   **Semántica HTML5:** Uso estricto de etiquetas `<header>`, `<nav>`, `<main>`, `<section>` y `<footer>`.
-   **Separación de Intereses:**
    -   **Lógica de Rutas:** Definida en `routes/web.php`.
    -   **Estructura:** Definida en Blade Layouts.
    -   **Estilos:** Centralizados en `public/assets/css/styles.css`.
-   **Modularidad:** Uso de `@extends`, `@include`, y `@yield` para evitar repetición de código.

---

## 3. Estructura de Archivos del Código

### 📂 Vistas (`resources/views`)
*   **`layouts/main.blade.php`**: El esqueleto principal del sitio. Contiene el `<head>`, los scripts globales y los puntos de inyección de contenido (`@yield`).
*   **`components/`**: Fragmentos de código reutilizables.
    *   `navbar.blade.php`: Menú de navegación con detección automática de página activa.
    *   `footer.blade.php`: Pie de página con datos de contacto, redes sociales y links rápidos.
*   **`pages/`**: Contenido específico de cada sección.
    *   `inicio.blade.php`: Hero, destacados y bienvenida.
    *   `quienes-somos.blade.php`: Historia, misión y visión.
    *   `catalogo.blade.php`: Galería de categorías y productos.
    *   `comercializacion.blade.php`: Información de envíos y pagos.
    *   `contacto.blade.php`: Formulario de contacto y mapa.
    *   `consultas.blade.php`: Formulario avanzado y FAQs.
    *   `terminos.blade.php`: Texto legal y condiciones de uso.

### 📂 Activos Públicos (`public/assets`)
*   **`css/`**: 
    *   `bootstrap.min.css`: Framework base.
    *   `styles.css`: Sistema de diseño personalizado (variables, tipografía, animaciones).
*   **`js/`**: `bootstrap.bundle.min.js` para componentes interactivos (modales, toggles).
*   **`img/`**: Imágenes generadas por IA optimizadas para la temática de santería.

---

## 4. Sistema de Diseño (Styles.css)

Se implementó un sistema de diseño basado en **Variables CSS** para facilitar el mantenimiento:

| Elemento | Valor / Estilo |
| :--- | :--- |
| **Color Primario** | Verde Bosque (`#1B5E20`) |
| **Color Secundario** | Dorado Viejo (`#C9A84C`) |
| **Tipografía Títulos** | *Playfair Display* (Serif, tradicional) |
| **Tipografía Cuerpo** | *Lato* (Sans-serif, legible) |
| **Animaciones** | Intersection Observer para fade-in al scrollear |

---

## 5. Mapa de Rutas (`routes/web.php`)

| Ruta | Vista | Descripción |
| :--- | :--- | :--- |
| `/` | `pages.inicio` | Landing page principal. |
| `/quienes-somos` | `pages.quienes-somos` | Identidad corporativa. |
| `/catalogo` | `pages.catalogo` | Exposición de productos. |
| `/comercializacion` | `pages.comercializacion` | Logística y finanzas. |
| `/contacto` | `pages.contacto` | Comunicación directa. |
| `/consultas` | `pages.consultas` | Soporte pre-venta. |
| `/terminos` | `pages.terminos` | Seguridad jurídica. |

---

## 6. Próximos Pasos (Fases Futuras)
1.  **Migraciones de DB:** Crear la tabla de productos para dinamizar el catálogo.
2.  **Controladores:** Mover la lógica de las rutas a `ProductController` y `ContactController`.
3.  **Validación de Formularios:** Implementar Request Validation de Laravel.

---
*Documento generado automáticamente como memoria técnica del proyecto.*
