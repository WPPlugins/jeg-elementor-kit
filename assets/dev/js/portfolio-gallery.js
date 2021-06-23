class JKitPortfolioGallery extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-portfolio-gallery',
                row_items: '.row-item',
                gallery_items: '.gallery-items',
                image_items: '.image-item',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $row_items: this.$element.find(selectors.row_items),
            $gallery_items: this.$element.find(selectors.gallery_items),
            $image_items: this.$element.find(selectors.image_items),
        };
    }

    bindEvents() {
        this.onRenderInit()
        this.onClickHover()
    }

    onRenderInit() {
        const $this = this,
            row_items = $this.elements.$row_items,
            image_items = $this.elements.$image_items

        jQuery(row_items.get().reverse()).each(function() {
            if (jQuery(this).hasClass('current-item')) {
                row_items.removeClass('current-item')
                jQuery(this).addClass('current-item')
            }
        })

        jQuery(image_items.get().reverse()).each(function() {
            if (jQuery(this).hasClass('current-item')) {
                image_items.removeClass('current-item')
                jQuery(this).addClass('current-item')
            }
        })
    }

    onClickHover() {
        const $this = this,
            wrapper = $this.elements.$wrapper,
            row_items = $this.elements.$row_items

        if (wrapper.hasClass('on-click')) {
            row_items.each(function() {
                jQuery(this).on({
                    click: function() {
                        row_items.removeClass('current-item')
                        jQuery(this).addClass('current-item')
                        $this.onShowImage(jQuery(this).data('tab'))
                    },
                })
            })
        }

        if (wrapper.hasClass('on-hover')) {
            row_items.each(function() {
                jQuery(this).on({
                    mouseenter: function() {
                        row_items.removeClass('current-item')
                        jQuery(this).addClass('current-item')
                        $this.onShowImage(jQuery(this).data('tab'))
                    },
                })
            })
        }
    }

    onShowImage(id) {
        this.elements.$image_items.removeClass('current-item')
        this.elements.$gallery_items.find('#' + id).addClass('current-item')
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitPortfolioGallery, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_portfolio_gallery.default', addHandler);
});