<?php
/**
 * The-global functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to enqueue the-global stylesheet and JavaScript.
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

class PN_COOKIES_MANAGER_Common {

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
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
		self::$instance = $this;
		if (!is_admin()) {
			add_filter('do_shortcode_tag', [__CLASS__, 'pn_cookies_manager_maybe_enqueue_on_shortcode'], 10, 2);
			add_filter('render_block', [__CLASS__, 'pn_cookies_manager_maybe_enqueue_on_block'], 10, 2);
		}
	}

	/** Singleton used by the late (shortcode/block render) enqueue. */
	private static $instance = null;

	/** Cached front-end asset decision for this request (null = undecided). */
	private static $front_assets_needed = null;

	/**
	 * Whether this wp-admin screen belongs to PN Cookies Manager.
	 *
	 * Since 1.0.68 the common/admin/selector assets load only here:
	 * the plugin menu pages (settings, analytics, policy generator)
	 * and the widgets screen (cookies-list block). Other wp-admin
	 * screens no longer pay for the bundle; admin notices use core
	 * notice markup. The consent banner assets live in the Public
	 * class and are unaffected. Force the assets on another screen
	 * with the pn_cookies_manager_force_admin_assets filter
	 * (receives the decision and the hook suffix).
	 *
	 * @param string $hook_suffix admin_enqueue_scripts hook suffix.
	 * @return bool
	 */
	public static function pn_cookies_manager_is_own_admin_screen($hook_suffix = '') {
		$pages = ['pn_cookies_manager_options', 'pn-cookies-manager-analytics', 'pn-cookies-manager-policy-generator'];
		$needed = false;
		if (is_string($hook_suffix) && '' !== $hook_suffix) {
			foreach ($pages as $page) {
				if (false !== strpos($hook_suffix, $page)) {
					$needed = true;
					break;
				}
			}
			if ('widgets.php' === $hook_suffix) {
				$needed = true;
			}
		}
		if (!$needed && isset($_GET['page']) && is_string($_GET['page']) && in_array(sanitize_text_field(wp_unslash($_GET['page'])), $pages, true)) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing check.
			$needed = true;
		}
		return (bool) apply_filters('pn_cookies_manager_force_admin_assets', $needed, $hook_suffix);
	}

	/** Front-end shortcodes whose output needs the common assets. */
	private static function pn_cookies_manager_front_shortcode_tags()
	{
		return [
			'pn-cookies-manager-call-to-action',
			'pn-cookies-manager-cookies-list',
			'pn-cookies-manager-do-not-sell',
			'pn-cookies-manager-ccpa-opt-out',
		];
	}

	/**
	 * Whether the common assets are needed on this front-end request.
	 *
	 * The common bundle (popups, selector, tooltips, Trumbowyg, Owl,
	 * forms/ajax and the main stylesheet) is an admin/form toolkit, so
	 * since 1.0.66 it is no longer enqueued for every visitor. On the
	 * front end it loads only when the page actually contains one of
	 * this plugin's shortcodes/blocks/forms (post content, loop posts,
	 * active widgets or page-builder data), when a plugin action/notice
	 * is present in the URL, in the Customizer preview, or when forced
	 * with the filter below. If a shortcode/block is rendered somewhere
	 * this check cannot see (theme template, FSE template part, another
	 * plugin), the assets are enqueued late at render time instead, so
	 * existing forms keep working (styles then print in the footer).
	 * In wp-admin they load only on plugin screens (see
	 * pn_cookies_manager_is_own_admin_screen()).
	 *
	 * Force the assets on every front-end page (e.g. a form hardcoded
	 * in the theme that must be styled in the head):
	 *
	 *     add_filter( 'pn_cookies_manager_force_front_assets', '__return_true' );
	 *
	 * @since 1.0.66
	 * @return bool
	 */
	public static function pn_cookies_manager_front_assets_needed()
	{
		if (is_admin()) {
			return true;
		}
		if (null !== self::$front_assets_needed) {
			return self::$front_assets_needed;
		}

		$needed = (bool) apply_filters('pn_cookies_manager_force_front_assets', false);

		if (!$needed && function_exists('is_customize_preview') && is_customize_preview()) {
			$needed = true;
		}

		if (!$needed) {
			foreach (['pn_cookies_manager_action', 'pn_cookies_manager_popup', 'pn_cookies_manager_btn_id', 'pn_cookies_manager_tab'] as $param) {
				// Presence only; the value is sanitized where it is used.
				if (isset($_GET[$param])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$needed = true;
					break;
				}
			}
		}

		if (!$needed) {
			$needed = self::pn_cookies_manager_page_content_needs_assets();
		}

		self::$front_assets_needed = $needed;
		return $needed;
	}

	/** Scan queried/loop posts, builder data and active widgets. */
	private static function pn_cookies_manager_page_content_needs_assets()
	{
		$contents = [];
		$post_ids = [];

		$queried = function_exists('get_queried_object') ? get_queried_object() : null;
		if ($queried instanceof WP_Post) {
			$contents[] = $queried->post_content;
			$post_ids[] = (int) $queried->ID;
		}

		global $wp_query;
		if (isset($wp_query->posts) && is_array($wp_query->posts)) {
			foreach ($wp_query->posts as $post) {
				if ($post instanceof WP_Post) {
					$contents[] = $post->post_content;
					$post_ids[] = (int) $post->ID;
				}
			}
		}

		foreach ($contents as $content) {
			if (self::pn_cookies_manager_content_needs_assets($content)) {
				return true;
			}
		}

		// Page builders keep the form/shortcode outside post_content.
		$builder_keys = ['_elementor_data', '_fl_builder_data', '_bricks_page_content_2'];
		foreach (array_slice(array_unique($post_ids), 0, 20) as $post_id) {
			foreach ($builder_keys as $key) {
				$value = get_post_meta($post_id, $key, true);
				if (!empty($value) && self::pn_cookies_manager_value_needs_assets($value)) {
					return true;
				}
			}
		}

		// Active widgets (text/block/custom HTML with a shortcode, etc.).
		$sidebars = get_option('sidebars_widgets', []);
		if (is_array($sidebars)) {
			$checked = [];
			foreach ($sidebars as $sidebar_id => $widgets) {
				if ('wp_inactive_widgets' === $sidebar_id || 'array_version' === $sidebar_id || !is_array($widgets)) {
					continue;
				}
				foreach ($widgets as $widget_id) {
					if (!is_string($widget_id)) {
						continue;
					}
					$base = preg_replace('/-\d+$/', '', $widget_id);
					if (isset($checked[$base])) {
						continue;
					}
					$checked[$base] = true;
					$value = get_option('widget_' . $base, []);
					if (!empty($value) && self::pn_cookies_manager_value_needs_assets($value)) {
						return true;
					}
				}
			}
		}

		return false;
	}

	private static function pn_cookies_manager_content_needs_assets($content)
	{
		if (!is_string($content) || '' === $content) {
			return false;
		}
		foreach (self::pn_cookies_manager_front_shortcode_tags() as $tag) {
			if (function_exists('has_shortcode') && has_shortcode($content, $tag)) {
				return true;
			}
		}
		return self::pn_cookies_manager_value_needs_assets($content);
	}

	/** Shortcode/block/class markers inside a string, array or object. */
	private static function pn_cookies_manager_value_needs_assets($value)
	{
		if (is_array($value) || is_object($value)) {
			$value = function_exists('wp_json_encode') ? wp_json_encode($value) : '';
		}
		if (!is_string($value) || '' === $value) {
			return false;
		}
		foreach (self::pn_cookies_manager_front_shortcode_tags() as $tag) {
			if (false !== strpos($value, '[' . $tag)) {
				return true;
			}
		}
		if (false !== strpos($value, '<!-- wp:pn-cookies-manager/')) {
			return true;
		}
		return (bool) preg_match('/(pn-cookies-manager-(cookies-list|call-to-action|form|popup)[\s"\x27]|data-pn-cookies-manager-)/', $value);
	}

	/**
	 * Enqueue the common assets at render time. Safety net for a
	 * shortcode/block the enqueue-time check could not see (theme or
	 * FSE template, another plugin's output): WordPress prints the
	 * late styles/scripts in the footer, so the form still works.
	 */
	public static function pn_cookies_manager_enqueue_front_assets_late()
	{
		if (is_admin() || null === self::$instance) {
			return;
		}
		if (wp_style_is(self::$instance->plugin_name, 'enqueued') && wp_script_is(self::$instance->plugin_name, 'enqueued')) {
			return;
		}
		self::$front_assets_needed = true;
		self::$instance->pn_cookies_manager_enqueue_styles(true);
		self::$instance->pn_cookies_manager_enqueue_scripts(true);
	}

	/** do_shortcode_tag filter: late-enqueue for our shortcodes. */
	public static function pn_cookies_manager_maybe_enqueue_on_shortcode($output, $tag)
	{
		if (!is_admin() && in_array($tag, self::pn_cookies_manager_front_shortcode_tags(), true)) {
			self::pn_cookies_manager_enqueue_front_assets_late();
		}
		return $output;
	}

	/** render_block filter: late-enqueue for our blocks. */
	public static function pn_cookies_manager_maybe_enqueue_on_block($block_content, $block)
	{
		if (!is_admin() && isset($block['blockName']) && is_string($block['blockName']) && 0 === strpos($block['blockName'], 'pn-cookies-manager/')) {
			self::pn_cookies_manager_enqueue_front_assets_late();
		}
		return $block_content;
	}


	/**
	 * Register the stylesheets.
	 *
	 * @since    1.0.0
	 */
	public function pn_cookies_manager_enqueue_styles($force = false) {
		// Front end: the consent banner does not need this admin/form
		// bundle (its assets live in the Public class and always load);
		// here only pages with a plugin shortcode/block/form, or the
		// pn_cookies_manager_force_front_assets filter, load it.
		// $force === true is the late render-time enqueue; in wp-admin
		// $force is the hook suffix and assets load only on plugin
		// screens (pn_cookies_manager_is_own_admin_screen()).
		if (true !== $force && ((is_admin() && !self::pn_cookies_manager_is_own_admin_screen(is_string($force) ? $force : '')) || (!is_admin() && !self::pn_cookies_manager_front_assets_needed()))) {
			return;
		}
		if (!wp_style_is('wph-material-icons-outlined', 'enqueued')) {
			wp_enqueue_style('wph-material-icons-outlined', PN_COOKIES_MANAGER_URL . 'assets/css/material-icons-outlined.min.css', [], $this->version, 'all');
    }

    if (!wp_style_is($this->plugin_name . '-popups', 'enqueued')) {
			wp_enqueue_style($this->plugin_name . '-popups', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-popups.css', [], $this->version, 'all');
    }

    if (!wp_style_is($this->plugin_name . '-selector', 'enqueued')) {
			wp_enqueue_style($this->plugin_name . '-selector', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-selector.css', [], ( defined( 'PN_COOKIES_MANAGER_DIR' ) && file_exists( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager-selector.css' ) ? filemtime( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager-selector.css' ) : ( $this->version ) ), 'all');
    }

    if (!wp_style_is('wph-trumbowyg', 'enqueued')) {
			wp_enqueue_style('wph-trumbowyg', PN_COOKIES_MANAGER_URL . 'assets/css/trumbowyg.min.css', [], $this->version, 'all');
    }

    if (!wp_style_is($this->plugin_name . '-tooltip', 'enqueued')) {
			wp_enqueue_style($this->plugin_name . '-tooltip', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-tooltip.css', [], $this->version, 'all');
    }

    if (!wp_style_is('wph-owl', 'enqueued')) {
			wp_enqueue_style('wph-owl', PN_COOKIES_MANAGER_URL . 'assets/css/owl.min.css', [], $this->version, 'all');
    }

		wp_enqueue_style($this->plugin_name, PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager.css', [], ( defined( 'PN_COOKIES_MANAGER_DIR' ) && file_exists( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager.css' ) ? filemtime( PN_COOKIES_MANAGER_DIR . 'assets/css/pn-cookies-manager.css' ) : ( $this->version ) ), 'all');

		// Inject dynamic color variables from options into :root
		$colors_map = [
			'--pn-cookies-manager-color-main' => get_option('pn_cookies_manager_color_main'),
			'--pn-cookies-manager-bg-color-main' => get_option('pn_cookies_manager_bg_color_main'),
			'--pn-cookies-manager-border-color-main' => get_option('pn_cookies_manager_border_color_main'),
			'--pn-cookies-manager-color-main-alt' => get_option('pn_cookies_manager_color_main_alt'),
			'--pn-cookies-manager-bg-color-main-alt' => get_option('pn_cookies_manager_bg_color_main_alt'),
			'--pn-cookies-manager-border-color-main-alt' => get_option('pn_cookies_manager_border_color_main_alt'),
			'--pn-cookies-manager-color-main-blue' => get_option('pn_cookies_manager_color_main_blue'),
			'--pn-cookies-manager-color-main-grey' => get_option('pn_cookies_manager_color_main_grey'),
		];

		$vars = [];
		foreach ($colors_map as $var => $val) {
			if (!empty($val) && is_string($val)) {
				$clean = preg_replace('/[^a-zA-Z0-9#%(),.\- ]/', '', $val);
				$vars[] = esc_attr($var) . ':' . esc_attr($clean);
			}
		}
		if (!empty($vars)) {
			$inline_css = ':root{' . implode(';', $vars) . ';}';
			wp_add_inline_style($this->plugin_name, $inline_css);
		}
	}

	/**
	 * Register the JavaScript.
	 *
	 * @since    1.0.0
	 */
	public function pn_cookies_manager_enqueue_scripts($force = false) {
		if (true !== $force && ((is_admin() && !self::pn_cookies_manager_is_own_admin_screen(is_string($force) ? $force : '')) || (!is_admin() && !self::pn_cookies_manager_front_assets_needed()))) {
			return;
		}
    if(!wp_script_is('jquery-ui-sortable', 'enqueued')) {
			wp_enqueue_script('jquery-ui-sortable');
    }

    if(!wp_script_is('wph-trumbowyg', 'enqueued')) {
			wp_enqueue_script('wph-trumbowyg', PN_COOKIES_MANAGER_URL . 'assets/js/trumbowyg.min.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
    }

		wp_localize_script('wph-trumbowyg', 'pn_cookies_manager_trumbowyg', [
			'path' => PN_COOKIES_MANAGER_URL . 'assets/media/trumbowyg-icons.svg',
		]);

    if(!wp_script_is($this->plugin_name . '-popups', 'enqueued')) {
      wp_enqueue_script($this->plugin_name . '-popups', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-popups.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
    }

    if(!wp_script_is($this->plugin_name . '-selector', 'enqueued')) {
      wp_enqueue_script($this->plugin_name . '-selector', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-selector.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
    }

    if(!wp_script_is($this->plugin_name . '-tooltip', 'enqueued')) {
			wp_enqueue_script($this->plugin_name . '-tooltip', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-tooltip.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
    }

    if(!wp_script_is('wph-owl', 'enqueued')) {
			wp_enqueue_script('wph-owl', PN_COOKIES_MANAGER_URL . 'assets/js/owl.min.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
    }

		wp_enqueue_script($this->plugin_name, PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
		wp_enqueue_script($this->plugin_name . '-aux', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-aux.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
		wp_enqueue_script($this->plugin_name . '-forms', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-forms.js', ['jquery', 'jquery-ui-sortable'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);
		wp_enqueue_script($this->plugin_name . '-ajax', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-ajax.js', ['jquery'], $this->version, false, ['in_footer' => true, 'strategy' => 'defer']);

		wp_localize_script($this->plugin_name . '-ajax', 'pn_cookies_manager_ajax', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'pn_cookies_manager_ajax_nonce' => wp_create_nonce('pn-cookies-manager-nonce'),
		]);

		// Verify nonce for GET parameters
		$nonce_verified = false;
		if (!empty($_GET['pn_cookies_manager_nonce'])) {
			$nonce_verified = wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['pn_cookies_manager_nonce'])), 'pn-cookies-manager-get-nonce');
		}

		// Only process GET parameters if nonce is verified
		$pn_cookies_manager_action = '';
		$pn_cookies_manager_btn_id = '';
		$pn_cookies_manager_popup = '';
		$pn_cookies_manager_tab = '';

		if ($nonce_verified) {
			$pn_cookies_manager_action = isset($_GET['pn_cookies_manager_action']) ? sanitize_text_field(wp_unslash($_GET['pn_cookies_manager_action'])) : '';
			$pn_cookies_manager_btn_id = isset($_GET['pn_cookies_manager_btn_id']) ? sanitize_text_field(wp_unslash($_GET['pn_cookies_manager_btn_id'])) : '';
			$pn_cookies_manager_popup = isset($_GET['pn_cookies_manager_popup']) ? sanitize_text_field(wp_unslash($_GET['pn_cookies_manager_popup'])) : '';
			$pn_cookies_manager_tab = isset($_GET['pn_cookies_manager_tab']) ? sanitize_text_field(wp_unslash($_GET['pn_cookies_manager_tab'])) : '';
		}
		
		wp_localize_script($this->plugin_name, 'pn_cookies_manager_action', [
			'action' => $pn_cookies_manager_action,
			'btn_id' => $pn_cookies_manager_btn_id,
			'popup' => $pn_cookies_manager_popup,
			'tab' => $pn_cookies_manager_tab,
			'pn_cookies_manager_get_nonce' => wp_create_nonce('pn-cookies-manager-get-nonce'),
		]);

		wp_localize_script($this->plugin_name, 'pn_cookies_manager_path', [
			'main' => PN_COOKIES_MANAGER_URL,
			'assets' => PN_COOKIES_MANAGER_URL . 'assets/',
			'css' => PN_COOKIES_MANAGER_URL . 'assets/css/',
			'js' => PN_COOKIES_MANAGER_URL . 'assets/js/',
			'media' => PN_COOKIES_MANAGER_URL . 'assets/media/',
		]);

		wp_localize_script($this->plugin_name, 'pn_cookies_manager_i18n', [
			'an_error_has_occurred' => esc_html(__('An error has occurred. Please try again in a few minutes.', 'pn-cookies-manager')),
			'user_unlogged' => esc_html(__('Please create a new user or login to save the information.', 'pn-cookies-manager')),
			'saved_successfully' => esc_html(__('Saved successfully', 'pn-cookies-manager')),
			'removed_successfully' => esc_html(__('Removed successfully', 'pn-cookies-manager')),
			'edit_image' => esc_html(__('Edit image', 'pn-cookies-manager')),
			'edit_images' => esc_html(__('Edit images', 'pn-cookies-manager')),
			'select_image' => esc_html(__('Select image', 'pn-cookies-manager')),
			'select_images' => esc_html(__('Select images', 'pn-cookies-manager')),
			'edit_video' => esc_html(__('Edit video', 'pn-cookies-manager')),
			'edit_videos' => esc_html(__('Edit videos', 'pn-cookies-manager')),
			'select_video' => esc_html(__('Select video', 'pn-cookies-manager')),
			'select_videos' => esc_html(__('Select videos', 'pn-cookies-manager')),
			'edit_audio' => esc_html(__('Edit audio', 'pn-cookies-manager')),
			'edit_audios' => esc_html(__('Edit audios', 'pn-cookies-manager')),
			'select_audio' => esc_html(__('Select audio', 'pn-cookies-manager')),
			'select_audios' => esc_html(__('Select audios', 'pn-cookies-manager')),
			'edit_file' => esc_html(__('Edit file', 'pn-cookies-manager')),
			'edit_files' => esc_html(__('Edit files', 'pn-cookies-manager')),
			'select_file' => esc_html(__('Select file', 'pn-cookies-manager')),
			'select_files' => esc_html(__('Select files', 'pn-cookies-manager')),
			'upload_remove' => esc_html(__('Remove', 'pn-cookies-manager')),
			'ordered_element' => esc_html(__('Ordered element', 'pn-cookies-manager')),
			'select_option' => esc_html(__('Select option', 'pn-cookies-manager')),
			'select_options' => esc_html(__('Select options', 'pn-cookies-manager')),
			'copied' => esc_html(__('Copied', 'pn-cookies-manager')),

			// Audio recorder translations
			'ready_to_record' => esc_html(__('Ready to record', 'pn-cookies-manager')),
			'recording' => esc_html(__('Recording...', 'pn-cookies-manager')),
			'recording_stopped' => esc_html(__('Recording stopped. Ready to play or transcribe.', 'pn-cookies-manager')),
			'recording_completed' => esc_html(__('Recording completed. Ready to transcribe.', 'pn-cookies-manager')),
			'microphone_error' => esc_html(__('Error: Could not access microphone', 'pn-cookies-manager')),
			'no_audio_to_transcribe' => esc_html(__('No audio to transcribe', 'pn-cookies-manager')),
			'invalid_response_format' => esc_html(__('Invalid server response format', 'pn-cookies-manager')),
			'invalid_server_response' => esc_html(__('Invalid server response', 'pn-cookies-manager')),
			'transcription_completed' => esc_html(__('Transcription completed', 'pn-cookies-manager')),
			'no_transcription_received' => esc_html(__('No transcription received from server', 'pn-cookies-manager')),
			'transcription_error' => esc_html(__('Error in transcription', 'pn-cookies-manager')),
			'connection_error' => esc_html(__('Connection error', 'pn-cookies-manager')),
			'connection_error_server' => esc_html(__('Connection error: Could not connect to server', 'pn-cookies-manager')),
			'permission_error' => esc_html(__('Permission error: Security verification failed', 'pn-cookies-manager')),
			'server_error' => esc_html(__('Server error: Internal server problem', 'pn-cookies-manager')),
			'unknown_error' => esc_html(__('Unknown error', 'pn-cookies-manager')),
			'processing_error' => esc_html(__('Error processing audio', 'pn-cookies-manager')),
		]);

		// Initialize popups
		PN_COOKIES_MANAGER_Popups::instance();

		// Initialize selectors
		PN_COOKIES_MANAGER_Selector::instance();
		// Seasonal is instantiated while the enqueue hook is already
		// running, so the callback it registers for that hook would
		// never fire in this request; enqueue its stylesheet
		// directly, the same way Common attaches the selector assets.
		PN_COOKIES_MANAGER_Seasonal::instance()->enqueue_scripts(is_string($force) ? $force : '');
	}

  public function pn_cookies_manager_body_classes($classes) {
	  $classes[] = 'pn-cookies-manager-body';

	  if (!is_user_logged_in()) {
      $classes[] = 'pn-cookies-manager-body-unlogged';
    } else {
      $classes[] = 'pn-cookies-manager-body-logged-in';

      $user = new WP_User(get_current_user_id());
      foreach ($user->roles as $role) {
        $classes[] = 'pn-cookies-manager-body-' . $role;
      }
    }

	  return $classes;
  }
}
