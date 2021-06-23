class JKitTeam extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-team',
                close_modal: '.team-modal-close'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $close_modal: this.$element.find(selectors.close_modal)
        };
    }

    bindEvents() {
        this.onClick()
    }

    onClick() {
        const $this = this,
            wrapper = $this.elements.$wrapper,
            close_modal = $this.elements.$close_modal

        wrapper.magnificPopup({
            delegate: 'a.jkit-team-modal',
            removalDelay: 500,
            callbacks: {
                beforeOpen: function() {
                    this.st.mainClass = this.st.el.attr('data-effect')
                }
            },
            midClick: true,
            showCloseBtn: false,
            prependTo: wrapper,
            type: "inline",
            fixedContentPos: true,
            fixedBgPos: true,
            overflowY: "auto"
        })

        close_modal.on('click', function(e) {
            e.preventDefault()
            jQuery.magnificPopup.close()
        })
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitTeam, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_team.default', addHandler);
});