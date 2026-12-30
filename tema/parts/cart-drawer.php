<?php
defined('ABSPATH') || exit;
?>
<div class="cart-drawer"
     data-cart-drawer
     data-cart-get="<?php echo esc_url(rest_url('almerna/v1/cart')); ?>"
     data-cart-add="<?php echo esc_url(rest_url('almerna/v1/cart/add')); ?>"
     data-cart-update="<?php echo esc_url(rest_url('almerna/v1/cart/update')); ?>"
     data-cart-remove="<?php echo esc_url(rest_url('almerna/v1/cart/remove')); ?>"
     data-cart-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>"
     role="dialog"
     aria-modal="true"
     aria-label="Shopping cart"
     aria-hidden="true">
    <div class="cart-drawer__backdrop" data-cart-close></div>
    <div class="cart-drawer__panel">
        <div class="cart-drawer__head">
            <h2 class="cart-drawer__title">Your Bag (<span data-cart-drawer-count>0</span>)</h2>
            <button type="button" class="icon-btn" data-cart-close aria-label="Close cart">
                <?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>

        <div class="cart-drawer__body" data-cart-body>
            <p class="cart-drawer__status" data-cart-status role="status" aria-live="polite"></p>
            <div class="cart-drawer__items" data-cart-items></div>
            <div class="cart-drawer__empty" data-cart-empty hidden>
                <p>Your bag is currently empty.</p>
                <a class="btn btn--primary" href="<?php echo esc_url(almerna_get_shop_url()); ?>">Continue Shopping</a>
            </div>
        </div>

        <div class="cart-drawer__foot" data-cart-foot hidden>
            <div class="cart-drawer__subtotal">
                <span>Subtotal</span>
                <strong data-cart-subtotal>0,00 &euro;</strong>
            </div>
            <p class="cart-drawer__note">Free shipping &amp; returns calculated at checkout.</p>
            <div class="cart-drawer__actions">
                <a class="btn btn--outline btn--full" href="<?php echo esc_url(almerna_get_cart_url()); ?>">View Cart</a>
                <a class="btn btn--primary btn--full" href="<?php echo esc_url(function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/')); ?>">Checkout</a>
            </div>
        </div>
    </div>
</div>
