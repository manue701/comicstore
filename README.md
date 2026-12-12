# Sistema web de ComicStore

Proyecto integrador de DSI406 Tecnología Backend. Sistema de gestión de una tienda física de cómics y mangas, desarrollado con Laravel y PostgreSQL.

## Requisitos

- PHP 8.3 o superior con la extensión `pdo_pgsql` habilitada.
- Composer 2.
- PostgreSQL 18 o compatible.
- Git.

## Instalación

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/manue701/comicstore.git
   ```

2. Entrar en la carpeta del proyecto:

   ```bash
   cd comicstore
   ```

3. Instalar las dependencias:

   ```bash
   composer install
   ```

4. Crear el archivo de entorno `.env` a partir de la plantilla:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Configurar en `.env` las credenciales de PostgreSQL:
   - `DB_CONNECTION=pgsql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=5432`
   - `DB_DATABASE=comicstore`
   - `DB_USERNAME=postgres`
   - `DB_PASSWORD=TU_CONTRASEÑA`

6. Generar la clave de la aplicación:

   ```bash
   php artisan key:generate
   ```

7. Crear la base de datos `comicstore` en PostgreSQL.

8. Ejecutar las migraciones:

   ```bash
   php artisan migrate
   ```

9. Iniciar el servidor de desarrollo:

   ```bash
   php artisan serve
   ```

10. Abrir en el navegador:

    `http://127.0.0.1:8000`

## Autor

Manuel Alejandro García Pinto

## Datos de prueba

Comando para reconstruir la base de datos y cargar los datos:

`php artisan migrate:fresh --seed`

### Usuarios de prueba

| Usuario | Rol | Contraseña |
|---|---|---|
| admin@comicstore.test | administrador | password |
| vendedor@comicstore.test | vendedor | password |
| atencion@comicstore.test | atencion_cliente | password |

### Datos generados

| Tabla | Registros |
|---|---:|
| users | 3 |
| empleados | 6 |
| clientes | 40 |
| productos | 30 |
| ventas | 60 |
| detalle_ventas | 60 a 180 |
