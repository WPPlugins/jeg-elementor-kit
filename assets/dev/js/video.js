class JKitVideo extends elementorModules.frontend.handlers.Base {
  getDefaultSettings() {
    return {
      selectors: {
        link: '.jeg-elementor-kit.jkit-video .jkit-video-popup-btn'
      },
    };
  }

  getDefaultElements() {
    const selectors = this.getSettings('selectors')
    return {
      $link: this.$element.find(selectors.link)
    };
  }

  bindEvents() {
    this.onClick()
  }

  onClick() {
    this.elements.$link.magnificPopup({
      type: 'iframe',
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
    elementorFrontend.elementsHandler.addHandler(JKitVideo, {
      $element,
    });
  };

  elementorFrontend.hooks.addAction('frontend/element_ready/jkit_video.default', addHandler);
});