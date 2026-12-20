<?php
/**
 * Regional privacy extras (phase 2): CCPA/CPRA opt-out, experimental
 * IAB TCF v2.2 support and cross-subdomain consent cookies.
 *
 * Everything in this class is opt-in and off by default:
 * - CCPA/CPRA "Do Not Sell or Share My Personal Information" link and
 *   opt-out panel (shortcodes + optional footer link), backed by a
 *   persistent opt-out cookie and connected to the existing GPC signal.
 * - Experimental, NON-CERTIFIED TCF v2.2 basics: a minimal configurable
 *   vendor list, a simplified TC core-string encoder and a basic
 *   window.__tcfapi stub (assets/js/public/pn-cookies-manager-tcf.js).
 *   This plugin is not a registered IAB CMP and the output must not be
 *   presented as certified TCF consent.
 * - Cross-subdomain consent: the consent cookie (and the CCPA opt-out
 *   and euconsent-v2 cookies) can be written for a validated parent
 *   domain so every subdomain of the same registrable domain shares
 *   one consent state.
 *
 * Settings are saved through the existing settings form (nonce +
 * administrator check in the form-save dispatcher); the
 * pre_update_option filters registered here additionally validate and
 * normalise every value no matter which path writes it (settings form,
 * settings import, auto-configure), failing closed to the safe value.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.63
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PN_COOKIES_MANAGER_Privacy_Extras {

	const OPT_CCPA_ENABLED   = 'pn_cookies_manager_ccpa_enabled';
	const OPT_CCPA_MODE      = 'pn_cookies_manager_ccpa_mode';
	const OPT_CCPA_PAGE_URL  = 'pn_cookies_manager_ccpa_page_url';
	const OPT_CCPA_FOOTER    = 'pn_cookies_manager_ccpa_footer_link';
	const OPT_TCF_ENABLED    = 'pn_cookies_manager_tcf_enabled';
	const OPT_TCF_CMP_ID     = 'pn_cookies_manager_tcf_cmp_id';
	const OPT_TCF_VENDORS    = 'pn_cookies_manager_tcf_vendors';
	const OPT_TCF_PUBLISHER  = 'pn_cookies_manager_tcf_publisher_cc';
	const OPT_COOKIE_DOMAIN  = 'pn_cookies_manager_cookie_domain';
	const OPTOUT_COOKIE      = 'pncm_ccpa_optout';

	/**
	 * Common multi-label public suffixes. This is intentionally a short
	 * list, not the full Public Suffix List; extend it with the
	 * pn_cookies_manager_public_suffixes filter when needed.
	 *
	 * @var string[]
	 */
	private static $public_suffixes = array(
		'co.uk', 'org.uk', 'ac.uk', 'gov.uk', 'me.uk', 'net.uk',
		'com.au', 'net.au', 'org.au', 'edu.au', 'gov.au',
		'co.nz', 'org.nz', 'net.nz',
		'com.br', 'com.mx', 'com.ar', 'com.co', 'com.pe', 'com.ve', 'com.pl', 'com.tr', 'com.ua',
		'co.jp', 'co.kr', 'co.in', 'co.za', 'co.il', 'co.id', 'co.th',
		'com.cn', 'com.tw', 'com.hk', 'com.sg', 'com.my', 'com.ph', 'com.vn', 'com.pk', 'com.bd', 'com.np', 'com.eg', 'com.ng', 'com.sa', 'com.ae',
		'org.pl', 'net.pl', 'gov.pl',
		'com.es', 'org.es', 'gob.es',
		'co.at', 'or.at', 'gv.at',
		'com.pt', 'org.pt', 'gov.pt',
		'com.gr', 'com.ro', 'com.hr', 'com.ru',
	);

	/**
	 * Register hooks: option validation, shortcodes, footer link and
	 * admin notices for stored-but-invalid values.
	 *
	 * @since 1.0.63
	 */
	public static function register() {
		$validated = array(
			self::OPT_CCPA_ENABLED,
			self::OPT_CCPA_MODE,
			self::OPT_CCPA_PAGE_URL,
			self::OPT_CCPA_FOOTER,
			self::OPT_TCF_ENABLED,
			self::OPT_TCF_CMP_ID,
			self::OPT_TCF_VENDORS,
			self::OPT_TCF_PUBLISHER,
			self::OPT_COOKIE_DOMAIN,
		);
		foreach ( $validated as $option ) {
			add_filter( 'pre_update_option_' . $option, array( __CLASS__, 'sanitize_option' ), 10, 3 );
			add_filter( 'pre_add_option_' . $option, array( __CLASS__, 'sanitize_option' ), 10, 3 );
		}

		add_shortcode( 'pn-cookies-manager-do-not-sell', array( __CLASS__, 'shortcode_do_not_sell' ) );
		add_shortcode( 'pn-cookies-manager-ccpa-opt-out', array( __CLASS__, 'shortcode_opt_out_panel' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_footer_link' ), 20 );
		add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );
	}

	/* ------------------------------------------------------------------
	 * Settings accessors (all default to off / empty)
	 * ------------------------------------------------------------------ */

	public static function ccpa_enabled() {
		return get_option( self::OPT_CCPA_ENABLED, '' ) === 'on';
	}

	public static function ccpa_mode() {
		$mode = get_option( self::OPT_CCPA_MODE, 'all' );
		return in_array( $mode, array( 'all', 'us' ), true ) ? $mode : 'all';
	}

	public static function ccpa_page_url() {
		$url = get_option( self::OPT_CCPA_PAGE_URL, '' );
		return is_string( $url ) ? self::sanitize_page_url( $url ) : '';
	}

	public static function tcf_enabled() {
		return get_option( self::OPT_TCF_ENABLED, '' ) === 'on';
	}

	public static function tcf_cmp_id() {
		$id = (int) get_option( self::OPT_TCF_CMP_ID, 0 );
		// CMP IDs are 12-bit in the TC string.
		return ( $id >= 0 && $id <= 4095 ) ? $id : 0;
	}

	public static function tcf_publisher_cc() {
		$cc = strtoupper( (string) get_option( self::OPT_TCF_PUBLISHER, '' ) );
		return preg_match( '/^[A-Z]{2}$/', $cc ) ? $cc : 'ES';
	}

	/**
	 * Whether the visitor's browser carries the persistent CCPA opt-out.
	 *
	 * @since 1.0.63
	 * @return bool
	 */
	public static function ccpa_opted_out() {
		if ( ! isset( $_COOKIE[ self::OPTOUT_COOKIE ] ) ) {
			return false;
		}
		return sanitize_text_field( wp_unslash( $_COOKIE[ self::OPTOUT_COOKIE ] ) ) === '1';
	}

	/**
	 * Whether the Do Not Sell link should be shown to this visitor.
	 * In "us" mode the region comes from the same trusted-proxy
	 * geolocation as the regional consent defaults; an unknown region
	 * hides the link, so that mode needs a trusted proxy configured.
	 *
	 * @since 1.0.63
	 * @return bool
	 */
	public static function ccpa_link_visible() {
		if ( ! self::ccpa_enabled() ) {
			return false;
		}
		if ( self::ccpa_mode() === 'all' ) {
			return true;
		}
		$region = class_exists( 'PN_COOKIES_MANAGER_Public' )
			? PN_COOKIES_MANAGER_Public::detect_user_region()
			: null;
		return $region === 'US';
	}

	/* ------------------------------------------------------------------
	 * Cross-subdomain cookie domain validation
	 * ------------------------------------------------------------------ */

	/**
	 * The validated parent cookie domain, or '' for host-only cookies.
	 * Re-validated on every read so a stale or hand-edited option can
	 * never widen the cookie scope beyond this site's own registrable
	 * domain.
	 *
	 * @since 1.0.63
	 * @return string e.g. "example.com", or ''.
	 */
	public static function cookie_domain() {
		$stored = get_option( self::OPT_COOKIE_DOMAIN, '' );
		if ( ! is_string( $stored ) || '' === trim( $stored ) ) {
			return '';
		}
		return self::validate_cookie_domain( $stored );
	}

	/**
	 * Validate a candidate parent domain against the site host.
	 *
	 * Rules (fail closed, returns ''):
	 * - plain hostname only: no scheme, port, path, wildcard or spaces;
	 * - not an IP address, not localhost, at least two labels;
	 * - not a public suffix itself (e.g. "co.uk") and it must contain a
	 *   registrable label in front of the suffix ("example.co.uk" ok);
	 * - it must be the site host itself or a parent of it, i.e. both
	 *   share the same registrable domain.
	 *
	 * @since 1.0.63
	 * @param string $candidate Raw configured value.
	 * @return string Normalised domain (no leading dot) or ''.
	 */
	public static function validate_cookie_domain( $candidate ) {
		$domain = strtolower( trim( (string) $candidate ) );
		$domain = ltrim( $domain, '.' );
		$domain = rtrim( $domain, '.' );

		if ( '' === $domain || strlen( $domain ) > 253 ) {
			return '';
		}
		if ( ! preg_match( '/^(?=.{1,253}$)([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $domain ) ) {
			return '';
		}
		if ( filter_var( $domain, FILTER_VALIDATE_IP ) ) {
			return '';
		}

		$suffixes = apply_filters( 'pn_cookies_manager_public_suffixes', self::$public_suffixes );
		$suffixes = is_array( $suffixes ) ? array_map( 'strtolower', $suffixes ) : self::$public_suffixes;

		// The domain itself must not be a public suffix: "example.co.uk"
		// (registrable label + suffix) and "shop.example.co.uk" are fine,
		// "co.uk" is not.
		if ( in_array( $domain, $suffixes, true ) ) {
			return '';
		}

		$host = self::site_host();
		if ( '' === $host || filter_var( $host, FILTER_VALIDATE_IP ) || 'localhost' === $host ) {
			return '';
		}
		if ( $domain !== $host && ! self::ends_with( $host, '.' . $domain ) ) {
			return '';
		}

		return $domain;
	}

	private static function site_host() {
		$host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		return is_string( $host ) ? strtolower( $host ) : '';
	}

	private static function ends_with( $haystack, $needle ) {
		return '' === $needle || substr( $haystack, -strlen( $needle ) ) === $needle;
	}

	/* ------------------------------------------------------------------
	 * TCF vendor list (minimal, admin-configured)
	 * ------------------------------------------------------------------ */

	/**
	 * Parse the configured vendor list.
	 *
	 * Format, one line, entries separated by semicolons:
	 *   id:name:purpose,purpose; id:name:purposes
	 * The name is optional: "755:1,2,3,4" also works. Vendor IDs are
	 * the IAB Global Vendor List IDs (1-4095 here, so the TC string
	 * bitfield stays bounded) and purposes are TCF purpose IDs 1-10.
	 * Invalid entries are dropped, duplicates merged, at most 200
	 * vendors are kept. This is a local list only: nothing is fetched
	 * from IAB and no vendor is implied to be registered.
	 *
	 * @since 1.0.63
	 * @param string|null $raw Raw option value; null reads the option.
	 * @return array[] List of array{id:int,name:string,purposes:int[]}.
	 */
	public static function tcf_vendors( $raw = null ) {
		if ( null === $raw ) {
			$raw = get_option( self::OPT_TCF_VENDORS, '' );
		}
		if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
			return array();
		}

		$vendors = array();
		foreach ( explode( ';', $raw ) as $entry ) {
			$entry = trim( $entry );
			if ( '' === $entry ) {
				continue;
			}
			$parts = array_map( 'trim', explode( ':', $entry ) );
			if ( count( $parts ) < 2 || count( $parts ) > 3 ) {
				continue;
			}
			if ( ! preg_match( '/^\d+$/', $parts[0] ) ) {
				continue;
			}
			$id = (int) $parts[0];
			if ( $id < 1 || $id > 4095 ) {
				continue;
			}
			$name     = count( $parts ) === 3 ? $parts[1] : '';
			$purposes = array();
			foreach ( explode( ',', end( $parts ) ) as $purpose ) {
				$purpose = (int) trim( $purpose );
				if ( $purpose >= 1 && $purpose <= 10 ) {
					$purposes[ $purpose ] = $purpose;
				}
			}
			if ( empty( $purposes ) ) {
				continue;
			}
			$name = sanitize_text_field( str_replace( array( ';', ':', '|' ), ' ', $name ) );
			if ( strlen( $name ) > 80 ) {
				$name = substr( $name, 0, 80 );
			}
			if ( isset( $vendors[ $id ] ) ) {
				$merged = array_unique( array_merge( $vendors[ $id ]['purposes'], array_values( $purposes ) ) );
				sort( $merged );
				$vendors[ $id ]['purposes'] = $merged;
				if ( '' === $vendors[ $id ]['name'] ) {
					$vendors[ $id ]['name'] = $name;
				}
			} else {
				$list = array_values( $purposes );
				sort( $list );
				$vendors[ $id ] = array(
					'id'       => $id,
					'name'     => $name,
					'purposes' => $list,
				);
			}
			if ( count( $vendors ) >= 200 ) {
				break;
			}
		}

		ksort( $vendors );
		return array_values( $vendors );
	}

	/**
	 * Canonical one-line serialisation of the vendor list, used when
	 * saving so the stored value is exactly what will be parsed back.
	 *
	 * @since 1.0.63
	 * @param string $raw Raw value.
	 * @return string
	 */
	public static function serialize_tcf_vendors( $raw ) {
		$entries = array();
		foreach ( self::tcf_vendors( $raw ) as $vendor ) {
			$entries[] = $vendor['id'] . ':' . $vendor['name'] . ':' . implode( ',', $vendor['purposes'] );
		}
		return implode( '; ', $entries );
	}

	/* ------------------------------------------------------------------
	 * Option sanitisation (pre_update_option / pre_add_option)
	 * ------------------------------------------------------------------ */

	/**
	 * Validate one phase-2 option on its way into the database,
	 * whichever code path writes it. Invalid values fail closed.
	 *
	 * @since 1.0.63
	 * @param mixed  $value  New value.
	 * @param mixed  $old    Old value (unused).
	 * @param string $option Option name.
	 * @return mixed Sanitised value.
	 */
	public static function sanitize_option( $value, $old = null, $option = '' ) {
		// pre_update_option_{$option} passes ($value, $old, $option);
		// pre_add_option_{$option} passes only ($value, $option).
		if ( '' === $option && is_string( $old ) ) {
			$option = $old;
		}
		switch ( $option ) {
			case self::OPT_CCPA_ENABLED:
			case self::OPT_CCPA_FOOTER:
			case self::OPT_TCF_ENABLED:
				return $value === 'on' ? 'on' : '';
			case self::OPT_CCPA_MODE:
				return in_array( $value, array( 'all', 'us' ), true ) ? $value : 'all';
			case self::OPT_CCPA_PAGE_URL:
				return is_string( $value ) ? self::sanitize_page_url( $value ) : '';
			case self::OPT_TCF_CMP_ID:
				$id = is_scalar( $value ) ? (int) $value : 0;
				return ( $id >= 0 && $id <= 4095 ) ? (string) $id : '0';
			case self::OPT_TCF_VENDORS:
				return is_string( $value ) ? self::serialize_tcf_vendors( $value ) : '';
			case self::OPT_TCF_PUBLISHER:
				$cc = is_string( $value ) ? strtoupper( trim( $value ) ) : '';
				return preg_match( '/^[A-Z]{2}$/', $cc ) ? $cc : '';
			case self::OPT_COOKIE_DOMAIN:
				return is_string( $value ) ? self::validate_cookie_domain( $value ) : '';
			default:
				return $value;
		}
	}

	/**
	 * Only http(s) URLs or root-relative paths may be stored as the
	 * Do Not Sell page, so the link can never become a script URL.
	 *
	 * @since 1.0.63
	 * @param string $url Raw value.
	 * @return string
	 */
	public static function sanitize_page_url( $url ) {
		$url = trim( $url );
		if ( '' === $url ) {
			return '';
		}
		if ( '/' === $url[0] && ( strlen( $url ) < 2 || '/' !== $url[1] ) ) {
			return esc_url_raw( $url );
		}
		$clean = esc_url_raw( $url, array( 'http', 'https' ) );
		return $clean ? $clean : '';
	}

	/* ------------------------------------------------------------------
	 * Front-end output: Do Not Sell link + opt-out panel
	 * ------------------------------------------------------------------ */

	/**
	 * [pn-cookies-manager-do-not-sell] — the CCPA/CPRA link. Points to
	 * the configured page when one is set; otherwise clicking it opts
	 * the visitor out directly (handled in the banner script).
	 * Renders nothing while CCPA mode is off or the link is not
	 * visible for this visitor's region mode.
	 *
	 * @since 1.0.63
	 * @param array|string $atts Shortcode attributes: text, class.
	 * @return string
	 */
	public static function shortcode_do_not_sell( $atts ) {
		if ( ! self::ccpa_link_visible() ) {
			return '';
		}
		$atts  = shortcode_atts(
			array(
				'text'  => '',
				'class' => '',
			),
			$atts,
			'pn-cookies-manager-do-not-sell'
		);
		$text  = '' !== trim( (string) $atts['text'] )
			? (string) $atts['text']
			: __( 'Do Not Sell or Share My Personal Information', 'pn-cookies-manager' );
		$class = 'pncm-do-not-sell-link' . ( '' !== trim( (string) $atts['class'] ) ? ' ' . sanitize_html_class( $atts['class'] ) : '' );
		$url   = self::ccpa_page_url();

		if ( '' !== $url ) {
			return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
		}
		return '<a class="' . esc_attr( $class ) . '" href="#" data-pncm-ccpa-optout>' . esc_html( $text ) . '</a>';
	}

	/**
	 * [pn-cookies-manager-ccpa-opt-out] — opt-out control for the
	 * Do Not Sell page: shows the current state and lets the visitor
	 * opt out of sale/sharing (advertising) or opt back in. The choice
	 * is stored in the persistent pncm_ccpa_optout cookie; no personal
	 * data is collected. Renders nothing while CCPA mode is off.
	 *
	 * @since 1.0.63
	 * @return string
	 */
	public static function shortcode_opt_out_panel() {
		if ( ! self::ccpa_enabled() ) {
			return '';
		}
		ob_start();
		?>
		<div class="pncm-ccpa-panel">
			<p class="pncm-ccpa-panel__intro">
				<?php esc_html_e( 'Under the California Consumer Privacy Act (CCPA), as amended by the CPRA, you have the right to opt out of the sale or sharing of your personal information, including for cross-context behavioral advertising. Use the button below to exercise that right on this website. Your choice is stored in a cookie on this device and applies until you change it here or clear your cookies.', 'pn-cookies-manager' ); ?>
			</p>
			<p class="pncm-ccpa-panel__status pncm-ccpa-status-opted-out" hidden>
				<strong><?php esc_html_e( 'You have opted out.', 'pn-cookies-manager' ); ?></strong>
				<?php esc_html_e( 'We will not sell or share your personal information from this browser, and advertising cookies are disabled.', 'pn-cookies-manager' ); ?>
			</p>
			<p class="pncm-ccpa-panel__status pncm-ccpa-status-not-opted-out" hidden>
				<?php esc_html_e( 'You have not opted out on this browser yet.', 'pn-cookies-manager' ); ?>
			</p>
			<p class="pncm-ccpa-panel__gpc pncm-ccpa-gpc-note" hidden>
				<?php esc_html_e( 'Your browser is also sending a Global Privacy Control (GPC) signal, which we honor as an opt-out.', 'pn-cookies-manager' ); ?>
			</p>
			<button type="button" class="pncm-ccpa-panel__btn" data-pncm-ccpa-optout-btn>
				<?php esc_html_e( 'Do Not Sell or Share My Personal Information', 'pn-cookies-manager' ); ?>
			</button>
			<button type="button" class="pncm-ccpa-panel__btn pncm-ccpa-panel__btn--secondary" data-pncm-ccpa-optin-btn hidden>
				<?php esc_html_e( 'Opt back in', 'pn-cookies-manager' ); ?>
			</button>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Optional automatic footer link (off unless enabled in settings).
	 *
	 * @since 1.0.63
	 */
	public static function render_footer_link() {
		if ( get_option( self::OPT_CCPA_FOOTER, '' ) !== 'on' || ! self::ccpa_link_visible() ) {
			return;
		}
		$link = self::shortcode_do_not_sell( array() );
		if ( '' === $link ) {
			return;
		}
		echo '<div class="pncm-do-not-sell-footer">' . $link . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Link markup is built and escaped in shortcode_do_not_sell().
	}

	/* ------------------------------------------------------------------
	 * Admin notice for stored-but-invalid values
	 * ------------------------------------------------------------------ */

	/**
	 * Warn administrators when a stored phase-2 value is being ignored
	 * (e.g. the cookie domain no longer matches the site host after a
	 * domain change, or TCF is on with an empty vendor list). Values
	 * saved through the settings form are already normalised, so this
	 * only fires for stale or hand-edited options.
	 *
	 * @since 1.0.63
	 */
	public static function admin_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$messages = array();

		$stored_domain = get_option( self::OPT_COOKIE_DOMAIN, '' );
		if ( is_string( $stored_domain ) && '' !== trim( $stored_domain ) && '' === self::cookie_domain() ) {
			$messages[] = sprintf(
				/* translators: %s: configured cookie domain. */
				__( 'PN Cookies Manager: the cross-subdomain cookie domain "%s" is not a valid parent domain of this site, so consent cookies stay host-only. Fix it under Regional Privacy & Cross-Subdomain in the plugin settings.', 'pn-cookies-manager' ),
				$stored_domain
			);
		}

		if ( self::tcf_enabled() && empty( self::tcf_vendors() ) ) {
			$messages[] = __( 'PN Cookies Manager: experimental TCF is enabled but the vendor list is empty, so no vendor will receive consent through __tcfapi. Add vendors under Regional Privacy & Cross-Subdomain in the plugin settings, or turn TCF off.', 'pn-cookies-manager' );
		}

		foreach ( $messages as $message ) {
			echo '<div class="notice notice-warning"><p>' . esc_html( $message ) . '</p></div>';
		}
	}
}
