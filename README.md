# Muscle University

Aplicación web y API RESTful desarrollada bajo el patrón **MVC** en PHP con respaldo en MySQL para la gestión de usuarios, suscripciones de asesoría, órdenes, detalles de orden y catálogo de productos y categorías, complementada con autenticación por sesión y un dashboard de administración/consulta.

## Exposición del proyecto

* **Video de demostración:** `[Agregar aquí el enlace del video de exposición]`

## Funcionalidades principales

* **Autenticación y sesiones:** inicio y cierre de sesión con `password_hash` / `password_verify`, redirección al login (`auth.php`) ante accesos no autorizados y protección de rutas internas.
* **Control de acceso por rol (`admin` y `asesor`):**
  * **`admin`:** acceso completo para crear, editar, eliminar y consultar productos y categorías, además de visualizar suscripciones (clientes) y asesores.
  * **`asesor`:** acceso de consulta en modo lectura a productos, categorías, clientes (suscripciones) y listado de asesores, sin permisos de edición ni eliminación.
* **Dashboard interactivo (`pages/dashboard.php`):** cambio entre pestañas (*Productos*, *Categorías*, *Suscripciones* y *Asesores*), formulario dinámico con transición a modo edición y retorno al estado de registro (*Cancelar edición* / *Limpiar*), búsqueda en tiempo real y filtrado por estado.

## Usuarios de prueba

* **Cliente:** `peter.parker@muscleu.test` | **Contraseña:** `Cliente1234*`
* **Asesor:** `elena.coach@muscleu.test` | **Contraseña:** `Asesor1234*`
* **Administrador:** `admin@muscleu.test` | **Contraseña:** `Admin1234*`

## Tecnologías utilizadas

* **Backend y API:** PHP (`PDO`), sesiones PHP, arquitectura MVC (`models/`, `controllers/`, `routes/`), `index.php` como enrutador central y carga de variables de entorno mediante `config/env.php` y `config/database.php`.
* **Base de datos:** MySQL / MariaDB con script SQL unificado (`password_hash` obligatorio en `usuarios`, datos iniciales hasheados por rol, claves foráneas, restricciones `CHECK`, órdenes/detalles y el procedimiento almacenado `sp_obtener_clientes_por_asesor`).
* **Frontend:** HTML, CSS, JavaScript (`fetch`) y Tailwind CSS (`dist/output.css` compilado, con `src/input.css` y `package.json`).
* **Servidor local:** XAMPP (Apache y MySQL).

## Estructura del proyecto

```text
muscle-university/
├── config/          # Carga de entorno (.env) y conexión PDO a MySQL
├── controllers/     # Lógica de controladores por recurso
├── database/        # Script SQL unificado de estructura, datos y procedimientos
├── dist/            # Archivos CSS compilados
├── models/          # Acceso a datos y consultas SQL con PDO
├── pages/           # Vistas de autenticación (auth.php) y panel (dashboard.php)
├── routes/          # Definición de rutas y métodos HTTP por recurso
├── src/             # Archivos fuente de estilos (Tailwind CSS)
├── .env.example     # Plantilla de variables de entorno
├── .gitignore       # Reglas de exclusión para Git
├── home.php         # Página principal del sitio
├── index.php        # Punto de entrada y enrutador principal
└── README.md        # Documentación del proyecto

## Ejecución en local con XAMPP

1. **Ubicar el proyecto en XAMPP:** clona o copia el repositorio dentro de la carpeta `htdocs` de XAMPP (por ejemplo, `C:\xampp\htdocs\muscle-university`).
2. **Iniciar servicios:** abre el panel de control de **XAMPP** y arranca **Apache** y **MySQL**.
3. **Crear e importar la base de datos:** ejecuta el script `.sql` unificado del proyecto en MySQL para crear `muscle_university`, sus tablas (con `password_hash` requerido en `usuarios`), los datos iniciales y el procedimiento `sp_obtener_clientes_por_asesor`.
4. **Configurar las variables de entorno:** haz una copia de `.env.example`, renómbrala a `.env` en la raíz del proyecto y completa los valores correspondientes:
   * `DB_HOST` (por defecto `127.0.0.1`)
   * `DB_PORT` (por defecto `3306`)
   * `DB_NAME` (por defecto `muscle_university`)
   * `DB_USER` (por ejemplo `root` en XAMPP)
   * `DB_PASS` (contraseña de MySQL; vacía por defecto en XAMPP)
   * `DB_CHARSET` (por defecto `utf8mb4`)
5. **Abrir en el navegador o probar la API:** accede a `http://localhost/muscle-university/` (o a la ruta correspondiente según el nombre de la carpeta en `htdocs`), inicia sesión desde `pages/auth.php` para acceder a `pages/dashboard.php` o envía peticiones HTTP a los endpoints desde Postman.
