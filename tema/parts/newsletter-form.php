<?php
defined('ABSPATH') || exit;
?>
<form class="newsletter-form"
      data-newsletter-form
      data-endpoint="<?php echo esc_url(rest_url('almerna/v1/newsletter')); ?>"
      data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>"
      novalidate>
    <div class="newsletter-form__row">
        <label class="visually-hidden" for="footer-newsletter-email">Email address</label>
        <input id="footer-newsletter-email"
               class="newsletter-form__input"
               type="email"
               name="email"
               placeholder="E-mail"
               autocomplete="email"
               required>
        <button type="submit" class="newsletter-form__submit" aria-label="Subscribe">
            <?php echo almerna_icon('arrow-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </button>
    </div>
    <p class="newsletter-form__status" data-newsletter-status role="status" aria-live="polite"></p>
    <p class="newsletter-form__consent">
        By signing up you agree with our <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms &amp; Conditions</a> and <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>. To opt out, click Unsubscribe in our emails.
    </p>
</form>
