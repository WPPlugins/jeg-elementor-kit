(function ($) {
	"use strict";

  elementor.hooks.addFilter('editor/style/styleText', function(css, view) {
    if (view != undefined || view != null) {
      const model = view.getEditModel(),
        widgetType = model.get('widgetType'),
        customCSS = model.get('settings').get('st_css_custom'),
        tablet_breakpoint = elementorFrontend.config.breakpoints.lg - 1,
        mobile_breakpoint = elementorFrontend.config.breakpoints.md - 1;

      if (customCSS && widgetType.substring(0, 5) == 'jkit_') {
        css += customCSS;
      }

      if ('jkit_portfolio_gallery' == widgetType) {
        const column_desktop = model.get('settings').get('sg_setting_column_responsive'),
          column_tablet = model.get('settings').get('sg_setting_column_responsive_tablet'),
          column_mobile = model.get('settings').get('sg_setting_column_responsive_mobile'),
          selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-portfolio-gallery .row-item';

        css += selector + ':nth-child(' + column_desktop.size + 'n) { border-right-width:0; }';
        css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ':nth-child(' + column_tablet.size + 'n) { border-right-width:0; } }';
        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ':nth-child(' + column_mobile.size + 'n) { border-right-width:0; } }';
      }

      if ('jkit_social_share' == widgetType) {
        const align_desktop = model.get('settings').get('sg_social_alignment_responsive'),
          align_tablet = model.get('settings').get('sg_social_alignment_responsive_tablet'),
          align_mobile = model.get('settings').get('sg_social_alignment_responsive_mobile'),
          selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-social-share .social-share-list > li a';

          if (align_desktop == 'left') {
            css += selector + ' { margin-right: auto; }';
          } else if (align_desktop == 'center') {
            css += selector + ' { margin-left: auto; margin-right: auto; }';
          } else {
            css += selector + ' { margin-left: auto; }';
          }

          if (align_tablet == 'left') {
            css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { margin-left: unset; margin-right: auto; } }';
          } else if (align_tablet == 'center') {
            css +=  '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: auto; } }';
          } else {
            css +=  '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: unset; } }';
          }

          if (align_mobile == 'left') {
            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: unset; margin-right: auto; } }';
          } else if (align_mobile == 'center') {
            css +=  '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: auto; } }';
          } else {
            css +=  '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: unset; } }';
          }
      }
    }

    return css;
  });
})(jQuery);