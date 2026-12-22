<?php
/**
 * Cookie Scanner functionality.
 *
 * This class handles scanning of website pages to detect cookies.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.0
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

class PN_COOKIES_MANAGER_Scanner {

  /**
   * Cookie patterns to detect in page source code
   *
   * @var array
   */
  private $cookie_patterns = [
    // JavaScript cookie patterns
    'document\.cookie\s*=\s*["\']([^"\'=]+)=',
    'setCookie\s*\(\s*["\']([^"\']+)["\']',
    'cookie\s*:\s*{[^}]*name\s*:\s*["\']([^"\']+)["\']',
    // Cookie names in common tracking scripts
    '_ga[^"\'\s]*',
    '_gid',
    '_gat',
    '_fbp',
    '_fbc',
    'PHPSESSID',
    'wordpress_[a-f0-9]+',
    'wordpress_logged_in_[a-f0-9]+',
    'wp-settings-[0-9]+',
    'wp_lang',
    '_hjSessionUser_[0-9]+',
    '_hjSession_[0-9]+',
    '_clck',
    '_clsk',
    '_gcl_au',
    '_ttp',
    'li_sugr',
    '_uetsid',
  ];

  /**
   * Known cookie database with metadata
   *
   * @var array
   */
  private $known_cookies = [];

  public function __construct() {
    $this->init_known_cookies();
  }

  /**
   * Initialize known cookies database
   */
  private function init_known_cookies() {
    $this->known_cookies = [
      '_ga' => [
        'provider' => 'Google Analytics',
        'domain' => '.google.com',
        'duration' => '2 years',
        'category' => 'Analytics',
        'purpose' => __('Used to distinguish users by assigning a randomly generated number.', 'pn-cookies-manager'),
      ],
      '_gid' => [
        'provider' => 'Google Analytics',
        'domain' => '.google.com',
        'duration' => '24 hours',
        'category' => 'Analytics',
        'purpose' => __('Used to distinguish users. Expires after 24 hours.', 'pn-cookies-manager'),
      ],
      '_gat' => [
        'provider' => 'Google Analytics',
        'domain' => '.google.com',
        'duration' => '1 minute',
        'category' => 'Analytics',
        'purpose' => __('Used to throttle request rate, limiting data collection on high traffic sites.', 'pn-cookies-manager'),
      ],
      '_fbp' => [
        'provider' => 'Facebook',
        'domain' => '.facebook.com',
        'duration' => '90 days',
        'category' => 'Advertising',
        'purpose' => __('Used to deliver, measure, and improve the relevance of ads.', 'pn-cookies-manager'),
      ],
      '_fbc' => [
        'provider' => 'Facebook',
        'domain' => '.facebook.com',
        'duration' => '90 days',
        'category' => 'Advertising',
        'purpose' => __('Used to track conversions from Facebook ads.', 'pn-cookies-manager'),
      ],
      'PHPSESSID' => [
        'provider' => 'PHP',
        'domain' => __('Own domain', 'pn-cookies-manager'),
        'duration' => __('Session', 'pn-cookies-manager'),
        'category' => 'Necessary',
        'purpose' => __('Preserves the user session state across page requests.', 'pn-cookies-manager'),
      ],
      '_hjSessionUser' => [
        'provider' => 'Hotjar',
        'domain' => '.hotjar.com',
        'duration' => '1 year',
        'category' => 'Performance',
        'purpose' => __('Ensures data from subsequent visits is attributed to the same user.', 'pn-cookies-manager'),
      ],
      '_hjSession' => [
        'provider' => 'Hotjar',
        'domain' => '.hotjar.com',
        'duration' => '30 minutes',
        'category' => 'Performance',
        'purpose' => __('Holds current session data to ensure subsequent requests are attributed to the same session.', 'pn-cookies-manager'),
      ],
      '_clck' => [
        'provider' => 'Microsoft Clarity',
        'domain' => '.clarity.ms',
        'duration' => '1 year',
        'category' => 'Performance',
        'purpose' => __('Persists the Clarity User ID and preferences.', 'pn-cookies-manager'),
      ],
      '_clsk' => [
        'provider' => 'Microsoft Clarity',
        'domain' => '.clarity.ms',
        'duration' => '1 day',
        'category' => 'Performance',
        'purpose' => __('Connects multiple page views by a user into a single session recording.', 'pn-cookies-manager'),
      ],
      '_gcl_au' => [
        'provider' => 'Google Ads',
        'domain' => '.google.com',
        'duration' => '90 days',
        'category' => 'Advertising',
        'purpose' => __('Used to store and track conversions.', 'pn-cookies-manager'),
      ],
      '_ttp' => [
        'provider' => 'TikTok',
        'domain' => '.tiktok.com',
        'duration' => '13 months',
        'category' => 'Advertising',
        'purpose' => __('Used to measure and improve the performance of advertising campaigns.', 'pn-cookies-manager'),
      ],
      'wordpress_' => [
        'provider' => 'WordPress',
        'domain' => __('Own domain', 'pn-cookies-manager'),
        'duration' => __('Session', 'pn-cookies-manager'),
        'category' => 'Necessary',
        'purpose' => __('WordPress authentication cookie used to securely identify a logged-in user.', 'pn-cookies-manager'),
      ],
      'wordpress_logged_in_' => [
        'provider' => 'WordPress',
        'domain' => __('Own domain', 'pn-cookies-manager'),
        'duration' => __('Session', 'pn-cookies-manager'),
        'category' => 'Necessary',
        'purpose' => __('Indicates when a user is logged in and who they are.', 'pn-cookies-manager'),
      ],
      'wp_lang' => [
        'provider' => 'WordPress',
        'domain' => __('Own domain', 'pn-cookies-manager'),
        'duration' => __('Session', 'pn-cookies-manager'),
        'category' => 'Necessary',
        'purpose' => __('Stores the user language preference.', 'pn-cookies-manager'),
      ],
    ];
  }

  /**
   * Scan multiple URLs for cookies
   *
   * @param array $urls URLs to scan
   * @return array Scan results
   */
  public function scan_urls($urls) {
    $results = [
      'cookies' => [],
      'errors' => [],
      'urls_scanned' => 0,
    ];

    $total_urls = count($urls);
    $scanned = 0;

    foreach ($urls as $url) {
      $url = trim($url);
      if (empty($url)) {
        continue;
      }

      // Progress tracking (for future batch processing)
      $scanned++;

      // Allow script to continue running
      @set_time_limit(30); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_set_time_limit -- Best effort for long scans on shared hosting.

      $page_cookies = $this->scan_single_url($url);

      if (is_wp_error($page_cookies)) {
        $results['errors'][] = [
          'url' => $url,
          'message' => $page_cookies->get_error_message(),
        ];
      } elseif (is_array($page_cookies) && !empty($page_cookies)) {
        $results['urls_scanned']++;
        $results['cookies'] = array_merge($results['cookies'], $page_cookies);
      } elseif (is_array($page_cookies)) {
        // Empty array means URL was scanned but no cookies found
        $results['urls_scanned']++;
      }
    }

    // Remove duplicates based on cookie name
    $results['cookies'] = $this->remove_duplicate_cookies($results['cookies']);

    return $results;
  }

  /**
   * Scan multiple URLs and also collect pre-consent signals per page:
   * names of cookies set by the response itself (Set-Cookie headers,
   * names only - values are discarded immediately) and third-party
   * script/iframe hosts present in the HTML, distinguishing live tags
   * from ones neutralised by the script blocker (type="text/plain"
   * scripts / data-src iframes). The fetch is anonymous (no consent
   * cookie is sent), so anything live here loads before consent.
   *
   * Used by the scheduled weekly scan; scan_urls() behaviour is
   * unchanged for the manual scanner.
   *
   * @since 1.0.59
   * @param array $urls URLs to scan (same-host, validated per hop).
   * @return array {cookies, errors, urls_scanned, pages[]}
   */
  public function scan_urls_detailed($urls) {
    $results = [
      'cookies' => [],
      'errors' => [],
      'urls_scanned' => 0,
      'pages' => [],
    ];

    foreach ($urls as $url) {
      $url = trim($url);
      if (empty($url)) {
        continue;
      }
      @set_time_limit(30); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_set_time_limit -- Best effort for long scans on shared hosting.

      $page = $this->fetch_validated_page($url);
      if (is_wp_error($page)) {
        $results['errors'][] = [
          'url' => $url,
          'message' => $page->get_error_message(),
        ];
        continue;
      }

      $results['urls_scanned']++;
      // Oversized bodies are not analysed (same limit as scan_urls()).
      $body = strlen($page['body']) > 2097152 ? '' : $page['body'];
      if ('' !== $body) {
        $results['cookies'] = array_merge(
          $results['cookies'],
          $this->detect_cookies_in_body($body, $page['final_url'])
        );
      }
      $results['pages'][] = [
        'url' => $page['final_url'],
        'set_cookie_names' => $page['set_cookie_names'],
        'third_party' => '' !== $body ? $this->extract_third_party_tags($body) : [],
      ];
    }

    $results['cookies'] = $this->remove_duplicate_cookies($results['cookies']);
    return $results;
  }

  /**
   * Scan a single URL for cookies
   *
   * @param string $url URL to scan
   * @return array|WP_Error Array of cookies found or WP_Error on failure
   */
  private function scan_single_url($url) {
    $page = $this->fetch_validated_page($url);
    if (is_wp_error($page)) {
      return $page;
    }

    // Skip if body is too large (> 2MB)
    if (strlen($page['body']) > 2097152) {
      return [];
    }

    return $this->detect_cookies_in_body($page['body'], $page['final_url']);
  }

  /**
   * Fetch one same-host page with the scanner anti-SSRF rules.
   *
   * Follows redirects manually (max 3 hops) and revalidates every hop,
   * so a redirect can never bounce the scanner to an external host or
   * a private/reserved address (SSRF / DNS-rebinding hardening). The
   * whole chain shares one total timeout budget. No cookies are sent,
   * so the response is what a first-time visitor without consent gets.
   *
   * @since 1.0.59
   * @param string $url URL to fetch.
   * @return array|WP_Error {body, final_url, set_cookie_names} or error.
   */
  private function fetch_validated_page($url) {
    $deadline = time() + 20;
    $response = null;

    for ($hop = 0; $hop <= 3; $hop++) {
      $validation = $this->validate_scan_url($url);
      if (is_wp_error($validation)) {
        return $validation;
      }

      $remaining = $deadline - time();
      if ($remaining < 1) {
        return new WP_Error('scan_timeout', __('The scan timed out.', 'pn-cookies-manager'));
      }

      $response = wp_remote_get($url, [
        'timeout' => min(10, $remaining),
        'sslverify' => true,
        'redirection' => 0, // Redirects are handled (and revalidated) above
        'limit_response_size' => 2097153, // 2 MB + 1 byte to detect overflow
      ]);

      if (is_wp_error($response)) {
        return $response;
      }

      $status = (int) wp_remote_retrieve_response_code($response);
      if (!in_array($status, [301, 302, 303, 307, 308], true)) {
        break;
      }

      $location = wp_remote_retrieve_header($response, 'location');
      if (empty($location)) {
        break;
      }
      if ($hop === 3) {
        return new WP_Error('too_many_redirects', __('The URL redirected too many times.', 'pn-cookies-manager'));
      }
      $url = WP_Http::make_absolute_url($location, $url);
    }

    return [
      'body' => wp_remote_retrieve_body($response),
      'final_url' => $url,
      'set_cookie_names' => $this->extract_set_cookie_names($response),
    ];
  }

  /**
   * Names (never values) of cookies set by a response.
   *
   * @since 1.0.59
   * @param array $response wp_remote_get() response.
   * @return string[] Cookie names, deduplicated, capped at 50.
   */
  private function extract_set_cookie_names($response) {
    $headers = wp_remote_retrieve_headers($response);
    $raw = null;
    if (is_array($headers)) {
      foreach ($headers as $key => $value) {
        if ('set-cookie' === strtolower((string) $key)) {
          $raw = $value;
          break;
        }
      }
    } elseif ($headers instanceof ArrayAccess) {
      $raw = isset($headers['set-cookie']) ? $headers['set-cookie'] : null;
    }
    if (empty($raw)) {
      return [];
    }
    if (!is_array($raw)) {
      $raw = [$raw];
    }

    $names = [];
    foreach ($raw as $header) {
      if (!is_string($header)) {
        continue;
      }
      // Only the name before the first '=' is kept; the value and the
      // attributes are discarded here and never stored or reported.
      $pair = explode(';', $header, 2);
      $eq = strpos($pair[0], '=');
      $name = trim(false === $eq ? $pair[0] : substr($pair[0], 0, $eq));
      if ('' !== $name && preg_match('/^[!#$%&\'*+\-.^_`|~0-9A-Za-z]+$/', $name)) {
        $names[strtolower($name)] = $name;
      }
      if (count($names) >= 50) {
        break;
      }
    }
    return array_values($names);
  }

  /**
   * Third-party script/iframe hosts present in a page, live or blocked.
   *
   * A tag counts as blocked when the script blocker (or an equivalent
   * consent tool) has neutralised it: type="text/plain" scripts and
   * iframes without a live src (data-src only). Everything else with an
   * external src loads before consent on this anonymous fetch.
   *
   * @since 1.0.59
   * @param string $html Page HTML.
   * @return array[] {host, kind: script|iframe, blocked: bool, category}
   */
  private function extract_third_party_tags($html) {
    $site_host = strtolower((string) wp_parse_url(site_url(), PHP_URL_HOST));
    $found = [];

    $collect = function ($attrs, $kind) use (&$found, $site_host) {
      $src = null;
      $blocked = false;
      $category = '';
      if (preg_match('/\bdata-consent-category\s*=\s*["\']([^"\']*)["\']/i', $attrs, $m)) {
        $category = strtolower(trim($m[1]));
      }
      if ('script' === $kind && preg_match('/\btype\s*=\s*["\']text\/plain["\']/i', $attrs)) {
        $blocked = true;
      }
      // (?<![-\w]) so data-src (blocked iframe) is not read as a live src.
      if (preg_match('/(?<![-\w])src\s*=\s*["\']([^"\']+)["\']/i', $attrs, $m)) {
        $src = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        if ('iframe' === $kind && ('' === $src || 'about:blank' === strtolower($src))) {
          $src = null;
          $blocked = true;
        }
      }
      if (null === $src && preg_match('/\bdata-src\s*=\s*["\']([^"\']+)["\']/i', $attrs, $m)) {
        $src = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        $blocked = true;
      }
      if (empty($src)) {
        return;
      }
      if (0 === strpos($src, '//')) {
        $src = 'https:' . $src;
      }
      $host = wp_parse_url($src, PHP_URL_HOST);
      if (empty($host)) {
        return; // Relative URL: same host.
      }
      $host = strtolower($host);
      if ($host === $site_host || substr($host, -strlen('.' . $site_host)) === '.' . $site_host) {
        return; // Own host or subdomain: first party.
      }
      $key = $kind . '|' . $host . '|' . ($blocked ? '1' : '0');
      if (!isset($found[$key]) && count($found) < 100) {
        $found[$key] = [
          'host' => $host,
          'kind' => $kind,
          'blocked' => $blocked,
          'category' => $category,
        ];
      }
    };

    if (preg_match_all('/<script\b([^>]*)>/i', $html, $matches)) {
      foreach ($matches[1] as $attrs) {
        $collect($attrs, 'script');
      }
    }
    if (preg_match_all('/<iframe\b([^>]*)>/i', $html, $matches)) {
      foreach ($matches[1] as $attrs) {
        $collect($attrs, 'iframe');
      }
    }

    return array_values($found);
  }

  /**
   * Detect cookies in an already fetched page body.
   *
   * @since 1.0.59
   * @param string $body Page HTML.
   * @param string $url Final URL the body came from.
   * @return array Cookies found.
   */
  private function detect_cookies_in_body($body, $url) {
    $cookies = [];

    // Scan for cookie patterns in JavaScript code
    foreach ($this->cookie_patterns as $pattern) {
      preg_match_all('/' . $pattern . '/i', $body, $matches);
      if (!empty($matches[1])) {
        foreach ($matches[1] as $cookie_name) {
          $cookie_name = trim($cookie_name);
          if (!empty($cookie_name)) {
            $cookies[] = $this->get_cookie_info($cookie_name, $url);
          }
        }
      }
    }

    // Scan for cookies in external scripts
    $cookies = array_merge($cookies, $this->scan_external_scripts($body, $url));

    // Scan for cookies in iframes
    $cookies = array_merge($cookies, $this->scan_iframes($body));

    // Scan for cookies in form tracking
    $cookies = array_merge($cookies, $this->scan_forms($body));

    return $cookies;
  }

  /**
   * Get cookie information
   *
   * @param string $cookie_name Cookie name
   * @param string $source_url URL where cookie was found
   * @return array Cookie information
   */
  private function get_cookie_info($cookie_name, $source_url) {
    $cookie_info = [
      'name' => $cookie_name,
      'provider' => __('Unknown', 'pn-cookies-manager'),
      'domain' => wp_parse_url($source_url, PHP_URL_HOST),
      'duration' => __('Unknown', 'pn-cookies-manager'),
      'category' => __('Uncategorized', 'pn-cookies-manager'),
      'purpose' => __('Purpose not identified', 'pn-cookies-manager'),
    ];

    // Check if cookie matches a known pattern
    foreach ($this->known_cookies as $known_name => $known_info) {
      if (strpos($cookie_name, $known_name) === 0) {
        $cookie_info = array_merge($cookie_info, $known_info);
        $cookie_info['name'] = $cookie_name;
        return $cookie_info;
      }
    }

    // Advanced pattern matching for better categorization
    $cookie_lower = strtolower($cookie_name);

    // Advertising patterns
    if (preg_match('/(^_fb|^fr$|facebook|_fbc|_fbp|ads|doubleclick|^IDE|^test_cookie)/i', $cookie_name) ||
        preg_match('/(tiktok|_ttp|linkedin|_gcl|adroll|criteo|outbrain|taboola)/i', $cookie_name)) {
      $cookie_info['category'] = 'Advertising';
      $cookie_info['purpose'] = __('Used for advertising and marketing purposes.', 'pn-cookies-manager');
    }
    // Analytics patterns
    elseif (preg_match('/(^_ga|^_gid|^_gat|analytics|^__utm|_pk_)/i', $cookie_name)) {
      $cookie_info['category'] = 'Analytics';
      $cookie_info['purpose'] = __('Used to collect anonymous statistics about site usage.', 'pn-cookies-manager');
    }
    // Performance patterns
    elseif (preg_match('/(^_hj|hotjar|clarity|^_cl|performance|speed|cache)/i', $cookie_name)) {
      $cookie_info['category'] = 'Performance';
      $cookie_info['purpose'] = __('Used to monitor and improve website performance.', 'pn-cookies-manager');
    }
    // Functional patterns
    elseif (preg_match('/(lang|language|currency|region|timezone|pref|settings|wc_|cart)/i', $cookie_name)) {
      $cookie_info['category'] = 'Functional';
      $cookie_info['purpose'] = __('Used to remember user preferences and settings.', 'pn-cookies-manager');
    }
    // Necessary patterns (session, auth, security)
    elseif (preg_match('/(PHPSESSID|wordpress|wp-|session|auth|token|csrf|security|nonce)/i', $cookie_name)) {
      $cookie_info['category'] = 'Necessary';
      $cookie_info['purpose'] = __('Essential cookie required for the website to function properly.', 'pn-cookies-manager');
    }
    // Default to Functional for uncertain cases (more permissive than Necessary)
    else {
      $cookie_info['category'] = 'Functional';
    }

    return $cookie_info;
  }

  /**
   * Scan external scripts for cookies
   *
   * @param string $html HTML content
   * @param string $source_url Source URL
   * @return array Cookies found
   */
  private function scan_external_scripts($html, $source_url) {
    $cookies = [];

    // Google Analytics
    if (preg_match('/gtag|analytics\.js|ga\.js/i', $html)) {
      $cookies[] = $this->get_cookie_info('_ga', $source_url);
      $cookies[] = $this->get_cookie_info('_gid', $source_url);
      $cookies[] = $this->get_cookie_info('_gat', $source_url);
    }

    // Facebook Pixel
    if (preg_match('/fbq|facebook\.net\/en_US\/fbevents\.js/i', $html)) {
      $cookies[] = $this->get_cookie_info('_fbp', $source_url);
      $cookies[] = $this->get_cookie_info('_fbc', $source_url);
    }

    // Hotjar
    if (preg_match('/hotjar/i', $html)) {
      $cookies[] = $this->get_cookie_info('_hjSessionUser', $source_url);
      $cookies[] = $this->get_cookie_info('_hjSession', $source_url);
    }

    // Microsoft Clarity
    if (preg_match('/clarity\.ms/i', $html)) {
      $cookies[] = $this->get_cookie_info('_clck', $source_url);
      $cookies[] = $this->get_cookie_info('_clsk', $source_url);
    }

    // TikTok Pixel
    if (preg_match('/tiktok/i', $html)) {
      $cookies[] = $this->get_cookie_info('_ttp', $source_url);
    }

    // Google Ads
    if (preg_match('/googleads|google-analytics\.com\/analytics\.js/i', $html)) {
      $cookies[] = $this->get_cookie_info('_gcl_au', $source_url);
    }

    return $cookies;
  }

  /**
   * Scan iframes for potential cookies
   *
   * @param string $html HTML content
   * @return array Cookies found
   */
  private function scan_iframes($html) {
    $cookies = [];
    preg_match_all('/<iframe[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);

    if (!empty($matches[1])) {
      foreach ($matches[1] as $iframe_src) {
        $domain = (string) wp_parse_url($iframe_src, PHP_URL_HOST);

        // YouTube
        if (strpos($domain, 'youtube.com') !== false || strpos($domain, 'youtu.be') !== false) {
          $cookies[] = [
            'name' => 'VISITOR_INFO1_LIVE',
            'provider' => 'YouTube',
            'domain' => '.youtube.com',
            'duration' => __('6 months', 'pn-cookies-manager'),
            'category' => 'Functional',
            'purpose' => __('YouTube video player cookie used to track video preferences.', 'pn-cookies-manager'),
          ];
        }

        // Vimeo
        if (strpos($domain, 'vimeo.com') !== false) {
          $cookies[] = [
            'name' => 'vuid',
            'provider' => 'Vimeo',
            'domain' => '.vimeo.com',
            'duration' => __('2 years', 'pn-cookies-manager'),
            'category' => 'Functional',
            'purpose' => __('Vimeo video player cookie used for analytics.', 'pn-cookies-manager'),
          ];
        }

        // Google Maps
        if (strpos($domain, 'google.com') !== false && strpos($iframe_src, 'maps') !== false) {
          $cookies[] = [
            'name' => 'NID',
            'provider' => 'Google Maps',
            'domain' => '.google.com',
            'duration' => __('6 months', 'pn-cookies-manager'),
            'category' => 'Functional',
            'purpose' => __('Google Maps cookie for preferences and functionality.', 'pn-cookies-manager'),
          ];
        }
      }
    }

    return $cookies;
  }

  /**
   * Scan forms for tracking cookies
   *
   * @param string $html HTML content
   * @return array Cookies found
   */
  private function scan_forms($html) {
    $cookies = [];

    // Check for common form tracking services
    if (preg_match('/hubspot|hs-analytics/i', $html)) {
      $cookies[] = [
        'name' => 'hubspotutk',
        'provider' => 'HubSpot',
        'domain' => '.hubspot.com',
        'duration' => __('13 months', 'pn-cookies-manager'),
        'category' => 'Analytics',
        'purpose' => __('HubSpot form tracking cookie to identify visitors.', 'pn-cookies-manager'),
      ];
    }

    if (preg_match('/mailchimp/i', $html)) {
      $cookies[] = [
        'name' => '_mcid',
        'provider' => 'Mailchimp',
        'domain' => '.mailchimp.com',
        'duration' => __('1 year', 'pn-cookies-manager'),
        'category' => 'Functional',
        'purpose' => __('Mailchimp form cookie for newsletter subscriptions.', 'pn-cookies-manager'),
      ];
    }

    return $cookies;
  }

  /**
   * Remove duplicate cookies from results
   *
   * @param array $cookies Array of cookies
   * @return array Unique cookies
   */
  private function remove_duplicate_cookies($cookies) {
    $unique = [];
    $seen = [];

    foreach ($cookies as $cookie) {
      $key = $cookie['name'];
      if (!in_array($key, $seen)) {
        $seen[] = $key;
        $unique[] = $cookie;
      }
    }

    return $unique;
  }

  /**
   * Save scan results to database
   *
   * @param array $results Scan results
   * @return int|false Scan ID or false on failure
   */
  public function save_scan_results($results) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';

    // Ensure table exists
    self::create_scanner_table();

    $inserted = $wpdb->insert(
      $table_name,
      [
        'scan_date' => current_time('mysql'),
        'cookies_count' => count($results['cookies']),
        'cookies_data' => wp_json_encode($results['cookies']),
        'urls_scanned' => $results['urls_scanned'],
        'errors' => wp_json_encode($results['errors']),
      ],
      ['%s', '%d', '%s', '%d', '%s']
    );

    if ($inserted !== false) {
      // Invalidate the cached pn/cookie-scan-report ability response.
      delete_transient('pncm_ai_cookie_scan_report_0');
      delete_transient('pncm_ai_cookie_scan_report_1');
      return $wpdb->insert_id;
    }

    // Log error for debugging
    if (defined('WP_DEBUG') && WP_DEBUG) {
      error_log('PN Cookies Manager - Failed to save scan: ' . $wpdb->last_error); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug-only logging.
    }
    return false;
  }

  /**
   * Get scan by ID
   *
   * @param int $scan_id Scan ID
   * @return object|null Scan data or null
   */
  public function get_scan_by_id($scan_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';

    return $wpdb->get_row($wpdb->prepare(
      "SELECT * FROM $table_name WHERE id = %d",
      $scan_id
    ));
  }

  /**
   * Delete scan by ID
   *
   * @param int $scan_id Scan ID
   * @return bool Success status
   */
  public function delete_scan($scan_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';

    $deleted = $wpdb->delete($table_name, ['id' => $scan_id], ['%d']) !== false;
    if ($deleted) {
      // Invalidate the cached pn/cookie-scan-report ability response.
      delete_transient('pncm_ai_cookie_scan_report_0');
      delete_transient('pncm_ai_cookie_scan_report_1');
    }
    return $deleted;
  }

  /**
   * Export scan results to CSV
   *
   * @param int $scan_id Scan ID
   * @return string|false CSV content or false on failure
   */
  public function export_to_csv($scan_id) {
    $scan = $this->get_scan_by_id($scan_id);

    if (!$scan) {
      return false;
    }

    $cookies = json_decode($scan->cookies_data, true);

    if (empty($cookies)) {
      return false;
    }

    $csv_output = '';

    // CSV Header
    $csv_output .= '"' . __('Cookie Name', 'pn-cookies-manager') . '","';
    $csv_output .= __('Provider/Domain', 'pn-cookies-manager') . '","';
    $csv_output .= __('Duration', 'pn-cookies-manager') . '","';
    $csv_output .= __('Category', 'pn-cookies-manager') . '","';
    $csv_output .= __('Purpose', 'pn-cookies-manager') . '"' . "\n";

    // CSV Data
    foreach ($cookies as $cookie) {
      $csv_output .= '"' . esc_html($cookie['name']) . '",';
      $csv_output .= '"' . esc_html($cookie['provider'] . ' / ' . $cookie['domain']) . '",';
      $csv_output .= '"' . esc_html($cookie['duration']) . '",';
      $csv_output .= '"' . esc_html($cookie['category']) . '",';
      $csv_output .= '"' . esc_html($cookie['purpose']) . '"' . "\n";
    }

    return $csv_output;
  }

  /**
   * Create scanner database table
   */
  public static function create_scanner_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
      id bigint(20) NOT NULL AUTO_INCREMENT,
      scan_date datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
      cookies_count int(11) DEFAULT 0 NOT NULL,
      cookies_data longtext NOT NULL,
      urls_scanned int(11) DEFAULT 0 NOT NULL,
      errors longtext,
      PRIMARY KEY  (id),
      KEY scan_date (scan_date)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
  }

  /**
   * Validate a URL before scanning to prevent SSRF attacks
   *
   * @param string $url URL to validate
   * @return true|WP_Error True if valid, WP_Error if not
   */
  private function validate_scan_url($url) {
    $parsed = wp_parse_url($url);

    if (empty($parsed['host'])) {
      return new WP_Error('invalid_url', __('The URL is not valid or does not contain a host.', 'pn-cookies-manager'));
    }

    // WordPress core validation (scheme, host form, local/private hosts)
    // on top of the checks below.
    if (false === wp_http_validate_url($url)) {
      return new WP_Error('invalid_url', __('The URL is not valid or does not contain a host.', 'pn-cookies-manager'));
    }

    if (!in_array(strtolower(isset($parsed['scheme']) ? $parsed['scheme'] : ''), ['http', 'https'], true)) {
      return new WP_Error('invalid_scheme', __('Only http and https URLs can be scanned.', 'pn-cookies-manager'));
    }

    // No credentials and no non-standard ports: the scanner must never be
    // usable to probe other services on the site host.
    if (!empty($parsed['user']) || !empty($parsed['pass'])) {
      return new WP_Error('invalid_url', __('The URL is not valid or does not contain a host.', 'pn-cookies-manager'));
    }
    if (!empty($parsed['port']) && !in_array((int) $parsed['port'], [80, 443], true)) {
      return new WP_Error('invalid_port', __('Scanning is restricted to the standard http/https ports.', 'pn-cookies-manager'));
    }

    $site_parsed = wp_parse_url(site_url());

    if (strtolower($parsed['host']) !== strtolower($site_parsed['host'])) {
      return new WP_Error('external_host', __('Scanning is restricted to the current site host only.', 'pn-cookies-manager'));
    }

    $resolved_ip = gethostbyname($parsed['host']);

    // gethostbyname returns the hostname unchanged if resolution fails
    if ($resolved_ip === $parsed['host']) {
      return new WP_Error('dns_resolution_failed', __('Could not resolve the hostname to an IP address.', 'pn-cookies-manager'));
    }

    if ($this->is_private_ip($resolved_ip)) {
      return new WP_Error('private_ip', __('The URL resolves to a private or reserved IP address and cannot be scanned.', 'pn-cookies-manager'));
    }

    return true;
  }

  /**
   * Check if an IP address is private or reserved
   *
   * @param string $ip IP address to check
   * @return bool True if the IP is private or reserved, false otherwise
   */
  private function is_private_ip($ip) {
    // Use filter_var to check for private and reserved ranges
    // This covers RFC 1918 (10.x, 172.16-31.x, 192.168.x), loopback (127.x),
    // link-local (169.254.x), and IPv6 loopback (::1)
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
      return true;
    }

    return false;
  }
}
