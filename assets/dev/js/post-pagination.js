class JKitPostPagination extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.post-element',
                pagination: '.jkit-block-pagination',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $pagination: this.$element.find(selectors.pagination),
        };
    }

    bindEvents() {
        this.onInitPagination()
    }

    onInitPagination() {
        const $this = this,
            wrapper = $this.elements.$wrapper,
            pagination = $this.elements.$pagination,
            options = wrapper.data('settings'),
            load_limit = options.pagination_scroll_limit,
            pagination_mode = options.pagination_mode,
            parameter = {
                'action': jkit_element_pagination_option.element_prefix + options.class,
                'data': {
                    'current_page': 1,
                    'attr': options
                }
            }

        let lock_load = false,
            xhr_cache = []

        const scroll_handler = function() {
            if (!lock_load && !pagination.hasClass('disabled') && (window.self == window.top)) {
                if (load_limit >= parameter.data.current_page || load_limit == '0') {
                    pagination.find('a').waypoint(function() {
                        request_ajax()
                        this.destroy()
                    }, {
                        offset: '100%',
                        context: window
                    })
                }
            }
        }

        const save_cache = function(parameter, response) {
            xhr_cache.push({
                param: JSON.stringify(parameter),
                result: response
            })
        }

        const get_cache = function(parameter) {
            const jsonparam = JSON.stringify(parameter)

            for (let i = 0; i < xhr_cache.length; i++) {
                if (jsonparam === xhr_cache[i].param) {
                    return prepare_cache(xhr_cache[i].result)
                }
            }
        }

        const prepare_cache = function(result) {
            result.content = '<div>' + result.content + '</div>'
            const content = jQuery(result.content)

            result.content = content.html()
            return result
        }

        const render_ajax_response = function(response) {
            const content = jQuery(response.content)
            let count = 0

            content.each(function() {
                if (jQuery(this).hasClass('jkit-post')) {
                    jQuery(this).addClass('jkit-ajax-loaded anim-' + count)
                }
                count++
            })

            wrapper.removeClass('loading')
            wrapper.addClass('loaded')
            wrapper.find('.jkit-ajax-flag').append(content)

            if (!response.next) {
                pagination.addClass('disabled')
                pagination.hide()
            }

            request_after_ajax()
            jQuery(window).trigger('resize')

            if ('scrollload' === pagination_mode) {
                setTimeout(function() {
                    scroll_handler()
                }, 500);
            }
        }

        const request_ajax = function() {
            request_before_ajax()
            parameter.data.current_page = parameter.data.current_page + 1
            const result = get_cache(parameter)

            if (result) {
                render_ajax_response(result)
            } else {
                jQuery.ajax({
                    url: jkit_ajax_url,
                    type: 'post',
                    dataType: 'json',
                    data: parameter,
                    success: function(response) {
                        render_ajax_response(response)
                        save_cache(parameter, response)
                    }
                })
            }
        }

        const request_before_ajax = function() {
            lock_load = true
            pagination.addClass('loading')
            pagination.find('a').text(pagination.find('a').data('loading'))
            wrapper.addClass('loading')
        }

        const request_after_ajax = function() {
            lock_load = false
            pagination.removeClass('loading')
            pagination.find('a').text(pagination.find('a').data('load'))
        }

        if ('scrollload' === pagination_mode) {
            scroll_handler()
        }

        pagination.find('a').on('click', function(e) {
            e.preventDefault()
            if (!lock_load && !pagination.hasClass('disabled')) {
                request_ajax()
            }
        })

    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitPostPagination, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_post_block.default', addHandler);
    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_post_list.default', addHandler);
});