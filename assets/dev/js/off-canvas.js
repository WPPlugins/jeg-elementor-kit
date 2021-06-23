class JKitOffCanvas extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-off-canvas',
                sidebar: '.offcanvas-sidebar',
                hamburger: '.offcanvas-sidebar-button',
                close: '.offcanvas-close-button',
                overlay: '.bg-overlay',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $sidebar: this.$element.find(selectors.sidebar),
            $hamburger: this.$element.find(selectors.hamburger),
            $close: this.$element.find(selectors.close),
            $overlay: this.$element.find(selectors.overlay),
        };
    }

    bindEvents() {
        const $this = this;

        $this.elements.$hamburger.on('click', function() {
            if ($this.elements.$sidebar.hasClass('active')) {
                $this.elements.$sidebar.removeClass('active');
            } else {
                $this.elements.$sidebar.addClass('active');
            }
        });

        $this.elements.$close.on('click', function() {
            $this.elements.$sidebar.removeClass('active');
        });

        $this.elements.$overlay.on('click', function() {
            $this.elements.$sidebar.removeClass('active');
        });
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitOffCanvas, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_off_canvas.default', addHandler);
});