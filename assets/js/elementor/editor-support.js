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

            // Dual Button alignment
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

            // Feature List icon position
            if ('jkit_feature_list' == widgetType) {
                const position_desktop = model.get('settings').get('sg_setting_icon_position_responsive'),
                    position_tablet = model.get('settings').get('sg_setting_icon_position_responsive_tablet'),
                    position_mobile = model.get('settings').get('sg_setting_icon_position_responsive_mobile'),
                    connector_enable = model.get('settings').get('sg_setting_connector_enable'),
                    selector = '.elementor-element.elementor-element-' + model.get('id') + ' .jeg-elementor-kit.jkit-feature-list';

                if (position_desktop == 'left') {
                    css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else if (position_desktop == 'right') {
                    css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else {
                    css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
                }

                if (position_tablet == 'left') {
                    css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else if (position_tablet == 'right') {
                    css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else {
                    css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
                }

                if (position_mobile == 'left') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else if (position_mobile == 'right') {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
                } else {
                    css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
                }

                if (connector_enable) {
                    const icon_size_desktop = model.get('settings').get('st_icon_circle_size_responsive'),
                        icon_size_tablet = model.get('settings').get('st_icon_circle_size_responsive_tablet'),
                        icon_size_mobile = model.get('settings').get('st_icon_circle_size_responsive_mobile'),
                        connector_type = model.get('settings').get('st_list_connector_type'),
                        icon_shape = model.get('settings').get('sg_setting_icon_shape'),
                        shape_view = model.get('settings').get('sg_setting_shape_view');

                    let offset_desktop = icon_size_desktop.size !== '' ? icon_size_desktop.size : 70,
                        offset_tablet = icon_size_tablet.size !== '' ? icon_size_tablet.size : offset_desktop,
                        offset_mobile = icon_size_mobile.size !== '' ? icon_size_mobile.size : offset_tablet;

                    if ('rhombus' === icon_shape) {
                        offset_desktop += 30;
                        offset_tablet += 30;
                        offset_mobile += 30;
                    }

                    if ('framed' === shape_view) {
                        const border_width_desktop = model.get('settings').get('st_icon_border_width_responsive'),
                            border_width_tablet = model.get('settings').get('st_icon_border_width_responsive_tablet'),
                            border_width_mobile = model.get('settings').get('st_icon_border_width_responsive_mobile'),
                            border_width_size_desktop = border_width_desktop.size !== '' ? border_width_desktop.size : 0,
                            border_width_size_tablet = border_width_tablet.size !== '' ? border_width_tablet.size : border_width_size_desktop,
                            border_width_size_mobile = border_width_mobile.size !== '' ? border_width_mobile.size : border_width_size_tablet;

                        offset_desktop += 2 * border_width_size_desktop;
                        offset_tablet += 2 * border_width_size_tablet;
                        offset_mobile += 2 * border_width_size_mobile;

                        console.log(offset_desktop)
                    }

                    if (position_desktop == 'left') {
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' + offset_desktop + icon_size_desktop.unit + '); } }';
                    } else if (position_desktop == 'right') {
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' + offset_desktop + icon_size_desktop.unit + '); right: 0; } }';
                    } else {
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { display: none; } }';
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item { padding-left: 50px; } }';
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
                        css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
                    }

                    if (position_tablet == 'left') {
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' + offset_tablet + icon_size_tablet.unit + '); } }';
                    } else if (position_tablet == 'right') {
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' + offset_tablet + icon_size_tablet.unit + '); right: 0; } }';
                    } else {
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { display: none; } }';
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { padding-left: 50px; } }';
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
                        css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
                    }
    
                    if (position_mobile == 'left') {
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' + offset_mobile + icon_size_mobile.unit + '); } }';
                    } else if (position_mobile == 'right') {
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' + offset_mobile + icon_size_mobile.unit + '); right: 0; } }';
                    } else {
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item .connector { display: none; } }';
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item { padding-left: 30px; } }';
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
                        css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
                    }

                    if ( 'modern' == connector_type ) {
                        if (position_desktop == 'right') {
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 50px; } }';
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0; } }';
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px; } }';
                        } else {
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 50px; } }';
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:before { left: 0; } }';
                            css += '@media (min-width: ' + ( tablet_breakpoint + 1 ) + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:after { left: 5px; } }';
                        }

                        if (position_tablet == 'right') {
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 50px; } }';
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0; } }';
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px; } }';
                        } else {
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 50px; } }';
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item :before { left: 0; } }';
                            css += '@media (min-width: ' + ( mobile_breakpoint + 1 ) + 'px) and (max-width: ' + tablet_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item :after { left: px; } }';
                        }

                        if (position_mobile == 'right') {
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 30px; } }';
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0; } }';
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px; } }';
                        } else {
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 30px; } }';
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:before { left: 0; } }';
                            css += '@media (max-width: ' + mobile_breakpoint + 'px) {' + selector + ' .feature-list-items.connector-type-modern .feature-list-item:after { left: 5px; } }';
                        }
                    }
                }
            }
        }

        return css;
    });
})(jQuery);