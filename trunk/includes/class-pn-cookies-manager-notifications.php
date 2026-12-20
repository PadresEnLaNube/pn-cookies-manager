<?php
/**
 * PN Cookies Manager - notification events for the PN suite.
 *
 * Suite contract (shared by every PN plugin): each plugin registers
 * its event catalog on the `pn_notification_catalog` filter as
 *   [ plugin_slug => [ 'label' => ..., 'events' => [
 *       event_slug => [ 'label' => ..., 'default_channels' => [...] ],
 *   ] ] ]
 * and fires
 *   do_action( 'pn_notification_event', $plugin, $event, $user_id,
 *              $title, $body, $url )
 * at the real moment the event happens. $user_id is the recipient
 * whose notification preferences apply (0 when there is no account,
 * e.g. a guest visitor). This plugin never sends anything itself:
 * MailPN listens, applies the recipient's preferences and decides
 * the channel (email, in-app, ...). The scheduled-scan alert email
 * this plugin already sends is untouched. With MailPN inactive the
 * events simply have no listener and nothing changes.
 *
 * @package PN_Cookies_Manager
 * @since   1.0.72
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PN_COOKIES_MANAGER_Notifications {

	const PLUGIN = 'pn-cookies-manager';

	/**
	 * Register the catalog. The two emission points live in the
	 * consent logger and the scheduled scan, which call the emit_*
	 * methods below at the moment they record/alert.
	 *
	 * @return void
	 */
	public static function register() {
		add_filter( 'pn_notification_catalog', [ __CLASS__, 'catalog' ] );
	}

	/**
	 * Add this plugin's events to the suite notification catalog.
	 *
	 * @param array $catalog Catalog accumulated so far.
	 * @return array
	 */
	public static function catalog( $catalog ) {
		if ( ! is_array( $catalog ) ) {
			$catalog = [];
		}
		$catalog[ self::PLUGIN ] = [
			'label'  => __( 'Cookies Manager', 'pn-cookies-manager' ),
			'events' => [
				'consent_recorded' => [
					'label'            => __( 'Consent recorded', 'pn-cookies-manager' ),
					// In-app only by default: an email per consent
					// decision would be noise for the visitor.
					'default_channels' => [ 'in_app' ],
				],
				'scan_alert'       => [
					'label'            => __( 'Cookie scan alert', 'pn-cookies-manager' ),
					'default_channels' => [ 'email', 'in_app' ],
				],
			],
		];
		return $catalog;
	}

	/**
	 * Fire consent_recorded after a consent decision was actually
	 * recorded (the logger's rate limit and 24 h dedupe already ran,
	 * so repeats never reach this point). Recipient is the visitor
	 * when logged in, else 0.
	 *
	 * @param string $consent_type accept_all|reject_all|custom|gpc|ccpa_optout|ccpa_optin.
	 * @param array  $categories   Normalized category => bool map.
	 * @return void
	 */
	public static function emit_consent_recorded( $consent_type, $categories ) {
		$labels = [
			'accept_all'  => __( 'accepted all cookies', 'pn-cookies-manager' ),
			'reject_all'  => __( 'rejected all non-necessary cookies', 'pn-cookies-manager' ),
			'custom'      => __( 'saved a custom cookie choice', 'pn-cookies-manager' ),
			'gpc'         => __( 'sent a Global Privacy Control signal', 'pn-cookies-manager' ),
			'ccpa_optout' => __( 'opted out of the sale/sharing of personal data', 'pn-cookies-manager' ),
			'ccpa_optin'  => __( 'opted back in to the sale/sharing of personal data', 'pn-cookies-manager' ),
		];
		$decision = isset( $labels[ $consent_type ] )
			? $labels[ $consent_type ]
			: __( 'recorded a cookie consent decision', 'pn-cookies-manager' );

		$accepted = [];
		foreach ( (array) $categories as $category => $granted ) {
			if ( $granted && 'necessary' !== $category ) {
				$accepted[] = $category;
			}
		}

		$body = sprintf(
			/* translators: %s: Consent decision, e.g. "accepted all cookies". */
			__( 'You %s on this site.', 'pn-cookies-manager' ),
			$decision
		);
		if ( $accepted ) {
			$body .= ' ' . sprintf(
				/* translators: %s: Comma-separated cookie categories. */
				__( 'Accepted categories: %s.', 'pn-cookies-manager' ),
				implode( ', ', $accepted )
			);
		}

		do_action(
			'pn_notification_event',
			self::PLUGIN,
			'consent_recorded',
			get_current_user_id(),
			__( 'Consent recorded', 'pn-cookies-manager' ),
			$body,
			home_url( '/' )
		);
	}

	/**
	 * Fire scan_alert for a scheduled (cron) scan with relevant
	 * changes: the same moment the alert email is considered, but
	 * independent of that email's on/off setting, so MailPN and the
	 * recipient's preferences decide. Manual runs never fire it (the
	 * admin is already looking at the report) and neither does the
	 * silent baseline. Recipient is the site admin user.
	 *
	 * @param array $report Stored scan report (see the scheduled scan).
	 * @return void
	 */
	public static function emit_scan_alert( $report ) {
		if ( ! is_array( $report ) || empty( $report['relevant_changes'] )
			|| 'cron' !== ( isset( $report['trigger'] ) ? $report['trigger'] : '' ) ) {
			return;
		}
		$changes = isset( $report['changes'] ) && is_array( $report['changes'] ) ? $report['changes'] : [];
		$parts   = [];
		if ( ! empty( $changes['new_cookies'] ) ) {
			$parts[] = sprintf(
				/* translators: %d: Number of new cookies. */
				_n( '%d new cookie detected', '%d new cookies detected', count( $changes['new_cookies'] ), 'pn-cookies-manager' ),
				count( $changes['new_cookies'] )
			);
		}
		if ( ! empty( $changes['new_pre_consent'] ) ) {
			$parts[] = sprintf(
				/* translators: %d: Number of scripts loading before consent. */
				_n( '%d script loading before consent', '%d scripts loading before consent', count( $changes['new_pre_consent'] ), 'pn-cookies-manager' ),
				count( $changes['new_pre_consent'] )
			);
		}
		if ( ! empty( $changes['new_unregistered'] ) ) {
			$parts[] = sprintf(
				/* translators: %d: Number of unregistered cookies. */
				_n( '%d unregistered cookie', '%d unregistered cookies', count( $changes['new_unregistered'] ), 'pn-cookies-manager' ),
				count( $changes['new_unregistered'] )
			);
		}

		$body = $parts
			? sprintf(
				/* translators: %s: Comma-separated scan findings. */
				__( 'The scheduled cookie scan found relevant changes: %s.', 'pn-cookies-manager' ),
				implode( ', ', $parts )
			)
			: __( 'The scheduled cookie scan found relevant changes.', 'pn-cookies-manager' );

		do_action(
			'pn_notification_event',
			self::PLUGIN,
			'scan_alert',
			self::admin_recipient_id(),
			__( 'Cookie scan alert', 'pn-cookies-manager' ),
			$body,
			admin_url( 'admin.php?page=pn_cookies_manager_options#pncm-scheduled-scan-report' )
		);
	}

	/**
	 * Recipient for admin-facing events: the account behind the
	 * admin email, else the first administrator, else 0.
	 *
	 * @return int
	 */
	private static function admin_recipient_id() {
		static $recipient = null;
		if ( null !== $recipient ) {
			return $recipient;
		}
		$recipient = 0;
		$admin     = get_user_by( 'email', get_option( 'admin_email' ) );
		if ( $admin ) {
			$recipient = (int) $admin->ID;
		} else {
			$admins = get_users(
				[
					'role'    => 'administrator',
					'number'  => 1,
					'fields'  => 'ID',
					'orderby' => 'ID',
					'order'   => 'ASC',
				]
			);
			if ( $admins ) {
				$recipient = (int) $admins[0];
			}
		}
		return $recipient;
	}
}
