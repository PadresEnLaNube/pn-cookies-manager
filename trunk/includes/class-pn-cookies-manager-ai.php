<?php
/**
 * AI layer: WordPress Abilities API, REST discovery and llms.txt.
 *
 * Additive integration for AI search engines and user agents, following
 * the PN suite AI layer design:
 *
 * - Abilities `pn/consent-status` and `pn/cookie-scan-report` registered
 *   with the WordPress Abilities API when available (WordPress 6.9+),
 *   guarded by function_exists() so older versions are unaffected.
 * - The same execute callbacks exposed over REST under `pn/v1`, plus the
 *   suite-wide discovery index (`/wp-json/pn/v1/abilities`) and OpenAPI
 *   document (`/wp-json/pn/v1/openapi.json`). Discovery registration is
 *   idempotent across PN plugins: the first plugin to run registers the
 *   routes, every plugin contributes its abilities through the
 *   `pn_ai_abilities` filter.
 * - A virtual `/llms.txt` endpoint, also idempotent across PN plugins
 *   via the `pn_ai_llms_txt_registered` filter; each plugin contributes
 *   its section through `pn_ai_llms_txt_sections`.
 * - AI crawlers are NOT blocked by default. Site owners who want to opt
 *   out can add robots.txt rules themselves, or return true from the
 *   `pn_cookies_manager_ai_block_ai_crawlers` filter to have this plugin
 *   append Disallow rules for the well-known AI crawlers. Nothing is
 *   written to robots.txt automatically.
 *
 * Everything is gated by the "AI integrations" setting
 * (`pn_cookies_manager_ai_integrations_enabled`, on by default). No
 * personal data is ever returned to anonymous callers: the consent
 * status ability only echoes the calling visitor's own `pncm_consent`
 * cookie, and the anonymised aggregate requires an admin capability.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.58
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PN_COOKIES_MANAGER_AI {

	/**
	 * Master setting option name. Stored as 'on' / '' by the settings form.
	 */
	const OPTION = 'pn_cookies_manager_ai_integrations_enabled';

	/**
	 * Consent categories, mirroring the banner and the analytics table.
	 *
	 * @var string[]
	 */
	private static $categories = array( 'necessary', 'functional', 'analytics', 'performance', 'advertising' );

	/**
	 * Ability ids already registered with the Abilities API in this request.
	 *
	 * @var array<string,bool>
	 */
	private static $registered_abilities = array();

	/**
	 * Whether the pn-suite ability category was registered successfully.
	 *
	 * @var bool
	 */
	private static $category_registered = false;
	private static $hooks_registered = false;

	/**
	 * Whether this plugin claimed the /llms.txt endpoint (first PN
	 * plugin to run wins; the rest only contribute their section).
	 *
	 * @var bool
	 */
	private static $llms_owner = false;

	/**
	 * Whether the AI integrations master setting is on.
	 *
	 * Public read is on by default; an explicit empty/'off' value saved
	 * from the settings form disables the whole layer.
	 *
	 * @since 1.0.58
	 * @return bool
	 */
	public static function enabled() {
		return get_option( self::OPTION, 'on' ) === 'on';
	}

	/**
	 * Hook the AI layer into WordPress.
	 *
	 * Called once from the core plugin class, which itself runs on
	 * `init` priority 0, so the hooks below still fire in this request.
	 *
	 * @since 1.0.58
	 */
	public static function register() {
		if ( self::$hooks_registered ) {
			return;
		}
		self::$hooks_registered = true;
		// Opt-in robots.txt rules for AI crawlers (no-op by default).
		// Registered even when AI integrations are off, because opting
		// out of AI crawling is independent of the abilities layer.
		add_filter( 'robots_txt', array( __CLASS__, 'robots_txt' ), 20, 2 );

		if ( ! self::enabled() ) {
			return;
		}

		// Contribute this plugin's abilities and llms.txt section to the
		// suite-wide filters, whoever ends up serving the endpoints.
		add_filter( 'pn_ai_abilities', array( __CLASS__, 'add_abilities_to_filter' ) );
		add_filter( 'pn_ai_llms_txt_sections', array( __CLASS__, 'add_llms_section' ) );

		// WordPress Abilities API (6.9+). Registration must happen only
		// on the dedicated hooks: registering on 'init' runs before
		// wp_abilities_api_init and triggers "registered too early"
		// notices (which also dirty REST JSON responses). On WordPress
		// versions without the Abilities API these hooks never fire and
		// the pn/v1 REST discovery/OpenAPI/llms.txt paths keep working.
		add_action( 'wp_abilities_api_categories_init', array( __CLASS__, 'register_ability_category' ) );
		add_action( 'wp_abilities_api_init', array( __CLASS__, 'register_abilities' ) );

		add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );

		// llms.txt: rewrite rule plus template_redirect fallback (the
		// fallback also covers plain permalinks / stale rewrite rules).
		add_action( 'init', array( __CLASS__, 'register_llms_txt' ), 20 );
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_serve_llms_txt' ), 0 );
	}

	/* ------------------------------------------------------------------
	 * Ability definitions (single source of truth for Abilities + REST)
	 * ------------------------------------------------------------------ */

	/**
	 * Ability definitions for this plugin.
	 *
	 * @since 1.0.58
	 * @return array<string,array> Keyed by ability id.
	 */
	public static function abilities() {
		$category_schema = array(
			'type'        => 'object',
			'description' => 'Consent state per cookie category. Necessary is always true.',
			'properties'  => array(
				'necessary'   => array( 'type' => 'boolean' ),
				'functional'  => array( 'type' => 'boolean' ),
				'analytics'   => array( 'type' => 'boolean' ),
				'performance' => array( 'type' => 'boolean' ),
				'advertising' => array( 'type' => 'boolean' ),
			),
		);

		return array(
			'pn/consent-status'     => array(
				'id'                  => 'pn/consent-status',
				'label'               => __( 'Cookie consent status', 'pn-cookies-manager' ),
				'description'         => 'Read the cookie consent state for this site. With scope "current" (default) it returns the calling visitor\'s own consent choices from their pncm_consent cookie, so an agent acting for that visitor can check which cookie categories (necessary, functional, analytics, performance, advertising) may be used before loading trackers or embeds; no account is needed and no third-party data is exposed. With scope "aggregate" it returns anonymised accept/reject/custom counts and per-category acceptance rates over the last N days and requires an administrator (manage_pn_cookies_manager_options or manage_options, e.g. via an Application Password). Read-only, no side effects.',
				'category'            => 'pn-suite',
				'plugin'              => 'pn-cookies-manager',
				'rest_route'          => '/wp-json/pn/v1/consent-status',
				'method'              => 'GET',
				'public'              => true,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'scope' => array(
							'type'        => 'string',
							'enum'        => array( 'current', 'aggregate' ),
							'default'     => 'current',
							'description' => 'current = the calling visitor\'s own consent (public); aggregate = anonymised site-wide counts (admin only).',
						),
						'days'  => array(
							'type'        => 'integer',
							'enum'        => array( 7, 30, 90, 0 ),
							'default'     => 30,
							'description' => 'Aggregate window in days; 0 means all time. Ignored for scope "current".',
						),
					),
					'additionalProperties' => false,
				),
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'scope'           => array( 'type' => 'string', 'enum' => array( 'current', 'aggregate' ) ),
						'consent_given'   => array( 'type' => 'boolean', 'description' => 'Current scope: whether the visitor has made a choice yet.' ),
						'status'          => array( 'type' => 'string', 'enum' => array( 'not_given', 'accepted_all', 'rejected_all', 'custom' ) ),
						'categories'      => $category_schema,
						'cookie_name'     => array( 'type' => 'string' ),
						'policy_version'  => array( 'type' => 'string' ),
						'privacy_url'     => array( 'type' => 'string', 'format' => 'uri' ),
						'days'            => array( 'type' => 'integer', 'description' => 'Aggregate scope: window used.' ),
						'totals'          => array(
							'type'       => 'object',
							'properties' => array(
								'accept_all' => array( 'type' => 'integer' ),
								'reject_all' => array( 'type' => 'integer' ),
								'custom'     => array( 'type' => 'integer' ),
								'decisions'  => array( 'type' => 'integer' ),
							),
						),
						'category_rates'  => array(
							'type'        => 'object',
							'description' => 'Aggregate scope: accepted/rejected counts and acceptance rate (0-1, null when no data) per non-necessary category.',
							'additionalProperties' => array(
								'type'       => 'object',
								'properties' => array(
									'accepted' => array( 'type' => 'integer' ),
									'rejected' => array( 'type' => 'integer' ),
									'rate'     => array( 'type' => array( 'number', 'null' ) ),
								),
							),
						),
					),
				),
				'execute_callback'    => array( __CLASS__, 'execute_consent_status' ),
				'permission_callback' => array( __CLASS__, 'permission_consent_status' ),
			),
			'pn/cookie-scan-report' => array(
				'id'                  => 'pn/cookie-scan-report',
				'label'               => __( 'Cookie scan & compliance report', 'pn-cookies-manager' ),
				'description'         => 'Admin-only compliance summary for this site: date and size of the latest cookie scan, detected cookies grouped by category, how many cookies are registered in the cookie registry per category, which detected cookies are not registered yet (the usual compliance gap to fix), the latest scheduled weekly scan report with its changes versus the previous run (new/removed cookies, cookies or third-party scripts present before consent, next scheduled run), and the current privacy configuration (script blocking, Google Consent Mode v2, GPC, regional defaults, consent analytics, privacy policy URL). Use it to audit whether the site\'s cookie setup is complete before advising changes. Read-only; it does not start a new scan. Requires manage_pn_cookies_manager_options or manage_options (e.g. via an Application Password).',
				'category'            => 'pn-suite',
				'plugin'              => 'pn-cookies-manager',
				'rest_route'          => '/wp-json/pn/v1/cookie-scan-report',
				'method'              => 'GET',
				'public'              => false,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'include_cookies' => array(
							'type'        => 'boolean',
							'default'     => false,
							'description' => 'Also return the detected cookie list from the latest scan (name, category, provider, domain, duration, purpose; capped at 200).',
						),
					),
					'additionalProperties' => false,
				),
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'last_scan'            => array(
							'type'        => array( 'object', 'null' ),
							'description' => 'Latest scan metadata, or null when no scan has run yet.',
							'properties'  => array(
								'id'            => array( 'type' => 'integer' ),
								'scan_date'     => array( 'type' => 'string' ),
								'cookies_count' => array( 'type' => 'integer' ),
								'urls_scanned'  => array( 'type' => 'integer' ),
								'errors_count'  => array( 'type' => 'integer' ),
							),
						),
						'detected_by_category' => array(
							'type'                 => 'object',
							'additionalProperties' => array( 'type' => 'integer' ),
						),
						'registry'             => array(
							'type'       => 'object',
							'properties' => array(
								'total'       => array( 'type' => 'integer' ),
								'by_category' => array(
									'type'                 => 'object',
									'additionalProperties' => array( 'type' => 'integer' ),
								),
							),
						),
						'unregistered_detected' => array(
							'type'        => 'array',
							'description' => 'Names of cookies found by the latest scan that are not in the registry.',
							'items'       => array( 'type' => 'string' ),
						),
						'compliance'           => array(
							'type'       => 'object',
							'properties' => array(
								'script_blocking_enabled' => array( 'type' => 'boolean' ),
								'google_consent_mode'     => array( 'type' => 'boolean' ),
								'gcm_mode'                => array( 'type' => 'string' ),
								'gpc_enabled'             => array( 'type' => 'boolean' ),
								'regional_defaults'       => array( 'type' => 'string' ),
								'consent_analytics'       => array( 'type' => 'boolean' ),
								'privacy_url'             => array( 'type' => 'string', 'format' => 'uri' ),
								'cookie_expiry_days'      => array( 'type' => array( 'integer', 'null' ) ),
							),
						),
						'scheduled_scan'       => array(
							'type'        => 'object',
							'description' => 'Scheduled weekly scan: enabled/email-alert flags, next run (UTC), and the latest change report (date, trigger, status, pages/cookies, unregistered cookies, pre-consent findings, correctly blocked hosts, baseline/relevant-change flags, new/removed cookies, new pre-consent findings, newly unregistered cookies). Cookie names and hosts only, never values.',
							'properties'  => array(
								'enabled'       => array( 'type' => 'boolean' ),
								'email_alerts'  => array( 'type' => 'boolean' ),
								'next_run'      => array( 'type' => array( 'string', 'null' ) ),
								'latest_report' => array( 'type' => array( 'object', 'null' ) ),
							),
						),
						'cookies'              => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'name'     => array( 'type' => 'string' ),
									'category' => array( 'type' => 'string' ),
									'provider' => array( 'type' => 'string' ),
									'domain'   => array( 'type' => 'string' ),
									'duration' => array( 'type' => 'string' ),
									'purpose'  => array( 'type' => 'string' ),
								),
							),
						),
					),
				),
				'execute_callback'    => array( __CLASS__, 'execute_cookie_scan_report' ),
				'permission_callback' => array( __CLASS__, 'permission_admin' ),
			),
		);
	}

	/**
	 * Contribute this plugin's abilities to the suite-wide filter.
	 *
	 * @since 1.0.58
	 * @param array $abilities Abilities collected so far, keyed by id.
	 * @return array
	 */
	public static function add_abilities_to_filter( $abilities ) {
		if ( ! is_array( $abilities ) ) {
			$abilities = array();
		}
		foreach ( self::abilities() as $id => $ability ) {
			if ( ! isset( $abilities[ $id ] ) ) {
				$abilities[ $id ] = $ability;
			}
		}
		return $abilities;
	}

	/**
	 * All PN abilities known on this site, via the suite filter.
	 *
	 * @since 1.0.58
	 * @return array<string,array>
	 */
	private static function all_abilities() {
		$abilities = apply_filters( 'pn_ai_abilities', array() );
		return is_array( $abilities ) ? $abilities : array();
	}

	/* ------------------------------------------------------------------
	 * WordPress Abilities API registration
	 * ------------------------------------------------------------------ */

	/**
	 * Register the shared pn-suite ability category, when supported.
	 *
	 * @since 1.0.58
	 */
	public static function register_ability_category() {
		if ( self::$category_registered || ! function_exists( 'wp_register_ability_category' ) ) {
			return;
		}
		if ( ( function_exists( 'wp_has_ability_category' ) && wp_has_ability_category( 'pn-suite' ) )
			|| ( function_exists( 'wp_get_ability_category' ) && wp_get_ability_category( 'pn-suite' ) ) ) {
			self::$category_registered = true;
			return;
		}
		$result = wp_register_ability_category(
			'pn-suite',
			array(
				'label'       => __( 'PN Suite', 'pn-cookies-manager' ),
				'description' => __( 'Abilities provided by the PN suite of WordPress plugins (Padres en la Nube): CRM, email marketing, users, tasks/bookings, cookie consent and learning.', 'pn-cookies-manager' ),
			)
		);
		if ( ! is_wp_error( $result ) ) {
			self::$category_registered = true;
		}
	}

	/**
	 * Register this plugin's abilities with the Abilities API.
	 *
	 * No-op on WordPress versions without wp_register_ability(); the
	 * REST routes below provide the same operations there.
	 *
	 * @since 1.0.58
	 */
	public static function register_abilities() {
		if ( ! function_exists( 'wp_register_ability' ) ) {
			return;
		}
		// The pn-suite category is registered only on
		// wp_abilities_api_categories_init (see register()).

		foreach ( self::abilities() as $id => $ability ) {
			if ( isset( self::$registered_abilities[ $id ] ) ) {
				continue;
			}
			if ( ( function_exists( 'wp_has_ability' ) && wp_has_ability( $id ) )
				|| ( function_exists( 'wp_get_ability' ) && wp_get_ability( $id ) ) ) {
				self::$registered_abilities[ $id ] = true;
				continue;
			}
			$result = wp_register_ability(
				$id,
				array(
					'label'               => $ability['label'],
					'description'         => $ability['description'],
					'category'            => 'pn-suite',
					'input_schema'        => $ability['input_schema'],
					'output_schema'       => $ability['output_schema'],
					'execute_callback'    => $ability['execute_callback'],
					'permission_callback' => $ability['permission_callback'],
					'meta'                => array(
						'show_in_rest' => true,
						'annotations' => array(
							'readonly'    => true,
							'destructive' => false,
							'idempotent'  => true,
						),
						'rest_route'  => $ability['rest_route'],
					),
				)
			);
			if ( ! is_wp_error( $result ) ) {
				self::$registered_abilities[ $id ] = true;
			}
		}
	}

	/* ------------------------------------------------------------------
	 * REST routes (pn/v1)
	 * ------------------------------------------------------------------ */

	/**
	 * Register REST routes, reusing the ability execute callbacks.
	 *
	 * The discovery routes are suite-wide and idempotent: whichever PN
	 * plugin runs first registers them, and their handlers read the
	 * `pn_ai_abilities` filter so they list every PN plugin's abilities.
	 *
	 * @since 1.0.58
	 */
	public static function register_rest_routes() {
		$routes = array();
		if ( function_exists( 'rest_get_server' ) ) {
			$server = rest_get_server();
			if ( $server ) {
				$routes = $server->get_routes();
			}
		}

		foreach ( self::abilities() as $ability ) {
			$route = str_replace( '/wp-json/pn/v1', '', $ability['rest_route'] );
			if ( isset( $routes[ '/pn/v1' . $route ] ) ) {
				continue;
			}
			register_rest_route(
				'pn/v1',
				$route,
				array(
					'methods'             => $ability['method'],
					'callback'            => $ability['execute_callback'],
					'permission_callback' => $ability['permission_callback'],
					'args'                => self::rest_args_from_schema( $ability['input_schema'] ),
				)
			);
		}

		if ( ! isset( $routes['/pn/v1/abilities'] ) ) {
			register_rest_route(
				'pn/v1',
				'/abilities',
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'rest_abilities_index' ),
					// Schemas only, no site data: safe to expose publicly
					// so agents can discover the suite.
					'permission_callback' => '__return_true',
				)
			);
		}

		if ( ! isset( $routes['/pn/v1/openapi.json'] ) ) {
			register_rest_route(
				'pn/v1',
				'/openapi.json',
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'rest_openapi' ),
					'permission_callback' => '__return_true',
				)
			);
		}
	}

	/**
	 * Convert an ability input JSON Schema into REST route args.
	 *
	 * @since 1.0.58
	 * @param array $schema Input JSON Schema.
	 * @return array
	 */
	private static function rest_args_from_schema( $schema ) {
		$args = array();
		if ( empty( $schema['properties'] ) || ! is_array( $schema['properties'] ) ) {
			return $args;
		}
		foreach ( $schema['properties'] as $name => $property ) {
			$arg = array(
				'description' => isset( $property['description'] ) ? $property['description'] : '',
				'type'        => isset( $property['type'] ) ? $property['type'] : 'string',
				'required'    => false,
			);
			if ( isset( $property['enum'] ) ) {
				$arg['enum'] = $property['enum'];
			}
			if ( isset( $property['default'] ) ) {
				$arg['default'] = $property['default'];
			}
			if ( 'integer' === $arg['type'] ) {
				$arg['sanitize_callback'] = 'absint';
			} elseif ( 'boolean' === $arg['type'] ) {
				$arg['sanitize_callback'] = 'rest_sanitize_boolean';
			} else {
				$arg['sanitize_callback'] = 'sanitize_text_field';
			}
			$args[ $name ] = $arg;
		}
		return $args;
	}

	/**
	 * Discovery index: every registered PN ability with its schemas.
	 *
	 * @since 1.0.58
	 * @return array
	 */

	/** Canonical ability route: /pn/v1/... regardless of how a plugin declared it. */
	private static function normalize_ability_route($route) {
	  $route = '/' . ltrim((string) $route, '/');
	  if (strpos($route, '/wp-json/') === 0) {
	    $route = substr($route, strlen('/wp-json'));
	  }
	  if ($route !== '/pn/v1' && strpos($route, '/pn/v1/') !== 0) {
	    $route = '/pn/v1' . $route;
	  }
	  return $route;
	}

	public static function rest_abilities_index() {
		$index = array();
		foreach ( self::all_abilities() as $id => $ability ) {
			if ( ! is_array( $ability ) ) {
				continue;
			}
			$index[] = array(
				'id'            => isset( $ability['id'] ) ? $ability['id'] : $id,
				'label'         => isset( $ability['label'] ) ? $ability['label'] : '',
				'description'   => isset( $ability['description'] ) ? $ability['description'] : '',
				'category'      => isset( $ability['category'] ) ? $ability['category'] : 'pn-suite',
				'plugin'        => isset( $ability['plugin'] ) ? $ability['plugin'] : '',
				'method'        => isset( $ability['method'] ) ? $ability['method'] : 'GET',
				'rest_route'    => ! empty( $ability['rest_route'] ) ? self::normalize_ability_route( $ability['rest_route'] ) : '',
				'rest_url'      => ! empty( $ability['rest_route'] ) ? rest_url( ltrim( self::normalize_ability_route( $ability['rest_route'] ), '/' ) ) : '',
				'public'        => ! empty( $ability['public'] ),
				'input_schema'  => isset( $ability['input_schema'] ) ? $ability['input_schema'] : array( 'type' => 'object' ),
				'output_schema' => isset( $ability['output_schema'] ) ? $ability['output_schema'] : array( 'type' => 'object' ),
			);
		}

		return array(
			'namespace' => 'pn/v1',
			'abilities' => $index,
			'openapi'   => rest_url( 'pn/v1/openapi.json' ),
			'auth'      => 'Authenticated abilities use WordPress Application Passwords (HTTP Basic auth over HTTPS). Public abilities need no auth.',
		);
	}

	/**
	 * OpenAPI 3.0 document generated from the registered PN abilities.
	 *
	 * @since 1.0.58
	 * @return array
	 */
	public static function rest_openapi() {
		$paths = array(
			'/wp-json/pn/v1/abilities'    => array(
				'get' => array(
					'operationId' => 'pn_abilities_index',
					'summary'     => 'Index of registered PN suite abilities (schemas only).',
					'responses'   => array( '200' => array( 'description' => 'Ability index.' ) ),
				),
			),
			'/wp-json/pn/v1/openapi.json' => array(
				'get' => array(
					'operationId' => 'pn_openapi',
					'summary'     => 'This OpenAPI document.',
					'responses'   => array( '200' => array( 'description' => 'OpenAPI 3.0 document.' ) ),
				),
			),
		);

		foreach ( self::all_abilities() as $id => $ability ) {
			if ( ! is_array( $ability ) || empty( $ability['rest_route'] ) ) {
				continue;
			}
			$method     = strtolower( isset( $ability['method'] ) ? $ability['method'] : 'GET' );
			$parameters = array();
			if ( ! empty( $ability['input_schema']['properties'] ) && is_array( $ability['input_schema']['properties'] ) ) {
				foreach ( $ability['input_schema']['properties'] as $name => $property ) {
					$parameters[] = array(
						'name'        => $name,
						'in'          => 'query',
						'required'    => false,
						'description' => isset( $property['description'] ) ? $property['description'] : '',
						'schema'      => $property,
					);
				}
			}
			$paths[ '/wp-json' . self::normalize_ability_route( $ability['rest_route'] ) ][ $method ] = array(
				'operationId' => str_replace( array( '/', '-' ), '_', isset( $ability['id'] ) ? $ability['id'] : $id ),
				'summary'     => isset( $ability['label'] ) ? $ability['label'] : $id,
				'description' => isset( $ability['description'] ) ? $ability['description'] : '',
				'parameters'  => $parameters,
				'responses'   => array(
					'200' => array(
						'description' => 'Successful response.',
						'content'     => array(
							'application/json' => array(
								'schema' => isset( $ability['output_schema'] ) ? $ability['output_schema'] : array( 'type' => 'object' ),
							),
						),
					),
				),
			);
		}

		return array(
			'openapi'    => '3.0.3',
			'info'       => array(
				'title'       => 'PN Suite abilities',
				'description' => 'AI/agent abilities exposed by the PN suite of WordPress plugins on this site. Authenticated operations use WordPress Application Passwords.',
				'version'     => defined( 'PN_COOKIES_MANAGER_VERSION' ) ? PN_COOKIES_MANAGER_VERSION : '1.0.58',
			),
			'servers'    => array( array( 'url' => home_url( '/' ) ) ),
			'paths'      => $paths,
			'components' => array(
				'securitySchemes' => array(
					'applicationPasswords' => array(
						'type'        => 'http',
						'scheme'      => 'basic',
						'description' => 'WordPress Application Password for a user with the capability each operation requires.',
					),
				),
			),
		);
	}

	/* ------------------------------------------------------------------
	 * Permissions and execution
	 * ------------------------------------------------------------------ */

	/**
	 * Normalise ability input from the Abilities API (array) or REST
	 * (WP_REST_Request) into a plain array.
	 *
	 * @since 1.0.58
	 * @param mixed $input Raw input.
	 * @return array
	 */
	private static function normalize_input( $input ) {
		if ( $input instanceof WP_REST_Request ) {
			$params = $input->get_params();
			return is_array( $params ) ? $params : array();
		}
		return is_array( $input ) ? $input : array();
	}

	/**
	 * Whether the current user may read admin compliance data.
	 *
	 * Mirrors the capability used by the settings/analytics screens,
	 * with manage_options as a fallback for sites where the custom
	 * capability was never granted.
	 *
	 * @since 1.0.58
	 * @return bool
	 */
	private static function current_user_is_admin() {
		return current_user_can( 'manage_pn_cookies_manager_options' ) || current_user_can( 'manage_options' );
	}

	/**
	 * Permission for pn/cookie-scan-report (admin only).
	 *
	 * @since 1.0.58
	 * @param mixed $input Ability input or REST request (unused).
	 * @return bool
	 */
	public static function permission_admin( $input = null ) {
		return self::current_user_is_admin();
	}

	/**
	 * Permission for pn/consent-status.
	 *
	 * The "current" scope only echoes the caller's own consent cookie,
	 * so it is public. The "aggregate" scope exposes site-wide counts
	 * and requires an administrator.
	 *
	 * @since 1.0.58
	 * @param mixed $input Ability input or REST request.
	 * @return bool
	 */
	public static function permission_consent_status( $input = null ) {
		$params = self::normalize_input( $input );
		$scope  = isset( $params['scope'] ) ? sanitize_text_field( $params['scope'] ) : 'current';
		if ( 'aggregate' === $scope ) {
			return self::current_user_is_admin();
		}
		return true;
	}

	/**
	 * Execute pn/consent-status.
	 *
	 * @since 1.0.58
	 * @param mixed $input Ability input or REST request.
	 * @return array
	 */
	public static function execute_consent_status( $input = null ) {
		$params = self::normalize_input( $input );
		$scope  = isset( $params['scope'] ) ? sanitize_text_field( $params['scope'] ) : 'current';

		if ( 'aggregate' === $scope ) {
			$days = isset( $params['days'] ) ? absint( $params['days'] ) : 30;
			if ( ! in_array( $days, array( 7, 30, 90, 0 ), true ) ) {
				$days = 30;
			}
			return self::aggregate_consent( $days );
		}

		return self::current_consent();
	}

	/**
	 * The calling visitor's own consent, from their pncm_consent cookie.
	 *
	 * Parsing mirrors the public banner / script blocker code: the
	 * cookie holds URL-encoded JSON keyed by category.
	 *
	 * @since 1.0.58
	 * @return array
	 */
	private static function current_consent() {
		$decoded = null;
		if ( isset( $_COOKIE['pncm_consent'] ) ) {
			$raw     = sanitize_text_field( wp_unslash( $_COOKIE['pncm_consent'] ) );
			$decoded = json_decode( urldecode( $raw ), true );
			if ( ! is_array( $decoded ) ) {
				$decoded = null;
			}
		}

		$categories = array( 'necessary' => true );
		foreach ( array( 'functional', 'analytics', 'performance', 'advertising' ) as $category ) {
			$categories[ $category ] = null !== $decoded && ! empty( $decoded[ $category ] );
		}

		if ( null === $decoded ) {
			$status = 'not_given';
		} elseif ( $categories['functional'] && $categories['analytics'] && $categories['performance'] && $categories['advertising'] ) {
			$status = 'accepted_all';
		} elseif ( ! $categories['functional'] && ! $categories['analytics'] && ! $categories['performance'] && ! $categories['advertising'] ) {
			$status = 'rejected_all';
		} else {
			$status = 'custom';
		}

		return array(
			'scope'          => 'current',
			'consent_given'  => null !== $decoded,
			'status'         => $status,
			'categories'     => $categories,
			'cookie_name'    => 'pncm_consent',
			'policy_version' => class_exists( 'PN_COOKIES_MANAGER_Analytics' ) ? PN_COOKIES_MANAGER_Analytics::get_policy_version() : '',
			'privacy_url'    => self::privacy_url(),
		);
	}

	/**
	 * Anonymised aggregate consent counts (admin only, enforced by the
	 * permission callback). Reads the daily analytics table; individual
	 * consent-log records are never exposed here.
	 *
	 * @since 1.0.58
	 * @param int $days Window in days; 0 = all time.
	 * @return array
	 */
	private static function aggregate_consent( $days ) {
		global $wpdb;
		$table = $wpdb->prefix . 'pncm_consent_analytics';

		$row = null;
		if ( self::table_exists( $table ) ) {
			$where = '';
			if ( $days > 0 ) {
				$since = gmdate( 'Y-m-d', strtotime( '-' . $days . ' days' ) );
				$where = $wpdb->prepare( 'WHERE date_stat >= %s', $since );
			}
			// Table name is a fixed plugin table with the site prefix.
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$row = $wpdb->get_row(
				"SELECT
					COALESCE(SUM(total_accept), 0) AS total_accept,
					COALESCE(SUM(total_reject), 0) AS total_reject,
					COALESCE(SUM(total_custom), 0) AS total_custom,
					COALESCE(SUM(cat_functional_accepted), 0) AS cat_functional_accepted,
					COALESCE(SUM(cat_functional_rejected), 0) AS cat_functional_rejected,
					COALESCE(SUM(cat_analytics_accepted), 0) AS cat_analytics_accepted,
					COALESCE(SUM(cat_analytics_rejected), 0) AS cat_analytics_rejected,
					COALESCE(SUM(cat_performance_accepted), 0) AS cat_performance_accepted,
					COALESCE(SUM(cat_performance_rejected), 0) AS cat_performance_rejected,
					COALESCE(SUM(cat_advertising_accepted), 0) AS cat_advertising_accepted,
					COALESCE(SUM(cat_advertising_rejected), 0) AS cat_advertising_rejected
				 FROM {$table} {$where}",
				ARRAY_A
			);
		}
		if ( ! is_array( $row ) ) {
			$row = array();
		}
		$get = function ( $key ) use ( $row ) {
			return isset( $row[ $key ] ) ? (int) $row[ $key ] : 0;
		};

		$rates = array();
		foreach ( array( 'functional', 'analytics', 'performance', 'advertising' ) as $category ) {
			$accepted = $get( 'cat_' . $category . '_accepted' );
			$rejected = $get( 'cat_' . $category . '_rejected' );
			$total    = $accepted + $rejected;
			$rates[ $category ] = array(
				'accepted' => $accepted,
				'rejected' => $rejected,
				'rate'     => $total > 0 ? round( $accepted / $total, 4 ) : null,
			);
		}

		$accept = $get( 'total_accept' );
		$reject = $get( 'total_reject' );
		$custom = $get( 'total_custom' );

		return array(
			'scope'          => 'aggregate',
			'days'           => $days,
			'totals'         => array(
				'accept_all' => $accept,
				'reject_all' => $reject,
				'custom'     => $custom,
				'decisions'  => $accept + $reject + $custom,
			),
			'category_rates' => $rates,
		);
	}

	/**
	 * Execute pn/cookie-scan-report (admin only, enforced by the
	 * permission callback). Summarises the latest stored scan; it does
	 * not start a new one.
	 *
	 * @since 1.0.58
	 * @param mixed $input Ability input or REST request.
	 * @return array
	 */
	public static function execute_cookie_scan_report( $input = null ) {
		global $wpdb;
		$params          = self::normalize_input( $input );
		$include_cookies = ! empty( $params['include_cookies'] ) && rest_sanitize_boolean( $params['include_cookies'] );

		// Short-lived transient cache (default 5 minutes): building
		// the report decodes the latest scan JSON and walks the
		// registry, and agents tend to poll it. Saving or deleting a
		// scan invalidates both variants immediately (see
		// PN_COOKIES_MANAGER_Scanner); registry/compliance option
		// changes are bounded by the TTL. Filter
		// pn_cookies_manager_cookie_scan_report_cache_ttl (seconds,
		// 0 disables).
		$cache_ttl = (int) apply_filters( 'pn_cookies_manager_cookie_scan_report_cache_ttl', 5 * MINUTE_IN_SECONDS );
		$cache_key = 'pncm_ai_cookie_scan_report_' . ( $include_cookies ? '1' : '0' );
		if ( $cache_ttl > 0 ) {
			$cached = get_transient( $cache_key );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		// Cookie registry, as configured in Settings > Cookie Registry.
		$registry_by_category = array();
		$registered_ids       = array();
		$registry_total       = 0;
		foreach ( self::$categories as $category ) {
			$ids = get_option( 'pn_cookies_manager_cookies_' . $category . '_id', array() );
			if ( ! is_array( $ids ) ) {
				$ids = array();
			}
			$count = 0;
			foreach ( $ids as $id ) {
				if ( is_string( $id ) && '' !== trim( $id ) ) {
					$registered_ids[] = strtolower( trim( $id ) );
					$count++;
				}
			}
			$registry_by_category[ $category ] = $count;
			$registry_total                   += $count;
		}

		// Latest scan from the scanner table.
		$last_scan            = null;
		$detected_by_category = array();
		$unregistered         = array();
		$cookies              = array();
		$table                = $wpdb->prefix . 'pn_cookies_manager_scans';
		if ( self::table_exists( $table ) ) {
			// Table name is a fixed plugin table with the site prefix.
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$scan = $wpdb->get_row( "SELECT id, scan_date, cookies_count, cookies_data, urls_scanned, errors FROM {$table} ORDER BY scan_date DESC, id DESC LIMIT 1" );
			if ( $scan ) {
				$errors    = json_decode( isset( $scan->errors ) ? $scan->errors : '', true );
				$last_scan = array(
					'id'            => (int) $scan->id,
					'scan_date'     => (string) $scan->scan_date,
					'cookies_count' => (int) $scan->cookies_count,
					'urls_scanned'  => (int) $scan->urls_scanned,
					'errors_count'  => is_array( $errors ) ? count( $errors ) : 0,
				);

				$detected = json_decode( isset( $scan->cookies_data ) ? $scan->cookies_data : '', true );
				if ( is_array( $detected ) ) {
					foreach ( $detected as $cookie ) {
						if ( ! is_array( $cookie ) || empty( $cookie['name'] ) || ! is_string( $cookie['name'] ) ) {
							continue;
						}
						$category = isset( $cookie['category'] ) && is_string( $cookie['category'] ) ? strtolower( $cookie['category'] ) : 'necessary';
						if ( ! in_array( $category, self::$categories, true ) ) {
							$category = 'necessary';
						}
						if ( ! isset( $detected_by_category[ $category ] ) ) {
							$detected_by_category[ $category ] = 0;
						}
						$detected_by_category[ $category ]++;

						if ( ! self::is_registered( $cookie['name'], $registered_ids ) ) {
							$unregistered[] = $cookie['name'];
						}

						if ( $include_cookies && count( $cookies ) < 200 ) {
							$cookies[] = array(
								'name'     => $cookie['name'],
								'category' => $category,
								'provider' => isset( $cookie['provider'] ) && is_string( $cookie['provider'] ) ? $cookie['provider'] : '',
								'domain'   => isset( $cookie['domain'] ) && is_string( $cookie['domain'] ) ? $cookie['domain'] : '',
								'duration' => isset( $cookie['duration'] ) && is_string( $cookie['duration'] ) ? $cookie['duration'] : '',
								'purpose'  => isset( $cookie['purpose'] ) && is_string( $cookie['purpose'] ) ? $cookie['purpose'] : '',
							);
						}
					}
				}
			}
		}

		$expiry = get_option( 'pn_cookies_manager_cookie_expiry', '' );

		$report = array(
			'last_scan'             => $last_scan,
			'detected_by_category'  => $detected_by_category,
			'registry'              => array(
				'total'       => $registry_total,
				'by_category' => $registry_by_category,
			),
			'unregistered_detected' => array_values( array_unique( $unregistered ) ),
			'compliance'            => array(
				'script_blocking_enabled' => get_option( 'pn_cookies_manager_script_blocking_enabled', '' ) === 'on',
				'google_consent_mode'     => get_option( 'pn_cookies_manager_google_consent_mode', '' ) === 'on',
				'gcm_mode'                => (string) get_option( 'pn_cookies_manager_gcm_mode', '' ),
				'gpc_enabled'             => get_option( 'pn_cookies_manager_gpc_enabled', '' ) === 'on',
				'regional_defaults'       => (string) get_option( 'pn_cookies_manager_gcm_regional_defaults', '' ),
				'consent_analytics'       => get_option( 'pn_cookies_manager_analytics_enabled', '' ) === 'on',
				'privacy_url'             => self::privacy_url(),
				'cookie_expiry_days'      => '' === $expiry || false === $expiry ? null : (int) $expiry,
			),
		);
		$report['scheduled_scan'] = class_exists( 'PN_COOKIES_MANAGER_Scheduled_Scan' )
			? PN_COOKIES_MANAGER_Scheduled_Scan::ability_summary()
			: array( 'enabled' => false, 'email_alerts' => false, 'next_run' => null, 'latest_report' => null );
		if ( $include_cookies ) {
			$report['cookies'] = $cookies;
		}
		if ( $cache_ttl > 0 ) {
			set_transient( $cache_key, $report, min( $cache_ttl, HOUR_IN_SECONDS ) );
		}
		return $report;
	}

	/**
	 * Whether a detected cookie name matches the registry, honouring
	 * trailing-wildcard entries such as `_ga_*`.
	 *
	 * @since 1.0.58
	 * @param string   $name           Detected cookie name.
	 * @param string[] $registered_ids Lower-cased registry ids.
	 * @return bool
	 */
	private static function is_registered( $name, $registered_ids ) {
		$name = strtolower( $name );
		foreach ( $registered_ids as $id ) {
			if ( $id === $name ) {
				return true;
			}
			if ( '*' === substr( $id, -1 ) && 0 === strpos( $name, rtrim( $id, '*' ) ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Whether a plugin table exists (fresh installs may not have run a
	 * scan or recorded consent yet).
	 *
	 * @since 1.0.58
	 * @param string $table Full table name with prefix.
	 * @return bool
	 */
	private static function table_exists( $table ) {
		global $wpdb;
		$found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
		return $found === $table;
	}

	/**
	 * Privacy policy URL: the banner setting first, then the WordPress
	 * privacy policy page.
	 *
	 * @since 1.0.58
	 * @return string
	 */
	private static function privacy_url() {
		$url = get_option( 'pn_cookies_manager_banner_privacy_url', '' );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
		if ( function_exists( 'get_privacy_policy_url' ) ) {
			$url = get_privacy_policy_url();
			return is_string( $url ) ? $url : '';
		}
		return '';
	}

	/* ------------------------------------------------------------------
	 * llms.txt
	 * ------------------------------------------------------------------ */

	/**
	 * Register the /llms.txt rewrite rule, once across the PN suite.
	 *
	 * The first PN plugin to run claims the endpoint through the
	 * `pn_ai_llms_txt_registered` filter; the others only contribute
	 * their section. Serving also works without the rewrite rule via
	 * the template_redirect fallback, so no rewrite flush is forced.
	 *
	 * @since 1.0.58
	 */
	public static function register_llms_txt() {
		if ( apply_filters( 'pn_ai_llms_txt_registered', false ) ) {
			return;
		}
		self::$llms_owner = true;
		add_filter( 'pn_ai_llms_txt_registered', '__return_true' );
		add_rewrite_rule( '^llms\.txt$', 'index.php?pn_ai_llms_txt=1', 'top' );
	}

	/**
	 * Whitelist the llms.txt query var.
	 *
	 * @since 1.0.58
	 * @param string[] $vars Public query vars.
	 * @return string[]
	 */
	public static function query_vars( $vars ) {
		$vars[] = 'pn_ai_llms_txt';
		return $vars;
	}

	/**
	 * Serve /llms.txt when this plugin claimed the endpoint.
	 *
	 * @since 1.0.58
	 */
	public static function maybe_serve_llms_txt() {
		// Only the PN plugin that claimed the endpoint serves it; the
		// others contribute their section through the sections filter.
		if ( ! self::$llms_owner || ! self::is_llms_txt_request() ) {
			return;
		}

		$sections = apply_filters( 'pn_ai_llms_txt_sections', array() );
		if ( ! is_array( $sections ) ) {
			$sections = array();
		}

		$lines   = array();
		$lines[] = '# ' . get_bloginfo( 'name' );
		$tagline = get_bloginfo( 'description' );
		if ( '' !== $tagline ) {
			$lines[] = '';
			$lines[] = '> ' . $tagline;
		}
		$lines[] = '';
		$lines[] = '- [Home](' . home_url( '/' ) . ')';
		$privacy = self::privacy_url();
		if ( '' !== $privacy ) {
			$lines[] = '- [Privacy policy](' . $privacy . ')';
		}
		$lines[] = '- [PN abilities index](' . rest_url( 'pn/v1/abilities' ) . ')';
		$lines[] = '- [PN OpenAPI document](' . rest_url( 'pn/v1/openapi.json' ) . ')';

		foreach ( $sections as $section ) {
			if ( is_string( $section ) && '' !== trim( $section ) ) {
				$lines[] = '';
				$lines[] = trim( $section );
			}
		}

		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain-text llms.txt document built from site options.
		exit;
	}

	/**
	 * Whether the current request targets /llms.txt at the site root
	 * (accounting for subdirectory installs).
	 *
	 * @since 1.0.58
	 * @return bool
	 */
	private static function is_llms_txt_request() {
		if ( get_query_var( 'pn_ai_llms_txt' ) ) {
			return true;
		}
		if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return false;
		}
		$request_path = wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		if ( ! is_string( $request_path ) ) {
			return false;
		}
		$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = is_string( $home_path ) ? trim( $home_path, '/' ) : '';
		$path      = trim( $request_path, '/' );
		if ( '' !== $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
			$path = substr( $path, strlen( $home_path ) + 1 );
		}
		return 'llms.txt' === $path;
	}

	/**
	 * This plugin's llms.txt section: privacy/consent summary.
	 *
	 * Only information already shown publicly in the consent banner is
	 * included (categories and registered cookie names).
	 *
	 * @since 1.0.58
	 * @param string[] $sections Sections collected so far.
	 * @return string[]
	 */
	public static function add_llms_section( $sections ) {
		if ( ! is_array( $sections ) ) {
			$sections = array();
		}

		$lines   = array();
		$lines[] = '## Privacy & cookie consent';
		$lines[] = '';
		$lines[] = 'This site uses PN Cookies Manager for GDPR/CCPA cookie consent. Visitors choose per category (necessary, functional, analytics, performance, advertising); their choice is stored in the `pncm_consent` cookie and non-necessary scripts are blocked until consent is given. Agents acting for a visitor can read that visitor\'s own consent state at ' . rest_url( 'pn/v1/consent-status' ) . ' (ability `pn/consent-status`).';
		$privacy = self::privacy_url();
		if ( '' !== $privacy ) {
			$lines[] = '';
			$lines[] = '- [Privacy policy](' . $privacy . ')';
		}

		$registered = array();
		foreach ( self::$categories as $category ) {
			$ids = get_option( 'pn_cookies_manager_cookies_' . $category . '_id', array() );
			if ( ! is_array( $ids ) ) {
				continue;
			}
			$names = array();
			foreach ( $ids as $id ) {
				if ( is_string( $id ) && '' !== trim( $id ) ) {
					$names[] = trim( $id );
				}
			}
			if ( ! empty( $names ) ) {
				$registered[] = '- ' . ucfirst( $category ) . ' cookies: ' . implode( ', ', $names );
			}
		}
		if ( ! empty( $registered ) ) {
			$lines[] = '';
			$lines[] = 'Registered cookies by category:';
			$lines   = array_merge( $lines, $registered );
		}

		$sections[] = implode( "\n", $lines );
		return $sections;
	}

	/* ------------------------------------------------------------------
	 * AI crawlers / robots.txt
	 * ------------------------------------------------------------------ */

	/**
	 * Append AI-crawler Disallow rules to the virtual robots.txt, but
	 * only when the site owner explicitly opts in via the
	 * `pn_cookies_manager_ai_block_ai_crawlers` filter. By default AI
	 * crawlers are not blocked and this returns the output unchanged.
	 *
	 * @since 1.0.58
	 * @param string $output Virtual robots.txt content.
	 * @param bool   $public Whether the site is public.
	 * @return string
	 */
	public static function robots_txt( $output, $public ) {
		if ( ! $public || ! apply_filters( 'pn_cookies_manager_ai_block_ai_crawlers', false ) ) {
			return $output;
		}
		$crawlers = array( 'GPTBot', 'ChatGPT-User', 'ClaudeBot', 'anthropic-ai', 'Google-Extended', 'CCBot', 'PerplexityBot', 'Bytespider', 'Meta-ExternalAgent' );
		$output  .= "\n# AI crawlers blocked at the site owner's request (PN Cookies Manager filter pn_cookies_manager_ai_block_ai_crawlers).\n";
		foreach ( $crawlers as $crawler ) {
			$output .= "User-agent: {$crawler}\nDisallow: /\n\n";
		}
		return $output;
	}
}
