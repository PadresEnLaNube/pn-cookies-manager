<?php
/**
 * PN_COOKIES_MANAGER Custom Selector.
 *
 * A custom select plugin with multiple selection and search capabilities.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.0
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if (!defined('ABSPATH')) {
    exit;
}

class PN_COOKIES_MANAGER_Selector {
    private static $instance = null;

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    public function enqueue_scripts($hook_suffix = '') {
        // Admin: only on plugin screens. Front end: follow the
        // conditional enqueue decision.
        if (is_admin()) {
            if (!class_exists('PN_COOKIES_MANAGER_Common') || !PN_COOKIES_MANAGER_Common::pn_cookies_manager_is_own_admin_screen(is_string($hook_suffix) ? $hook_suffix : '')) {
                return;
            }
        } elseif (class_exists('PN_COOKIES_MANAGER_Common') && !PN_COOKIES_MANAGER_Common::pn_cookies_manager_front_assets_needed()) {
            return;
        }
        wp_enqueue_style(
            'pn-cookies-manager-selector',
            ( defined( 'PN_COOKIES_MANAGER_URL' ) ? PN_COOKIES_MANAGER_URL : plugin_dir_url( __FILE__ ) ) . 'assets/css/pn-cookies-manager-selector.css',
            array(),
            ( defined( 'PN_COOKIES_MANAGER_DIR' ) && file_exists( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager-selector.css' ) ? filemtime( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager-selector.css' ) : ( '1.0.0' ) )
        );

        wp_enqueue_script(
            'pn-cookies-manager-selector',
            ( defined( 'PN_COOKIES_MANAGER_URL' ) ? PN_COOKIES_MANAGER_URL : plugin_dir_url( __FILE__ ) ) . 'assets/js/pn-cookies-manager-selector.js',
            array('jquery'),
            ( defined( 'PN_COOKIES_MANAGER_DIR' ) && file_exists( PN_COOKIES_MANAGER_DIR . 'assets/js/pn-cookies-manager-selector.js' ) ? filemtime( PN_COOKIES_MANAGER_DIR . 'assets/js/pn-cookies-manager-selector.js' ) : ( '1.0.0' ) ),
            true
        );

        wp_localize_script('pn-cookies-manager-selector', 'PN_COOKIES_MANAGER_Selector', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('pn-cookies-manager-selector-nonce')
        ));
    }
}