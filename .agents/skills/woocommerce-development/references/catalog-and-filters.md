# Каталог, фильтры, пагинация и избранное

## 1. Фильтрация без платных плагинов

Используй стандартные GET-параметры WooCommerce и расширяй основной запрос через `woocommerce_product_query`:

- Цвет: `?filter_color=black,nude` (`pa_color`, `query_type_color=or|and`)
- Размер: `?filter_size=30b,30c` (`pa_size`)
- Стиль/фасон: `?filter_style=push-up` (`pa_style`)
- Цена: `?min_price=60&max_price=100`
- Сортировка: `?orderby=price` (`price`, `price-desc`, `date`, `popularity`, `menu_order`)
- Вид сетки (только UI): cookie или `?view=grid-1|grid-2` (валидировать по белому списку)

Для `active-filters`:
- Строй чипы строго из **разрешённых** параметров и реально существующих термов.
- Для каждого чипа генерируй URL с удалением только этого значения (`remove_query_arg` / пересборка массива).
- Кнопка `CLEAR ALL` ведёт на чистый URL текущей категории (`get_term_link($term)` или `wc_get_page_permalink('shop')`).
- При 0 активных фильтров не рендери пустой контейнер чипов.

## 2. Кнопка `Load more` (progressive enhancement)

1. В шаблоне выводи стандартную `<nav class="woocommerce-pagination">` со ссылками `/page/2/` (нужна для SEO и работы без JS).
2. При включённом JS перехватывай клик по `Load more`, запрашивай следующую страницу через REST endpoint в `core/` (с валидацией категории, фильтров, `orderby`, `page`), добавляй HTML карточек в сетку, обновляй `data-next-page` и историю URL при необходимости.
3. Показывай состояние загрузки (`aria-busy="true"`, disabled) и сообщение при ошибке сети.
4. Когда достигнута последняя страница (`page >= max_num_pages`), скрывай кнопку.

## 3. Карточка товара (`content-product.php`)

- Бейджи:
  - `New!` — по сроку публикации (например, последние 30 дней) или метаполю/метке `new` (зафиксировать правило в `DECISIONS.md`).
  - Промо-бейдж (`3 for $30` и т.п.) — метаполе товара/метки акции; если пусто, блок не выводится.
- Цена:
  - Обычная: один элемент.
  - Акционная: пара «старая цена (`<del>`) + новая цена (`<ins>`, цвет `--color-sale`)».
  - Вариативный товар с разными ценами: диапазон через `wc_format_price_range()` или минимальная цена по правилам ТЗ.
- Изображение:
  - Выводи `$product->get_image('woocommerce_thumbnail', ['loading' => 'lazy'])` — для первых 3 карточек первого экрана допустимо `loading="eager"` / `fetchpriority="high"`.
  - Если изображения нет, используй `wc_placeholder_img()` в том же контейнере `aspect-ratio`.
- Избранное:
  - Кнопка `<button type="button" data-wishlist-toggle data-product-id="...">` с `aria-pressed="true|false"` и понятным `aria-label`.

## 4. Избранное (Wishlist)

- Не ставь платный плагин без согласования. Базовый лёгкий Wishlist можно вынести в `core/`:
  - Гость: cookie/localStorage с массивом целочисленных ID (лимит, например, 50).
  - Авторизованный пользователь: `user_meta` `_almerna_wishlist`.
  - Страница `/wishlist/`: получает товары через `wc_get_products(['include' => $ids, 'status' => 'publish', 'limit' => -1])`, переиспользуя ту же карточку `content-product.php`.
  - При пустом списке: аккуратное empty-state сообщение и ссылка в каталог.
  - Обновление счётчика в шапке (`header-wishlist-count`) при переключении.
