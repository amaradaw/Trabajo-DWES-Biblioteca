<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca'@'localhost';
FLUSH PRIVILEGES;

Despues de conectar biblioteca con MYSQL , he usado estos comandos para instalar laravel/ui

composer require laravel/ui
php artisan ui bootstrap --auth
sudo apt update
sudo apt install -y nodejs npm
npm install
npm run build

Luego he aplicado los permisos
sudo chown -R ubuntu:www-data /var/www/html/laraveles/biblioteca

sudo chmod -R 775 /var/www/html/laraveles/biblioteca/storage

sudo chmod -R 775 /var/www/html/laraveles/biblioteca/bootstrap/cache

se ha incluido en migracion users : 

![alt text](image.png)

En app/Models/User.php , se ha añadido 

#[Fillable(['name', 'email', 'password', 'role'])]

![alt text](image-1.png)

Para el AdminUserSeeder , se ha ejecutado este comando
php artisan make:seeder AdminUserSeeder

![alt text](image-2.png)

En database/seeders/AdminUserSeeder.php

![alt text](image-3.png)

Y en database/seeders/DatabaseSeeder.php

![alt text](image-4.png)

Y en routes/web.php : 

Se ha cambiado Auth::routes(); por : 

![alt text](image-5.png)

Y se ha cambiado del /home a /admin en app/Http/Controllers/Auth/LoginController.php , por protected $redirectTo = '/admin';

Seguinedo el punto 3, se han creado los modelos, migraciones y controladores con : 

php artisan make:model Autor -mcr
php artisan make:model Libro -mcr

![alt text](image-6.png)

En migracion , create_autors_table.php , se he hecho este codigo en Schema : 

![alt text](image-7.png)

En create_libros_table.php : 

![alt text](image-8.png)

En app/Models/Autor.php , se ha añadido el atributo Fillable con un oublic function libros : 

![alt text](image-9.png)

En app/Models/Libro.php : 

![alt text](image-10.png)

Luego se ejecuta migraciones y seeders : 

php artisan migrate --seed

Me ha salido un error debido a una tabla no importante en DatabaseSeeder.php así que la quité : 

![alt text](image-11.png)

Luego se ha ejecutado : 

php artisan db:seed

![alt text](image-12.png)

Ahora se crea y se registra AdminMiddleware con el comando : 

php artisan make:middleware AdminMiddleware

![alt text](image-13.png)

Ahora en app/Http/Middleware/AdminMiddleware.php : 

![alt text](image-14.png)

Luego en bootstrap/app.php , se ha añadido el use de App\Http\Middleware\AdminMiddleware; y se registra el alias dentro de withMiddleware : 

![alt text](image-15.png)

![alt text](image-16.png)

Ahora se crean los controladores que faltan :

php artisan make:controller MainController

php artisan make:controller AdminController

En app/Http/Controllers/MainController.php , se añade : 

![alt text](image-17.png)

En app/Http/Controllers/AdminController.php , se añade : 

![alt text](image-18.png)

En app/Http/Controllers/AutorController.php , se ha añadido las tablas de index() ,  create() , store() con el Rule 

Y en app/Http/Controllers/LibroController.php se ha hecho lo mismo

Ahora se añaden las rutas en routes/web.php 

![alt text](image-19.png)

# Punto 5 , Vistas

Ahora en Views , he creado una carpeta de Partials que dentro tiene un archivo de alerts.blade.php , que tiene dentro las alertas : 

![alt text](image-20.png)

En resources/views/layouts/app.blade.php , se ha actualizado el archivo para que tenga el menú exacto del enunciado y el @include('partials.alerts')

Luego en resources/views se ha creado el archivo index.blade.php que tiene dentro 

![alt text](image-21.png)

Dentro del Views , se ha creado una nueva carpeta que es la de admin , y dentro, se ha creado un archivo index.blade.php , que ha tenido este contenido 

![alt text](image-22.png)

Y otra vez en Views se ha creado otra carpeta de autor , que tiene el archivo index.blade.php : 

![alt text](image-23.png)

Y dentro de la misma carpeta , otro archivo create.blade.php, que ha tenido su contenido

En Views , otra vez , se ha creado la carpeta de libro , que tiene un archivo de index.blade.php : 

![alt text](image-24.png)

Y tambien otro archivo , create.blade.php








