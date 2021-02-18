<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Pie_Chart_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Pie_Chart_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Pie Chart', 'jeg-elementor-kit' );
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

        parent::set_options();
    }

    /**
     * Option segments
     */
    public function set_segments() {
        $this->segments['segment_content'] = [
            'name'     => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_content'] = [
            'name'      => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'priority'  => 10,
            'kit_style' => true,
        ];

        $this->segments['style_flip'] = [
            'name'       => esc_html__( 'Flip Card', 'jeg-elementor-kit' ),
            'priority'   => 11,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_pie_chart_type',
                    'operator' => '==',
                    'value'    => 'flip',
                ],
            ],
        ];

        $this->segments['style_chart'] = [
            'name'      => esc_html__( 'Chart', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_content_chart'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Chart Content', 'jeg-elementor-kit' ),
            'default' => 'percentage',
            'segment' => 'segment_content',
            'options' => [
                'percentage' => esc_html__( 'Percentage', 'jeg-elementor-kit' ),
                'icon'       => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_content_icon_type'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Icon Type', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => 'icon',
            'options'    => [
                'icon'  => [
                    'title' => esc_html__( 'Icon', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-icons',
                ],
                'image' => [
                    'title' => esc_html__( 'Image', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-image',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_chart',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
            ],
        ];

        $this->options['sg_content_icon_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Choose Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-chart-area',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_chart',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
                [
                    'field'    => 'sg_content_icon_type',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
            ],
        ];

        $this->options['sg_content_icon_image'] = [
            'type'       => 'image',
            'title'      => esc_html__( 'Choose Image ', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => \Elementor\Utils::get_placeholder_image_src(),
            'dependency' => [
                [
                    'field'    => 'sg_content_chart',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
                [
                    'field'    => 'sg_content_icon_type',
                    'operator' => '==',
                    'value'    => 'image',
                ],
            ],
        ];

        $this->options['sg_content_image_size'] = [
            'type'       => 'imagesize',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_chart',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
                [
                    'field'    => 'sg_content_icon_type',
                    'operator' => '==',
                    'value'    => 'image',
                ],
            ],
        ];

        $this->options['sg_content_percentage'] = [
            'type'    => 'slider',
            'title'   => esc_html__( 'Percentage', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
            'default' => 80,
            'options' => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
        ];

        $this->options['sg_content_animation_duration'] = [
            'type'    => 'slider',
            'title'   => esc_html__( 'Animation Duration', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
            'default' => 3600,
            'options' => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
            ],
        ];

        $this->options['sg_content_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Content', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_title_html_tag'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Title HTML Tag', 'jeg-elementor-kit' ),
            'default'    => 'h2',
            'segment'    => 'segment_content',
            'options'    => [
                'h1'   => 'H1',
                'h2'   => 'H2',
                'h3'   => 'H3',
                'h4'   => 'H4',
                'h5'   => 'H5',
                'h6'   => 'H6',
                'div'  => 'div',
                'span' => 'span',
                'p'    => 'p',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_title'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => esc_html__( 'Pie Chart', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_description'] = [
            'type'       => 'textarea',
            'title'      => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_pie_chart_type'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Content Type', 'jeg-elementor-kit' ),
            'default'    => 'static',
            'segment'    => 'segment_content',
            'options'    => [
                'static'      => esc_html__( 'Static', 'jeg-elementor-kit' ),
                'flip'        => esc_html__( 'Flip Card', 'jeg-elementor-kit' ),
                'float_right' => esc_html__( 'Float Right', 'jeg-elementor-kit' ),
                'float_left'  => esc_html__( 'Float Left', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_content_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart',
            'attribute'  => 'text-align',
        ];

        $this->options['st_content_justify'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Justify', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'flex-start'    => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-left',
                ],
                'center'        => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-center',
                ],
                'flex-end'      => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-right',
                ],
                'space-between' => [
                    'title' => esc_html__( 'Justify', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-justify',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .chart-float',
            'attribute'  => 'justify-content',
            'dependency' => [
                [
                    'field'    => 'sg_content_pie_chart_type',
                    'operator' => 'in',
                    'value'    => ['float_right', 'float_left'],
                ],
            ],
        ];

        $this->options['st_content_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
            'attribute' => 'padding',
        ];

        $this->options['st_content_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
            'attribute' => 'margin',
        ];

        $this->options['st_content_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
            'attribute' => 'border-radius',
        ];

        $this->options['st_content__spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Content Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-pie-chart .chart-float.content-right .chart-content, {{WRAPPER}} .jeg-elementor-kit.jkit-pie-chart .chart-float.content-left .chart-diagram' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_pie_chart_type',
                    'operator' => 'in',
                    'value'    => ['float_right', 'float_left'],
                ],
            ],
        ];

        $this->options['st_content_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_content',
        ];

        $this->options['st_content_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_content_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
        ];

        $this->options['st_content_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart',
        ];

        $this->options['st_content_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_content',
        ];

        $this->options['st_content_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_content_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart:hover',
        ];

        $this->options['st_content_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart:hover',
        ];

        $this->options['st_content_hover_animation'] = [
            'type'    => 'hoveranimation',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_content',
        ];

        $this->options['st_content_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_content',
        ];

        $this->options['st_content_title_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-title',
            'responsive' => true,
            'segment'    => 'style_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_title_typography'] = [
            'type'       => 'typography',
            'title'      => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-title',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_title_margin'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Title Margin', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-title',
            'attribute'  => 'margin',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_description_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Description Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-description',
            'responsive' => true,
            'segment'    => 'style_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_description_typography'] = [
            'type'       => 'typography',
            'title'      => esc_html__( 'Description Typography', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-description',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_description_margin'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Description Margin', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-description',
            'attribute'  => 'margin',
            'dependency' => [
                [
                    'field'    => 'sg_content_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_flip_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_flip',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .content-back',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_flip_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_flip',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .content-back',
            'attribute' => 'padding',
        ];

        $this->options['st_flip_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_flip',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .content-back',
            'attribute' => 'border-radius',
        ];

        $this->options['st_flip_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_flip',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .content-back',
        ];

        $this->options['st_flip_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_flip',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .content-back',
        ];

        $this->options['st_chart_size'] = [
            'type'    => 'slider',
            'title'   => esc_html__( 'Pie Chart Size', 'jeg-elementor-kit' ),
            'segment' => 'style_chart',
            'default' => 150,
            'options' => [
                'min'  => 100,
                'max'  => 250,
                'step' => 1,
            ],
        ];

        $this->options['st_chart_cutout'] = [
            'type'    => 'slider',
            'title'   => esc_html__( 'Cutout Percentage', 'jeg-elementor-kit' ),
            'segment' => 'style_chart',
            'default' => 90,
            'options' => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
        ];

        $this->options['st_chart_bar_color_type'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Chart Content', 'jeg-elementor-kit' ),
            'default' => 'normal',
            'segment' => 'style_chart',
            'options' => [
                'normal'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
                'gradient' => esc_html__( 'Gradient', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['st_chart_bar_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Bar Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_chart',
            'dependency' => [
                [
                    'field'    => 'st_chart_bar_color_type',
                    'operator' => '==',
                    'value'    => 'normal',
                ],
            ],
        ];

        $this->options['st_chart_bar_gradient_color1'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Gradient Color 1', 'jeg-elementor-kit' ),
            'segment'    => 'style_chart',
            'dependency' => [
                [
                    'field'    => 'st_chart_bar_color_type',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_chart_bar_gradient_color2'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Gradient Color 2', 'jeg-elementor-kit' ),
            'segment'    => 'style_chart',
            'dependency' => [
                [
                    'field'    => 'st_chart_bar_color_type',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_chart_bar_background'] = [
            'type'    => 'color',
            'title'   => esc_html__( 'Bar Background', 'jeg-elementor-kit' ),
            'segment' => 'style_chart',
        ];

        $this->options['st_chart_content_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Content Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-content',
            'responsive' => true,
            'segment'    => 'style_chart',
        ];

        $this->options['st_chart_content_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Content Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_chart',
            'selectors' => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-content',
        ];

        $this->options['st_chart_image_width'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Image Width (%)', 'jeg-elementor-kit' ),
            'segment'      => 'style_chart',
            'default'      => 100,
            'default_unit' => '%',
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'        => ['%'],
            'responsive'   => true,
            'selectors'    => '.jeg-elementor-kit.jkit-pie-chart .pie-chart-content img',
            'attribute'    => 'max-width',
            'dependency'   => [
                [
                    'field'    => 'sg_content_chart',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
                [
                    'field'    => 'sg_content_icon_type',
                    'operator' => '==',
                    'value'    => 'image',
                ],
            ],
        ];

        parent::additional_style();
    }
}
