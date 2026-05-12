# Starter Academy - Manual práctico de desarrollo del tema

## Sobre el tema

**Starter Academy** es un tema de WordPress diseñado para una academia online de cursos.
Incluye portada con hero, catálogo de cursos, testimonios, blog, buscador y formulario de newsletter.

Este manual recorre cada paso que hemos seguido para construirlo desde cero.

---

## Requisitos previos

Antes de empezar necesitas tener instalado:

- **WordPress** (5.9 o superior) funcionando en local. Puedes usar:
  - [XAMPP](https://www.apachefriends.org/) (Windows)
  - [MAMP](https://www.mamp.info/) (Mac)
  - [LocalWP](https://localwp.com/) (la opción más fácil)
- **Un editor de código**: VS Code, Sublime Text, Notepad++...
- **Git** instalado en tu equipo (opcional pero recomendado)
- Un navegador moderno (Chrome, Firefox, Edge)

---

## Estructura del tema

Así queda organizado el tema completo:

```
tema_personalizado/
├── assets/
│   ├── css/
│   │   └── custom.css          ← Todos los estilos
│   ├── js/
│   │   └── main.js             ← JavaScript del tema
│   └── img/                    ← Imágenes (vacía por ahora)
├── 404.php                     ← Página de error
├── archive.php                 ← Listado de categorías/tags
├── comments.php                ← Plantilla de comentarios
├── footer.php                  ← Pie de página
├── front-page.php              ← Portada principal
├── functions.php               ← Funciones del tema
├── header.php                  ← Cabecera
├── index.php                   ← Plantilla fallback
├── page.php                    ← Páginas estáticas
├── page-cursos.php             ← Plantilla de cursos
├── search.php                  ← Resultados de búsqueda
├── searchform.php              ← Formulario de búsqueda
├── sidebar.php                 ← Barra lateral
├── screenshot.png              ← Captura para el admin (1200x900)
├── style.css                   ← Cabecera del tema (obligatoria)
└── MANUAL.md                   ← Este archivo
```

---

## Paso a paso

### Paso 1: Estructura base

WordPress necesita **como mínimo** dos archivos para reconocer un tema:

1. **`style.css`** con la cabecera del tema (comentario especial que WordPress lee)
2. **`index.php`** como plantilla de fallback

El `style.css` contiene metadatos obligatorios dentro de un comentario:

```css
/*
Theme Name: Starter Academy
Theme URI: https://starter-academy.dev
Author: Equipo Dev
Description: Tema personalizado para academia online
Version: 1.0.0
Text Domain: starter-academy
*/
```

Campos importantes:
- **Theme Name**: el nombre que aparece en el administrador
- **Text Domain**: identificador único del tema (sin espacios, con guiones)
- **Version**: número de versión (sigue Semantic Versioning: MAJOR.MINOR.PATCH)

El `index.php` incluye el **Loop de WordPress**, que es el mecanismo que recorre las entradas:

```php
<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <!-- Aquí va el HTML de cada entrada -->
    <?php endwhile; ?>
<?php endif; ?>
```

> **Para los alumnos**: Cread una carpeta con estos dos archivos, copiadla dentro de `wp-content/themes/` y activad el tema desde el administrador. Veréis que funciona (aunque sin estilos).

---

### Paso 2: functions.php

Este archivo es el "cerebro" del tema. Registra todo lo necesario:

**Soporte de características:**
```php
add_theme_support( 'title-tag' );        // WP gestiona el <title>
add_theme_support( 'post-thumbnails' );   // Imágenes destacadas
add_theme_support( 'custom-logo' );       // Logo personalizable
add_theme_support( 'html5', [...] );      // HTML5 en formularios
```

**Menús de navegación:**
```php
register_nav_menus( array(
    'menu_principal' => 'Menú Principal',
    'menu_footer'    => 'Menú del Footer',
) );
```

**Cargar estilos y scripts (enqueue):**
```php
function starter_academy_scripts() {
    wp_enqueue_style( 'mi-estilo', get_stylesheet_uri() );
    wp_enqueue_script( 'mi-script', get_template_directory_uri() . '/assets/js/main.js' );
}
add_action( 'wp_enqueue_scripts', 'starter_academy_scripts' );
```

WordPress usa el sistema de **hooks** (ganchos): ejecuta funciones en momentos concretos.
- `add_action()` → ejecuta tu función cuando ocurre algo
- `add_filter()` → modifica un dato antes de mostrarlo

**Zonas de widgets:**
```php
register_sidebar( array(
    'name' => 'Barra Lateral',
    'id'   => 'sidebar-principal',
) );
```

> **Para los alumnos**: Añadid `functions.php` y recargad. Ya veréis las tipografías cargando y podréis crear menús desde Apariencia > Menús.

---

### Paso 3: header.php

El header se divide en tres zonas:

1. **Branding** (logo o nombre del sitio)
2. **Navegación** (el menú registrado en functions.php)
3. **Acciones** (botón CTA + hamburguesa móvil)

Funciones clave:
- `wp_head()` → imprime estilos, scripts y meta tags en el `<head>`
- `body_class()` → añade clases CSS útiles al `<body>`
- `wp_body_open()` → hook justo después de abrir `<body>`
- `wp_nav_menu()` → imprime el menú registrado
- `the_custom_logo()` → muestra el logo subido desde Personalizar

El menú se carga con:
```php
wp_nav_menu( array(
    'theme_location' => 'menu_principal',
    'menu_class'     => 'menu-lista',
    'container'      => false,
) );
```

> **Para los alumnos**: Cread `header.php`, id a Apariencia > Menús, cread un menú y asignadlo a "Menú Principal".

---

### Paso 4: footer.php

Incluye:
- 4 columnas con widgets dinámicos
- Iconos SVG de redes sociales
- Barra inferior con copyright
- Las funciones obligatorias `wp_footer()` y el cierre de `</body></html>`

`wp_footer()` es **obligatorio** justo antes de cerrar `</body>`. Sin él, muchos plugins no funcionan.

> **Para los alumnos**: Los widgets se configuran desde Apariencia > Widgets (o el Personalizador). Probad a añadir un widget de texto en "Footer - Columna 2".

---

### Paso 5: sidebar.php

Archivo corto pero importante. Solo muestra contenido si hay widgets asignados:

```php
if ( ! is_active_sidebar( 'sidebar-principal' ) ) {
    return; // No pinta nada si no hay widgets
}
```

Esto evita que aparezca una barra vacía.

---

### Paso 6: front-page.php (la portada)

Es la plantilla más elaborada. WordPress la usa automáticamente cuando:
- Vas a Ajustes > Lectura y pones "Tu portada muestra: una página estática"
- O directamente como home si no hay configuración especial

Secciones que incluye:

| Sección | Descripción |
|---------|-------------|
| **Hero** | Título grande, descripción, dos botones CTA y mini-estadísticas |
| **Cómo funciona** | 3 pasos con iconos numerados |
| **Cursos destacados** | Grid con los últimos 6 posts (o datos demo si no hay contenido) |
| **Estadísticas** | Contadores animados con JavaScript |
| **Testimonios** | 3 tarjetas con opiniones de alumnos |
| **Newsletter** | Formulario de suscripción con CTA |

Para los cursos destacados usamos una **WP_Query personalizada**:

```php
$cursos_query = new WP_Query( array(
    'posts_per_page' => 6,
    'post_status'    => 'publish',
) );
```

Y siempre llamamos a `wp_reset_postdata()` después para restaurar el loop original.

> **Para los alumnos**: La portada incluye datos "demo" si no hay entradas. Cread algunas entradas con imagen destacada para ver cómo se rellenan las cards automáticamente.

---

### Paso 7: page.php, single.php y comments.php

Tres plantillas para mostrar contenido individual:

- **page.php**: páginas estáticas (Quiénes somos, Contacto...)
- **single.php**: entradas de blog individuales
- **comments.php**: sección de comentarios (se incluye desde single.php)

`single.php` tiene extras como:
- Tiempo estimado de lectura (calculado en functions.php)
- Navegación anterior/siguiente entre posts
- Tags con enlaces

---

### Paso 8: archive.php, search.php y searchform.php

- **archive.php**: listado de entradas por categoría, tag, fecha o autor
- **search.php**: resultados cuando alguien busca algo
- **searchform.php**: formulario de búsqueda personalizado con icono SVG

WordPress elige automáticamente la plantilla correcta según la URL:
- `/category/diseno/` → archive.php
- `/?s=javascript` → search.php

---

### Paso 9: page-cursos.php (plantilla personalizada)

Este archivo usa **Template Name** para aparecer como opción en el editor de páginas:

```php
<?php
/**
 * Template Name: Página de Cursos
 */
```

Para usarla:
1. Cread una página nueva llamada "Cursos"
2. En el panel derecho, buscad "Plantilla" o "Atributos de página"
3. Seleccionad "Página de Cursos"
4. Publicad

Incluye filtros por categoría con JavaScript (sin recargar la página).

---

### Paso 10: 404.php

Página de error amigable con:
- Icono SVG simpático
- Número 404 con degradado
- Botones para volver al inicio o ver cursos
- Formulario de búsqueda

WordPress la muestra automáticamente cuando alguien visita una URL que no existe.

---

### Paso 11: Estilos CSS (assets/css/custom.css)

El archivo más largo del tema. Está organizado en 24 secciones con índice al inicio.

Puntos destacados del diseño:

**Variables CSS**: toda la paleta, tipografía y espaciado se controla desde `:root`

```css
:root {
    --color-primario: #4F46E5;
    --fuente-titulo: 'Poppins', sans-serif;
    --radio-md: 10px;
}
```

Para cambiar los colores del tema entero, solo modificáis las variables.

**Responsive**: el diseño se adapta a tres breakpoints:
- Móvil (< 768px): una columna, menú hamburguesa
- Tablet (769px - 1024px): dos columnas
- Desktop (> 1024px): diseño completo

**Animaciones**: las tarjetas aparecen con un efecto escalonado usando `@keyframes` y `animation-delay`.

---

### Paso 12: JavaScript (assets/js/main.js)

Funcionalidades implementadas en vanilla JS (sin librerías externas):

1. **Menú hamburguesa**: abre/cierra el menú en móvil
2. **Sombra del header**: aparece al hacer scroll
3. **Contadores animados**: los números de la sección de estadísticas se animan cuando son visibles (usa IntersectionObserver)
4. **Filtros de cursos**: en la página de cursos, filtra por categoría sin recargar
5. **Smooth scroll**: desplazamiento suave para enlaces internos (#)

---

## Personalización rápida

### Cambiar colores

Editad las variables CSS en `assets/css/custom.css`:

```css
:root {
    --color-primario: #tu-color;
    --color-secundario: #tu-otro-color;
    --color-acento: #color-acento;
}
```

### Cambiar tipografías

1. Id a [Google Fonts](https://fonts.google.com/) y elegid las que os gusten
2. Cambiad la URL en `functions.php` (en la función `starter_academy_scripts`)
3. Actualizad las variables `--fuente-titulo` y `--fuente-cuerpo` en el CSS

### Añadir nuevas secciones a la portada

Editad `front-page.php` y añadid una nueva `<section>` siguiendo el patrón:

```php
<section class="seccion seccion--mi-nueva-seccion">
    <div class="container">
        <div class="seccion-header">
            <h2 class="seccion-titulo">Mi nueva sección</h2>
        </div>
        <!-- Tu contenido aquí -->
    </div>
</section>
```

---

## Cómo exportar el tema en ZIP para subirlo a WordPress

### Opción A: Desde el explorador de archivos

1. Navega hasta la carpeta donde está el tema (`tema_personalizado`)
2. Selecciona **todos los archivos y carpetas** del tema (NO la carpeta contenedora)
3. Clic derecho > "Comprimir en archivo ZIP" (o "Enviar a > Carpeta comprimida")
4. Renombra el ZIP como `starter-academy.zip`

### Opción B: Desde la terminal (Git Bash, PowerShell o CMD)

**En PowerShell (Windows):**
```powershell
Compress-Archive -Path "C:\ruta\al\tema_personalizado\*" -DestinationPath "C:\ruta\starter-academy.zip"
```

**En Linux/Mac:**
```bash
cd /ruta/al/tema_personalizado
zip -r ../starter-academy.zip . -x ".*" -x "__MACOSX"
```

**Con Git (si usáis el repositorio):**
```bash
git archive --format=zip --output=../starter-academy.zip HEAD
```

### Opción C: Subir el tema a WordPress

1. Entra en tu WordPress > **Apariencia > Temas**
2. Pulsa **"Añadir nuevo"** > **"Subir tema"**
3. Selecciona el archivo `starter-academy.zip`
4. Pulsa **"Instalar ahora"**
5. Una vez instalado, pulsa **"Activar"**

> **Importante**: El ZIP debe contener los archivos directamente, NO una carpeta dentro de otra carpeta. Es decir, al abrir el ZIP deben verse `style.css`, `index.php`, etc. directamente.

### Verificar que funciona

Después de activar el tema:

1. Ve a **Apariencia > Menús** y crea el menú principal
2. Ve a **Apariencia > Widgets** y configura el sidebar y footer
3. Ve a **Apariencia > Personalizar** para subir el logo
4. Crea una página llamada "Cursos" y asígnale la plantilla "Página de Cursos"
5. Ve a **Ajustes > Lectura** y pon la portada como página estática si quieres

---

## Jerarquía de plantillas de WordPress

WordPress elige la plantilla a usar siguiendo esta prioridad (de más específica a más genérica):

```
Portada       → front-page.php → home.php → index.php
Entrada       → single-{tipo}.php → single.php → singular.php → index.php
Página        → page-{slug}.php → page-{id}.php → page.php → singular.php → index.php
Categoría     → category-{slug}.php → category-{id}.php → category.php → archive.php → index.php
Búsqueda      → search.php → index.php
Error 404     → 404.php → index.php
```

Por eso `index.php` es obligatorio: es el último recurso para todo.

---

## Créditos

- Tipografías: [Google Fonts](https://fonts.google.com/) (Poppins + Inter)
- Iconos: SVG inline (sin dependencias externas)
- Desarrollado como proyecto formativo

---

## Licencia

GPL v2 o posterior (compatible con WordPress).
