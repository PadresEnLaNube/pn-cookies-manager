<?php
/**
 * Scheduled weekly cookie scan with change report and email alerts.
 *
 * Once a week (WP-Cron) the existing cookie scanner is run, anonymously
 * and without a consent cookie, over the home page plus a small sample
 * of key URLs (blog page, latest posts, recently modified pages). Each
 * run is compared with the previous successful scheduled scan:
 *
 * - cookies that appeared or disappeared,
 * - cookies set by the response itself before consent (Set-Cookie
 *   names only, values are never read into storage) that are not
 *   registered as Necessary,
 * - third-party scripts/iframes that load live before consent instead
 *   of being neutralised by the script blocker, flagging the ones that
 *   match no blocking-pattern category (uncategorised).
 *
 * Reports are kept in a capped history option (latest 12) and shown in
 * Settings > Cookie Scanner. An email is sent only when a run finds
 * relevant changes (new cookies, new pre-consent findings or newly
 * unregistered cookies); the first run is a silent baseline and a run
 * with no changes never emails. The latest report is also exposed,
 * admin-only, through the pn/cookie-scan-report ability.
 *
 * Defaults: enabled, with email alerts to the site admin address. The
 * scanner already existed and only ever fetches same-host URLs through
 * its anti-SSRF validation, so enabling by default is safe; both the
 * scan and the alerts can be turned off in the settings.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.59
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PN_COOKIES_MANAGER_Scheduled_Scan {

	const CRON_HOOK     = 'pncm_weekly_cookie_scan';
	const SCHEDULE      = 'pncm_weekly';
	const HISTORY_OPTION = 'pn_cookies_manager_scheduled_scan_history';
	const SEEN_OPTION    = 'pn_cookies_manager_scheduled_scan_seen_id';
	const ATTEMPT_OPTION = 'pn_cookies_manager_scheduled_scan_last_attempt';
	const LOCK_TRANSIENT = 'pn_cookies_manager_scheduled_scan_lock';
	const COOLDOWN_TRANSIENT = 'pn_cookies_manager_scheduled_scan_cooldown';
	const HISTORY_LIMIT  = 12;
	const DEFAULT_MAX_URLS = 6;
	const MAX_URLS_LIMIT   = 20;

	/**
	 * Cookie categories, mirroring the registry and the banner.
	 *
	 * @var string[]
	 */
	private static $categories = array( 'necessary', 'functional', 'analytics', 'performance', 'advertising' );

	/**
	 * Hook everything into WordPress. Called once from the core plugin
	 * class (which runs on init priority 0, so the cron callback is
	 * registered before WP-Cron executes due events in the same request).
	 *
	 * @since 1.0.59
	 */
	public static function register() {
		add_filter( 'cron_schedules', array( __CLASS__, 'add_cron_schedule' ) ); // phpcs:ignore WordPress.WP.CronInterval.CronSchedulesInterval -- weekly interval below.
		add_action( self::CRON_HOOK, array( __CLASS__, 'run_cron' ) );
		add_action( 'init', array( __CLASS__, 'sync_schedule' ), 20 );
		add_action( 'update_option_pn_cookies_manager_scheduled_scan_enabled', array( __CLASS__, 'sync_schedule' ) );
		add_action( 'add_option_pn_cookies_manager_scheduled_scan_enabled', array( __CLASS__, 'sync_schedule' ) );
		add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_action( 'wp_ajax_pncm_run_scheduled_scan', array( __CLASS__, 'ajax_run_now' ) );
		add_action( 'admin_post_pncm_dismiss_scheduled_scan_notice', array( __CLASS__, 'dismiss_notice' ) );
	}

	/* ------------------------------------------------------------------
	 * Settings
	 * ------------------------------------------------------------------ */

	/**
	 * Whether the weekly scan is enabled (on by default; an explicit
	 * empty/'off' value saved from the settings form disables it).
	 *
	 * @since 1.0.59
	 * @return bool
	 */
	public static function enabled() {
		return get_option( 'pn_cookies_manager_scheduled_scan_enabled', 'on' ) === 'on';
	}

	/**
	 * Whether email alerts are enabled (on by default, same pattern).
	 *
	 * @since 1.0.59
	 * @return bool
	 */
	public static function email_enabled() {
		return get_option( 'pn_cookies_manager_scheduled_scan_email_enabled', 'on' ) === 'on';
	}

	/**
	 * Alert recipient: the configured address, or the site admin email
	 * when the setting is empty or invalid.
	 *
	 * @since 1.0.59
	 * @return string
	 */
	public static function alert_email() {
		$email = get_option( 'pn_cookies_manager_scheduled_scan_email', '' );
		if ( is_string( $email ) && is_email( $email ) ) {
			return $email;
		}
		return (string) get_option( 'admin_email', '' );
	}

	/**
	 * How many URLs each run samples, home page included (1-20).
	 *
	 * @since 1.0.59
	 * @return int
	 */
	public static function max_urls() {
		$value = get_option( 'pn_cookies_manager_scheduled_scan_max_urls', self::DEFAULT_MAX_URLS );
		$value = is_numeric( $value ) ? (int) $value : self::DEFAULT_MAX_URLS;
		return max( 1, min( self::MAX_URLS_LIMIT, $value ) );
	}

	/**
	 * Whether the current user may view the report / run a scan.
	 * Mirrors the pn/cookie-scan-report ability capability.
	 *
	 * @since 1.0.59
	 * @return bool
	 */
	public static function current_user_can_manage() {
		return current_user_can( 'manage_pn_cookies_manager_options' ) || current_user_can( 'manage_options' );
	}

	/* ------------------------------------------------------------------
	 * Scheduling
	 * ------------------------------------------------------------------ */

	/**
	 * Weekly recurrence (own name, so it does not depend on the core
	 * 'weekly' schedule added in WordPress 5.4).
	 *
	 * @since 1.0.59
	 * @param array $schedules Existing cron schedules.
	 * @return array
	 */
	public static function add_cron_schedule( $schedules ) {
		if ( ! isset( $schedules[ self::SCHEDULE ] ) ) {
			$schedules[ self::SCHEDULE ] = array(
				'interval' => WEEK_IN_SECONDS,
				'display'  => __( 'Once weekly (PN Cookies Manager scan)', 'pn-cookies-manager' ),
			);
		}
		return $schedules;
	}

	/**
	 * Schedule on plugin activation: first run about an hour later so
	 * the baseline report exists quickly, then weekly.
	 *
	 * @since 1.0.59
	 */
	public static function activate() {
		// register() has not run during activation, so add the custom
		// recurrence first or wp_schedule_event() would reject it.
		add_filter( 'cron_schedules', array( __CLASS__, 'add_cron_schedule' ) ); // phpcs:ignore WordPress.WP.CronInterval.CronSchedulesInterval -- weekly interval.
		if ( self::enabled() && ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, self::SCHEDULE, self::CRON_HOOK );
		}
	}

	/**
	 * Unschedule on plugin deactivation.
	 *
	 * @since 1.0.59
	 */
	public static function deactivate() {
		self::unschedule_all();
	}

	/**
	 * Keep the cron event in sync with the setting. Runs on init (cheap:
	 * one option read) and whenever the setting is saved, so updates and
	 * settings imports self-heal without an activation hook.
	 *
	 * @since 1.0.59
	 */
	public static function sync_schedule() {
		if ( ! self::enabled() ) {
			if ( wp_next_scheduled( self::CRON_HOOK ) ) {
				self::unschedule_all();
			}
			return;
		}
		$next = wp_next_scheduled( self::CRON_HOOK );
		if ( ! $next ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, self::SCHEDULE, self::CRON_HOOK );
		} elseif ( function_exists( 'wp_get_schedule' ) && wp_get_schedule( self::CRON_HOOK ) !== self::SCHEDULE ) {
			self::unschedule_all();
			wp_schedule_event( time() + HOUR_IN_SECONDS, self::SCHEDULE, self::CRON_HOOK );
		}
	}

	/**
	 * Remove every scheduled occurrence of the scan event.
	 *
	 * @since 1.0.59
	 */
	private static function unschedule_all() {
		if ( function_exists( 'wp_unschedule_hook' ) ) {
			wp_unschedule_hook( self::CRON_HOOK );
			return;
		}
		$timestamp = wp_next_scheduled( self::CRON_HOOK );
		while ( $timestamp ) {
			wp_unschedule_event( $timestamp, self::CRON_HOOK );
			$timestamp = wp_next_scheduled( self::CRON_HOOK );
		}
	}

	/* ------------------------------------------------------------------
	 * Running a scan
	 * ------------------------------------------------------------------ */

	/**
	 * Cron entry point. Anti-abuse: a lock prevents overlapping runs and
	 * attempts less than three days after the previous one are skipped,
	 * so a hammered wp-cron.php cannot turn this into a scan loop (the
	 * event itself is only due weekly).
	 *
	 * @since 1.0.59
	 */
	public static function run_cron() {
		if ( ! self::enabled() ) {
			return;
		}
		$last = (int) get_option( self::ATTEMPT_OPTION, 0 );
		if ( $last > 0 && ( time() - $last ) < 3 * DAY_IN_SECONDS ) {
			return;
		}
		self::run_scan( 'cron' );
	}

	/**
	 * Run one scheduled-style scan now (cron or manual), store the
	 * report and, for cron runs with relevant changes, email the admin.
	 *
	 * @since 1.0.59
	 * @param string $trigger 'cron' or 'manual'.
	 * @return array|WP_Error The stored report, or an error (locked).
	 */
	public static function run_scan( $trigger ) {
		if ( get_transient( self::LOCK_TRANSIENT ) ) {
			return new WP_Error( 'pncm_scan_locked', __( 'A cookie scan is already running. Please wait a few minutes and try again.', 'pn-cookies-manager' ) );
		}
		set_transient( self::LOCK_TRANSIENT, time(), 15 * MINUTE_IN_SECONDS );
		update_option( self::ATTEMPT_OPTION, time(), false );

		try {
			@set_time_limit( 180 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_set_time_limit -- Best effort on shared hosting.

			$urls    = self::collect_urls();
			$scanner = new PN_COOKIES_MANAGER_Scanner();
			$results = $scanner->scan_urls_detailed( $urls );

			$report = self::build_report( $trigger, $urls, $results );

			// Also record the run in the regular scan history, so it shows
			// up next to manual scans and can be imported to the registry.
			if ( $report['urls_scanned'] > 0 ) {
				$scan_id = $scanner->save_scan_results(
					array(
						'cookies'      => $results['cookies'],
						'urls_scanned' => $results['urls_scanned'],
						'errors'       => $results['errors'],
					)
				);
				$report['scan_id'] = $scan_id ? (int) $scan_id : null;
			}

			// Email only from cron (a manual run is already in front of the
			// admin), only on relevant changes, never for the baseline.
			$report['email_sent'] = false;
			if ( 'cron' === $trigger && $report['relevant_changes'] && self::email_enabled() ) {
				$report['email_sent'] = self::send_alert_email( $report );
			}

			self::save_report( $report );

			// Suite notification event for cron runs with relevant
			// changes, independent of the alert-email setting above:
			// MailPN and the admin's preferences decide the channel.
			if ( class_exists( 'PN_COOKIES_MANAGER_Notifications' ) ) {
				PN_COOKIES_MANAGER_Notifications::emit_scan_alert( $report );
			}

			return $report;
		} finally {
			delete_transient( self::LOCK_TRANSIENT );
		}
	}

	/**
	 * URLs sampled by each run: home page first, then the blog page,
	 * latest posts and recently modified pages, up to the configured
	 * limit. Same-host only; the scanner revalidates every URL and
	 * redirect hop anyway. Filterable, but the filter result is
	 * re-checked against the site host and the limit.
	 *
	 * @since 1.0.59
	 * @return string[]
	 */
	public static function collect_urls() {
		$limit      = self::max_urls();
		$candidates = array( home_url( '/' ) );

		$blog_page_id = (int) get_option( 'page_for_posts' );
		if ( $blog_page_id > 0 ) {
			$blog_url = get_permalink( $blog_page_id );
			if ( $blog_url ) {
				$candidates[] = $blog_url;
			}
		}

		$post_ids = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'numberposts'         => 3,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		foreach ( (array) $post_ids as $post_id ) {
			$url = get_permalink( $post_id );
			if ( $url ) {
				$candidates[] = $url;
			}
		}

		$page_ids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'numberposts'    => 5,
				'orderby'        => 'modified',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( (array) $page_ids as $page_id ) {
			if ( (int) $page_id === (int) get_option( 'page_on_front' ) ) {
				continue; // Already covered by the home page.
			}
			$url = get_permalink( $page_id );
			if ( $url ) {
				$candidates[] = $url;
			}
		}

		/**
		 * Filter the URLs sampled by the scheduled weekly scan.
		 *
		 * The result is still restricted to the site host and to the
		 * configured maximum, and every URL goes through the scanner
		 * anti-SSRF validation before it is fetched.
		 *
		 * @since 1.0.59
		 * @param string[] $candidates Candidate URLs, home page first.
		 */
		$candidates = apply_filters( 'pn_cookies_manager_scheduled_scan_urls', $candidates );

		$site_host = strtolower( (string) wp_parse_url( site_url(), PHP_URL_HOST ) );
		$urls      = array();
		foreach ( (array) $candidates as $candidate ) {
			if ( ! is_string( $candidate ) || '' === trim( $candidate ) ) {
				continue;
			}
			$host = strtolower( (string) wp_parse_url( $candidate, PHP_URL_HOST ) );
			if ( '' === $host || $host !== $site_host ) {
				continue;
			}
			// Query strings are dropped: they add noise (and could carry
			// tokens) without changing which cookies a page uses. With
			// plain permalinks the query IS the address (?p=123), so it
			// is kept; stored reports only ever keep the path anyway.
			$clean = get_option( 'permalink_structure' ) ? strtok( $candidate, '?#' ) : $candidate;
			if ( $clean && ! in_array( $clean, $urls, true ) ) {
				$urls[] = $clean;
			}
			if ( count( $urls ) >= $limit ) {
				break;
			}
		}

		if ( empty( $urls ) ) {
			$urls = array( home_url( '/' ) );
		}
		return $urls;
	}

	/* ------------------------------------------------------------------
	 * Report building and comparison (pure helpers are public for tests)
	 * ------------------------------------------------------------------ */

	/**
	 * Build a report array from raw detailed-scan results.
	 *
	 * @since 1.0.59
	 * @param string $trigger 'cron' or 'manual'.
	 * @param array  $urls    URLs that were sampled.
	 * @param array  $results scan_urls_detailed() result.
	 * @return array
	 */
	private static function build_report( $trigger, $urls, $results ) {
		$cookies = array();
		foreach ( (array) $results['cookies'] as $cookie ) {
			if ( ! is_array( $cookie ) || empty( $cookie['name'] ) || ! is_string( $cookie['name'] ) ) {
				continue;
			}
			$cookies[] = array(
				'name'     => substr( $cookie['name'], 0, 191 ),
				'category' => isset( $cookie['category'] ) && is_string( $cookie['category'] ) ? substr( $cookie['category'], 0, 64 ) : '',
				'provider' => isset( $cookie['provider'] ) && is_string( $cookie['provider'] ) ? substr( $cookie['provider'], 0, 191 ) : '',
				'domain'   => isset( $cookie['domain'] ) && is_string( $cookie['domain'] ) ? substr( $cookie['domain'], 0, 191 ) : '',
			);
			if ( count( $cookies ) >= 200 ) {
				break;
			}
		}

		$registry     = self::registry();
		$unregistered = array();
		foreach ( $cookies as $cookie ) {
			if ( null === self::registered_category( $cookie['name'], $registry ) ) {
				$unregistered[] = $cookie['name'];
			}
		}

		$pre_consent = self::classify_pre_consent(
			isset( $results['pages'] ) ? (array) $results['pages'] : array(),
			$registry,
			self::blocking_patterns()
		);

		$errors = array();
		foreach ( (array) $results['errors'] as $error ) {
			$errors[] = array(
				'path'    => self::url_path( isset( $error['url'] ) ? (string) $error['url'] : '' ),
				'message' => isset( $error['message'] ) ? substr( (string) $error['message'], 0, 300 ) : '',
			);
			if ( count( $errors ) >= 20 ) {
				break;
			}
		}

		$urls_scanned = (int) $results['urls_scanned'];
		$status       = 0 === $urls_scanned ? 'failed' : ( ! empty( $errors ) ? 'partial' : 'ok' );

		$current = array(
			'cookies'      => $cookies,
			'unregistered' => $unregistered,
			'pre_consent'  => $pre_consent['findings'],
		);

		// A failed run (nothing could be fetched, e.g. the site resolves
		// to a private IP on a staging box) is recorded but never becomes
		// the comparison baseline, so it cannot report every cookie as
		// "removed" or mask the next real change.
		$previous = 'failed' === $status ? null : self::latest_successful_report();
		$changes  = self::build_changes( $previous, $current );
		if ( 'failed' === $status ) {
			$changes['is_baseline'] = false; // No comparison was made at all.
		}

		$relevant = ! $changes['is_baseline'] && 'failed' !== $status && (
			! empty( $changes['new_cookies'] ) ||
			! empty( $changes['new_pre_consent'] ) ||
			! empty( $changes['new_unregistered'] )
		);

		return array(
			'id'               => gmdate( 'YmdHis' ) . '-' . wp_rand( 1000, 9999 ),
			'date'             => current_time( 'mysql' ),
			'timestamp'        => time(),
			'trigger'          => 'manual' === $trigger ? 'manual' : 'cron',
			'status'           => $status,
			'urls'             => array_map( array( __CLASS__, 'url_path' ), $urls ),
			'urls_scanned'     => $urls_scanned,
			'cookies_count'    => count( $cookies ),
			'cookies'          => $cookies,
			'unregistered'     => $unregistered,
			'pre_consent'      => $pre_consent['findings'],
			'blocked_hosts'    => $pre_consent['blocked_hosts'],
			'errors'           => $errors,
			'changes'          => $changes,
			'relevant_changes' => $relevant,
			'scan_id'          => null,
			'email_sent'       => false,
		);
	}

	/**
	 * Path-only form of a URL for storage/display (no query, no fragment).
	 *
	 * @since 1.0.59
	 * @param string $url URL.
	 * @return string
	 */
	public static function url_path( $url ) {
		$path = wp_parse_url( (string) $url, PHP_URL_PATH );
		return is_string( $path ) && '' !== $path ? $path : '/';
	}

	/**
	 * Cookie registry ids grouped by category (lower-cased).
	 *
	 * @since 1.0.59
	 * @return array<string,string[]>
	 */
	public static function registry() {
		$registry = array();
		foreach ( self::$categories as $category ) {
			$ids = get_option( 'pn_cookies_manager_cookies_' . $category . '_id', array() );
			$registry[ $category ] = array();
			if ( is_array( $ids ) ) {
				foreach ( $ids as $id ) {
					if ( is_string( $id ) && '' !== trim( $id ) ) {
						$registry[ $category ][] = strtolower( trim( $id ) );
					}
				}
			}
		}
		return $registry;
	}

	/**
	 * Category a cookie name is registered under, honouring trailing
	 * wildcards such as `_ga_*`, or null when it is not registered.
	 *
	 * @since 1.0.59
	 * @param string $name     Cookie name.
	 * @param array  $registry registry() result.
	 * @return string|null
	 */
	public static function registered_category( $name, $registry ) {
		$name = strtolower( (string) $name );
		foreach ( (array) $registry as $category => $ids ) {
			foreach ( (array) $ids as $id ) {
				if ( $id === $name ) {
					return $category;
				}
				if ( '*' === substr( $id, -1 ) && 0 === strpos( $name, rtrim( $id, '*' ) ) ) {
					return $category;
				}
			}
		}
		return null;
	}

	/**
	 * Script-blocking patterns per category, mirroring the Script
	 * Blocker defaults, used to tell whether a live third-party host is
	 * at least categorised. Read independently of whether blocking is
	 * enabled: a categorised host loading live means the blocker did
	 * not neutralise it (disabled, or the tag bypassed it).
	 *
	 * @since 1.0.59
	 * @return array<string,string[]>
	 */
	public static function blocking_patterns() {
		$defaults = array(
			'analytics'   => array( 'google-analytics.com', 'googletagmanager.com', 'gtag/js', 'analytics.js' ),
			'advertising' => array( 'facebook.net', 'fbevents.js', 'doubleclick.net', 'googlesyndication.com', 'adservice.google', 'connect.facebook.net' ),
			'performance' => array( 'hotjar.com', 'clarity.ms', 'static.hotjar.com' ),
			'functional'  => array(),
		);
		$patterns = array();
		foreach ( $defaults as $category => $default_patterns ) {
			$raw = get_option( 'pn_cookies_manager_block_scripts_' . $category, '' );
			if ( is_string( $raw ) && '' !== trim( $raw ) ) {
				$list = array_values( array_filter( array_map( 'trim', explode( ',', $raw ) ) ) );
				$patterns[ $category ] = ! empty( $list ) ? $list : $default_patterns;
			} else {
				$patterns[ $category ] = $default_patterns;
			}
		}
		return $patterns;
	}

	/**
	 * Category whose blocking patterns match a host, or null.
	 * Patterns are URL fragments (e.g. 'gtag/js'); only the host part is
	 * compared here, so path-only patterns simply never match a host.
	 *
	 * @since 1.0.59
	 * @param string $host     Third-party host.
	 * @param array  $patterns blocking_patterns() result.
	 * @return string|null
	 */
	public static function pattern_category_for_host( $host, $patterns ) {
		$host = strtolower( (string) $host );
		foreach ( (array) $patterns as $category => $list ) {
			foreach ( (array) $list as $pattern ) {
				$pattern = strtolower( trim( (string) $pattern ) );
				if ( '' === $pattern || false !== strpos( $pattern, '/' ) ) {
					continue;
				}
				if ( $host === $pattern || substr( $host, -strlen( '.' . $pattern ) ) === '.' . $pattern || 0 === strpos( $host, $pattern . '.' ) ) {
					return $category;
				}
			}
		}
		return null;
	}

	/**
	 * Turn per-page signals into pre-consent findings.
	 *
	 * Findings:
	 * - set_cookie: the response set this cookie before consent and it
	 *   is not registered as Necessary (reason: unregistered, or
	 *   registered_non_necessary with its registered category).
	 * - live_script / live_iframe: a third-party tag loads before
	 *   consent (reason: uncategorized when no blocking pattern covers
	 *   the host, categorized_but_live when one does).
	 * Blocked third-party hosts are counted, not flagged.
	 *
	 * @since 1.0.59
	 * @param array $pages    scan_urls_detailed() pages.
	 * @param array $registry registry() result.
	 * @param array $patterns blocking_patterns() result.
	 * @return array {findings: array, blocked_hosts: string[]}
	 */
	public static function classify_pre_consent( $pages, $registry, $patterns ) {
		$findings      = array();
		$blocked_hosts = array();

		foreach ( (array) $pages as $page ) {
			if ( ! is_array( $page ) ) {
				continue;
			}
			$path = self::url_path( isset( $page['url'] ) ? (string) $page['url'] : '' );

			foreach ( isset( $page['set_cookie_names'] ) ? (array) $page['set_cookie_names'] : array() as $name ) {
				if ( ! is_string( $name ) || '' === $name ) {
					continue;
				}
				$category = self::registered_category( $name, $registry );
				if ( 'necessary' === $category ) {
					continue;
				}
				$reason = null === $category ? 'unregistered' : 'registered_non_necessary';
				$key    = 'set_cookie|' . strtolower( $name ) . '|' . $reason;
				if ( ! isset( $findings[ $key ] ) ) {
					$findings[ $key ] = array(
						'key'      => $key,
						'type'     => 'set_cookie',
						'name'     => $name,
						'host'     => '',
						'category' => null === $category ? '' : $category,
						'reason'   => $reason,
						'pages'    => array(),
					);
				}
				if ( count( $findings[ $key ]['pages'] ) < 3 && ! in_array( $path, $findings[ $key ]['pages'], true ) ) {
					$findings[ $key ]['pages'][] = $path;
				}
			}

			foreach ( isset( $page['third_party'] ) ? (array) $page['third_party'] : array() as $tag ) {
				if ( ! is_array( $tag ) || empty( $tag['host'] ) ) {
					continue;
				}
				$host = strtolower( (string) $tag['host'] );
				if ( ! empty( $tag['blocked'] ) ) {
					$blocked_hosts[ $host ] = $host;
					continue;
				}
				$kind     = isset( $tag['kind'] ) && 'iframe' === $tag['kind'] ? 'iframe' : 'script';
				$category = self::pattern_category_for_host( $host, $patterns );
				if ( null === $category && ! empty( $tag['category'] ) && in_array( $tag['category'], self::$categories, true ) ) {
					$category = $tag['category'];
				}
				$reason = null === $category ? 'uncategorized' : 'categorized_but_live';
				$key    = 'live_' . $kind . '|' . $host . '|' . $reason;
				if ( ! isset( $findings[ $key ] ) ) {
					$findings[ $key ] = array(
						'key'      => $key,
						'type'     => 'live_' . $kind,
						'name'     => '',
						'host'     => $host,
						'category' => null === $category ? '' : $category,
						'reason'   => $reason,
						'pages'    => array(),
					);
				}
				if ( count( $findings[ $key ]['pages'] ) < 3 && ! in_array( $path, $findings[ $key ]['pages'], true ) ) {
					$findings[ $key ]['pages'][] = $path;
				}
			}
		}

		return array(
			'findings'      => array_values( $findings ),
			'blocked_hosts' => array_values( $blocked_hosts ),
		);
	}

	/**
	 * Diff a run against the previous successful one.
	 *
	 * @since 1.0.59
	 * @param array|null $previous Previous report (or null for baseline).
	 * @param array      $current  {cookies, unregistered, pre_consent}.
	 * @return array
	 */
	public static function build_changes( $previous, $current ) {
		$changes = array(
			'is_baseline'       => null === $previous,
			'new_cookies'       => array(),
			'removed_cookies'   => array(),
			'new_pre_consent'   => array(),
			'resolved_pre_consent' => array(),
			'new_unregistered'  => array(),
		);
		if ( null === $previous ) {
			return $changes;
		}

		$prev_cookies = array();
		foreach ( isset( $previous['cookies'] ) ? (array) $previous['cookies'] : array() as $cookie ) {
			if ( is_array( $cookie ) && ! empty( $cookie['name'] ) ) {
				$prev_cookies[ strtolower( $cookie['name'] ) ] = $cookie['name'];
			}
		}
		$curr_cookies = array();
		foreach ( isset( $current['cookies'] ) ? (array) $current['cookies'] : array() as $cookie ) {
			if ( is_array( $cookie ) && ! empty( $cookie['name'] ) ) {
				$curr_cookies[ strtolower( $cookie['name'] ) ] = $cookie['name'];
			}
		}
		foreach ( $curr_cookies as $key => $name ) {
			if ( ! isset( $prev_cookies[ $key ] ) ) {
				$changes['new_cookies'][] = $name;
			}
		}
		foreach ( $prev_cookies as $key => $name ) {
			if ( ! isset( $curr_cookies[ $key ] ) ) {
				$changes['removed_cookies'][] = $name;
			}
		}

		$prev_findings = array();
		foreach ( isset( $previous['pre_consent'] ) ? (array) $previous['pre_consent'] : array() as $finding ) {
			if ( is_array( $finding ) && ! empty( $finding['key'] ) ) {
				$prev_findings[ $finding['key'] ] = $finding;
			}
		}
		$curr_findings = array();
		foreach ( isset( $current['pre_consent'] ) ? (array) $current['pre_consent'] : array() as $finding ) {
			if ( is_array( $finding ) && ! empty( $finding['key'] ) ) {
				$curr_findings[ $finding['key'] ] = $finding;
			}
		}
		foreach ( $curr_findings as $key => $finding ) {
			if ( ! isset( $prev_findings[ $key ] ) ) {
				$changes['new_pre_consent'][] = $finding;
			}
		}
		foreach ( $prev_findings as $key => $finding ) {
			if ( ! isset( $curr_findings[ $key ] ) ) {
				$changes['resolved_pre_consent'][] = $finding;
			}
		}

		$prev_unregistered = array();
		foreach ( isset( $previous['unregistered'] ) ? (array) $previous['unregistered'] : array() as $name ) {
			$prev_unregistered[ strtolower( (string) $name ) ] = (string) $name;
		}
		foreach ( isset( $current['unregistered'] ) ? (array) $current['unregistered'] : array() as $name ) {
			if ( ! isset( $prev_unregistered[ strtolower( (string) $name ) ] ) ) {
				$changes['new_unregistered'][] = (string) $name;
			}
		}

		sort( $changes['new_cookies'] );
		sort( $changes['removed_cookies'] );
		sort( $changes['new_unregistered'] );
		return $changes;
	}

	/**
	 * Human label for a pre-consent finding (name or host + reason).
	 *
	 * @since 1.0.59
	 * @param array $finding Finding from classify_pre_consent().
	 * @return string
	 */
	public static function finding_label( $finding ) {
		$subject = ! empty( $finding['name'] ) ? $finding['name'] : ( isset( $finding['host'] ) ? $finding['host'] : '' );
		switch ( isset( $finding['reason'] ) ? $finding['reason'] : '' ) {
			case 'unregistered':
				/* translators: %s: cookie name */
				return sprintf( __( '%s is set before consent and is not in the cookie registry', 'pn-cookies-manager' ), $subject );
			case 'registered_non_necessary':
				/* translators: 1: cookie name, 2: registry category */
				return sprintf( __( '%1$s is set before consent but is registered as %2$s', 'pn-cookies-manager' ), $subject, isset( $finding['category'] ) ? $finding['category'] : '' );
			case 'uncategorized':
				/* translators: %s: third-party host */
				return sprintf( __( '%s loads before consent and matches no blocking category', 'pn-cookies-manager' ), $subject );
			case 'categorized_but_live':
				/* translators: 1: third-party host, 2: blocking category */
				return sprintf( __( '%1$s (%2$s) loads before consent instead of being blocked', 'pn-cookies-manager' ), $subject, isset( $finding['category'] ) ? $finding['category'] : '' );
			default:
				return $subject;
		}
	}

	/* ------------------------------------------------------------------
	 * History storage
	 * ------------------------------------------------------------------ */

	/**
	 * Stored reports, newest first (capped at HISTORY_LIMIT).
	 *
	 * @since 1.0.59
	 * @return array[]
	 */
	public static function history() {
		$history = get_option( self::HISTORY_OPTION, array() );
		if ( ! is_array( $history ) ) {
			return array();
		}
		return array_values( array_filter( $history, 'is_array' ) );
	}

	/**
	 * Latest report of any status, or null when none has run yet.
	 *
	 * @since 1.0.59
	 * @return array|null
	 */
	public static function latest_report() {
		$history = self::history();
		return ! empty( $history ) ? $history[0] : null;
	}

	/**
	 * Latest report that fetched at least one URL (the comparison
	 * baseline for the next run).
	 *
	 * @since 1.0.59
	 * @return array|null
	 */
	public static function latest_successful_report() {
		foreach ( self::history() as $report ) {
			if ( isset( $report['status'] ) && 'failed' !== $report['status'] ) {
				return $report;
			}
		}
		return null;
	}

	/**
	 * Prepend a report to the history, enforcing the retention limit.
	 * Stored with autoload off: it is only read in admin/cron/ability.
	 *
	 * @since 1.0.59
	 * @param array $report Report from build_report().
	 */
	private static function save_report( $report ) {
		$history = self::history();
		array_unshift( $history, $report );
		$history = array_slice( $history, 0, self::HISTORY_LIMIT );
		update_option( self::HISTORY_OPTION, $history, false );
	}

	/**
	 * Summary for the pn/cookie-scan-report ability (admin-only there).
	 * Cookie names and third-party hosts only, never cookie values.
	 *
	 * @since 1.0.59
	 * @return array
	 */
	public static function ability_summary() {
		$next   = wp_next_scheduled( self::CRON_HOOK );
		$latest = self::latest_report();
		$summary = array(
			'enabled'       => self::enabled(),
			'email_alerts'  => self::email_enabled(),
			'next_run'      => $next ? gmdate( 'Y-m-d H:i:s', $next ) . ' UTC' : null,
			'latest_report' => null,
		);
		if ( null === $latest ) {
			return $summary;
		}
		$changes = isset( $latest['changes'] ) && is_array( $latest['changes'] ) ? $latest['changes'] : array();
		$labels  = array();
		foreach ( isset( $latest['pre_consent'] ) ? (array) $latest['pre_consent'] : array() as $finding ) {
			$labels[] = self::finding_label( $finding );
		}
		$summary['latest_report'] = array(
			'date'               => isset( $latest['date'] ) ? (string) $latest['date'] : '',
			'trigger'            => isset( $latest['trigger'] ) ? (string) $latest['trigger'] : '',
			'status'             => isset( $latest['status'] ) ? (string) $latest['status'] : '',
			'urls_scanned'       => isset( $latest['urls_scanned'] ) ? (int) $latest['urls_scanned'] : 0,
			'cookies_count'      => isset( $latest['cookies_count'] ) ? (int) $latest['cookies_count'] : 0,
			'unregistered'       => isset( $latest['unregistered'] ) ? array_values( (array) $latest['unregistered'] ) : array(),
			'pre_consent'        => $labels,
			'blocked_hosts'      => isset( $latest['blocked_hosts'] ) ? array_values( (array) $latest['blocked_hosts'] ) : array(),
			'is_baseline'        => ! empty( $changes['is_baseline'] ),
			'relevant_changes'   => ! empty( $latest['relevant_changes'] ),
			'new_cookies'        => isset( $changes['new_cookies'] ) ? array_values( (array) $changes['new_cookies'] ) : array(),
			'removed_cookies'    => isset( $changes['removed_cookies'] ) ? array_values( (array) $changes['removed_cookies'] ) : array(),
			'new_pre_consent'    => array_map(
				array( __CLASS__, 'finding_label' ),
				isset( $changes['new_pre_consent'] ) ? (array) $changes['new_pre_consent'] : array()
			),
			'new_unregistered'   => isset( $changes['new_unregistered'] ) ? array_values( (array) $changes['new_unregistered'] ) : array(),
		);
		return $summary;
	}

	/* ------------------------------------------------------------------
	 * Email alert
	 * ------------------------------------------------------------------ */

	/**
	 * Send the change alert. Only called for cron runs with relevant
	 * changes; names and hosts only, no cookie values, no personal data.
	 *
	 * @since 1.0.59
	 * @param array $report Report with relevant changes.
	 * @return bool Whether wp_mail() accepted the message.
	 */
	private static function send_alert_email( $report ) {
		$to = self::alert_email();
		if ( ! is_email( $to ) ) {
			return false;
		}
		$site    = wp_specialchars_decode( (string) get_option( 'blogname', '' ), ENT_QUOTES );
		$changes = $report['changes'];
		$lines   = array();

		/* translators: %s: site name */
		$lines[] = sprintf( __( 'The weekly cookie scan on %s found changes that may need your attention.', 'pn-cookies-manager' ), $site );
		$lines[] = '';

		if ( ! empty( $changes['new_pre_consent'] ) ) {
			$lines[] = __( 'New cookies/scripts present before consent:', 'pn-cookies-manager' );
			foreach ( array_slice( $changes['new_pre_consent'], 0, 20 ) as $finding ) {
				$lines[] = '- ' . self::finding_label( $finding );
			}
			$lines[] = '';
		}
		if ( ! empty( $changes['new_cookies'] ) ) {
			$lines[] = __( 'New cookies detected:', 'pn-cookies-manager' );
			foreach ( array_slice( $changes['new_cookies'], 0, 20 ) as $name ) {
				$lines[] = '- ' . $name;
			}
			$lines[] = '';
		}
		if ( ! empty( $changes['new_unregistered'] ) ) {
			$lines[] = __( 'Detected cookies not in the registry:', 'pn-cookies-manager' );
			foreach ( array_slice( $changes['new_unregistered'], 0, 20 ) as $name ) {
				$lines[] = '- ' . $name;
			}
			$lines[] = '';
		}
		if ( ! empty( $changes['removed_cookies'] ) ) {
			/* translators: %s: comma-separated cookie names */
			$lines[] = sprintf( __( 'No longer detected: %s', 'pn-cookies-manager' ), implode( ', ', array_slice( $changes['removed_cookies'], 0, 20 ) ) );
			$lines[] = '';
		}

		if ( 'partial' === $report['status'] ) {
			$lines[] = __( 'Note: some sampled pages could not be fetched in this run; the report lists the errors.', 'pn-cookies-manager' );
			$lines[] = '';
		}
		$lines[] = __( 'Review the full change report and register or block anything new:', 'pn-cookies-manager' );
		$lines[] = admin_url( 'admin.php?page=pn_cookies_manager_options#pncm-scheduled-scan-report' );
		$lines[] = '';
		$lines[] = __( 'You are receiving this because scheduled scan email alerts are enabled in PN Cookies Manager > Settings > Cookie Scanner. No email is sent when a weekly scan finds no relevant changes.', 'pn-cookies-manager' );

		/* translators: %s: site name */
		$subject = sprintf( __( '[%s] Cookie scan: new cookies or pre-consent scripts detected', 'pn-cookies-manager' ), $site );
		$sent    = wp_mail( $to, $subject, implode( "\n", $lines ), array( 'Content-Type: text/plain; charset=UTF-8' ) );
		if ( ! $sent ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( 'PN Cookies Manager - Failed to send scheduled scan alert email.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug-only logging.
		}
		}
		return (bool) $sent;
	}

	/* ------------------------------------------------------------------
	 * Admin: assets, notice, report, run-now
	 * ------------------------------------------------------------------ */

	/**
	 * Enqueue the run-now script on the plugin settings page only.
	 *
	 * @since 1.0.59
	 */
	public static function enqueue_admin_assets() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'pn_cookies_manager_options' !== $page ) {
			return;
		}
		wp_enqueue_script(
			'pn-cookies-manager-scheduled-scan',
			PN_COOKIES_MANAGER_URL . 'assets/js/admin/pn-cookies-manager-scheduled-scan.js',
			array( 'jquery' ),
			defined( 'PN_COOKIES_MANAGER_VERSION' ) ? PN_COOKIES_MANAGER_VERSION : '1.0.60',
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		wp_localize_script(
			'pn-cookies-manager-scheduled-scan',
			'pncmScheduledScan',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'pncm_scheduled_scan' ),
				'i18n'    => array(
					'running' => __( 'Scanning... this can take up to a minute.', 'pn-cookies-manager' ),
					'error'   => __( 'The scan could not be completed. Please try again.', 'pn-cookies-manager' ),
					'done'    => __( 'Scan complete. Reloading the report...', 'pn-cookies-manager' ),
					'saveFirst' => __( 'Save your settings changes first, then run the scan.', 'pn-cookies-manager' ),
				),
			)
		);
	}

	/**
	 * Highlighted admin notice while the latest report has relevant
	 * changes nobody has dismissed yet (dashboard and plugin settings).
	 *
	 * @since 1.0.59
	 */
	public static function admin_notice() {
		if ( ! self::current_user_can_manage() ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'pn_cookies_manager_options' !== $page && ( ! $screen || 'dashboard' !== $screen->id ) ) {
			return;
		}
		$latest = self::latest_report();
		if ( null === $latest || empty( $latest['relevant_changes'] ) ) {
			return;
		}
		if ( (string) get_option( self::SEEN_OPTION, '' ) === (string) $latest['id'] ) {
			return;
		}
		$changes = $latest['changes'];
		$count   = count( $changes['new_cookies'] ) + count( $changes['new_pre_consent'] );
		if ( 0 === $count ) {
			$count = count( $changes['new_unregistered'] );
		}
		$dismiss = wp_nonce_url(
			admin_url( 'admin-post.php?action=pncm_dismiss_scheduled_scan_notice' ),
			'pncm_dismiss_scheduled_scan_notice'
		);
		echo '<div class="notice notice-warning"><p>';
		printf(
			wp_kses(
				/* translators: 1: number of changes, 2: report URL, 3: dismiss URL */
				__( '<strong>PN Cookies Manager:</strong> the weekly cookie scan found %1$d new cookie(s) or pre-consent script(s). <a href="%2$s">Review the change report</a> · <a href="%3$s">Dismiss</a>', 'pn-cookies-manager' ),
				array(
					'strong' => array(),
					'a'      => array( 'href' => array() ),
				)
			),
			(int) $count,
			esc_url( admin_url( 'admin.php?page=pn_cookies_manager_options#pncm-scheduled-scan-report' ) ),
			esc_url( $dismiss )
		);
		echo '</p></div>';
	}

	/**
	 * Dismiss the change notice for the latest report.
	 *
	 * @since 1.0.59
	 */
	public static function dismiss_notice() {
		if ( ! self::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'pn-cookies-manager' ) );
		}
		check_admin_referer( 'pncm_dismiss_scheduled_scan_notice' );
		$latest = self::latest_report();
		if ( null !== $latest ) {
			update_option( self::SEEN_OPTION, (string) $latest['id'], false );
		}
		$redirect = wp_get_referer();
		wp_safe_redirect( $redirect ? $redirect : admin_url( 'admin.php?page=pn_cookies_manager_options' ) );
		exit;
	}

	/**
	 * AJAX: run a scan now. Capability + nonce + cooldown; the scan
	 * itself only fetches same-host URLs through the scanner validation.
	 *
	 * @since 1.0.59
	 */
	public static function ajax_run_now() {
		if ( ! self::current_user_can_manage() ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to run a cookie scan.', 'pn-cookies-manager' ) ), 403 );
		}
		check_ajax_referer( 'pncm_scheduled_scan', 'nonce' );

		if ( get_transient( self::COOLDOWN_TRANSIENT ) ) {
			wp_send_json_error( array( 'message' => __( 'A scan was run very recently. Please wait a few minutes before running another one.', 'pn-cookies-manager' ) ), 429 );
		}
		set_transient( self::COOLDOWN_TRANSIENT, time(), 5 * MINUTE_IN_SECONDS );

		$report = self::run_scan( 'manual' );
		if ( is_wp_error( $report ) ) {
			wp_send_json_error( array( 'message' => $report->get_error_message() ), 409 );
		}
		if ( 'failed' === $report['status'] ) {
			wp_send_json_error(
				array(
					'message' => __( 'The scan could not fetch any page. Reloading to show the errors in the report (for example, sites resolving to a private IP cannot be scanned).', 'pn-cookies-manager' ),
					'reload'  => true,
				)
			);
		}
		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: 1: cookies found, 2: pages scanned */
					__( 'Scan complete. Found %1$d cookies on %2$d pages.', 'pn-cookies-manager' ),
					(int) $report['cookies_count'],
					(int) $report['urls_scanned']
				),
			)
		);
	}

	/**
	 * Format a stored timestamp in the site timezone.
	 *
	 * @since 1.0.59
	 * @param int $timestamp Unix timestamp.
	 * @return string
	 */
	private static function format_date( $timestamp ) {
		$format = get_option( 'date_format', 'Y-m-d' ) . ' ' . get_option( 'time_format', 'H:i' );
		// wp_date() is available since WordPress 5.3; the plugin requires 6.3+.
		return (string) wp_date( $format, (int) $timestamp );
	}

	/**
	 * Render the scheduled-scan report inside Settings > Cookie Scanner.
	 * Cookie names and third-party hosts only; never cookie values.
	 *
	 * @since 1.0.59
	 */
	public static function render_admin_report() {
		if ( ! self::current_user_can_manage() ) {
			echo '<p>' . esc_html__( 'You do not have permission to view the scheduled scan report.', 'pn-cookies-manager' ) . '</p>';
			return;
		}

		$latest = self::latest_report();
		$next   = wp_next_scheduled( self::CRON_HOOK );

		echo '<div id="pncm-scheduled-scan-report" class="pn-cookies-manager-scheduled-scan-report">';
		echo '<h4 class="pn-cookies-manager-mb-10">' . esc_html__( 'Scheduled scan report', 'pn-cookies-manager' ) . '</h4>';

		echo '<p>';
		if ( self::enabled() ) {
			if ( $next ) {
				printf(
					/* translators: %s: next run date and time */
					esc_html__( 'Weekly scan is on. Next run: %s.', 'pn-cookies-manager' ),
					esc_html( self::format_date( $next ) )
				);
			} else {
				esc_html_e( 'Weekly scan is on and will be scheduled shortly.', 'pn-cookies-manager' );
			}
		} else {
			esc_html_e( 'Weekly scan is off. Turn it on above to get a change report and email alerts when new cookies or pre-consent scripts appear.', 'pn-cookies-manager' );
		}
		echo '</p>';

		echo '<p>';
		echo '<button type="button" id="pncm-run-scheduled-scan" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini">';
		echo '<span class="material-icons-outlined pn-cookies-manager-vertical-align-middle">schedule</span> ';
		esc_html_e( 'Run scan now', 'pn-cookies-manager' );
		echo '</button> ';
		echo '<span id="pncm-run-scheduled-scan-status" class="pn-cookies-manager-ml-10" role="status"></span>';
		echo '</p>';

		if ( null === $latest ) {
			echo '<p>' . esc_html__( 'No scheduled scan has run yet. The first run creates a baseline report; after that, each weekly run is compared with the previous one and you are only emailed when something relevant changes.', 'pn-cookies-manager' ) . ' <a href="#pncm-run-scheduled-scan">' . esc_html__( 'Run scan now', 'pn-cookies-manager' ) . '</a></p>';
			echo '</div>';
			return;
		}

		$changes = isset( $latest['changes'] ) && is_array( $latest['changes'] ) ? $latest['changes'] : array();
		$when    = isset( $latest['timestamp'] ) ? self::format_date( (int) $latest['timestamp'] ) : (string) $latest['date'];

		if ( ! empty( $latest['relevant_changes'] ) ) {
			echo '<div class="notice notice-warning inline"><p><strong>';
			esc_html_e( 'Changes need your attention', 'pn-cookies-manager' );
			echo '</strong></p><ul style="list-style:disc;margin-left:20px;">';
			foreach ( isset( $changes['new_pre_consent'] ) ? (array) $changes['new_pre_consent'] : array() as $finding ) {
				echo '<li>' . esc_html( self::finding_label( $finding ) ) . '</li>';
			}
			foreach ( isset( $changes['new_cookies'] ) ? (array) $changes['new_cookies'] : array() as $name ) {
				/* translators: %s: cookie name */
				echo '<li>' . esc_html( sprintf( __( 'New cookie detected: %s', 'pn-cookies-manager' ), $name ) ) . '</li>';
			}
			foreach ( isset( $changes['new_unregistered'] ) ? (array) $changes['new_unregistered'] : array() as $name ) {
				/* translators: %s: cookie name */
				echo '<li>' . esc_html( sprintf( __( 'Not in the cookie registry: %s', 'pn-cookies-manager' ), $name ) ) . '</li>';
			}
			echo '</ul></div>';
		} elseif ( 'failed' === $latest['status'] ) {
			echo '<div class="notice notice-error inline"><p>';
			esc_html_e( 'The last scan could not fetch any page, so no comparison was made. The previous successful report is still the baseline.', 'pn-cookies-manager' );
			echo '</p></div>';
		} elseif ( ! empty( $changes['is_baseline'] ) ) {
			echo '<div class="notice notice-info inline"><p>';
			esc_html_e( 'This is the baseline report. Future weekly scans will be compared against it.', 'pn-cookies-manager' );
			echo '</p></div>';
		} else {
			echo '<div class="notice notice-success inline"><p>';
			esc_html_e( 'No relevant changes in the last scan.', 'pn-cookies-manager' );
			echo '</p></div>';
		}

		echo '<p>';
		printf(
			/* translators: 1: date, 2: trigger (cron/manual), 3: pages scanned, 4: cookies found */
			esc_html__( 'Last scan: %1$s (%2$s) - %3$d page(s) scanned, %4$d cookie(s) detected.', 'pn-cookies-manager' ),
			esc_html( $when ),
			esc_html( 'manual' === $latest['trigger'] ? __( 'manual', 'pn-cookies-manager' ) : __( 'scheduled', 'pn-cookies-manager' ) ),
			(int) $latest['urls_scanned'],
			(int) $latest['cookies_count']
		);
		echo '</p>';

		if ( ! empty( $latest['urls'] ) ) {
			echo '<p><strong>' . esc_html__( 'Pages sampled:', 'pn-cookies-manager' ) . '</strong> ';
			echo esc_html( implode( ', ', (array) $latest['urls'] ) ) . '</p>';
		}

		if ( ! empty( $latest['pre_consent'] ) ) {
			echo '<h5>' . esc_html__( 'Present before consent (latest scan)', 'pn-cookies-manager' ) . '</h5>';
			echo '<ul style="list-style:disc;margin-left:20px;">';
			foreach ( (array) $latest['pre_consent'] as $finding ) {
				echo '<li>' . esc_html( self::finding_label( $finding ) );
				if ( ! empty( $finding['pages'] ) ) {
					echo ' <span class="description">(' . esc_html( implode( ', ', (array) $finding['pages'] ) ) . ')</span>';
				}
				echo '</li>';
			}
			echo '</ul>';
		}

		if ( ! empty( $latest['unregistered'] ) ) {
			echo '<p><strong>' . esc_html__( 'Detected but not in the registry:', 'pn-cookies-manager' ) . '</strong> ';
			echo esc_html( implode( ', ', (array) $latest['unregistered'] ) ) . '</p>';
		}

		if ( ! empty( $changes['removed_cookies'] ) ) {
			echo '<p><strong>' . esc_html__( 'No longer detected:', 'pn-cookies-manager' ) . '</strong> ';
			echo esc_html( implode( ', ', (array) $changes['removed_cookies'] ) ) . '</p>';
		}

		if ( ! empty( $latest['blocked_hosts'] ) ) {
			echo '<p><strong>' . esc_html__( 'Third-party hosts correctly blocked before consent:', 'pn-cookies-manager' ) . '</strong> ';
			echo esc_html( implode( ', ', (array) $latest['blocked_hosts'] ) ) . '</p>';
		}

		if ( ! empty( $latest['errors'] ) ) {
			echo '<h5>' . esc_html__( 'Scan errors', 'pn-cookies-manager' ) . '</h5><ul style="list-style:disc;margin-left:20px;">';
			foreach ( (array) $latest['errors'] as $error ) {
				echo '<li>' . esc_html( $error['path'] . ' - ' . $error['message'] ) . '</li>';
			}
			echo '</ul>';
		}

		$history = self::history();
		if ( count( $history ) > 1 ) {
			echo '<h5>' . esc_html__( 'Recent scheduled scans', 'pn-cookies-manager' ) . '</h5>';
			echo '<div class="pn-cookies-manager-table-wrapper"><table class="pn-cookies-manager-scanner-table pn-cookies-manager-width-100-percent"><thead><tr>';
			echo '<th>' . esc_html__( 'Date & Time', 'pn-cookies-manager' ) . '</th>';
			echo '<th>' . esc_html__( 'Trigger', 'pn-cookies-manager' ) . '</th>';
			echo '<th>' . esc_html__( 'Pages', 'pn-cookies-manager' ) . '</th>';
			echo '<th>' . esc_html__( 'Cookies', 'pn-cookies-manager' ) . '</th>';
			echo '<th>' . esc_html__( 'Changes', 'pn-cookies-manager' ) . '</th>';
			echo '</tr></thead><tbody>';
			foreach ( $history as $report ) {
				$r_changes = isset( $report['changes'] ) && is_array( $report['changes'] ) ? $report['changes'] : array();
				if ( 'failed' === $report['status'] ) {
					$summary = __( 'Failed', 'pn-cookies-manager' );
				} elseif ( ! empty( $r_changes['is_baseline'] ) ) {
					$summary = __( 'Baseline', 'pn-cookies-manager' );
				} else {
					$summary = sprintf(
						/* translators: 1: new cookies, 2: removed cookies, 3: new pre-consent findings */
						__( '+%1$d new, -%2$d removed, %3$d pre-consent', 'pn-cookies-manager' ),
						isset( $r_changes['new_cookies'] ) ? count( (array) $r_changes['new_cookies'] ) : 0,
						isset( $r_changes['removed_cookies'] ) ? count( (array) $r_changes['removed_cookies'] ) : 0,
						isset( $r_changes['new_pre_consent'] ) ? count( (array) $r_changes['new_pre_consent'] ) : 0
					);
				}
				echo '<tr>';
				echo '<td>' . esc_html( isset( $report['timestamp'] ) ? self::format_date( (int) $report['timestamp'] ) : (string) $report['date'] ) . '</td>';
				echo '<td>' . esc_html( 'manual' === $report['trigger'] ? __( 'Manual', 'pn-cookies-manager' ) : __( 'Scheduled', 'pn-cookies-manager' ) ) . '</td>';
				echo '<td>' . (int) $report['urls_scanned'] . '</td>';
				echo '<td>' . (int) $report['cookies_count'] . '</td>';
				echo '<td>' . esc_html( $summary ) . '</td>';
				echo '</tr>';
			}
			echo '</tbody></table></div>';
			echo '<p class="description">' . esc_html( sprintf(
				/* translators: %d: number of reports kept */
				__( 'The latest %d reports are kept; older ones are deleted automatically.', 'pn-cookies-manager' ),
				(int) self::HISTORY_LIMIT
			) ) . '</p>';
		}

		echo '</div>';
	}
}
