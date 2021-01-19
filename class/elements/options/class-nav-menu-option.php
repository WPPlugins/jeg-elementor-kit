<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Nav_Menu_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Nav_Menu_Option extends Elements_Option_Abstract {
    /**
     * Show color scheme flag for element.
     *
     * @return bool
     */
    public function show_color_scheme() {
        return false;
    }

    /**
     * Compatibility column
     *
     * @return array
     */
    public function compatible_column() {
        return [];
    }

    /**
     * Override function to remove compatible column alert
     */
    public function set_compatible_column_option() {
    }

    /**
     * Element name
     *
     * @return string
     */
    public function get_element_name() {
        return esc_html__( 'JKit - Nav Menu', 'jeg-elementor-kit' );
    }

    /**
     * Element category
     *
     * @return string
     */
    public function get_category() {
        return esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' );
    }

    /**
     * Element options
     */
    public function set_options() {
        $this->set_style_option();
        $this->set_element_options();

        unset( $this->options['column_width'] );
    }

    /**
     * Option segments
     */
    public function set_segments() {
        $this->segments['segment_menu'] = [
            'name'     => esc_html__( 'Menu Settings', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_mobile_menu'] = [
            'name'     => esc_html__( 'Mobile Menu Settings', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];
        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_menu_wrapper'] = [
            'name'      => esc_html__( 'Menu Wrapper', 'jeg-elementor-kit' ),
            'priority'  => 10,
            'kit_style' => true,
        ];

        $this->segments['style_menu_item'] = [
            'name'      => esc_html__( 'Menu Item Style', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_submenu_item'] = [
            'name'      => esc_html__( 'Sub Menu Item Style', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_submenu_panel'] = [
            'name'      => esc_html__( 'Sub Menu Panel Style', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_hamburger_menu'] = [
            'name'      => esc_html__( 'Hamburger Menu Style', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_mobile_menu'] = [
            'name'      => esc_html__( 'Mobile Menu Logo', 'jeg-elementor-kit' ),
            'priority'  => 15,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_menu_choose'] = [
            'type'        => 'select',
            'title'       => esc_html__( 'Menu', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Choose which menu you want to show.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_menu',
            'options'     => jkit_get_menu_option(),
        ];

        $this->options['sg_menu_alignment'] = [
            'type'        => 'radio',
            'title'       => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Set menu alignment.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_menu',
            'options'     => [
                'flex-start'    => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'center'        => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-center',
                ],
                'flex-end'      => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
                'space-between' => [
                    'title' => esc_html__( 'Justified', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-justify',
                ],
            ],
            'responsive'  => true,
            'default'     => 'flex-start',
            'selectors'   => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu',
            'attribute'   => 'justify-content',
            'position'    => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_menu_alignment',
            ],
        ];

        $this->options['sg_menu_breakpoint'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Responsive Breakpoint', 'jeg-elementor-kit' ),
            'default' => 'tablet',
            'segment' => 'segment_menu',
            'options' => [
                'tablet' => esc_html__( 'Tablet', 'jeg-elementor-kit' ),
                'mobile' => esc_html__( 'Mobile', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_mobile_menu_logo'] = [
            'type'    => 'image',
            'title'   => esc_html__( 'Mobile Menu Logo', 'jeg-elementor-kit' ),
            'segment' => 'segment_mobile_menu',
        ];

        $this->options['sg_mobile_menu_logo_size'] = [
            'type'     => 'imagesize',
            'title'    => esc_html__( 'Mobile Menu Logo Size', 'jeg-elementor-kit' ),
            'segment'  => 'segment_mobile_menu',
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_mobile_menu_logo_size',
            ],
        ];

        $this->options['sg_mobile_menu_link'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Menu Link', 'jeg-elementor-kit' ),
            'default' => 'default',
            'segment' => 'segment_mobile_menu',
            'options' => [
                'default' => esc_html__( 'Default (Home)', 'jeg-elementor-kit' ),
                'custom'  => esc_html__( 'Custom URL', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_mobile_menu_custom_link'] = [
            'type'       => 'link',
            'title'      => esc_html__( 'Custom Link', 'jeg-elementor-kit' ),
            'segment'    => 'segment_mobile_menu',
            'dependency' => [
                [
                    'field'    => 'sg_mobile_menu_link',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['sg_mobile_menu_icon'] = [
            'type'    => 'iconpicker',
            'title'   => esc_html__( 'Mobile Menu Icon', 'jeg-elementor-kit' ),
            'default' => [
                'value'   => 'fa fa-bars',
                'library' => 'fa-regular',
            ],
            'segment' => 'segment_mobile_menu',
        ];

        $this->options['sg_mobile_close_icon'] = [
            'type'    => 'iconpicker',
            'title'   => esc_html__( 'Mobile Close Icon', 'jeg-elementor-kit' ),
            'default' => [
                'value'   => 'fa fa-close',
                'library' => 'fa-regular',
            ],
            'segment' => 'segment_mobile_menu',
        ];

        $this->options['sg_mobile_menu_submenu_click'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Sub Menu Click On Text', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_mobile_menu',
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_menu_wrapper_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Menu Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_menu_wrapper',
            'units'      => ['px'],
            'default'    => 80,
            'options'    => [
                'min'  => 30,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper',
            'attribute'  => 'height',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_height',
            ],
        ];

        $this->options['st_menu_wrapper_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Menu Wrapper Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_background',
            ],
        ];

        $this->options['st_menu_wrapper_mobile_color_tablet'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Mobile Background Color', 'jeg-elementor-kit' ),
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-nav-menu.break-point-mobile .jkit-menu-wrapper' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-nav-menu.break-point-tablet .jkit-menu-wrapper' => 'background-color: {{VALUE}}',
                ],
            ],
            'responsive' => true,
            'devices'    => ['mobile', 'tablet'],
            'segment'    => 'style_menu_wrapper',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_mobile_color_tablet',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_menu_breakpoint',
                    'operator' => '==',
                    'value'    => 'tablet',
                ],
            ],
        ];

        $this->options['st_menu_wrapper_mobile_color_mobile'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Mobile Background Color', 'jeg-elementor-kit' ),
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-nav-menu.break-point-mobile .jkit-menu-wrapper' => 'background-color: {{VALUE}}',
                ],
            ],
            'responsive' => true,
            'devices'    => ['mobile'],
            'segment'    => 'style_menu_wrapper',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_mobile_color_mobile',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_menu_breakpoint',
                    'operator' => '==',
                    'value'    => 'mobile',
                ],
            ],
        ];

        $this->options['st_menu_wrapper_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_padding',
            ],
        ];

        $this->options['st_menu_wrapper_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_margin',
            ],
        ];

        $this->options['st_menu_wrapper_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_wrapper_border_radius',
            ],
        ];

        $this->options['st_menu_item_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Menu Item Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li > a',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_typography',
            ],
        ];

        $this->options['st_menu_item_text_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text', 'jeg-elementor-kit' ),
            'segment' => 'style_menu_item',
        ];

        $this->options['st_menu_item_text_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li > a',
            'responsive' => true,
            'segment'    => 'style_menu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_normal_color',
            ],
        ];

        $this->options['st_menu_item_text_normal_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li > a',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_normal_bg',
            ],
        ];

        $this->options['st_menu_item_text_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_menu_item',
        ];

        $this->options['st_menu_item_text_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Hover Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li:hover > a',
            'segment'    => 'style_menu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_hover_color',
            ],
        ];

        $this->options['st_menu_item_text_hover_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li:hover > a',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_hover_bg',
            ],
        ];

        $this->options['st_menu_item_text_active_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text Active', 'jeg-elementor-kit' ),
            'segment' => 'style_menu_item',
        ];

        $this->options['st_menu_item_text_active_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Active Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li.current-menu-ancestor > a',
            'segment'    => 'style_menu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_active_color',
            ],
        ];

        $this->options['st_menu_item_text_active_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Active Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li.current-menu-ancestor > a',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_text_active_bg',
            ],
        ];

        $this->options['st_menu_item_spacing'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Item Spacing', 'jeg-elementor-kit' ),
            'segment'   => 'style_menu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu > li > a',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_menu_item_spacing',
            ],
        ];

        $this->options['st_submenu_item_indicator'] = [
            'type'    => 'iconpicker',
            'title'   => esc_html__( 'Indicator Item', 'jeg-elementor-kit' ),
            'default' => [
                'value'   => 'fa fa-angle-down',
                'library' => 'fa-regular',
            ],
            'segment' => 'style_submenu_item',
        ];

        $this->options['st_submenu_item_indicator_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Indicator Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children > a i',
            'segment'    => 'style_submenu_item',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_indicator_color',
            ],
        ];

        $this->options['st_submenu_item_indicator_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Indicator Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children > a i',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_indicator_margin',
            ],
        ];

        $this->options['st_submenu_item_indicator_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Indicator Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children > a i',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_indicator_padding',
            ],
        ];

        $this->options['st_submenu_item_indicator_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Indicator Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children > a i',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_indicator_border_radius',
            ],
        ];

        $this->options['st_submenu_item_indicator_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Indicator Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children > a i',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_indicator_border',
            ],
        ];

        $this->options['st_submenu_item_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Sub Menu Item Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li a',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_typography',
            ],
        ];

        $this->options['st_submenu_item_spacing'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Spacing', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li a',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_spacing',
            ],
        ];

        $this->options['st_submenu_item_text_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text', 'jeg-elementor-kit' ),
            'segment' => 'style_submenu_item',
        ];

        $this->options['st_submenu_item_text_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li a',
            'segment'    => 'style_submenu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_normal_color',
            ],
        ];

        $this->options['st_submenu_item_text_normal_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_normal_bg',
            ],
        ];

        $this->options['st_submenu_item_text_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_submenu_item',
        ];

        $this->options['st_submenu_item_text_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Hover Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li:hover a',
            'segment'    => 'style_submenu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_hover_color',
            ],
        ];

        $this->options['st_submenu_item_text_hover_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_hover_bg',
            ],
        ];

        $this->options['st_submenu_item_text_active_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Item Text Active', 'jeg-elementor-kit' ),
            'segment' => 'style_submenu_item',
        ];

        $this->options['st_submenu_item_text_active_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Item Text Active Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li.current-menu-item a',
            'segment'    => 'style_submenu_item',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_active_color',
            ],
        ];

        $this->options['st_submenu_item_text_active_bg'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Item Text Active Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li.current-menu-item',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_text_active_bg',
            ],
        ];

        $this->options['st_submenu_item_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Items Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_border',
            ],
        ];

        $this->options['st_submenu_item_border_first'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'First Child Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li:first-child',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_border_first',
            ],
        ];

        $this->options['st_submenu_item_border_last'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Last Child Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_item',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu .sub-menu li:last-child',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_item_border_last',
            ],
        ];

        $this->options['st_submenu_panel_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_panel',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_padding',
            ],
        ];

        $this->options['st_submenu_panel_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_panel',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_border',
            ],
        ];

        $this->options['st_submenu_panel_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_panel',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_background',
            ],
        ];

        $this->options['st_submenu_panel_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_panel',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_border_radius',
            ],
        ];

        $this->options['st_submenu_panel_container_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Container Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_submenu_panel',
            'default'    => 220,
            'options'    => [
                'min'  => 1,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'attribute'  => 'min-width',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_container_width',
            ],
        ];

        $this->options['st_submenu_panel_box_shadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_submenu_panel',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-menu li.menu-item-has-children .sub-menu',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_submenu_panel_box_shadow',
            ],
        ];

        $this->options['st_hamburger_menu_position'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_hamburger_menu',
            'options'    => [
                'left'  => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'right' => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'right',
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'attribute'  => 'float',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_position',
            ],
        ];

        $this->options['st_hamburger_menu_icon_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hamburger Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_hamburger_menu',
        ];

        $this->options['st_hamburger_menu_icon_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Icon Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_background',
            ],
        ];

        $this->options['st_hamburger_menu_icon_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Icon Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_border',
            ],
        ];

        $this->options['st_hamburger_menu_icon_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_border_radius',
            ],
        ];

        $this->options['st_hamburger_menu_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'segment'    => 'style_hamburger_menu',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_color',
            ],
        ];

        $this->options['st_hamburger_menu_icon_background_hover'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Icon Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_background_hover',
            ],
        ];

        $this->options['st_hamburger_menu_icon_border_hover'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Icon Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_border_hover',
            ],
        ];

        $this->options['st_hamburger_menu_icon_border_radius_hover'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_border_radius_hover',
            ],
        ];

        $this->options['st_hamburger_menu_icon_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Hover Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu:hover',
            'segment'    => 'style_hamburger_menu',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_color_hover',
            ],
        ];

        $this->options['st_hamburger_menu_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_margin',
            ],
        ];

        $this->options['st_hamburger_menu_icon_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-hamburger-menu',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_icon_padding',
            ],
        ];

        $this->options['st_hamburger_menu_close_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Close Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_hamburger_menu',
        ];

        $this->options['st_hamburger_menu_close_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Close Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_background',
            ],
        ];

        $this->options['st_hamburger_menu_close_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Close Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_border',
            ],
        ];

        $this->options['st_hamburger_menu_close_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Close Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_border_radius',
            ],
        ];

        $this->options['st_hamburger_menu_close_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Close Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'segment'    => 'style_hamburger_menu',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_color',
            ],
        ];

        $this->options['st_hamburger_menu_close_background_hover'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Close Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_background_hover',
            ],
        ];

        $this->options['st_hamburger_menu_close_border_hover'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Close Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_border_hover',
            ],
        ];

        $this->options['st_hamburger_menu_close_border_radius_hover'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Close Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_border_radius_hover',
            ],
        ];

        $this->options['st_hamburger_menu_close_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Close Hover Color', 'jeg-elementor-kit' ),
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu:hover',
            'segment'    => 'style_hamburger_menu',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_color_hover',
            ],
        ];

        $this->options['st_hamburger_menu_close_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_margin',
            ],
        ];

        $this->options['st_hamburger_menu_close_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_hamburger_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-close-menu',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_hamburger_menu_close_padding',
            ],
        ];

        $this->options['st_mobile_menu_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_mobile_menu',
            'options'    => [
                'min'  => 0,
                'max'  => 120,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-nav-site-title .jkit-nav-logo img',
            'attribute'  => 'width',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_mobile_menu_width',
            ],
        ];

        $this->options['st_mobile_menu_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_mobile_menu',
            'options'    => [
                'min'  => 0,
                'max'  => 120,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-nav-site-title .jkit-nav-logo img',
            'attribute'  => 'height',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_mobile_menu_height',
            ],
        ];

        $this->options['st_mobile_menu_object_fit'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Object Fit', 'jeg-elementor-kit' ),
            'default'    => 'cover',
            'segment'    => 'style_mobile_menu',
            'options'    => [
                'cover'      => esc_html__( 'Cover', 'jeg-elementor-kit' ),
                'contain'    => esc_html__( 'Contain', 'jeg-elementor-kit' ),
                'fill'       => esc_html__( 'Fill', 'jeg-elementor-kit' ),
                'inherit'    => esc_html__( 'Inherit', 'jeg-elementor-kit' ),
                'none'       => esc_html__( 'None', 'jeg-elementor-kit' ),
                'revert'     => esc_html__( 'Revert', 'jeg-elementor-kit' ),
                'scale-down' => esc_html__( 'Scale Down', 'jeg-elementor-kit' ),
                'unset'      => esc_html__( 'Unset', 'jeg-elementor-kit' ),
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-nav-site-title .jkit-nav-logo img',
            'attribute'  => 'object-fit',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_mobile_menu_object_fit',
            ],
        ];

        $this->options['st_mobile_menu_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_mobile_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-nav-site-title .jkit-nav-logo',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_mobile_menu_margin',
            ],
        ];

        $this->options['st_mobile_menu_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_mobile_menu',
            'selectors' => '.jeg-elementor-kit.jkit-nav-menu .jkit-menu-wrapper .jkit-nav-identity-panel .jkit-nav-site-title .jkit-nav-logo',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_mobile_menu_padding',
            ],
        ];
    }
}
