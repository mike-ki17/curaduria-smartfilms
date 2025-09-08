@echo off
echo Setting up database configuration for Laravel application...

echo.
echo Creating .env file with MySQL configuration...
echo.

(
echo APP_NAME=Laravel
echo APP_ENV=local
echo APP_KEY=base64:your-app-key-here
echo APP_DEBUG=true
echo APP_TIMEZONE=UTC
echo APP_URL=http://localhost
echo.
echo APP_LOCALE=en
echo APP_FALLBACK_LOCALE=en
echo APP_FAKER_LOCALE=en_US
echo.
echo APP_MAINTENANCE_DRIVER=file
echo APP_MAINTENANCE_STORE=database
echo.
echo BCRYPT_ROUNDS=12
echo.
echo LOG_CHANNEL=stack
echo LOG_STACK=single
echo LOG_DEPRECATIONS_CHANNEL=null
echo LOG_LEVEL=debug
echo.
echo DB_CONNECTION=mysql
echo DB_HOST=smartfilms.cggbegiabxep.us-east-2.rds.amazonaws.com
echo DB_PORT=3306
echo DB_DATABASE=smartfilms_films_test
echo DB_USERNAME=sf_usr
echo DB_PASSWORD=ZKpBX5dNmTH5C2Ggf2QR
echo.
echo SESSION_DRIVER=database
echo SESSION_LIFETIME=120
echo SESSION_ENCRYPT=false
echo SESSION_PATH=/
echo SESSION_DOMAIN=null
echo.
echo BROADCAST_CONNECTION=log
echo FILESYSTEM_DISK=local
echo QUEUE_CONNECTION=database
echo.
echo CACHE_STORE=database
echo CACHE_PREFIX=
echo.
echo MEMCACHED_HOST=127.0.0.1
echo.
echo REDIS_CLIENT=phpredis
echo REDIS_HOST=127.0.0.1
echo REDIS_PASSWORD=null
echo REDIS_PORT=6379
echo.
echo MAIL_MAILER=log
echo MAIL_HOST=127.0.0.1
echo MAIL_PORT=2525
echo MAIL_USERNAME=null
echo MAIL_PASSWORD=null
echo MAIL_ENCRYPTION=null
echo MAIL_FROM_ADDRESS="hello@example.com"
echo MAIL_FROM_NAME="${APP_NAME}"
echo.
echo AWS_ACCESS_KEY_ID=
echo AWS_SECRET_ACCESS_KEY=
echo AWS_DEFAULT_REGION=us-east-1
echo AWS_BUCKET=
echo AWS_USE_PATH_STYLE_ENDPOINT=false
echo.
echo VITE_APP_NAME="${APP_NAME}"
) > .env

echo .env file created successfully!
echo.
echo Next steps:
echo 1. Generate application key: php artisan key:generate
echo 2. Run migrations: php artisan migrate
echo 3. Database is ready - using existing data
echo.
echo Database configuration:
echo - Host: smartfilms.cggbegiabxep.us-east-2.rds.amazonaws.com
echo - Port: 3306
echo - Database: smartfilms_films_test
echo - Username: sf_usr
echo.
pause
