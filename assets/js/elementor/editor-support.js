jQuery(window).on('elementor/frontend/init', () => {
  elementor.hooks.addFilter('editor/style/styleText', function(css, view) {
    if (view != undefined || view != null) {
      const model = view.getEditModel(),
        widgetType = model.get('widgetType'),
        customCSS = model.get('settings').get('st_css_custom');

      if (customCSS && widgetType.substring(0, 5) == 'jkit_') {
        css += customCSS;
      }

      if ('jkit_portfolio_gallery' == widgetType) {
        const column_desktop = model.get('settings').get('sg_setting_column_responsive'),
          column_tablet = model.get('settings').get('sg_setting_column_responsive_tablet'),
          column_mobile = model.get('settings').get('sg_setting_column_responsive_mobile'),
          selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-portfolio-gallery .row-item',
          tablet_breakpoint = elementorFrontend.config.breakpoints.lg - 1,
          mobile_breakpoint = elementorFrontend.config.breakpoints.md - 1;

        css += selector + ':nth-child(' + column_desktop.size + 'n) { border-right-width:0; }';
        css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ':nth-child(' + column_tablet.size + 'n) { border-right-width:0; }';
        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ':nth-child(' + column_mobile.size + 'n) { border-right-width:0; }';
      }
    }

    return css;
  });
});