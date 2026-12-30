# Паспорт проекта

- **Цель и объём заказа** — коммерческий сайт / интернет-каталог нижнего белья **Almerna** (по текущему экспорту Figma представлены только макеты страницы каталога категории «BRAS»). Полное ТЗ и перечень всех страниц ожидаются от заказчика.
- **Этап** — первичный аудит проекта, окружения, макетов и подготовка карты компонентов (`COMPONENTS.md`). Клиентская вёрстка не начата.
- **Окружение** — macOS, `node v26.15.1`, `npm 11.21.3` (в `README.md` указан Node.js 24), WordPress Playground (`@wp-playground/cli ^3.1.73`, PHP 8.3, WordPress latest, 6 workers), локаль **`en_US`**, порт `9412` (`http://127.0.0.1:9412/` и `/wp-admin/`). Git инициализирован; системные `php`/`composer` отсутствуют.
- **Пути** — тема: `tema/`, шаблоны: `tema/parts/`, проектный плагин: `core/client-core.php`, начальная настройка: `blueprint.json`, оптимизированные ассеты темы: `tema/assets/`, локальные данные Playground: `.local/`.
- **Входные пакеты** — `figma-kit/` (`58` JSON, `58` PNG-эталонов, `42` PNG, `176` SVG, без `fonts/`); `assets-kit/` (пересобран в режиме `npm run assets:responsive` → `tema/assets/`: `39` WebP + варианты `768w`/`1200w`, `117` SVG, `0` шрифтов, `62` дубля; `23.70 MB → 2.18 MB`, экономия `90.8%`); `site-qa-kit/` (очищен от `sbormaster:9411`, `qa.config.json` перенастроен на `http://127.0.0.1:9412` и `refsDir: "../figma-kit/references"`).
- **WooCommerce** — подключён в `blueprint.json` (установка и активация), объявлена совместимость HPOS в `core/client-core.php`, добавлен `add_theme_support('woocommerce')` и 3 меню футера в `tema/functions.php`.
- **Git** — локальный репозиторий инициализирован, коммит `8167e6c` создан (без `figma-kit/`, `assets-kit/`, `site-qa-kit/`, `.local/`, `node_modules/`), remote `origin` → `https://github.com/shumilovDaniil/lingerie.git`. Push ожидает авторизации пользователя (Personal Access Token / SSH).
- **Следующий шаг** — убедиться, что Playground с WooCommerce прошёл `npm test`, затем приступить к вёрстке дизайн-системы (`tema/assets/css/`), шапки, футера и базовых компонентов. Шрифты ожидаются позже (временно системные fallback-стеки `--font-serif` / `--font-sans`).

## Страницы

| Страница | URL (план) | Макеты в `figma-kit/` | Шаблон | Вёрстка | Админка | Проверка |
|---|---|---|---|---|---|---|
| Главная | `/` | Нет (несмотря на название страницы Figma `1 - Homepage✅`) | `tema/index.php` | Базовая заглушка (`en_US`) | Стандартные блоки | `npm test` OK (2026-12-30) |
| Каталог / категория «BRAS» | `/catalog/lingerie/` (уточнить) | `frame-2215`, `frame-2215-2`, `my-wishlist`, `my-wishlist-2` (+ черновики `android-19`, `android-20`) | Не создан | Не начата | Не настроена | QA-конфиг не настроен |

Очередь и проверки в [TASKS.md](TASKS.md). Основания решений в [DECISIONS.md](DECISIONS.md). Дизайн-система и компоненты в [COMPONENTS.md](COMPONENTS.md).
