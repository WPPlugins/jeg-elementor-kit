(function($) {
  'use strict';

  window.jkitdashboard = window.jkitdashboard || {}

  window.jkitdashboard = {
    init: function(container) {
      var base = this;
      base.xhr = null;

      if (container === undefined) {
        base.container = $('body')
      } else {
        base.container = container
      }

      Notiflix.Notify.Init({ position: "right-bottom" });
      base.button_save = base.container.find('.jkit-dashboard-body-wrap .jkit-form-submit>button');

      base.container.find('.jkit-form-content').on('click', function(e) {
        e.preventDefault();

        var tab = $(this).parents('.jkit-form-tab ');

        if (tab.hasClass('collapse')) {
          tab.removeClass('collapse');
        } else {
          tab.addClass('collapse');
        }
      });

      base.container.find('#jkit-user-data-form').on('submit', function(e) {
        e.preventDefault();

        var formData = {
          'mailchimp_api': $('input[name="data[mailchimp][api_key]"]').val(),
        };

        base.button_save.addClass('saving');

        $.ajax({
            type: 'POST',
            url: jkit_ajax_url,
            data: {
              form_data: formData,
              action: 'save_user_data',
              nonce: jkit_nonce
            },
            dataType: 'json',
            encode: true
          })
          .done(function(data) {
            Notiflix.Notify.Success(data.message);
            base.button_save.removeClass('saving');
          })
          .fail(function() {
            Notiflix.Notify.Failure(jkit_dashboard_localize.save_failed);
            base.button_save.removeClass('saving');
          });
      });
    }
  }

  $(document).on('ready', function() {
    window.jkitdashboard.init()
  })
})(jQuery);