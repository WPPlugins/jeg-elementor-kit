class JKitProgressBar extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-progress-bar',
                skill: '.skill-track',
                number: '.number-percentage'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $skill: this.$element.find(selectors.skill),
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
        const number = this.elements.$number,
            skill = this.elements.$skill

        if (this.onScreen() && !number.hasClass('loaded')) {
            number.prop('Counter', 0).animate({
                Counter: number.data('value')
            }, {
                duration: number.data('animation-duration'),
                easing: 'swing',
                step: function(now) {
                    number.text(Math.ceil(now).toString() + '%')
                    skill.css('width', now.toString() + '%')
                }
            })
            number.addClass('loaded')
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
        elementorFrontend.elementsHandler.addHandler(JKitProgressBar, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_progress_bar.default', addHandler);
});