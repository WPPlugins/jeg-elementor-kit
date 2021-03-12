<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Portfolio_Gallery_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Portfolio_Gallery_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Portfolio Gallery', 'jeg-elementor-kit' );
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
        $this->segments['segment_setting'] = [
            'name'     => esc_html__( 'Setting', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_gallery'] = [
            'name'     => esc_html__( 'Gallery', 'jeg-elementor-kit' ),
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
            'priority'  => 10,
            'kit_style' => true,
        ];

        $this->segments['style_title'] = [
            'name'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_more'] = [
            'name'      => esc_html__( 'View More', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_active'] = [
            'name'      => esc_html__( 'Active Item', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_setting_behavior'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Active Behavior', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
            'default' => 'hover',
            'options' => [
                'hover' => esc_html__( 'On Hover', 'jeg-elementor-kit' ),
                'click' => esc_html__( 'On Click', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_title_tag'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Title HTML Tag', 'jeg-elementor-kit' ),
            'default' => 'h2',
            'segment' => 'segment_setting',
            'options' => [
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
        ];

        $this->options['sg_setting_column'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Column', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 5,
            'options'    => [
                'min'  => 1,
                'max'  => 10,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-portfolio-gallery .row-item' => '-ms-flex: 0 0 calc(100% / {{SIZE}}); flex: 0 0 calc(100% / {{SIZE}}); max-width: calc(100% / {{SIZE}});',
                ],
            ],
        ];

        $this->options['sg_setting_more_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable View More', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_gallery_image_size'] = [
            'type'    => 'imagesize',
            'title'   => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'default' => 'large',
            'segment' => 'segment_gallery',
        ];

        $this->options['sg_gallery_list'] = [
            'type'        => 'repeater',
            'title'       => esc_html__( 'Gallery List', 'jeg-elementor-kit' ),
            'segment'     => 'segment_gallery',
            'title_field' => '{{ sg_gallery_list_title }}',
            'fields'      => [
                'sg_gallery_list_title'              => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'Title', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_subtitle'           => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Sub Title', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'Sub Title', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_more_link'          => [
                    'type'    => 'link',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'View More Link', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_more_text'          => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'View More Text', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'View More', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_more_icon'          => [
                    'type'    => 'iconpicker',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Load More Icon', 'jeg-elementor-kit' ),
                    'default' => [
                        'value'   => 'fas fa-angle-right',
                        'library' => 'fa-solid',
                    ],
                ],
                'sg_gallery_list_more_icon_position' => [
                    'type'    => 'select',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Load More Icon Position', 'jeg-elementor-kit' ),
                    'default' => 'after',
                    'options' => [
                        'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                        'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
                    ],
                ],
                'sg_gallery_list_image'              => [
                    'type'    => 'image',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Image', 'jeg-elementor-kit' ),
                    'default' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'sg_gallery_list_current'            => [
                    'type'        => 'checkbox',
                    'title'       => esc_html__( 'Set Current Item', 'jeg-elementor-kit' ),
                    'segment'     => 'sg_gallery_list',
                    'description' => esc_html( 'Current item will be set to the last item', 'jeg-elementor-kit' ),
                ],
                // 'sg_gallery_border_right_width'      => [
                //     'type'       => 'slider',
                //     'title'      => esc_html__( 'Border Right Width', 'jeg-elementor-kit' ),
                //     'segment'    => 'sg_gallery_list',
                //     'options'    => [
                //         'min'  => 0,
                //         'max'  => 10,
                //         'step' => 1,
                //     ],
                //     'responsive' => true,
                //     'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item{{CURRENT_ITEM}}',
                //     'attribute'  => 'border-right-width',
                // ],
            ],
            'default'     => [
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_container_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
            'attribute' => 'margin',
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
            'attribute' => 'padding',
        ];

        $this->options['st_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
            'attribute' => 'border-radius',
        ];

        $this->options['st_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_container_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
        ];

        $this->options['st_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery',
        ];

        $this->options['st_container_row_height'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Row Height', 'jeg-elementor-kit' ),
            'segment'      => 'style_container',
            'default'      => 90,
            'units'        => ['px', 'em', 'vh'],
            'default_unit' => 'vh',
            'options'      => [
                'min'  => 1,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive'   => true,
            'selectors'    => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item',
            'attribute'    => 'height',
        ];

        $this->options['st_title_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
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
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info',
            'attribute'  => 'text-align',
        ];

        $this->options['st_title_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info',
            'attribute' => 'padding',
        ];

        $this->options['st_title_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'separator' => 'before',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info:after',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_title_title_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'separator' => 'before',
        ];

        $this->options['st_title_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-title',
        ];

        $this->options['st_title_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-title',
            'responsive' => true,
            'segment'    => 'style_title',
        ];

        $this->options['st_title_hover_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Title Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item:hover .row-item-info .info-title',
            'responsive' => true,
            'segment'    => 'style_title',
        ];

        $this->options['st_title_title_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-title',
        ];

        $this->options['st_title_hover_title_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Hover Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item:hover .row-item-info .info-title',
        ];

        $this->options['st_title_subtitle_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Sub Title', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'separator' => 'before',
        ];

        $this->options['st_title_subtitle_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Sub Title Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-subtitle',
        ];

        $this->options['st_title_subtitle_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Sub Title Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-subtitle',
            'responsive' => true,
            'segment'    => 'style_title',
        ];

        $this->options['st_title_hover_subtitle_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Sub Title Hover Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item:hover .row-item-info .info-subtitle',
            'responsive' => true,
            'segment'    => 'style_title',
        ];

        $this->options['st_title_subtitle_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Sub Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-info .info-title',
        ];

        $this->options['st_title_subtitle_hover_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Sub Title Hover Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item:hover .row-item-info .info-title',
        ];

        $this->options['st_more_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_more',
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
            'default'    => 'right',
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more',
            'attribute'  => 'text-align',
        ];

        $this->options['st_more_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
            'attribute' => 'margin',
        ];

        $this->options['st_more_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
        ];

        $this->options['st_more_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_more',
            'default'    => 5,
            'options'    => [
                'min'  => 1,
                'max'  => 50,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-portfolio-gallery .row-item-more.position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-portfolio-gallery .row-item-more.position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_more_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_more',
        ];

        $this->options['st_more_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_more',
        ];

        $this->options['st_more_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
            'responsive' => true,
            'segment'    => 'style_more',
        ];

        $this->options['st_more_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_more_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
            'attribute' => 'padding',
        ];

        $this->options['st_more_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
            'attribute' => 'border-radius',
        ];

        $this->options['st_more_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
        ];

        $this->options['st_more_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
        ];

        $this->options['st_more_normal_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Normal Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more a',
        ];

        $this->options['st_more_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_more',
        ];

        $this->options['st_more_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_more',
        ];

        $this->options['st_more_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'selectors'  => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
            'responsive' => true,
            'segment'    => 'style_more',
        ];

        $this->options['st_more_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_more_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
            'attribute' => 'padding',
        ];

        $this->options['st_more_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
            'attribute' => 'border-radius',
        ];

        $this->options['st_more_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
        ];

        $this->options['st_more_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
        ];

        $this->options['st_more_hover_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Hover Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_more',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item-more:hover a',
        ];

        $this->options['st_more_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_more',
        ];

        $this->options['st_more_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_more',
        ];

        $this->options['st_active_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_active',
            'selectors' => '.jeg-elementor-kit.jkit-portfolio-gallery .row-item.current-item:before',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        parent::additional_style();
    }
}
