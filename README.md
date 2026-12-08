## Creación del proyecto y entorno

# 1 Crear el proyecto Laravel en la EC2

Nos situamos en /var/www/html/laraveles y creamos el proyecto llamado biblioteca: 

cd /var/www/html/laraveles
composer create-project laravel/laravel biblioteca
cd biblioteca

# 1.2 Crear el usuario y la base de datos en MySQL

Como el usuario root de MySQL tiene contraseña configurada en la instancia EC2, se accedió a phpMyAdmin con el usuario root

1. En la pestaña Cuentas de usuarios → Agregar cuenta de usuario, se creó el usuario biblioteca con host localhost y su correspondiente contraseña.

2. En la pestaña SQL de phpMyAdmin, se creó la base de datos biblioteca y se le asignaron todos los privilegios al usuario: 

CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca'@'localhost';
FLUSH PRIVILEGES;

# 1.3 Configurar .env y comprobar la conexión

En el archivo .env se configuró el idioma en español 
(APP_LOCALE=es y APP_FALLBACK_LOCALE=es), 
la conexión a MySQL y las variables ADMIN_NAME, ADMIN_EMAIL y ADMIN_PASSWORD para el seeder.

![alt text](images/image-33.png)

![alt text](images/image-34.png)

![alt text](images/image-35.png)

Se comprobó la conexión a MySQL con php artisan db:show 

![alt text](images/image-36.png)

# 1.4 Instalar laravel/ui y Bootstrap

Despues de conectar biblioteca con MYSQL , he usado estos comandos para instalar laravel/ui

composer require laravel/ui
php artisan ui bootstrap --auth
sudo apt update
sudo apt install -y nodejs npm
npm install
npm run build

# 1.5 Permisos

Luego he aplicado los permisos

sudo chown -R ubuntu:www-data /var/www/html/laraveles/biblioteca

sudo chmod -R 775 /var/www/html/laraveles/biblioteca/storage

sudo chmod -R 775 /var/www/html/laraveles/biblioteca/bootstrap/cache

## 2. Usuarios

# 2.1 Migración y modelo User

se ha incluido en migracion users : 

![alt text](images/image.png)

En app/Models/User.php , se ha añadido 

#[Fillable(['name', 'email', 'password', 'role'])]

![alt text](images/image-1.png)

# 2.2 AdminUserSeeder y DatabaseSeeder 

Para el AdminUserSeeder , se ha ejecutado este comando
php artisan make:seeder AdminUserSeeder

![alt text](images/image-2.png)

En database/seeders/AdminUserSeeder.php

![alt text](images/image-3.png)

Y en database/seeders/DatabaseSeeder.php

![alt text](images/image-4.png)

# 2.3 Rutas de autenticación y redirección

Y en routes/web.php : 

Se ha cambiado Auth::routes(); por : 

![alt text](images/image-5.png)

Y se ha cambiado del /home a /admin en app/Http/Controllers/Auth/LoginController.php , por protected $redirectTo = '/admin';

## 3. Modelo de datos

# 3.1 Creación de modelos, migraciones y controladores

Seguinedo el punto 3, se han creado los modelos, migraciones y controladores con : 

php artisan make:model Autor -mcr
php artisan make:model Libro -mcr

![alt text](images/image-6.png)

# 3.2 Migraciones de autors y libros

En la migracion , create_autors_table.php , se he hecho este codigo en Schema : 

![alt text](images/image-7.png)

En create_libros_table.php : 

![alt text](images/image-8.png)

# 3.3 Modelos Autor y Libro

En app/Models/Autor.php , se ha añadido el atributo Fillable con un oublic function libros : 

![alt text](images/image-9.png)

En app/Models/Libro.php : 

![alt text](images/image-10.png)

# 3.4 Ejecución de migraciones y seeders

Luego se ejecuta migraciones y seeders : 

php artisan migrate --seed

Me ha salido un error debido a una tabla no importante en DatabaseSeeder.php así que la quité : 

![alt text](images/image-11.png)

Luego se ha ejecutado : 

php artisan db:seed

![alt text](images/image-12.png)

## 4. Middleware

# 4.1 Creación y registro de AdminMiddleware

Ahora se crea y se registra AdminMiddleware con el comando : 

php artisan make:middleware AdminMiddleware

![alt text](images/image-13.png)

Ahora en app/Http/Middleware/AdminMiddleware.php : 

![alt text](images/image-14.png)

Luego en bootstrap/app.php , se ha añadido el use de App\Http\Middleware\AdminMiddleware; y se registra el alias dentro de withMiddleware : 

![alt text](images/image-15.png)

![alt text](images/image-16.png)

## 5. Controladores y Rutas

# 5.1 Controladores

Ahora se crean los controladores que faltan :

php artisan make:controller MainController

php artisan make:controller AdminController

En app/Http/Controllers/MainController.php , se añade : 

![alt text](images/image-17.png)

En app/Http/Controllers/AdminController.php , se añade : 

![alt text](images/image-18.png)

En app/Http/Controllers/AutorController.php , se ha añadido las tablas de index() ,  create() , store() con el Rule 

Y en app/Http/Controllers/LibroController.php se ha hecho lo mismo

# 5.2 Rutas

Ahora se añaden las rutas en routes/web.php 

![alt text](images/image-19.png)

## 6. Vistas

# 6.1 Parcial de alertas y Layout principal

Ahora en Views , he creado una carpeta de Partials que dentro tiene un archivo de alerts.blade.php , que tiene dentro las alertas : 

![alt text](images/image-20.png)

En resources/views/layouts/app.blade.php, se ha actualizado el archivo para que tenga el menú exacto del enunciado y el @include('partials.alerts').

(Para que funcionase el menú desplegable de Administrador → Cerrar sesión, en resources/js/app.js se añadió import 'bootstrap';, se instaló axios con npm install axios y se volvió a compilar con npm run build)

# 6.2 Portada y Panel de administración

Luego en resources/views se ha creado el archivo index.blade.php que tiene dentro 

![alt text](images/image-21.png)

Dentro del Views , se ha creado una nueva carpeta que es la de admin , y dentro, se ha creado un archivo index.blade.php , que ha tenido este contenido 

![alt text](images/image-22.png)

# 6.3 Vistas de Autores y Libros

Y otra vez en Views se ha creado otra carpeta de autor , que tiene el archivo index.blade.php : 

![alt text](images/image-23.png)

Y dentro de la misma carpeta , otro archivo create.blade.php, que ha tenido su contenido

En Views , otra vez , se ha creado la carpeta de libro , que tiene un archivo de index.blade.php : 

![alt text](images/image-24.png)

Y tambien otro archivo , create.blade.php

# 6.4 Idioma en español 

Se ha ejecutado este comando para los archivos de idioma:

php artisan lang:publish
cp -r lang/en lang/es 

## 7. Comprobaciones y pruebas

Luego para comprobar : 

![alt text](images/image-25.png)

Se ha podido iniciar la sesion

![alt text](images/image-26.png)

Se ha creado 2 Libros de 3 autores que se han creado

![alt text](images/image-27.png)

![alt text](images/image-28.png)

![alt text](images/image-29.png)

Si se intenta crear un autor duplicado : 

![alt text](images/image-30.png)

Si se intenta poner una fecha de nacimiento no valida : 

![alt text](images/image-31.png)

Cuando se intenta duplicar un ISBN 

![alt text](images/image-32.png)








