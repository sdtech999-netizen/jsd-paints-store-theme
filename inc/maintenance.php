<?php
defined( 'ABSPATH' ) || exit;

function jsd_is_maintenance_active() {
    $enabled = '0' !== (string) get_option( 'jsd_maintenance_mode', '1' );
    return (bool) apply_filters( 'jsd_maintenance_mode_enabled', $enabled );
}

function jsd_maintenance_bypass() {
    if ( defined( 'WP_CLI' ) && WP_CLI ) {
        return true;
    }
    if ( is_admin() ) {
        return true;
    }
    if ( is_user_logged_in() ) {
        $capability = apply_filters( 'jsd_maintenance_bypass_capability', 'manage_options' );
        if ( current_user_can( $capability ) || current_user_can( 'manage_woocommerce' ) ) {
            return true;
        }
    }
    return false;
}

function jsd_render_maintenance_page() {
    $logo_url = function_exists( 'jsd_media_url' ) ? jsd_media_url( 'jsd-logo.webp', 'full' ) : '';
    $login_url = wp_login_url( home_url( '/' ) );
    $year      = gmdate( 'Y' );
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Site in Development &middot; JSD Paints</title>
    <style>
        :root {
            --cobalt: #0b5cab;
            --ink: #15263b;
            --muted: #64748b;
            --line: #e2e8f0;
            --tint: #f4f7fb;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100%; }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            background:
                radial-gradient(circle at 15% 10%, rgba(11, 92, 171, 0.10), transparent 40%),
                radial-gradient(circle at 85% 90%, rgba(247, 183, 51, 0.16), transparent 42%),
                var(--tint);
            color: var(--ink);
            font-family: "Manrope", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
        }
        .dev-card {
            width: min(620px, 100%);
            padding: clamp(28px, 6vw, 48px);
            border: 1px solid var(--line);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 60px -32px rgba(15, 35, 60, 0.35);
            text-align: center;
        }
        .dev-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .dev-logo img {
            display: block;
            width: auto;
            max-width: 170px;
            max-height: 64px;
            object-fit: contain;
        }
        .dev-logo span {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--cobalt);
            letter-spacing: -0.02em;
        }
        .dev-pill {
            display: inline-block;
            margin: 0 auto 14px;
            padding: 6px 12px;
            border: 1px solid #f0d68a;
            border-radius: 999px;
            background: #fff8e6;
            color: #7a5300;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        h1 {
            margin: 0 0 12px;
            font-family: "Sora", "Manrope", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: clamp(1.65rem, 5vw, 2.35rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }
        p {
            margin: 0 auto;
            max-width: 46ch;
            color: var(--muted);
            font-size: 0.98rem;
        }
        .dev-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 26px;
        }
        .dev-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid var(--cobalt);
            border-radius: 10px;
            background: var(--cobalt);
            color: #fff;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.18s ease, border-color 0.18s ease;
        }
        .dev-btn:hover { background: #084a8c; border-color: #084a8c; }
        .dev-btn--ghost {
            border-color: var(--line);
            background: #fff;
            color: var(--ink);
        }
        .dev-btn--ghost:hover {
            border-color: var(--cobalt);
            background: #f4f9ff;
            color: var(--cobalt);
        }
        .dev-foot {
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 0.72rem;
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition-duration: 0.01ms !important; }
        }
    </style>
</head>
<body>
    <main class="dev-card" role="main">
        <div class="dev-logo">
            <?php if ( $logo_url ) : ?>
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="JSD Paints">
            <?php else : ?>
                <span>JSD Paints</span>
            <?php endif; ?>
        </div>
        <span class="dev-pill">Site in Development</span>
        <h1>We&rsquo;re building something better.</h1>
        <p>The JSD Paints online store is currently under development and will be available again soon. Thank you for your patience.</p>
        <div class="dev-actions">
            <?php if ( current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' ) ) : ?>
                <a class="dev-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Open storefront</a>
            <?php endif; ?>
            <a class="dev-btn dev-btn--ghost" href="<?php echo esc_url( $login_url ); ?>">Admin login</a>
        </div>
        <div class="dev-foot">&copy; <?php echo esc_html( $year ); ?> JSD Paints</div>
    </main>
</body>
</html>
    <?php
}

add_action( 'template_redirect', function () {
    if ( ! jsd_is_maintenance_active() || jsd_maintenance_bypass() ) {
        return;
    }
    if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) {
        return;
    }

    status_header( 503 );
    nocache_headers();
    header( 'Retry-After: 3600' );
    header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
    header( 'Content-Type: text/html; charset=utf-8' );

    jsd_render_maintenance_page();
    exit;
}, 0 );
