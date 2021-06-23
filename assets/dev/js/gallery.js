class JKitGallery extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-gallery',
                grid: '.gallery-items',
                active_label: '.jkit-gallery-control.active',
                filter: '.jkit-gallery-control',
                filter_button: '#search-filter-trigger',
                filter_label: '#search-filter-trigger span',
                filter_list: '.search-filter-controls',
                filter_form: '#jkit-gallery-search-box-input',
                load_more: '.jkit-gallery-load-more',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $grid: this.$element.find(selectors.grid),
            $active_label: this.$element.find(selectors.active_label),
            $filter: this.$element.find(selectors.filter),
            $filter_button: this.$element.find(selectors.filter_button),
            $filter_label: this.$element.find(selectors.filter_label),
            $filter_list: this.$element.find(selectors.filter_list),
            $filter_form: this.$element.find(selectors.filter_form),
            $load_more: this.$element.find(selectors.load_more),
        };
    }

    bindEvents() {
        const $this = this,
            layout = $this.elements.$wrapper.data('grid') == 'masonry' ? 'masonry' : 'fitRows',
            duration = parseFloat(($this.elements.$wrapper.data('animation-duration') / 1000).toFixed(2)).toString() + 's'

        $this.grid = $this.elements.$grid.isotope({
            itemSelector: '.gallery-item-wrap',
            layoutMode: layout,
            transitionDuration: duration,
        })
        $this.grid.imagesLoaded().progress(function() {
            $this.grid.isotope('layout')
        })

        $this.onInitGallery()
        $this.onClickFilterButton()
        $this.onClickLoadMoreButton()
        $this.onFormChange()
    }

    onInitGallery() {
        const $this = this

        $this.elements.$filter.each(function() {
            jQuery(this).on('click', function(e) {
                e.preventDefault()
                const selectors = $this.getSettings('selectors'),
                    filter_value = jQuery(this).data('filter'),
                    filter_label = $this.elements.$filter_label,
                    filter_list = $this.elements.$filter_list,
                    filter_button = $this.elements.$filter_button,
                    filter_form = $this.elements.$filter_form,
                    filter = $this.elements.$filter

                filter.removeClass('active')
                jQuery(this).addClass('active')

                $this.elements.$active_label = $this.$element.find(selectors.active_label)
                $this.grid.isotope({
                    filter: function() {
                        const class_filter = filter_value !== '*' ? filter_value.substring(1) : '*',
                            class_list = jQuery(this).attr('class').split(/\s+/)

                        let check_filter = false

                        if (filter_button.length > 0) {
                            const text = filter_form.val(),
                                name = jQuery(this).find('.item-title').text(),
                                content = jQuery(this).find('.item-content').text()

                            check_filter = class_filter != '*' ?
                                (name.toLowerCase().includes(text.toLowerCase()) || content.toLowerCase().includes(text.toLowerCase())) && class_list.includes(class_filter) :
                                name.toLowerCase().includes(text.toLowerCase()) || content.toLowerCase().includes(text.toLowerCase())
                        } else {
                            check_filter = class_filter != '*' ? class_list.includes(class_filter) : true
                        }

                        return check_filter
                    }
                })

                if (filter_button.length > 0) {
                    filter_label.text(jQuery(this).text())
                    filter_list.removeClass('open-controls')
                }
            })
        })
    }

    onClickFilterButton() {
        const $this = this

        $this.elements.$filter_button.on('click', function(e) {
            e.preventDefault()
            const filter_list = $this.elements.$filter_list

            if (filter_list.hasClass('open-controls')) {
                filter_list.removeClass('open-controls')
            } else {
                filter_list.addClass('open-controls')
            }
        })
    }

    onFormChange() {
        const $this = this,
            filter_form = $this.elements.$filter_form

        if (filter_form !== undefined) {
            filter_form.on('change paste keyup', function() {
                const text = jQuery(this).val()

                $this.grid.isotope({
                    filter: function() {
                        const name = jQuery(this).find('.item-title').text(),
                            content = jQuery(this).find('.item-content').text(),
                            class_list = jQuery(this).attr('class').split(/\s+/),
                            class_filter = $this.elements.$active_label.data('filter') !== '*' ? $this.elements.$active_label.data('filter').substring(1) : '*'

                        let check_filter = false

                        if (class_filter == '*') {
                            check_filter = name.toLowerCase().includes(text.toLowerCase()) || content.toLowerCase().includes(text.toLowerCase())
                        } else {
                            check_filter = (name.toLowerCase().includes(text.toLowerCase()) || content.toLowerCase().includes(text.toLowerCase())) && class_list.includes(class_filter)
                        }

                        return check_filter
                    }
                })
            })
        }
    }

    onClickLoadMoreButton() {
        const $this = this,
            items = $this.elements.$wrapper.data('items')

        $this.elements.$load_more.on('click', function(e) {
            e.preventDefault()

            const current_loaded = parseInt($this.elements.$wrapper.attr('data-current-loaded')),
                count_items = parseInt($this.elements.$wrapper.attr('data-count-items')),
                load_more = parseInt($this.elements.$wrapper.attr('data-load-more')),
                no_more_text = $this.elements.$wrapper.attr('data-no-more')

            if (count_items > current_loaded) {
                if ((count_items - load_more - current_loaded) > 0) {
                    const items_append = [...items].splice(current_loaded, load_more)
                    $this.grid.append(items_append).isotope('reloadItems').isotope()
                    $this.grid.imagesLoaded().progress(function() {
                        $this.grid.isotope('layout')
                    })
                    $this.elements.$wrapper.attr('data-current-loaded', current_loaded + load_more)
                } else {
                    const items_append = [...items].splice(current_loaded, count_items - current_loaded)
                    $this.grid.append(items_append).isotope('reloadItems').isotope()
                    $this.grid.imagesLoaded().progress(function() {
                        $this.grid.isotope('layout')
                    })
                    $this.elements.$wrapper.attr('data-current-loaded', count_items)
                    $this.elements.$load_more.find('.load-more-text').text(no_more_text)
                    setTimeout(function() {
                        $this.elements.$load_more.fadeOut('slow');
                    }, 600);
                }
            }
        })
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitGallery, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_gallery.default', addHandler);
});