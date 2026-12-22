<?php
/**
 * Load the plugin Ajax functions.
 *
 * Load the plugin Ajax functions to be executed in background.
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

class PN_COOKIES_MANAGER_Ajax {
  /**
   * Load ajax functions.
   *
   * @since    1.0.0
   */
  public function pn_cookies_manager_ajax_server() {
    if (array_key_exists('pn_cookies_manager_ajax_type', $_POST)) {
      // Always require nonce verification
      if (!array_key_exists('pn_cookies_manager_ajax_nonce', $_POST)) {
        echo wp_json_encode([
          'error_key' => 'pn_cookies_manager_nonce_ajax_error_required',
          'error_content' => esc_html(__('Security check failed: Nonce is required.', 'pn-cookies-manager')),
        ]);

        exit;
      }

      if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['pn_cookies_manager_ajax_nonce'])), 'pn-cookies-manager-nonce')) {
        echo wp_json_encode([
          'error_key' => 'pn_cookies_manager_nonce_ajax_error_invalid',
          'error_content' => esc_html(__('Security check failed: Invalid nonce.', 'pn-cookies-manager')),
        ]);

        exit;
      }

      $pn_cookies_manager_ajax_type = sanitize_text_field(wp_unslash($_POST['pn_cookies_manager_ajax_type']));

      $pn_cookies_manager_ajax_keys_raw = !empty($_POST['pn_cookies_manager_ajax_keys']) ? map_deep(wp_unslash($_POST['pn_cookies_manager_ajax_keys']), 'sanitize_text_field') : [];
      $pn_cookies_manager_ajax_keys = array_map(function($key) {
        $key = is_array($key) ? $key : [];
        return array(
          'id' => isset($key['id']) && is_scalar($key['id']) ? sanitize_key($key['id']) : '',
          'node' => isset($key['node']) && is_scalar($key['node']) ? sanitize_key($key['node']) : '',
          'type' => isset($key['type']) && is_scalar($key['type']) ? sanitize_key($key['type']) : '',
          'field_config' => !empty($key['field_config']) && is_array($key['field_config']) ? $key['field_config'] : []
        );
      }, is_array($pn_cookies_manager_ajax_keys_raw) ? $pn_cookies_manager_ajax_keys_raw : []);

      $pn_cookies_manager_key_value = [];

      if (!empty($pn_cookies_manager_ajax_keys)) {
        foreach ($pn_cookies_manager_ajax_keys as $pn_cookies_manager_key) {
          if (strpos((string)$pn_cookies_manager_key['id'], '[]') !== false) {
            $pn_cookies_manager_clear_key = str_replace('[]', '', $pn_cookies_manager_key['id']);
            // Variable variable: key comes from sanitize_key() — safe for dynamic var creation.
            // Used by switch cases that reference form fields by name.
            ${$pn_cookies_manager_clear_key} = $pn_cookies_manager_key_value[$pn_cookies_manager_clear_key] = [];

            if (!empty($_POST[$pn_cookies_manager_clear_key])) {
              $unslashed_array = map_deep(wp_unslash($_POST[$pn_cookies_manager_clear_key]), 'sanitize_text_field');
              $sanitized_array = array_map(function($value) use ($pn_cookies_manager_key) {
                return PN_COOKIES_MANAGER_Forms::pn_cookies_manager_sanitizer(
                  $value,
                  $pn_cookies_manager_key['node'],
                  $pn_cookies_manager_key['type'],
                  $pn_cookies_manager_key['field_config']
                );
              }, $unslashed_array);
              
              // filter empty entries
              $sanitized_array = array_filter($sanitized_array, function($v) { return $v !== '' && $v !== null; });
              // generic normalization: ints if all numeric, unique, reindex
              $all_numeric = !empty($sanitized_array) && count(array_filter($sanitized_array, 'is_numeric')) === count($sanitized_array);
              if ($all_numeric) {
                $sanitized_array = array_map('intval', $sanitized_array);
              }
              $sanitized_array = array_values(array_unique($sanitized_array));
              ${$pn_cookies_manager_clear_key} = $pn_cookies_manager_key_value[$pn_cookies_manager_clear_key] = $sanitized_array;
            } else {
              // explicit empty array for multiple fields
              ${$pn_cookies_manager_clear_key} = [];
              $pn_cookies_manager_key_value[$pn_cookies_manager_clear_key] = [];
            }
          } else {
            $sanitized_key = sanitize_key($pn_cookies_manager_key['id']);
            $pn_cookies_manager_raw_value = !empty($_POST[$sanitized_key]) ? sanitize_text_field(wp_unslash($_POST[$sanitized_key])) : '';
            $pn_cookies_manager_key_id = !empty($pn_cookies_manager_raw_value) ?
              PN_COOKIES_MANAGER_Forms::pn_cookies_manager_sanitizer(
                $pn_cookies_manager_raw_value,
                $pn_cookies_manager_key['node'],
                $pn_cookies_manager_key['type'],
                $pn_cookies_manager_key['field_config']
              ) : '';
            ${$pn_cookies_manager_key['id']} = $pn_cookies_manager_key_value[$pn_cookies_manager_key['id']] = $pn_cookies_manager_key_id;
          }
        }
      }

      switch ($pn_cookies_manager_ajax_type) {
        case 'pn_cookies_manager_settings_section_load':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'pn_cookies_manager_settings_section_load_unauthorized', 'error_content' => esc_html__('You are not authorized to perform this action.', 'pn-cookies-manager')]);
            exit();
          }
          $pn_cookies_manager_section_id = isset($_POST['pn_cookies_manager_section_id']) ? sanitize_text_field(wp_unslash($_POST['pn_cookies_manager_section_id'])) : '';
          $pn_cookies_manager_settings_obj = new PN_COOKIES_MANAGER_Settings();
          $pn_cookies_manager_all_options = $pn_cookies_manager_settings_obj->pn_cookies_manager_get_options();
          $pn_cookies_manager_section_html = PN_COOKIES_MANAGER_Forms::pn_cookies_manager_render_settings_section($pn_cookies_manager_all_options, $pn_cookies_manager_section_id);
          if ($pn_cookies_manager_section_html === null) {
            echo wp_json_encode(['error_key' => 'pn_cookies_manager_settings_section_not_found', 'error_content' => esc_html__('The requested settings section could not be found.', 'pn-cookies-manager')]);
            exit();
          }
          echo wp_json_encode([
            'error_key' => '',
            'html' => $pn_cookies_manager_section_html,
          ]);
          exit();
        case 'pn_cookies_manager_assign_role':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode([
              'success' => false,
              'message' => esc_html(__('You do not have permission to manage user roles.', 'pn-cookies-manager')),
            ]);
            exit;
          }

          $role_nonce = !empty($_POST['pn_cookies_manager_role_nonce']) ? sanitize_text_field(wp_unslash($_POST['pn_cookies_manager_role_nonce'])) : '';
          if (!wp_verify_nonce($role_nonce, 'pn-cookies-manager-role-assignment')) {
            echo wp_json_encode([
              'success' => false,
              'message' => esc_html(__('Security check failed for role assignment.', 'pn-cookies-manager')),
            ]);
            exit;
          }

          $user_ids = !empty($_POST['user_ids']) ? array_map('intval', (array) wp_unslash($_POST['user_ids'])) : []; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each ID is cast with intval().
          $role = !empty($_POST['role']) ? sanitize_text_field(wp_unslash($_POST['role'])) : '';
          $action_type = !empty($_POST['action_type']) ? sanitize_text_field(wp_unslash($_POST['action_type'])) : '';

          $plugin_roles = ['pn_cookies_manager_role_manager'];
          if (!in_array($role, $plugin_roles)) {
            echo wp_json_encode([
              'success' => false,
              'message' => esc_html(__('Invalid role specified.', 'pn-cookies-manager')),
            ]);
            exit;
          }

          $role_labels = ['pn_cookies_manager_role_manager' => __('PN Cookies Manager', 'pn-cookies-manager')];

          // Ensure role exists in WordPress
          if (!get_role($role)) {
            add_role($role, $role_labels[$role], ['read' => true]);
          }

          $processed = 0;
          foreach ($user_ids as $uid) {
            $user = get_userdata($uid);
            if (!$user) continue;
            if ($action_type === 'assign') {
              $user->add_role($role);
            } else {
              $user->remove_role($role);
            }
            $processed++;
          }

          $label = $role_labels[$role];
          if ($action_type === 'assign') {
            $message = sprintf(/* translators: 1: role name, 2: number of users. */ __('%1$s role assigned to %2$d user(s) successfully.', 'pn-cookies-manager'), $label, $processed);
          } else {
            $message = sprintf(/* translators: 1: role name, 2: number of users. */ __('%1$s role removed from %2$d user(s) successfully.', 'pn-cookies-manager'), $label, $processed);
          }

          echo wp_json_encode([
            'success' => true,
            'message' => esc_html($message),
          ]);
          exit;
          break;
        case 'pn_cookies_manager_calendar_view':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }
          $calendar_view = !empty($_POST['calendar_view']) ? sanitize_key(wp_unslash($_POST['calendar_view'])) : 'month';
          if (!in_array($calendar_view, ['month', 'week', 'day'], true)) {
            $calendar_view = 'month';
          }
          $calendar_year = !empty($_POST['calendar_year']) ? intval(wp_unslash($_POST['calendar_year'])) : (int) gmdate('Y');
          $calendar_month = !empty($_POST['calendar_month']) ? intval(wp_unslash($_POST['calendar_month'])) : (int) gmdate('m');
          $calendar_day = !empty($_POST['calendar_day']) ? intval(wp_unslash($_POST['calendar_day'])) : (int) gmdate('d');
          
          $plugin_calendar = new PN_COOKIES_MANAGER_Calendar();
          $calendar_html = $plugin_calendar->pn_cookies_manager_calendar_render_view_content($calendar_view, $calendar_year, $calendar_month, $calendar_day);
          
          echo wp_json_encode([
            'error_key' => '', 
            'html' => $calendar_html,
            'view' => $calendar_view,
            'year' => $calendar_year,
            'month' => $calendar_month,
            'day' => $calendar_day
          ]);

          exit;
          break;
        case 'pn_cookies_manager_hide_banner':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }
          update_option('pn_cookies_manager_show_banner', '');
          echo wp_json_encode(['error_key' => '']);
          exit;
          break;

        case 'pn_cookies_manager_settings_export':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $settings  = new PN_COOKIES_MANAGER_Settings();
          $options   = $settings->pn_cookies_manager_get_options();
          $export    = [];

          foreach ($options as $key => $config) {
            if (!isset($config['input']) || in_array($config['input'], ['html_multi', 'cookie_scanner', 'scheduled_scan_report', 'banner_preview_button'])) continue;
            if (isset($config['type']) && in_array($config['type'], ['nonce', 'submit'])) continue;
            if (isset($config['section'])) continue;

            $value = get_option($key, '');
            if ($value !== '') {
              $export[$key] = $value;
            }
          }

          echo wp_json_encode(['error_key' => '', 'settings' => $export]);
          exit;
          break;

        case 'pn_cookies_manager_settings_import':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON payload; every imported value is allow-listed and sanitized after decoding below.
          $raw = isset($_POST['settings']) && is_string($_POST['settings']) ? wp_unslash($_POST['settings']) : '';
          $import = json_decode($raw, true);

          if (!is_array($import) || empty($import)) {
            echo wp_json_encode(['error_key' => 'invalid_data', 'error_content' => 'Invalid settings data.']);
            exit;
          }

          $settings  = new PN_COOKIES_MANAGER_Settings();
          $options   = $settings->pn_cookies_manager_get_options();
          $allowed   = array_keys($options);
          $count     = 0;

          foreach ($import as $key => $value) {
            if (!in_array($key, $allowed, true)) {
              continue;
            }
            if (is_array($value)) {
              // Preserve array options (e.g. the cookie registry).
              $value = map_deep($value, 'sanitize_text_field');
            } elseif (is_scalar($value)) {
              $value = sanitize_text_field((string) $value);
            } else {
              continue;
            }
            update_option($key, $value);
            $count++;
          }

          echo wp_json_encode(['error_key' => '', 'count' => $count]);
          exit;
          break;

        case 'pn_cookies_manager_scan_cookies_batch':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied', 'message' => __('You do not have permission to scan cookies.', 'pn-cookies-manager')]);
            exit;
          }

          // Increase execution time for batch
          @set_time_limit(60); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_set_time_limit -- Best effort for long scans on shared hosting.
          @ini_set('memory_limit', '256M'); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_ini_set -- Best effort for long scans on shared hosting.

          $urls_raw = isset($_POST['urls']) ? sanitize_textarea_field(wp_unslash($_POST['urls'])) : '';
          $urls = array_filter(array_map('trim', explode("\n", $urls_raw)));

          if (empty($urls)) {
            echo wp_json_encode(['error_key' => 'no_urls', 'message' => __('No URLs provided for scanning.', 'pn-cookies-manager')]);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $results = $scanner->scan_urls($urls);

          // Return results without saving (will be saved at the end)
          echo wp_json_encode([
            'error_key' => '',
            'cookies' => $results['cookies'],
            'urls_scanned' => $results['urls_scanned'],
            'errors' => $results['errors'],
          ]);
          exit;
          break;

        case 'pn_cookies_manager_save_scan':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied', 'message' => __('You do not have permission to save scans.', 'pn-cookies-manager')]);
            exit;
          }

          // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON payload; decoded values are sanitized with map_deep() below.
          $cookies_json = isset($_POST['cookies']) && is_string($_POST['cookies']) ? wp_unslash($_POST['cookies']) : '';
          $cookies = json_decode($cookies_json, true);
          $cookies = is_array($cookies) ? map_deep($cookies, 'sanitize_text_field') : [];
          $urls_scanned = isset($_POST['urls_scanned']) ? absint(wp_unslash($_POST['urls_scanned'])) : 0;

          if (empty($cookies) || !is_array($cookies)) {
            echo wp_json_encode(['error_key' => 'no_cookies', 'message' => __('No cookies to save.', 'pn-cookies-manager')]);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $results = [
            'cookies' => $cookies,
            'urls_scanned' => $urls_scanned,
            'errors' => [],
          ];

          $scan_id = $scanner->save_scan_results($results);

          if ($scan_id === false) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
              error_log('PN Cookies Manager - Failed to save scan results'); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug-only logging.
            }
            echo wp_json_encode([
              'error_key' => 'save_failed',
              'scan_id' => null,
              'message' => sprintf(/* translators: 1: number of cookies found, 2: number of pages scanned. */ __('Scan completed. Found %1$d cookies on %2$d pages. Warning: Failed to save scan history.', 'pn-cookies-manager'), count($cookies), $urls_scanned),
            ]);
          } else {
            echo wp_json_encode([
              'error_key' => '',
              'scan_id' => $scan_id,
              'message' => sprintf(/* translators: 1: number of cookies found, 2: number of pages scanned. */ __('Scan completed. Found %1$d unique cookies on %2$d pages.', 'pn-cookies-manager'), count($cookies), $urls_scanned),
            ]);
          }
          exit;
          break;

        case 'pn_cookies_manager_scan_cookies':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied', 'message' => __('You do not have permission to scan cookies.', 'pn-cookies-manager')]);
            exit;
          }

          // Increase execution time and memory for large scans
          @set_time_limit(300); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_set_time_limit -- Best effort for long scans on shared hosting.
          @ini_set('memory_limit', '512M'); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_ini_set -- Best effort for long scans on shared hosting.

          $urls_raw = isset($_POST['urls']) ? sanitize_textarea_field(wp_unslash($_POST['urls'])) : '';
          $urls = array_filter(array_map('trim', explode("\n", $urls_raw)));

          if (empty($urls)) {
            echo wp_json_encode(['error_key' => 'no_urls', 'message' => __('No URLs provided for scanning.', 'pn-cookies-manager')]);
            exit;
          }

          // Limit to reasonable number of URLs to prevent timeouts
          if (count($urls) > 50) {
            $urls = array_slice($urls, 0, 50);
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $results = $scanner->scan_urls($urls);

          // Save scan results to database
          $scan_id = $scanner->save_scan_results($results);

          if ($scan_id === false) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
              error_log('PN Cookies Manager - Failed to save scan results'); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug-only logging.
            }
            echo wp_json_encode([
              'error_key' => 'save_failed',
              'scan_id' => null,
              'cookies' => $results['cookies'],
              'urls_scanned' => $results['urls_scanned'],
              'errors' => $results['errors'],
              'message' => sprintf(/* translators: 1: number of cookies found, 2: number of pages scanned. */ __('Scan completed. Found %1$d cookies on %2$d pages. Warning: Failed to save scan history.', 'pn-cookies-manager'), count($results['cookies']), $results['urls_scanned']),
            ]);
          } else {
            echo wp_json_encode([
              'error_key' => '',
              'scan_id' => $scan_id,
              'cookies' => $results['cookies'],
              'urls_scanned' => $results['urls_scanned'],
              'errors' => $results['errors'],
              'message' => sprintf(/* translators: 1: number of cookies found, 2: number of pages scanned. */ __('Scan completed. Found %1$d cookies on %2$d pages.', 'pn-cookies-manager'), count($results['cookies']), $results['urls_scanned']),
            ]);
          }
          exit;
          break;

        case 'pn_cookies_manager_export_scan_csv':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $scan_id = isset($_POST['scan_id']) ? absint(wp_unslash($_POST['scan_id'])) : 0;

          if (empty($scan_id)) {
            echo wp_json_encode(['error_key' => 'invalid_scan_id']);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $csv = $scanner->export_to_csv($scan_id);

          if ($csv === false) {
            echo wp_json_encode(['error_key' => 'export_failed', 'message' => __('Failed to export scan results.', 'pn-cookies-manager')]);
            exit;
          }

          echo wp_json_encode([
            'error_key' => '',
            'csv' => $csv,
            'filename' => 'cookie-scan-' . wp_date('Y-m-d-H-i-s') . '.csv',
          ]);
          exit;
          break;

        case 'pn_cookies_manager_get_scan_history':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          // Ensure table exists
          PN_COOKIES_MANAGER_Scanner::create_scanner_table();

          global $wpdb;
          $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';

          // Check if table exists before querying
          $table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name;

          if (!$table_exists) {
            echo wp_json_encode([
              'error_key' => '',
              'scans' => [],
            ]);
            exit;
          }

          // Table name is safe: built from $wpdb->prefix + hardcoded string
          $scans = $wpdb->get_results( "SELECT * FROM `{$table_name}` ORDER BY scan_date DESC LIMIT 10" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

          echo wp_json_encode([
            'error_key' => '',
            'scans' => $scans ? $scans : [],
          ]);
          exit;
          break;

        case 'pn_cookies_manager_delete_scan':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $scan_id = isset($_POST['scan_id']) ? absint(wp_unslash($_POST['scan_id'])) : 0;

          if (empty($scan_id)) {
            echo wp_json_encode(['error_key' => 'invalid_scan_id']);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $deleted = $scanner->delete_scan($scan_id);

          if ($deleted) {
            echo wp_json_encode([
              'error_key' => '',
              'message' => __('Scan deleted successfully.', 'pn-cookies-manager'),
            ]);
          } else {
            echo wp_json_encode([
              'error_key' => 'delete_failed',
              'message' => __('Failed to delete scan.', 'pn-cookies-manager'),
            ]);
          }
          exit;
          break;

        case 'pn_cookies_manager_view_scan':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $scan_id = isset($_POST['scan_id']) ? absint(wp_unslash($_POST['scan_id'])) : 0;

          if (empty($scan_id)) {
            echo wp_json_encode(['error_key' => 'invalid_scan_id']);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $scan = $scanner->get_scan_by_id($scan_id);

          if (!$scan) {
            echo wp_json_encode(['error_key' => 'scan_not_found']);
            exit;
          }

          $cookies = json_decode($scan->cookies_data, true);
          if ( ! is_array( $cookies ) ) {
            $cookies = [];
          }

          echo wp_json_encode([
            'error_key' => '',
            'scan' => $scan,
            'cookies' => $cookies,
          ]);
          exit;
          break;

        case 'pn_ck_install_plugin':
          if (!current_user_can('install_plugins')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $slug = isset($_POST['slug']) ? sanitize_text_field( wp_unslash( $_POST['slug'] ) ) : '';
          $allowed_slugs = ['pn-customers-manager', 'mailpn', 'userspn', 'pn-tasks-manager', 'pn-learning-manager'];

          if (!in_array($slug, $allowed_slugs, true)) {
            echo wp_json_encode(['error_key' => 'invalid_slug']);
            exit;
          }

          include_once ABSPATH . 'wp-admin/includes/plugin-install.php';
          include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
          include_once ABSPATH . 'wp-admin/includes/plugin.php';

          $api = plugins_api('plugin_information', [
            'slug'   => $slug,
            'fields' => ['sections' => false],
          ]);

          if (is_wp_error($api)) {
            echo wp_json_encode(['error_key' => 'api_error', 'error_content' => $api->get_error_message()]);
            exit;
          }

          $upgrader = new Plugin_Upgrader(new WP_Ajax_Upgrader_Skin());
          $result   = $upgrader->install($api->download_link);

          if (is_wp_error($result)) {
            echo wp_json_encode(['error_key' => 'install_error', 'error_content' => $result->get_error_message()]);
            exit;
          }

          if ($result === false) {
            echo wp_json_encode(['error_key' => 'install_failed', 'error_content' => 'Installation failed.']);
            exit;
          }

          echo wp_json_encode(['error_key' => '']);
          exit;
          break;

        case 'pn_ck_activate_plugin':
          if (!current_user_can('activate_plugins')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }

          $slug = isset($_POST['slug']) ? sanitize_text_field( wp_unslash( $_POST['slug'] ) ) : '';
          $plugin_files = [
            'pn-customers-manager' => 'pn-customers-manager/pn-customers-manager.php',
            'mailpn'               => 'mailpn/mailpn.php',
            'userspn'              => 'userspn/userspn.php',
            'pn-tasks-manager'     => 'pn-tasks-manager/pn-tasks-manager.php',
            'pn-learning-manager'  => 'pn-learning-manager/pn-learning-manager.php',
          ];

          if (!isset($plugin_files[$slug])) {
            echo wp_json_encode(['error_key' => 'invalid_slug']);
            exit;
          }

          $plugin_file = $plugin_files[$slug];
          $result = activate_plugin($plugin_file);

          if (is_wp_error($result)) {
            echo wp_json_encode(['error_key' => 'activate_error', 'error_content' => $result->get_error_message()]);
            exit;
          }

          echo wp_json_encode(['error_key' => '']);
          exit;
          break;

        case 'pn_cookies_manager_import_scan_to_registry':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied', 'message' => __('You do not have permission to import cookies.', 'pn-cookies-manager')]);
            exit;
          }

          $scan_id = isset($_POST['scan_id']) ? absint(wp_unslash($_POST['scan_id'])) : 0;

          if (empty($scan_id)) {
            echo wp_json_encode(['error_key' => 'invalid_scan_id', 'message' => __('Invalid scan ID.', 'pn-cookies-manager')]);
            exit;
          }

          $scanner = new PN_COOKIES_MANAGER_Scanner();
          $scan = $scanner->get_scan_by_id($scan_id);

          if (!$scan) {
            echo wp_json_encode(['error_key' => 'scan_not_found', 'message' => __('Scan not found.', 'pn-cookies-manager')]);
            exit;
          }

          $cookies = json_decode($scan->cookies_data, true);
          if ( ! is_array( $cookies ) ) {
            $cookies = [];
          }

          if (empty($cookies)) {
            echo wp_json_encode(['error_key' => 'no_cookies', 'message' => __('No cookies to import.', 'pn-cookies-manager')]);
            exit;
          }

          // Category mapping based on scanner categorization
          $category_map = [
            'Necessary' => 'necessary',
            'Functional' => 'functional',
            'Analytics' => 'analytics',
            'Performance' => 'performance',
            'Advertising' => 'advertising',
            'Uncategorized' => 'necessary', // Default fallback
          ];

          // Pre-load all category options to avoid N+1 queries
          $valid_categories = ['necessary', 'functional', 'analytics', 'performance', 'advertising'];
          $options_cache = [];
          foreach ( $valid_categories as $cat ) {
            $ids = get_option( 'pn_cookies_manager_cookies_' . $cat . '_id', [] );
            $durations = get_option( 'pn_cookies_manager_cookies_' . $cat . '_duration', [] );
            $descriptions = get_option( 'pn_cookies_manager_cookies_' . $cat . '_description', [] );

            if ( ! is_array( $ids ) ) {
              $ids = [];
              $durations = [];
              $descriptions = [];
            }

            // Build lowercase lookup map for O(1) deduplication
            $lower_map = array_map( 'strtolower', array_map( 'trim', $ids ) );

            $options_cache[ $cat ] = [
              'ids'          => $ids,
              'durations'    => $durations,
              'descriptions' => $descriptions,
              'lower_map'    => $lower_map,
              'dirty'        => false,
            ];
          }

          $imported_count = 0;
          $skipped_count = 0;
          $categories_affected = [];

          foreach ($cookies as $cookie) {
            // Determine category
            $scanner_category = isset($cookie['category']) ? $cookie['category'] : 'Uncategorized';
            $target_category = isset($category_map[$scanner_category]) ? $category_map[$scanner_category] : 'necessary';

            $cookie_name = isset($cookie['name']) ? trim($cookie['name']) : '';
            $cookie_name_lower = strtolower( $cookie_name );

            // O(1) deduplication check
            if ( in_array( $cookie_name_lower, $options_cache[ $target_category ]['lower_map'], true ) ) {
              $skipped_count++;
              continue;
            }

            // Add cookie to cached registry
            $options_cache[ $target_category ]['ids'][] = $cookie_name;
            $options_cache[ $target_category ]['durations'][] = isset($cookie['duration']) ? $cookie['duration'] : __('Unknown', 'pn-cookies-manager');
            $options_cache[ $target_category ]['descriptions'][] = isset($cookie['purpose']) ? $cookie['purpose'] : __('Purpose not identified', 'pn-cookies-manager');
            $options_cache[ $target_category ]['lower_map'][] = $cookie_name_lower;
            $options_cache[ $target_category ]['dirty'] = true;

            $imported_count++;
            if (!in_array($target_category, $categories_affected)) {
              $categories_affected[] = $target_category;
            }
          }

          // Batch-save only categories that changed
          foreach ( $options_cache as $cat => $data ) {
            if ( $data['dirty'] ) {
              update_option( 'pn_cookies_manager_cookies_' . $cat . '_id', $data['ids'], false );
              update_option( 'pn_cookies_manager_cookies_' . $cat . '_duration', $data['durations'], false );
              update_option( 'pn_cookies_manager_cookies_' . $cat . '_description', $data['descriptions'], false );
            }
          }

          $message = sprintf(
            /* translators: 1: cookies imported, 2: cookies skipped as duplicates. */
            __('%1$d cookies imported successfully, %2$d skipped (already exist).', 'pn-cookies-manager'),
            $imported_count,
            $skipped_count
          );

          if (!empty($categories_affected)) {
            $message .= ' ' . sprintf(
              /* translators: %s: comma-separated category names. */
              __('Categories affected: %s', 'pn-cookies-manager'),
              implode(', ', array_map('ucfirst', $categories_affected))
            );
          }

          echo wp_json_encode([
            'error_key' => '',
            'imported' => $imported_count,
            'skipped' => $skipped_count,
            'categories' => $categories_affected,
            'message' => $message,
          ]);
          exit;
          break;

        case 'pn_cookies_manager_auto_configure':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode([
              'error_key' => 'permission_denied',
              'error_content' => __('You do not have permission to auto-configure this plugin.', 'pn-cookies-manager'),
            ]);
            exit;
          }
          $presets_added = 0;

          // Populate all preset cookies into each category
          $presets = PN_COOKIES_MANAGER_Settings::pn_cookies_manager_get_presets();
          $valid_categories = ['necessary', 'functional', 'analytics', 'performance', 'advertising'];

          foreach ($valid_categories as $cat) {
            if (empty($presets[$cat])) {
              continue;
            }

            $existing_ids = get_option('pn_cookies_manager_cookies_' . $cat . '_id', []);
            if (!is_array($existing_ids)) {
              $existing_ids = [];
            }
            $existing_durations = get_option('pn_cookies_manager_cookies_' . $cat . '_duration', []);
            if (!is_array($existing_durations)) {
              $existing_durations = [];
            }
            $existing_descriptions = get_option('pn_cookies_manager_cookies_' . $cat . '_description', []);
            if (!is_array($existing_descriptions)) {
              $existing_descriptions = [];
            }

            $lower_map = array_map('strtolower', array_map('trim', $existing_ids));

            foreach ($presets[$cat] as $preset) {
              if (in_array(strtolower(trim($preset['id'])), $lower_map, true)) {
                continue;
              }
              $existing_ids[] = $preset['id'];
              $existing_durations[] = $preset['duration'];
              $existing_descriptions[] = $preset['description'];
              $lower_map[] = strtolower(trim($preset['id']));
              $presets_added++;
            }

            update_option('pn_cookies_manager_cookies_' . $cat . '_id', $existing_ids, false);
            update_option('pn_cookies_manager_cookies_' . $cat . '_duration', $existing_durations, false);
            update_option('pn_cookies_manager_cookies_' . $cat . '_description', $existing_descriptions, false);
          }

          // Banner position & design defaults
          update_option('pn_cookies_manager_banner_position', 'bottom');
          update_option('pn_cookies_manager_banner_layout', 'box');
          update_option('pn_cookies_manager_banner_alignment', 'right');
          update_option('pn_cookies_manager_banner_border_radius', '8');
          update_option('pn_cookies_manager_cookie_expiry', '182');

          // Auto-detect privacy policy page URL
          $privacy_page_id = (int) get_option('wp_page_for_privacy_policy', 0);
          if ($privacy_page_id > 0 && 'publish' === get_post_status($privacy_page_id)) {
            update_option('pn_cookies_manager_banner_privacy_url', get_permalink($privacy_page_id));
          }

          // Script blocking: enabled with default patterns
          update_option('pn_cookies_manager_script_blocking_enabled', 'on');
          update_option('pn_cookies_manager_block_scripts_analytics', 'google-analytics.com, googletagmanager.com, gtag/js, analytics.js');
          update_option('pn_cookies_manager_block_scripts_advertising', 'facebook.net, fbevents.js, doubleclick.net, googlesyndication.com, adservice.google, connect.facebook.net');
          update_option('pn_cookies_manager_block_scripts_performance', 'hotjar.com, clarity.ms, static.hotjar.com');
          update_option('pn_cookies_manager_block_scripts_functional', '');

          // Privacy & Compliance: GCM advanced, strict regional, GPC on, strict fallback
          update_option('pn_cookies_manager_gcm_mode', 'advanced');
          update_option('pn_cookies_manager_gcm_regional_defaults', 'strict');
          update_option('pn_cookies_manager_gpc_enabled', 'on');
          update_option('pn_cookies_manager_geo_fallback', 'strict');

          // System: banner on, GCM on, analytics on
          update_option('pn_cookies_manager_google_consent_mode', 'on');
          update_option('pn_cookies_manager_analytics_enabled', 'on');

          // Verify the writes really persisted before claiming success:
          // read the key options back and compare with what was applied.
          // (update_option() alone cannot tell us: it returns false when
          // the stored value already equals the new one.)
          $expected = [
            'pn_cookies_manager_banner_position' => 'bottom',
            'pn_cookies_manager_banner_layout' => 'box',
            'pn_cookies_manager_script_blocking_enabled' => 'on',
            'pn_cookies_manager_gcm_mode' => 'advanced',
            'pn_cookies_manager_gcm_regional_defaults' => 'strict',
            'pn_cookies_manager_gpc_enabled' => 'on',
            'pn_cookies_manager_geo_fallback' => 'strict',
            'pn_cookies_manager_google_consent_mode' => 'on',
            'pn_cookies_manager_analytics_enabled' => 'on',
          ];
          foreach ($expected as $option_name => $option_value) {
            if (get_option($option_name) !== $option_value) {
              echo wp_json_encode([
                'error_key' => 'auto_configure_not_saved',
                'error_content' => __('Auto-configure could not save the recommended settings. Please check that options can be written and try again.', 'pn-cookies-manager'),
              ]);
              exit;
            }
          }

          $total_cookies = 0;
          foreach ($valid_categories as $cat) {
            $ids = get_option('pn_cookies_manager_cookies_' . $cat . '_id', []);
            $total_cookies += is_array($ids) ? count($ids) : 0;
          }

          // Mark as auto-configured only once everything is verified saved.
          update_option('pn_cookies_manager_auto_configured', true);

          $summary = [
            sprintf(
              /* translators: 1: presets added now, 2: total cookies in the registry */
              __('Cookie registry: %1$d preset(s) added, %2$d cookie(s) registered in total.', 'pn-cookies-manager'),
              $presets_added,
              $total_cookies
            ),
            __('Script blocking before consent: enabled with the default patterns.', 'pn-cookies-manager'),
            __('Google Consent Mode v2: advanced, strict regional defaults, GPC enabled.', 'pn-cookies-manager'),
            __('Consent analytics: enabled.', 'pn-cookies-manager'),
          ];
          $message = __('Quick Setup complete: recommended GDPR defaults applied and saved.', 'pn-cookies-manager');

          // Leave a one-time notice for the reloaded settings page, so the
          // confirmation does not vanish with the page reload.
          set_transient(
            'pn_cookies_manager_auto_configure_notice_' . get_current_user_id(),
            $message . ' ' . implode(' ', $summary),
            120
          );

          echo wp_json_encode([
            'error_key' => '',
            'message' => $message,
            'summary' => $summary,
          ]);
          exit;
          break;

        case 'pn_cookies_manager_complete_tutorial':
          if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error_key' => 'permission_denied']);
            exit;
          }
          $completed = isset($_POST['completed']) && 'false' !== sanitize_text_field(wp_unslash($_POST['completed'])) && !empty($_POST['completed']);
          PN_COOKIES_MANAGER_Tutorial::mark_completed($completed);
          echo wp_json_encode(['success' => true]);
          exit;
          break;
      }

      echo wp_json_encode([
        'error_key' => 'pn_cookies_manager_save_error',
      ]);

      exit;
    }
  }
}