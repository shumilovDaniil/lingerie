# Задачи

## Готово
- [x] Базовый шаблон, тема `tema/`, плагин `core/` и стартовая страница в `blueprint.json`.
- [x] Аудит проекта: прочитаны `AGENTS.md`, `README.md`, `PROJECT.md`, `TASKS.md`, `DECISIONS.md`, `COMPONENTS.md`, скиллы `frontend-development` и `wordpress-development` (+ справочники).
- [x] Проверка локального окружения и зависимостей (`node v26.15.1`, `npm 11.21.3`, отсутствие `php`/`composer`/Git, наличие Playwright + Chromium в `site-qa-kit`).
- [x] Анализ всех 6 макетов `figma-kit/` (JSON + PNG-эталоны) и заполнение дизайн-системы и карты компонентов в `COMPONENTS.md`.
- [x] Настроен `assets-kit/assets.config.json` (`outputDir: "../tema/assets"`).
- [x] Установлены зависимости `assets-kit` (`npm install`), выполнен `npm run assets` и проверен `tema/assets/assets-manifest.json` (`15` WebP, `32` SVG, `0` шрифтов, `7` дублей SVG; `9.99 MB → 400.9 KB`, экономия `96.1%`).
- [x] Инициализирован Git (`git init`), проверен `.gitignore` и создан коммит `8167e6c` (без `figma-kit/`, `assets-kit/`, `site-qa-kit/`, `.local/`, `node_modules/`); remote `origin` настроен на `https://github.com/shumilovDaniil/lingerie.git`.
- [x] Проверена обновлённая выгрузка `figma-kit/` (`58` страниц, `42` PNG, `176` SVG, без `fonts/`).

## Очередь

### Этап 1. Уточнение ТЗ и закрытие блокеров
- [x] Опубликован репозиторий на GitHub (`https://github.com/shumilovDaniil/lingerie`, ветка `main`, коммит `c7368c9`, `214` файлов, точное совпадение дерева `1d847a51` с локальным `HEAD`).
- [x] Пересобрать ресурсы из обновлённого `figma-kit/` (`cd assets-kit && npm run assets:responsive`) и обновить `COMPONENTS.md` под все `58` экранов.
- [x] Получить от заказчика/дизайнера оригинальные шрифты (`apercu pro` `.otf` + `historypro two` `.woff2`), положить в `figma-kit/fonts/`, пересобрать `assets-kit` (`npm run assets:responsive`), подключить `tema/assets/fonts.css` и preload критических начертаний.
- [x] Подтвердить язык сайта (`en_US`), исправление `Terms & Condintions` → `Terms & Conditions` и динамический год `wp_date('Y')`.
- [x] Уточнить основной вариант шапки и каталога (`frame-2215-2` + активные чипы `frame-2215`, мобильная сетка `2` колонки по умолчанию с переключателем `1 / 2`).
- [x] Утвердить модель магазина: **WooCommerce**.
- [ ] Заменить оставшиеся неанглийские тексты в макетах (`Заключение покупки`, `О нас`, `Реквизиты`, `Контакты`, тексты в `desktop-3`, `frame-2090`, `frame-35183`, `visit.json`) на английские (клиент переведёт/отредактирует в админке).
- [ ] Согласовать каналы обработки подписки/заявок/оплаты и оформление mobile для экранов без `360px`-макетов (Checkout, Cart, My Account, Auth).

### Этап 2. Локальное окружение, WooCommerce и QA-конфигурация
- [x] Установить зависимости корня (`npm ci`), запустить WordPress Playground (`npm start`) и выполнить базовый `npm test`.
- [x] Подключить установку и активацию WooCommerce в локальном окружении (`blueprint.json` / Playground) и объявить HPOS-совместимость в `core/client-core.php`.
- [x] Очистить `site-qa-kit/` от артефактов прошлого проекта (`sbormaster` на порту `9411`, `qa-refs/1920.png`, старый `qa-report/`).
- [x] Настроить `site-qa-kit/qa.config.json` под текущий проект: `baseUrl: "http://127.0.0.1:9412"`, `refsDir: "../figma-kit/references"`, страницы, разрешения (`360`, `768`, `1280`, `1440`) и эталоны.

- [x] Реализован **Этап 3** — дизайн-система (`tema/assets/css/tokens.css`, `base.css`, `components.css`, `layout.css`), JS (`tema/assets/js/theme.js`), хелперы `tema/inc/icons.php` и `tema/inc/assets-manifest.php`, общие шаблоны (`header.php`, `footer.php`, `parts/logo.php`, `parts/mobile-menu.php`, `parts/newsletter-form.php`, `parts/breadcrumbs.php`, обновлённые `index.php`, `parts/content.php`, `style.css`) и REST-эндпоинт подписки `POST /wp-json/almerna/v1/newsletter` в `core/client-core.php`.

### Этап 3. Дизайн-система и базовые компоненты темы (`tema/`)
- [x] Оформить CSS-токены (`:root`), базовую типографику и подключение `assets/fonts.css` / шрифтов (через `wp_enqueue_style`).
- [x] Реализовать справочник иконок (`tema/inc/icons.php`) и базовые UI-элементы (`btn`, `icon-btn`, `badge`, `chip`, `input`, `newsletter-form`, `drawer`, `search-panel`, `breadcrumbs`).
- [x] Реализовать общие секции: `AnnouncementBar`, `SiteHeader` + мобильное меню + поиск, `Breadcrumbs`, `NewsletterForm`, `SiteFooter` (с мобильным аккордеоном).

### Этап 4. Каталог и функциональность (`tema/` + `core/`)
- [x] Реализована модель данных товаров/категорий/атрибутов в `core/includes/catalog.php`, `wishlist.php` и локальный автосидер `demo-seed.php` (12 товаров, `pa_color`, `pa_size`, категория `Bras`, валюта `EUR`, отключение Coming Soon для локальной среды).
- [x] Реализованы `archive-product.php`, `content-product.php`, `loop-start.php`/`loop-end.php`, `parts/catalog-toolbar.php`, `assets/css/catalog.css`, `assets/js/catalog.js` (фильтры, сортировка, переключатель `1/2` на mobile, активные чипы, `CLEAR ALL`, прогрессивный `Load more` с серверным fallback).
- [x] Реализован серверный обработчик подписки на рассылку (`core/client-core.php`) с валидацией и защитой от дублей.
- [x] Реализован Wishlist (`POST /wp-json/almerna/v1/wishlist/toggle` + `tema/page-wishlist.php`) и пустые состояния каталога/избранного.

- [x] Реализована главная страница (`tema/front-page.php`, `assets/css/home.css`) с адаптивным `srcset`, 6 реальными товарами WooCommerce и слотом Gutenberg.
- [x] Реализована карточка товара (`tema/woocommerce/single-product.php`, `content-single-product.php`, `assets/css/product.css`) с галереей, атрибутами, Add to Cart, Wishlist, аккордеонами и блоком `Complete the look`.

- [x] Реализован **Этап 5**: `assets/css/shop-pages.css` (WooCommerce Blocks Cart/Checkout, Classic My Account), `tema/page-about.php`, `tema/search.php`, `tema/404.php`, автосоздание страницы `/about/` в `core/includes/demo-seed.php`.

### Этап 5. Проверка адаптива, Pixel-Perfect и приёмка
- [ ] Прогнать `node qa-check.mjs --codex` в `site-qa-kit/` по эталонным и промежуточным ширинам (`320`, `360`, `768`, `1280`, `1440`, `1920`), сверить DOM-метрики и проблемные diff-файлы.
- [ ] Проверить клавиатуру, видимый фокус, `aria-expanded`, закрытие меню/диалогов по `Escape`, `alt`, отсутствие консольных ошибок и `overflow-x`.
- [ ] Выполнить функциональные проверки: редактирование в админке WP под ролью редактора, сохранение/повторный запуск Playground, фильтрация, сортировка, `Load more`, подписка, избранное, настоящий HTTP 404.
- [ ] Подготовить документацию по передаче и проверить чек-лист `release.md` (а также PHP-синтаксис в Playground / на стенде, т.к. системный `php` не установлен).

## Известные проблемы и блокеры
- **Нет шрифтов в `figma-kit/` (ожидаются позже):** `typography.json` содержит `family: null` во всех 15 стилях, папка `figma-kit/fonts/` отсутствует. Временно используются системные fallback-шрифты через `--font-serif` / `--font-sans`.
- **Нет `php` и `composer` локально:** системная проверка `php -l` недоступна; синтаксис и логи проверяются внутри WordPress Playground (PHP 8.3 WASM).
- **Старый `site-qa-kit/` от другого проекта:** `qa.config.json` указывает на `http://127.0.0.1:9411`, в `qa-refs/1920.png` и `qa-report/` лежат артефакты `sbormaster`.
- **Несовпадение размеров desktop-эталонов:** `frame-2215.png` = `1442×2803` (JSON `1440×2763`), `frame-2215-2.png` = `1442×3361` (JSON `1440×3321`).
- **Непереведённые пункты футера в макетах:** `Заключение покупки`, `О нас`, `Реквизиты`, `Контакты` при согласованном языке `en_US`.
- **Отсутствуют макеты других страниц:** в экспорте только 6 вариантов страницы каталога «BRAS» (включая 2 черновика `android-19`/`android-20`).

## Проверки текущего заказа
| Дата | Изменение | Команда или сценарий | Результат | Осталось |
|---|---|---|---|---|
| 2026-12-30 | Аудит окружения | `node -v`, `npm -v`, `which php composer git` | `node v26.15.1`, `npm 11.21.3`, `git`/`curl` есть, `php`/`composer` нет, `.git` нет | Решить нужен ли `git init` и PHP CLI |
| 2026-12-30 | Аудит `site-qa-kit` | Проверка `node_modules`, `qa.config.json`, кэша Playwright | `node_modules` и Chromium 1260 установлены; конфиг и отчёт устарели (от `sbormaster:9411`) | Перенастроить под `127.0.0.1:9412` и очистить старый отчёт |
| 2026-12-30 | Локальная установка WP (`en_US`) | `npm ci`, `npm start`, `npm test` | OK — `http://127.0.0.1:9412` (PHP 8.3, WP latest), `smoke.mjs`: `OK — home, theme, and wp-admin` | Подключить WooCommerce в Playground |
| 2026-12-30 | Сборка ассетов (58 страниц) | `cd assets-kit && npm run assets:responsive` | OK: `Images: 39` (+ варианты `768w`/`1200w`), `SVG: 117`, `Fonts: 0`, `Duplicates: 62`, `23.70 MB → 2.18 MB` (`90.8%`) | После получения шрифтов пересобрать для генерации `fonts.css` |
| 2026-12-30 | Этап 3: дизайн-система и общий каркас | `npm test`, `curl` (assets, newsletter REST, 404) | OK — `smoke.mjs` прошёл; все CSS/JS/WebP подключены; `/newsletter`: 400 (invalid), 201 (new), 200 (dup); `/non-existent-page-check/` → HTTP `404` | Перейти к Этапу 4 (каталог WooCommerce) |
| 2026-12-30 | Этап 4: каталог WooCommerce и Wishlist | `curl` (`/product-category/bras/`, фильтры, REST `/products`, REST `/wishlist/toggle`, `/wishlist/`) | OK — `9` карточек на стр. 1 + `data-load-more`; REST стр. 2 → `3` карточки (`hasMore: false`); фильтр `?filter_color=nude&filter_size=30b` → чипы + `CLEAR ALL`; Wishlist toggle → `added: true, count: 1` | Собрать `front-page.php`, `single-product.php`, Quick View, Cart Drawer |
| 2026-12-30 | Инфостраницы, вариации, Cart Drawer, E2E | `curl` (`8` страниц), Playwright E2E (`SKU/price`, `Add to bag`, `+1`, `/cart/`, `/checkout/`) | OK — `8/8` инфостраниц HTTP `200`; вариация `Black/30B` (`ALM-STEFI-BLACK-30B`, `69,00 €`) → `Nude/34B` (`ALM-STEFI-NUDE-34B`, `74,00 €`); Cart Drawer `1→2` (`74,00 € → 148,00 €`); `/cart/` и `/checkout/` HTTP `200`; `PAGE ERRORS: 0` | Замена демо-фото, боевые платежи/SMTP/аналитика, деплой |
