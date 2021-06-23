class JKitSearch extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-search'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper)
        };
    }

    bindEvents() {
        const $this = this,
            wrapper = $this.elements.$wrapper

        wrapper.magnificPopup({
            mainClass: 'mfp-fade jkit-magnific-popup',
            delegate: 'a.jkit-search-modal',
            removalDelay: 500,
            midClick: true,
            showCloseBtn: true,
            closeBtnInside: false,
            prependTo: wrapper,
            type: "inline",
            fixedContentPos: true,
            fixedBgPos: true,
            overflowY: "auto"
        })
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitSearch, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_search.default', addHandler);
});