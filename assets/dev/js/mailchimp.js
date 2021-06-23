class JKitMailchimp extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-mailchimp',
                form: '.jkit-mailchimp-form'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $form: this.$element.find(selectors.form)
        };
    }

    bindEvents() {
        this.onSubmit()
    }

    onSubmit() {
        this.elements.$form.on('submit', function(e) {
            e.preventDefault();
            const message = jQuery(this).find('.jkit-mailchimp-message');
            const error_message = jQuery(this).data('error-message');
            const success_message = jQuery(this).data('success-message');
            const data = {
                first_name: jQuery(this).find('input[name="first-name"]').val(),
                last_name: jQuery(this).find('input[name="last-name"]').val(),
                phone: jQuery(this).find('input[name="phone"]').val(),
                email: jQuery(this).find('input[name="email"]').val(),
                list: jQuery(this).data('listed')
            }

            message.removeClass('error success');

            jQuery.ajax({
                    type: 'POST',
                    url: jkit_ajax_url,
                    data: {
                        data: data,
                        action: 'jkit_element_ajax_jkit_mailchimp',
                    },
                    dataType: 'json',
                    encode: true
                })
                .done(function(data) {
                    if (data.status_code >= 400) {
                        message.addClass('error');
                        message.text(data.message);
                    } else {
                        message.addClass('success');
                        message.text(success_message);
                    }
                })
                .fail(function() {
                    message.addClass('error');
                    message.text(error_message);
                });
        });
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitMailchimp, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_mailchimp.default', addHandler);
});