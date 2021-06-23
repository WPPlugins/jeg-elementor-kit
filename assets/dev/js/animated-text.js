class JKitAnimatedText extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-animated-text',
                dynamic: '.dynamic-wrapper'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $dynamic: this.$element.find(selectors.dynamic)
        };
    }

    bindEvents() {
        this.onRenderElement()
    }

    onRenderElement() {
        const animation = this.elements.$wrapper.data('style');

        if ('rotating' == animation) {
            const rotate = this.elements.$wrapper.data('rotate'),
                dynamic_text = this.elements.$dynamic.find('.dynamic-text');

            if (dynamic_text.length > 0) {
                const firstText = dynamic_text.first();

                if (['typing', 'swirl', 'blinds', 'wave'].includes(rotate)) {
                    this.animateText(firstText, this.getNextText(firstText));
                } else {
                    this.showText(firstText, this.getNextText(firstText));
                }
            }
        }
    }

    animateText(text, nextText) {
        this.elements.$dynamic.removeClass('typing-delete');
        text.addClass('show-text');
        this.elements.$dynamic.removeClass('cursor-blink');
        this.animateLetter(text.find('.dynamic-text-letter').first(), text, nextText);
    }

    animateLetter(letter, text, nextText) {
        const $this = this,
            letter_speed = this.elements.$wrapper.data('letter-speed');
        letter.addClass('show-letter');

        setTimeout(function() {
            if (letter.is(':last-child')) {
                $this.hideText(text, nextText);
            } else {
                $this.animateLetter(letter.next(), text, nextText);
            }
        }, letter_speed);
    }

    getNextText(text) {
        return text.is(':last-child') ? this.elements.$dynamic.find('.dynamic-text').first() : text.next();
    }

    hideText(text, nextText) {
        const $this = this,
            rotate = $this.elements.$wrapper.data('rotate'),
            delay = $this.elements.$wrapper.data('delay');
        this.elements.$dynamic.addClass('cursor-blink');

        setTimeout(function() {
            if ('typing' == rotate) {
                const delay_delete = $this.elements.$wrapper.data('delay-delete');
                $this.elements.$dynamic.addClass('typing-delete');
                setTimeout(function() {
                    text.removeClass('show-text');
                    text.find('.dynamic-text-letter').removeClass('show-letter');
                    $this.animateText(nextText, $this.getNextText(nextText));
                }, delay_delete);
            } else {
                text.removeClass('show-text');
                text.find('.dynamic-text-letter').removeClass('show-letter');
                $this.animateText(nextText, $this.getNextText(nextText));
            }
        }, delay);
    }

    showText(text, nextText) {
        const $this = this,
            delay = $this.elements.$wrapper.data('delay'),
            rotate = $this.elements.$wrapper.data('rotate');

        text.addClass('show-text');

        if (rotate == 'clip') {
            const clip_duration = $this.elements.$wrapper.data('clip-duration');
            $this.elements.$dynamic.width(text.width() + 10);
            $this.elements.$dynamic.animate({
                width: 0
            }, clip_duration / 2, function() {
                text.removeClass('show-text');
                nextText.addClass('show-text');
                $this.elements.$dynamic.animate({
                    width: nextText.width() + 10
                }, clip_duration / 2, function() {
                    setTimeout(function() {
                        text.removeClass('show-text');
                        $this.showText(nextText, $this.getNextText(nextText));
                    }, delay);
                })
            });
        } else {
            $this.elements.$dynamic.width(text.width());
            setTimeout(function() {
                text.removeClass('show-text');
                $this.showText(nextText, $this.getNextText(nextText));
            }, delay);
        }
    }

}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitAnimatedText, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_animated_text.default', addHandler);
});