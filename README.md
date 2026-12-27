# ST G-ERP (Laravel 13, PHP 8.4)

## Chalanor niyom
Lagbe: PHP 8.4+, Composer, internet.

    composer install
    copy .env.example .env      (Linux/Mac: cp .env.example .env)
    php artisan key:generate
    (MySQL-e st_g_erp name-e database banan)
    php artisan migrate --seed
    php artisan serve

Browser: http://127.0.0.1:8000

XAMPP/Apache hole virtual host-er DocumentRoot `public` folder-e dite hobe.
Sub-folder URL (localhost/ST_G-ERP/public) theke asset ar link kaj korbe na.

## Kothay ki
- routes/web.php                   : sob page-er route
- config/menu.php                  : sidebar menu
- resources/views/layouts          : main layout
- resources/views/partials         : sidebar, footer
- resources/views/pages/<module>   : page-gulo
- public/assets                    : CSS, JS, image, font

Login: admin / admin12345 (login kore password change korun).
Dynamic: login, Users, Roles & Access. Baki page-gulo ekhono demo data.
Page-screen mapping: config/screens.php
