class JKitPieChart extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-pie-chart',
                canvas_main: 'canvas.main-canvas',
                canvas_bg: 'canvas.background-canvas',
                number: '.pie-chart-content',
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $canvas_main: this.$element.find(selectors.canvas_main),
            $canvas_bg: this.$element.find(selectors.canvas_bg),
            $number: this.$element.find(selectors.number),
        };
    }

    bindEvents() {
        this.animateChart()
        jQuery(window).on('scroll', this.animateChart.bind(this))

        if (this.elements.$wrapper.data('content-type') == 'percentage') {
            this.countNumber()
            jQuery(window).on('scroll', this.countNumber.bind(this))
        }
    }

    animateChart() {
        const $this = this,
            canvas_main = $this.elements.$canvas_main,
            canvas_bg = $this.elements.$canvas_bg

        if (this.onScreen() && !canvas_main.hasClass('loaded')) {
            const wrapper = $this.elements.$wrapper,
                ctx_main = canvas_main.get(0).getContext('2d'),
                ctx_bg = canvas_bg.get(0).getContext('2d'),
                percent = wrapper.data('percent'),
                cutout = wrapper.data('cutout'),
                color_type = wrapper.data('color-type'),
                color = wrapper.data('color'),
                bg_color = wrapper.data('bg-color'),
                gradient1 = wrapper.data('gradient1'),
                gradient2 = wrapper.data('gradient2'),
                animation_duration = wrapper.data('animation-duration'),
                data_main = {
                    datasets: [{
                        data: [percent, 100 - percent],
                        backgroundColor: ["#80b1ff", 'transparent'],
                        hoverBackgroundColor: ["#80b1ff", 'transparent'],
                        borderWidth: 0,
                    }]
                },
                data_bg = {
                    datasets: [{
                        data: [100],
                        backgroundColor: ["#d1d1d1"],
                        hoverBackgroundColor: ["#d1d1d1"],
                        borderWidth: 0,
                    }]
                },
                options_main = {
                    animation: {
                        duration: animation_duration,
                    },
                    responsive: true,
                    cutoutPercentage: cutout,
                    title: {
                        display: false,
                    },
                    legend: {
                        display: false,
                    },
                    tooltips: {
                        enabled: false,
                    }
                },
                options_bg = {
                    animation: false,
                    responsive: true,
                    cutoutPercentage: cutout,
                    title: {
                        display: false,
                    },
                    legend: {
                        display: false,
                    },
                    tooltips: {
                        enabled: false,
                    }
                }

            if (color_type == 'normal') {
                if (color !== '') {
                    data_main.datasets[0].backgroundColor[0] = color
                    data_main.datasets[0].hoverBackgroundColor[0] = color
                }
            } else if (color_type == 'gradient' && (gradient1 !== '' || gradient2 !== '')) {
                const gradientFill = ctx_main.createLinearGradient(0, 0, 0, 170)
                if (gradient1 !== '') {
                    gradientFill.addColorStop(0, gradient1)
                }
                if (gradient2 !== '') {
                    gradientFill.addColorStop(1, gradient2)
                }
                data_main.datasets[0].backgroundColor[0] = gradientFill
                data_main.datasets[0].hoverBackgroundColor[0] = gradientFill
            }

            if (bg_color !== '') {
                data_bg.datasets[0].backgroundColor[0] = bg_color
                data_bg.datasets[0].hoverBackgroundColor[0] = bg_color
            }

            new Chart(ctx_main, {
                type: 'doughnut',
                data: data_main,
                options: options_main,
            })

            new Chart(ctx_bg, {
                type: 'doughnut',
                data: data_bg,
                options: options_bg,
            })

            canvas_main.addClass('loaded')
            canvas_main.css('display', '')
            canvas_bg.css('display', '')
        }
    }

    countNumber() {
        const number = this.elements.$number,
            wrapper = this.elements.$wrapper

        if (this.onScreen() && !number.hasClass('loaded')) {
            number.prop('Counter', 0).animate({
                Counter: wrapper.data('percent')
            }, {
                duration: wrapper.data('animation-duration'),
                easing: 'swing',
                step: function(now) {
                    number.text(Math.ceil(now).toString() + '%')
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
        elementorFrontend.elementsHandler.addHandler(JKitPieChart, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_pie_chart.default', addHandler);
});