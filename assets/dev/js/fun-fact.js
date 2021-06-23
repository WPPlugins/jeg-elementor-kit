class JKitFunFact extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-fun-fact',
                number: '.number'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $number: this.$element.find(selectors.number),
        };
    }

    bindEvents() {
        this.onLoadElement()
    }

    onLoadElement() {
        this.countNumber()
        jQuery(window).on('scroll', this.countNumber.bind(this))
    }

    countNumber() {
        const el = this.elements.$number

        if (this.onScreen() && !el.hasClass('loaded')) {
            el.prop('Counter', 0).animate({
                Counter: el.data('value')
            }, {
                duration: el.data('animation-duration'),
                easing: 'swing',
                step: function(now) {
                    el.text(Math.ceil(now).toLocaleString())
                },
                complete: function() {
                    el.text(el.data('value').toLocaleString())
                }
            })
            el.addClass('loaded')
        }
    }

    onScreen() {
        const windowBottomEdge = jQuery(window).scrollTop() + jQuery(window).height(),
            elementTopEdge = this.elements.$wrapper.offset().top

        return elementTopEdge <= windowBottomEdge;
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitFunFact, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_fun_fact.default', addHandler);
});