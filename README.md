# 🎲 Рандомайзер досуга
> **Не знаете, чем заняться? Сервис предлагает случайное занятие с учётом фильтров: сезон, компания, уровень активности, бюджет, длительность, тип локации. Пользователи могут предлагать свои занятия.**

## Команда 4
- **Фирсова Ю.М.** (Тимлид) — [@WhiteW1ng](https://github.com/WhiteW1ng)
- **Илюшина А.И.** — [@Rekqi](https://github.com/Rekqi)
- **Рудикова Ю.А.** — [@Colnovy](https://github.com/colnovy)
- **Сашина А.А.** — [@alinapsih](https://github.com/alinasasina01-byte)

## Что умеет сайт (версия `release-v1.1`)
- каталог занятий с фильтрами и пагинацией;
- кнопка «Случайное занятие» (режимы «любое» и «по фильтрам»);
- избранное и история (только свои, только для вошедших);
- форма «Предложить занятие» с валидацией по белым спискам;
- модерация для администратора: одобрить или отклонить предложенное (защита от двойного клика и от гонки approve/reject);
- вход, регистрация, сброс пароля (Laravel Breeze) с ограничением попыток, security-журналом и защитными заголовками.

## Требования
PHP 8.4.1+ (расширения: `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `tokenizer`, `xml`, `ctype`, `fileinfo`), Composer 2, Node.js 20.19+ (рекомендуется 22 LTS) и npm. На PHP 8.3 `composer install` не проходит: этого не позволяют пакеты из `composer.lock` (symfony/* требуют PHP ≥ 8.4.1). База данных — SQLite (отдельный сервер БД не нужен).

## Установка и запуск с нуля
Все команды выполняются из каталога `my-site`.

**Windows (PowerShell):**
```powershell
cd my-site
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate --seed
npm ci
npm run build
php artisan test
php artisan serve
```

**Linux / macOS:**
```bash
cd my-site
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan test
php artisan serve
```

Ожидаемый результат:
- `php artisan migrate --seed` создаёт таблицы и наполняет каталог занятиями;
- `npm run build` создаёт `public/build/` (без него страницы входа и регистрации отвечают ошибкой 500);
- `php artisan test` — `Tests: 89 passed (431 assertions)`;
- сайт открывается на `http://127.0.0.1:8000`.

Администратора создаёт владелец сервиса вручную (поле `is_admin` из формы регистрации игнорируется — это проверяется тестом `test_registration_ignores_is_admin_from_request`):
```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->first()->forceFill(['is_admin' => true])->save();
```

Файл `.env` создаётся только локально и в Git не попадает (`.gitignore` исключает `.env` и любые `.env.*`, кроме шаблонов `.env.example` и `.env.production.example`). Секреты, токены и дампы с персональными данными в репозиторий и в материалы сдачи не добавляются.

## Развёртывание на сервере
`.env.example` — это настройки для работы на своём компьютере (`APP_DEBUG=true`, mailer `log`, cookie без `Secure`). **На сервере** используйте шаблон `.env.production.example`:

```bash
cp .env.production.example .env
php artisan key:generate
php artisan migrate --force
npm ci && npm run build
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Что задаёт боевой профиль: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, `MAIL_MAILER=smtp` (при `log` ссылки сброса пароля попадали бы в файл журнала). Эти значения проверяются автоматически тестом `test_f02_f03_dep01_production_env_profile_is_safe`.
Для PHP на сервере: `expose_php = Off` в `php.ini`; за nginx/прокси настроить доверенные прокси, чтобы Laravel видел HTTPS.

## Тесты
```bash
php artisan test                                   
php artisan test tests/Feature/AiAuditTest.php     
```

## Что изменилось в v1.1
- исправлено заявленное требование к PHP: `composer.json` и README теперь требуют PHP 8.4.1+ (раньше — 8.3+, при этом `composer.lock` на 8.3 не ставился); находка S-01;
- добавлен тест `ReleaseConsistencyTest`, который не даёт снова разойтись версии PHP в `composer.json` и `composer.lock`;
- обновлены `KNOWN-ISSUES.md` (сроки и статусы), `CLEAN-CLONE-CHECK.md`, `LLM-LOG.md`; добавлен итоговый доклад `FINAL.md`.

