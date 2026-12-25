<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current version of the plugin.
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

class PN_COOKIES_MANAGER {
	/**
	 * The loader that's responsible for maintaining and registering all hooks that power the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      PN_COOKIES_MANAGER_Loader    $pn_cookies_manager_loader    Maintains and registers all hooks for the plugin.
	 */
	protected $pn_cookies_manager_loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $pn_cookies_manager_plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $pn_cookies_manager_plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $pn_cookies_manager_version    The current version of the plugin.
	 */
	protected $pn_cookies_manager_version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin. Load the dependencies, define the locale, and set the hooks for the admin area and the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		$this->pn_cookies_manager_version = PN_COOKIES_MANAGER_VERSION;

		$this->pn_cookies_manager_plugin_name = 'pn-cookies-manager';

		self::pn_cookies_manager_load_dependencies();
		self::pn_cookies_manager_load_i18n();
		self::pn_cookies_manager_define_common_hooks();
		self::pn_cookies_manager_define_admin_hooks();
		self::pn_cookies_manager_define_public_hooks();
		self::pn_cookies_manager_load_ajax();
		self::pn_cookies_manager_load_ajax_nopriv();
		self::pn_cookies_manager_load_data();
		self::pn_cookies_manager_load_templates();
		self::pn_cookies_manager_load_settings();
		self::pn_cookies_manager_load_shortcodes();
		self::pn_cookies_manager_load_blocks();
		self::pn_cookies_manager_load_analytics();
		self::pn_cookies_manager_load_script_blocker();
		self::pn_cookies_manager_load_wp_consent_api();
		self::pn_cookies_manager_load_ai();
		self::pn_cookies_manager_load_scheduled_scan();
		self::pn_cookies_manager_load_privacy_extras();
	}
			
	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 * - PN_COOKIES_MANAGER_Loader. Orchestrates the hooks of the plugin.
	 * - PN_COOKIES_MANAGER_i18n. Defines internationalization functionality.
	 * - PN_COOKIES_MANAGER_Common. Defines hooks used accross both, admin and public side.
	 * - PN_COOKIES_MANAGER_Admin. Defines all hooks for the admin area.
	 * - PN_COOKIES_MANAGER_Public. Defines all hooks for the public side of the site.
	 * - PN_COOKIES_MANAGER_Templates. Load plugin templates.
	 * - PN_COOKIES_MANAGER_Data. Load main usefull data.
	 * - PN_COOKIES_MANAGER_Functions_User. User capability checks.
	 * - PN_COOKIES_MANAGER_Functions_Settings. Define settings.
	 * - PN_COOKIES_MANAGER_Functions_Forms. Forms management functions.
	 * - PN_COOKIES_MANAGER_Functions_Ajax. Ajax functions.
	 * - PN_COOKIES_MANAGER_Functions_Ajax_Nopriv. Ajax No Private functions.
	 * - PN_COOKIES_MANAGER_Popups. Define popups functionality.
	 * - PN_COOKIES_MANAGER_Functions_Shortcodes. Define all shortcodes for the platform.
	 * - PN_COOKIES_MANAGER_Functions_Validation. Define validation and sanitization.
	 *
	 * Create an instance of the loader which will be used to register the hooks with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_dependencies() {
		/**
		 * The class responsible for orchestrating the actions and filters of the core plugin.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-loader.php';

		/**
		 * The class responsible for defining internationalization functionality of the plugin.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-i18n.php';

		/**
		 * The class responsible for defining all actions that occur both in the admin area and in the public-facing side of the site.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-common.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/admin/class-pn-cookies-manager-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing side of the site.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/public/class-pn-cookies-manager-public.php';

		/**
		 * The class responsible for plugin templates.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-templates.php';

		/**
		 * The class getting key data of the platform.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-data.php';

		/**
		 * The class defining user capability checks.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-functions-user.php';

		/**
		 * The class defining settings.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-settings.php';

		/**
		 * The class for cookie policy page generation.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-cookie-policy-generator.php';

		/**
		 * The class defining form management.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-forms.php';

		/**
		 * The class defining cookie scanner functionality.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-scanner.php';

		/**
		 * The class defining ajax functions.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-ajax.php';

		/**
		 * The class defining no private ajax functions.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-ajax-nopriv.php';

		/**
		 * The class defining shortcodes.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-shortcodes.php';

		/**
		 * The class defining validation and sanitization.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-validation.php';

		/**
		 * The class responsible for popups functionality.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-popups.php';

		/**
		 * The class managing the custom selector component.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-selector.php';
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-seasonal.php';

		/**
		 * The class responsible for consent analytics.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-analytics.php';

		/**
		 * The class responsible for tutorial onboarding functionality.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-tutorial.php';

		/**
		 * The class responsible for preventive script/iframe blocking.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-script-blocker.php';

		/**
		 * The class responsible for WP Consent API integration.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-wp-consent-api.php';

		/**
		 * The class defining the AI layer (Abilities API, REST discovery, llms.txt).
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-ai.php';

		/**
		 * The class defining the scheduled weekly cookie scan.
		 */
		require_once PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-scheduled-scan.php';

		/**
		 * Regional privacy extras: CCPA/CPRA opt-out, experimental TCF
		 * v2.2 and cross-subdomain consent (all off by default).
		 */
		$pn_cm_privacy_file = PN_COOKIES_MANAGER_DIR . 'includes/class-pn-cookies-manager-privacy-extras.php';
		if (file_exists($pn_cm_privacy_file)) {
			require_once $pn_cm_privacy_file;
		}

		$this->pn_cookies_manager_loader = new PN_COOKIES_MANAGER_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the PN_COOKIES_MANAGER_i18n class in order to set the domain and to register the hook with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_i18n() {
		$plugin_i18n = new PN_COOKIES_MANAGER_i18n();
		// Load the text domain directly: this class is constructed
		// on 'init', after 'after_setup_theme' has already fired,
		// so a callback hooked there would never run and the
		// bundled translations would never be registered.
		$plugin_i18n->pn_cookies_manager_load_plugin_textdomain();
	}

	/**
	 * Register all of the hooks related to the main functionalities of the plugin, common to public and admin faces.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_define_common_hooks() {
		$plugin_common = new PN_COOKIES_MANAGER_Common(self::pn_cookies_manager_get_plugin_name(), self::pn_cookies_manager_get_version());
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_enqueue_scripts', $plugin_common, 'pn_cookies_manager_enqueue_styles');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_enqueue_scripts', $plugin_common, 'pn_cookies_manager_enqueue_scripts');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_enqueue_scripts', $plugin_common, 'pn_cookies_manager_enqueue_styles');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_enqueue_scripts', $plugin_common, 'pn_cookies_manager_enqueue_scripts');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_filter('body_class', $plugin_common, 'pn_cookies_manager_body_classes');
	}

	/**
	 * Register all of the hooks related to the admin area functionality of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_define_admin_hooks() {
		$plugin_admin = new PN_COOKIES_MANAGER_Admin(self::pn_cookies_manager_get_plugin_name(), self::pn_cookies_manager_get_version());
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_enqueue_scripts', $plugin_admin, 'pn_cookies_manager_enqueue_styles');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_enqueue_scripts', $plugin_admin, 'pn_cookies_manager_enqueue_scripts');
	}

	/**
	 * Register all of the hooks related to the public-facing functionality of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_define_public_hooks() {
		$plugin_public = new PN_COOKIES_MANAGER_Public(self::pn_cookies_manager_get_plugin_name(), self::pn_cookies_manager_get_version());
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_enqueue_scripts', $plugin_public, 'pn_cookies_manager_enqueue_styles');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_enqueue_scripts', $plugin_public, 'pn_cookies_manager_enqueue_scripts');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('template_redirect', $plugin_public, 'pn_cookies_manager_start_consent_buffer');
	}

	/**
	 * Load most common data used on the platform.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_data() {
		$plugin_data = new PN_COOKIES_MANAGER_Data();

		if (is_admin()) {
			$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('init', $plugin_data, 'pn_cookies_manager_load_plugin_data');
		} else {
			$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_head', $plugin_data, 'pn_cookies_manager_load_plugin_data');
		}

		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_footer', $plugin_data, 'pn_cookies_manager_flush_rewrite_rules');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_footer', $plugin_data, 'pn_cookies_manager_flush_rewrite_rules');
	}

	/**
	 * Register templates.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_templates() {
		if (!defined('DOING_AJAX')) {
			$plugin_templates = new PN_COOKIES_MANAGER_Templates();
			$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_footer', $plugin_templates, 'load_plugin_templates');
			$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_footer', $plugin_templates, 'load_plugin_templates');
		}
	}

	/**
	 * Register settings.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_settings() {
		$plugin_settings = new PN_COOKIES_MANAGER_Settings();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_menu', $plugin_settings, 'pn_cookies_manager_admin_menu');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('activated_plugin', $plugin_settings, 'pn_cookies_manager_activated_plugin');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_init', $plugin_settings, 'pn_cookies_manager_check_activation');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_notices', $plugin_settings, 'pn_cookies_manager_trusted_proxy_notice');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_filter('plugin_action_links_pn-cookies-manager/pn-cookies-manager.php', $plugin_settings, 'pn_cookies_manager_plugin_action_links');
	}

	/**
	 * Load ajax functions.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_ajax() {
		$plugin_ajax = new PN_COOKIES_MANAGER_Ajax();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_pn_cookies_manager_ajax', $plugin_ajax, 'pn_cookies_manager_ajax_server');
	}

	/**
	 * Load no private ajax functions.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_ajax_nopriv() {
		$plugin_ajax_nopriv = new PN_COOKIES_MANAGER_Ajax_Nopriv();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_pn_cookies_manager_ajax_nopriv', $plugin_ajax_nopriv, 'pn_cookies_manager_ajax_nopriv_server');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_nopriv_pn_cookies_manager_ajax_nopriv', $plugin_ajax_nopriv, 'pn_cookies_manager_ajax_nopriv_server');
	}

	/**
	 * Register shortcodes of the platform.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_shortcodes() {
		$plugin_shortcodes = new PN_COOKIES_MANAGER_Shortcodes();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_shortcode('pn-cookies-manager-call-to-action', $plugin_shortcodes, 'pn_cookies_manager_call_to_action');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_shortcode('pn-cookies-manager-cookies-list', $plugin_shortcodes, 'pn_cookies_manager_cookies_list');
	}

	/**
	 * Register Gutenberg blocks.
	 *
	 * @since    1.0.35
	 * @access   private
	 */
	private function pn_cookies_manager_load_blocks() {
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('init', $this, 'pn_cookies_manager_register_blocks');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('enqueue_block_editor_assets', $this, 'pn_cookies_manager_enqueue_block_editor_assets');
	}

	/**
	 * Register individual blocks.
	 *
	 * @since    1.0.35
	 */
	public function pn_cookies_manager_register_blocks() {
		// Only register blocks if Gutenberg is available
		if (!function_exists('register_block_type')) {
			return;
		}

		// Register Cookies List Block - Simple shortcode wrapper
		register_block_type('pn-cookies-manager/cookies-list', [
			'attributes' => [
				'category' => [
					'type' => 'string',
					'default' => '',
				],
				'showTitle' => [
					'type' => 'boolean',
					'default' => true,
				],
				'title' => [
					'type' => 'string',
					'default' => '',
				],
				'showEmpty' => [
					'type' => 'boolean',
					'default' => false,
				],
			],
			'render_callback' => [$this, 'pn_cookies_manager_render_cookies_list_block'],
		]);
	}

	/**
	 * Render callback for Cookies List block.
	 * Simply executes the shortcode with the block attributes.
	 *
	 * @since    1.0.35
	 * @param    array    $attributes    Block attributes.
	 * @return   string   Block HTML output.
	 */
	public function pn_cookies_manager_render_cookies_list_block($attributes) {
		// Build shortcode string from attributes
		$shortcode = '[pn-cookies-manager-cookies-list';

		if (!empty($attributes['category'])) {
			$shortcode .= ' category="' . esc_attr($attributes['category']) . '"';
		}

		$shortcode .= ' show_title="' . (isset($attributes['showTitle']) && $attributes['showTitle'] ? 'yes' : 'no') . '"';

		if (!empty($attributes['title'])) {
			$shortcode .= ' title="' . esc_attr($attributes['title']) . '"';
		}

		$shortcode .= ' show_empty="' . (isset($attributes['showEmpty']) && $attributes['showEmpty'] ? 'yes' : 'no') . '"';

		$shortcode .= ']';

		// Execute the shortcode
		return do_shortcode($shortcode);
	}

	/**
	 * Enqueue block editor assets.
	 *
	 * @since    1.0.35
	 */
	public function pn_cookies_manager_enqueue_block_editor_assets() {
		wp_enqueue_script(
			'pn-cookies-manager-blocks',
			PN_COOKIES_MANAGER_URL . 'assets/js/blocks/pn-cookies-manager-blocks.js',
			['wp-blocks', 'wp-element', 'wp-i18n'],
			PN_COOKIES_MANAGER_VERSION,
			true
		);
	}

	/**
	 * Register consent analytics hooks.
	 *
	 * @since    1.1.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_analytics() {
		if ( get_option( 'pn_cookies_manager_analytics_enabled', 'on' ) !== 'on' ) {
			return;
		}

		$plugin_analytics = new PN_COOKIES_MANAGER_Analytics();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_menu', $plugin_analytics, 'pn_cookies_manager_admin_menu');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('admin_enqueue_scripts', $plugin_analytics, 'pn_cookies_manager_enqueue_analytics_assets');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_pncm_log_consent', $plugin_analytics, 'pn_cookies_manager_log_consent');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_nopriv_pncm_log_consent', $plugin_analytics, 'pn_cookies_manager_log_consent');
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action('wp_ajax_pncm_get_analytics', $plugin_analytics, 'pn_cookies_manager_ajax_get_analytics');
	}

	/**
	 * Load script blocker for preventive blocking.
	 *
	 * @since    1.1.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_script_blocker() {
		$blocker = new PN_COOKIES_MANAGER_Script_Blocker();
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_filter( 'script_loader_tag', $blocker, 'filter_script_tag', 999, 3 );
		$this->pn_cookies_manager_loader->pn_cookies_manager_add_action( 'template_redirect', $blocker, 'start_buffer', 2 );
	}

	/**
	 * Load WP Consent API integration.
	 *
	 * @since    1.1.0
	 * @access   private
	 */
	private function pn_cookies_manager_load_wp_consent_api() {
		$wp_consent = new PN_COOKIES_MANAGER_WP_Consent_API();
		if ( $wp_consent->is_active() ) {
			$wp_consent->register();
		}
	}

	/**
	 * Load the AI layer (Abilities API, REST pn/v1 discovery, llms.txt).
	 *
	 * @since    1.0.58
	 * @access   private
	 */
	private function pn_cookies_manager_load_ai() {
		PN_COOKIES_MANAGER_AI::register();
	}

	/**
	 * Load the scheduled weekly cookie scan (cron, report, alerts).
	 *
	 * @since    1.0.59
	 * @access   private
	 */
	private function pn_cookies_manager_load_scheduled_scan() {
		PN_COOKIES_MANAGER_Scheduled_Scan::register();
	}

	/**
	 * Load regional privacy extras (CCPA/CPRA, experimental TCF,
	 * cross-subdomain consent). Registers option validation,
	 * shortcodes and the optional footer link; every feature stays
	 * off until enabled in settings.
	 *
	 * @since 1.0.63
	 * @access private
	 */
	private function pn_cookies_manager_load_privacy_extras() {
		PN_COOKIES_MANAGER_Privacy_Extras::register();
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress. Then it flushes the rewrite rules if needed.
	 *
	 * @since    1.0.0
	 */
	public function pn_cookies_manager_run() {
		$this->pn_cookies_manager_loader->pn_cookies_manager_run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function pn_cookies_manager_get_plugin_name() {
		return $this->pn_cookies_manager_plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    PN_COOKIES_MANAGER_Loader    Orchestrates the hooks of the plugin.
	 */
	public function pn_cookies_manager_get_loader() {
		return $this->pn_cookies_manager_loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function pn_cookies_manager_get_version() {
		return $this->pn_cookies_manager_version;
	}
}