# Configuración de Límites de Archivos - Sistema de Garantías y Devoluciones

## ⚠️ Importante: Configuración del Servidor

Para permitir archivos de hasta **25MB**, debes asegurarte de que tu servidor PHP y WordPress estén configurados correctamente.

## Configuración Requerida en PHP

Edita tu archivo `php.ini` (o `.user.ini` en algunos hostings) y asegúrate de que estos valores sean al menos:

```ini
upload_max_filesize = 25M
post_max_size = 130M
max_execution_time = 300
max_input_time = 300
memory_limit = 256M
```

### Explicación de los valores:

- **upload_max_filesize**: Tamaño máximo por archivo individual (25MB)
- **post_max_size**: Tamaño total de la petición POST (debe ser mayor que 5 archivos × 25MB = 125MB, por eso 130MB)
- **max_execution_time**: Tiempo máximo de ejecución del script (5 minutos para uploads lentos)
- **max_input_time**: Tiempo máximo para recibir datos (5 minutos)
- **memory_limit**: Memoria disponible para PHP (256MB para procesar archivos grandes)

## Verificación de la Configuración

### Opción 1: Desde WordPress Admin
1. Ve a **Medios > Añadir nuevo**
2. Verás el límite máximo de subida actual debajo del botón de seleccionar archivos

### Opción 2: Crear archivo de prueba
Crea un archivo `phpinfo.php` en tu directorio raíz con:

```php
<?php phpinfo(); ?>
```

Luego accede a `tudominio.com/phpinfo.php` y busca los valores mencionados arriba.
**¡IMPORTANTE: Elimina este archivo después de verificar por seguridad!**

## Configuración en Hosting Compartido

Si estás en un hosting compartido y no puedes editar `php.ini`, intenta agregar estas líneas a tu archivo `.htaccess`:

```apache
php_value upload_max_filesize 25M
php_value post_max_size 130M
php_value max_execution_time 300
php_value max_input_time 300
php_value memory_limit 256M
```

## Configuración de WordPress (Opcional)

También puedes agregar esto a tu `wp-config.php` (antes de "That's all, stop editing!"):

```php
@ini_set('upload_max_size', '25M');
@ini_set('post_max_size', '130M');
@ini_set('max_execution_time', '300');
@ini_set('memory_limit', '256M');
```

## Nuevo Sistema de Archivos Implementado

✅ **Límite por archivo**: 25MB (aumentado desde 5MB)
✅ **Cantidad máxima**: 5 archivos
✅ **Vista previa mejorada**: Lista de archivos con iconos según tipo
✅ **Gestión individual**: Botón para eliminar cada archivo antes de enviar
✅ **Agregar más archivos**: Posibilidad de agregar archivos sin perder los anteriores
✅ **Validación de duplicados**: No permite subir el mismo archivo dos veces
✅ **Contador visual**: Muestra "X de 5 archivos" en tiempo real

## Tipos de Archivos Permitidos

- **Imágenes**: jpg, jpeg, png, gif, bmp, webp, svg
- **Videos**: mp4, mov, avi, wmv, flv, webm, mpg, mpeg
- **Documentos**: pdf, doc, docx

## Soporte

Si después de realizar estas configuraciones sigues teniendo problemas con archivos grandes:

1. Contacta a tu proveedor de hosting
2. Solicita que aumenten los límites de PHP
3. Verifica los logs de error de PHP para más detalles

---
**Última actualización**: Noviembre 2025
