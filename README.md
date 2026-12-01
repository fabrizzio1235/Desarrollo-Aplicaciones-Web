# 😎 Repositorio de Desarrollo Web

## 👥 Integrantes del Equipo

|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/1b84f728-b79c-40ba-92d8-55dbfeeaa937" />|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/76d3b2ca-1b67-4557-89ad-94701ce84e78" />|<img width="200" height="280" alt="image" src="https://github.com/user-attachments/assets/07cb1a38-b1a6-4ed6-b6ad-df0231e11ff3" />|<img width="200" height="250" alt="image" src="https://github.com/user-attachments/assets/a4716f4d-24de-4c6a-aa53-4e2b98eb0cbe" />|
| :---: | :---: | :---: | :---: |
| **José Luis<br>Basulto Cámara** | **Fabrizzio Sebastian<br>España Chi**| **José Alberto<br>Osorno Herrera**| **François Bilal<br>Pageau Santos**|

---

# JaguarZon UADY — Plataforma Universitaria de Comercio Estudiantil

## Descripción del proyecto

JaguarZon UADY es una plataforma web de comercio estudiantil diseñada para facilitar la compra y venta de productos entre integrantes de la comunidad universitaria de la Universidad Autónoma de Yucatán (UADY).

El sistema permite a los usuarios registrarse con un correo institucional, publicar productos, consultar el catálogo, realizar compras, participar en subastas, gestionar pedidos, comunicarse mediante conversaciones y calificar a otros usuarios.

La aplicación cuenta con un backend desarrollado en PHP y una base de datos MySQL. Su interfaz utiliza HTML, CSS y JavaScript, mientras que la comunicación entre el cliente y el servidor se realiza mediante peticiones HTTP y respuestas JSON.

## Tecnologías utilizadas

- **Frontend:** HTML5, CSS3 y JavaScript.
- **Backend:** PHP 8.2.
- **Base de datos:** MySQL / MariaDB.
- **Servidor web:** Apache.
- **Comunicación:** API mediante HTTP, AJAX y JSON.
- **Seguridad:** sesiones PHP, contraseñas protegidas mediante `password_hash`, validación CSRF y validación de archivos.
- **Archivos:** almacenamiento de fotografías de productos y perfiles.
- **Exportación:** generación de documentos XML.

## Requisitos

- PHP 8.2 o superior (versión utilizada durante el desarrollo).
- MySQL 5.7 o superior, o MariaDB 10.4 o superior.
- Apache con soporte para PHP.
- Extensiones PHP necesarias:
  - PDO.
  - PDO MySQL.
  - mbstring.
  - fileinfo.
  - DOM y XML.
- Navegador web actualizado.
- Git (opcional, para clonar el repositorio).

## Instalación en Windows con XAMPP

### 1. Instalar XAMPP

Descargar e instalar XAMPP con Apache, PHP y MySQL.

Iniciar los servicios **Apache** y **MySQL** desde el panel de control de XAMPP.

### 2. Colocar el proyecto

Copiar o clonar el repositorio dentro del directorio:

```text
C:\xampp\htdocs\Desarrollo-Aplicaciones-Web
```

### 3. Configurar la conexión a la base de datos

Dentro de la carpeta `config/`, copiar el archivo de ejemplo:

```text
config/local.example.php
```

y crear una copia llamada:

```text
config/local.php
```

Editar `local.php` para establecer los datos de conexión:

```php
<?php
declare(strict_types=1);

return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'jaguarzon',
    'user' => 'root',
    'pass' => '',
];
```

Los valores deben ajustarse a la configuración local de MySQL.

**Importante:** `config/local.php` contiene credenciales locales y no debe subirse al repositorio.

### 4. Importar la base de datos

Abrir phpMyAdmin desde:

```text
http://localhost/phpmyadmin
```

Seleccionar la opción **Importar** y cargar el archivo:

```text
sql/schema.sql
```

Ejecutar la importación para crear la base de datos `jaguarzon`, sus tablas, relaciones, vistas, procedimientos almacenados, triggers y datos de demostración.

**Advertencia:** el script `schema.sql` elimina y recrea las estructuras y datos que administra. No debe ejecutarse sobre una base de datos con información que se desee conservar.

### 5. Abrir la aplicación

Ingresar desde el navegador a:

```text
http://localhost/Desarrollo-Aplicaciones-Web/
```

## Instalación en Ubuntu

### 1. Instalar los servicios y extensiones

Actualizar los paquetes e instalar Apache, MySQL y PHP con sus extensiones:

```bash
sudo apt update
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql php-mbstring php-xml php-common
```

Iniciar los servicios:

```bash
sudo systemctl enable --now apache2
sudo systemctl enable --now mysql
```

### 2. Colocar el proyecto

Clonar el repositorio dentro del directorio web de Apache:

```bash
cd /var/www/html
sudo git clone URL_DEL_REPOSITORIO Desarrollo-Aplicaciones-Web
```

Si el proyecto ya está descargado, copiarlo a:

```text
/var/www/html/Desarrollo-Aplicaciones-Web
```

### 3. Configurar la conexión a MySQL

Crear el archivo local a partir del ejemplo:

```bash
cd /var/www/html/Desarrollo-Aplicaciones-Web
sudo cp config/local.example.php config/local.php
```

Editar la configuración:

```bash
sudo nano config/local.php
```

Establecer el host, puerto, nombre de base de datos, usuario y contraseña correspondientes a la instalación local de MySQL.

### 4. Importar la base de datos

Ejecutar el script de instalación:

```bash
mysql -u USUARIO -p < sql/schema.sql
```

El usuario de MySQL debe contar con los permisos necesarios para crear la base de datos y sus objetos.

**Advertencia:** este script elimina y recrea las estructuras y datos que administra. No debe ejecutarse sobre una base de datos con información que se desee conservar.

### 5. Configurar permisos de escritura

El servidor web necesita permisos para almacenar fotografías y registros:

```bash
sudo chown -R www-data:www-data uploads logs
sudo chmod -R 775 uploads logs
```

### 6. Abrir la aplicación

Ingresar desde el navegador a:

```text
http://localhost/Desarrollo-Aplicaciones-Web/
```

## Cuentas de demostración

La base de datos incluye tres cuentas de demostración.

**Contraseña de todas las cuentas:** `demo1234`

| Correo electrónico | Publicación de demostración |
|---|---|
| a21000001@alumnos.uady.mx | Cálculo de una Variable - James Stewart (8.ª Ed.) |
| a21000002@alumnos.uady.mx | Kit Arduino Uno R3 + Protoboard y Sensores |
| a21000003@alumnos.uady.mx | Bata de Laboratorio 100% Algodón Talla M |

También es posible registrar nuevas cuentas utilizando un correo institucional válido de los dominios `@alumnos.uady.mx` o `@correo.uady.mx`.

## Funcionalidades principales

- Registro e inicio de sesión con cuentas institucionales.
- Gestión de sesiones y cierre de sesión.
- Catálogo de productos con búsqueda, filtros y ordenamiento.
- Publicación, edición y eliminación de productos.
- Compras mediante solicitudes de pedido.
- Subastas y registro de pujas.
- Gestión de pedidos como comprador y vendedor.
- Conversaciones y mensajería entre usuarios.
- Sistema de favoritos.
- Perfiles de usuario y calificaciones.
- Subida y descarga de fotografías.
- Exportación del catálogo y comprobantes de pedidos en XML.
- Diseño adaptable e impresión mediante hojas de estilo específicas.

## Criterios de evaluación implementados

El proyecto contempla los siguientes diez criterios de evaluación:

| N.º | Criterio | Descripción |
|---|---|---|
| 1 | Sesiones | Registro, autenticación, control de acceso y cierre de sesión. |
| 2 | Seguridad | Protección CSRF, validación de datos, contraseñas seguras y restricciones de acceso. |
| 3 | Catálogo CRUD y llaves foráneas | Creación, consulta, actualización y eliminación de publicaciones con relaciones en MySQL. |
| 4 | Objetos SQL | Uso de vistas, procedimientos almacenados y triggers. |
| 5 | Cookies y localStorage | Recordatorio de correo y almacenamiento de preferencias del catálogo. |
| 6 | Subida y descarga de archivos | Gestión de fotografías de productos y perfiles, con validaciones de seguridad. |
| 7 | AJAX y JSON | Comunicación asíncrona entre frontend y backend mediante respuestas JSON. |
| 8 | Organización y calidad del código | Separación de responsabilidades en modelos, controladores, configuración y API. |
| 9 | Validación JavaScript y DOM | Validación de formularios y generación dinámica de elementos de interfaz. |
| 10 | Media queries para impresión | Hojas de estilo que adaptan las vistas para impresión. |

## Funcionalidades extra

### Extra 1. Drag & Drop

Se implementó la funcionalidad de arrastrar y soltar imágenes para:

- Fotografías de publicaciones de productos.
- Fotografía de perfil del usuario.

Incluye validación de formatos, límites de tamaño y vista previa antes de guardar los archivos.

### Extra 2. Exportación XML

Se implementaron funcionalidades para:

- Exportar el catálogo de productos en formato XML.
- Exportar únicamente las publicaciones del usuario autenticado.
- Descargar comprobantes XML de pedidos, verificando que el usuario sea participante de la operación.

## Estructura del proyecto

```text
Desarrollo-Aplicaciones-Web/
│
├── api/
│   ├── auth/
│   ├── archivos/
│   ├── favoritos/
│   ├── mensajes/
│   ├── pedidos/
│   ├── perfil/
│   └── productos/
│
├── assets/
│   ├── css/
│   └── js/
│       ├── api/
│       ├── core/
│       └── pages/
│
├── config/
│   ├── bootstrap.php
│   ├── Csrf.php
│   ├── database.php
│   ├── guard_vista.php
│   ├── Http.php
│   ├── Sesion.php
│   ├── Upload.php
│   └── Validator.php
│
├── controllers/
├── docs/
├── logs/
├── models/
├── sql/
│   └── schema.sql
├── uploads/
├── views/
├── index.php
└── README.md
```

## Documentación adicional

La carpeta `docs/` contiene documentación complementaria:

- `api.md`: documentación de los endpoints, métodos HTTP, autenticación y protección CSRF.
- `checklist_cotejo.md`: matriz de pruebas funcionales y técnicas del proyecto.

## Consideraciones

- Las fotografías subidas se almacenan localmente dentro de `uploads/`.
- Los archivos de configuración local y los registros generados no deben compartirse en el repositorio.
- La aplicación requiere que Apache y MySQL estén activos para funcionar correctamente.
- Para instalar nuevamente la base de datos se utiliza `sql/schema.sql`, considerando que su ejecución recrea los datos y estructuras administrados por el script.