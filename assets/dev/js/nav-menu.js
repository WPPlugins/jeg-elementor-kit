class JKitNavMenu extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-nav-menu',
                container: '.jkit-menu-wrapper',
                open_toggle: '.jkit-hamburger-menu',
                close_toggle: '.jkit-close-menu',
                dropdown_toggle: 'li.menu-item-has-children > a i',
                menu_dropdown: 'li.menu-item-has-children > a',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $container: this.$element.find(selectors.container),
            $open_toggle: this.$element.find(selectors.open_toggle),
            $close_toggle: this.$element.find(selectors.close_toggle),
            $dropdown_toggle: this.$element.find(selectors.dropdown_toggle),
            $menu_dropdown: this.$element.find(selectors.menu_dropdown),
        };
    }

    bindEvents() {
        this.onLoadElement()
    }

    onLoadElement() {
        this.addBodyClass()
        this.addDropdownIcon()
        this.onToogleClick()
    }

    addBodyClass() {
        if (this.elements.$wrapper.length > 0) {
            jQuery('body').addClass('jkit-nav-menu-loaded')
        }
    }

    addDropdownIcon() {
        const $this = this,
            indicator = $this.elements.$wrapper.data('item-indicator'),
            dropdown = $this.elements.$menu_dropdown,
            selectors = this.getSettings('selectors')

        dropdown.each(function() {
            if (jQuery(this).find('i').length == 0) {
                jQuery(this).append(indicator)
            }
        })

        $this.elements.$dropdown_toggle = this.$element.find(selectors.dropdown_toggle)
    }

    onToogleClick() {
        const $this = this,
            wrapper = $this.elements.$wrapper,
            menu_dropdown = $this.elements.$menu_dropdown,
            open_toggle = $this.elements.$open_toggle,
            close_toggle = $this.elements.$close_toggle,
            dropdown_toggle = $this.elements.$dropdown_toggle

        open_toggle.on('click', function(e) {
            e.preventDefault()
            if (($this.elements.$container).hasClass('active')) {
                $this.elements.$container.removeClass('active')
            } else {
                $this.elements.$container.addClass('active')
            }
        })

        close_toggle.on('click', function(e) {
            e.preventDefault()
            $this.elements.$container.removeClass('active')
        })

        if (wrapper.hasClass('submenu-click-title')) {
            menu_dropdown.each(function() {
                jQuery(this).on('click', function(e) {
                    e.preventDefault()
                    const dropdown = jQuery(this).next()

                    if (dropdown.hasClass('dropdown-open')) {
                        dropdown.removeClass('dropdown-open')
                    } else {
                        dropdown.addClass('dropdown-open')
                    }
                })
            })
        } else {
            dropdown_toggle.each(function() {
                jQuery(this).on('click', function(e) {
                    e.preventDefault()
                    const dropdown = jQuery(this).parents('a').next()

                    if (dropdown.hasClass('dropdown-open')) {
                        dropdown.removeClass('dropdown-open')
                    } else {
                        dropdown.addClass('dropdown-open')
                    }
                })
            })
        }
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitNavMenu, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_nav_menu.default', addHandler);
});