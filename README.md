# Zhantall · tema de WordPress

Tema de bloques a medida para [zhantall.com](https://zhantall.com), una tienda online de joyería de fantasía lista para regalar: cajas con joya, osito de peluche, vela, flores tejidas y tarjeta, con entrega local en Charlotte, NC.

## Qué incluye

- **Portada completa** armada con patrones: portada a pantalla completa, manifiesto con cifras, selector de sets destacados, tarjetas por ocasión, "qué trae tu caja", cómo funciona en tres pasos, productos destacados y cierre.
- **Menú flotante tipo píldora** con efecto de vidrio, cuenta de cliente y mini carrito de WooCommerce.
- **Selector de sets interactivo**: al pasar o tocar el nombre de un set cambian la foto, la ficha y el precio.
- **Plantillas de WooCommerce** para catálogo, carrito, checkout y confirmación del pedido.
- **Aparición suave al hacer scroll**, que respeta la preferencia de movimiento reducido.
- **Pie oscuro** con redes, contacto y formulario de suscripción al boletín.
- Diseño adaptado al celular (tarjetas deslizables, ajustes del checkout).

## Tecnología

- WordPress 6.7+ con editor de bloques (Full Site Editing): `theme.json`, plantillas, partes y patrones en PHP.
- WooCommerce (bloques de colección de productos, carrito y checkout).
- Tema hijo de **Hostinger AI Theme**; `functions.php` corrige las rutas del tema padre para que funcione como hijo.
- CSS propio y JavaScript sin dependencias (`assets/js/zhantall.js`).
- Tipografías Inter Tight y DM Mono servidas desde el propio tema.

## Estructura

```
style.css           Estilos del tema y cabecera del tema hijo
functions.php       Rutas del tema padre, carga de estilos y scripts
theme.json          Paleta, tipografías y estilos globales
parts/              Encabezado y pie
templates/          Portada, páginas, entradas y plantillas de WooCommerce
patterns/           Secciones de la portada
assets/js/          Interacciones (selector de sets y scroll)
```

## Instalación

1. Instalar y activar el tema padre Hostinger AI Theme y WooCommerce.
2. Copiar esta carpeta en `wp-content/themes/zhantall`.
3. Activar el tema Zhantall desde Apariencia → Temas.

Las fotos (`assets/images`) y las fuentes (`assets/fonts`) no están en este repositorio; se pueden ver en el sitio en vivo. Algunas imágenes de los patrones se toman de la biblioteca de medios del sitio.

## Autoría

Diseño y desarrollo: Nathaly Cisneros.
La marca, los textos, los productos y las fotos son de Zhantall.
