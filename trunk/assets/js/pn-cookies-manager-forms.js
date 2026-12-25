(function($) {
  'use strict';

  $(document).ready(function() {
    if ($('.pn-cookies-manager-password-checker').length) {
      var pass_view_state = false;

      function pn_cookies_manager_pass_check_strength(pass) {
        var strength = 0;
        var password = $('.pn-cookies-manager-password-strength');
        var low_upper_case = password.closest('.pn-cookies-manager-password-checker').find('.low-upper-case i');
        var number = password.closest('.pn-cookies-manager-password-checker').find('.one-number i');
        var special_char = password.closest('.pn-cookies-manager-password-checker').find('.one-special-char i');
        var eight_chars = password.closest('.pn-cookies-manager-password-checker').find('.eight-character i');

        //If pass contains both lower and uppercase characters
        if (pass.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
          strength += 1;
          low_upper_case.text('task_alt');
        } else {
          low_upper_case.text('radio_button_unchecked');
        }

        //If it has numbers and characters
        if (pass.match(/([0-9])/)) {
          strength += 1;
          number.text('task_alt');
        } else {
          number.text('radio_button_unchecked');
        }

        //If it has one special character
        if (pass.match(/([!,%,&,@,#,$,^,*,?,_,~,|,¬,+,ç,-,€])/)) {
          strength += 1;
          special_char.text('task_alt');
        } else {
          special_char.text('radio_button_unchecked');
        }

        //If pass is greater than 7
        if (pass.length > 7) {
          strength += 1;
          eight_chars.text('task_alt');
        } else {
          eight_chars.text('radio_button_unchecked');
        }

        // If value is less than 2
        if (strength < 2) {
          $('.pn-cookies-manager-password-strength-bar').removeClass('pn-cookies-manager-progress-bar-warning pn-cookies-manager-progress-bar-success').addClass('pn-cookies-manager-progress-bar-danger').css('width', '10%');
        } else if (strength == 3) {
          $('.pn-cookies-manager-password-strength-bar').removeClass('pn-cookies-manager-progress-bar-success pn-cookies-manager-progress-bar-danger').addClass('pn-cookies-manager-progress-bar-warning').css('width', '60%');
        } else if (strength == 4) {
          $('.pn-cookies-manager-password-strength-bar').removeClass('pn-cookies-manager-progress-bar-warning pn-cookies-manager-progress-bar-danger').addClass('pn-cookies-manager-progress-bar-success').css('width', '100%');
        }
      }

      $(document).on('click', '.pn-cookies-manager-show-pass', function(e){
        e.preventDefault();
        var pn_cookies_manager_btn = $(this);
        var password_input = pn_cookies_manager_btn.siblings('.pn-cookies-manager-password-strength');

        if (pass_view_state) {
          password_input.attr('type', 'password');
          pn_cookies_manager_btn.find('i').text('visibility');
          pass_view_state = false;
        } else {
          password_input.attr('type', 'text');
          pn_cookies_manager_btn.find('i').text('visibility_off');
          pass_view_state = true;
        }
      });

      $(document).on('keyup', ('.pn-cookies-manager-password-strength'), function(e){
        pn_cookies_manager_pass_check_strength($('.pn-cookies-manager-password-strength').val());

        if (!$('#pn-cookies-manager-popover-pass').is(':visible')) {
          $('#pn-cookies-manager-popover-pass').fadeIn('slow');
        }

        if (!$('.pn-cookies-manager-show-pass').is(':visible')) {
          $('.pn-cookies-manager-show-pass').fadeIn('slow');
        }
      });
    }
    
    $(document).on('mouseover', '.pn-cookies-manager-input-star', function(e){
      if (!$(this).closest('.pn-cookies-manager-input-stars').hasClass('clicked')) {
        $(this).text('star');
        $(this).prevAll('.pn-cookies-manager-input-star').text('star');
      }
    });

    $(document).on('mouseout', '.pn-cookies-manager-input-stars', function(e){
      if (!$(this).hasClass('clicked')) {
        $(this).find('.pn-cookies-manager-input-star').text('star_border');
      }
    });

    $(document).on('click', '.pn-cookies-manager-input-star', function(e){
      e.preventDefault();
      e.stopPropagation();
      e.stopImmediatePropagation();

      $(this).closest('.pn-cookies-manager-input-stars').addClass('clicked');
      $(this).closest('.pn-cookies-manager-input-stars').find('.pn-cookies-manager-input-star').text('star_border');
      $(this).text('star');
      $(this).prevAll('.pn-cookies-manager-input-star').text('star');
      $(this).closest('.pn-cookies-manager-input-stars').siblings('.pn-cookies-manager-input-hidden-stars').val($(this).prevAll('.pn-cookies-manager-input-star').length + 1);
    });

    $(document).on('change', '.pn-cookies-manager-input-hidden-stars', function(e){
      $(this).siblings('.pn-cookies-manager-input-stars').find('.pn-cookies-manager-input-star').text('star_border');
      $(this).siblings('.pn-cookies-manager-input-stars').find('.pn-cookies-manager-input-star').slice(0, $(this).val()).text('star');
    });

    // Register event listener unconditionally (delegated events work for dynamic content)
    $(document).on('change', '.pn-cookies-manager-field[data-pn-cookies-manager-parent~="this"]', function(e) {
      pn_cookies_manager_form_update();
    });

    // Call form update on document ready if fields exist
    if ($('.pn-cookies-manager-field[data-pn-cookies-manager-parent]').length) {
      pn_cookies_manager_form_update();
    }

    if ($('.pn-cookies-manager-html-multi-group').length) {
      $(document).on('click', '.pn-cookies-manager-html-multi-remove-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var pn_cookies_manager_users_btn = $(this);

        if (pn_cookies_manager_users_btn.closest('.pn-cookies-manager-html-multi-wrapper').find('.pn-cookies-manager-html-multi-group').length > 1) {
          $(this).closest('.pn-cookies-manager-html-multi-group').remove();
        } else {
          $(this).closest('.pn-cookies-manager-html-multi-group').find('input, select, textarea').val('');
        }
      });

      $(document).on('click', '.pn-cookies-manager-html-multi-add-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        $(this).closest('.pn-cookies-manager-html-multi-wrapper').find('.pn-cookies-manager-html-multi-group:first').clone().insertAfter($(this).closest('.pn-cookies-manager-html-multi-wrapper').find('.pn-cookies-manager-html-multi-group:last'));
        $(this).closest('.pn-cookies-manager-html-multi-wrapper').find('.pn-cookies-manager-html-multi-group:last').find('input, select, textarea').val('');

        $(this).closest('.pn-cookies-manager-html-multi-wrapper').find('.pn-cookies-manager-input-range').each(function(index, element) {
          $(this).siblings('.pn-cookies-manager-input-range-output').html($(this).val());
        });
      });

      // Move up button
      $(document).on('click', '.pn-cookies-manager-html-multi-move-up', function (e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var $group = $(this).closest('.pn-cookies-manager-html-multi-group');
        var $prev = $group.prev('.pn-cookies-manager-html-multi-group');

        if ($prev.length) {
          $group.insertBefore($prev);
          pn_cookies_manager_get_main_message(pn_cookies_manager_i18n.ordered_element);
        }
      });

      // Move down button
      $(document).on('click', '.pn-cookies-manager-html-multi-move-down', function (e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var $group = $(this).closest('.pn-cookies-manager-html-multi-group');
        var $next = $group.next('.pn-cookies-manager-html-multi-group');

        if ($next.length) {
          $group.insertAfter($next);
          pn_cookies_manager_get_main_message(pn_cookies_manager_i18n.ordered_element);
        }
      });

      $('.pn-cookies-manager-html-multi-wrapper').sortable({handle: '.pn-cookies-manager-multi-sorting'});

      $(document).on('sortstop', '.pn-cookies-manager-html-multi-wrapper', function(event, ui){
        pn_cookies_manager_get_main_message(pn_cookies_manager_i18n.ordered_element);
      });
    }

    if ($('.pn-cookies-manager-input-range').length) {
      $('.pn-cookies-manager-input-range').each(function(index, element) {
        $(this).siblings('.pn-cookies-manager-input-range-output').html($(this).val());
      });

      $(document).on('input', '.pn-cookies-manager-input-range', function(e) {
        $(this).siblings('.pn-cookies-manager-input-range-output').html($(this).val());
      });
    }

    // Upload fields (Forms media fields and raw file inputs): intuitive drop
    // zone, drag and drop, and per-file rows with minimalist icon actions.
    {
      var pn_cookies_manager_upload_types = {
        image: {btn: 'pn-cookies-manager-image-btn', library: 'image', select: 'select_image', select_multiple: 'select_images'},
        video: {btn: 'pn-cookies-manager-video-btn', library: 'video', select: 'select_video', select_multiple: 'select_videos'},
        audio: {btn: 'pn-cookies-manager-audio-btn', library: 'audio', select: 'select_audio', select_multiple: 'select_audios'},
        file: {btn: 'pn-cookies-manager-file-btn', library: null, select: 'select_file', select_multiple: 'select_files'}
      };

      function pn_cookies_manager_upload_escape_html(text) {
        return $('<div>').text(text == null ? '' : String(text)).html();
      }

      function pn_cookies_manager_upload_escape_attr(text) {
        return pn_cookies_manager_upload_escape_html(text).replace(/"/g, '&quot;');
      }

      function pn_cookies_manager_upload_format_size(bytes) {
        if (bytes === null || bytes === undefined || bytes === '' || isNaN(bytes)) {
          return '';
        }
        var units = ['B', 'KB', 'MB', 'GB', 'TB'];
        var i = 0;
        bytes = parseFloat(bytes);
        while (bytes >= 1024 && i < units.length - 1) {
          bytes = bytes / 1024;
          i++;
        }
        return (i === 0 ? bytes : bytes.toFixed(1)) + ' ' + units[i];
      }

      function pn_cookies_manager_upload_icon(mime, type) {
        if (mime) {
          if (mime.indexOf('video/') === 0) { return 'movie'; }
          if (mime.indexOf('audio/') === 0) { return 'audiotrack'; }
          if (mime.indexOf('image/') === 0) { return 'image'; }
          if (mime === 'application/pdf') { return 'picture_as_pdf'; }
        }
        if (type === 'video') { return 'movie'; }
        if (type === 'audio') { return 'audiotrack'; }
        if (type === 'image') { return 'image'; }
        return 'insert_drive_file';
      }

      function pn_cookies_manager_upload_row(block, attachment) {
        var type = block.attr('data-pn-cookies-manager-upload-type');
        var icon_html;
        if (type === 'image' && attachment.thumb) {
          icon_html = '<img class="pn-cookies-manager-upload-item-thumb" src="' + pn_cookies_manager_upload_escape_attr(attachment.thumb) + '" alt="">';
        } else {
          icon_html = '<i class="material-icons-outlined" aria-hidden="true">' + pn_cookies_manager_upload_icon(attachment.mime, type) + '</i>';
        }
        var remove_label = (pn_cookies_manager_i18n.upload_remove || 'Remove') + (attachment.name ? ': ' + attachment.name : '');
        return '<div class="pn-cookies-manager-upload-item" data-pn-cookies-manager-upload-id="' + pn_cookies_manager_upload_escape_attr(attachment.id) + '">' +
          '<span class="pn-cookies-manager-upload-item-icon">' + icon_html + '</span>' +
          '<span class="pn-cookies-manager-upload-item-meta">' +
            '<span class="pn-cookies-manager-upload-item-name">' + pn_cookies_manager_upload_escape_html(attachment.name) + '</span>' +
            (attachment.size ? '<span class="pn-cookies-manager-upload-item-size">' + pn_cookies_manager_upload_escape_html(attachment.size) + '</span>' : '') +
          '</span>' +
          '<button type="button" class="pn-cookies-manager-upload-remove pn-cookies-manager-tooltip" data-pn-cookies-manager-upload-remove title="' + pn_cookies_manager_upload_escape_attr(remove_label) + '" aria-label="' + pn_cookies_manager_upload_escape_attr(remove_label) + '"><i class="material-icons-outlined" aria-hidden="true">close</i></button>' +
        '</div>';
      }

      function pn_cookies_manager_upload_tooltips(block) {
        if ($.fn.tooltipster) {
          block.find('.pn-cookies-manager-tooltip').tooltipster({maxWidth: 300, delayTouch: [0, 4000], customClass: 'pn-cookies-manager-tooltip'});
        }
      }

      function pn_cookies_manager_upload_zone_label(block, has_files) {
        var zone = block.find('.pn-cookies-manager-upload-zone');
        var label = has_files ? zone.attr('data-pn-cookies-manager-upload-edit') : zone.attr('data-pn-cookies-manager-upload-add');
        zone.find('.pn-cookies-manager-upload-zone-label').text(label);
        zone.attr('aria-label', label);
      }

      function pn_cookies_manager_upload_sync(block) {
        var ids = [];
        block.find('.pn-cookies-manager-upload-item').each(function() {
          var id = $(this).attr('data-pn-cookies-manager-upload-id');
          if (id) {
            ids.push(id);
          }
        });
        block.find('.pn-cookies-manager-upload-value').val(ids.join(',')).trigger('change');
        pn_cookies_manager_upload_zone_label(block, ids.length > 0);
      }

      function pn_cookies_manager_upload_open_frame(block) {
        var type = block.attr('data-pn-cookies-manager-upload-type');
        var config = pn_cookies_manager_upload_types[type];
        if (!config || typeof wp === 'undefined' || !wp.media) {
          return;
        }
        var multiple = block.attr('data-pn-cookies-manager-upload-multiple') === 'true';
        var frame_config = {
          title: multiple ? pn_cookies_manager_i18n[config.select_multiple] : pn_cookies_manager_i18n[config.select],
          multiple: multiple
        };
        if (config.library) {
          frame_config.library = {type: config.library};
        }
        var upload_frame = wp.media(frame_config);
        upload_frame.states.add([
          new wp.media.controller.Library({
            id: 'post-gallery',
            title: multiple ? pn_cookies_manager_i18n[config.select_multiple] : pn_cookies_manager_i18n[config.select],
            priority: 20,
            toolbar: 'main-gallery',
            filterable: 'uploaded',
            library: wp.media.query(frame_config.library),
            multiple: multiple ? 'reset' : 'false',
            editable: true,
            allowLocalEdits: true,
            displaySettings: true,
            displayUserSettings: true
          })
        ]);
        upload_frame.on('select', function() {
          var attachments = upload_frame.state().get('selection').toJSON();
          var list = block.find('.pn-cookies-manager-upload-list');
          list.html('');
          $.each(attachments, function(index, attachment) {
            var thumb = '';
            if (attachment.sizes && attachment.sizes.thumbnail) {
              thumb = attachment.sizes.thumbnail.url;
            } else if (attachment.sizes && attachment.sizes.medium) {
              thumb = attachment.sizes.medium.url;
            }
            list.append(pn_cookies_manager_upload_row(block, {
              id: attachment.id,
              name: attachment.title || attachment.filename || '',
              mime: attachment.mime || '',
              size: attachment.filesizeHumanReadable || pn_cookies_manager_upload_format_size(attachment.filesize),
              thumb: thumb
            }));
          });
          pn_cookies_manager_upload_sync(block);
          pn_cookies_manager_upload_tooltips(block);
        });
        upload_frame.open();
      }

      function pn_cookies_manager_upload_set_waiting(block, waiting) {
        var loader = block.find('.pn-cookies-manager-waiting');
        if (waiting) {
          loader.removeClass('pn-cookies-manager-display-none').addClass('pn-cookies-manager-display-block');
          block.addClass('pn-cookies-manager-upload-uploading');
        } else {
          loader.addClass('pn-cookies-manager-display-none').removeClass('pn-cookies-manager-display-block');
          block.removeClass('pn-cookies-manager-upload-uploading');
        }
      }

      function pn_cookies_manager_upload_send(block, files) {
        if (typeof wpApiSettings === 'undefined' || !wpApiSettings.nonce || !wpApiSettings.root) {
          // No REST credentials on this screen: fall back to the media frame,
          // which has its own drag and drop uploader.
          pn_cookies_manager_upload_open_frame(block);
          return;
        }
        var multiple = block.attr('data-pn-cookies-manager-upload-multiple') === 'true';
        var list = block.find('.pn-cookies-manager-upload-list');
        var queue = Array.prototype.slice.call(files);
        if (!multiple) {
          queue = queue.slice(0, 1);
          list.html('');
        }
        pn_cookies_manager_upload_set_waiting(block, true);
        var upload_next = function() {
          if (!queue.length) {
            pn_cookies_manager_upload_set_waiting(block, false);
            pn_cookies_manager_upload_sync(block);
            pn_cookies_manager_upload_tooltips(block);
            return;
          }
          var file = queue.shift();
          var form_data = new FormData();
          form_data.append('file', file, file.name);
          $.ajax({
            url: wpApiSettings.root + 'wp/v2/media',
            method: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            beforeSend: function(xhr) {
              xhr.setRequestHeader('X-WP-Nonce', wpApiSettings.nonce);
            }
          }).done(function(response) {
            var thumb = '';
            if (response.media_details && response.media_details.sizes && response.media_details.sizes.thumbnail) {
              thumb = response.media_details.sizes.thumbnail.source_url;
            }
            list.append(pn_cookies_manager_upload_row(block, {
              id: response.id,
              name: (response.title && response.title.rendered) || response.slug || file.name,
              mime: response.mime_type || file.type || '',
              size: pn_cookies_manager_upload_format_size(response.media_details ? response.media_details.filesize : file.size),
              thumb: thumb
            }));
            upload_next();
          }).fail(function() {
            pn_cookies_manager_upload_set_waiting(block, false);
            pn_cookies_manager_upload_sync(block);
            if (typeof pn_cookies_manager_get_main_message === 'function') {
              pn_cookies_manager_get_main_message(pn_cookies_manager_i18n.an_error_has_occurred);
            }
          });
        };
        upload_next();
      }

      function pn_cookies_manager_upload_raw_render(block) {
        var input = block.find('.pn-cookies-manager-upload-native').get(0);
        var list = block.find('.pn-cookies-manager-upload-list');
        list.html('');
        if (input && input.files && input.files.length) {
          var file = input.files[0];
          list.append(pn_cookies_manager_upload_row(block, {
            id: '',
            name: file.name,
            mime: file.type || '',
            size: pn_cookies_manager_upload_format_size(file.size),
            thumb: ''
          }));
          pn_cookies_manager_upload_tooltips(block);
        }
        pn_cookies_manager_upload_zone_label(block, list.find('.pn-cookies-manager-upload-item').length > 0);
      }

      $(document).on('click', '.pn-cookies-manager-image-btn, .pn-cookies-manager-video-btn, .pn-cookies-manager-audio-btn, .pn-cookies-manager-file-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        var block = $(this).closest('.pn-cookies-manager-upload');
        if (!block.length || block.hasClass('pn-cookies-manager-upload-disabled')) {
          return;
        }
        pn_cookies_manager_upload_open_frame(block);
      });

      $(document).on('click', '.pn-cookies-manager-upload-raw-zone', function() {
        var block = $(this).closest('.pn-cookies-manager-upload');
        if (block.hasClass('pn-cookies-manager-upload-disabled')) {
          return;
        }
        block.find('.pn-cookies-manager-upload-native').trigger('click');
      });

      $(document).on('change', '.pn-cookies-manager-upload-native', function() {
        pn_cookies_manager_upload_raw_render($(this).closest('.pn-cookies-manager-upload'));
      });

      $(document).on('click', '[data-pn-cookies-manager-upload-remove]', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var block = $(this).closest('.pn-cookies-manager-upload');
        var item = $(this).closest('.pn-cookies-manager-upload-item');
        if (block.hasClass('pn-cookies-manager-upload-raw')) {
          block.find('.pn-cookies-manager-upload-native').val('');
          item.remove();
          pn_cookies_manager_upload_zone_label(block, false);
        } else {
          item.remove();
          pn_cookies_manager_upload_sync(block);
        }
      });

      $(document).on('keydown', '.pn-cookies-manager-upload-zone', function(e) {
        if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
          e.preventDefault();
          $(this).trigger('click');
        }
      });

      $(document).on('dragenter dragover', '.pn-cookies-manager-upload-zone', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('pn-cookies-manager-upload-dragover');
      });

      $(document).on('dragleave', '.pn-cookies-manager-upload-zone', function(e) {
        if (e.relatedTarget && $.contains(this, e.relatedTarget)) {
          return;
        }
        $(this).removeClass('pn-cookies-manager-upload-dragover');
      });

      $(document).on('drop', '.pn-cookies-manager-upload-zone', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var zone = $(this);
        zone.removeClass('pn-cookies-manager-upload-dragover');
        var block = zone.closest('.pn-cookies-manager-upload');
        if (block.hasClass('pn-cookies-manager-upload-disabled')) {
          return;
        }
        var transfer = e.originalEvent ? e.originalEvent.dataTransfer : null;
        if (!transfer || !transfer.files || !transfer.files.length) {
          return;
        }
        if (block.hasClass('pn-cookies-manager-upload-raw')) {
          var input = block.find('.pn-cookies-manager-upload-native').get(0);
          try {
            input.files = transfer.files;
          } catch (err) {}
          pn_cookies_manager_upload_raw_render(block);
        } else {
          pn_cookies_manager_upload_send(block, transfer.files);
        }
      });
    }




  });

  $(document).on('click', '.pn-cookies-manager-toggle', function(e) {
    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();

    var pn_cookies_manager_toggle = $(this);

    if (pn_cookies_manager_toggle.find('i').length) {
      if (pn_cookies_manager_toggle.siblings('.pn-cookies-manager-toggle-content').is(':visible')) {
        pn_cookies_manager_toggle.find('i').text('add');
      } else {
        pn_cookies_manager_toggle.find('i').text('clear');
      }
    }

    pn_cookies_manager_toggle.siblings('.pn-cookies-manager-toggle-content').fadeToggle();
  });
  $(document).on('click', '.pn-cookies-manager-assign-role-btn, .pn-cookies-manager-remove-role-btn', function (e) {
    e.preventDefault(); e.stopPropagation();
    var $button = $(this), isAssign = $button.hasClass('pn-cookies-manager-assign-role-btn');
    var inputId = $button.data('input-id'), $select = $('#pn_cookies_manager_user_select_' + inputId);
    var $nonce = $button.closest('.pn-cookies-manager-role-actions').find('.pn-cookies-manager-role-nonce');
    var selectedUsers = $select.val();
    if (!selectedUsers || selectedUsers.length === 0) { showPnCookiesManagerRoleMessage('Please select at least one user', 'error'); return; }
    $button.prop('disabled', true);
    $.ajax({
      url: pn_cookies_manager_ajax.ajax_url, type: 'POST',
      data: { action: 'pn_cookies_manager_ajax', pn_cookies_manager_ajax_type: 'pn_cookies_manager_assign_role', pn_cookies_manager_ajax_nonce: $('#pn_cookies_manager_nonce').val(), pn_cookies_manager_role_nonce: $nonce.val(), user_ids: selectedUsers, role: $select.data('role'), action_type: isAssign ? 'assign' : 'remove' },
      success: function (response) {
        try { var data = typeof response === 'string' ? JSON.parse(response) : response;
          if (data.success) { showPnCookiesManagerRoleMessage(data.message, 'success'); $select.find('option:selected').each(function () { var $option = $(this); if (isAssign) { if (!$option.text().includes('✓')) { $option.text($option.text() + ' ✓'); $option.attr('data-has-role', 'true'); } } else { $option.text($option.text().replace(' ✓', '')); $option.removeAttr('data-has-role'); } }); $select.val(null).trigger('change'); setTimeout(function () { location.reload(); }, 1500); }
          else { showPnCookiesManagerRoleMessage(data.message || data.error_content || 'An error occurred', 'error'); }
        } catch (e) { showPnCookiesManagerRoleMessage('Error parsing server response', 'error'); }
      },
      error: function () { showPnCookiesManagerRoleMessage('Connection error. Please try again.', 'error'); },
      complete: function () { $button.prop('disabled', false); }
    });
  });
  $(document).on('mousedown', '.pn-cookies-manager-user-role-select', function (e) { e.stopPropagation(); });
  function showPnCookiesManagerRoleMessage(message, type) {
    var $message = $('.pn-cookies-manager-role-message');
    var className = type === 'error' ? 'pn-cookies-manager-color-red' : 'pn-cookies-manager-color-green';
    $message.removeClass('pn-cookies-manager-display-none-soft').html('<p class="' + className + '">' + message + '</p>');
    setTimeout(function () { $message.addClass('pn-cookies-manager-display-none-soft'); }, 5000);
  }
})(jQuery);
