
cp .env.example .env

composer install

php artisan key:generate

php artisan serve

<!-- create database  Go to your project folder: \database\ database.sqlite->  -->

php artisan migrate
php artisan session:table
php artisan migrate

php artisan db:seed
