(function($) {
    "use strict";

    elementor.hooks.addFilter('editor/style/styleText', function(css, view) {
        if (view != undefined || view != null) {
            const model = view.getEditModel(),
                widgetType = model.get('widgetType'),
                customCSS = model.get('settings').get('st_css_custom'),
                tablet_breakpoint = elementorFrontend.config.breakpoints.lg - 1,
                mobile_breakpoint = elementorFrontend.config.breakpoints.md - 1;

            // Custom CSS Box
            if (customCSS && widgetType.substring(0, 5) == 'jkit_') {
                css += customCSS;
            }

            // Portfolio Gallery remove right border
            if ('jkit_portfolio_gallery' == widgetType) {
                const column_desktop = model.get('settings').get('sg_setting_column_responsive'),
                    column_tablet = model.get('settings').get('sg_setting_column_responsive_tablet'),
                    column_mobile = model.get('settings').get('sg_setting_column_responsive_mobile'),
                    selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-portfolio-gallery .row-item';

                css += selector + ':nth-child(' + column_desktop.size + 'n) { border-right-width:0; }';
                css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ':nth-child(' + column_tablet.size + 'n) { border-right-width:0; } }';
                css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ':nth-child(' + column_mobile.size + 'n) { border-right-width:0; } }';
            }

            // Social share alignment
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
                    css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: auto; } }';
                } else {
                    css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: unset; } }';
                }

                if (align_mobile == 'left') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: unset; margin-right: auto; } }';
                } else if (align_mobile == 'center') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: auto; } }';
                } else {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { margin-left: auto; margin-right: unset; } }';
                }
            }

            // Progress bar stripe color
            if ('jkit_progress_bar' == widgetType) {
                const style = model.get('settings').get('sg_progress_style');

                if ('stripe' == style) {
                    const color_desktop = model.get('settings').get('st_track_stripe_color_responsive'),
                        color_tablet = model.get('settings').get('st_track_stripe_color_responsive_tablet'),
                        color_mobile = model.get('settings').get('st_track_stripe_color_responsive_mobile'),
                        bg_desktop = model.get('settings').get('st_track_stripe_background_color_responsive'),
                        bg_tablet = model.get('settings').get('st_track_stripe_background_color_responsive_tablet'),
                        bg_mobile = model.get('settings').get('st_track_stripe_background_color_responsive_mobile'),
                        selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-progress-bar .progress-group.stripe .progress-skill-bar .skill-bar .skill-track';

                    let color_default = 'var(--jkit-txt-color)',
                        bg_color_default = 'var(--jkit-bg-color)',
                        color = 'var(--jkit-txt-color)',
                        bg_color = 'var(--jkit-bg-color)';

                    if (color_desktop || bg_desktop) {
                        color = color_desktop ? color_desktop : color_default;
                        bg_color = bg_desktop ? bg_desktop : bg_color_default;
                        css += selector + ' { background: -o-repeating-linear-gradient(left, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); background: repeating-linear-gradient(to right, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); }';
                    }

                    if (color_tablet || bg_tablet) {
                        color = color_tablet ? color_tablet : color_default;
                        bg_color = bg_tablet ? bg_tablet : bg_color_default;
                        css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { background: -o-repeating-linear-gradient(left, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); background: repeating-linear-gradient(to right, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); } }';
                    }

                    if (color_mobile || bg_mobile) {
                        color = color_mobile ? color_mobile : color_default;
                        bg_color = bg_mobile ? bg_mobile : bg_color_default;
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { background: -o-repeating-linear-gradient(left, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); background: repeating-linear-gradient(to right, ' + color + ', ' + color + ' 4px, ' + bg_color + ' 4px, ' + bg_color + ' 8px); } }';
                    }
                }
            }

            if ('jkit_dual_button' == widgetType) {
                const align_desktop = model.get('settings').get('sg_dual_alignment_responsive'),
                    align_tablet = model.get('settings').get('sg_dual_alignment_responsive_tablet'),
                    align_mobile = model.get('settings').get('sg_dual_alignment_responsive_mobile'),
                    selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-dual-button';

                if (align_desktop == 'left') {
                    css += selector + ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; }';
                } else if (align_desktop == 'center') {
                    css += selector + ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; }';
                } else {
                    css += selector + ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; }';
                }

                if (align_tablet == 'left') {
                    css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; } }';
                } else if (align_tablet == 'center') {
                    css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; } }';
                } else {
                    css += '@media (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; } }';
                }

                if (align_mobile == 'left') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; } }';
                } else if (align_mobile == 'center') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; } }';
                } else {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; } }';
                }
            }
        }

        return css;
    });
})(jQuery);