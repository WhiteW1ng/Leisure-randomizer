# Проверка подъёма чистого клона по README

Цель: убедиться, что проект поднимается с нуля только по инструкции из `README.md`, без «ручных» знаний автора.

## 1. Проверка вторым человеком (на другом компьютере)

| Поле | Значение |
|---|---|
| Проверяющий (не автор изменений) | Сашина |
| Дата | 10.12.2026 |
| Компьютер / ОС | Windows |
| PHP / Composer / Node | `PHP 8.5.0 (cli) (built: Nov 21 2025 13:38:22) (NTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Built by Beyond Code for php.new
Zend Engine v4.5.0, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.0, Copyright (c), by Zend Technologies`, `Composer version 2.8.12 2025-09-19 13:41:59
PHP version 8.5.0 (C:\Users\rekkq\.config\herd-lite\bin\php.exe)
Run the "diagnose" command to get more detailed diagnostics output.`, `v24.22.1`_ |
| Тег | `release-v1.0` |

Порядок: новая пустая папка → `git clone <репозиторий>` → `git checkout release-v1.0` → шаги раздела «Установка и запуск с нуля» из `README.md` без каких-либо дополнительных действий.

| Шаг README | Результат |
|---|---|
| `composer install` | _ок_ |
| `Copy-Item .env.example .env` / `cp .env.example .env`, `php artisan key:generate` | _ок_ |
| `database/database.sqlite`, `php artisan migrate --seed` | _ок_ |
| `npm ci`, `npm run build` | _ок_ |
| `php artisan test` | _88 passed (428 assertions)_ |
| `php artisan serve`, открыть `http://127.0.0.1:8000` | _главная открывается, вход и регистрация работают_ |

Скриншот работающего сайта после чистой установки: `docs/screenshots/pair9-clean-clone.png` (в кадре — терминал с `php artisan test` и браузер с открытым сайтом).

## 2. Автоматизированный прогон в чистой среде (дополнительно)

Тот же сценарий выполнен ИИ-ассистентом в изолированной Linux-среде в пустой папке: только исходники из репозитория, без `vendor`, `node_modules`, `.env`, `public/build` и базы. Вывод — (evidence/clean-install.txt):

```
PHP 8.5.13 (cli)
composer install      -> Installing dependencies from lock file
php artisan migrate --seed -> выполнено
npm ci && npm run build -> built
php artisan test      -> Tests: 88 passed (428 assertions)
GET /  /login  /register  /catalog -> 200
```
Этот прогон подтверждает, что README полон и lock-файлы согласованы; он не заменяет проверку человеком из п. 1.

## 3. Что сломалось в процессе подготовки (и исправлено)
При сборке архива из рабочей копии обнаружилось, что в шаблонах `resources/views/errors/403.blade.php`, `404.blade.php`, `500.blade.php` строка `Request ID` была повреждена (`{{  ?? request()… }}` вместо `{{ $requestId ?? request()… }}`) — из-за этого страницы ошибок и 12 тестов падали с ошибкой 500. Файлы восстановлены; в релизе они такие:
```blade
<p>Request ID: {{ $requestId ?? request()->attributes->get('request_id', 'unknown') }}</p>
```

---

# Проверка чистого клона для `release-v1.1`

## 4. Проверка вторым человеком 

Порядок: новая пустая папка → `git clone <репозиторий>` → `git checkout release-v1.1` → шаги раздела «Установка и запуск с нуля» из `README.md` без каких-либо дополнительных действий.

| Шаг README | Результат |
|---|---|
| `composer install` | ок |
| `.env`, `php artisan key:generate` | ок |
| `database/database.sqlite`, `php artisan migrate --seed` | ок |
| `npm ci`, `npm run build` | ок |
| `php artisan test` | 89 passed (431 assertions) |
| `php artisan serve`, открыть `http://127.0.0.1:8000` | главная открывается, вход и регистрация работают |

Скриншот работающего сайта после чистой установки: `docs/screenshots/v1.1-clean-clone.png` 

Что изменилось между v1.0 и v1.1 в коде: только `composer.json` (требование к PHP), `composer.lock` (хеш и platform) и новый тест `ReleaseConsistencyTest`.

## 5. Автоматизированный прогон в чистой среде (дополнительно)
Чистая папка без `vendor`, `node_modules`, `.env`, `public/build` и базы; PHP 8.6.1, Composer 2.11.4, Node 22+, Linux (Ubuntu 24.04). Полный вывод — `docs/evidence/clean-install-v1.1.txt`.

```
composer install      -> по composer.lock, ок
php artisan migrate --seed -> выполнено
npm ci && npm run build -> built
php artisan test      -> Tests: 89 passed (431 assertions)
GET /  /login  /register  /catalog -> 200
```
Прогон на PHP 8.3 не делался: именно из-за него исправлена находка S-01. Тест `ReleaseConsistencyTest` при старом значении `^8.3` падает с сообщением, что `symfony/clock` требует PHP 8.4.1.

