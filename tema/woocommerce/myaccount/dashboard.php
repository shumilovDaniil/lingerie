<?php
/**
 * My Account Dashboard: MY DETAILS + MY SIZES (matching Almerna Profile design).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */
defined('ABSPATH') || exit;

$uid = get_current_user_id();
$user = wp_get_current_user();

$first_name = (string) get_user_meta($uid, 'first_name', true);
$last_name  = (string) get_user_meta($uid, 'last_name', true);
$email      = (string) ($user->user_email ?? '');
$optin      = get_user_meta($uid, '_almerna_marketing_optin', true) === '1';
$b_month    = (string) get_user_meta($uid, '_almerna_birth_month', true);
$b_day      = (int) get_user_meta($uid, '_almerna_birth_day', true);
$bra_band   = (string) (get_user_meta($uid, '_almerna_bra_band', true) ?: '30');
$bra_cup    = (string) (get_user_meta($uid, '_almerna_bra_cup', true) ?: 'C');
$underwear  = (string) (get_user_meta($uid, '_almerna_underwear_size', true) ?: 'M');

$months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
$bands  = ['28', '30', '32', '34', '36', '38', '40'];
$cups   = ['A', 'B', 'C', 'D', 'DD', 'E', 'F'];
$unders = ['XS', 'S', 'M', 'L', 'XL'];
?>
<form method="post" class="profile-form">
    <?php wp_nonce_field('almerna_save_profile', 'almerna_profile_nonce'); ?>
    <input type="hidden" name="almerna_save_profile" value="1">

    <div class="profile-grid">
        <section class="profile-col">
            <h2 class="profile-col__title">My Details</h2>

            <div class="profile-row-2">
                <div class="auth-field">
                    <label for="prof_first_name">First Name</label>
                    <input id="prof_first_name" class="input" type="text" name="first_name" value="<?php echo esc_attr($first_name); ?>" placeholder="First Name">
                </div>
                <div class="auth-field">
                    <label for="prof_last_name">Last Name</label>
                    <input id="prof_last_name" class="input" type="text" name="last_name" value="<?php echo esc_attr($last_name); ?>" placeholder="Last Name">
                </div>
            </div>

            <div class="auth-field">
                <label for="prof_email">E-mail</label>
                <input id="prof_email" class="input" type="email" name="account_email" value="<?php echo esc_attr($email); ?>" placeholder="E-mail" required>
            </div>

            <label class="auth-check">
                <input type="checkbox" name="marketing_optin" value="1" <?php checked($optin); ?>>
                <span>Send me e-mail notifications and exclusive offers</span>
            </label>

            <div class="profile-subsection">
                <span class="profile-subsection__label">Birthday</span>
                <div class="profile-row-2">
                    <select class="input" name="birth_month" aria-label="Birth month">
                        <option value="">Month</option>
                        <?php foreach ($months as $m): ?>
                            <option value="<?php echo esc_attr($m); ?>" <?php selected($b_month, $m); ?>><?php echo esc_html($m); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="input" name="birth_day" aria-label="Birth day">
                        <option value="">Day</option>
                        <?php for ($d = 1; $d <= 31; $d++): ?>
                            <option value="<?php echo $d; ?>" <?php selected($b_day, $d); ?>><?php echo $d; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <p class="profile-hint">Enter your birthday to enjoy surprise gifts all year round.</p>
            </div>
        </section>

        <section class="profile-col">
            <h2 class="profile-col__title">My Sizes</h2>

            <div class="profile-subsection">
                <span class="profile-subsection__label">Bra Size</span>
                <div class="profile-row-2">
                    <select class="input" name="bra_band" aria-label="Bra band size">
                        <?php foreach ($bands as $b): ?>
                            <option value="<?php echo esc_attr($b); ?>" <?php selected($bra_band, $b); ?>><?php echo esc_html($b); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="input" name="bra_cup" aria-label="Bra cup size">
                        <?php foreach ($cups as $c): ?>
                            <option value="<?php echo esc_attr($c); ?>" <?php selected($bra_cup, $c); ?>><?php echo esc_html($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="profile-hint">Need help? Go to <a href="<?php echo esc_url(home_url('/fitting-room/')); ?>">Fitting Room</a></p>
            </div>

            <div class="profile-subsection">
                <label class="profile-subsection__label" for="prof_underwear">Underwear</label>
                <select id="prof_underwear" class="input" name="underwear_size">
                    <?php foreach ($unders as $u): ?>
                        <option value="<?php echo esc_attr($u); ?>" <?php selected($underwear, $u); ?>><?php echo esc_html($u); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </section>
    </div>

    <div class="profile-actions">
        <button type="submit" class="btn btn--primary">Save Details</button>
    </div>
</form>
