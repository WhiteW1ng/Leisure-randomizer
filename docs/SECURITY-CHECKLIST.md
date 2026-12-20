# Чек-лист обязательных функций безопасности (пары 5–8)

Статус «закрыто» означает: реализация есть в коде и подтверждена автоматическим тестом (`php artisan test`, 89 тестов зелёные) или протоколом проверки из `docs/`. Что осталось открытым — в [`../KNOWN-ISSUES.md`](../KNOWN-ISSUES.md).

## Аутентификация и пароли
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| Пароли хранятся только как bcrypt-хеш с солью | закрыто | `RegisteredUserController` (`Hash::make`), `User` (cast `hashed`), `BCRYPT_ROUNDS=12` | `docs/auth-check.md` №1–2; `test_new_users_can_register` |
| Минимальная длина 10, длинные фразы с пробелами разрешены | закрыто | `AppServiceProvider::boot()` (`Password::min(10)`) | `test_password_of_9_characters_is_rejected_and_long_phrase_with_spaces_is_accepted` |
| Одно сообщение при ошибке входа | закрыто | `LoginRequest::authenticate()` (`auth.failed`) | `test_users_can_not_authenticate_with_invalid_password`; `docs/auth-check.md` №4 |
| Ограничение перебора: 10 неудач на аккаунт и 20 на IP за 5 минут; сигнал `brute_force` | закрыто | `LoginRequest` (`RateLimiter`) | `docs/security-log.md`, скриншот `pair8-02-brute-force.png` |
| Новая сессия при входе, безопасный выход (POST + CSRF) | закрыто | `AuthenticatedSessionController` (`regenerate`, `invalidate`) | `test_users_can_logout`; `docs/auth-check.md` №7, №9 |
| Сброс пароля не раскрывает, есть ли email в системе | закрыто (пара 9) | `PasswordResetLinkController::store()` | `AiAuditTest::test_lar02_…` |
| Пароль не попадает в журнал и обратно в форму | закрыто | шаблоны входа без `value=`; журналы без тел запросов | `docs/auth-check.md` №6; `docs/security-log.md` |

## Авторизация и доступ
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| Админ-раздел только для администратора | закрыто | `AdminMiddleware`, `routes/web.php` | `test_regular_user_cannot_approve`, `test_regular_user_cannot_open_moderation`, `test_admin_link_visible_only_for_admin` |
| Роль нельзя получить через запрос | закрыто | `User` (`#[Fillable]` без `is_admin`) | `test_registration_ignores_is_admin_from_request` |
| Избранное и история — только свои | закрыто | `FavoriteController`, `HistoryController` | `test_favorites_are_private_to_user`, `test_history_requires_login_and_is_private`, `test_user_can_clear_only_own_history` |
| Доступ гостя запрещён для закрытых страниц | закрыто | `middleware('auth')` | `test_guest_is_redirected_from_favorites_and_toggle`, `test_guest_cannot_open_suggest_form_and_is_sent_to_login` |
| Статус и владелец заявки берутся с сервера | закрыто | `SuggestedIdeaController` | `test_suggest_ignores_status_and_user_id_from_request`, `test_status_outside_the_whitelist_cannot_be_saved` |
| Модерация без дублей и без гонок approve/reject | закрыто (пара 9) | `SuggestedIdeasController` | `test_repeated_approve_does_not_create_duplicate_idea`, `test_reviewed_idea_cannot_be_rejected_afterwards`, `AiAuditTest::test_lar01_…` |
| Журнал действий администратора | закрыто | `AdminLog::logAction` | `docs/access-check.md` №7 |

## Ввод и вывод
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| Серверная валидация длины, диапазонов, белых списков | закрыто | контроллеры и `FormRequest`-валидация (см. `docs/input-check.md`) | 15 тестов `InputValidationTest`; `docs/input-check.md` |
| SQL-инъекции исключены (запросы параметризованы) | закрыто | Eloquent/Query Builder, `IdeaFilter` | `test_sql_payload_in_filter_is_treated_as_data`, `test_sql_payload_in_catalog_filter_is_treated_as_data`; `docs/security-audit.md` |
| XSS исключён (экранирование Blade) | закрыто | шаблоны `{{ }}` | `test_script_in_idea_title_is_escaped_in_catalog`, `test_script_in_suggested_idea_is_escaped_for_admin`, `test_html_in_idea_is_escaped` |
| Файлы из форм не принимаются | закрыто | формы без загрузки | `test_file_sent_to_form_is_ignored_and_not_stored` |

## HTTP, сессии, конфигурация
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| Защитные заголовки (CSP с nonce, `X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, COOP) | закрыто | `SecurityHeaders` | `test_security_headers_are_sent_on_every_page`, `test_csp_forbids_framing_plugins_and_foreign_sources`, `test_inline_scripts_carry_the_nonce_from_the_csp_header` |
| HSTS только по HTTPS | закрыто | `SecurityHeaders` | `test_hsts_only_over_https` |
| Cookie сессии: HttpOnly, SameSite=Lax; Secure на сервере | закрыто (Secure — в боевом профиле, KNOWN-ISSUES №3) | `config/session.php`, `.env.production.example` | `test_session_cookie_is_httponly_and_samesite`, `test_session_config_is_safe`, `AiAuditTest::test_f02_f03_dep01_…`, `docs/evidence/prod-profile.txt` |
| CSRF в каждой форме и не отключён | закрыто | `@csrf`, `bootstrap/app.php` | `test_every_state_changing_form_has_csrf_token`, `test_csrf_protection_is_not_switched_off` |
| Нет inline-обработчиков событий | закрыто | шаблоны | `test_views_have_no_inline_event_handlers` |
| `'unsafe-eval'` в CSP | **открыто, осознанно** | `SecurityHeaders` | KNOWN-ISSUES №1, `AiAuditTest::test_f01_…` |

## Журналирование и ошибки
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| Отдельный security-журнал с Request ID, без паролей, токенов, IP и тел запросов | закрыто | `SecurityEventLogger`, `SecurityErrorLogger`, `config/logging.php` | `docs/security-log.md`, скриншоты `pair8-01-login-fail.png`, `pair8-02-brute-force.png` |
| События `login_ok/fail`, `brute_force`, `login_throttled`, `access_denied`, `server_error`, `exception` | закрыто | `bootstrap/app.php`, middleware | `docs/security-log.md` |
| Страницы 403/404/500 без трассировки, с Request ID | закрыто | `resources/views/errors/*`, `bootstrap/app.php` | скриншот `pair8-03-error-500.png`; `docs/evidence/prod-profile.txt` |

## Секреты и зависимости
| Функция | Статус | Где в коде | Чем подтверждено |
|---|---|---|---|
| `.env` и все `.env.*` вне Git, кроме шаблонов | закрыто (пара 9) | `.gitignore` | `test_env_file_is_in_gitignore`, `AiAuditTest::test_dep02_…`, `git check-ignore` |
| В шаблонах окружения нет секретов | закрыто | `.env.example`, `.env.production.example` | `test_env_example_has_no_real_secrets`, `AiAuditTest::test_f02_f03_dep01_…` |
| Письма сброса не пишутся в журнал на сервере | закрыто (пара 9) | `.env.production.example` (`smtp`) | `docs/evidence/dep01-mail-log.txt` |
| Версии зафиксированы lock-файлами; `npm audit` без уязвимостей | закрыто (пара 9) | `composer.lock`, `package-lock.json` | `docs/evidence/npm-audit.txt` |
| `composer audit` без уязвимостей | см. `docs/evidence/composer-audit.txt` | `composer.lock` | `ai-audit.md` п. 3.7 |
