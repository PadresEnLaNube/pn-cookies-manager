<?php
/**
 * Settings manager.
 *
 * This class defines plugin settings, both in dashboard or in front-end.
 *
 * @link       https://padresenlanube.com/
 * @since      1.0.0
 * @package    PN_COOKIES_MANAGER
 * @subpackage PN_COOKIES_MANAGER/includes
 * @author     Padres en la Nube
 */

if (!defined('ABSPATH')) {
  exit;
}

class PN_COOKIES_MANAGER_Settings
{

  /**
   * Get predefined cookie presets organized by category.
   *
   * @since    1.0.0
   * @return   array
   */
  public static function pn_cookies_manager_get_presets()
  {
    return [
      'necessary' => [
        [
          'id' => 'PHPSESSID',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('Preserves the user session state across page requests.', 'pn-cookies-manager'),
          'button_label' => 'PHP Session',
        ],
        [
          'id' => 'wordpress_sec_*',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('WordPress authentication cookie used to securely identify a logged-in user.', 'pn-cookies-manager'),
          'button_label' => 'WordPress Auth',
        ],
        [
          'id' => 'wordpress_logged_in_*',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('Indicates when a user is logged in and who they are, for WordPress interface customization.', 'pn-cookies-manager'),
          'button_label' => 'WordPress Logged In',
        ],
        [
          'id' => 'wp_lang',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('Stores the user language preference in WordPress.', 'pn-cookies-manager'),
          'button_label' => 'WordPress Language',
        ],
        [
          'id' => 'pncm_consent',
          'duration' => __('1 year', 'pn-cookies-manager'),
          'description' => __('Stores the cookie consent preferences set by the user.', 'pn-cookies-manager'),
          'button_label' => 'Cookie Consent',
        ],
      ],
      'functional' => [
        [
          'id' => 'pll_language',
          'duration' => __('1 year', 'pn-cookies-manager'),
          'description' => __('Polylang plugin cookie that stores the language preference of the user.', 'pn-cookies-manager'),
          'button_label' => 'Polylang',
        ],
        [
          'id' => 'wp-wpml_current_language',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('WPML plugin cookie that stores the current language selected by the user.', 'pn-cookies-manager'),
          'button_label' => 'WPML',
        ],
        [
          'id' => 'wc_cart_hash_*',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('WooCommerce cookie that helps manage the shopping cart contents.', 'pn-cookies-manager'),
          'button_label' => 'WooCommerce Cart',
        ],
        [
          'id' => 'woocommerce_items_in_cart',
          'duration' => __('Session', 'pn-cookies-manager'),
          'description' => __('WooCommerce cookie that tracks whether there are items in the cart.', 'pn-cookies-manager'),
          'button_label' => 'WooCommerce Items',
        ],
      ],
      'analytics' => [
        [
          'id' => '_ga',
          'duration' => __('2 years', 'pn-cookies-manager'),
          'description' => __('Google Analytics cookie used to distinguish unique users by assigning a randomly generated number.', 'pn-cookies-manager'),
          'button_label' => 'Google Analytics (_ga)',
        ],
        [
          'id' => '_ga_*',
          'duration' => __('2 years', 'pn-cookies-manager'),
          'description' => __('Google Analytics 4 cookie used to persist session state.', 'pn-cookies-manager'),
          'button_label' => 'Google Analytics 4 (_ga_*)',
        ],
        [
          'id' => '_gid',
          'duration' => __('24 hours', 'pn-cookies-manager'),
          'description' => __('Google Analytics cookie used to distinguish users. Expires after 24 hours.', 'pn-cookies-manager'),
          'button_label' => 'Google Analytics (_gid)',
        ],
        [
          'id' => '_gat',
          'duration' => __('1 minute', 'pn-cookies-manager'),
          'description' => __('Google Analytics cookie used to throttle request rate, limiting data collection on high traffic sites.', 'pn-cookies-manager'),
          'button_label' => 'Google Analytics (_gat)',
        ],
      ],
      'performance' => [
        [
          'id' => '_hjSessionUser_*',
          'duration' => __('1 year', 'pn-cookies-manager'),
          'description' => __('Hotjar cookie that ensures data from subsequent visits is attributed to the same user.', 'pn-cookies-manager'),
          'button_label' => 'Hotjar User',
        ],
        [
          'id' => '_hjSession_*',
          'duration' => __('30 minutes', 'pn-cookies-manager'),
          'description' => __('Hotjar cookie that holds current session data to ensure subsequent requests are attributed to the same session.', 'pn-cookies-manager'),
          'button_label' => 'Hotjar Session',
        ],
        [
          'id' => '_clck',
          'duration' => __('1 year', 'pn-cookies-manager'),
          'description' => __('Microsoft Clarity cookie that persists the Clarity User ID and preferences.', 'pn-cookies-manager'),
          'button_label' => 'Microsoft Clarity (_clck)',
        ],
        [
          'id' => '_clsk',
          'duration' => __('1 day', 'pn-cookies-manager'),
          'description' => __('Microsoft Clarity cookie that connects multiple page views by a user into a single session recording.', 'pn-cookies-manager'),
          'button_label' => 'Microsoft Clarity (_clsk)',
        ],
      ],
      'advertising' => [
        [
          'id' => '_gcl_au',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Google Ads cookie used to store and track conversions.', 'pn-cookies-manager'),
          'button_label' => 'Google Ads',
        ],
        [
          'id' => '_fbp',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Facebook Pixel cookie used to deliver, measure, and improve the relevance of ads.', 'pn-cookies-manager'),
          'button_label' => 'Facebook Pixel',
        ],
        [
          'id' => '_ttp',
          'duration' => __('13 months', 'pn-cookies-manager'),
          'description' => __('TikTok Pixel cookie used to measure and improve the performance of advertising campaigns.', 'pn-cookies-manager'),
          'button_label' => 'TikTok Pixel',
        ],
        [
          'id' => 'li_sugr',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('LinkedIn cookie used for tracking conversions and retargeting from LinkedIn ad campaigns.', 'pn-cookies-manager'),
          'button_label' => 'LinkedIn Ads',
        ],
        [
          'id' => '_uetsid',
          'duration' => __('1 day', 'pn-cookies-manager'),
          'description' => __('Microsoft Bing Ads / UET cookie used to track visitors across websites for ad personalization.', 'pn-cookies-manager'),
          'button_label' => 'Bing Ads',
        ],
        [
          'id' => '_gcl_aw',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Google Ads conversion tracking cookie used to measure ad effectiveness after a user clicks an ad.', 'pn-cookies-manager'),
          'button_label' => 'Google Ads (_gcl_aw)',
        ],
        [
          'id' => '_gcl_dc',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Google Display & Video 360 cookie used to track conversions from display ads.', 'pn-cookies-manager'),
          'button_label' => 'Google Display (_gcl_dc)',
        ],
        [
          'id' => '_gcl_gs',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Google Merchant Center cookie used to store and track conversion information for Shopping campaigns.', 'pn-cookies-manager'),
          'button_label' => 'Google Merchant',
        ],
        [
          'id' => '_gcl_gn',
          'duration' => __('90 days', 'pn-cookies-manager'),
          'description' => __('Google Merchant Center cookie used to store click information from Google Shopping free listings.', 'pn-cookies-manager'),
          'button_label' => 'Google Merchant Free Listings',
        ],
      ],
    ];
  }

  /**
   * Render preset cookie buttons for a given category.
   *
   * @since    1.0.0
   * @param    string $category The cookie category key.
   */
  public static function pn_cookies_manager_render_preset_buttons($category)
  {
    $presets = self::pn_cookies_manager_get_presets();

    if (!isset($presets[$category]) || empty($presets[$category])) {
      return;
    }

    // Get currently registered cookie IDs for this category
    $existing_ids = get_option('pn_cookies_manager_cookies_' . $category . '_id', []);
    if (!is_array($existing_ids)) {
      $existing_ids = [];
    }
    $existing_ids = array_map('trim', $existing_ids);

    $nonce = wp_create_nonce('pncm_add_presets_' . $category);
    $base_url = admin_url('admin.php?page=pn_cookies_manager_options');
    $has_available = false;

    // Check if any presets are not yet added
    foreach ($presets[$category] as $preset) {
      if (!in_array($preset['id'], $existing_ids, true)) {
        $has_available = true;
        break;
      }
    }

    echo '<div class="pn-cookies-manager-preset-list" data-category="' . esc_attr($category) . '" data-nonce="' . esc_attr($nonce) . '" data-base-url="' . esc_url($base_url) . '">';
    echo '<p class="pn-cookies-manager-preset-list-title">' . esc_html__('Common cookies:', 'pn-cookies-manager') . '</p>';

    if ($has_available) {
      echo '<label class="pn-cookies-manager-preset-select-all">';
      echo '<input type="checkbox" class="pn-cookies-manager-preset-select-all-checkbox">';
      echo '<span>' . esc_html__('Select all', 'pn-cookies-manager') . '</span>';
      echo '</label>';
    }

    foreach ($presets[$category] as $index => $preset) {
      $already_added = in_array($preset['id'], $existing_ids, true);
      $item_class = 'pn-cookies-manager-preset-item';
      if ($already_added) {
        $item_class .= ' pn-cookies-manager-preset-item--disabled';
      }

      echo '<label class="' . esc_attr($item_class) . '">';
      echo '<input type="checkbox" value="' . esc_attr($index) . '" class="pn-cookies-manager-preset-checkbox"';
      if ($already_added) {
        echo ' checked disabled';
      }
      echo '>';
      echo '<span class="pn-cookies-manager-preset-item-label">' . esc_html($preset['button_label']) . '</span>';
      echo '<span class="pn-cookies-manager-preset-item-desc"> — ' . esc_html($preset['id']) . '</span>';
      if ($already_added) {
        echo '<span class="pn-cookies-manager-preset-item-added">(' . esc_html__('already added', 'pn-cookies-manager') . ')</span>';
      }
      echo '</label>';
    }

    if ($has_available) {
      echo '<div class="pn-cookies-manager-preset-actions">';
      echo '<button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-preset-add-selected" disabled>';
      echo esc_html__('+ Add selected', 'pn-cookies-manager');
      echo '</button>';
      echo '</div>';
    }

    echo '</div>';
  }

  /**
   * Render the banner preview button and overlay.
   *
   * @since    1.0.0
   */
  public static function pn_cookies_manager_render_banner_preview_button()
  {
    ?>
    <div class="pn-cookies-manager-mb-20">
      <button type="button" id="pn-cookies-manager-banner-preview-btn"
        class="pn-cookies-manager-btn pn-cookies-manager-btn-mini">
        <?php esc_html_e('Preview Banner', 'pn-cookies-manager'); ?>
      </button>
      <span id="pn-cookies-manager-banner-preview-saving"
        class="pn-cookies-manager-display-none-soft pn-cookies-manager-ml-10">
        <?php esc_html_e('Saving...', 'pn-cookies-manager'); ?>
      </span>
    </div>

    <div id="pn-cookies-manager-banner-preview-overlay"
      class="pn-cookies-manager-banner-preview-overlay pn-cookies-manager-display-none-soft">
      <div id="pn-cookies-manager-banner-preview-close" class="pn-cookies-manager-banner-preview-close">&times;</div>
      <div id="pn-cookies-manager-banner-preview-frame" class="pn-cookies-manager-banner-preview-frame"></div>
    </div>

    <?php
  }

  /**
   * Get list of scannable URLs (pages, posts, special WordPress pages).
   *
   * @since    1.0.46
   * @return   array
   */
  public static function pn_cookies_manager_get_scannable_urls()
  {
    $urls = [];

    // Home page (always first)
    $urls[home_url('/')] = __('Home', 'pn-cookies-manager') . ' (' . __('Home', 'pn-cookies-manager') . ')';

    // WordPress special pages
    $special_pages = [
      wp_login_url() => __('Login Page', 'pn-cookies-manager') . ' (' . __('wp-login.php', 'pn-cookies-manager') . ')',
      wp_registration_url() => __('Registration Page', 'pn-cookies-manager') . ' (' . __('wp-register.php', 'pn-cookies-manager') . ')',
      wp_lostpassword_url() => __('Lost Password', 'pn-cookies-manager') . ' (' . __('wp-lostpassword', 'pn-cookies-manager') . ')',
    ];

    // Only add special pages if they're accessible
    if (get_option('users_can_register')) {
      $urls[wp_registration_url()] = $special_pages[wp_registration_url()];
    }
    $urls[wp_login_url()] = $special_pages[wp_login_url()];
    $urls[wp_lostpassword_url()] = $special_pages[wp_lostpassword_url()];

    // Blog page (if set and different from home)
    $blog_page_id = get_option('page_for_posts');
    if ($blog_page_id && $blog_page_id > 0) {
      $blog_url = get_permalink($blog_page_id);
      if ($blog_url && $blog_url !== home_url('/')) {
        $urls[$blog_url] = get_the_title($blog_page_id) . ' (' . __('Blog Page', 'pn-cookies-manager') . ')';
      }
    }

    // Get all published pages
    $pages = get_pages([
      'post_status' => 'publish',
      'number' => 100, // Limit to 100 pages for performance
      'sort_column' => 'post_title',
      'sort_order' => 'ASC',
    ]);

    if (!empty($pages)) {
      foreach ($pages as $page) {
        $page_url = get_permalink($page->ID);
        if ($page_url && !isset($urls[$page_url])) {
          $page_type = '';

          // Check if it's a special page
          if ($page->ID == get_option('page_on_front')) {
            continue; // Skip front page as it's already added as Home
          } elseif ($page->ID == get_option('page_for_posts')) {
            continue; // Skip blog page as it's already added
          } elseif ($page->ID == get_option('woocommerce_shop_page_id')) {
            $page_type = ' (' . __('Shop Page', 'pn-cookies-manager') . ')';
          } elseif ($page->ID == get_option('woocommerce_cart_page_id')) {
            $page_type = ' (' . __('Cart Page', 'pn-cookies-manager') . ')';
          } elseif ($page->ID == get_option('woocommerce_checkout_page_id')) {
            $page_type = ' (' . __('Checkout Page', 'pn-cookies-manager') . ')';
          } elseif ($page->ID == get_option('woocommerce_myaccount_page_id')) {
            $page_type = ' (' . __('My Account Page', 'pn-cookies-manager') . ')';
          } else {
            $page_type = ' (' . __('Page', 'pn-cookies-manager') . ')';
          }

          $urls[$page_url] = $page->post_title . $page_type;
        }
      }
    }

    // Get recent published posts (Blog entries)
    $posts = get_posts([
      'post_type' => 'post',
      'post_status' => 'publish',
      'numberposts' => 100, // Increased to 100 most recent posts
      'orderby' => 'date',
      'order' => 'DESC',
    ]);

    if (!empty($posts)) {
      foreach ($posts as $post) {
        $post_url = get_permalink($post->ID);
        if ($post_url && !isset($urls[$post_url])) {
          // Add date to help identify posts
          $post_date = get_the_date('Y-m-d', $post->ID);
          $urls[$post_url] = $post->post_title . ' (' . __('Blog Post', 'pn-cookies-manager') . ' - ' . $post_date . ')';
        }
      }
    }

    // Get custom post types (like products)
    $custom_post_types = get_post_types([
      'public' => true,
      '_builtin' => false,
    ], 'objects');

    foreach ($custom_post_types as $post_type) {
      $cpt_posts = get_posts([
        'post_type' => $post_type->name,
        'post_status' => 'publish',
        'numberposts' => 20, // Limit to 20 per custom post type
        'orderby' => 'date',
        'order' => 'DESC',
      ]);

      if (!empty($cpt_posts)) {
        foreach ($cpt_posts as $cpt_post) {
          $cpt_url = get_permalink($cpt_post->ID);
          if ($cpt_url && !isset($urls[$cpt_url])) {
            $urls[$cpt_url] = $cpt_post->post_title . ' (' . $post_type->labels->singular_name . ')';
          }
        }
      }
    }

    return $urls;
  }

  public function pn_cookies_manager_get_options()
  {
    $pn_cookies_manager_options = [];

    // Banner Design section
    $pn_cookies_manager_options['pn_cookies_manager_banner_section_start'] = [
      'id' => 'pn_cookies_manager_banner_section_start',
      'section' => 'start',
      'label' => __('Cookie Banner', 'pn-cookies-manager'),
      'description' => __('Configure the design and content of the cookie consent banner.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_preview_btn'] = [
      'id' => 'pn_cookies_manager_banner_preview_btn',
      'input' => 'banner_preview_button',
    ];

    // --- Icon Position subsection ---
    $pn_cookies_manager_options['pn_cookies_manager_icon_position_section_start'] = [
      'id' => 'pn_cookies_manager_icon_position_section_start',
      'section' => 'start',
      'label' => __('Icon Position', 'pn-cookies-manager'),
      'description' => __('Configure the position of the floating cookie icon that reopens the banner.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_icon_position_vertical'] = [
      'id' => 'pn_cookies_manager_icon_position_vertical',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Vertical position', 'pn-cookies-manager'),
      'description' => __('Select the vertical position of the cookie icon.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'bottom' => __('Bottom', 'pn-cookies-manager'),
        'top' => __('Top', 'pn-cookies-manager'),
      ],
      'value' => 'bottom',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_icon_position_horizontal'] = [
      'id' => 'pn_cookies_manager_icon_position_horizontal',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Horizontal position', 'pn-cookies-manager'),
      'description' => __('Select the horizontal position of the cookie icon.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'left' => __('Left', 'pn-cookies-manager'),
        'right' => __('Right', 'pn-cookies-manager'),
      ],
      'value' => 'left',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_icon_position_section_end'] = [
      'id' => 'pn_cookies_manager_icon_position_section_end',
      'section' => 'end',
    ];

    // --- Banner Position subsection ---
    $pn_cookies_manager_options['pn_cookies_manager_banner_position_section_start'] = [
      'id' => 'pn_cookies_manager_banner_position_section_start',
      'section' => 'start',
      'label' => __('Banner Position', 'pn-cookies-manager'),
      'description' => __('Configure the position and layout of the cookie consent banner.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_position'] = [
      'id' => 'pn_cookies_manager_banner_position',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Banner position', 'pn-cookies-manager'),
      'description' => __('Select where the cookie banner will be displayed on the page.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'bottom' => __('Bottom', 'pn-cookies-manager'),
        'top' => __('Top', 'pn-cookies-manager'),
        'center' => __('Center (modal)', 'pn-cookies-manager'),
      ],
      'value' => 'bottom',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_layout'] = [
      'id' => 'pn_cookies_manager_banner_layout',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Banner layout', 'pn-cookies-manager'),
      'description' => __('Select the layout style for the banner.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'bar' => __('Full-width bar', 'pn-cookies-manager'),
        'box' => __('Compact box', 'pn-cookies-manager'),
        'floating' => __('Floating card', 'pn-cookies-manager'),
      ],
      'value' => 'box',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_alignment'] = [
      'id' => 'pn_cookies_manager_banner_alignment',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Horizontal alignment', 'pn-cookies-manager'),
      'description' => __('Horizontal position for compact box and floating card layouts.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'right' => __('Right', 'pn-cookies-manager'),
        'left' => __('Left', 'pn-cookies-manager'),
        'center' => __('Center', 'pn-cookies-manager'),
      ],
      'value' => 'right',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_position_section_end'] = [
      'id' => 'pn_cookies_manager_banner_position_section_end',
      'section' => 'end',
    ];

    // --- Banner Design subsection ---
    $pn_cookies_manager_options['pn_cookies_manager_banner_design_section_start'] = [
      'id' => 'pn_cookies_manager_banner_design_section_start',
      'section' => 'start',
      'label' => __('Design', 'pn-cookies-manager'),
      'description' => __('Configure the appearance and styling of the banner.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_overlay'] = [
      'id' => 'pn_cookies_manager_banner_overlay',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Show background overlay', 'pn-cookies-manager'),
      'description' => __('Display a dark overlay behind the banner to focus user attention.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_hide_empty_categories'] = [
      'id' => 'pn_cookies_manager_banner_hide_empty_categories',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Hide empty categories', 'pn-cookies-manager'),
      'description' => __('Hide cookie categories that have no cookies registered in the Cookie Registry.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_border_radius'] = [
      'id' => 'pn_cookies_manager_banner_border_radius',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'range',
      'label' => __('Border radius (px)', 'pn-cookies-manager'),
      'value' => '8',
      'min' => '0',
      'max' => '30',
      'step' => '1',
      'description' => __('Roundness of the banner and button corners.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_cookie_expiry'] = [
      'id' => 'pn_cookies_manager_cookie_expiry',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'number',
      'label' => __('Consent cookie duration (days)', 'pn-cookies-manager'),
      'value' => '182',
      'min' => '1',
      'max' => '395',
      'step' => '1',
      'description' => __('How many days the user consent cookie is stored. The GDPR (via CNIL/EDPB guidelines) recommends a maximum of 13 months (~395 days). Default: 182 days (6 months).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_design_section_end'] = [
      'id' => 'pn_cookies_manager_banner_design_section_end',
      'section' => 'end',
    ];

    // --- Banner Texts subsection ---
    $pn_cookies_manager_options['pn_cookies_manager_banner_texts_section_start'] = [
      'id' => 'pn_cookies_manager_banner_texts_section_start',
      'section' => 'start',
      'label' => __('Texts', 'pn-cookies-manager'),
      'description' => __('Customize the banner texts. Leave empty to use the default translatable texts. If you enter a custom value, it will be displayed as-is and will not be translated.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_title'] = [
      'id' => 'pn_cookies_manager_banner_title',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Banner title', 'pn-cookies-manager'),
      'placeholder' => __('We use cookies', 'pn-cookies-manager'),
      'value' => '',
      'description' => __('Default: "We use cookies" (translatable).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_message'] = [
      'id' => 'pn_cookies_manager_banner_message',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('Banner message', 'pn-cookies-manager'),
      'placeholder' => __('We use cookies to improve your experience. Choose which categories you accept; you can change your choice at any time.', 'pn-cookies-manager'),
      'value' => '',
      'description' => __('Default: "We use cookies to improve your experience..." (translatable).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_privacy_url'] = [
      'id' => 'pn_cookies_manager_banner_privacy_url',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Privacy policy URL', 'pn-cookies-manager'),
      'placeholder' => 'https://example.com/privacy-policy',
      'value' => '',
      'description' => __('Link to your privacy policy page.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_accept_text'] = [
      'id' => 'pn_cookies_manager_banner_accept_text',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Accept button text', 'pn-cookies-manager'),
      'placeholder' => __('Accept all', 'pn-cookies-manager'),
      'value' => '',
      'description' => __('Default: "Accept all" (translatable).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_reject_text'] = [
      'id' => 'pn_cookies_manager_banner_reject_text',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Reject button text', 'pn-cookies-manager'),
      'placeholder' => __('Reject all', 'pn-cookies-manager'),
      'value' => '',
      'description' => __('Default: "Reject all" (translatable).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_settings_text'] = [
      'id' => 'pn_cookies_manager_banner_settings_text',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Settings button text', 'pn-cookies-manager'),
      'placeholder' => __('Cookie settings', 'pn-cookies-manager'),
      'value' => '',
      'description' => __('Default: "Cookie settings" (translatable).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_texts_section_end'] = [
      'id' => 'pn_cookies_manager_banner_texts_section_end',
      'section' => 'end',
    ];

    // --- Banner Colors subsection ---
    $pn_cookies_manager_options['pn_cookies_manager_banner_colors_section_start'] = [
      'id' => 'pn_cookies_manager_banner_colors_section_start',
      'section' => 'start',
      'label' => __('Colors', 'pn-cookies-manager'),
      'description' => __('Customize the banner color scheme.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_bg_color'] = [
      'id' => 'pn_cookies_manager_banner_bg_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Banner background color', 'pn-cookies-manager'),
      'value' => '#ffffff',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_text_color'] = [
      'id' => 'pn_cookies_manager_banner_text_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Banner text color', 'pn-cookies-manager'),
      'value' => '#333333',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_accept_bg'] = [
      'id' => 'pn_cookies_manager_banner_btn_accept_bg',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Accept button background', 'pn-cookies-manager'),
      'value' => '#803300ff',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_accept_color'] = [
      'id' => 'pn_cookies_manager_banner_btn_accept_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Accept button text color', 'pn-cookies-manager'),
      'value' => '#ffffff',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_reject_bg'] = [
      'id' => 'pn_cookies_manager_banner_btn_reject_bg',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Reject button background', 'pn-cookies-manager'),
      'value' => '#e0e0e0',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_reject_color'] = [
      'id' => 'pn_cookies_manager_banner_btn_reject_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Reject button text color', 'pn-cookies-manager'),
      'value' => '#333333',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_settings_bg'] = [
      'id' => 'pn_cookies_manager_banner_btn_settings_bg',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Settings button background', 'pn-cookies-manager'),
      'value' => 'transparent',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_btn_settings_color'] = [
      'id' => 'pn_cookies_manager_banner_btn_settings_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Settings button text color', 'pn-cookies-manager'),
      'value' => '#803300ff',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_reopen_color'] = [
      'id' => 'pn_cookies_manager_banner_reopen_color',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Re-open button icon color', 'pn-cookies-manager'),
      'value' => '#803300ff',
      'description' => __('Color of the floating cookie icon that lets users re-open cookie settings.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_colors_section_end'] = [
      'id' => 'pn_cookies_manager_banner_colors_section_end',
      'section' => 'end',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_banner_section_end'] = [
      'id' => 'pn_cookies_manager_banner_section_end',
      'section' => 'end',
    ];

    // Cookie Scanner section
    $pn_cookies_manager_options['pn_cookies_manager_scanner_section_start'] = [
      'id' => 'pn_cookies_manager_scanner_section_start',
      'section' => 'start',
      'label' => __('Cookie Scanner', 'pn-cookies-manager'),
      'description' => __('Scan your website to detect cookies used in pages, videos, forms, and external tools.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scanner_urls'] = [
      'id' => 'pn_cookies_manager_scanner_urls',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent pn-cookies-manager-scanner-url-select',
      'input' => 'select',
      'label' => __('Pages to scan', 'pn-cookies-manager'),
      'description' => __('Select one or more pages to scan for cookies. Hold Ctrl (Windows) or Cmd (Mac) to select multiple pages.', 'pn-cookies-manager'),
      'multiple' => true,
      'options' => self::pn_cookies_manager_get_scannable_urls(),
      'format' => 'full',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scanner_interface'] = [
      'id' => 'pn_cookies_manager_scanner_interface',
      'input' => 'cookie_scanner',
      'label' => __('Cookie Scanner', 'pn-cookies-manager'),
      'format' => 'full',
    ];

    // Scheduled weekly scan (change report + email alerts)
    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_enabled'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Scheduled weekly scan', 'pn-cookies-manager'),
      'description' => __('Once a week, scan the home page and a sample of key pages (anonymously, before consent) and compare with the previous scan. New cookies, cookies set before consent that are not registered as Necessary, and third-party scripts loading before consent are highlighted in the report below. On by default; the first run only creates a baseline.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_max_urls'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_max_urls',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'number',
      'label' => __('Pages per scheduled scan', 'pn-cookies-manager'),
      'value' => '6',
      'min' => '1',
      'max' => '20',
      'step' => '1',
      'description' => __('How many pages each weekly scan samples, home page included (blog page, latest posts and recently modified pages fill the sample). Default: 6, maximum: 20.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_email_enabled'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_email_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Email alerts on changes', 'pn-cookies-manager'),
      'description' => __('Send an email only when a weekly scan finds relevant changes (new cookies or new pre-consent cookies/scripts). No email is sent when nothing changes, and never for the first baseline scan.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_email'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_email',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'email',
      'label' => __('Alert email address', 'pn-cookies-manager'),
      'placeholder' => __('Site admin email', 'pn-cookies-manager'),
      // Pre-fill with the site admin email while no address is stored
      // (or an empty one was saved); alert_email() keeps the same
      // fallback at send time.
      'default_when_empty' => get_option('admin_email', ''),
      'description' => __('Where change alerts are sent. Pre-filled with the site admin email address; change it to send alerts to a different address.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_report'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_report',
      'input' => 'scheduled_scan_report',
      'label' => __('Scheduled scan report', 'pn-cookies-manager'),
      'format' => 'full',
    ];

    // Scheduled weekly scan (change report + email alerts)
    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_enabled'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Scheduled weekly scan', 'pn-cookies-manager'),
      'description' => __('Once a week, scan the home page and a sample of key pages (anonymously, before consent) and compare with the previous scan. New cookies, cookies set before consent that are not registered as Necessary, and third-party scripts loading before consent are highlighted in the report below. On by default; the first run only creates a baseline.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_max_urls'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_max_urls',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'number',
      'label' => __('Pages per scheduled scan', 'pn-cookies-manager'),
      'value' => '6',
      'min' => '1',
      'max' => '20',
      'step' => '1',
      'description' => __('How many pages each weekly scan samples, home page included (blog page, latest posts and recently modified pages fill the sample). Default: 6, maximum: 20.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_email_enabled'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_email_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Email alerts on changes', 'pn-cookies-manager'),
      'description' => __('Send an email only when a weekly scan finds relevant changes (new cookies or new pre-consent cookies/scripts). No email is sent when nothing changes, and never for the first baseline scan.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_email'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_email',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'email',
      'label' => __('Alert email address', 'pn-cookies-manager'),
      'placeholder' => __('Site admin email', 'pn-cookies-manager'),
      'description' => __('Where change alerts are sent. Leave empty to use the site admin email address.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scheduled_scan_report'] = [
      'id' => 'pn_cookies_manager_scheduled_scan_report',
      'input' => 'scheduled_scan_report',
      'label' => __('Scheduled scan report', 'pn-cookies-manager'),
      'format' => 'full',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_scanner_section_end'] = [
      'id' => 'pn_cookies_manager_scanner_section_end',
      'section' => 'end',
    ];

    // Cookies Registry section
    $pn_cookies_manager_options['pn_cookies_manager_cookies_section_start'] = [
      'id' => 'pn_cookies_manager_cookies_section_start',
      'section' => 'start',
      'label' => __('Cookie Registry', 'pn-cookies-manager'),
      'description' => __('Register each cookie used on your website and assign it to a category. Users will be able to accept or reject cookies by category.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_cookie_categories = [
      'necessary' => [
        'label' => __('Necessary', 'pn-cookies-manager'),
        'description' => __('Essential cookies required for the website to function. These cannot be disabled by users.', 'pn-cookies-manager'),
      ],
      'functional' => [
        'label' => __('Functional', 'pn-cookies-manager'),
        'description' => __('Cookies that enable enhanced functionality and personalization, such as language preferences or region.', 'pn-cookies-manager'),
      ],
      'analytics' => [
        'label' => __('Analytics', 'pn-cookies-manager'),
        'description' => __('Cookies used to collect information about how visitors use the website, such as Google Analytics.', 'pn-cookies-manager'),
      ],
      'performance' => [
        'label' => __('Performance', 'pn-cookies-manager'),
        'description' => __('Cookies used to monitor and improve the performance and speed of the website.', 'pn-cookies-manager'),
      ],
      'advertising' => [
        'label' => __('Advertising', 'pn-cookies-manager'),
        'description' => __('Cookies used to deliver relevant ads and track ad campaign performance, such as Facebook Pixel.', 'pn-cookies-manager'),
      ],
    ];

    foreach ($pn_cookies_manager_cookie_categories as $cat_key => $cat_data) {
      $pn_cookies_manager_options['pn_cookies_manager_cookies_' . $cat_key . '_section_start'] = [
        'id' => 'pn_cookies_manager_cookies_' . $cat_key . '_section_start',
        'section' => 'start',
        'label' => $cat_data['label'],
        'description' => $cat_data['description'],
      ];

      $pn_cookies_manager_options['pn_cookies_manager_cookies_' . $cat_key] = [
        'id' => 'pn_cookies_manager_cookies_' . $cat_key,
        'input' => 'html_multi',
        'label' => $cat_data['label'],
        'description' => $cat_data['description'],
        'presets_category' => $cat_key,
        'html_multi_fields' => [
          [
            'id' => 'pn_cookies_manager_cookies_' . $cat_key . '_id',
            'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
            'input' => 'input',
            'type' => 'text',
            'label' => __('Cookie ID', 'pn-cookies-manager'),
            'placeholder' => '_ga, _fbp, PHPSESSID...',
          ],
          [
            'id' => 'pn_cookies_manager_cookies_' . $cat_key . '_duration',
            'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
            'input' => 'input',
            'type' => 'text',
            'label' => __('Duration', 'pn-cookies-manager'),
            'placeholder' => __('e.g. 2 years, 30 days, session', 'pn-cookies-manager'),
          ],
          [
            'id' => 'pn_cookies_manager_cookies_' . $cat_key . '_description',
            'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
            'input' => 'textarea',
            'label' => __('Description', 'pn-cookies-manager'),
            'placeholder' => __('Describe the purpose of this cookie.', 'pn-cookies-manager'),
          ],
        ],
      ];

      $pn_cookies_manager_options['pn_cookies_manager_cookies_' . $cat_key . '_section_end'] = [
        'id' => 'pn_cookies_manager_cookies_' . $cat_key . '_section_end',
        'section' => 'end',
      ];
    }

    $pn_cookies_manager_options['pn_cookies_manager_cookies_section_end'] = [
      'id' => 'pn_cookies_manager_cookies_section_end',
      'section' => 'end',
    ];

    // Script Blocking section
    $pn_cookies_manager_options['pn_cookies_manager_script_blocking_section_start'] = [
      'id' => 'pn_cookies_manager_script_blocking_section_start',
      'section' => 'start',
      'label' => __('Script Blocking', 'pn-cookies-manager'),
      'description' => __('Configure preventive blocking of scripts and iframes before user consent. Scripts matching these patterns will be blocked until the user grants consent for the corresponding category.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_script_blocking_enabled'] = [
      'id' => 'pn_cookies_manager_script_blocking_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Enable script blocking', 'pn-cookies-manager'),
      'description' => __('Block scripts and iframes from loading before user consent is given.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_block_scripts_analytics'] = [
      'id' => 'pn_cookies_manager_block_scripts_analytics',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('Analytics blocking patterns', 'pn-cookies-manager'),
      'placeholder' => 'google-analytics.com, googletagmanager.com, gtag/js, analytics.js',
      'value' => 'google-analytics.com, googletagmanager.com, gtag/js, analytics.js',
      'description' => __('Comma-separated list of URL patterns to block for the Analytics category.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_block_scripts_advertising'] = [
      'id' => 'pn_cookies_manager_block_scripts_advertising',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('Advertising blocking patterns', 'pn-cookies-manager'),
      'placeholder' => 'facebook.net, fbevents.js, doubleclick.net, googlesyndication.com, adservice.google, connect.facebook.net',
      'value' => 'facebook.net, fbevents.js, doubleclick.net, googlesyndication.com, adservice.google, connect.facebook.net',
      'description' => __('Comma-separated list of URL patterns to block for the Advertising category.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_block_scripts_performance'] = [
      'id' => 'pn_cookies_manager_block_scripts_performance',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('Performance blocking patterns', 'pn-cookies-manager'),
      'placeholder' => 'hotjar.com, clarity.ms, static.hotjar.com',
      'value' => 'hotjar.com, clarity.ms, static.hotjar.com',
      'description' => __('Comma-separated list of URL patterns to block for the Performance category.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_block_scripts_functional'] = [
      'id' => 'pn_cookies_manager_block_scripts_functional',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('Functional blocking patterns', 'pn-cookies-manager'),
      'placeholder' => '',
      'value' => '',
      'description' => __('Comma-separated list of URL patterns to block for the Functional category (empty by default).', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_script_blocking_section_end'] = [
      'id' => 'pn_cookies_manager_script_blocking_section_end',
      'section' => 'end',
    ];

    // Privacy & Compliance section
    $pn_cookies_manager_options['pn_cookies_manager_privacy_section_start'] = [
      'id' => 'pn_cookies_manager_privacy_section_start',
      'section' => 'start',
      'label' => __('Privacy & Compliance', 'pn-cookies-manager'),
      'description' => __('Configure privacy compliance features including GPC support, regional defaults, and consent mode.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_gcm_mode'] = [
      'id' => 'pn_cookies_manager_gcm_mode',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Google Consent Mode type', 'pn-cookies-manager'),
      'description' => __('Advanced: Tags load with denied state and update on consent (recommended). Basic: Tags are completely blocked until consent is given.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'advanced' => __('Advanced (default)', 'pn-cookies-manager'),
        'basic' => __('Basic', 'pn-cookies-manager'),
      ],
      'value' => 'advanced',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_gcm_regional_defaults'] = [
      'id' => 'pn_cookies_manager_gcm_regional_defaults',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Regional consent defaults', 'pn-cookies-manager'),
      'description' => __('How to handle consent defaults based on user region. Strict: all denied everywhere. Mixed: denied in EU/EEA, granted elsewhere. Lenient: all granted everywhere.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'strict' => __('Strict - all denied (default)', 'pn-cookies-manager'),
        'mixed' => __('Mixed - EU denied, rest granted', 'pn-cookies-manager'),
        'lenient' => __('Lenient - all granted', 'pn-cookies-manager'),
      ],
      'value' => 'strict',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_gpc_enabled'] = [
      'id' => 'pn_cookies_manager_gpc_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Global Privacy Control (GPC)', 'pn-cookies-manager'),
      'description' => __('Recognize the GPC browser signal and automatically opt-out of analytics and advertising cookies for users who have it enabled.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_geo_fallback'] = [
      'id' => 'pn_cookies_manager_geo_fallback',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Geolocation fallback', 'pn-cookies-manager'),
      'description' => __('How to handle consent when user region cannot be detected.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'strict' => __('Strict - treat as denied (default)', 'pn-cookies-manager'),
        'lenient' => __('Lenient - treat as granted', 'pn-cookies-manager'),
      ],
      'value' => 'strict',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_trusted_proxy'] = [
      'id' => 'pn_cookies_manager_trusted_proxy',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Trusted proxy for geolocation', 'pn-cookies-manager'),
      'description' => __('Regional consent defaults only trust geolocation headers from the proxy selected here. Leave empty unless this site really sits behind that proxy: otherwise any visitor could spoof the header and change their regional defaults. With no trusted proxy, the geolocation fallback above applies.', 'pn-cookies-manager'),
      'placeholder' => __('None - do not trust proxy headers (default)', 'pn-cookies-manager'),
      'options' => [
        'cloudflare' => __('Cloudflare (CF-IPCountry)', 'pn-cookies-manager'),
        'vercel' => __('Vercel (X-Vercel-IP-Country)', 'pn-cookies-manager'),
        'other' => __('Other / server (X-Country, GeoIP)', 'pn-cookies-manager'),
      ],
      'value' => '',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_privacy_section_end'] = [
      'id' => 'pn_cookies_manager_privacy_section_end',
      'section' => 'end',
    ];

    // Regional privacy (CCPA/CPRA), experimental TCF and cross-subdomain
    // consent. Everything here is off by default.
    $pn_cookies_manager_options['pn_cookies_manager_regional_section_start'] = [
      'id' => 'pn_cookies_manager_regional_section_start',
      'section' => 'start',
      'label' => __('Regional Privacy & Cross-Subdomain', 'pn-cookies-manager'),
      'description' => __('Optional, off by default: CCPA/CPRA "Do Not Sell or Share" opt-out for California/US visitors, experimental (non-certified) IAB TCF v2.2 basics for programmatic advertising, and sharing one consent across your subdomains. Nothing here changes the banner, Google Consent Mode v2 or the consent log until you turn it on.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ccpa_enabled'] = [
      'id' => 'pn_cookies_manager_ccpa_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('CCPA/CPRA opt-out (Do Not Sell or Share)', 'pn-cookies-manager'),
      'description' => __('Enable the "Do Not Sell or Share My Personal Information" opt-out. Place the link with the [pn-cookies-manager-do-not-sell] shortcode (footer or menu) and the opt-out control with [pn-cookies-manager-ccpa-opt-out] on your Do Not Sell page, or use the automatic footer link below. Opting out stores a persistent pncm_ccpa_optout cookie, forces the Advertising category off (including in Google Consent Mode) until the visitor opts back in on that page, and is recorded in the consent log. The GPC browser signal is honored as an opt-out too when GPC is enabled above. Off by default.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ccpa_mode'] = [
      'id' => 'pn_cookies_manager_ccpa_mode',
      'class' => 'pn-cookies-manager-select pn-cookies-manager-width-100-percent',
      'input' => 'select',
      'label' => __('Show the Do Not Sell link to', 'pn-cookies-manager'),
      'description' => __('Everyone: the link is always visible (simplest, and what most sites do). US visitors only: the link appears only when the trusted-proxy geolocation above reports the US; with no trusted proxy the region is unknown and the link stays hidden. State-level detection (e.g. California only) is not available, because the geolocation headers used here carry the country only.', 'pn-cookies-manager'),
      'placeholder' => __('Select option', 'pn-cookies-manager'),
      'options' => [
        'all' => __('Everyone (default)', 'pn-cookies-manager'),
        'us' => __('US visitors only (needs trusted proxy)', 'pn-cookies-manager'),
      ],
      'value' => 'all',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ccpa_page_url'] = [
      'id' => 'pn_cookies_manager_ccpa_page_url',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Do Not Sell page URL', 'pn-cookies-manager'),
      'placeholder' => 'https://example.com/do-not-sell',
      'value' => '',
      'description' => __('Optional. Create a page containing the [pn-cookies-manager-ccpa-opt-out] shortcode and paste its URL here: the Do Not Sell link will point to that page. Leave empty and clicking the link opts the visitor out directly, with no page in between. Only http(s) URLs or paths starting with / are accepted.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ccpa_footer_link'] = [
      'id' => 'pn_cookies_manager_ccpa_footer_link',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Automatic footer link', 'pn-cookies-manager'),
      'description' => __('Add the Do Not Sell link at the end of every page automatically, instead of placing the shortcode yourself. Check your theme footer layout after enabling. Off by default.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_tcf_enabled'] = [
      'id' => 'pn_cookies_manager_tcf_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('IAB TCF v2.2 (experimental, not certified)', 'pn-cookies-manager'),
      'description' => __('EXPERIMENTAL: this plugin is not a registered IAB CMP and this feature is not IAB-certified, so do not present its output as certified TCF consent and do not rely on it where a registered CMP is contractually required. When on, it provides a basic window.__tcfapi stub (ping, getTCData, addEventListener, removeEventListener, getVendorList), generates a simplified TC core string from the banner categories and the vendor list below, stores it in the euconsent-v2 cookie, and pushes it to the dataLayer alongside the existing Google Consent Mode signals. Purpose mapping: 1 = any non-necessary category, 2/3/4/7 = Advertising, 5/9 = Analytics, 6 = Functional, 8 = Analytics or Performance, 10 = Performance or Analytics; legitimate-interest purposes are always off. Off by default.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_tcf_cmp_id'] = [
      'id' => 'pn_cookies_manager_tcf_cmp_id',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'number',
      'label' => __('TCF CMP ID', 'pn-cookies-manager'),
      'value' => '0',
      'min' => '0',
      'max' => '4095',
      'step' => '1',
      'description' => __('Your registered IAB CMP ID, if you have one. 0 (default) means unregistered placeholder: vendors that validate the CMP ID will reject the TC string. Only use an ID that is registered to you.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_tcf_vendors'] = [
      'id' => 'pn_cookies_manager_tcf_vendors',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'textarea',
      'label' => __('TCF vendor list (minimal, local)', 'pn-cookies-manager'),
      'placeholder' => '755:Google Advertising Products:1,2,3,4,7; 284:Example Vendor:1,2,7',
      'value' => '',
      'description' => __('One line, entries separated by semicolons: id:name:purposes. The ID is the IAB Global Vendor List ID (1-4095), the name is optional, and purposes are TCF purpose IDs 1-10. Example: 755:Google Advertising Products:1,2,3,4,7. A vendor receives consent only when every purpose it declares is granted by the banner categories. This is a local list you maintain: nothing is fetched from IAB, vendor purposes are not verified against the Global Vendor List, and at most 200 vendors are kept. Invalid entries are dropped when saving.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_tcf_publisher_cc'] = [
      'id' => 'pn_cookies_manager_tcf_publisher_cc',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('TCF publisher country code', 'pn-cookies-manager'),
      'placeholder' => 'ES',
      'value' => '',
      'description' => __('Two-letter country code of the publisher establishment encoded in the TC string (publisherCC). Leave empty for ES.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_cookie_domain'] = [
      'id' => 'pn_cookies_manager_cookie_domain',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'text',
      'label' => __('Cross-subdomain consent cookie domain', 'pn-cookies-manager'),
      'placeholder' => 'example.com',
      'value' => '',
      'description' => __('Optional. Set your registrable parent domain (e.g. example.com for www.example.com, shop.example.com and blog.example.com) and the consent cookie, the CCPA opt-out cookie and the euconsent-v2 cookie are written for that domain, so one choice is shared by every subdomain. Requirements: the same plugin and the same value must be configured on every subdomain, all subdomains must be under the same registrable domain, and HTTPS is strongly recommended. The value is validated against this site host and rejected (cookies stay host-only) when it is not a parent domain of this site, is a public suffix such as co.uk, or is an IP/localhost. Leave empty for the default host-only cookies. Changing this later does not migrate existing host-only cookies; visitors choose again once.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_regional_section_end'] = [
      'id' => 'pn_cookies_manager_regional_section_end',
      'section' => 'end',
    ];

    // AI integrations section
    $pn_cookies_manager_options['pn_cookies_manager_ai_section_start'] = [
      'id' => 'pn_cookies_manager_ai_section_start',
      'section' => 'start',
      'label' => __('AI integrations', 'pn-cookies-manager'),
      'description' => __('Let AI search engines and user agents discover and safely use this site: WordPress Abilities (pn/consent-status, pn/cookie-scan-report), REST discovery at /wp-json/pn/v1/abilities and /wp-json/pn/v1/openapi.json, and a virtual /llms.txt with a privacy and consent summary. Admin operations require an administrator account (for example via an Application Password); no personal data is exposed to anonymous callers. AI crawlers (GPTBot, ClaudeBot, Google-Extended and similar) are not blocked by default. To opt out of AI crawling, add rules to your robots.txt file, for example: User-agent: GPTBot / Disallow: / (repeat per crawler), or return true from the pn_cookies_manager_ai_block_ai_crawlers filter and this plugin will append those rules to the virtual robots.txt. Nothing is written to robots.txt automatically.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ai_integrations_enabled'] = [
      'id' => 'pn_cookies_manager_ai_integrations_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('AI integrations', 'pn-cookies-manager'),
      'description' => __('Enable the AI layer: abilities, REST discovery and llms.txt. Public read is on by default; turning this off removes this plugin\'s abilities, routes and llms.txt section (other PN plugins keep theirs).', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_ai_section_end'] = [
      'id' => 'pn_cookies_manager_ai_section_end',
      'section' => 'end',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_system_section_start'] = [
      'id' => 'pn_cookies_manager_system_section_start',
      'section' => 'start',
      'label' => __('System', 'pn-cookies-manager'),
      'description' => __('Configure the system settings.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_show_tutorial'] = [
      'id' => 'pn_cookies_manager_show_tutorial',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Show tutorial on settings page load', 'pn-cookies-manager'),
      'description' => __('Show the interactive onboarding tutorial when loading the plugin settings page.', 'pn-cookies-manager'),
      'default' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_show_banner'] = [
      'id' => 'pn_cookies_manager_show_banner',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Show settings banner image', 'pn-cookies-manager'),
      'description' => __('Show the banner image at the top of the settings page.', 'pn-cookies-manager'),
      'default' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_google_consent_mode'] = [
      'id' => 'pn_cookies_manager_google_consent_mode',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Google Consent Mode v2', 'pn-cookies-manager'),
      'description' => __('Enable Google Additional Consent Mode (v2). When active, the plugin will send consent signals (ad_storage, analytics_storage, ad_user_data, ad_personalization) to Google services based on user preferences.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_analytics_enabled'] = [
      'id' => 'pn_cookies_manager_analytics_enabled',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Consent Analytics', 'pn-cookies-manager'),
      'description' => __('Enable consent analytics to track user cookie preferences (accept, reject, custom). When disabled, consent clicks will not be recorded and the Analytics submenu will be hidden.', 'pn-cookies-manager'),
      'value' => 'on',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_options_remove'] = [
      'id' => 'pn_cookies_manager_options_remove',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'checkbox',
      'label' => __('Remove plugin options on deactivation', 'pn-cookies-manager'),
      'description' => __('If you activate this option the plugin will remove all options on deactivation. Please, be careful. This process cannot be undone.', 'pn-cookies-manager'),
    ];

    // Design subsection within System
    $pn_cookies_manager_options['pn_cookies_manager_colors_section_start'] = [
      'id' => 'pn_cookies_manager_colors_section_start',
      'section' => 'start',
      'label' => __('Design', 'pn-cookies-manager'),
      'description' => __('Configure the design of the plugin.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_color_main'] = [
      'id' => 'pn_cookies_manager_color_main',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Main color', 'pn-cookies-manager'),
      'value' => '#803300ff',
      'description' => __('Maps to --pn-cookies-manager-color-main', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_bg_color_main'] = [
      'id' => 'pn_cookies_manager_bg_color_main',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Main background color', 'pn-cookies-manager'),
      'value' => '#803300ff',
      'description' => __('Maps to --pn-cookies-manager-bg-color-main', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_border_color_main'] = [
      'id' => 'pn_cookies_manager_border_color_main',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Main border color', 'pn-cookies-manager'),
      'value' => '#803300ff',
      'description' => __('Maps to --pn-cookies-manager-border-color-main', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_color_main_alt'] = [
      'id' => 'pn_cookies_manager_color_main_alt',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Alternative color', 'pn-cookies-manager'),
      'value' => '#232323',
      'description' => __('Maps to --pn-cookies-manager-color-main-alt', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_bg_color_main_alt'] = [
      'id' => 'pn_cookies_manager_bg_color_main_alt',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Alternative background color', 'pn-cookies-manager'),
      'value' => '#232323',
      'description' => __('Maps to --pn-cookies-manager-bg-color-main-alt', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_border_color_main_alt'] = [
      'id' => 'pn_cookies_manager_border_color_main_alt',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Alternative border color', 'pn-cookies-manager'),
      'value' => '#232323',
      'description' => __('Maps to --pn-cookies-manager-border-color-main-alt', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_color_main_blue'] = [
      'id' => 'pn_cookies_manager_color_main_blue',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Main blue color', 'pn-cookies-manager'),
      'value' => '#6e6eff',
      'description' => __('Maps to --pn-cookies-manager-color-main-blue', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_color_main_grey'] = [
      'id' => 'pn_cookies_manager_color_main_grey',
      'class' => 'pn-cookies-manager-input pn-cookies-manager-width-100-percent',
      'input' => 'input',
      'type' => 'color',
      'label' => __('Main grey color', 'pn-cookies-manager'),
      'value' => '#f5f5f5',
      'description' => __('Maps to --pn-cookies-manager-color-main-grey', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_colors_section_end'] = [
      'id' => 'pn_cookies_manager_colors_section_end',
      'section' => 'end',
    ];

    // User Roles subsection within System
    $pn_cookies_manager_options['pn_cookies_manager_role_section_start'] = [
      'id' => 'pn_cookies_manager_role_section_start',
      'section' => 'start',
      'label' => __('User Roles', 'pn-cookies-manager'),
      'description' => __('Manage user role assignments for this plugin.', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_role_selector_manager'] = [
      'id' => 'pn_cookies_manager_role_selector_manager',
      'input' => 'user_role_selector',
      'label' => __('PN Cookies Manager', 'pn-cookies-manager'),
      'role' => 'pn_cookies_manager_role_manager',
      'role_label' => __('PN Cookies Manager', 'pn-cookies-manager'),
    ];

    $pn_cookies_manager_options['pn_cookies_manager_role_section_end'] = [
      'id' => 'pn_cookies_manager_role_section_end',
      'section' => 'end',
    ];

    // Close System section after User Roles
    $pn_cookies_manager_options['pn_cookies_manager_system_section_end'] = [
      'id' => 'pn_cookies_manager_system_section_end',
      'section' => 'end',
    ];

    $pn_cookies_manager_options['pn_cookies_manager_nonce'] = [
      'id' => 'pn_cookies_manager_nonce',
      'input' => 'input',
      'type' => 'nonce',
    ];
    return $pn_cookies_manager_options;
  }

  /**
   * Administrator menu.
   *
   * @since    1.0.0
   */
  public function pn_cookies_manager_admin_menu()
  {
    // PN suite menu block (keep consecutive in every PN plugin):
    // 80.1 PN Customers Manager, 80.2 MailPN, 80.3 UsersPN,
    // 80.4 PN Tasks Manager, 80.5 PN Cookies Manager, 80.6 PN Learning Manager.
    add_menu_page(
      esc_html__('Cookies Manager', 'pn-cookies-manager'),
      esc_html__('Cookies Manager', 'pn-cookies-manager'),
      'administrator',
      'pn_cookies_manager_options',
      [$this, 'pn_cookies_manager_options'],
      esc_url(PN_COOKIES_MANAGER_URL . 'assets/media/pn-cookies-manager-menu-icon.svg'),
      80.5
    );

    add_submenu_page(
      'pn_cookies_manager_options',
      esc_html__('Settings', 'pn-cookies-manager'),
      esc_html__('Settings', 'pn-cookies-manager'),
      'manage_pn_cookies_manager_options',
      'pn_cookies_manager_options',
      [$this, 'pn_cookies_manager_options'],
    );

    add_submenu_page(
      'pn_cookies_manager_options',
      esc_html__('Cookie Policy Generator', 'pn-cookies-manager'),
      esc_html__('Cookie Policy Generator', 'pn-cookies-manager'),
      'manage_options',
      'pn-cookies-manager-policy-generator',
      ['PN_COOKIES_MANAGER_Cookie_Policy_Generator', 'render_generator_page'],
    );

  }


  /**
   * Render configuration summary blocks at the top of the settings page.
   *
   * @since 1.1.0
   */
  private static function pn_cookies_manager_render_config_blocks()
  {
    // Block 1: Cookie Registry
    $categories = ['necessary', 'functional', 'analytics', 'performance', 'advertising'];
    $total_cookies = 0;
    $active_categories = 0;
    $cat_counts = [];
    foreach ($categories as $cat) {
      $ids = get_option('pn_cookies_manager_cookies_' . $cat . '_id', []);
      if (!is_array($ids)) { $ids = []; }
      $count = count($ids);
      $cat_counts[$cat] = $count;
      $total_cookies += $count;
      if ($count > 0) { $active_categories++; }
    }
    $registry_status = $total_cookies > 0 ? 'active' : 'inactive';

    // Block 2: Script Blocking
    $sb_enabled = get_option('pn_cookies_manager_script_blocking_enabled', '') === 'on';
    $sb_analytics = get_option('pn_cookies_manager_block_scripts_analytics', '');
    $sb_advertising = get_option('pn_cookies_manager_block_scripts_advertising', '');
    $sb_performance = get_option('pn_cookies_manager_block_scripts_performance', '');
    $sb_status = $sb_enabled ? 'active' : 'inactive';

    // Block 3: Privacy & Compliance
    $gcm_mode = get_option('pn_cookies_manager_gcm_mode', '');
    $gcm_on = get_option('pn_cookies_manager_google_consent_mode', '') === 'on';
    $gpc_on = get_option('pn_cookies_manager_gpc_enabled', '') === 'on';
    $regional = get_option('pn_cookies_manager_gcm_regional_defaults', '');
    $geo_fallback = get_option('pn_cookies_manager_geo_fallback', '');
    $analytics_on = get_option('pn_cookies_manager_analytics_enabled', '') === 'on';
    $privacy_status = ($gcm_mode !== '' && $gpc_on) ? 'active' : 'inactive';

    $not_set = '<span class="pncm-config-block-value-muted">' . esc_html__('Not set', 'pn-cookies-manager') . '</span>';
    ?>
    <div class="pncm-config-blocks pn-cookies-manager-mb-30">

      <div class="pncm-config-block pncm-config-block-<?php echo esc_attr($registry_status); ?>">
        <div class="pncm-config-block-header pn-cookies-manager-toggle">
          <h3 class="pncm-config-block-title"><i class="material-icons-outlined">cookie</i> <?php esc_html_e('Cookie Registry', 'pn-cookies-manager'); ?></h3>
          <i class="material-icons-outlined pncm-config-block-arrow">add</i>
        </div>
        <div class="pncm-config-block-body pn-cookies-manager-toggle-content pn-cookies-manager-display-none-soft">
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Total cookies:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo esc_html($total_cookies); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Active categories:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo esc_html($active_categories . '/5'); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Necessary:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo esc_html($cat_counts['necessary']); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Analytics:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo esc_html($cat_counts['analytics']); ?></span>
          </div>
          <?php if ($total_cookies === 0): ?>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-value"><?php esc_html_e('No cookies registered yet. Run Quick Setup below to add the presets, or add cookies manually in the Cookie Registry section.', 'pn-cookies-manager'); ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="pncm-config-block pncm-config-block-<?php echo esc_attr($sb_status); ?>">
        <div class="pncm-config-block-header pn-cookies-manager-toggle">
          <h3 class="pncm-config-block-title"><i class="material-icons-outlined">block</i> <?php esc_html_e('Script Blocking', 'pn-cookies-manager'); ?></h3>
          <i class="material-icons-outlined pncm-config-block-arrow">add</i>
        </div>
        <div class="pncm-config-block-body pn-cookies-manager-toggle-content pn-cookies-manager-display-none-soft">
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Status:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo $sb_enabled ? esc_html__('Enabled', 'pn-cookies-manager') : esc_html__('Disabled', 'pn-cookies-manager'); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Analytics:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo !empty($sb_analytics) ? esc_html__('Configured', 'pn-cookies-manager') : $not_set; ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Advertising:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo !empty($sb_advertising) ? esc_html__('Configured', 'pn-cookies-manager') : $not_set; ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Performance:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo !empty($sb_performance) ? esc_html__('Configured', 'pn-cookies-manager') : $not_set; ?></span>
          </div>
        </div>
      </div>

      <div class="pncm-config-block pncm-config-block-<?php echo esc_attr($privacy_status); ?>">
        <div class="pncm-config-block-header pn-cookies-manager-toggle">
          <h3 class="pncm-config-block-title"><i class="material-icons-outlined">shield</i> <?php esc_html_e('Privacy & Compliance', 'pn-cookies-manager'); ?></h3>
          <i class="material-icons-outlined pncm-config-block-arrow">add</i>
        </div>
        <div class="pncm-config-block-body pn-cookies-manager-toggle-content pn-cookies-manager-display-none-soft">
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('GCM v2:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo $gcm_on ? esc_html(ucfirst($gcm_mode ?: 'advanced')) : esc_html__('Disabled', 'pn-cookies-manager'); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('GPC:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo $gpc_on ? esc_html__('Enabled', 'pn-cookies-manager') : esc_html__('Disabled', 'pn-cookies-manager'); ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Regional defaults:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo !empty($regional) ? esc_html(ucfirst($regional)) : $not_set; ?></span>
          </div>
          <div class="pncm-config-block-item">
            <span class="pncm-config-block-label"><?php esc_html_e('Consent Analytics:', 'pn-cookies-manager'); ?></span>
            <span class="pncm-config-block-value"><?php echo $analytics_on ? esc_html__('Enabled', 'pn-cookies-manager') : esc_html__('Disabled', 'pn-cookies-manager'); ?></span>
          </div>
        </div>
      </div>

    </div>
    <?php
  }

  /**
   * Render the auto-configure card if plugin has not been auto-configured yet.
   *
   * @since 1.1.0
   */
  private static function pn_cookies_manager_render_auto_configure_card()
  {
    if (get_option('pn_cookies_manager_auto_configured', false)) {
      return;
    }
    ?>
    <div class="pncm-auto-configure" id="pncm-auto-configure-card">
      <div class="pncm-auto-configure-icon">
        <span class="material-icons-outlined">auto_fix_high</span>
      </div>
      <div class="pncm-auto-configure-info">
        <div class="pncm-auto-configure-title"><?php esc_html_e('Quick Setup', 'pn-cookies-manager'); ?></div>
        <div class="pncm-auto-configure-desc"><?php esc_html_e('One click applies the recommended GDPR defaults and saves them: cookie presets in the registry, script blocking before consent, Google Consent Mode v2 (advanced), strict regional defaults, GPC and consent analytics. You can review and change every setting afterwards.', 'pn-cookies-manager'); ?></div>
        <div class="pncm-auto-configure-desc pncm-auto-configure-links">
          <a href="<?php echo esc_url('https://padresenlanube.com/plugins/pn-cookies-manager/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'pn-cookies-manager'); ?></a>
          <span aria-hidden="true">·</span>
          <a href="<?php echo esc_url('https://wordpress.org/support/plugin/pn-cookies-manager/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Support', 'pn-cookies-manager'); ?></a>
        </div>
        <div id="pncm-auto-configure-notice" class="pncm-auto-configure-notice" role="status" aria-live="polite" hidden></div>
      </div>
      <div class="pncm-auto-configure-action">
        <button type="button" id="pncm-auto-configure-btn" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-btn-transparent">
          <?php esc_html_e('Auto-configure', 'pn-cookies-manager'); ?>
        </button>
      </div>
    </div>
    <?php
  }

  /**
   * Render the "Suite Pro" section at the bottom of the settings screen.
   *
   * Upsell only, on this plugin's own settings screen: no locked or
   * time/quota-limited features, no Pro code, no tracking, and this
   * plugin never downloads, installs or updates Pro (WordPress.org
   * guidelines 5, 8 and 11). When the separate PN Suite Pro add-on is
   * active it defines PN_SUITE_PRO_VERSION / PN_SUITE_PRO_ACTIVE or the
   * PN_Suite_Pro class, and this section just reports "Pro active".
   *
   * @since 1.0.64
   */
  private function pn_cookies_manager_render_suite_pro_section()
  {
    if (!current_user_can('manage_options')) {
      return;
    }
    $pn_cookies_manager_suite_pro_active = (defined('PN_SUITE_PRO_VERSION') && PN_SUITE_PRO_VERSION)
      || (defined('PN_SUITE_PRO_ACTIVE') && PN_SUITE_PRO_ACTIVE)
      || class_exists('PN_Suite_Pro', false);
    ?>
    <section class="pn-cookies-manager-suite-pro" style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px 24px;margin:0 0 30px;">
      <h2 style="margin:0 0 8px;"><?php esc_html_e('Suite Pro', 'pn-cookies-manager'); ?></h2>
      <?php if ($pn_cookies_manager_suite_pro_active): ?>
        <p><strong><?php esc_html_e('Pro active', 'pn-cookies-manager'); ?></strong></p>
        <p><?php esc_html_e('PN Suite Pro is active on this site, so there is nothing to upgrade here.', 'pn-cookies-manager'); ?></p>
      <?php else: ?>
        <p><?php esc_html_e('PN Suite Pro is a separate add-on for the whole PN suite, sold and installed outside WordPress.org. For PN Cookies Manager it adds:', 'pn-cookies-manager'); ?></p>
        <ul style="list-style:disc;padding-left:20px;">
          <li><?php esc_html_e('White-label cookie banner with your agency logo and colours (stored free settings untouched)', 'pn-cookies-manager'); ?></li>
          <li><?php esc_html_e('Agency reports with cookie-consent aggregates and proof-record totals, branded and printable (Print to PDF)', 'pn-cookies-manager'); ?></li>
          <li><?php esc_html_e('Conditional CRM automations and generic OIDC single sign-on across the suite', 'pn-cookies-manager'); ?></li>
          <li><?php esc_html_e('One licence for the whole suite (1, 5 or unlimited sites), plus priority support', 'pn-cookies-manager'); ?></li>
        </ul>
        <p><a class="button button-secondary" href="<?php echo esc_url('https://padresenlanube.com/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('See PN Suite Pro at padresenlanube.com', 'pn-cookies-manager'); ?></a></p>
        <p><em><?php esc_html_e('Pricing placeholder: plans and pricing will be published at padresenlanube.com.', 'pn-cookies-manager'); ?></em></p>
      <?php endif; ?>
      <p><?php esc_html_e('PN Cookies Manager free stays complete: every current feature keeps working without Pro, with nothing locked, time-limited or quota-limited.', 'pn-cookies-manager'); ?></p>
    </section>
    <?php
  }

  public function pn_cookies_manager_options()
  {
    ?>
    <div
      class="pn-cookies-manager-options pn-cookies-manager-max-width-1000 pn-cookies-manager-margin-auto pn-cookies-manager-mt-50 pn-cookies-manager-mb-50">
      <?php if (get_option('pn_cookies_manager_show_banner', 'on') === 'on'): ?>
      <div class="pn-cookies-manager-banner-wrapper">
        <img src="<?php echo esc_url(PN_COOKIES_MANAGER_URL . 'assets/media/banner-1544x500.png'); ?>"
          alt="<?php esc_attr_e('Plugin main Banner', 'pn-cookies-manager'); ?>"
          title="<?php esc_attr_e('Plugin main Banner', 'pn-cookies-manager'); ?>"
          class="pn-cookies-manager-width-100-percent pn-cookies-manager-border-radius-20 pn-cookies-manager-mb-30">
        <button type="button" id="pn-cookies-manager-banner-hide-btn" class="pn-cookies-manager-banner-hide-btn pn-cookies-manager-tooltip" title="<?php esc_attr_e('Hide image', 'pn-cookies-manager'); ?>" aria-label="<?php esc_attr_e('Hide image', 'pn-cookies-manager'); ?>">
          <i class="material-icons-outlined">close</i>
        </button>
      </div>
      <?php endif; ?>
      <h1 class="pn-cookies-manager-mb-30"><?php esc_html_e('Cookies Manager Settings', 'pn-cookies-manager'); ?></h1>
      <p class="pncm-settings-help-links">
        <a href="<?php echo esc_url('https://padresenlanube.com/plugins/pn-cookies-manager/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'pn-cookies-manager'); ?></a>
        <span aria-hidden="true">·</span>
        <a href="<?php echo esc_url('https://wordpress.org/support/plugin/pn-cookies-manager/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Support', 'pn-cookies-manager'); ?></a>
        <span aria-hidden="true">·</span>
        <a href="<?php echo esc_url(admin_url('admin.php?page=pn-cookies-manager-policy-generator')); ?>"><?php esc_html_e('Cookie Policy Generator', 'pn-cookies-manager'); ?></a>
      </p>
      <?php
      // One-time confirmation left by Auto-configure, so the result is still
      // visible after the settings page reloads with the applied values.
      $pncm_auto_notice = get_transient('pn_cookies_manager_auto_configure_notice_' . get_current_user_id());
      if ($pncm_auto_notice) {
        delete_transient('pn_cookies_manager_auto_configure_notice_' . get_current_user_id());
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($pncm_auto_notice) . '</p></div>';
      }
      ?>
      <?php self::pn_cookies_manager_render_config_blocks(); ?>
      <?php self::pn_cookies_manager_render_auto_configure_card(); ?>
      <div class="pn-cookies-manager-options-fields pn-cookies-manager-mb-30 pn-cookies-manager-settings-pb-80">
        <form action="" method="post" id="pn-cookies-manager-form-setting"
          class="pn-cookies-manager-form pn-cookies-manager-p-30">
          <?php
          $options = self::pn_cookies_manager_get_options();

          foreach ($options as $pn_cookies_manager_option) {
            // Render the banner preview button
            if (isset($pn_cookies_manager_option['input']) && $pn_cookies_manager_option['input'] === 'banner_preview_button') {
              self::pn_cookies_manager_render_banner_preview_button();
              continue;
            }
            // Render preset buttons before html_multi fields that have a presets_category
            if (isset($pn_cookies_manager_option['input']) && $pn_cookies_manager_option['input'] === 'html_multi' && !empty($pn_cookies_manager_option['presets_category'])) {
              self::pn_cookies_manager_render_preset_buttons($pn_cookies_manager_option['presets_category']);
            }
            // Use custom format if specified, otherwise default to 'half'
            $format = isset($pn_cookies_manager_option['format']) ? $pn_cookies_manager_option['format'] : 'half';
            PN_COOKIES_MANAGER_Forms::pn_cookies_manager_input_wrapper_builder($pn_cookies_manager_option, 'option', 0, 0, $format);
          }
          ?>
          <input type="submit" name="pn_cookies_manager_submit" id="pn_cookies_manager_submit"
            class="pn-cookies-manager-settings-hidden-submit" data-pn-cookies-manager-type="option"
            value="<?php esc_attr_e('Save options', 'pn-cookies-manager'); ?>">
        </form>
      </div>
      <?php $this->pn_cookies_manager_render_suite_pro_section(); ?>
    </div>


    <?php
    /* ── Recommended companion plugins ─────────────────────────── */
    if (!function_exists('get_plugins')) {
      require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $pn_family = [
      'pn-customers-manager' => [
        'name' => 'PN Customers Manager',
        'desc' => __('CRM, funnels, contact messages, WhatsApp & Instagram AI.', 'pn-cookies-manager'),
        'file' => 'pn-customers-manager/pn-customers-manager.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 800 720"><path d="m 360,-240 v -80 H 680 V -604 Q 680,-721 598.5,-802.5 517,-884 400,-884 283,-884 201.5,-802.5 120,-721 120,-604 v 244 H 80 Q 47,-360 23.5,-383.5 0,-407 0,-440 v -80 Q 0,-541 10.5,-559.5 21,-578 40,-589 l 3,-53 q 8,-68 39.5,-126 31.5,-58 79,-101 47.5,-43 109,-67 61.5,-24 129.5,-24 68,0 129,24 61,24 109,66.5 48,42.5 79,100.5 31,58 40,126 l 3,52 q 19,9 29.5,27 10.5,18 10.5,38 v 92 q 0,20 -10.5,38 -10.5,18 -29.5,27 v 49 q 0,33 -23.5,56.5 Q 713,-240 680,-240 Z m -80,-280 q -17,0 -28.5,-11.5 Q 240,-543 240,-560 q 0,-17 11.5,-28.5 11.5,-11.5 28.5,-11.5 17,0 28.5,11.5 11.5,11.5 11.5,28.5 0,17 -11.5,28.5 Q 297,-520 280,-520 Z m 240,0 q -17,0 -28.5,-11.5 Q 480,-543 480,-560 q 0,-17 11.5,-28.5 11.5,-11.5 28.5,-11.5 17,0 28.5,11.5 11.5,11.5 11.5,28.5 0,17 -11.5,28.5 Q 537,-520 520,-520 Z m -359,-62 q -7,-106 64,-182 71,-76 177,-76 89,0 156.5,56.5 Q 626,-727 640,-639 549,-640 472.5,-688 396,-736 355,-818 339,-738 287.5,-675.5 236,-613 161,-582 Z" fill="#0000aa"/></svg>',
        'settings' => 'admin.php?page=pn_customers_manager_options',
      ],
      'mailpn' => [
        'name' => 'MailPN',
        'desc' => __('Email campaigns, automations, SMTP and newsletter management.', 'pn-cookies-manager'),
        'file' => 'mailpn/mailpn.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 840 720"><path d="m558-240-170-170 56-56 114 114 226-226 56 56zM400-680 720-880H80zm0 80-320-200v400h206l80 80H80Q47-320 23.5-343.5 0-367 0-400V-880Q0-913 23.5-936.5 47-960 80-960h640q33 0 56.5 23.5 23.5 23.5 23.5 56.5v174l-80 80v-174zm0 0zm0-80zm0 80z" fill="#ffcc00"/></svg>',
        'settings' => 'admin.php?page=mailpn_options',
      ],
      'userspn' => [
        'name' => 'UsersPN',
        'desc' => __('User profiles, directories, role management and analytics.', 'pn-cookies-manager'),
        'file' => 'userspn/userspn.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z" fill="#00aa44"/></svg>',
        'settings' => 'admin.php?page=userspn_options',
      ],
      'pn-tasks-manager' => [
        'name' => 'PN Tasks Manager',
        'desc' => __('Task boards, assignments, deadlines and team collaboration.', 'pn-cookies-manager'),
        'file' => 'pn-tasks-manager/pn-tasks-manager.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="m438-240 226-226-58-58-169 169-84-84-57 57 142 142ZM240-80q-33 0-56.5-23.5T160-160v-640q0-33 23.5-56.5T240-880h320l240 240v480q0 33-23.5 56.5T720-80H240Zm280-520v-200H240v640h480v-440H520ZM240-800v200-200 640-640Z" fill="#552200"/></svg>',
        'settings' => 'admin.php?page=pn_tasks_manager_options',
      ],
      'pn-cookies-manager' => [
        'name' => 'PN Cookies Manager',
        'desc' => __('GDPR/CCPA cookie consent banner, cookie scanner and consent logs.', 'pn-cookies-manager'),
        'file' => 'pn-cookies-manager/pn-cookies-manager.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 960"><circle cx="480" cy="480" r="360" fill="#b45309"/><circle cx="350" cy="370" r="55" fill="#fff7ed"/><circle cx="590" cy="330" r="45" fill="#fff7ed"/><circle cx="520" cy="570" r="60" fill="#fff7ed"/><circle cx="330" cy="610" r="40" fill="#fff7ed"/></svg>',
        'settings' => 'admin.php?page=pn_cookies_manager_options',
      ],
      'pn-learning-manager' => [
        'name' => 'PN Learning Manager',
        'desc' => __('Online courses, lessons, quizzes and verifiable certificates (LMS).', 'pn-cookies-manager'),
        'file' => 'pn-learning-manager/pn-learning-manager.php',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 960"><path d="M480 240C380 150 240 130 120 160v560c120-30 260-10 360 80 100-90 240-110 360-80V160c-120-30-260-10-360 80z" fill="#0e7490"/><path d="M480 240v560" stroke="#ecfeff" stroke-width="36"/></svg>',
        'settings' => 'admin.php?page=pn-learning-manager-options',
      ],
    ];
    $pn_recommended = ['mailpn', 'userspn', 'pn-learning-manager'];
    // Allowlist for the hardcoded companion-plugin SVG icons below.
    $pncm_svg_kses = [
      'svg' => ['xmlns' => [], 'viewBox' => []],
      'path' => ['d' => [], 'fill' => []],
      'circle' => ['cx' => [], 'cy' => [], 'r' => [], 'fill' => []],
    ];
    $installed = get_plugins();
    $rp_badge_count = 0;
    foreach ($pn_recommended as $rp_slug) {
      if (isset($pn_family[$rp_slug]) && !isset($installed[$pn_family[$rp_slug]['file']])) {
        $rp_badge_count++;
      }
    }
    ?>

    <!-- Sticky settings footer bar -->
    <div id="pn-cookies-manager-settings-footer" class="pn-cookies-manager-settings-footer">
      <div class="pn-cookies-manager-settings-footer-inner">
        <div class="pn-cookies-manager-settings-footer-left">
          <span class="pn-cookies-manager-settings-footer-plugin-name">PN Cookies Manager</span>
          <span
            class="pn-cookies-manager-settings-footer-version">v<?php echo esc_html(PN_COOKIES_MANAGER_VERSION); ?></span>
        </div>
        <div class="pn-cookies-manager-settings-footer-right">
          <button type="button" id="pn-cookies-manager-settings-recommended"
            class="pn-cookies-manager-settings-footer-icon-btn pn-cookies-manager-rp-btn pn-cookies-manager-tooltip"
            title="<?php esc_attr_e('Recommended plugins', 'pn-cookies-manager'); ?>"
            aria-label="<?php esc_attr_e('Recommended plugins', 'pn-cookies-manager'); ?>">
            <span class="material-icons-outlined" aria-hidden="true">add</span>
            <span class="pn-cookies-manager-rp-btn-label"><?php esc_html_e('Recommended plugins', 'pn-cookies-manager'); ?></span>
            <?php if ($rp_badge_count > 0): ?>
              <span class="pn-cookies-manager-rp-badge"><?php echo (int) $rp_badge_count; ?></span>
            <?php endif; ?>
          </button>
          <input type="file" id="pn-cookies-manager-settings-import-file" class="pn-cookies-manager-settings-hidden-input"
            accept=".json">
          <button type="button" id="pn-cookies-manager-settings-import"
            class="pn-cookies-manager-settings-footer-icon-btn pn-cookies-manager-tooltip"
            title="<?php esc_attr_e('Import settings', 'pn-cookies-manager'); ?>">
            <span class="material-icons-outlined">file_upload</span>
          </button>
          <button type="button" id="pn-cookies-manager-settings-export"
            class="pn-cookies-manager-settings-footer-icon-btn pn-cookies-manager-tooltip"
            title="<?php esc_attr_e('Export settings', 'pn-cookies-manager'); ?>">
            <span class="material-icons-outlined">file_download</span>
          </button>
          <button type="button" id="pn-cookies-manager-settings-save"
            class="pn-cookies-manager-btn pn-cookies-manager-btn-mini">
            <?php esc_html_e('Save options', 'pn-cookies-manager'); ?>
          </button>
        </div>
      </div>
    </div>

    <!-- Recommended plugins popup -->
    <div class="pn-cookies-manager-popup-overlay pn-cookies-manager-display-none-soft" style="z-index:1000000;"></div>
    <div id="pn-cookies-manager-recommended-plugins"
      class="pn-cookies-manager-popup pn-cookies-manager-popup-size-medium pn-cookies-manager-display-none-soft"
      style="z-index:1000001;">
      <div class="pn-cookies-manager-popup-content" style="padding:30px;">
        <h3 style="margin:0 0 8px;"><?php esc_html_e('Recommended Plugins', 'pn-cookies-manager'); ?></h3>
        <p style="color:#787c82;margin:0 0 20px;">
          <?php esc_html_e('Enhance your workflow with these companion plugins.', 'pn-cookies-manager'); ?>
        </p>
        <div class="pn-cookies-manager-rp-list">
          <?php foreach ($pn_family as $slug => $plugin):
            $is_installed = isset($installed[$plugin['file']]);
            $is_active = $is_installed && is_plugin_active($plugin['file']);
            $is_recommended = in_array($slug, $pn_recommended, true);
            ?>
            <div class="pn-cookies-manager-rp-card">
              <div class="pn-cookies-manager-rp-icon"><?php echo wp_kses($plugin['icon'], $pncm_svg_kses); ?></div>
              <div class="pn-cookies-manager-rp-info">
                <div class="pn-cookies-manager-rp-name">
                  <?php echo esc_html($plugin['name']); ?>
                  <?php if ($is_recommended): ?>
                    <span
                      class="pn-cookies-manager-rp-recommended"><?php esc_html_e('Recommended', 'pn-cookies-manager'); ?></span>
                  <?php endif; ?>
                </div>
                <div class="pn-cookies-manager-rp-desc"><?php echo esc_html($plugin['desc']); ?></div>
              </div>
              <div class="pn-cookies-manager-rp-action">
                <?php if ($is_active): ?>
                  <span class="pn-cookies-manager-rp-active-badge"><?php esc_html_e('Active', 'pn-cookies-manager'); ?></span>
                <?php elseif ($is_installed): ?>
                  <button type="button"
                    class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-btn-transparent pn-cookies-manager-rp-activate"
                    data-slug="<?php echo esc_attr($slug); ?>">
                    <?php esc_html_e('Activate', 'pn-cookies-manager'); ?>
                  </button>
                <?php else: ?>
                  <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-rp-install"
                    data-slug="<?php echo esc_attr($slug); ?>">
                    <?php esc_html_e('Install', 'pn-cookies-manager'); ?>
                  </button>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php
    /* ── Settings pages map (for post-activate redirect) ── */
    $settings_pages = [];
    foreach ($pn_family as $s => $p) {
      $settings_pages[$s] = admin_url($p['settings']);
    }

    wp_enqueue_style('pn-cookies-manager-popups', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-popups.css', [], PN_COOKIES_MANAGER_VERSION);
    wp_enqueue_script('pn-cookies-manager-popups', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-popups.js', ['jquery'], PN_COOKIES_MANAGER_VERSION, true);

    wp_enqueue_style('pn-cookies-manager-tooltip', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-tooltip.css', [], PN_COOKIES_MANAGER_VERSION);
    wp_enqueue_script('pn-cookies-manager-tooltip', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-tooltip.js', ['jquery'], PN_COOKIES_MANAGER_VERSION, true);

    wp_enqueue_script(
      'pn-cookies-manager-settings-footer',
      PN_COOKIES_MANAGER_URL . 'assets/js/admin/pn-cookies-manager-settings-footer.js',
      [],
      PN_COOKIES_MANAGER_VERSION,
      true
    );

    wp_localize_script('pn-cookies-manager-settings-footer', 'pncmSettingsFooter', [
      'ajaxUrl' => admin_url('admin-ajax.php'),
      'nonce' => wp_create_nonce('pn-cookies-manager-nonce'),
      'settingsPages' => $settings_pages,
      'i18n' => [
        'confirmHideBanner' => __('Are you sure you want to hide the banner image? You can re-enable it in System settings.', 'pn-cookies-manager'),
        'confirmImport' => __('This will overwrite your current settings. Continue?', 'pn-cookies-manager'),
        'importSuccess' => __('Settings imported successfully. Reloading...', 'pn-cookies-manager'),
        'importError' => __('Error importing settings.', 'pn-cookies-manager'),
        'invalidFile' => __('Invalid JSON file.', 'pn-cookies-manager'),
        'exportError' => __('Error exporting settings.', 'pn-cookies-manager'),
        'installing' => __('Installing...', 'pn-cookies-manager'),
        'activating' => __('Activating...', 'pn-cookies-manager'),
        'installError' => __('Error installing plugin.', 'pn-cookies-manager'),
        'activateError' => __('Error activating plugin.', 'pn-cookies-manager'),
        'active' => __('Active', 'pn-cookies-manager'),
        'activate' => __('Activate', 'pn-cookies-manager'),
        'confirmAutoConfigure' => __('Apply recommended defaults? This will populate cookie presets and enable privacy features.', 'pn-cookies-manager'),
        'configuring' => __('Configuring…', 'pn-cookies-manager'),
        'autoConfigure' => __('Auto-configure', 'pn-cookies-manager'),
        'configured' => __('Configured', 'pn-cookies-manager'),
        'autoConfigureError' => __('Auto-configure failed. No settings were changed; please try again.', 'pn-cookies-manager'),
        'autoConfigureReloading' => __('Reloading to show the applied settings…', 'pn-cookies-manager'),
      ],
    ]);
    ?>

    <?php
    // Render tutorial if not completed
    PN_COOKIES_MANAGER_Tutorial::render();
  ?>
  <?php
  }

  public function pn_cookies_manager_activated_plugin($plugin)
  {
    if ($plugin == 'pn-cookies-manager/pn-cookies-manager.php') {
      if (get_option('pn_cookies_manager_pages_cookie') && get_option('pn_cookies_manager_url_main')) {
        if (!get_transient('pn_cookies_manager_just_activated') && !defined('DOING_AJAX')) {
          set_transient('pn_cookies_manager_just_activated', true, 30);
        }
      }
    }
  }

  public function pn_cookies_manager_check_activation()
  {
    // Only run in admin and not during AJAX requests
    if (!is_admin() || defined('DOING_AJAX')) {
      return;
    }

    // Handle multi-preset cookie addition
    if (isset($_GET['pncm_add_presets'], $_GET['pncm_preset_nonce'], $_GET['pncm_preset_indices'])) {
      $category = sanitize_text_field(wp_unslash($_GET['pncm_add_presets']));
      $nonce = sanitize_text_field(wp_unslash($_GET['pncm_preset_nonce']));
      $indices_raw = sanitize_text_field(wp_unslash($_GET['pncm_preset_indices']));

      if (wp_verify_nonce($nonce, 'pncm_add_presets_' . $category)) {
        $presets = self::pn_cookies_manager_get_presets();

        if (isset($presets[$category])) {
          $indices = array_map('absint', explode(',', $indices_raw));

          $ids = get_option('pn_cookies_manager_cookies_' . $category . '_id', []);
          $durations = get_option('pn_cookies_manager_cookies_' . $category . '_duration', []);
          $descriptions = get_option('pn_cookies_manager_cookies_' . $category . '_description', []);

          if (!is_array($ids))
            $ids = [];
          if (!is_array($durations))
            $durations = [];
          if (!is_array($descriptions))
            $descriptions = [];

          $existing_ids = array_map('trim', $ids);

          foreach ($indices as $preset_index) {
            if (isset($presets[$category][$preset_index])) {
              $preset = $presets[$category][$preset_index];
              if (!in_array($preset['id'], $existing_ids, true)) {
                $ids[] = $preset['id'];
                $durations[] = $preset['duration'];
                $descriptions[] = $preset['description'];
                $existing_ids[] = $preset['id'];
              }
            }
          }

          update_option('pn_cookies_manager_cookies_' . $category . '_id', $ids);
          update_option('pn_cookies_manager_cookies_' . $category . '_duration', $durations);
          update_option('pn_cookies_manager_cookies_' . $category . '_description', $descriptions);
        }

        wp_safe_redirect(admin_url('admin.php?page=pn_cookies_manager_options'));
        exit;
      }
    }

    // Handle "Add all" presets for a category
    if (isset($_GET['pncm_add_all_presets'], $_GET['pncm_preset_nonce'])) {
      $category = sanitize_text_field(wp_unslash($_GET['pncm_add_all_presets']));
      $nonce = sanitize_text_field(wp_unslash($_GET['pncm_preset_nonce']));

      if (wp_verify_nonce($nonce, 'pncm_add_all_presets_' . $category)) {
        $presets = self::pn_cookies_manager_get_presets();

        if (isset($presets[$category])) {
          $ids = get_option('pn_cookies_manager_cookies_' . $category . '_id', []);
          $durations = get_option('pn_cookies_manager_cookies_' . $category . '_duration', []);
          $descriptions = get_option('pn_cookies_manager_cookies_' . $category . '_description', []);

          if (!is_array($ids))
            $ids = [];
          if (!is_array($durations))
            $durations = [];
          if (!is_array($descriptions))
            $descriptions = [];

          $existing_ids = array_map('trim', $ids);

          foreach ($presets[$category] as $preset) {
            if (!in_array($preset['id'], $existing_ids, true)) {
              $ids[] = $preset['id'];
              $durations[] = $preset['duration'];
              $descriptions[] = $preset['description'];
              $existing_ids[] = $preset['id'];
            }
          }

          update_option('pn_cookies_manager_cookies_' . $category . '_id', $ids);
          update_option('pn_cookies_manager_cookies_' . $category . '_duration', $durations);
          update_option('pn_cookies_manager_cookies_' . $category . '_description', $descriptions);
        }

        wp_safe_redirect(admin_url('admin.php?page=pn_cookies_manager_options'));
        exit;
      }
    }

    // Check if we're already in the redirection process
    if (get_option('pn_cookies_manager_redirecting')) {
      delete_option('pn_cookies_manager_redirecting');
      return;
    }

    if (get_transient('pn_cookies_manager_just_activated')) {
      $target_url = admin_url('admin.php?page=pn_cookies_manager_options');

      if ($target_url) {
        // Mark that we're in the redirection process
        update_option('pn_cookies_manager_redirecting', true);

        // Remove the transient
        delete_transient('pn_cookies_manager_just_activated');

        // Redirect and exit
        wp_safe_redirect(esc_url($target_url));
        exit;
      }
    }
  }

  /**
   * Adds the Settings link to the plugin list
   */
  public function pn_cookies_manager_plugin_action_links($links)
  {
    $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=pn_cookies_manager_options')) . '">' . esc_html__('Settings', 'pn-cookies-manager') . '</a>';
    $links[] = $settings_link;

    return $links;
  }

  /**
   * Migration notice for the trusted-proxy change (1.0.56).
   *
   * Before 1.0.56 geolocation headers were trusted unconditionally. If a
   * proxy header is present but no trusted proxy is configured, tell the
   * admin on plugin screens instead of silently ignoring the header, so
   * sites genuinely behind Cloudflare/Vercel can opt in explicitly.
   *
   * @since 1.0.56
   */
  public function pn_cookies_manager_trusted_proxy_notice()
  {
    if (!current_user_can('manage_options')) {
      return;
    }

    if (!empty(get_option('pn_cookies_manager_trusted_proxy', ''))) {
      return;
    }

    // Only nag on this plugin's own screens.
    $page = isset($_GET['page']) ? sanitize_text_field(wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if (strpos($page, 'pn_cookies_manager') === false && strpos($page, 'pn-cookies-manager') === false) {
      return;
    }

    $detected = '';
    if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
      $detected = 'Cloudflare';
    } elseif (!empty($_SERVER['HTTP_X_VERCEL_IP_COUNTRY'])) {
      $detected = 'Vercel';
    }
    if ('' === $detected) {
      return;
    }

    echo '<div class="notice notice-warning"><p>';
    printf(
      wp_kses(
        /* translators: 1: detected proxy name, 2: settings page URL */
        __('PN Cookies Manager: this site looks like it is behind %1$s, but no trusted proxy is configured, so geolocation headers are ignored and regional consent defaults use the geolocation fallback. If the site really is behind %1$s, enable it under Privacy &amp; Compliance &gt; Trusted proxy for geolocation in the <a href="%2$s">plugin settings</a>.', 'pn-cookies-manager'),
        array( 'a' => array( 'href' => array() ) )
      ),
      esc_html($detected),
      esc_url(admin_url('admin.php?page=pn_cookies_manager_options'))
    );
    echo '</p></div>';
  }
}
