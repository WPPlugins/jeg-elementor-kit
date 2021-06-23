class JKitVideoButton extends elementorModules.frontend.handlers.Base {
    getDefaultSettings() {
        return {
            selectors: {
                wrapper: '.jeg-elementor-kit.jkit-video-button',
                link: '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn'
            },
        };
    }

    getDefaultElements() {
        const selectors = this.getSettings('selectors')
        return {
            $wrapper: this.$element.find(selectors.wrapper),
            $link: this.$element.find(selectors.link)
        };
    }

    bindEvents() {
        this.onClick()
    }

    onClick() {
        const wrapper = this.elements.$wrapper,
            type = wrapper.data('type'),
            autoplay = wrapper.data('autoplay'),
            loop = wrapper.data('loop'),
            controls = wrapper.data('controls');

        let src = '//www.youtube.com/embed/';

        if ('youtube' == type) {
            const start = wrapper.data('start'),
                end = wrapper.data('end');

            src = src + '?playlist=%id%&autoplay=' + autoplay + '&loop=' + loop + '&controls=' + controls + '&start=' + start + '&end=' + end + '&version=3';
        } else {
            const mute = wrapper.data('mute'),
                title = wrapper.data('title'),
                portrait = wrapper.data('portrait'),
                byline = wrapper.data('byline');

            src = '//player.vimeo.com/video/%id%?autoplay=' + autoplay + '&muted=' + mute + '&loop=' + loop + '&controls=' + controls + '&title=' + title + '&portrait=' + portrait + '&byline=' + byline;
        }

        this.elements.$link.magnificPopup({
            type: 'iframe',
            iframe: {
                patterns: {
                    youtube: {
                        index: 'youtube.com/',
                        id: function(url) {
                            var m = url.match(/[\\?\\&]v=([^\\?\\&]+)/);
                            if (!m || !m[1]) return null;
                            return m[1];
                        },
                        src: src
                    },
                    vimeo: {
                        index: 'vimeo.com/',
                        id: function(url) {
                            var m = url.match(/(https?:\/\/)?(www.)?(player.)?vimeo.com\/([a-z]*\/)*([0-9]{6,11})[?]?.*/);
                            if (!m || !m[5]) return null;
                            return m[5];
                        },
                        src: src
                    }
                }
            },
            mainClass: 'mfp-fade jkit-magnific-popup',
            removalDelay: 160,
            preloader: !0,
            fixedContentPos: !1,
            showCloseBtn: true
        });
    }
}

jQuery(window).on('elementor/frontend/init', () => {
    const addHandler = ($element) => {
        elementorFrontend.elementsHandler.addHandler(JKitVideoButton, {
            $element,
        });
    };

    elementorFrontend.hooks.addAction('frontend/element_ready/jkit_video_button.default', addHandler);
});