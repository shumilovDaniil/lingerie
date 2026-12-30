# Карта компонентов

> Актуализировано по полной выгрузке `figma-kit/` (`58` фреймов, `42` исходных PNG → `39` уникальных WebP + адаптивные варианты `768w`/`1200w`, `176` исходных SVG → `117` уникальных SVG, `62` дубля удалено). Язык сайта: **`en_US`**. Платформа: **WooCommerce** (HPOS).

## Дизайн-система

### Цвета и состояния (из `figma-kit/design-tokens.json`, 38 цветов)

| Токен | Значение | Встречаемость | Применение |
|---|---|---|---|
| `--color-ink` | `#111113` | 514 | Основной текст, меню, заголовки колонок футера, активные крошки |
| `--color-black` | `#000000` | 462 | H1, primary-кнопки, топ-полоса, разделитель тулбара, иконки |
| `--color-white` | `#FFFFFF` | 412 | Основной фон, модалки, бейджи, текст на тёмных кнопках |
| `--color-text-muted` | `#666666` | 187 | Описания категорий/товаров, подписи полей |
| `--color-footer-muted` | `#999999` | 154 | Копирайт, плейсхолдеры, неактивные подписи |
| `--color-text-secondary` | `#393939` | 96 | Вторичный текст, иконки |
| `--color-surface-subtle` | `#F9F9F9` | 85 | Светлые подложки карточек/полей/секций |
| `--color-border-strong` | `#B2B2B2` | 66 | Границы неактивных контролов |
| `--color-breadcrumb` | `#B3B3B3` | 62 | Неактивные хлебные крошки |
| `--color-black-soft` | `#0D0D0D` | 61 | Тёмные акценты/фоны |
| `--color-price-muted` | `#929292` | 50 | Обычная цена товара (mobile) |
| `--color-nav-sale` | `#9E9789` | 33 | Акцент `SALE`, тёплый нейтральный |
| `--color-price-old` | `#828282` | 32 | Старая цена товара |
| `--color-border` | `#E5E5E5` | 32 | Тонкие границы, линии разделителей |
| `--color-sale` | `#BD3735` | 25 | Акционная цена, ошибки валидации |
| `--color-overlay-ink` | `rgba(17, 17, 19, 0.7)` | 20 | Оверлей модалок / подложка поверх фото |
| `--color-surface-warm` | `#FAFAF9` / `#ECEAE7` | 20 / 4 | Мягкие фоновые секции |
| `--color-divider` | `#CCCCCC` / `#A3A3A3` / `#A7A7A7` | 10–11 | Разделители и disabled-состояния |
| `--color-dark-surface` | `#333333` / `#282828` | 8 / 2 | Тёмные hover/акценты |
| `--color-overlay-dark` | `rgba(0, 0, 0, 0.47)` | 4 | Затемнение backdrop дроверов и попапов |

### Типографика (`figma-kit/typography.json`, 44 стиля)

> **Статус шрифтов:** во всех записях `family: null`, папка `figma-kit/fonts/` отсутствует. Используем CSS-переменные `--font-serif` (заголовки, названия товаров, цены, editorial-блоки) и `--font-sans` (UI, меню, формы, фильтры, футер) с системными fallback-шрифтами. После получения файлов пересоберём `assets-kit` и подключим `tema/assets/fonts.css`.

| Уровень | Токен / размер | Назначение |
|---|---|---|
| Display / Hero | `104px` (`t29`), `81px` (`t43`), `68px/88px` (`t16`), `63px/82px` (`t24`) | Крупные заголовки главной и декоративные акценты |
| H1 | `48px/64px` (`t19`, desktop), `36px/52px` (`t20`, mobile), `40px/56px` (`t17`) | Заголовки страниц, категорий, карточки товара |
| H2 | `32px/48px` (`t30`), `26px/40px` (`t5`), `24px/40px` (`t37`) | Заголовки секций |
| Product Title | `22px/32px` (`t13`, desktop / mobile 1-col), `14px/22px` (`t12`, mobile 2-col) | Названия товаров в карточках |
| Price | `16px/22px` (`t1`, desktop), `14px/20px` (`t3`, mobile 2-col) | Обычная, старая и акционная цена |
| Body | `16px/24px` (`t6`), `14px/20px` (`t14`), `14px/24px` (`t38`) | Основной текст, описания, ссылки футера |
| UI / Controls | `14px/20px bold` (`t3`), `13px/17px bold` (`t33`), `12px/16px` (`t2`, `t21`) | Кнопки, фильтры, чипы, крошки, бейджи |
| Micro / Nav | `11px/16px` (`t26`), `11px/160%` (`t11`), `10px/16px` (`t7`), `10px/10px` (`t39`/`t25`) | Меню, верхняя полоса, подписи |

### Контейнеры, сетка, радиусы, тени

- **Desktop:** `1440px` (основной контент `1224px` при полях `108px`; `3` колонки каталога по `392px`, `gap: 24px`).
- **Mobile:** `360px` (контент `320px`, поля `20px`; каталог `2` колонки по `152px`, `gap: 16px` по умолчанию + переключатель на `1` колонку `318px`).
- **Радиусы:** `10px` (модалки/карточки/инпуты), `2px` (кнопки/бейдж/инпуты), `110px` / `90px` / `70px` / `65px` / `160px` (чипы, круглые кнопки, свотчи), `30px 30px 0 0` / `16px 16px 0 0` / `8px 8px 0 0` (bottom sheets на mobile).
- **Тени:** отсутствуют (`shadows: []`).

## Карта компонентов

### Базовые элементы
- `Logo` (`tema/parts/logo.php`) — `custom_logo` / оптимизированный `image-20.webp` (шапка) и `image-23.webp` / `image-24.webp` (эмблема футера).
- `Icon` (`tema/inc/icons.php`) — единый справочник SVG из `tema/assets/icons/` (семантическая дедупликация 117 иконок).
- `Button` — Primary (`#000`), Secondary / Outline, Text link, состояния hover/focus/disabled/loading.
- `ProductBadge` — `New!`, промо-бейдж (`3 for $30` и др.), скрывается при пустом значении.
- `WishlistToggle` — кнопка-сердце (`aria-pressed`), работает через `core/` (cookie/localStorage для гостей, `user_meta` для авторизованных).
- `FilterChip` — текстовый чип и цветовой свотч с `×` + `CLEAR ALL`.
- `FormField` — Input, Password (toggle), Select, Checkbox, Radio, состояния focus/error/disabled.
- `Modal` / `Drawer` / `BottomSheet` — единый доступный компонент (focus trap, `Escape`, возврат фокуса, `aria-modal="true"`).

### Общие секции и магазинные компоненты
| Компонент | Страницы | Источник данных WP / WooCommerce | Шаблон / путь (план) |
|---|---|---|---|
| `AnnouncementBar` | Все | Опция темы (текст + ссылка) | `tema/header.php` |
| `SiteHeader` | Все | Меню `primary`, WooCommerce (поиск, wishlist-счётчик, аккаунт, мини-корзина), переключатель страны/валюты (`visit`) | `tema/header.php`, `tema/parts/mobile-menu.php` |
| `SiteFooter` | Все | Меню `footer_main`, `footer_info`, `footer_company`, соцсети, копирайт (`wp_date('Y')`), `NewsletterForm` | `tema/footer.php` |
| `Breadcrumbs` | Внутренние | `woocommerce_breadcrumb()` | `tema/parts/breadcrumbs.php` |
| `ProductCard` | Главная, Каталог, Wishlist, Похожие | `WC_Product` (`wc_get_product()`), `aspect-ratio: 49/61`, бейджи, `WishlistToggle`, цена/скидка | `tema/woocommerce/content-product.php` |
| `CatalogToolbar` | Каталог | Глобальные атрибуты `pa_color`, `pa_size`, `pa_style`, `min_price`/`max_price`, `orderby`, `view` (`1`/`2`) | `tema/parts/catalog-toolbar.php` |
| `QuickViewModal` | Каталог, Главная | REST endpoint `core/` по `product_id`, выбор вариаций, Add to Cart | `tema/parts/quick-view.php` |
| `CartDrawer` | Все | WooCommerce Cart / Store API (товары, количество, удаление, пустое состояние, доставка) | `tema/parts/cart-drawer.php` |
| `SizePickerSheet` | Товар, Quick View | Атрибуты `pa_band_size` / `pa_cup_size` / `One Size`, ссылка на Size Guide | `tema/parts/size-picker.php` |
| `AuthPromptModal` | Wishlist (гость) | Модалка входа/регистрации (`add-no-signed*`) | `tema/parts/auth-modal.php` |
| `LocalePopup` | Все | Выбор страны/валюты/языка (`visit.json`) | `tema/parts/locale-modal.php` |

## Покрытие макетов (58 страниц)

| Раздел / URL (план) | Фреймы `figma-kit/pages/` | Эталоны QA (`../figma-kit/references/`) | Шаблон WP / WooCommerce |
|---|---|---|---|
| Главная (`/`) | `main`, `main-2`, `frame-35165` (1440), `frame-35166` (360) | `main.png`, `frame-35166.png` | `tema/front-page.php` |
| Каталог (`/product-category/bras/`) | `frame-2215` (1440 v2), `frame-35182` (1440 v1), `my-wishlist` (360 2-col), `my-wishlist-2` (360 1-col), моб. фильтры `frame-35176/35177`, черновики `android-19/20` | `frame-2215.png`, `my-wishlist.png` | `tema/woocommerce/archive-product.php` |
| Карточка товара (`/product/.../`) | `3-0-0-product-page`, `3-0-0-product-page-2/3` (1440), `product-card`, `fixed-button`, `frame-2090` (360), размеры `bolshaya`, `universal`, `1-raz-r`, `android-21/22/23` | `3-0-0-product-page.png`, `product-card.png` | `tema/woocommerce/single-product.php` |
| Quick View (модалка) | `quickview-frame`, `quickview-frame-2` (1032×696) | `quickview-frame.png` | `tema/parts/quick-view.php` |
| Корзина (drawer + `/cart/`) | `desktop-1..6` (1440: с товарами, пустая, детали доставки) | `desktop-1.png`, `desktop-3.png` | `tema/parts/cart-drawer.php` + WooCommerce Cart |
| Checkout (`/checkout/`) | `checkout-if-logged`, `checkout-if-logged-2..5` (1440: шаги и состояния) | `checkout-if-logged-3.png` | WooCommerce Checkout (режим уточнить: Classic vs Blocks) |
| Wishlist (`/wishlist/`) | `my-wishlist-3` (1440), `empty` (1440), `my-wishlist-4` (360), `empty-2` (360), `add-no-signed*` | `my-wishlist-3.png`, `my-wishlist-4.png` | `tema/page-wishlist.php` + `core/` |
| Авторизация (`/my-account/`) | `sign-in`, `register`, `recover`, `recover-2`, `recover-3` (1440) | `sign-in.png`, `register.png` | `tema/woocommerce/myaccount/form-login.php` |
| ЛК: заказы и адреса | `list-of-orders-detailed-1-1*`, `adress-book-1-1` (1440) | `list-of-orders-detailed-1-1.png`, `adress-book-1-1.png` | `tema/woocommerce/myaccount/*` |
| О бренде (`/about/`) | `frame-35181` (1577), `frame-35183` (360) | `frame-35183.png` | `tema/page-about.php` / Gutenberg |
| Выбор страны (попап) | `visit`, `visit-2` (1440) | `visit.png` | `tema/parts/locale-modal.php` |

## Оставшиеся пробелы и допущения

1. **Шрифты:** ждём файлы/названия от пользователя (пока `--font-serif` / `--font-sans` системные fallback-стеки).
2. **Нет отдельных `360px`-макетов** для Checkout, Cart, My Account и Auth — адаптируем в единой дизайн-системе.
3. **Нет макетов** Thank you, Search results, 404 и текстовых инфостраниц (`Payments`, `Shipping & Delivery`, `Returns`, `Terms & Conditions`, `Privacy Policy`, `Contact`, `Fitting Room`) — делаем на едином типовом шаблоне WP/Gutenberg.
4. **Неанглийские строки в макетах** (`Заключение покупки`, `О нас`, `Реквизиты`, `Контакты`, `Ваша корзина пока пуста`, `Доставка 1-2 дня`, `Selecteer uw verzendbestemming`, `Save and Go Shoppinng`) — ставим аккуратные английские значения, редактируемые через админку WP.
5. **Служебные файлы в экспорте** (`1×1` PNG, обрезки `32×390`, `image-2021-07-03-10-28-03-1.webp`) — в шаблонах не используем.
