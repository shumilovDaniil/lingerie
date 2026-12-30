# Шаблоны, хуки и совместимость WooCommerce

## 1. Минимальная поддержка темы

```php
add_action('after_setup_theme', function () {
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 784,
        'single_image_width'    => 1000,
        'product_grid'          => [
            'default_rows'    => 4,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ],
    ]);
});
```

Размеры миниатюр синхронизируй с реальным соотношением сторон карточек (`49:61` для текущего макета) через `woocommerce_get_image_size_thumbnail` или настройки медиатеки, чтобы избежать размытия и скачков CLS.

## 2. Иерархия шаблонов и предпочтительные правки

| Экран | Шаблон в теме (`tema/woocommerce/...`) | Когда переопределять |
|---|---|---|
| Архив магазина / каталога | `archive-product.php` | Кастомная обёртка, тулбар фильтров, `Load more` |
| Категория товаров | `taxonomy-product_cat.php` (по умолчанию вызывает `archive-product.php`) | Только если категория структурно отличается от каталога |
| Карточка в сетке | `content-product.php` | Полностью своя БЭМ-разметка (фото, бейдж, сердце, цена) |
| Обёртки цикла | `loop/loop-start.php`, `loop/loop-end.php` | Переход на CSS Grid без лишних стилей floats/columns |
| Карточка товара | `single-product.php`, `content-single-product.php` | Своя сетка галереи, аккордеоны, размерная сетка |
| Корзина (классическая) | `cart/cart.php`, `cart/cart-empty.php` | Кастомная вёрстка строк и пустого состояния |
| Оформление (классическое) | `checkout/form-checkout.php` | Перекомпоновка секций; поля меняй фильтром `woocommerce_checkout_fields` |
| Личный кабинет | `myaccount/my-account.php` | Навигация и сетка дашборда |
| Уведомления | `notices/error.php`, `notices/success.php`, `notices/notice.php` | Только при необходимости единого визуального стиля |

## 3. HPOS (High-Performance Order Storage)

В главном файле проектного плагина (`core/client-core.php`):

```php
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
            'custom_order_tables',
            __FILE__,
            true
        );
    }
});
```

Правила:
- Всегда используй `wc_get_order($order_id)` вместо `get_post($order_id)`.
- Метаданные заказа: `$order->get_meta('_key')`, `$order->update_meta_data('_key', $val)`, `$order->save()`.
- Запросы по заказам: `wc_get_orders([...])` вместо `WP_Query` с `post_type => 'shop_order'`.

## 4. WooCommerce Blocks vs Classic

- Блочные `Cart` и `Checkout` (по умолчанию в свежих версиях WooCommerce) стилизуются через CSS custom properties / theme.json и расширяются через Store API и Slot/Fill.
- Классические шорткоды `[woocommerce_cart]` и `[woocommerce_checkout]` поддерживают PHP-хуки и переопределение `tema/woocommerce/cart/*` и `checkout/*`.
- Выбор режима зафиксируй в `DECISIONS.md` до вёрстки корзины и чекаута.

## 5. Чек-лист проверки шаблонов

1. У каждого переопределённого шаблона в шапке есть корректный `@version`.
2. В «WooCommerce → Статус → Шаблоны» нет предупреждений `outdated`.
3. Сохранены `woocommerce_before_main_content` / `woocommerce_after_main_content` (или осознанно заменены без потери SEO/уведомлений).
4. `wc_print_notices()` выводится на каталоге, карточке товара, корзине, чекауте и в аккаунте.
