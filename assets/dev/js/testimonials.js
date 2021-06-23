class JKitTestimonials extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-testimonials',
                items: '.testimonials-track',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $items: this.$element.find(selectors.items),
        };
    }

    bindEvents() {
        this.onLoadElement()
    }

    onLoadElement() {
        this.loadCarousel()
    }

    loadCarousel() {
        const id = this.elements.$wrapper.data('id'),
            selectors = this.getSettings('selectors'),
            options = this.elements.$wrapper.data('settings'),
            attr = {
                container: selectors.wrapper + '[data-id="' + id + '"] ' + selectors.items,
                loop: true,
                mouseDrag: true,
                autoplay: options.autoplay,
                autoplayTimeout: options.autoplay_speed,
                autoplayHoverPause: options.autoplay_hover_pause,
                navPosition: 'bottom',
                controlsPosition: options.arrow_position,
                controlsText: [options.navigation_left, options.navigation_right],
                responsiveClass: true,
                responsive: {
                    0: {
                        items: options.items_mobile,
                        gutter: options.margin_mobile
                    },
                    768: {
                        items: options.items_tablet,
                        gutter: options.margin_tablet
                    },
                    1025: {
                        items: options.items,
                        gutter: options.margin
                    }
                }
            }

        tns(attr)
        this.elements.$wrapper.find('button[data-action="stop"]').remove()

        if (!options.show_navigation) {
            this.elements.$wrapper.find('.tns-controls').remove()
        }

        if (!options.show_dots) {
            this.elements.$wrapper.find('.tns-nav').remove()
        }

        if (options.show_navigation) {
            attr.nav = true
            attr.navText = ['<i class="' + options.navigation_left + '" aria-hidden="true"></i>', '<i class="' + options.navigation_right + '" aria-hidden="true"></i>']
        }
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitTestimonials, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_testimonials.default', addHandler);
});