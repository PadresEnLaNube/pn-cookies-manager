<?php
/**
 * Load the plugin templates.
 *
 * Loads the plugin template files getting them from the templates folders inside common, public or admin, depending on access requirements.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.0
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */
if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class PN_COOKIES_MANAGER_Templates {
	/**
	 * Load the plugin templates.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_templates() {
		// pn-suite-dead-popups-gate: modal markup only where this
		// plugin's CSS/JS load. Printed on other screens (wp-admin
		// or front end) the hidden popups render visible and inert.
		if (is_admin()) {
			$pn_hook = isset($GLOBALS['hook_suffix']) && is_string($GLOBALS['hook_suffix']) ? $GLOBALS['hook_suffix'] : '';
			if (!class_exists('PN_COOKIES_MANAGER_Common') || !PN_COOKIES_MANAGER_Common::pn_cookies_manager_is_own_admin_screen($pn_hook)) {
				return;
			}
			require_once PN_COOKIES_MANAGER_DIR . 'templates/pn-cookies-manager-footer.php';
			require_once PN_COOKIES_MANAGER_DIR . 'templates/pn-cookies-manager-popups.php';
			return;
		}

		require_once PN_COOKIES_MANAGER_DIR . 'templates/pn-cookies-manager-footer.php';
		if (class_exists('PN_COOKIES_MANAGER_Common') && PN_COOKIES_MANAGER_Common::pn_cookies_manager_front_assets_needed()) {
			require_once PN_COOKIES_MANAGER_DIR . 'templates/pn-cookies-manager-popups.php';
		}
		require_once PN_COOKIES_MANAGER_DIR . 'templates/pn-cookies-manager-banner.php';
	}
}