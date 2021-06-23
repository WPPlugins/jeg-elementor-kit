class JKitCountdown extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-countdown',
                days: '.timer-container.timer-days',
                hours: '.timer-container.timer-hours',
                minutes: '.timer-container.timer-minutes',
                seconds: '.timer-container.timer-seconds',
                counts: '.timer-container .timer-count'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors');
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $days: this.$element.find(selectors.days),
            $hours: this.$element.find(selectors.hours),
            $minutes: this.$element.find(selectors.minutes),
            $seconds: this.$element.find(selectors.seconds),
            $counts: this.$element.find(selectors.counts),
        };
    }

    bindEvents() {
        this.onRender()
    }

    onRender() {
        const $this = this,
            date = new Date($this.elements.$wrapper.data('due-date')).getTime();

        const x = setInterval(function() {
            const now = new Date(),
                distance = date - now,
                days = Math.floor(distance / (1000 * 60 * 60 * 24)),
                hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
                minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)),
                seconds = Math.floor((distance % (1000 * 60)) / 1000);

            $this.elements.$counts.removeClass('timer-loading');

            if (distance >= 0) {
                if ($this.elements.$days) {
                    $this.elements.$days.find('.timer-count').text(days);
                }

                if ($this.elements.$hours) {
                    $this.elements.$hours.find('.timer-count').text(hours);
                }

                if ($this.elements.$minutes) {
                    $this.elements.$minutes.find('.timer-count').text(minutes);
                }

                if ($this.elements.$seconds) {
                    $this.elements.$seconds.find('.timer-count').text(seconds);
                }
            } else {
                clearInterval(x);
                $this.elements.$wrapper.addClass('countdown-expired');
                $this.onExpired();
            }
        }, 1000);
    }

    onExpired() {
        const $this = this,
            wrapper = $this.elements.$wrapper,
            type = wrapper.data('expired-type');

        if (type == 'message') {
            const title = wrapper.data('expired-title'),
                content = wrapper.data('expired-content');

            wrapper.html(`
        <div class="expire-message">
          <span class="expire-title">${title}</span>
          <span class="expire-content">${content}</span>
        </div>
      `);
        } else if (type == 'redirect') {
            const link = wrapper.data('redirect-link');

            if ((window.self !== window.top)) {
                wrapper.html(
                    `<div class="expire-message">
            <span class="expire-content">${iframe_content}</span>
          </div>
        `);
            } else {
                location.href = link;
            }
        } else if (type == 'template') {
            const template = wrapper.data('template');
            wrapper.html(template);
        }
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitCountdown, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_countdown.default', addHandler);
});