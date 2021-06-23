class JKitTabs extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-tabs',
                tab: 'li.tab-nav',
                content: '.tab-content-list'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $tab: this.$element.find(selectors.tab),
            $content: this.$element.find(selectors.content)
        };
    }

    bindEvents() {
        const $this = this;

        $this.elements.$tab.on('click', function() {
            const tab_id = jQuery(this).data('tab');

            $this.elements.$tab.removeClass('active');
            jQuery(this).addClass('active');

            $this.elements.$content.find('.tab-content').removeClass('active');
            $this.elements.$content.find('.' + tab_id).addClass('active');
        });
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitTabs, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_tabs.default', addHandler);
});