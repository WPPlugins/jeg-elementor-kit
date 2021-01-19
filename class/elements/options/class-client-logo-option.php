<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Client_Logo_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Client_Logo_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Client Logo', 'jeg-elementor-kit' );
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
        $this->segments['segment_setting'] = [
            'name'     => esc_html__( 'Setting', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_logo'] = [
            'name'     => esc_html__( 'Logo', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_container'] = [
            'name'      => esc_html__( 'Container', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_logo'] = [
            'name'      => esc_html__( 'Logo', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_arrow'] = [
            'name'      => esc_html__( 'Arrow', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_dots'] = [
            'name'      => esc_html__( 'Dots', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_setting_margin'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 10,
            'options'    => [
                'min'  => 0,
                'max'  => 50,
                'step' => 1,
            ],
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_margin',
            ],
        ];

        $this->options['sg_setting_slide_show'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Slide to Show', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 3,
            'options'    => [
                'min'  => 1,
                'max'  => 10,
                'step' => 1,
            ],
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_slide_show',
            ],
        ];

        $this->options['sg_setting_autoplay'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Autoplay', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_setting_autoplay_speed'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Speed (ms)', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 3500,
            'options'    => [
                'min'  => 1000,
                'max'  => 15000,
                'step' => 100,
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_autoplay_speed',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_setting_autoplay',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_autoplay_pause'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Pause on Hover', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_autoplay',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_arrow'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Arrow', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_setting_arrow_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Position', 'jeg-elementor-kit' ),
            'default'    => 'bottom-middle',
            'segment'    => 'segment_setting',
            'options'    => [
                'bottom-middle' => esc_html__( 'Bottom Middle', 'jeg-elementor-kit' ),
                'bottom-edge'   => esc_html__( 'Bottom Edge', 'jeg-elementor-kit' ),
                'middle-edge'   => esc_html__( 'Middle Edge', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_setting_arrow',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_arrow_left'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Arrow Left', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fa fa-angle-left',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_arrow',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_arrow_right'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Arrow Right', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fa fa-angle-right',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_arrow',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_dots'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Dots', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_logo_image_size'] = [
            'type'     => 'imagesize',
            'title'    => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'  => 'segment_logo',
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_logo_image_size',
            ],
        ];

        $this->options['sg_logo_list'] = [
            'type'    => 'repeater',
            'title'   => esc_html__( 'Repeater List', 'jeg-elementor-kit' ),
            'segment' => 'segment_logo',
            'fields'  => [
                'sg_logo_list_title'        => [
                    'type'    => 'text',
                    'segment' => 'sg_logo_list',
                    'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'Text', 'jeg-elementor-kit' ),
                ],
                'sg_logo_list_image'        => [
                    'type'    => 'image',
                    'segment' => 'sg_logo_list',
                    'title'   => esc_html__( 'Client Logo', 'jeg-elementor-kit' ),
                ],
                'sg_logo_list_hover_enable' => [
                    'type'    => 'checkbox',
                    'segment' => 'sg_logo_list',
                    'title'   => esc_html__( 'Enable Hover Logo', 'jeg-elementor-kit' ),
                ],
                'sg_logo_list_hover_logo'   => [
                    'type'       => 'image',
                    'segment'    => 'sg_logo_list',
                    'title'      => esc_html__( 'Hover Logo', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_logo_list_hover_enable',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_logo_list_link_enable'  => [
                    'type'    => 'checkbox',
                    'segment' => 'sg_logo_list',
                    'title'   => esc_html__( 'Enable Link', 'jeg-elementor-kit' ),
                ],
                'sg_logo_list_link'         => [
                    'type'       => 'link',
                    'segment'    => 'sg_logo_list',
                    'title'      => esc_html__( 'Link', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_logo_list_link_enable',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo',
            'options'   => [
                'classic',
                'gradient',
                'video',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_background',
            ],
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_padding',
            ],
        ];

        $this->options['st_container_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_margin',
            ],
        ];

        $this->options['st_container_min_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Min Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_container',
            'default'    => 0,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo',
            'attribute'  => 'min-height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_min_height',
            ],
        ];

        $this->options['st_logo_fix_height'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Fix Height', 'jeg-elementor-kit' ),
            'segment' => 'style_logo',
        ];

        $this->options['st_logo_fix_height_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_logo',
            'default'    => 100,
            'options'    => [
                'min'  => 0,
                'max'  => 400,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-item img',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_fix_height_height',
            ],
            'dependency' => [
                [
                    'field'    => 'st_logo_fix_height',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_logo_fix_height_object_fit'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Object Fit', 'jeg-elementor-kit' ),
            'default'    => 'cover',
            'segment'    => 'style_logo',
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
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-item img',
            'attribute'  => 'object-fit',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_fix_height_object_fit',
            ],
            'dependency' => [
                [
                    'field'    => 'st_logo_fix_height',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_logo_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Logo', 'jeg-elementor-kit' ),
            'segment' => 'style_logo',
        ];

        $this->options['st_logo_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_background',
            ],
        ];

        $this->options['st_logo_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_padding',
            ],
        ];

        $this->options['st_logo_normal_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_margin',
            ],
        ];

        $this->options['st_logo_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_border_radius',
            ],
        ];

        $this->options['st_logo_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_boxshadow',
            ],
        ];

        $this->options['st_logo_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_border',
            ],
        ];

        $this->options['st_logo_normal_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_logo',
            'default'      => 100,
            'default_unit' => '%',
            'responsive'   => true,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'    => '.jeg-elementor-kit.jkit-client-logo .client-slider',
            'attribute'    => 'opacity',
            'units'        => ['%'],
            'position'     => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_normal_opacity',
            ],
        ];

        $this->options['st_logo_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Logo', 'jeg-elementor-kit' ),
            'segment' => 'style_logo',
        ];

        $this->options['st_logo_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_background',
            ],
        ];

        $this->options['st_logo_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_padding',
            ],
        ];

        $this->options['st_logo_hover_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_margin',
            ],
        ];

        $this->options['st_logo_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_border_radius',
            ],
        ];

        $this->options['st_logo_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_boxshadow',
            ],
        ];

        $this->options['st_logo_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_logo',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_border',
            ],
        ];

        $this->options['st_logo_hover_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_logo',
            'default'      => 100,
            'default_unit' => '%',
            'responsive'   => true,
            'units'        => ['%'],
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'    => '.jeg-elementor-kit.jkit-client-logo .client-slider:hover',
            'attribute'    => 'opacity',
            'position'     => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_logo_hover_opacity',
            ],
        ];

        $this->options['st_arrow_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_arrow',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_font_size',
            ],
        ];

        $this->options['st_arrow_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Arrow', 'jeg-elementor-kit' ),
            'segment' => 'style_arrow',
        ];

        $this->options['st_arrow_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_arrow',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_color',
            ],
        ];

        $this->options['st_arrow_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_background',
            ],
        ];

        $this->options['st_arrow_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_padding',
            ],
        ];

        $this->options['st_arrow_normal_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_margin',
            ],
        ];

        $this->options['st_arrow_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_border_radius',
            ],
        ];

        $this->options['st_arrow_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_boxshadow',
            ],
        ];

        $this->options['st_arrow_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_border',
            ],
        ];

        $this->options['st_arrow_normal_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_arrow',
            'default'      => 100,
            'default_unit' => '%',
            'responsive'   => true,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'    => '.jeg-elementor-kit.jkit-client-logo .tns-controls button i',
            'attribute'    => 'opacity',
            'units'        => ['%'],
            'position'     => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_normal_opacity',
            ],
        ];

        $this->options['st_arrow_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Arrow', 'jeg-elementor-kit' ),
            'segment' => 'style_arrow',
        ];

        $this->options['st_arrow_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_arrow',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_color',
            ],
        ];

        $this->options['st_arrow_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_background',
            ],
        ];

        $this->options['st_arrow_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_padding',
            ],
        ];

        $this->options['st_arrow_hover_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_margin',
            ],
        ];

        $this->options['st_arrow_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_border_radius',
            ],
        ];

        $this->options['st_arrow_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_boxshadow',
            ],
        ];

        $this->options['st_arrow_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_arrow',
            'selectors' => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_border',
            ],
        ];

        $this->options['st_arrow_hover_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_arrow',
            'default'      => 100,
            'default_unit' => '%',
            'responsive'   => true,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'    => '.jeg-elementor-kit.jkit-client-logo:hover .tns-controls button i',
            'attribute'    => 'opacity',
            'units'        => ['%'],
            'position'     => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_arrow_hover_opacity',
            ],
        ];

        $this->options['st_dots_spacing_horizontal'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Spacing Horizontal', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-client-logo .tns-nav button' => 'margin-left: calc({{SIZE}}{{UNIT}} / 2); margin-right: calc({{SIZE}}{{UNIT}} / 2);',
                ],
            ],
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_spacing_horizontal',
            ],
        ];

        $this->options['st_dots_spacing_vertical'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Spacing Vertical', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button',
            'attribute'  => 'margin-top',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_spacing_vertical',
            ],
        ];

        $this->options['st_dots_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button',
            'attribute'  => 'width',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_width',
            ],
        ];

        $this->options['st_dots_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_height',
            ],
        ];

        $this->options['st_dots_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_dots',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-client-logo .tns-nav button',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_border_radius',
            ],
        ];

        $this->options['st_dots_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'responsive' => true,
            'attribute'  => 'background-color',
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_color',
            ],
        ];

        $this->options['st_dots_active_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Active', 'jeg-elementor-kit' ),
            'segment' => 'style_dots',
        ];

        $this->options['st_dots_active_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button.tns-nav-active',
            'attribute'  => 'width',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_active_width',
            ],
        ];

        $this->options['st_dots_active_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button.tns-nav-active',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_active_height',
            ],
        ];

        $this->options['st_dots_active_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_dots',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-client-logo .tns-nav button.tns-nav-active',
            'attribute'  => 'background-color',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_active_color',
            ],
        ];
    }
}
