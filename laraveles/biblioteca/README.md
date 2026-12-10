# Minibiblioteca (Fase 1)

Aplicación web en Laravel para la gestión del catálogo de autores y libros de una biblioteca de barrio. En esta primera fase solo el administrador puede iniciar sesión, acceder al panel de administración y dar de alta autores y libros.

## Requisitos previos

- PHP >= 8.3 con extensiones requeridas por Laravel (PDO MySQL, Mbstring, OpenSSL, etc.)
- Composer
- MySQL / MariaDB
- Servidor web Apache / Nginx (o `php artisan serve` en local)

## Instalación

1. Clonar el repositorio dentro del directorio deseado (por ejemplo `/var/www/html/laraveles/biblioteca`):
   ```bash
   git clone https://github.com/joaaquin-cstll/GitHub-Project.git <Aquí estan todos los proyectos, deberás acceder a carpeta laraveles y ahi encontraras biblioteca>
   ```

2. Instalar las dependencias de PHP:
   ```bash
   composer install
   ```

3. Crear la base de datos y el usuario en MySQL:
   ```sql
   CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'biblioteca_user'@'localhost' IDENTIFIED BY '<TU_CONTRASEÑA_BD>';
   GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. Copiar el archivo de entorno y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configurar `.env` con la conexión a MySQL, el idioma en español y los datos del administrador:
   ```dotenv
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=biblioteca
   DB_USERNAME=biblioteca_user
   DB_PASSWORD=<TU_CONTRASEÑA_BD>

   ADMIN_NAME="Administrador"
   ADMIN_EMAIL="admin@biblioteca.local"
   ADMIN_PASSWORD="<TU_CONTRASEÑA_ADMIN>"
   ```

6. Ejecutar las migraciones y el seeder del administrador:
   ```bash
   php artisan migrate --seed
   ```

7. Ajustar permisos en `storage` y `bootstrap/cache` para el servidor web:
   ```bash
   sudo chown -R $USER:www-data /var/www/html/laraveles/biblioteca
   sudo chmod -R 775 storage bootstrap/cache
   ```

## Credenciales del administrador de pruebas

- **Nombre:** `Administrador` (configurado en `ADMIN_NAME`)
- **Correo electrónico:** `admin@biblioteca.local` (configurado en `ADMIN_EMAIL`)
- **Rol:** `admin`
- **Contraseña:** se define en la variable `ADMIN_PASSWORD` del archivo `.env` antes de ejecutar `php artisan db:seed` (no se incluye la contraseña real en el repositorio).

## Rutas principales

- `GET /` — Portada pública
- `GET /login` — Inicio de sesión (registro público, recuperación y verificación desactivados)
- `GET /home` — Área de usuario autenticado
- `GET /admin` — Panel de administración (solo administrador)
- `GET /autor`, `GET /autor/create`, `POST /autor` — Listado y alta de autores (solo administrador)
- `GET /libro`, `GET /libro/create`, `POST /libro` — Listado y alta de libros (solo administrador)
