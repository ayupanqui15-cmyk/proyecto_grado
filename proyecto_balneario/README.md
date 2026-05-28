# Plantilla de Dashboard Material Design - Corregida

Esta plantilla ha sido corregida para eliminar errores de rutas y mejorar la funcionalidad.

## ✅ Errores Corregidos

1. **Rutas de assets incorrectas**: Se corrigieron todas las rutas `../../../assets/` por `assets/`
2. **Enlaces rotos**: Se reemplazaron enlaces externos por `#` para evitar errores 404
3. **Estructura del dashboard**: Se simplificó y optimizó el contenido del dashboard
4. **CSS personalizado**: Se agregaron estilos para mejorar la apariencia
5. **Responsive design**: Se mejoró la adaptabilidad a dispositivos móviles

## 🚀 Cómo Usar

### Estructura de Archivos
```
proyecto_grado/
├── assets/                 # Recursos estáticos (CSS, JS, imágenes)
├── controller/            # Controladores PHP
├── model/                # Modelos de datos
├── view/                 # Vistas y plantillas
│   ├── header.php        # Header de la plantilla
│   ├── footer.php        # Footer de la plantilla
│   ├── dashboard.php     # Contenido del dashboard
│   └── style.css         # Estilos personalizados
├── index.php             # Archivo principal
├── example_dashboard.php  # Ejemplo de uso
└── README.md             # Este archivo
```

### Crear una Nueva Página

1. **Incluir el header**:
```php
<?php include_once 'view/header.php'; ?>
```

2. **Escribir el contenido** usando las clases de Material Design:
```html
<div class="mdc-layout-grid">
  <div class="mdc-layout-grid__inner">
    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
      <div class="mdc-card">
        <div class="mdc-card__primary">
          <h2 class="mdc-card__title">Mi Título</h2>
        </div>
        <div class="mdc-card__supporting-text">
          <p>Mi contenido aquí...</p>
        </div>
      </div>
    </div>
  </div>
</div>
```

3. **Incluir el footer**:
```php
<?php include_once 'view/footer.php'; ?>
```

## 🎨 Componentes Disponibles

### Tarjetas (Cards)
```html
<div class="mdc-card">
  <div class="mdc-card__primary">
    <h2 class="mdc-card__title">Título</h2>
    <h3 class="mdc-card__subtitle">Subtítulo</h3>
  </div>
  <div class="mdc-card__supporting-text">
    <p>Contenido...</p>
  </div>
</div>
```

### Botones
```html
<button class="mdc-button mdc-button--raised">
  <span class="mdc-button__label">Texto del Botón</span>
</button>
```

### Iconos
```html
<i class="mdi mdi-home"></i>
<i class="mdi mdi-account"></i>
<i class="mdi mdi-settings"></i>
```

### Grid System
```html
<div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-6-desktop">
  <!-- Contenido de 6 columnas en desktop -->
</div>
```

## 📱 Responsive Design

La plantilla incluye clases responsive:
- `mdc-layout-grid__cell--span-12` - Ocupa 12 columnas (ancho completo)
- `mdc-layout-grid__cell--span-6-desktop` - 6 columnas en desktop
- `mdc-layout-grid__cell--span-4-desktop` - 4 columnas en desktop
- `mdc-layout-grid__cell--span-3-desktop` - 3 columnas en desktop

## 🎯 Ejemplo de Uso

Revisa el archivo `example_dashboard.php` para ver un ejemplo completo de cómo usar la plantilla.

## 🔧 Personalización

### Cambiar Colores
Edita `view/style.css` para personalizar colores, fuentes y estilos.

### Agregar Nuevos Componentes
Usa las clases de Material Design Components (MDC) para crear nuevos componentes.

### Modificar el Sidebar
Edita `view/header.php` para cambiar el menú de navegación.

## 📋 Requisitos

- PHP 7.0 o superior
- Servidor web (Apache, Nginx, XAMPP, etc.)
- Navegador moderno con soporte para CSS Grid y Flexbox

## 🚨 Solución de Problemas

### Los assets no se cargan
- Verifica que la carpeta `assets/` esté en la raíz del proyecto
- Asegúrate de que las rutas en `header.php` y `footer.php` sean correctas

### El dashboard no se ve bien
- Verifica que todos los archivos CSS y JS se estén cargando
- Revisa la consola del navegador para errores JavaScript

### Problemas de responsive
- Verifica que las clases de grid estén correctamente aplicadas
- Usa las herramientas de desarrollador del navegador para probar diferentes tamaños

## 📞 Soporte

Si encuentras algún problema o tienes preguntas sobre la plantilla, revisa:
1. La consola del navegador para errores JavaScript
2. Los logs del servidor para errores PHP
3. Las rutas de los archivos y carpetas

---

**Nota**: Esta plantilla está basada en Material Design Components y ha sido optimizada para uso en proyectos PHP con estructura MVC.


