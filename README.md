# 😎 Repositorio de Desarrollo Web

## 👥 Integrantes del Equipo

|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/1b84f728-b79c-40ba-92d8-55dbfeeaa937" />|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/76d3b2ca-1b67-4557-89ad-94701ce84e78" />|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/07cb1a38-b1a6-4ed6-b6ad-df0231e11ff3" />|<img width="200" height="250" alt="image" src="https://github.com/user-attachments/assets/a4716f4d-24de-4c6a-aa53-4e2b98eb0cbe" />|
| :---: | :---: | :---: | :---: |
| **José Luis<br>Basulto Cámara** | **Fabrizzio Sebastian<br>España Chi**| **José Alberto<br>Osorno Herrera**| **François Bilal<br>Pageau Santos**|

---

# JaguarZon UADY

Plataforma web de comercio estudiantil para la comunidad de la UADY, desarrollada con **HTML, CSS, JavaScript, PHP 8.2 y MySQL/MariaDB**. Permite publicar artículos (precio fijo o subasta), filtrar el catálogo, gestionar pedidos, favoritos, reseñas, mensajería interna, carga/descarga de imágenes y exportación en XML.

## Requisitos

- XAMPP con Apache, PHP 8.2+ (extensiones `pdo_mysql`, `fileinfo`, `dom`, `mbstring`) y MySQL/MariaDB.

## Instalación y ejecución (XAMPP)

1. Descomprimir o copiar la carpeta del proyecto dentro de `htdocs` (por ejemplo, `C:\xampp\htdocs\JaguarZon` en Windows o `/opt/lampp/htdocs/JaguarZon` en Ubuntu).
2. Iniciar **Apache** y **MySQL** en XAMPP.
3. Importar `sql/schema.sql` desde phpMyAdmin (`http://localhost/phpmyadmin`) o por consola. Este script crea la base de datos `jaguarzon`, sus tablas, vista, procedimiento almacenado, triggers y datos de prueba.
4. *(Opcional)* Si tu MySQL no usa los valores por defecto (`127.0.0.1:3306`, usuario `root`, sin contraseña), copia `config/local.example.php` como `config/local.php` y ajusta tus credenciales.
5. *(Solo Linux)* Asegurar permisos de escritura para el servidor web en las carpetas `uploads/` y `logs/`.
6. Abrir en el navegador `http://localhost/JaguarZon/`.

## Cuentas de prueba

Contraseña de todas: `demo1234`

| Correo | Publicación inicial |
|---|---|
| a21000001@alumnos.uady.mx | Cálculo de una Variable - James Stewart (precio fijo) |
| a21000002@alumnos.uady.mx | Kit Arduino Uno R3 + Protoboard y Sensores (subasta) |
| a21000003@alumnos.uady.mx | Bata de Laboratorio 100% Algodón Talla M (precio fijo) |

También se pueden registrar cuentas nuevas con correos `@alumnos.uady.mx` o `@correo.uady.mx`.

## Estructura del proyecto

- `index.php` — Portada del sitio.
- `views/` — Vistas de la aplicación (login, registro, catálogo, detalle, publicar, mis ventas, favoritos, mensajes y perfil).
- `api/` — Endpoints PHP que responden en JSON y descargas de archivos/XML.
- `controllers/` y `models/` — Lógica de negocio y consultas PDO a MySQL.
- `config/` — Conexión a base de datos, sesiones, CSRF, validación y subida de archivos.
- `assets/` — Hojas de estilo (incluido `print.css`), scripts JS e imágenes base.
- `sql/schema.sql` — Esquema completo de la base de datos y datos iniciales.
- `uploads/` y `logs/` — Carpeta de fotografías subidas y registro de errores PHP.