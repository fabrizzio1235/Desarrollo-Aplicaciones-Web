# API REST — JaguarZon UADY

Documentación de los endpoints del backend de JaguarZon UADY, desarrollado con PHP y MySQL.

## 1. Convenciones generales

- Todas las rutas parten de `api/`.
- Las respuestas de operaciones JSON utilizan el formato estándar de `Http`.
- Las peticiones autenticadas utilizan la sesión PHP.
- Las operaciones que modifican información requieren el encabezado `X-CSRF-Token`.
- Las peticiones con datos JSON deben enviarlos con `Content-Type: application/json`.
- Las subidas de archivos utilizan `multipart/form-data`.
- Las operaciones de consulta utilizan normalmente el método `GET`.

### Respuesta exitosa

```json
{
  "ok": true,
  "mensaje": "Operación realizada correctamente.",
  "datos": {}
}
```

### Respuesta de error

```json
{
  "ok": false,
  "mensaje": "Descripción del error.",
  "errores": {}
}
```

Los códigos HTTP dependen del resultado de cada operación. Entre los utilizados se encuentran `200` (correcto), `201` (recurso creado), `400` (datos inválidos), `401` (no autenticado), `403` (acceso denegado o CSRF inválido), `404` (recurso inexistente), `409` (conflicto) y `500` (error interno).

## 2. Autenticación — 4 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| POST | `auth/registro.php` | No | Sí | Registra una cuenta institucional. |
| POST | `auth/login.php` | No | Sí | Inicia sesión y devuelve los datos públicos del usuario y el token CSRF. |
| POST | `auth/logout.php` | Sí | Sí | Cierra la sesión. |
| GET | `auth/sesion.php` | No | No | Consulta el estado de autenticación, usuario, token CSRF y correo recordado. |

### Datos principales

**Registro (`auth/registro.php`)**

- `nombre`: nombre completo, mínimo 3 caracteres.
- `correo`: correo institucional UADY válido.
- `campus`: clave de un campus válido.
- `contrasena`: entre 8 y 72 caracteres.
- `contrasena_confirmacion`: debe coincidir con la contraseña.
- `terminos`: aceptación de los términos, valor booleano `true`.

**Inicio de sesión (`auth/login.php`)**

- `correo`: correo institucional.
- `contrasena`: contraseña.
- `recordar`: valor booleano para recordar el correo durante 30 días.

## 3. Productos — 8 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| GET | `productos/catalogos.php` | Sí | No | Obtiene los catálogos de categorías y campus. |
| GET | `productos/listar.php` | Sí | No | Consulta publicaciones y aplica filtros. |
| GET | `productos/detalle.php` | Sí | No | Consulta el detalle de una publicación. |
| POST | `productos/crear.php` | Sí | Sí | Crea una publicación. |
| PUT / POST | `productos/actualizar.php` | Sí | Sí | Actualiza una publicación propia. |
| DELETE / POST | `productos/eliminar.php` | Sí | Sí | Elimina una publicación propia cuando las reglas lo permiten. |
| POST | `productos/pujar.php` | Sí | Sí | Registra una puja en una subasta. |
| POST | `productos/subir-imagenes.php` | Sí | Sí | Sube y reemplaza la galería de fotografías. |

### Parámetros de consulta

**Listar (`productos/listar.php`)**

- `q`: texto de búsqueda, máximo 90 caracteres.
- `campus`: una o varias claves de campus.
- `categoria`: clave de categoría; por defecto `todas`.
- `modalidad`: una o varias modalidades.
- `precio_min`: precio mínimo.
- `precio_max`: precio máximo.
- `orden`: orden de resultados; por defecto `recientes`.
- `mias=1`: limita la consulta a las publicaciones del usuario autenticado.

Los parámetros `campus` y `modalidad` pueden enviarse como arreglos o como valores separados por comas.

**Detalle (`productos/detalle.php`)**

- `id`: identificador de la publicación.

### Datos principales de escritura

**Crear (`productos/crear.php`)**

- `titulo`: entre 3 y 90 caracteres.
- `descripcion`: entre 5 y 2000 caracteres.
- `categoria`: clave de una categoría académica válida.
- `modalidad`: `fijo` o `subasta`.
- `precio`: mayor que cero y hasta $999,999.99 MXN.
- `stock`: entre 1 y 50 unidades para modalidad fija.
- `cierreSubasta`: fecha futura, obligatoria al crear una subasta.
- `campus`: arreglo con al menos un campus válido.
- `puntoFisico`: punto de entrega sugerido.
- `horarios`: horarios disponibles para la entrega.

**Actualizar (`productos/actualizar.php`)**

- `id`: identificador de la publicación.
- Recibe los campos de publicación que se desean actualizar.
- Solo el vendedor propietario puede modificarla.

**Eliminar (`productos/eliminar.php`)**

- `id`: identificador de la publicación.

**Pujar (`productos/pujar.php`)**

- `producto_id`: identificador del producto.
- `monto`: importe de la puja, mayor que cero.

**Subir imágenes (`productos/subir-imagenes.php`)**

- `producto_id`: identificador de la publicación.
- `fotos[]`: archivos de imagen enviados mediante `multipart/form-data`.
- Admite de 1 a 4 imágenes, con un máximo de 2 MB por imagen.
- Solo el vendedor propietario puede reemplazar la galería.

## 4. Pedidos — 3 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| POST | `pedidos/crear.php` | Sí | Sí | Registra una solicitud de compra. |
| GET | `pedidos/listar.php` | Sí | No | Consulta los pedidos como comprador o vendedor. |
| PUT / POST | `pedidos/estado.php` | Sí | Sí | Cambia el estado de un pedido. |

### Parámetros principales

**Crear (`pedidos/crear.php`)**

- `producto_id`: identificador del producto.
- `cantidad`: unidades solicitadas; por defecto 1.
- `punto_entrega`: punto acordado; por defecto `Por acordar`.
- `horario_entrega`: horario acordado; por defecto `Por acordar`.

**Listar (`pedidos/listar.php`)**

- `rol`: `comprador` o `vendedor`; por defecto `comprador`.

**Cambiar estado (`pedidos/estado.php`)**

- `idPedido`: identificador del pedido.
- `estado`: `completado` o `cancelado`.

## 5. Favoritos — 2 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| GET | `favoritos/listar.php` | Sí | No | Lista los productos favoritos del usuario. |
| POST | `favoritos/toggle.php` | Sí | Sí | Agrega o elimina un producto de favoritos. |

**Alternar favorito (`favoritos/toggle.php`)**

- `producto_id`: identificador de la publicación.

## 6. Perfil — 4 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| GET | `perfil/obtener.php` | Sí | No | Consulta el perfil completo. |
| PUT / POST | `perfil/actualizar.php` | Sí | Sí | Actualiza la información del perfil. |
| POST | `perfil/resenar.php` | Sí | Sí | Registra una reseña de un pedido. |
| POST | `perfil/subir-foto.php` | Sí | Sí | Actualiza la fotografía de perfil. |

### Parámetros principales

**Obtener (`perfil/obtener.php`)**

- `id`: identificador de usuario opcional. Si se omite, se consulta el perfil del usuario autenticado.

**Actualizar (`perfil/actualizar.php`)**

- `nombre`: nombre completo, mínimo 3 caracteres.
- `campus`: clave de un campus UADY válido.
- `facultad`: facultad del usuario.
- `descripcion`: descripción personal.
- `puntosFrecuentes`: puntos frecuentes de encuentro.
- `horariosHabituales`: horarios habituales.

**Reseñar (`perfil/resenar.php`)**

- `pedido_id`: identificador del pedido.
- `estrellas`: calificación de 1 a 5; también se acepta `calificacion`.
- `comentario`: obligatorio, máximo 500 caracteres.

**Subir fotografía (`perfil/subir-foto.php`)**

- `foto`: archivo enviado mediante `multipart/form-data`.
- Formatos admitidos: JPG, PNG y WEBP.
- Tamaño máximo: 1 MB.

## 7. Mensajes — 7 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| GET | `mensajes/conversaciones.php` | Sí | No | Lista las conversaciones del usuario. |
| POST | `mensajes/abrir-producto.php` | Sí | Sí | Abre o recupera una conversación desde un producto. |
| POST | `mensajes/abrir-pedido.php` | Sí | Sí | Abre o recupera una conversación desde un pedido. |
| GET | `mensajes/mensajes.php` | Sí | No | Consulta los mensajes de una conversación. |
| POST | `mensajes/enviar.php` | Sí | Sí | Envía un mensaje. |
| POST | `mensajes/leidos.php` | Sí | Sí | Marca como leídos los mensajes recibidos. |
| GET | `mensajes/no-leidos.php` | Sí | No | Cuenta los mensajes no leídos. |

### Parámetros principales

- `producto_id`: identificador del producto para abrir una conversación.
- `pedido_id`: identificador del pedido para abrir una conversación.
- `conversacion_id`: identificador de la conversación para consultar mensajes o marcar como leídos.
- `texto`: contenido del mensaje, entre 1 y 500 caracteres.

## 8. Archivos y XML — 3 endpoints

| Método | Endpoint | Autenticación | X-CSRF-Token | Descripción |
|---|---|---|---|---|
| GET | `archivos/descargar-imagen.php` | Sí | No | Descarga una fotografía de producto. |
| GET | `archivos/comprobante-xml.php` | Sí | No | Descarga el comprobante XML de un pedido. |
| GET | `archivos/exportar-catalogo-xml.php` | Sí | No | Exporta el catálogo activo o las publicaciones propias. |

### Parámetros principales

**Descargar fotografía (`archivos/descargar-imagen.php`)**

- `id`: identificador de la imagen.

**Comprobante XML (`archivos/comprobante-xml.php`)**

- `id`: identificador del pedido.
- Solo el comprador o vendedor participante puede descargar el comprobante.

**Exportar catálogo (`archivos/exportar-catalogo-xml.php`)**

- `mias=1`: exporta únicamente las publicaciones del usuario autenticado.
- Sin ese parámetro, exporta el catálogo activo.

Las descargas XML se envían como archivos adjuntos con codificación UTF-8. El comprobante contiene información del pedido, producto y participantes. La exportación del catálogo incluye identificador, título, categoría, modalidad, precio, stock, estado, entrega, vendedor y fecha de publicación.

## 9. Seguridad

- Las rutas API cargan la configuración común mediante `api/_api.php`.
- Las rutas protegidas requieren una sesión autenticada.
- Las operaciones que modifican información validan el token CSRF mediante el encabezado `X-CSRF-Token`.
- Los datos recibidos se validan y sanéan mediante las utilidades del backend.
- Las fotografías se validan por tipo MIME y contenido antes de guardarse.
- Las descargas comprueban que el archivo exista y pertenezca a una ruta permitida.
- Los comprobantes XML verifican que el usuario sea participante del pedido.