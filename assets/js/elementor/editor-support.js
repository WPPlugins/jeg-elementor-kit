jQuery(window).on('elementor/frontend/init', () => {
  elementor.hooks.addFilter('editor/style/styleText', function(css, view) {
    if (view != undefined || view != null) {
      const model = view.getEditModel(),
            widgetType = model.get('widgetType'),
            customCSS = model.get('settings').get('st_css_custom');

      if (customCSS && widgetType.substring(0, 5) == 'jkit_') {
        css += customCSS;
      }
    }

    return css;
  });
});