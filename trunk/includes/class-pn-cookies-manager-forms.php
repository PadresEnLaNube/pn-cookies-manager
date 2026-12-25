<?php
/**
 * Fired from activate() function.
 *
 * This class defines all post types necessary to run during the plugin's life cycle.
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

class PN_COOKIES_MANAGER_Forms {
  // -- Lazy settings sections (AJAX on first open) -------------------------
  // Opt-in mode used only by settings pages: when enabled, the wrapper
  // renders each top-level collapsible section as header + official loader
  // and skips its fields; the fields are rendered later, per section, by
  // pn_cookies_manager_render_settings_section() in reply to the
  // 'pn_cookies_manager_settings_section_load' AJAX action. Default off, so every other
  // form (frontend, popups) renders exactly as before.
  public static $pn_cookies_manager_deferred_sections = false;
  public static $pn_cookies_manager_deferred_depth = 0;
  public static $pn_cookies_manager_deferred_top = 0;
  public static $pn_cookies_manager_deferred_current = '';
  public static $pn_cookies_manager_deferred_autoload = false;

  public static function pn_cookies_manager_set_deferred_sections($on) {
    self::$pn_cookies_manager_deferred_sections = (bool) $on;
    self::$pn_cookies_manager_deferred_depth = 0;
    self::$pn_cookies_manager_deferred_top = 0;
    self::$pn_cookies_manager_deferred_current = '';
    self::$pn_cookies_manager_deferred_autoload = false;
  }

  /**
   * Render only the fields of one top-level settings section (the slice
   * between its 'start' marker and its matching 'end', nested sections
   * included), with the normal wrapper machinery and saved values.
   */
  public static function pn_cookies_manager_render_settings_section($options, $section_id) {
    $previous = self::$pn_cookies_manager_deferred_sections;
    self::$pn_cookies_manager_deferred_sections = false;
    $html = '';
    $depth = 0;
    $inside = false;
    $top = 0;
    $found = false;
    foreach ((array) $options as $option) {
      if (!is_array($option)) {
        continue;
      }
      $marker = isset($option['section']) ? $option['section'] : '';
      if (!$inside) {
        if ($marker === 'start') {
          if ($depth === 0) {
            $top++;
            $effective_id = isset($option['id']) && $option['id'] !== '' ? $option['id'] : 'pn_cookies_manager_auto_section_' . $top;
            if ($effective_id === $section_id) {
              $inside = true;
              $found = true;
              $depth = 1;
              continue;
            }
          }
          $depth++;
        } elseif ($marker === 'end' && $depth > 0) {
          $depth--;
        }
        continue;
      }
      if ($marker === 'start') {
        $depth++;
      } elseif ($marker === 'end') {
        $depth--;
        if ($depth === 0) {
          break;
        }
      }
      ob_start();
      $returned = self::pn_cookies_manager_input_wrapper_builder($option, 'option', 0, 0, 'half');
      $captured = ob_get_clean();
      $html .= $captured;
      if (is_string($returned)) {
        $html .= $returned;
      }
    }
    self::$pn_cookies_manager_deferred_sections = $previous;
    return $found ? $html : null;
  }

  /**
   * Plaform forms.
   *
   * @since    1.0.0
   */

  /**
   * Get the current value of a field based on its type and storage
   * 
   * @param string $field_id The field ID
   * @param string $pn_cookies_manager_type The type of field (user, post, option)
   * @param int $pn_cookies_manager_id The ID of the user/post/option
   * @param int $pn_cookies_manager_meta_array Whether the field is part of a meta array
   * @param int $pn_cookies_manager_array_index The index in the meta array
   * @param array $pn_cookies_manager_input The input array containing field configuration
   * @return mixed The current value of the field
   */
  private static function pn_cookies_manager_get_field_value($field_id, $pn_cookies_manager_type, $pn_cookies_manager_id = 0, $pn_cookies_manager_meta_array = 0, $pn_cookies_manager_array_index = 0, $pn_cookies_manager_input = []) {
    $current_value = '';

    if ($pn_cookies_manager_meta_array) {
      switch ($pn_cookies_manager_type) {
        case 'user':
          $meta = get_user_meta($pn_cookies_manager_id, $field_id, true);
          if (is_array($meta) && isset($meta[$pn_cookies_manager_array_index])) {
            $current_value = $meta[$pn_cookies_manager_array_index];
          }
          break;
        case 'post':
          $meta = get_post_meta($pn_cookies_manager_id, $field_id, true);
          if (is_array($meta) && isset($meta[$pn_cookies_manager_array_index])) {
            $current_value = $meta[$pn_cookies_manager_array_index];
          }
          break;
        case 'option':
          $option = get_option($field_id);
          if (is_array($option) && isset($option[$pn_cookies_manager_array_index])) {
            $current_value = $option[$pn_cookies_manager_array_index];
          }
          break;
      }
    } else {
      switch ($pn_cookies_manager_type) {
        case 'user':
          $current_value = get_user_meta($pn_cookies_manager_id, $field_id, true);
          break;
        case 'post':
          $current_value = get_post_meta($pn_cookies_manager_id, $field_id, true);
          break;
        case 'option':
          $current_value = get_option($field_id);
          break;
      }
    }

    // If no value is found and there's a default value in the input config, use it
    // BUT NOT for checkboxes in multiple fields, as empty string and 'off' are valid states (unchecked)
    if ($current_value === false && !empty($pn_cookies_manager_input['value'])) {
      // For checkboxes in multiple fields, don't override empty values or 'off' with default
      if (!($pn_cookies_manager_meta_array && isset($pn_cookies_manager_input['type']) && $pn_cookies_manager_input['type'] === 'checkbox')) {
        $current_value = $pn_cookies_manager_input['value'];
      }
    }
    
    // Fields that opt in via 'default_when_empty' are pre-filled with that
    // value while nothing (or an empty string) is stored, e.g. the
    // scheduled-scan alert email defaults to the site admin email.
    if (($current_value === false || $current_value === '') && !empty($pn_cookies_manager_input['default_when_empty'])) {
      $current_value = $pn_cookies_manager_input['default_when_empty'];
    }

    // For checkboxes in multiple fields, normalize 'off' to empty string for display
    if ($pn_cookies_manager_meta_array && isset($pn_cookies_manager_input['type']) && $pn_cookies_manager_input['type'] === 'checkbox' && $current_value === 'off') {
      $current_value = '';
    }

    // A field read without a row index must never hand back a whole
    // stored array: there is no single value to display, and passing
    // the array on to esc_attr()/esc_html()/esc_textarea() raises
    // "Array to string conversion" warnings whose printed text can
    // later be re-saved as the field value (this is what corrupted
    // the cookie registry options in 1.0.89 and earlier). Fields
    // that legitimately hold several values declare 'multiple'.
    if (!$pn_cookies_manager_meta_array && is_array($current_value) && empty($pn_cookies_manager_input['multiple'])) {
      $current_value = '';
    }

    return $current_value;
  }

  private static function pn_cookies_manager_upload_icon_for($pn_cookies_manager_attachment_id) {
    $pn_cookies_manager_mime = (string) get_post_mime_type($pn_cookies_manager_attachment_id);
    if (strpos($pn_cookies_manager_mime, 'video/') === 0) {
      return 'movie';
    }
    if (strpos($pn_cookies_manager_mime, 'audio/') === 0) {
      return 'audiotrack';
    }
    if (strpos($pn_cookies_manager_mime, 'image/') === 0) {
      return 'image';
    }
    if ($pn_cookies_manager_mime === 'application/pdf') {
      return 'picture_as_pdf';
    }
    return 'insert_drive_file';
  }

  private static function pn_cookies_manager_upload_item_html($pn_cookies_manager_attachment_id, $pn_cookies_manager_type) {
    $pn_cookies_manager_attachment_id = (int) $pn_cookies_manager_attachment_id;
    if (!$pn_cookies_manager_attachment_id) {
      return '';
    }
    $pn_cookies_manager_name = get_the_title($pn_cookies_manager_attachment_id);
    $pn_cookies_manager_file = get_attached_file($pn_cookies_manager_attachment_id);
    if ($pn_cookies_manager_name === '' && $pn_cookies_manager_file) {
      $pn_cookies_manager_name = basename($pn_cookies_manager_file);
    }
    if ($pn_cookies_manager_name === '') {
      $pn_cookies_manager_name = basename((string) wp_get_attachment_url($pn_cookies_manager_attachment_id));
    }
    $pn_cookies_manager_size = '';
    if ($pn_cookies_manager_file && file_exists($pn_cookies_manager_file)) {
      $pn_cookies_manager_size = size_format(filesize($pn_cookies_manager_file));
    }
    /* translators: %s: File name. */
    $pn_cookies_manager_remove_label = sprintf(__('Remove %s', 'pn-cookies-manager'), $pn_cookies_manager_name);
    ob_start();
    ?>
      <div class="pn-cookies-manager-upload-item" data-pn-cookies-manager-upload-id="<?php echo esc_attr($pn_cookies_manager_attachment_id); ?>">
        <span class="pn-cookies-manager-upload-item-icon">
          <?php if ($pn_cookies_manager_type === 'image'): ?>
            <?php echo wp_get_attachment_image($pn_cookies_manager_attachment_id, 'thumbnail', false, ['class' => 'pn-cookies-manager-upload-item-thumb', 'alt' => '']); ?>
          <?php else: ?>
            <i class="material-icons-outlined" aria-hidden="true"><?php echo esc_html(self::pn_cookies_manager_upload_icon_for($pn_cookies_manager_attachment_id)); ?></i>
          <?php endif ?>
        </span>
        <span class="pn-cookies-manager-upload-item-meta">
          <span class="pn-cookies-manager-upload-item-name"><?php echo esc_html($pn_cookies_manager_name); ?></span>
          <?php if ($pn_cookies_manager_size !== ''): ?>
            <span class="pn-cookies-manager-upload-item-size"><?php echo esc_html($pn_cookies_manager_size); ?></span>
          <?php endif ?>
        </span>
        <button type="button" class="pn-cookies-manager-upload-remove pn-cookies-manager-tooltip" data-pn-cookies-manager-upload-remove title="<?php echo esc_attr($pn_cookies_manager_remove_label); ?>" aria-label="<?php echo esc_attr($pn_cookies_manager_remove_label); ?>"><i class="material-icons-outlined" aria-hidden="true">close</i></button>
      </div>
    <?php
    return ob_get_clean();
  }

  private static function pn_cookies_manager_upload_field($pn_cookies_manager_input, $pn_cookies_manager_value, $pn_cookies_manager_type, $pn_cookies_manager_parent_block, $disabled = 0) {
    $pn_cookies_manager_blocks = ['image' => 'images', 'video' => 'videos', 'audio' => 'audios', 'file' => 'files'];
    $pn_cookies_manager_block = $pn_cookies_manager_blocks[$pn_cookies_manager_type];
    $pn_cookies_manager_multiple = !empty($pn_cookies_manager_input['multiple']);
    $pn_cookies_manager_labels = [
      'image' => [__('Upload an image', 'pn-cookies-manager'), __('Upload images', 'pn-cookies-manager'), __('Edit image', 'pn-cookies-manager'), __('Edit images', 'pn-cookies-manager'), 'image'],
      'video' => [__('Upload a video', 'pn-cookies-manager'), __('Upload videos', 'pn-cookies-manager'), __('Edit video', 'pn-cookies-manager'), __('Edit videos', 'pn-cookies-manager'), 'movie'],
      'audio' => [__('Upload an audio file', 'pn-cookies-manager'), __('Upload audio files', 'pn-cookies-manager'), __('Edit audio', 'pn-cookies-manager'), __('Edit audios', 'pn-cookies-manager'), 'audiotrack'],
      'file' => [__('Upload a file', 'pn-cookies-manager'), __('Upload files', 'pn-cookies-manager'), __('Edit file', 'pn-cookies-manager'), __('Edit files', 'pn-cookies-manager'), 'upload_file'],
    ];
    list($pn_cookies_manager_add_label, $pn_cookies_manager_add_label_multiple, $pn_cookies_manager_edit_label, $pn_cookies_manager_edit_label_multiple, $pn_cookies_manager_zone_icon) = $pn_cookies_manager_labels[$pn_cookies_manager_type];
    $pn_cookies_manager_add_text = $pn_cookies_manager_multiple ? $pn_cookies_manager_add_label_multiple : $pn_cookies_manager_add_label;
    $pn_cookies_manager_edit_text = $pn_cookies_manager_multiple ? $pn_cookies_manager_edit_label_multiple : $pn_cookies_manager_edit_label;
    $pn_cookies_manager_has_value = !empty($pn_cookies_manager_value);
    ?>
      <div class="pn-cookies-manager-field pn-cookies-manager-<?php echo esc_attr($pn_cookies_manager_block); ?>-block pn-cookies-manager-upload<?php echo $disabled ? ' pn-cookies-manager-upload-disabled' : ''; ?>" data-pn-cookies-manager-upload-type="<?php echo esc_attr($pn_cookies_manager_type); ?>" data-pn-cookies-manager-upload-multiple="<?php echo $pn_cookies_manager_multiple ? 'true' : 'false'; ?>" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?><?php echo $pn_cookies_manager_type === 'image' ? ' data-pn-cookies-manager-multiple="' . ($pn_cookies_manager_multiple ? 'true' : 'false') . '"' : ''; ?>>
        <div class="pn-cookies-manager-upload-list pn-cookies-manager-<?php echo esc_attr($pn_cookies_manager_block); ?>">
          <?php if ($pn_cookies_manager_has_value): ?>
            <?php foreach (explode(',', $pn_cookies_manager_value) as $pn_cookies_manager_attachment_id): ?>
              <?php echo self::pn_cookies_manager_upload_item_html($pn_cookies_manager_attachment_id, $pn_cookies_manager_type); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Item markup is built internally by the upload item renderer from escaped values. ?>
            <?php endforeach ?>
          <?php endif ?>
        </div>
        <div class="pn-cookies-manager-upload-zone pn-cookies-manager-<?php echo esc_attr($pn_cookies_manager_type); ?>-btn" role="button" tabindex="0" aria-label="<?php echo esc_attr($pn_cookies_manager_has_value ? $pn_cookies_manager_edit_text : $pn_cookies_manager_add_text); ?>" data-pn-cookies-manager-upload-add="<?php echo esc_attr($pn_cookies_manager_add_text); ?>" data-pn-cookies-manager-upload-edit="<?php echo esc_attr($pn_cookies_manager_edit_text); ?>">
          <i class="material-icons-outlined pn-cookies-manager-upload-zone-icon" aria-hidden="true"><?php echo esc_html($pn_cookies_manager_zone_icon); ?></i>
          <span class="pn-cookies-manager-upload-zone-label"><?php echo esc_html($pn_cookies_manager_has_value ? $pn_cookies_manager_edit_text : $pn_cookies_manager_add_text); ?></span>
          <span class="pn-cookies-manager-upload-zone-hint"><?php echo esc_html($pn_cookies_manager_multiple ? __('Click to choose or drag and drop the files here', 'pn-cookies-manager') : __('Click to choose or drag and drop the file here', 'pn-cookies-manager')); ?></span>
        </div>
        <?php if (class_exists('PN_COOKIES_MANAGER_Data')) { PN_COOKIES_MANAGER_Data::pn_cookies_manager_loader(); } ?>
        <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="pn-cookies-manager-display-none pn-cookies-manager-<?php echo esc_attr($pn_cookies_manager_type); ?>-input pn-cookies-manager-upload-value" type="text" value="<?php echo esc_attr($pn_cookies_manager_value); ?>"/>
      </div>
    <?php
  }

  public static function pn_cookies_manager_input_builder($pn_cookies_manager_input, $pn_cookies_manager_type, $pn_cookies_manager_id = 0, $disabled = 0, $pn_cookies_manager_meta_array = 0, $pn_cookies_manager_array_index = 0) {
    // Get the current value using the new function
    $pn_cookies_manager_value = self::pn_cookies_manager_get_field_value($pn_cookies_manager_input['id'], $pn_cookies_manager_type, $pn_cookies_manager_id, $pn_cookies_manager_meta_array, $pn_cookies_manager_array_index, $pn_cookies_manager_input);

    // Defense in depth: a scalar input must never receive an array or
    // object value (see pn_cookies_manager_get_field_value()); feeding
    // one to the esc_* calls below would raise "Array to string
    // conversion" warnings. Only fields declaring 'multiple' may keep
    // an array value (multiple selects).
    if (!is_scalar($pn_cookies_manager_value) && !(is_array($pn_cookies_manager_value) && !empty($pn_cookies_manager_input['multiple']))) {
      $pn_cookies_manager_value = '';
    }

    $pn_cookies_manager_parent_block = (!empty($pn_cookies_manager_input['parent']) ? 'data-pn-cookies-manager-parent="' . $pn_cookies_manager_input['parent'] . '"' : '') . ' ' . (!empty($pn_cookies_manager_input['parent_option']) ? 'data-pn-cookies-manager-parent-option="' . $pn_cookies_manager_input['parent_option'] . '"' : '');

    switch ($pn_cookies_manager_input['input']) {
      case 'input':        
        switch ($pn_cookies_manager_input['type']) {
          case 'file':
            if (!empty($pn_cookies_manager_input['upload'])) {
              $pn_cookies_manager_upload_accept = !empty($pn_cookies_manager_input['accept']) ? $pn_cookies_manager_input['accept'] : '';
              $pn_cookies_manager_upload_icon = 'cloud_upload';
              $pn_cookies_manager_upload_label = __('Upload a file', 'pn-cookies-manager');
              if (strpos($pn_cookies_manager_upload_accept, 'video') !== false) {
                $pn_cookies_manager_upload_icon = 'movie';
                $pn_cookies_manager_upload_label = __('Upload a video', 'pn-cookies-manager');
              } elseif (strpos($pn_cookies_manager_upload_accept, 'audio') !== false) {
                $pn_cookies_manager_upload_icon = 'audiotrack';
                $pn_cookies_manager_upload_label = __('Upload an audio file', 'pn-cookies-manager');
              } elseif (strpos($pn_cookies_manager_upload_accept, 'image') !== false) {
                $pn_cookies_manager_upload_icon = 'image';
                $pn_cookies_manager_upload_label = __('Upload an image', 'pn-cookies-manager');
              }
              $pn_cookies_manager_upload_is_disabled = ((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled);
              ?>
                <div class="pn-cookies-manager-upload pn-cookies-manager-upload-raw<?php echo $pn_cookies_manager_upload_is_disabled ? ' pn-cookies-manager-upload-disabled' : ''; ?>" data-pn-cookies-manager-upload-type="raw">
                  <div class="pn-cookies-manager-upload-list pn-cookies-manager-upload-raw-list"></div>
                  <div class="pn-cookies-manager-upload-zone pn-cookies-manager-upload-raw-zone" role="button" tabindex="0" aria-label="<?php echo esc_attr($pn_cookies_manager_upload_label); ?>" data-pn-cookies-manager-upload-add="<?php echo esc_attr($pn_cookies_manager_upload_label); ?>" data-pn-cookies-manager-upload-edit="<?php esc_attr_e('Replace file', 'pn-cookies-manager'); ?>">
                    <i class="material-icons-outlined pn-cookies-manager-upload-zone-icon" aria-hidden="true"><?php echo esc_html($pn_cookies_manager_upload_icon); ?></i>
                    <span class="pn-cookies-manager-upload-zone-label"><?php echo esc_html($pn_cookies_manager_upload_label); ?></span>
                    <span class="pn-cookies-manager-upload-zone-hint"><?php esc_html_e('Click to choose or drag and drop the file here', 'pn-cookies-manager'); ?><?php echo $pn_cookies_manager_upload_accept !== '' ? ' (' . esc_html($pn_cookies_manager_upload_accept) . ')' : ''; ?></span>
                  </div>
                  <?php if (class_exists('PN_COOKIES_MANAGER_Data')) { PN_COOKIES_MANAGER_Data::pn_cookies_manager_loader(); } ?>
                  <input <?php echo !empty($pn_cookies_manager_input['label']) ? 'aria-label="' . esc_attr(wp_strip_all_tags($pn_cookies_manager_input['label'])) . '"' : ''; ?>
                    id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>"
                    name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>"
                    class="pn-cookies-manager-field pn-cookies-manager-upload-native <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>"
                    type="file"
                    <?php echo (!empty($pn_cookies_manager_input['accept']) ? 'accept="' . esc_attr($pn_cookies_manager_input['accept']) . '"' : ''); ?>
                    <?php echo ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : ''); ?>
                    <?php echo ($pn_cookies_manager_upload_is_disabled ? 'disabled' : ''); ?>
                  />
                </div>
              <?php
            } else {
              ?>
                <?php if (empty($pn_cookies_manager_value)): ?>
                  <p class="pn-cookies-manager-m-10"><?php esc_html_e('No file found', 'pn-cookies-manager'); ?></p>
                <?php else: ?>
                  <p class="pn-cookies-manager-m-10">
                    <a href="<?php echo esc_url(get_post_meta($pn_cookies_manager_id, $pn_cookies_manager_input['id'], true)['url']); ?>" target="_blank"><?php echo esc_html(basename(get_post_meta($pn_cookies_manager_id, $pn_cookies_manager_input['id'], true)['url'])); ?></a>
                  </p>
                <?php endif ?>
              <?php
            }
            break;
          case 'checkbox':
            ?>
              <label class="pn-cookies-manager-switch">
                <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" class="<?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?> pn-cookies-manager-checkbox pn-cookies-manager-checkbox-switch pn-cookies-manager-field" type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>" <?php checked( $pn_cookies_manager_value, 'on' ); ?> <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?> <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 'multiple' : '') ); ?> <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
                <span class="pn-cookies-manager-slider pn-cookies-manager-round"></span>
              </label>
            <?php
            break;
          case 'radio':
            ?>
              <div class="pn-cookies-manager-input-radio-wrapper">
                <?php if (!empty($pn_cookies_manager_input['radio_options'])): ?>
                  <?php foreach ($pn_cookies_manager_input['radio_options'] as $radio_option): ?>
                    <div class="pn-cookies-manager-input-radio-item">
                      <label for="<?php echo esc_attr($radio_option['id']); ?>">
                        <?php echo wp_kses_post(wp_specialchars_decode($radio_option['label'])); ?>
                        
                        <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>"
                          id="<?php echo esc_attr($radio_option['id']); ?>"
                          name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>"
                          value="<?php echo esc_attr($radio_option['value']); ?>"
                          <?php checked( $pn_cookies_manager_value, $radio_option['value'] ); ?>
                          <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == 'true') ? 'required' : '') ); ?>>

                        <div class="pn-cookies-manager-radio-control"></div>
                      </label>
                    </div>
                  <?php endforeach ?>
                <?php endif ?>
              </div>
            <?php
            break;
          case 'range':
            ?>
              <div class="pn-cookies-manager-input-range-wrapper">
                <div class="pn-cookies-manager-width-100-percent">
                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_min'])): ?>
                    <p class="pn-cookies-manager-input-range-label-min"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_min']); ?></p>
                  <?php endif ?>

                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_max'])): ?>
                    <p class="pn-cookies-manager-input-range-label-max"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_max']); ?></p>
                  <?php endif ?>
                </div>

                <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" class="pn-cookies-manager-input-range <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?> <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> <?php echo (isset($pn_cookies_manager_input['pn_cookies_manager_max']) ? 'max=' . esc_attr($pn_cookies_manager_input['pn_cookies_manager_max']) : ''); ?> <?php echo (isset($pn_cookies_manager_input['pn_cookies_manager_min']) ? 'min=' . esc_attr($pn_cookies_manager_input['pn_cookies_manager_min']) : ''); ?> <?php echo (((array_key_exists('step', $pn_cookies_manager_input) && $pn_cookies_manager_input['step'] != '')) ? 'step="' . esc_attr($pn_cookies_manager_input['step']) . '"' : ''); ?> <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 'multiple' : '') ); ?> value="<?php echo (!empty($pn_cookies_manager_input['button_text']) ? esc_attr($pn_cookies_manager_input['button_text']) : esc_attr($pn_cookies_manager_value)); ?>"/>
                <h3 class="pn-cookies-manager-input-range-output"></h3>
              </div>
            <?php
            break;
          case 'range_dual':
            // Get min and max values
            $min_value = !empty($pn_cookies_manager_input['pn_cookies_manager_dual_min_value']) ? $pn_cookies_manager_input['pn_cookies_manager_dual_min_value'] : (!empty($pn_cookies_manager_input['pn_cookies_manager_min']) ? $pn_cookies_manager_input['pn_cookies_manager_min'] : 0);
            $max_value = !empty($pn_cookies_manager_input['pn_cookies_manager_dual_max_value']) ? $pn_cookies_manager_input['pn_cookies_manager_dual_max_value'] : (!empty($pn_cookies_manager_input['pn_cookies_manager_max']) ? $pn_cookies_manager_input['pn_cookies_manager_max'] : 20);
            
            // Get stored values or use defaults
            $stored_min = get_option($pn_cookies_manager_input['pn_cookies_manager_dual_min_id'], $min_value);
            $stored_max = get_option($pn_cookies_manager_input['pn_cookies_manager_dual_max_id'], $max_value);
            
            // Ensure min <= max
            if ($stored_min > $stored_max) {
              $stored_min = $stored_max;
            }
            ?>
              <div class="pn-cookies-manager-input-range-dual-wrapper" data-min-id="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_min_id']); ?>" data-max-id="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_max_id']); ?>">
                <div class="pn-cookies-manager-width-100-percent">
                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_min'])): ?>
                    <p class="pn-cookies-manager-input-range-label-min"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_min']); ?></p>
                  <?php endif ?>

                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_max'])): ?>
                    <p class="pn-cookies-manager-input-range-label-max"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_max']); ?></p>
                  <?php endif ?>
                </div>

                <div class="pn-cookies-manager-range-dual-container">
                  <div class="pn-cookies-manager-range-dual-track">
                    <div class="pn-cookies-manager-range-dual-progress" style="left: <?php echo esc_attr((($stored_min - $min_value) / ($max_value - $min_value)) * 100); ?>%; width: <?php echo esc_attr((($stored_max - $stored_min) / ($max_value - $min_value)) * 100); ?>%;"></div>
                    <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="range" 
                      class="pn-cookies-manager-input-range-dual pn-cookies-manager-input-range-dual-min" 
                      min="<?php echo esc_attr($min_value); ?>" 
                      max="<?php echo esc_attr($max_value); ?>" 
                      step="<?php echo esc_attr(!empty($pn_cookies_manager_input['step']) ? $pn_cookies_manager_input['step'] : '1'); ?>" 
                      value="<?php echo esc_attr($stored_min); ?>"
                      data-range="min"
                      <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                    <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="range" 
                      class="pn-cookies-manager-input-range-dual pn-cookies-manager-input-range-dual-max" 
                      min="<?php echo esc_attr($min_value); ?>" 
                      max="<?php echo esc_attr($max_value); ?>" 
                      step="<?php echo esc_attr(!empty($pn_cookies_manager_input['step']) ? $pn_cookies_manager_input['step'] : '1'); ?>" 
                      value="<?php echo esc_attr($stored_max); ?>"
                      data-range="max"
                      <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                  </div>
                  <div class="pn-cookies-manager-range-dual-outputs">
                    <span class="pn-cookies-manager-range-dual-output-min"><?php echo esc_html($stored_min); ?></span>
                    <span class="pn-cookies-manager-range-dual-separator">-</span>
                    <span class="pn-cookies-manager-range-dual-output-max"><?php echo esc_html($stored_max); ?></span>
                  </div>
                  <!-- Hidden inputs to store values -->
                  <input type="hidden" 
                    id="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_min_id']); ?>" 
                    name="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_min_id']); ?>" 
                    value="<?php echo esc_attr($stored_min); ?>" 
                    class="pn-cookies-manager-range-dual-hidden-min">
                  <input type="hidden" 
                    id="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_max_id']); ?>" 
                    name="<?php echo esc_attr($pn_cookies_manager_input['pn_cookies_manager_dual_max_id']); ?>" 
                    value="<?php echo esc_attr($stored_max); ?>" 
                    class="pn-cookies-manager-range-dual-hidden-max">
                </div>
              </div>
            <?php
            break;
          case 'stars':
            $pn_cookies_manager_stars = !empty($pn_cookies_manager_input['stars_number']) ? $pn_cookies_manager_input['stars_number'] : 5;
            ?>
              <div class="pn-cookies-manager-input-stars-wrapper">
                <div class="pn-cookies-manager-width-100-percent">
                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_min'])): ?>
                    <p class="pn-cookies-manager-input-stars-label-min"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_min']); ?></p>
                  <?php endif ?>

                  <?php if (!empty($pn_cookies_manager_input['pn_cookies_manager_label_max'])): ?>
                    <p class="pn-cookies-manager-input-stars-label-max"><?php echo esc_html($pn_cookies_manager_input['pn_cookies_manager_label_max']); ?></p>
                  <?php endif ?>
                </div>

                <div class="pn-cookies-manager-input-stars pn-cookies-manager-text-align-center pn-cookies-manager-pt-20">
                  <?php foreach (range(1, $pn_cookies_manager_stars) as $index => $star): ?>
                    <i class="material-icons-outlined pn-cookies-manager-input-star">
                      <?php echo esc_html( ($index < intval($pn_cookies_manager_value)) ? 'star' : 'star_border' ); ?>
                    </i>
                  <?php endforeach ?>
                </div>

                <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="number" <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?> <?php echo esc_attr( ((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') ? 'disabled' : '') ); ?> id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" class="pn-cookies-manager-input-hidden-stars <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" min="1" max="<?php echo esc_attr($pn_cookies_manager_stars) ?>" value="<?php echo esc_attr($pn_cookies_manager_value); ?>">
              </div>
            <?php
            break;
          case 'submit':
            ?>
              <div class="pn-cookies-manager-text-align-right">
                <input type="submit" value="<?php echo esc_attr($pn_cookies_manager_input['value']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="pn-cookies-manager-btn" data-pn-cookies-manager-type="<?php echo esc_attr($pn_cookies_manager_type); ?>" data-pn-cookies-manager-subtype="<?php echo ((array_key_exists('subtype', $pn_cookies_manager_input)) ? esc_attr($pn_cookies_manager_input['subtype']) : ''); ?>" data-pn-cookies-manager-user-id="<?php echo esc_attr($pn_cookies_manager_id); ?>" data-pn-cookies-manager-post-id="<?php echo !empty(get_the_ID()) ? esc_attr(get_the_ID()) : ''; ?>"/><?php PN_COOKIES_MANAGER_Data::pn_cookies_manager_loader(); ?>
              </div>
            <?php
            break;
          case 'hidden':
            ?>
              <input type="hidden" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" value="<?php echo esc_attr($pn_cookies_manager_value); ?>" <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] == 'true' ? 'multiple' : '') ); ?>>
            <?php
            break;
          case 'nonce':
            ?>
              <input type="hidden" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" value="<?php echo esc_attr(wp_create_nonce('pn-cookies-manager-nonce')); ?>">
            <?php
            break;
          case 'password':
            ?>
              <div class="pn-cookies-manager-password-checker">
                <div class="pn-cookies-manager-password-input pn-cookies-manager-position-relative">
                  <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] == 'true') ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] == 'true') ? '[]' : ''); ?>" <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] == 'true' ? 'multiple' : '') ); ?> class="pn-cookies-manager-field pn-cookies-manager-password-strength <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>" <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == 'true') ? 'required' : '') ); ?> <?php echo esc_attr( ((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') ? 'disabled' : '') ); ?> value="<?php echo (!empty($pn_cookies_manager_input['button_text']) ? esc_attr($pn_cookies_manager_input['button_text']) : esc_attr($pn_cookies_manager_value)); ?>" placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : ''); ?>" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>/>

                  <a href="#" class="pn-cookies-manager-show-pass pn-cookies-manager-cursor-pointer pn-cookies-manager-display-none-soft">
                    <i class="material-icons-outlined pn-cookies-manager-font-size-20">visibility</i>
                  </a>
                </div>

                <div id="pn-cookies-manager-popover-pass" class="pn-cookies-manager-display-none-soft">
                  <div class="pn-cookies-manager-progress-bar-wrapper">
                    <div class="pn-cookies-manager-password-strength-bar"></div>
                  </div>

                  <h3 class="pn-cookies-manager-mt-20"><?php esc_html_e('Password strength checker', 'pn-cookies-manager'); ?> <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-close-icon pn-cookies-manager-mt-30">close</i></h3>
                  <ul class="pn-cookies-manager-list-style-none">
                    <li class="low-upper-case">
                      <i class="material-icons-outlined pn-cookies-manager-font-size-20 pn-cookies-manager-vertical-align-middle">radio_button_unchecked</i>
                      <span><?php esc_html_e('Lowercase & Uppercase', 'pn-cookies-manager'); ?></span>
                    </li>
                    <li class="one-number">
                      <i class="material-icons-outlined pn-cookies-manager-font-size-20 pn-cookies-manager-vertical-align-middle">radio_button_unchecked</i>
                      <span><?php esc_html_e('Number (0-9)', 'pn-cookies-manager'); ?></span>
                    </li>
                    <li class="one-special-char">
                      <i class="material-icons-outlined pn-cookies-manager-font-size-20 pn-cookies-manager-vertical-align-middle">radio_button_unchecked</i>
                      <span><?php esc_html_e('Special Character (!@#$%^&*)', 'pn-cookies-manager'); ?></span>
                    </li>
                    <li class="eight-character">
                      <i class="material-icons-outlined pn-cookies-manager-font-size-20 pn-cookies-manager-vertical-align-middle">radio_button_unchecked</i>
                      <span><?php esc_html_e('Atleast 8 Character', 'pn-cookies-manager'); ?></span>
                    </li>
                  </ul>
                </div>
              </div>
            <?php
            break;
          case 'color':
            ?>
              <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 'multiple' : '') ); ?> class="pn-cookies-manager-field <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>" <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?> <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> value="<?php echo (!empty($pn_cookies_manager_value) ? esc_attr($pn_cookies_manager_value) : '#000000'); ?>" placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : ''); ?>" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>/>
            <?php
            break;
          default:
            ?>
              <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" 
                <?php /* ID and name attributes */ ?>
                id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" 
                name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>"
                
                <?php /* Type and styling */ ?>
                class="pn-cookies-manager-field <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" 
                type="<?php echo esc_attr($pn_cookies_manager_input['type']); ?>"
                
                <?php /* State attributes */ ?>
                <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?>
                <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>
                <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 'multiple' : '') ); ?>
                
                <?php /* Validation and limits */ ?>
                <?php echo (((array_key_exists('step', $pn_cookies_manager_input) && $pn_cookies_manager_input['step'] != '')) ? 'step="' . esc_attr($pn_cookies_manager_input['step']) . '"' : ''); ?>
                <?php echo (isset($pn_cookies_manager_input['max']) ? 'max="' . esc_attr($pn_cookies_manager_input['max']) . '"' : ''); ?>
                <?php echo (isset($pn_cookies_manager_input['min']) ? 'min="' . esc_attr($pn_cookies_manager_input['min']) . '"' : ''); ?>
                <?php echo (isset($pn_cookies_manager_input['maxlength']) ? 'maxlength="' . esc_attr($pn_cookies_manager_input['maxlength']) . '"' : ''); ?>
                <?php echo (isset($pn_cookies_manager_input['pattern']) ? 'pattern="' . esc_attr($pn_cookies_manager_input['pattern']) . '"' : ''); ?>
                <?php echo (isset($pn_cookies_manager_input['accept']) ? 'accept="' . esc_attr($pn_cookies_manager_input['accept']) . '"' : ''); ?>

                <?php /* Content attributes */ ?>
                <?php if ($pn_cookies_manager_input['type'] !== 'file'): ?>
                value="<?php echo (!empty($pn_cookies_manager_input['button_text']) ? esc_attr($pn_cookies_manager_input['button_text']) : esc_attr($pn_cookies_manager_value)); ?>"
                <?php endif; ?>
                placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : ''); ?>"
                
                <?php /* Custom data attributes */ ?>
                <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>
              />
            <?php
            break;
        }
        break;
      case 'select':
        if (!empty($pn_cookies_manager_input['options']) && is_array($pn_cookies_manager_input['options'])) {
          ?>
          <select aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" 
            id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" 
            name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" 
            class="pn-cookies-manager-field <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>"
            <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? 'multiple' : '' ); ?>
            <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?>
            <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>
            <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>
          >
            <?php if (array_key_exists('placeholder', $pn_cookies_manager_input) && !empty($pn_cookies_manager_input['placeholder'])): ?>
              <option value=""><?php echo esc_html($pn_cookies_manager_input['placeholder']); ?></option>
            <?php endif; ?>
            
            <?php 
            $selected_values = array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 
              (is_array($pn_cookies_manager_value) ? $pn_cookies_manager_value : array()) : 
              array($pn_cookies_manager_value);
            
            foreach ($pn_cookies_manager_input['options'] as $value => $label): 
              $is_selected = in_array($value, $selected_values);
            ?>
              <option 
                value="<?php echo esc_attr($value); ?>"
                <?php selected( $is_selected ); ?>
              >
                <?php echo esc_html($label); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php
        }
        break;
      case 'textarea':
        ?>
          <textarea aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']) . ((array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) ? '[]' : ''); ?>" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?> class="pn-cookies-manager-field <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?> <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> <?php echo esc_attr( (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple'] ? 'multiple' : '') ); ?> placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : ''); ?>"><?php echo esc_textarea($pn_cookies_manager_value); ?></textarea>
        <?php
        break;
      case 'button':
        ?>
          <div class="pn-cookies-manager-text-align-left">
            <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="button" value="<?php echo esc_attr($pn_cookies_manager_input['value']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="<?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : 'pn-cookies-manager-btn'; ?>" <?php echo (array_key_exists('onclick', $pn_cookies_manager_input) ? 'onclick="' . esc_attr($pn_cookies_manager_input['onclick']) . '"' : ''); ?> <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>/>
          </div>
        <?php
        break;
      case 'image':
        self::pn_cookies_manager_upload_field($pn_cookies_manager_input, $pn_cookies_manager_value, 'image', $pn_cookies_manager_parent_block, $disabled);
        break;
      case 'video':
        self::pn_cookies_manager_upload_field($pn_cookies_manager_input, $pn_cookies_manager_value, 'video', $pn_cookies_manager_parent_block, $disabled);
        break;
      case 'audio':
        self::pn_cookies_manager_upload_field($pn_cookies_manager_input, $pn_cookies_manager_value, 'audio', $pn_cookies_manager_parent_block, $disabled);
        break;
      case 'file':
        self::pn_cookies_manager_upload_field($pn_cookies_manager_input, $pn_cookies_manager_value, 'file', $pn_cookies_manager_parent_block, $disabled);
        break;
      case 'editor':
        ?>
          <div class="pn-cookies-manager-field" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
            <textarea aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="pn-cookies-manager-input pn-cookies-manager-width-100-percent pn-cookies-manager-wysiwyg"><?php echo esc_textarea( (empty($pn_cookies_manager_value)) ? (array_key_exists('placeholder', $pn_cookies_manager_input) ? $pn_cookies_manager_input['placeholder'] : '') : $pn_cookies_manager_value ); ?></textarea>
          </div>
        <?php
        break;
      case 'html':
        ?>
          <div class="pn-cookies-manager-field" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
            <?php echo !empty($pn_cookies_manager_input['html_content']) ? wp_kses(do_shortcode($pn_cookies_manager_input['html_content']), PN_COOKIES_MANAGER_KSES) : ''; ?>
          </div>
        <?php
        break;
      case 'html_multi':
        switch ($pn_cookies_manager_type) {
          case 'user':
            $user_meta = get_user_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true);
            $html_multi_fields_length = (!empty($user_meta) && is_array($user_meta)) ? count($user_meta) : 0;
            break;
          case 'post':
            $post_meta = get_post_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true);
            $html_multi_fields_length = (!empty($post_meta) && is_array($post_meta)) ? count($post_meta) : 0;
            break;
          case 'option':
            $option_value = get_option($pn_cookies_manager_input['html_multi_fields'][0]['id']);
            $html_multi_fields_length = (!empty($option_value) && is_array($option_value)) ? count($option_value) : 0;
        }

        ?>
          <div class="pn-cookies-manager-field pn-cookies-manager-html-multi-wrapper pn-cookies-manager-mb-50" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
            <?php if ($html_multi_fields_length): ?>
              <?php foreach (range(0, ($html_multi_fields_length - 1)) as $length_index): ?>
                    <div class="pn-cookies-manager-html-multi-group pn-cookies-manager-display-table pn-cookies-manager-width-100-percent">
                      <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-90-percent">
                        <?php foreach ($pn_cookies_manager_input['html_multi_fields'] as $index => $html_multi_field): ?>
                              <?php if (isset($html_multi_field['label']) && !empty($html_multi_field['label'])): ?>
                                    <label><?php echo esc_html($html_multi_field['label']); ?></label>
                              <?php endif; ?>

                              <?php self::pn_cookies_manager_input_builder($html_multi_field, $pn_cookies_manager_type, $pn_cookies_manager_id, false, true, $length_index); ?>
                        <?php endforeach ?>
                      </div>
                      <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-10-percent pn-cookies-manager-text-align-center">
                        <div class="pn-cookies-manager-multi-controls">
                          <i class="material-icons-outlined pn-cookies-manager-cursor-move pn-cookies-manager-multi-sorting pn-cookies-manager-vertical-align-super pn-cookies-manager-color-main-0 pn-cookies-manager-tooltip"
                            title="<?php esc_attr_e('Order element', 'pn-cookies-manager'); ?>">drag_handle</i>
                          <div class="pn-cookies-manager-multi-arrows">
                            <a href="#" class="pn-cookies-manager-html-multi-move-up pn-cookies-manager-tooltip"
                              title="<?php esc_attr_e('Move up', 'pn-cookies-manager'); ?>">
                              <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">arrow_upward</i>
                            </a>
                            <a href="#" class="pn-cookies-manager-html-multi-move-down pn-cookies-manager-tooltip"
                              title="<?php esc_attr_e('Move down', 'pn-cookies-manager'); ?>">
                              <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">arrow_downward</i>
                            </a>
                          </div>
                        </div>
                      </div>

                      <div class="pn-cookies-manager-text-align-right">
                        <a href="#" class="pn-cookies-manager-html-multi-remove-btn"><i
                            class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0 pn-cookies-manager-tooltip"
                            title="<?php esc_attr_e('Remove element', 'pn-cookies-manager'); ?>">remove</i></a>
                      </div>
                    </div>
              <?php endforeach ?>
            <?php else: ?>
              <div class="pn-cookies-manager-html-multi-group pn-cookies-manager-mb-50">
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-90-percent">
                  <?php foreach ($pn_cookies_manager_input['html_multi_fields'] as $html_multi_field): ?>
                        <?php if (isset($html_multi_field['label']) && !empty($html_multi_field['label'])): ?>
                              <label><?php echo esc_html($html_multi_field['label']); ?></label>
                        <?php endif; ?>

                        <?php
                        // Blank template row: there is no stored row to
                        // show yet, so ask for a row index that cannot
                        // exist (-1). Calling the builder without the
                        // meta-array context made it return each
                        // subfield's ENTIRE stored option (an array)
                        // and feed it to esc_attr()/esc_textarea(),
                        // raising "Array to string conversion"
                        // warnings inside the field values.
                        self::pn_cookies_manager_input_builder($html_multi_field, $pn_cookies_manager_type, $pn_cookies_manager_id, false, true, -1);
                        ?>
                  <?php endforeach ?>
                </div>
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-10-percent pn-cookies-manager-text-align-center">
                  <div class="pn-cookies-manager-multi-controls">
                    <i class="material-icons-outlined pn-cookies-manager-cursor-move pn-cookies-manager-multi-sorting pn-cookies-manager-vertical-align-super pn-cookies-manager-color-main-0 pn-cookies-manager-tooltip"
                      title="<?php esc_attr_e('Order element', 'pn-cookies-manager'); ?>">drag_handle</i>
                    <div class="pn-cookies-manager-multi-arrows">
                      <a href="#" class="pn-cookies-manager-html-multi-move-up pn-cookies-manager-tooltip"
                        title="<?php esc_attr_e('Move up', 'pn-cookies-manager'); ?>">
                        <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">arrow_upward</i>
                      </a>
                      <a href="#" class="pn-cookies-manager-html-multi-move-down pn-cookies-manager-tooltip"
                        title="<?php esc_attr_e('Move down', 'pn-cookies-manager'); ?>">
                        <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">arrow_downward</i>
                      </a>
                    </div>
                  </div>
                </div>

                <div class="pn-cookies-manager-text-align-right">
                  <a href="#" class="pn-cookies-manager-html-multi-remove-btn pn-cookies-manager-tooltip"
                    title="<?php esc_attr_e('Remove element', 'pn-cookies-manager'); ?>"><i
                      class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">remove</i></a>
                </div>
              </div>
            <?php endif ?>

            <div class="pn-cookies-manager-text-align-right">
              <a href="#" class="pn-cookies-manager-html-multi-add-btn pn-cookies-manager-tooltip"
                title="<?php esc_attr_e('Add element', 'pn-cookies-manager'); ?>"><i
                  class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0 pn-cookies-manager-font-size-40">add</i></a>
            </div>
          </div>
        <?php
        break;
      case 'audio_recorder':
        // Enqueue CSS and JS files for audio recorder
        wp_enqueue_style('pn-cookies-manager-audio-recorder', PN_COOKIES_MANAGER_URL . 'assets/css/pn-cookies-manager-audio-recorder.css', array(), '1.0.0');
        wp_enqueue_script('pn-cookies-manager-audio-recorder', PN_COOKIES_MANAGER_URL . 'assets/js/pn-cookies-manager-audio-recorder.js', array('jquery'), '1.0.0', true);
        
        // Localize script with AJAX data
        wp_localize_script('pn-cookies-manager-audio-recorder', 'pn_cookies_manager_audio_recorder_vars', array(
          'ajax_url' => admin_url('admin-ajax.php'),
          'ajax_nonce' => wp_create_nonce('pn_cookies_manager_audio_nonce'),
        ));
        
        ?>
          <div class="pn-cookies-manager-audio-recorder-status pn-cookies-manager-display-none-soft">
            <p class="pn-cookies-manager-recording-status"><?php esc_html_e('Ready to record', 'pn-cookies-manager'); ?></p>
          </div>
          
          <div class="pn-cookies-manager-audio-recorder-wrapper">
            <div class="pn-cookies-manager-audio-recorder-controls">
              <div class="pn-cookies-manager-display-table pn-cookies-manager-width-100-percent">
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center pn-cookies-manager-mb-20">
                  <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-primary pn-cookies-manager-start-recording" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                    
                    <?php esc_html_e('Start recording', 'pn-cookies-manager'); ?>
                  </button>
                </div>

                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center pn-cookies-manager-mb-20">
                  <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-secondary pn-cookies-manager-stop-recording" style="display: none;" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                    
                    <?php esc_html_e('Stop recording', 'pn-cookies-manager'); ?>
                  </button>
                </div>
              </div>

              <div class="pn-cookies-manager-display-table pn-cookies-manager-width-100-percent">
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center pn-cookies-manager-mb-20">
                  <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-secondary pn-cookies-manager-play-audio" style="display: none;" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                    
                    <?php esc_html_e('Play audio', 'pn-cookies-manager'); ?>
                  </button>
                </div>

                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center pn-cookies-manager-mb-20">
                  <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-secondary pn-cookies-manager-stop-audio" style="display: none;" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                    
                    <?php esc_html_e('Stop audio', 'pn-cookies-manager'); ?>
                  </button>
                </div>
              </div>
            </div>

            <div class="pn-cookies-manager-audio-recorder-visualizer" style="display: none;">
              <canvas class="pn-cookies-manager-audio-canvas" width="300" height="60"></canvas>
            </div>

            <div class="pn-cookies-manager-audio-recorder-timer" style="display: none;">
              <span class="pn-cookies-manager-recording-time">00:00</span>
            </div>

            <div class="pn-cookies-manager-audio-transcription-controls pn-cookies-manager-display-none-soft pn-cookies-manager-display-table pn-cookies-manager-width-100-percent pn-cookies-manager-mb-20">
              <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center">
                <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-primary pn-cookies-manager-transcribe-audio" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                  
                  <?php esc_html_e('Transcribe Audio', 'pn-cookies-manager'); ?>
                </button>
              </div>

              <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-50-percent pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-text-align-center">
                <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-secondary pn-cookies-manager-clear-transcription" <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>>
                  
                  <?php esc_html_e('Clear', 'pn-cookies-manager'); ?>
                </button>
              </div>
            </div>

            <div class="pn-cookies-manager-audio-transcription-loading">
              <?php PN_COOKIES_MANAGER_Data::pn_cookies_manager_loader(); ?>
            </div>

            <div class="pn-cookies-manager-audio-transcription-result">
              <textarea aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" 
                id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" 
                name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" 
                class="pn-cookies-manager-field pn-cookies-manager-transcription-textarea <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" 
                placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : esc_attr__('Transcribed text will appear here...', 'pn-cookies-manager')); ?>"
                <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?>
                <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?>
                <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>
                rows="4"
                style="width: 100%; margin-top: 10px;"
              ><?php echo esc_textarea($pn_cookies_manager_value); ?></textarea>
            </div>

            <div class="pn-cookies-manager-audio-transcription-error pn-cookies-manager-display-none-soft">
              <p class="pn-cookies-manager-error-message"></p>
            </div>

            <div class="pn-cookies-manager-audio-transcription-success pn-cookies-manager-display-none-soft">
              <p class="pn-cookies-manager-success-message"></p>
            </div>

            <!-- Hidden input to store audio data -->
            <input type="hidden" 
                  id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>_audio_data" 
                  name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>_audio_data" 
                  value="" />
          </div>
        <?php
        break;
      case 'tags':
        // Get current tags value
        $current_tags = self::pn_cookies_manager_get_pn_cookies_manager_value($pn_cookies_manager_type, $pn_cookies_manager_id, $pn_cookies_manager_input);
        $tags_array = is_array($current_tags) ? $current_tags : [];
        $tags_string = implode(', ', $tags_array);
        ?>
        <div class="pn-cookies-manager-tags-wrapper" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
          <input aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" type="text" 
            id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" 
            name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" 
            class="pn-cookies-manager-field pn-cookies-manager-tags-input <?php echo array_key_exists('class', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['class']) : ''; ?>" 
            value="<?php echo esc_attr($tags_string); ?>" 
            placeholder="<?php echo (array_key_exists('placeholder', $pn_cookies_manager_input) ? esc_attr($pn_cookies_manager_input['placeholder']) : ''); ?>"
            <?php echo esc_attr( ((array_key_exists('required', $pn_cookies_manager_input) && $pn_cookies_manager_input['required'] == true) ? 'required' : '') ); ?>
            <?php echo esc_attr( (((array_key_exists('disabled', $pn_cookies_manager_input) && $pn_cookies_manager_input['disabled'] == 'true') || $disabled) ? 'disabled' : '') ); ?> />
          
          <div class="pn-cookies-manager-tags-suggestions" style="display: none;">
            <div class="pn-cookies-manager-tags-suggestions-list"></div>
          </div>
          
          <div class="pn-cookies-manager-tags-display">
            <?php if (!empty($tags_array)): ?>
              <?php foreach ($tags_array as $tag): ?>
                <span class="pn-cookies-manager-tag">
                  <?php echo esc_html($tag); ?>
                  <i class="material-icons-outlined pn-cookies-manager-tag-remove">close</i>
                </span>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          
          <input type="hidden" 
            id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>_tags_array" 
            name="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>_tags_array" 
            value="<?php echo esc_attr(wp_json_encode($tags_array)); ?>" />
        </div>
        <?php
        break;
      case 'user_role_selector':
        if (!current_user_can('manage_options')) {
          ?><div class="pn-cookies-manager-field"><p class="pn-cookies-manager-color-error"><?php esc_html_e('You do not have permission to manage user roles.', 'pn-cookies-manager'); ?></p></div><?php
          break;
        }
        // Light query on purpose: this selector lists every user, so
        // only the columns the template prints are requested. Loading
        // full WP_User objects (with all their usermeta) for the whole
        // user base exhausted the memory limit on large sites when
        // opening Settings (same pattern as PN Learning Manager 1.0.76).
        // Role membership comes from a separate ids-only query.
        $users = get_users(['fields' => ['ID', 'display_name', 'user_email'], 'orderby' => 'display_name', 'order' => 'ASC']);
        $target_role = isset($pn_cookies_manager_input['role']) ? $pn_cookies_manager_input['role'] : 'pn_cookies_manager_role_manager';
        $role_label = isset($pn_cookies_manager_input['role_label']) ? $pn_cookies_manager_input['role_label'] : __('PN Cookies Manager', 'pn-cookies-manager');
        $role_user_ids = array_map('absint', (array) get_users(['fields' => 'ids', 'number' => -1, 'role' => $target_role]));
        $users_with_role = array_filter($users, function ($user) use ($role_user_ids) { return in_array((int) $user->ID, $role_user_ids, true); });
        ?>
        <div class="pn-cookies-manager-user-role-selector-wrapper" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
          <?php if (!empty($users_with_role)): ?>
            <div class="pn-cookies-manager-mb-20 pn-cookies-manager-p-15 pn-cookies-manager-users-with-role-box">
              <h4 class="pn-cookies-manager-mb-10"><?php echo esc_html(sprintf(/* translators: %s: role name. */ __('Users with %s Role', 'pn-cookies-manager'), $role_label)); ?> <span class="pn-cookies-manager-role-badge"><?php echo (int) count($users_with_role); ?></span></h4>
              <div class="pn-cookies-manager-users-with-role-list">
                <?php foreach ($users_with_role as $user): ?>
                  <div class="pn-cookies-manager-user-role-item"><i class="material-icons-outlined">person</i> <strong><?php echo esc_html($user->display_name); ?></strong> <span class="pn-cookies-manager-color-gray">(<?php echo esc_html($user->user_email); ?>)</span></div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php else: ?>
            <div class="pn-cookies-manager-mb-20 pn-cookies-manager-p-15 pn-cookies-manager-alert-warning"><p><i class="material-icons-outlined pn-cookies-manager-vertical-align-middle">info</i> <?php echo esc_html(sprintf(/* translators: %s: role name. */ __('No users currently have the %s role.', 'pn-cookies-manager'), $role_label)); ?></p></div>
          <?php endif; ?>
          <div class="pn-cookies-manager-mb-20">
            <label for="pn_cookies_manager_user_select_<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="pn-cookies-manager-mb-10 pn-cookies-manager-display-block"><?php esc_html_e('Select Users', 'pn-cookies-manager'); ?></label>
            <select aria-label="<?php echo esc_attr((!empty($pn_cookies_manager_input['label']) ? wp_strip_all_tags((string) $pn_cookies_manager_input['label']) : (!empty($pn_cookies_manager_input['placeholder']) ? (string) $pn_cookies_manager_input['placeholder'] : (string) ($pn_cookies_manager_input['id'] ?? '')))); ?>" id="pn_cookies_manager_user_select_<?php echo esc_attr($pn_cookies_manager_input['id']); ?>" class="pn-cookies-manager-select pn-cookies-manager-width-100-percent pn-cookies-manager-user-role-select" multiple size="10" data-role="<?php echo esc_attr($target_role); ?>" data-role-label="<?php echo esc_attr($role_label); ?>">
              <?php foreach ($users as $user): $has_role = in_array((int) $user->ID, $role_user_ids, true); ?>
                <option value="<?php echo esc_attr($user->ID); ?>" <?php if ( $has_role ) { echo ' data-has-role="true"'; } ?>><?php echo esc_html($user->display_name . ' (' . $user->user_email . ')'); ?><?php if ($has_role): ?> ✓<?php endif; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="pn-cookies-manager-role-actions pn-cookies-manager-mb-20">
            <input type="hidden" class="pn-cookies-manager-role-nonce" value="<?php echo esc_attr(wp_create_nonce('pn-cookies-manager-role-assignment')); ?>">
            <div class="pn-cookies-manager-display-inline-block pn-cookies-manager-mr-10"><button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-assign-role-btn" data-input-id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>"> <?php echo esc_html(sprintf(/* translators: %s: role name. */ __('Assign %s Role', 'pn-cookies-manager'), $role_label)); ?></button></div>
            <div class="pn-cookies-manager-display-inline-block"><button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-remove-role-btn" data-input-id="<?php echo esc_attr($pn_cookies_manager_input['id']); ?>"> <?php echo esc_html(sprintf(/* translators: %s: role name. */ __('Remove %s Role', 'pn-cookies-manager'), $role_label)); ?></button></div>
          </div>
          <div class="pn-cookies-manager-role-message pn-cookies-manager-mt-20 pn-cookies-manager-display-none-soft"></div>
        </div>
        <?php
        break;
      case 'cookie_scanner':
        ?>
        <div class="pn-cookies-manager-cookie-scanner-wrapper" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
          <div class="pn-cookies-manager-scanner-controls pn-cookies-manager-mb-20">
            <button type="button" id="pn-cookies-manager-start-scan" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini">
              
              <?php esc_html_e('Start Scan', 'pn-cookies-manager'); ?>
            </button>
            <button type="button" id="pn-cookies-manager-import-cookies" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini" disabled style="background-color: #28a745; color: white;">
              
              <?php esc_html_e('Import to Registry', 'pn-cookies-manager'); ?>
            </button>
            <button type="button" id="pn-cookies-manager-export-csv" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini" disabled>
              
              <?php esc_html_e('Export CSV', 'pn-cookies-manager'); ?>
            </button>
            <span id="pn-cookies-manager-scan-progress" class="pn-cookies-manager-ml-10 pn-cookies-manager-display-none-soft">
              <?php esc_html_e('Scanning...', 'pn-cookies-manager'); ?>
            </span>
          </div>

          <div id="pn-cookies-manager-scan-results" class="pn-cookies-manager-mb-20 pn-cookies-manager-display-none-soft">
            <h4 class="pn-cookies-manager-mb-10"><?php esc_html_e('Scan Results', 'pn-cookies-manager'); ?></h4>
            <div class="pn-cookies-manager-table-wrapper">
              <table class="pn-cookies-manager-scanner-table pn-cookies-manager-width-100-percent">
                <thead>
                  <tr>
                    <th><?php esc_html_e('Cookie Name', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Provider/Domain', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Duration', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Category', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Purpose', 'pn-cookies-manager'); ?></th>
                  </tr>
                </thead>
                <tbody id="pn-cookies-manager-scan-results-body">
                  <!-- Results will be populated here via JavaScript -->
                </tbody>
              </table>
            </div>
          </div>

          <div id="pn-cookies-manager-scan-history" class="pn-cookies-manager-mb-20">
            <h4 class="pn-cookies-manager-mb-10"><?php esc_html_e('Scan History', 'pn-cookies-manager'); ?></h4>
            <div class="pn-cookies-manager-table-wrapper">
              <table class="pn-cookies-manager-scanner-table pn-cookies-manager-width-100-percent">
                <thead>
                  <tr>
                    <th><?php esc_html_e('Date & Time', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Cookies Found', 'pn-cookies-manager'); ?></th>
                    <th><?php esc_html_e('Actions', 'pn-cookies-manager'); ?></th>
                  </tr>
                </thead>
                <tbody id="pn-cookies-manager-scan-history-body">
                  <?php
                  global $wpdb;
                  $table_name = $wpdb->prefix . 'pn_cookies_manager_scans';

                  // Ensure table exists
                  PN_COOKIES_MANAGER_Scanner::create_scanner_table();

                  // Check if table exists
                  $table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name;
                  $scans = [];

                  if ($table_exists) {
                    // Table name is safe: built from $wpdb->prefix + hardcoded string
                    $scans = $wpdb->get_results( "SELECT * FROM `{$table_name}` ORDER BY scan_date DESC LIMIT 10" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                  }

                  if (!empty($scans)) {
                    foreach ($scans as $scan) {
                      ?>
                      <tr>
                        <td><?php echo esc_html($scan->scan_date); ?></td>
                        <td><?php echo esc_html($scan->cookies_count); ?></td>
                        <td>
                          <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-view-scan" data-scan-id="<?php echo esc_attr($scan->id); ?>">
                            <?php esc_html_e('View', 'pn-cookies-manager'); ?>
                          </button>
                          <button type="button" class="pn-cookies-manager-btn pn-cookies-manager-btn-mini pn-cookies-manager-delete-scan" data-scan-id="<?php echo esc_attr($scan->id); ?>">
                            <?php esc_html_e('Delete', 'pn-cookies-manager'); ?>
                          </button>
                        </td>
                      </tr>
                      <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="3" class="pn-cookies-manager-text-center"><?php esc_html_e('No scans found. Start your first scan!', 'pn-cookies-manager'); ?> <a href="#pn-cookies-manager-start-scan"><?php esc_html_e('Start Scan', 'pn-cookies-manager'); ?></a></td>
                    </tr>
                    <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <?php
        break;
      case 'scheduled_scan_report':
        ?>
        <div class="pn-cookies-manager-scheduled-scan-wrapper" <?php echo wp_kses_post($pn_cookies_manager_parent_block); ?>>
          <?php PN_COOKIES_MANAGER_Scheduled_Scan::render_admin_report(); ?>
        </div>
        <?php
        break;
    }
  }

  public static function pn_cookies_manager_input_wrapper_builder($input_array, $type, $pn_cookies_manager_id = 0, $disabled = 0, $pn_cookies_manager_format = 'half'){
    // Lazy settings sections: skip everything inside a deferred section.
    $pn_cookies_manager_section_marker = (is_array($input_array) && isset($input_array['section'])) ? $input_array['section'] : '';
    if (self::$pn_cookies_manager_deferred_sections) {
      if ($pn_cookies_manager_section_marker === 'start') {
        if (self::$pn_cookies_manager_deferred_depth > 0) {
          self::$pn_cookies_manager_deferred_depth++;
          return;
        }
        self::$pn_cookies_manager_deferred_depth = 1;
        self::$pn_cookies_manager_deferred_top++;
        self::$pn_cookies_manager_deferred_current = isset($input_array['id']) && $input_array['id'] !== '' ? $input_array['id'] : 'pn_cookies_manager_auto_section_' . self::$pn_cookies_manager_deferred_top;
        self::$pn_cookies_manager_deferred_autoload = (self::$pn_cookies_manager_deferred_top === 1);
      } elseif ($pn_cookies_manager_section_marker === 'end') {
        if (self::$pn_cookies_manager_deferred_depth > 1) {
          self::$pn_cookies_manager_deferred_depth--;
          return;
        }
        if (self::$pn_cookies_manager_deferred_depth === 1) {
          self::$pn_cookies_manager_deferred_depth = 0;
          // The matching deferred 'start' already printed its closing
          // markup decision: fall through and print the end markup, then
          // clear the current-section flag below.
        }
      } elseif ($pn_cookies_manager_section_marker === 'label') {
        if (self::$pn_cookies_manager_deferred_depth > 0) {
          return;
        }
      } else {
        if (self::$pn_cookies_manager_deferred_depth > 0) {
          return;
        }
      }
    }
    ?>
      <?php if (array_key_exists('section', $input_array) && !empty($input_array['section'])): ?>
        <?php if ($input_array['section'] == 'label'): ?>
              <?php $label_color = !empty($input_array['section_color']) ? $input_array['section_color'] : '#7c3aed'; ?>
              <div class="pn-cookies-manager-sections-label" style="background: <?php echo esc_attr($label_color); ?>;">
                <span><?php echo wp_kses_post($input_array['label']); ?></span>
              </div>
        <?php elseif ($input_array['section'] == 'start'): ?>
          <?php $section_color = !empty($input_array['section_color']) ? $input_array['section_color'] : ''; ?>
          <div
            class="pn-cookies-manager-toggle-wrapper pn-cookies-manager-section-wrapper pn-cookies-manager-position-relative pn-cookies-manager-mb-10 <?php echo $section_color ? 'pn-cookies-manager-section-colored' : ''; ?> <?php echo array_key_exists('class', $input_array) ? esc_attr($input_array['class']) : ''; ?>"
            id="<?php echo array_key_exists('id', $input_array) ? esc_attr($input_array['id']) : ''; ?>"
            <?php echo (self::$pn_cookies_manager_deferred_sections && self::$pn_cookies_manager_deferred_current !== '') ? ' data-pn_cookies_manager-section-lazy="' . esc_attr(self::$pn_cookies_manager_deferred_current) . '"' . (self::$pn_cookies_manager_deferred_autoload ? ' data-pn_cookies_manager-section-autoload="1"' : '') : ''; ?>
            <?php echo $section_color ? 'style="--pn-cookies-manager-section-color: ' . esc_attr($section_color) . '"' : ''; ?>>
            <a href="#" class="pn-cookies-manager-toggle pn-cookies-manager-width-100-percent pn-cookies-manager-text-decoration-none">
              <?php if ($section_color): ?>
                <div class="pn-cookies-manager-section-header">
                  <label class="pn-cookies-manager-cursor-pointer"><?php echo wp_kses_post($input_array['label']); ?></label>
                  <i class="material-icons-outlined pn-cookies-manager-cursor-pointer">add</i>
                </div>
              <?php else: ?>
                <div class="pn-cookies-manager-display-table pn-cookies-manager-width-100-percent pn-cookies-manager-mb-20">
                  <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-90-percent">
                    <label class="pn-cookies-manager-cursor-pointer pn-cookies-manager-mb-20 pn-cookies-manager-color-main-0"><?php echo wp_kses_post($input_array['label']); ?></label>
                  </div>
                  <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-10-percent pn-cookies-manager-text-align-right">
                    <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">add</i>
                  </div>
                </div>
              <?php endif; ?>
            </a>

            <div class="pn-cookies-manager-content pn-cookies-manager-pl-10 pn-cookies-manager-toggle-content pn-cookies-manager-mb-20 pn-cookies-manager-display-none-soft">
              <?php if (self::$pn_cookies_manager_deferred_sections && self::$pn_cookies_manager_deferred_current !== ''): ?>
                <div class="pn_cookies_manager-section-lazy-placeholder" data-pn_cookies_manager-section-lazy-placeholder="<?php echo esc_attr(self::$pn_cookies_manager_deferred_current); ?>"><?php PN_COOKIES_MANAGER_Data::pn_cookies_manager_loader(true); ?></div>
              <?php endif; ?>
              <?php if (array_key_exists('description', $input_array) && !empty($input_array['description'])): ?>
                <div class="pn-cookies-manager-section-info-block pn-cookies-manager-mb-20">
                  <i class="material-icons-outlined pn-cookies-manager-section-info-icon">info</i>
                  <small><?php echo wp_kses_post($input_array['description']); ?></small>
                </div>
              <?php endif ?>
        <?php elseif ($input_array['section'] == 'end'): ?>
            </div>
          </div>
        <?php endif ?>
      <?php else: ?>
        <div class="pn-cookies-manager-input-wrapper pn-cookies-manager-mb-10 <?php echo esc_attr($input_array['id']); ?> <?php echo !empty($input_array['tabs']) ? 'pn-cookies-manager-input-tabbed' : ''; ?> pn-cookies-manager-input-field-<?php echo esc_attr($input_array['input']); ?> <?php echo (!empty($input_array['required']) && $input_array['required'] == true) ? 'pn-cookies-manager-input-field-required' : ''; ?> <?php echo ($disabled) ? 'pn-cookies-manager-input-field-disabled' : ''; ?>">
          <?php if (array_key_exists('label', $input_array) && !empty($input_array['label'])): ?>
            <div class="pn-cookies-manager-display-inline-table <?php echo esc_attr( ($pn_cookies_manager_format == 'half' && !(array_key_exists('type', $input_array) && $input_array['type'] == 'submit') && !(array_key_exists('input', $input_array) && $input_array['input'] == 'button')) ? 'pn-cookies-manager-width-40-percent' : 'pn-cookies-manager-width-100-percent' ); ?> pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-vertical-align-top">
              <div class="pn-cookies-manager-p-10 <?php echo esc_attr( (array_key_exists('parent', $input_array) && !empty($input_array['parent']) && $input_array['parent'] != 'this') ? 'pn-cookies-manager-pl-30' : '' ); ?>">
                <label class="pn-cookies-manager-vertical-align-middle pn-cookies-manager-display-block <?php echo esc_attr( (array_key_exists('description', $input_array) && !empty($input_array['description'])) ? 'pn-cookies-manager-toggle' : '' ); ?>" for="<?php echo esc_attr($input_array['id']); ?>"><?php echo wp_kses($input_array['label'], PN_COOKIES_MANAGER_KSES); ?> <?php echo wp_kses_post( (array_key_exists('required', $input_array) && !empty($input_array['required']) && $input_array['required'] == true) ? '<span class="pn-cookies-manager-tooltip" title="' . esc_attr(__('Required field', 'pn-cookies-manager')) . '">*</span>' : '' ); ?><?php echo wp_kses_post( (array_key_exists('description', $input_array) && !empty($input_array['description'])) ? '<i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-float-right">add</i>' : '' ); ?></label>

                <?php if (array_key_exists('description', $input_array) && !empty($input_array['description'])): ?>
                  <div class="pn-cookies-manager-toggle-content pn-cookies-manager-display-none-soft">
                    <small><?php echo wp_kses_post(wp_specialchars_decode($input_array['description'])); ?></small>
                  </div>
                <?php endif ?>
              </div>
            </div>
          <?php endif ?>

          <div class="pn-cookies-manager-display-inline-table <?php echo esc_attr( (array_key_exists('label', $input_array) && empty($input_array['label'])) ? 'pn-cookies-manager-width-100-percent' : (($pn_cookies_manager_format == 'half' && !(array_key_exists('type', $input_array) && $input_array['type'] == 'submit') && !(array_key_exists('input', $input_array) && $input_array['input'] == 'button')) ? 'pn-cookies-manager-width-60-percent' : 'pn-cookies-manager-width-100-percent') ); ?> pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-vertical-align-top">
            <div class="pn-cookies-manager-p-10 <?php echo esc_attr( (array_key_exists('parent', $input_array) && !empty($input_array['parent']) && $input_array['parent'] != 'this') ? 'pn-cookies-manager-pl-30' : '' ); ?>">
              <div class="pn-cookies-manager-input-field"><?php self::pn_cookies_manager_input_builder($input_array, $type, $pn_cookies_manager_id, $disabled); ?></div>
            </div>
          </div>
        </div>
      <?php endif ?>
    <?php
  }

  /**
   * Display wrapper for field values with format control
   * 
   * @param array $input_array The input array containing field configuration
   * @param string $type The type of field (user, post, option)
   * @param int $pn_cookies_manager_id The ID of the user/post/option
   * @param int $pn_cookies_manager_meta_array Whether the field is part of a meta array
   * @param int $pn_cookies_manager_array_index The index in the meta array
   * @param string $pn_cookies_manager_format The display format ('half' or 'full')
   * @return string Formatted HTML output
   */
  public static function pn_cookies_manager_input_display_wrapper($input_array, $type, $pn_cookies_manager_id = 0, $pn_cookies_manager_meta_array = 0, $pn_cookies_manager_array_index = 0, $pn_cookies_manager_format = 'half') {
    ob_start();
    ?>
    <?php if (array_key_exists('section', $input_array) && !empty($input_array['section'])): ?>
      <?php if ($input_array['section'] == 'label'): ?>
            <?php $label_color = !empty($input_array['section_color']) ? $input_array['section_color'] : '#7c3aed'; ?>
            <div class="pn-cookies-manager-sections-label" style="background: <?php echo esc_attr($label_color); ?>;">
              <span><?php echo wp_kses_post($input_array['label']); ?></span>
            </div>
      <?php elseif ($input_array['section'] == 'start'): ?>
        <?php $section_color = !empty($input_array['section_color']) ? $input_array['section_color'] : ''; ?>
        <div
          class="pn-cookies-manager-toggle-wrapper pn-cookies-manager-section-wrapper pn-cookies-manager-position-relative pn-cookies-manager-mb-10 <?php echo $section_color ? 'pn-cookies-manager-section-colored' : ''; ?> <?php echo array_key_exists('class', $input_array) ? esc_attr($input_array['class']) : ''; ?>"
          id="<?php echo array_key_exists('id', $input_array) ? esc_attr($input_array['id']) : ''; ?>"
          <?php echo $section_color ? 'style="--pn-cookies-manager-section-color: ' . esc_attr($section_color) . '"' : ''; ?>>
          <a href="#" class="pn-cookies-manager-toggle pn-cookies-manager-width-100-percent pn-cookies-manager-text-decoration-none">
            <?php if ($section_color): ?>
              <div class="pn-cookies-manager-section-header">
                <label class="pn-cookies-manager-cursor-pointer"><?php echo wp_kses_post($input_array['label']); ?></label>
                <i class="material-icons-outlined pn-cookies-manager-cursor-pointer">add</i>
              </div>
            <?php else: ?>
              <div class="pn-cookies-manager-display-table pn-cookies-manager-width-100-percent pn-cookies-manager-mb-20">
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-90-percent">
                  <label class="pn-cookies-manager-cursor-pointer pn-cookies-manager-mb-20 pn-cookies-manager-color-main-0"><?php echo wp_kses($input_array['label'], PN_COOKIES_MANAGER_KSES); ?></label>
                </div>
                <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-10-percent pn-cookies-manager-text-align-right">
                  <i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-color-main-0">add</i>
                </div>
              </div>
            <?php endif; ?>
          </a>

          <div class="pn-cookies-manager-content pn-cookies-manager-pl-10 pn-cookies-manager-toggle-content pn-cookies-manager-mb-20 pn-cookies-manager-display-none-soft">
            <?php if (array_key_exists('description', $input_array) && !empty($input_array['description'])): ?>
              <div class="pn-cookies-manager-section-info-block pn-cookies-manager-mb-20">
                <i class="material-icons-outlined pn-cookies-manager-section-info-icon">info</i>
                <small><?php echo wp_kses_post($input_array['description']); ?></small>
              </div>
            <?php endif ?>
      <?php elseif ($input_array['section'] == 'end'): ?>
          </div>
        </div>
      <?php endif ?>
    <?php else: ?>
      <div class="pn-cookies-manager-input-wrapper pn-cookies-manager-mb-10 <?php echo esc_attr($input_array['id']); ?> pn-cookies-manager-input-display-<?php echo esc_attr($input_array['input']); ?> <?php echo (!empty($input_array['required']) && $input_array['required'] == true) ? 'pn-cookies-manager-input-field-required' : ''; ?>">
        <?php if (array_key_exists('label', $input_array) && !empty($input_array['label'])): ?>
          <div class="pn-cookies-manager-display-inline-table <?php echo esc_attr( $pn_cookies_manager_format == 'half' ? 'pn-cookies-manager-width-40-percent' : 'pn-cookies-manager-width-100-percent' ); ?> pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-vertical-align-top">
            <div class="pn-cookies-manager-p-10 <?php echo esc_attr( (array_key_exists('parent', $input_array) && !empty($input_array['parent']) && $input_array['parent'] != 'this') ? 'pn-cookies-manager-pl-30' : '' ); ?>">
              <label class="pn-cookies-manager-vertical-align-middle pn-cookies-manager-display-block <?php echo esc_attr( (array_key_exists('description', $input_array) && !empty($input_array['description'])) ? 'pn-cookies-manager-toggle' : '' ); ?>" for="<?php echo esc_attr($input_array['id']); ?>">
                <?php echo wp_kses($input_array['label'], PN_COOKIES_MANAGER_KSES); ?>
                <?php echo wp_kses_post( (array_key_exists('required', $input_array) && !empty($input_array['required']) && $input_array['required'] == true) ? '<span class="pn-cookies-manager-tooltip" title="' . esc_attr(__('Required field', 'pn-cookies-manager')) . '">*</span>' : '' ); ?>
                <?php echo wp_kses_post( (array_key_exists('description', $input_array) && !empty($input_array['description'])) ? '<i class="material-icons-outlined pn-cookies-manager-cursor-pointer pn-cookies-manager-float-right">add</i>' : '' ); ?>
              </label>

              <?php if (array_key_exists('description', $input_array) && !empty($input_array['description'])): ?>
                <div class="pn-cookies-manager-toggle-content pn-cookies-manager-display-none-soft">
                  <small><?php echo wp_kses_post(wp_specialchars_decode($input_array['description'])); ?></small>
                </div>
              <?php endif ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="pn-cookies-manager-display-inline-table <?php echo esc_attr( (array_key_exists('label', $input_array) && empty($input_array['label'])) ? 'pn-cookies-manager-width-100-percent' : ($pn_cookies_manager_format == 'half' ? 'pn-cookies-manager-width-60-percent' : 'pn-cookies-manager-width-100-percent') ); ?> pn-cookies-manager-tablet-display-block pn-cookies-manager-tablet-width-100-percent pn-cookies-manager-vertical-align-top">
          <div class="pn-cookies-manager-p-10 <?php echo esc_attr( (array_key_exists('parent', $input_array) && !empty($input_array['parent']) && $input_array['parent'] != 'this') ? 'pn-cookies-manager-pl-30' : '' ); ?>">
            <div class="pn-cookies-manager-input-field">
              <?php self::pn_cookies_manager_input_display($input_array, $type, $pn_cookies_manager_id, $pn_cookies_manager_meta_array, $pn_cookies_manager_array_index); ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <?php
    return ob_get_clean();
  }

  /**
   * Display formatted values of pn_cookies_manager_input_builder fields in frontend
   * 
   * @param array $pn_cookies_manager_input The input array containing field configuration
   * @param string $pn_cookies_manager_type The type of field (user, post, option)
   * @param int $pn_cookies_manager_id The ID of the user/post/option
   * @param int $pn_cookies_manager_meta_array Whether the field is part of a meta array
   * @param int $pn_cookies_manager_array_index The index in the meta array
   * @return string Formatted HTML output of field values
   */
  public static function pn_cookies_manager_input_display($pn_cookies_manager_input, $pn_cookies_manager_type, $pn_cookies_manager_id = 0, $pn_cookies_manager_meta_array = 0, $pn_cookies_manager_array_index = 0) {
    // Get the current value using the new function
    $current_value = self::pn_cookies_manager_get_field_value($pn_cookies_manager_input['id'], $pn_cookies_manager_type, $pn_cookies_manager_id, $pn_cookies_manager_meta_array, $pn_cookies_manager_array_index, $pn_cookies_manager_input);

    // Start the field value display
    ?>
      <div class="pn-cookies-manager-field-value">
        <?php
        switch ($pn_cookies_manager_input['input']) {
          case 'input':
            switch ($pn_cookies_manager_input['type']) {
              case 'hidden':
                break;
              case 'nonce':
                break;
              case 'file':
                if (!empty($current_value)) {
                  $file_url = wp_get_attachment_url($current_value);
                  ?>
                    <div class="pn-cookies-manager-file-display">
                      <a href="<?php echo esc_url($file_url); ?>" target="_blank" class="pn-cookies-manager-file-link">
                        <?php echo esc_html(basename($file_url)); ?>
                      </a>
                    </div>
                  <?php
                } else {
                  echo '<span class="pn-cookies-manager-no-file">' . esc_html__('No file uploaded', 'pn-cookies-manager') . '</span>';
                }
                break;

              case 'checkbox':
                ?>
                  <div class="pn-cookies-manager-checkbox-display">
                    <span class="pn-cookies-manager-checkbox-status <?php echo esc_attr( $current_value === 'on' ? 'checked' : 'unchecked' ); ?>">
                      <?php echo $current_value === 'on' ? esc_html__('Yes', 'pn-cookies-manager') : esc_html__('No', 'pn-cookies-manager'); ?>
                    </span>
                  </div>
                <?php
                break;

              case 'radio':
                if (!empty($pn_cookies_manager_input['radio_options'])) {
                  foreach ($pn_cookies_manager_input['radio_options'] as $option) {
                    if ($current_value === $option['value']) {
                      ?>
                        <span class="pn-cookies-manager-radio-selected"><?php echo esc_html($option['label']); ?></span>
                      <?php
                    }
                  }
                }
                break;

              case 'color':
                ?>
                  <div class="pn-cookies-manager-color-display">
                    <span class="pn-cookies-manager-color-preview" style="background-color: <?php echo esc_attr($current_value); ?>"></span>
                    <span class="pn-cookies-manager-color-value"><?php echo esc_html($current_value); ?></span>
                  </div>
                <?php
                break;

              default:
                ?>
                  <span class="pn-cookies-manager-text-value"><?php echo esc_html($current_value); ?></span>
                <?php
                break;
            }
            break;

          case 'select':
            if (!empty($pn_cookies_manager_input['options']) && is_array($pn_cookies_manager_input['options'])) {
              if (array_key_exists('multiple', $pn_cookies_manager_input) && $pn_cookies_manager_input['multiple']) {
                // Handle multiple select
                $selected_values = is_array($current_value) ? $current_value : array();
                if (!empty($selected_values)) {
                  ?>
                  <div class="pn-cookies-manager-select-values pn-cookies-manager-select-values-column">
                    <?php foreach ($selected_values as $value): ?>
                      <?php if (isset($pn_cookies_manager_input['options'][$value])): ?>
                        <div class="pn-cookies-manager-select-value-item"><?php echo esc_html($pn_cookies_manager_input['options'][$value]); ?></div>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </div>
                  <?php
                }
              } else {
                // Handle single select
                $current_value = is_scalar($current_value) ? (string)$current_value : '';
                if (isset($pn_cookies_manager_input['options'][$current_value])) {
                  ?>
                  <span class="pn-cookies-manager-select-value"><?php echo esc_html($pn_cookies_manager_input['options'][$current_value]); ?></span>
                  <?php
                }
              }
            }
            break;

          case 'textarea':
            ?>
              <div class="pn-cookies-manager-textarea-value"><?php echo wp_kses_post(nl2br($current_value)); ?></div>
            <?php
            break;
          case 'image':
            if (!empty($current_value)) {
              $image_ids = is_array($current_value) ? $current_value : explode(',', $current_value);
              ?>
                <div class="pn-cookies-manager-image-gallery">
                  <?php foreach ($image_ids as $image_id): ?>
                    <div class="pn-cookies-manager-image-item">
                      <?php echo wp_get_attachment_image($image_id, 'medium'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core returns escaped image markup. ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php
            } else {
              ?>
                <span class="pn-cookies-manager-no-image"><?php esc_html_e('No images uploaded', 'pn-cookies-manager'); ?></span>
              <?php
            }
            break;
          case 'editor':
            ?>
              <div class="pn-cookies-manager-editor-content"><?php echo wp_kses_post($current_value); ?></div>
            <?php
            break;
          case 'html':
            if (!empty($pn_cookies_manager_input['html_content'])) {
              ?>
                <div class="pn-cookies-manager-html-content"><?php echo wp_kses_post(do_shortcode($pn_cookies_manager_input['html_content'])); ?></div>
              <?php
            }
            break;
          case 'html_multi':
            switch ($pn_cookies_manager_type) {
              case 'user':
                $html_multi_fields_length = !empty(get_user_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true)) ? count(get_user_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true)) : 0;
                break;
              case 'post':
                $html_multi_fields_length = !empty(get_post_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true)) ? count(get_post_meta($pn_cookies_manager_id, $pn_cookies_manager_input['html_multi_fields'][0]['id'], true)) : 0;
                break;
              case 'option':
                $html_multi_fields_length = !empty(get_option($pn_cookies_manager_input['html_multi_fields'][0]['id'])) ? count(get_option($pn_cookies_manager_input['html_multi_fields'][0]['id'])) : 0;
            }

            ?>
              <div class="pn-cookies-manager-html-multi-content">
                <?php if ($html_multi_fields_length): ?>
                  <?php foreach (range(0, ($html_multi_fields_length - 1)) as $length_index): ?>
                    <div class="pn-cookies-manager-html-multi-group pn-cookies-manager-display-table pn-cookies-manager-width-100-percent">
                      <?php foreach ($pn_cookies_manager_input['html_multi_fields'] as $index => $html_multi_field): ?>
                          <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-60-percent">
                            <label><?php echo esc_html($html_multi_field['label']); ?></label>
                          </div>

                          <div class="pn-cookies-manager-display-inline-table pn-cookies-manager-width-40-percent">
                            <?php self::pn_cookies_manager_input_display($html_multi_field, $pn_cookies_manager_type, $pn_cookies_manager_id, 1, $length_index); ?>
                          </div>
                      <?php endforeach ?>
                    </div>
                  <?php endforeach ?>
                <?php endif; ?>
              </div>
            <?php
            break;
        }
        ?>
      </div>
    <?php
  }

  public static function pn_cookies_manager_sanitizer($value, $node = '', $type = '', $field_config = []) {
    // Scalar fields (e.g. the html_multi subfields of the cookie
    // registry) must never be sanitized from an array: the string
    // sanitizers below would raise "Array to string conversion"
    // warnings and could persist the literal text "Array". Only
    // multiple selects legitimately sanitize an array, as a whole.
    if (is_array($value) && !($node === 'select' && $type === 'select-multiple')) {
      return '';
    }

    // Use the new validation system
    $result = PN_COOKIES_MANAGER_Validation::pn_cookies_manager_validate_and_sanitize($value, $node, $type, $field_config);
    
    // If validation failed, return empty value and log the error
    if (is_wp_error($result)) {
        return '';
    }
    
    return $result;
  }
}