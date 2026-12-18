<?php
defined( 'ABSPATH' ) || exit;

add_shortcode( 'jsd_serviceability', function () {
    $input_id = wp_unique_id( 'jsd-serviceability-pin-' );
    ob_start();
    ?>
    <div class="serviceability" data-pin-scope>
        <span class="serviceability__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
        </span>
        <div class="serviceability__copy">
            <h3>Check delivery to your PIN code</h3>
            <p>We deliver across all Indian states and union territories. Enter your 6-digit PIN to validate it. Courier serviceability is confirmed before dispatch.</p>
        </div>
        <form class="pin-form" data-pin-form novalidate>
            <label class="sr-only" for="<?php echo esc_attr( $input_id ); ?>">PIN code</label>
            <input id="<?php echo esc_attr( $input_id ); ?>" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN" autocomplete="postal-code">
            <button class="btn btn--primary" type="submit">Check</button>
        </form>
        <p class="pin-message" data-pin-message aria-live="polite"></p>
    </div>
    <?php
    return ob_get_clean();
} );
