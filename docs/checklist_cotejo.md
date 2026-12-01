
# Checklist de Cotejo — JaguarZon UADY

| ID | Criterio de rúbrica | Prueba a ejecutar | Resultado esperado | Estado |
|----|---------------------|-------------------|--------------------|--------|
| P-01 | 1. Sesiones (2 pts) | Entrar directo a `views/productos.php` sin sesión | Redirige a `views/login.php` desde `guard_vista.php` | Aprobada |
| P-02 | 1. Sesiones (2 pts) | Registrar cuenta `@alumnos.uady.mx` e iniciar sesión | Alta en MySQL con bcrypt y acceso al catálogo | Aprobada |
| P-03 | 1. Sesiones (2 pts) | Cerrar sesión en `views/perfil.php` y usar botón Atrás | Destruye `JZSESSID` y no vuelve a mostrar datos | Aprobada |
| P-04 | 2. Seguridad (2 pts) | Enviar POST a `api/favoritos/toggle.php` sin `X-CSRF-Token` | Respuesta JSON HTTP 403 | Aprobada |
| P-05 | 2. Seguridad (2 pts) | Enviar `<script>alert(1)</script>` en título y mensaje | Saneado en backend y renderizado como texto plano | Aprobada |
| P-06 | 2. Seguridad (2 pts) | Abrir `config/database.php`, `logs/` y `sql/schema.sql` por URL | Apache responde 403 Forbidden (`.htaccess`) | Aprobada |
| P-07 | 3. Catálogo CRUD + FK (4 pts) | Crear, buscar/filtrar por campus/categoría/precio, editar y eliminar | Persiste en MySQL con FK a `categorias` y `campus` | Aprobada |
| P-08 | 3. Subastas | Pujar en producto `102` con otra cuenta y recargar | Sube puja actual y muestra el nombre real del postor | Aprobada |
| P-09 | 4. Vista SQL (1 pt) | Consultar `vw_catalogo_productos` y cargar catálogo | Datos consolidados con categoría, campus y reputación | Aprobada |
| P-10 | 4. Stored Procedure (1 pt) | Comprar 1 unidad de producto fijo (`103`) | `sp_registrar_pedido` descuenta stock y crea pedido | Aprobada |
| P-11 | 4. Triggers (1 pt) | Cancelar pedido pendiente y revisar `bitacora_productos` | `trg_pedidos_au_cancelacion` devuelve stock; bitácora registra cambios | Aprobada |
| P-12 | 5. Cookies (2 pts) | Login con «Mantener sesión activa», cerrar sesión y volver a login | Cookie HttpOnly `jz_correo` precarga el correo | Aprobada |
| P-13 | 5. localStorage (2 pts) | Filtrar catálogo, recargar y pulsar Limpiar | `PreferenciasCatalogoStorage` conserva y limpia filtros | Aprobada |
| P-14 | 6. Subir archivos (2 pts) | Subir 2 fotos a producto y 1 avatar en perfil | Guardados en `uploads/productos/` y `uploads/avatares/` | Aprobada |
| P-15 | 6. Subir archivos (seguridad) | Intentar subir `.php`/`.txt` renombrado a `.jpg`, o foto > 2 MB | Rechazado con HTTP 400 (`finfo` + `getimagesize`) | Aprobada |
| P-16 | 6. Descargar archivos (2 pts) | Pulsar «Descargar fotografía» en `detalle-producto.php` | Descarga real (`Content-Disposition: attachment`) | Aprobada |
| P-17 | 7 y 8. AJAX+JSON y Código (3 pts) | Revisar Network en todas las vistas y carpeta `logs/` | JSON `{ok, mensaje, datos}`, cero 404/500 (incluido `/favicon.ico`) y `logs/` vacío | Aprobada |
| P-18 | 9. JS validación y DOM (2 pts) | Enviar formularios vacíos/inválidos en registro, publicar y reseña | Validación en cliente y contenido dinámico por DOM | Aprobada |
| P-19 | 10. Media-query-print (2 pts) | Pulsar «Imprimir» (`Ctrl+P`) en catálogo, detalle, ventas, perfil e inicio | Vista limpia para papel sin menús, filtros ni botones | Aprobada |
| P-20 | Extra 1: Drag & Drop (+2 pts) | Arrastrar imágenes a `#zona-drop-fotos` y `#zona-drop-avatar` | Vista previa inmediata y carga real al guardar | Aprobada |
| P-21 | Extra 2: XML (+2 pts) | Descargar catálogo XML y comprobante XML de pedido | XML bien formado; tercero recibe HTTP 403 en pedido ajeno | Aprobada |
| P-22 | Entrega ZIP | Descomprimir `BasultoEspanaOsornoPageau.ZIP` en carpeta limpia y probar | Funciona al primer intento sin `local.php` ni `php-error.log` | Pendiente |

## Observaciones

- Las pruebas que modifican datos deben ejecutarse preferentemente con cuentas de demostración.
- Para las pruebas de pedidos y subastas se recomienda utilizar dos cuentas distintas, una como comprador y otra como vendedor.
- El archivo `sql/schema.sql` elimina y recrea las tablas y los datos de demostración. No debe ejecutarse sobre una base de datos con información que se desee conservar.
- Las pruebas de impresión se realizan con `Ctrl + P` o desde el menú del navegador.
- Las pruebas de subida de archivos deben comprobar tanto la validación del navegador como la validación del servidor.