<?php
/**
 * Plugin Name: Lido — <?php echo esc_html( label( 'Tryb wakacyjny / publiczny podgląd', 'Urlaubsmodus', 'Vacation mode' ) ); ?>
 * Description: Ręczna blokada składania zamówień i płatności z zachowaniem koszyka i formularza kasy.
 * Version: 1.0.2
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 */
namespace Lido\PublicznyPodglad;
defined( 'ABSPATH' ) || exit;

const OPTION = 'lido_publiczny_podglad_enabled';
function message() {
    $strings = array(
        'pl' => 'Tryb wakacyjny. Katalog i koszyk pozostają dostępne. Składanie zamówień i płatności są wstrzymane.',
        'de' => 'Urlaubsmodus. Katalog und Warenkorb sind verfügbar. Bestellungen und Zahlungen pausieren.',
        'en' => 'Vacation mode. You can browse the catalogue and use the cart. Orders and payments are paused.',
    );
    return $strings[ \CommunityStore\Lido\language() ];
}
function label( $pl, $de, $en ) {
    return array( 'pl' => $pl, 'de' => $de, 'en' => $en )[ \CommunityStore\Lido\language() ];
}

function active() {
    return 'yes' === get_option( OPTION, 'no' );
}

add_action( 'admin_menu', function () {
    add_submenu_page( 'woocommerce', label( 'Tryb wakacyjny', 'Urlaubsmodus', 'Vacation mode' ), label( 'Tryb wakacyjny', 'Urlaubsmodus', 'Vacation mode' ), 'manage_woocommerce', 'lido-tryb-wakacyjny', __NAMESPACE__ . '\\settings' );
} );

function settings() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( label( 'Tryb wakacyjny / publiczny podgląd', 'Urlaubsmodus', 'Vacation mode' ) ); ?></h1>
        <?php if ( isset( $_GET['saved'] ) ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( label( 'Zapisano tryb.', 'Einstellung gespeichert.', 'Setting saved.' ) ); ?></p></div>
        <?php endif; ?>
        <p><?php echo esc_html( label( 'Po włączeniu klienci mogą oglądać całą witrynę i produkty, dodawać produkty do koszyka oraz przechodzić do kasy i testować formularz. Złożenie zamówienia i uruchomienie płatności są zablokowane.', 'Bei aktiviertem Urlaubsmodus bleiben Katalog und Warenkorb verfügbar. Bestellungen und Zahlungen pausieren.', 'When enabled, the catalogue and cart stay available. Orders and payments are paused.' ) ); ?></p>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="lido_save_publiczny_podglad">
            <?php wp_nonce_field( 'lido_save_publiczny_podglad' ); ?>
            <table class="form-table"><tr>
                <th scope="row"><?php echo esc_html( label( 'Status sprzedaży', 'Verkaufsstatus', 'Sales status' ) ); ?></th><td><label>
                    <input type="checkbox" name="enabled" value="yes" <?php checked( active() ); ?>>
                    <?php echo esc_html( label( 'Włącz tryb wakacyjny i zablokuj nowe zamówienia oraz płatności', 'Urlaubsmodus einschalten und neue Bestellungen und Zahlungen pausieren', 'Enable vacation mode and pause new orders and payments' ) ); ?>
                </label></td>
            </tr></table>
            <?php submit_button( label( 'Zapisz tryb', 'Einstellung speichern', 'Save setting' ) ); ?>
        </form>
    </div>
    <?php
}

add_action( 'admin_post_lido_save_publiczny_podglad', function () {
    if ( ! current_user_can( 'manage_woocommerce' ) ) {
        wp_die( 'Brak uprawnień.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'lido_save_publiczny_podglad' );
    update_option( OPTION, isset( $_POST['enabled'] ) && 'yes' === $_POST['enabled'] ? 'yes' : 'no' );
    wp_safe_redirect( admin_url( 'admin.php?page=lido-tryb-wakacyjny&saved=1' ) );
    exit;
} );

add_action( 'plugins_loaded', function () {
    if ( ! active() || ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    // Classic checkout, including the zero-total path.
    add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
        $errors->add( 'lido_vacation_active', message() );
    }, PHP_INT_MAX, 2 );

    // Block checkout: keep reading and editing drafts available, including address updates.
    add_filter( 'rest_pre_dispatch', function ( $result, $server, $request ) {
        if ( 'POST' === $request->get_method() &&
             preg_match( '#^/wc/store(?:/v[0-9]+)?/checkout(?:/[0-9]+)?/?$#i', $request->get_route() ) ) {
            return new \WP_Error( 'lido_vacation_active', message(), array( 'status' => 403 ) );
        }
        return $result;
    }, 5, 3 );

    // Prevent payment against an existing order through the WooCommerce pay form.
    add_action( 'woocommerce_before_pay_action', function () {
        throw new \Exception( message() );
    }, 1 );

    add_filter( 'woocommerce_available_payment_gateways', function ( $gateways ) {
        if ( is_admin() && ! wp_doing_ajax() ) {
            return $gateways;
        }
        return array();
    }, PHP_INT_MAX );

    add_action( 'template_redirect', function () {
        if ( is_wc_endpoint_url( 'order-pay' ) ) {
            wc_add_notice( message(), 'notice' );
            wp_safe_redirect( wc_get_cart_url() );
            exit;
        }
        if ( ! is_feed() && ! is_trackback() && ! wp_doing_ajax() ) {
            ob_start( __NAMESPACE__ . '\\disable_escrow_link' );
        }
    }, 1 );

    add_action( 'wp_body_open', __NAMESPACE__ . '\\notice' );
    add_action( 'wp_footer', __NAMESPACE__ . '\\notice', 5 );
    add_action( 'wp_enqueue_scripts', function () {
        wp_enqueue_style( 'lido-vacation-info', plugins_url( 'notice.css', __FILE__ ), array(), '1.0.2' );
        wp_enqueue_script( 'lido-vacation-info', plugins_url( 'notice.js', __FILE__ ), array(), '1.0.2', true );
        wp_enqueue_script( 'lido-publiczny-podglad', plugins_url( 'preview.js', __FILE__ ), array(), '1.0.0', true );
    } );
} );

function notice() {
    static $shown = false;
    if ( $shown ) {
        return;
    }
    $shown = true;
    ?>
    <details id="lido-vacation-info">
        <summary aria-label="<?php echo esc_html( label( 'Informacje o trybie wakacyjnym', 'Informationen zum Urlaubsmodus', 'Vacation mode information' ) ); ?>"><span aria-hidden="true">i</span></summary>
        <div id="lido-vacation-notice"><?php echo esc_html( message() ); ?></div>
    </details>
    <?php
}

function disable_escrow_link( $html ) {
    if ( false === stripos( $html, 'coinpayportal.com' ) ) {
        return $html;
    }
    $tags = new \WP_HTML_Tag_Processor( $html );
    while ( $tags->next_tag( 'a' ) ) {
        $url = $tags->get_attribute( 'href' );
        if ( is_string( $url ) && preg_match( '~^(?:https?:)?//(?:www\.)?coinpayportal\.com/escrow/create/?(?:[?#].*)?$~i', $url ) ) {
            $tags->remove_attribute( 'href' );
            $tags->set_attribute( 'aria-disabled', 'true' );
            $tags->set_attribute( 'title', message() );
        }
    }
    return $tags->get_updated_html();
}
