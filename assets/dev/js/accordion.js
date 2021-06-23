class JKitAccordion extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-accordion',
                cards: '.card-wrapper'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $cards: this.$element.find(selectors.cards),
        };
    }

    bindEvents() {
        this.onClick()
    }

    onClick() {
        this.elements.$cards.each(function() {
            jQuery(this).on('click', function(e) {
                e.preventDefault()
                if (jQuery(this).hasClass('expand')) {
                    jQuery(this).find('.card-expand').slideUp()
                    jQuery(this).removeClass('expand')
                } else {
                    jQuery(this).parent().find('.card-expand').slideUp()
                    jQuery(this).parent().find('.card-wrapper').removeClass('expand')
                    jQuery(this).addClass('expand')
                    jQuery(this).find('.card-expand').slideDown()
                }
            })
        })
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitAccordion, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_accordion.default', addHandler);
});