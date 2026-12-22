<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin admin area. This file also includes all of the dependencies used by the plugin, registers the activation and deactivation functions, and defines a function that starts the plugin.
 *
 * @link              https://padresenlanube.com/
 * @since             1.0.0
 * @package           PN_COOKIES_MANAGER
 *
 * @wordpress-plugin
 * Plugin Name:       PN Cookies Manager – GDPR Cookie Consent
 * Plugin URI:        https://padresenlanube.com/plugins/pn-cookies-manager/
 * Description:       GDPR and CCPA cookie consent for WordPress: automatic cookie scan, preventive script blocking, Google Consent Mode v2, customizable banner and consent logs that prove compliance.
 * Version:           1.0.90
 * Requires at least: 6.3
 * Requires PHP:      7.2
 * Author:            Padres en la Nube
 * Author URI:        https://padresenlanube.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       pn-cookies-manager
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('PN_COOKIES_MANAGER_VERSION', '1.0.90');
define('PN_COOKIES_MANAGER_DIR', plugin_dir_path(__FILE__));
define('PN_COOKIES_MANAGER_URL', plugin_dir_url(__FILE__));
/**
 * Plugin KSES allowed HTML elements and attributes
 */
$pn_cookies_manager_kses = [
	// Basic text elements
	'div' => ['id' => [], 'class' => []],
	'section' => ['id' => [], 'class' => []],
	'article' => ['id' => [], 'class' => []],
	'aside' => ['id' => [], 'class' => []],
	'footer' => ['id' => [], 'class' => []],
	'header' => ['id' => [], 'class' => []],
	'main' => ['id' => [], 'class' => []],
	'nav' => ['id' => [], 'class' => []],
	'p' => ['id' => [], 'class' => []],
	'span' => ['id' => [], 'class' => []],
	'small' => ['id' => [], 'class' => []],
	'em' => [],
	'strong' => [],
	'br' => [],

	// Headings
	'h1' => ['id' => [], 'class' => []],
	'h2' => ['id' => [], 'class' => []],
	'h3' => ['id' => [], 'class' => []],
	'h4' => ['id' => [], 'class' => []],
	'h5' => ['id' => [], 'class' => []],
	'h6' => ['id' => [], 'class' => []],

	// Lists
	'ul' => ['id' => [], 'class' => []],
	'ol' => ['id' => [], 'class' => []],
	'li' => [
		'id' => [],
		'class' => [],
	],

	// Links and media
	'a' => [
		'id' => [],
		'class' => [],
		'href' => [],
		'title' => [],
		'target' => [],
		'data-pn-cookies-manager-ajax-type' => [],
		'data-pn-cookies-manager-popup-id' => [],
	],
	'img' => [
		'id' => [],
		'class' => [],
		'src' => [],
		'alt' => [],
		'title' => [],
	],
	'i' => [
		'id' => [],
		'class' => [],
		'title' => []
	],

	// Forms and inputs
	'form' => [
		'id' => [],
		'class' => [],
		'action' => [],
		'method' => [],
	],
	'input' => [
		'name' => [],
		'id' => [],
		'class' => [],
		'type' => [],
		'checked' => [],
		'multiple' => [],
		'disabled' => [],
		'value' => [],
		'placeholder' => [],
		'data-pn-cookies-manager-parent' => [],
		'data-pn-cookies-manager-parent-option' => [],
		'data-pn-cookies-manager-type' => [],
		'data-pn-cookies-manager-subtype' => [],
		'data-pn-cookies-manager-user-id' => [],
		'data-pn-cookies-manager-post-id' => [],
	],
	'select' => [
		'name' => [],
		'id' => [],
		'class' => [],
		'type' => [],
		'checked' => [],
		'multiple' => [],
		'disabled' => [],
		'value' => [],
		'placeholder' => [],
		'data-placeholder' => [],
		'data-pn-cookies-manager-parent' => [],
		'data-pn-cookies-manager-parent-option' => [],
	],
	'option' => [
		'name' => [],
		'id' => [],
		'class' => [],
		'disabled' => [],
		'selected' => [],
		'value' => [],
		'placeholder' => [],
	],
	'textarea' => [
		'name' => [],
		'id' => [],
		'class' => [],
		'type' => [],
		'multiple' => [],
		'disabled' => [],
		'value' => [],
		'placeholder' => [],
		'data-pn-cookies-manager-parent' => [],
		'data-pn-cookies-manager-parent-option' => [],
	],
	'label' => [
		'id' => [],
		'class' => [],
		'for' => [],
	],
	'button' => [
		'name' => [],
		'id' => [],
		'class' => [],
		'type' => [],
		'disabled' => [],
		'value' => [],
		'onclick' => [],
		'data-pn-cookies-manager-parent' => [],
		'data-pn-cookies-manager-parent-option' => [],
		'data-pn-cookies-manager-type' => [],
		'data-pn-cookies-manager-subtype' => [],
		'data-pn-cookies-manager-user-id' => [],
		'data-pn-cookies-manager-post-id' => [],
	],
];

// Now define the constant with the complete array
define('PN_COOKIES_MANAGER_KSES', $pn_cookies_manager_kses);

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-pn-cookies-manager-activator.php
 */
function pn_cookies_manager_activation_hook()
{
	require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-activator.php';
	PN_COOKIES_MANAGER_Activator::pn_cookies_manager_activate();

	// Create consent log table
	require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-analytics.php';
	PN_COOKIES_MANAGER_Analytics::pn_cookies_manager_create_consent_log_table();

	// Clear any previous state
	delete_option('pn_cookies_manager_redirecting');

	// Set transient only if it doesn't exist
	if (!get_transient('pn_cookies_manager_just_activated')) {
		set_transient('pn_cookies_manager_just_activated', true, 30);
	}

	// Schedule daily consent log purge
	if ( ! wp_next_scheduled( 'pncm_daily_purge' ) ) {
		wp_schedule_event( time(), 'daily', 'pncm_daily_purge' );
	}

	// Schedule the weekly cookie scan (first run in about an hour)
	require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-scheduled-scan.php';
	PN_COOKIES_MANAGER_Scheduled_Scan::activate();
}

// Register activation hook
register_activation_hook(__FILE__, 'pn_cookies_manager_activation_hook');

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-pn-cookies-manager-deactivator.php
 */
function pn_cookies_manager_deactivation_cleanup()
{
	delete_option('pn_cookies_manager_redirecting');

	// Unschedule daily consent log purge
	$timestamp = wp_next_scheduled( 'pncm_daily_purge' );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'pncm_daily_purge' );
	}

	// Unschedule the weekly cookie scan
	require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-scheduled-scan.php';
	PN_COOKIES_MANAGER_Scheduled_Scan::deactivate();
}
register_deactivation_hook(__FILE__, 'pn_cookies_manager_deactivation_cleanup');

/**
 * Execute scheduled consent log purge.
 *
 * @since 1.1.0
 */
function pncm_execute_daily_purge() {
	if ( class_exists( 'PN_COOKIES_MANAGER_Analytics' ) ) {
		$analytics = new PN_COOKIES_MANAGER_Analytics();
		$analytics->purge_consent_log();
	}
}
add_action( 'pncm_daily_purge', 'pncm_execute_daily_purge' );

/**
 * Upgrade routine for existing installs.
 *
 * Activation hooks do not run on plugin update, so make sure the daily
 * consent-log purge stays scheduled and the consent log table schema is
 * current (dbDelta adds any missing columns) after an update.
 *
 * @since 1.0.56
 */
function pncm_maybe_upgrade() {
	if ( ! wp_next_scheduled( 'pncm_daily_purge' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'pncm_daily_purge' );
	}

	if ( get_option( 'pn_cookies_manager_db_version' ) !== PN_COOKIES_MANAGER_VERSION ) {
		require_once plugin_dir_path( __FILE__ ) . 'includes/class-pn-cookies-manager-analytics.php';
		PN_COOKIES_MANAGER_Analytics::pn_cookies_manager_create_consent_log_table();
		update_option( 'pn_cookies_manager_db_version', PN_COOKIES_MANAGER_VERSION );
	}
}
add_action( 'init', 'pncm_maybe_upgrade' );

/**
 * The core plugin class that is used to define internationalization, admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks, then kicking off the plugin from this point in the file does not affect the page life cycle.
 *
 * @since    1.0.0
 */
function pn_cookies_manager_run()
{
	$plugin = new PN_COOKIES_MANAGER();
	$plugin->pn_cookies_manager_run();
}

// Initialize the plugin on init hook instead of plugins_loaded
// Register the AI layer at plugin load: this plugin boots on init 0,
// after wp_abilities_api_init has already fired, so hooking the
// Abilities API from the constructor would miss it entirely.
require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-ai.php';
PN_COOKIES_MANAGER_AI::register();

// Suite notification events (pn_notification_catalog /
// pn_notification_event): consent_recorded and scan_alert.
// Nothing is sent here; MailPN decides channel and preferences.
require_once plugin_dir_path(__FILE__) . 'includes/class-pn-cookies-manager-notifications.php';
PN_COOKIES_MANAGER_Notifications::register();

add_action('init', 'pn_cookies_manager_run', 0);