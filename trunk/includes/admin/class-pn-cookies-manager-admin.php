<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two hooks for enqueuing the admin-specific stylesheet and JavaScript.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.0
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/admin
 * @author     Padres en la Nube
 */
if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class PN_COOKIES_MANAGER_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name    The name of this plugin.
	 * @param    string    $version        The version of this plugin.
	 */
	public function __construct($plugin_name, $version) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function pn_cookies_manager_enqueue_styles($hook_suffix = '') {
		if (!PN_COOKIES_MANAGER_Common::pn_cookies_manager_is_own_admin_screen(is_string($hook_suffix) ? $hook_suffix : '')) {
			return;
		}
		wp_enqueue_style($this->plugin_name . '-admin', PN_COOKIES_MANAGER_URL . 'assets/css/admin/pn-cookies-manager-admin.css', [], $this->version, 'all');
		wp_enqueue_style($this->plugin_name . '-banner', PN_COOKIES_MANAGER_URL . 'assets/css/public/pn-cookies-manager-banner.css', [], $this->version, 'all');
		wp_enqueue_style($this->plugin_name . '-scanner', PN_COOKIES_MANAGER_URL . 'assets/css/admin/pn-cookies-manager-scanner.css', [], $this->version, 'all');

		// Load tutorial styles on settings page
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing check for asset loading.
		if (isset($_GET['page']) && sanitize_text_field(wp_unslash($_GET['page'])) === 'pn_cookies_manager_options') {
			PN_COOKIES_MANAGER_Tutorial::enqueue_assets();
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function pn_cookies_manager_enqueue_scripts($hook_suffix = '') {
		if (!PN_COOKIES_MANAGER_Common::pn_cookies_manager_is_own_admin_screen(is_string($hook_suffix) ? $hook_suffix : '')) {
			return;
		}
		wp_enqueue_script($this->plugin_name . '-admin', PN_COOKIES_MANAGER_URL . 'assets/js/admin/pn-cookies-manager-admin.js', ['jquery'], $this->version, ['in_footer' => true, 'strategy' => 'defer']);

		wp_enqueue_script($this->plugin_name . '-banner-preview', PN_COOKIES_MANAGER_URL . 'assets/js/admin/pn-cookies-manager-banner-preview.js', ['jquery'], $this->version, ['in_footer' => true, 'strategy' => 'defer']);

		$pncm_preview_categories = [
			'necessary'   => ['label' => __('Necessary', 'pn-cookies-manager'), 'description' => __('Essential cookies required for the website to function. These cannot be disabled.', 'pn-cookies-manager'), 'required' => true],
			'functional'  => ['label' => __('Functional', 'pn-cookies-manager'), 'description' => __('Cookies that enable enhanced functionality and personalization.', 'pn-cookies-manager'), 'required' => false],
			'analytics'   => ['label' => __('Analytics', 'pn-cookies-manager'), 'description' => __('Cookies used to collect information about how visitors use the website.', 'pn-cookies-manager'), 'required' => false],
			'performance' => ['label' => __('Performance', 'pn-cookies-manager'), 'description' => __('Cookies used to monitor and improve website performance.', 'pn-cookies-manager'), 'required' => false],
			'advertising' => ['label' => __('Advertising', 'pn-cookies-manager'), 'description' => __('Cookies used to deliver relevant ads and track campaign performance.', 'pn-cookies-manager'), 'required' => false],
		];

		wp_localize_script($this->plugin_name . '-banner-preview', 'pncm_preview_config', [
			'categories'      => $pncm_preview_categories,
			'default_title'   => __('We use cookies', 'pn-cookies-manager'),
			'default_message' => __('We use cookies to improve your experience. Choose which categories you accept; you can change your choice at any time.', 'pn-cookies-manager'),
			'default_accept'  => __('Accept all', 'pn-cookies-manager'),
			'default_reject'  => __('Reject all', 'pn-cookies-manager'),
			'default_settings' => __('Cookie settings', 'pn-cookies-manager'),
			'privacy_text'    => __('Privacy Policy', 'pn-cookies-manager'),
			'save_text'       => __('Save preferences', 'pn-cookies-manager'),
			'th_cookie'       => __('Cookie', 'pn-cookies-manager'),
			'th_duration'     => __('Duration', 'pn-cookies-manager'),
			'th_description'  => __('Description', 'pn-cookies-manager'),
			'no_cookies_msg'  => __('No cookies registered in this category.', 'pn-cookies-manager'),
			'error_msg'       => __('Error saving options. Please try again.', 'pn-cookies-manager'),
		]);

		// Enqueue scanner script
		wp_enqueue_script($this->plugin_name . '-scanner', PN_COOKIES_MANAGER_URL . 'assets/js/admin/pn-cookies-manager-scanner.js', ['jquery'], $this->version, ['in_footer' => true, 'strategy' => 'defer']);

		// Localize scanner script
		wp_localize_script($this->plugin_name . '-scanner', 'pncmScanner', [
			'ajaxUrl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('pn-cookies-manager-nonce'),
			'i18n'    => [
				'noUrls'             => __('Please select at least one page to scan.', 'pn-cookies-manager'),
				'scanning'           => /* translators: %current% and %total% are replaced with page numbers in JavaScript. */ __('Scanning... %current% of %total% pages', 'pn-cookies-manager'),
				'scanError'          => __('An error occurred during the scan.', 'pn-cookies-manager'),
				'noCookiesFound'     => __('No cookies found.', 'pn-cookies-manager'),
				'noScanToExport'     => __('No scan results to export.', 'pn-cookies-manager'),
				'noScanToImport'     => __('No scan results to import. Please run a scan first.', 'pn-cookies-manager'),
				'exportError'        => __('Error exporting scan results.', 'pn-cookies-manager'),
				'exportSuccess'      => __('Scan results exported successfully.', 'pn-cookies-manager'),
				'importError'        => __('Error importing cookies to registry.', 'pn-cookies-manager'),
				'importing'          => __('Importing...', 'pn-cookies-manager'),
				'importButton'       => __('Import to Registry', 'pn-cookies-manager'),
				'confirmImport'      => __('This will add the scanned cookies to the Cookie Registry. Existing cookies will not be duplicated. Continue?', 'pn-cookies-manager'),
				'largeScamWarning'   => /* translators: %d: number of pages to scan. */ __('You are about to scan %d pages. This may take several minutes and could timeout on some servers. We recommend scanning 20 pages or less at a time. Continue?', 'pn-cookies-manager'),
				'noScans'            => __('No scans yet. Select the pages to check above and click Start Scan to find the cookies your site sets.', 'pn-cookies-manager'),
				'view'               => __('View', 'pn-cookies-manager'),
				'delete'             => __('Delete', 'pn-cookies-manager'),
				'confirmDelete'      => __('Are you sure you want to delete this scan?', 'pn-cookies-manager'),
				'deleteError'        => __('Error deleting scan.', 'pn-cookies-manager'),
				'viewError'          => __('Error loading scan results.', 'pn-cookies-manager'),
				'pagesSelected'      => /* translators: %d: number of selected pages. */ __('%d pages selected', 'pn-cookies-manager'),
				'selectAll'          => __('Select All', 'pn-cookies-manager'),
				'clearSelection'     => __('Clear Selection', 'pn-cookies-manager'),
			],
		]);
	}
}
