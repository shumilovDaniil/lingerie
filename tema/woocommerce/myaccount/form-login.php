<?php
/**
 * Login / Register / Forgot Password screens matching Almerna Profile design.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.2.0
 */
defined('ABSPATH') || exit;

do_action('woocommerce_before_customer_login_form');

$initial_view = 'login';
if (isset($_GET['action']) && $_GET['action'] === 'register') {
    $initial_view = 'register';
} elseif (isset($_GET['action']) && $_GET['action'] === 'recover') {
    $initial_view = 'recover';
} elseif (!empty($_POST['register'])) {
    $initial_view = 'register';
}

$emblem = almerna_asset_img('img/image-23.webp', get_bloginfo('name'), ['class' => 'auth-card__emblem', 'loading' => 'eager']);
$bra_icon = '<svg class="auth-card__bra" viewBox="0 0 80 48" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M12 10v14M68 10v14M4 34c0 4 4 8 16 8s20-12 20-18c0 6 8 18 20 18s16-4 16-8M4 34c0-10 10-16 20-14s16 8 16 14M76 34c0-10-10-16-20-14s-16 8-16 14"></path></svg>';
?>
<div class="auth-shell" data-auth-shell data-initial-view="<?php echo esc_attr($initial_view); ?>">
    <div class="auth-card">
        <!-- 1. SIGN IN -->
        <section class="auth-view<?php echo $initial_view === 'login' ? ' is-active' : ''; ?>" data-auth-view="login">
            <?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <h2 class="auth-card__title">Members please<br>sign in</h2>

            <form class="woocommerce-form woocommerce-form-login login auth-form" method="post" novalidate>
                <?php do_action('woocommerce_login_form_start'); ?>

                <div class="auth-field">
                    <label for="username">E-mail</label>
                    <input type="text" class="input" name="username" id="username" autocomplete="username" placeholder="E-mail" value="<?php echo !empty($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required>
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <input type="password" class="input" name="password" id="password" autocomplete="current-password" placeholder="••••••••" required>
                </div>

                <?php do_action('woocommerce_login_form'); ?>

                <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
                <button type="submit" class="btn btn--primary btn--full" name="login" value="Sign In">Sign In</button>

                <button type="button" class="auth-link" data-auth-switch="recover">Forgot your password?</button>
                <div class="auth-divider">
                    <span>First time?</span>
                    <button type="button" class="auth-link auth-link--strong" data-auth-switch="register">Join Us now and get 10%</button>
                </div>

                <?php do_action('woocommerce_login_form_end'); ?>
            </form>
        </section>

        <!-- 2. REGISTER -->
        <section class="auth-view<?php echo $initial_view === 'register' ? ' is-active' : ''; ?>" data-auth-view="register">
            <?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <h2 class="auth-card__title">Be a part of<br>Almerna&rsquo;s club members</h2>

            <form method="post" class="woocommerce-form woocommerce-form-register register auth-form" <?php do_action('woocommerce_register_form_tag'); ?> novalidate>
                <?php do_action('woocommerce_register_form_start'); ?>
                <input type="hidden" name="almerna_register_form" value="1">

                <div class="auth-field">
                    <label for="reg_email">E-mail</label>
                    <input type="email" class="input" name="email" id="reg_email" autocomplete="email" placeholder="E-mail" value="<?php echo !empty($_POST['email']) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required>
                </div>

                <div class="auth-field">
                    <label for="reg_first_name">First Name</label>
                    <input type="text" class="input" name="billing_first_name" id="reg_first_name" autocomplete="given-name" placeholder="First Name" value="<?php echo !empty($_POST['billing_first_name']) ? esc_attr(wp_unslash($_POST['billing_first_name'])) : ''; ?>" required>
                </div>

                <div class="auth-field">
                    <label for="reg_last_name">Last Name</label>
                    <input type="text" class="input" name="billing_last_name" id="reg_last_name" autocomplete="family-name" placeholder="Last Name" value="<?php echo !empty($_POST['billing_last_name']) ? esc_attr(wp_unslash($_POST['billing_last_name'])) : ''; ?>" required>
                </div>

                <div class="auth-field">
                    <label for="reg_password">Password</label>
                    <input type="password" class="input" name="password" id="reg_password" autocomplete="new-password" placeholder="Create password (min 6 chars)" required>
                </div>

                <label class="auth-check">
                    <input type="checkbox" name="almerna_terms" value="1" required checked>
                    <span>By signing up you agree with our <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms &amp; Conditions</a> and <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>.</span>
                </label>

                <?php do_action('woocommerce_register_form'); ?>

                <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
                <button type="submit" class="btn btn--primary btn--full" name="register" value="Register">Register</button>

                <div class="auth-divider">
                    <span>Already a member?</span>
                    <button type="button" class="auth-link auth-link--strong" data-auth-switch="login">Sign In</button>
                </div>

                <?php do_action('woocommerce_register_form_end'); ?>
            </form>
        </section>

        <!-- 3. RECOVER STEP 1: FORGOT PASSWORD -->
        <section class="auth-view<?php echo $initial_view === 'recover' ? ' is-active' : ''; ?>" data-auth-view="recover">
            <?php echo $bra_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <h2 class="auth-card__title">Forgot your<br>password?</h2>
            <p class="auth-card__sub">Enter your Email. You will receive a link to create a new password by email.</p>

            <form class="auth-form" data-recover-form data-endpoint="<?php echo esc_url(rest_url('almerna/v1/auth/recover')); ?>" novalidate>
                <div class="auth-field">
                    <label for="recover_email">E-mail</label>
                    <input type="email" class="input" name="email" id="recover_email" autocomplete="email" placeholder="E-mail" required>
                </div>
                <p class="newsletter-form__status" data-recover-status role="status" aria-live="polite"></p>
                <button type="submit" class="btn btn--primary btn--full">Reset Password</button>
                <button type="button" class="auth-link" data-auth-switch="login">Sign In</button>
            </form>
        </section>

        <!-- 4. RECOVER STEP 2: EMAIL SENT -->
        <section class="auth-view" data-auth-view="recover-sent">
            <?php echo $bra_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <h2 class="auth-card__title">Password recovery email<br>has been sent!</h2>
            <p class="auth-card__sub" data-recover-sent-msg>An email with a link to reset your password was sent to your address. Please wait a few minutes before initiating another request.</p>
            <button type="button" class="btn btn--outline btn--full" data-recover-resend disabled>Resend in 60s</button>
            <button type="button" class="auth-link" data-auth-switch="login">Back to Sign In</button>
        </section>
    </div>
</div>

<?php do_action('woocommerce_after_customer_login_form'); ?>
