# SmartRad

Encoded release. Requires PHP 8.2, the ionCube Loader for PHP 8.2 and a licence file.

1. Install the ionCube Loader: https://www.ioncube.com/loaders.php
2. Send your vendor the server's IP address (`ip addr`) and the domain name it will use.
3. Put the `smartrad.lic` file you receive inside each project folder, next to its `artisan` file.
4. In each Laravel project run `composer install --no-dev`, then create and fill in `.env`.
5. Put this server's own router details in `public/mikro_api/config/config.php`, and set the path in `.user.ini`.

When updating by copying files, delete the old `resources/views` folder first: a leftover `.blade.php` would be used instead of the new file.

Do not run `php artisan route:cache`.
