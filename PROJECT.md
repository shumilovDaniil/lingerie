# Паспорт проекта

- **Цель и объём заказа** — коммерческий сайт / интернет-каталог нижнего белья **Almerna** (по текущему экспорту Figma представлены только макеты страницы каталога категории «BRAS»). Полное ТЗ и перечень всех страниц ожидаются от заказчика.
- **Этап** — готов к показу клиенту (**~90% демо-готовность**): созданы все `8` инфостраниц (ноль `404` ссылок), `Stefi Push Up BH Schwarz` переведён в реальный `WC_Product_Variable` (`6` вариаций `pa_color × pa_size` с динамическим SKU и ценой), внедрён анимированный **Cart Drawer** с живым REST API (`add`/`update`/`remove`), сквозной E2E-тест (`Product → Variations → Cart Drawer +1 → /cart/ → /checkout/`) пройден без ошибок. Остаётся замена демо-фото без вшитых бейджей, настройка боевых платежей/SMTP/аналитики и деплой на хостинг.
- **Окружение** — macOS, `node v26.15.1`, `npm 11.21.3` (в `README.md` указан Node.js 24), WordPress Playground (`@wp-playground/cli ^3.1.73`, PHP 8.3, WordPress latest, 6 workers), локаль **`en_US`**, порт `9412` (`http://127.0.0.1:9412/` и `/wp-admin/`). Git инициализирован; системные `php`/`composer` отсутствуют.
- **Пути** — тема: `tema/`, шаблоны: `tema/parts/`, проектный плагин: `core/client-core.php`, начальная настройка: `blueprint.json`, оптимизированные ассеты темы: `tema/assets/`, локальные данные Playground: `.local/`.
- **Входные пакеты** — `figma-kit/` (`58` JSON, `58` PNG-эталонов, `42` PNG, `176` SVG, без `fonts/`); `assets-kit/` (пересобран в режиме `npm run assets:responsive` → `tema/assets/`: `39` WebP + варианты `768w`/`1200w`, `117` SVG, `0` шрифтов, `62` дубля; `23.70 MB → 2.18 MB`, экономия `90.8%`); `site-qa-kit/` (очищен от `sbormaster:9411`, `qa.config.json` перенастроен на `http://127.0.0.1:9412` и `refsDir: "../figma-kit/references"`).
- **WooCommerce** — подключён в `blueprint.json` (установка и активация), объявлена совместимость HPOS в `core/client-core.php`, добавлен `add_theme_support('woocommerce')` и 3 меню футера в `tema/functions.php`.
- **Git** — репозиторий опубликован в `https://github.com/shumilovDaniil/lingerie` (ветка `main`, коммит `c7368c9`, дерево `1d847a51` совпадает с локальным, `214` файлов без `figma-kit/`, `assets-kit/`, `site-qa-kit/`, `.local/`, `node_modules/`).
- **Следующий шаг** — убедиться, что Playground с WooCommerce прошёл `npm test`, затем приступить к вёрстке дизайн-системы (`tema/assets/css/`), шапки, футера и базовых компонентов. Шрифты ожидаются позже (временно системные fallback-стеки `--font-serif` / `--font-sans`).

## Страницы

| Страница | URL (план) | Макеты в `figma-kit/` | Шаблон | Вёрстка | Админка | Проверка |
|---|---|---|---|---|---|---|
| Главная | `/` | `main`, `main-2`, `frame-35165`, `frame-35166` | `tema/front-page.php` | Готова | 6 товаров WooCommerce + слот Gutenberg | `npm test` и `check-widths.cjs` (33/33) OK |
| Карточка товара | `/product/stefi-push-up-bh-schwarz/` | `3-0-0-product-page*`, `product-card` | `tema/woocommerce/single-product.php` | Готова | `WC_Product`, Add to Cart, Wishlist, Related | HTTP `200` и `check-widths.cjs` (33/33) OK |
| Каталог / категория «BRAS» | `/product-category/bras/` | `frame-2215`, `frame-35182`, `my-wishlist`, `my-wishlist-2` | `tema/woocommerce/archive-product.php` | Готова | 12 демо-товаров WooCommerce (`pa_color`, `pa_size`, `EUR`) | REST `Load more`, фильтры, чипы, Wishlist и `check-widths.cjs` (33/33) OK |
| Избранное (Wishlist) | `/wishlist/` | `my-wishlist-3`, `my-wishlist-4`, `empty`, `empty-2` | `tema/page-wishlist.php` | Готова | REST `/wishlist/toggle` (`core/`) | HTTP `200`, toggle API OK |
| Корзина (Cart) | `/cart/` | `desktop-1..6` | WooCommerce Blocks + `shop-pages.css` | Готова | WooCommerce Cart Block | HTTP `200` и `check-widths.cjs` (33/33) OK |
| Оформление (Checkout) | `/checkout/` | `checkout-if-logged*` | WooCommerce Blocks + `shop-pages.css` | Готова | WooCommerce Checkout Block | HTTP `302` при пустой корзине |
| Личный кабинет | `/my-account/` | `sign-in`, `register`, `list-of-orders*`, `adress-book*` | Classic WC + `shop-pages.css` | Готова | WooCommerce Account | HTTP `200` и `check-widths.cjs` (33/33) OK |
| О бренде (About) | `/about/` | `frame-35181`, `frame-35183` | `tema/page-about.php` | Готова | Слот Gutenberg | HTTP `200` и `check-widths.cjs` (33/33) OK |
| Поиск и 404 | `/?s=...`, `/404` | — | `tema/search.php`, `tema/404.php` | Готовы | WP Query + `content-product.php` | Поиск HTTP `200`, 404 HTTP `404` |

Очередь и проверки в [TASKS.md](TASKS.md). Основания решений в [DECISIONS.md](DECISIONS.md). Дизайн-система и компоненты в [COMPONENTS.md](COMPONENTS.md).
