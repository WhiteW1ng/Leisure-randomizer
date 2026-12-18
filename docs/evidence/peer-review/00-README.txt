Транскрипты проверки релиза команды 3 (shopping-list), 18.12.2026.
Среда: Ubuntu 24.04, Composer 2.7.1, Node 22.23.5.
01-03: PHP 8.3.6 (заявлен в composer.json) — релиз не ставится / не запускается.
04-10: PHP 8.6.1 (статическая сборка FrankenPHP; PHP 8.4 в среде проверки недоступен).
Отличия от «чистого» README-сценария: php artisan test заменён на vendor/bin/pest, а php artisan serve — на frankenphp php-server (причина — особенности среды).
Из-за этого же в 05 stack trace "unknown command artisan" относится к среде, а не к проекту.
Данные (пользователи User_a/User_b, списки, лог) созданы в ходе проверки на локальной базе SQLite.
