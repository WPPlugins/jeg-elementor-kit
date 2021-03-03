<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Image_Box_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Image_Box_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Image Box', 'jeg-elementor-kit' );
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
        $this->segments['segment_image'] = [
            'name'     => esc_html__( 'Image', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_body'] = [
            'name'     => esc_html__( 'Body', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->segments['segment_button'] = [
            'name'     => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_image'] = [
            'name'      => esc_html__( 'Image', 'jeg-elementor-kit' ),
            'priority'  => 10,
            'kit_style' => true,
        ];

        $this->segments['style_body'] = [
            'name'      => esc_html__( 'Body', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_container'] = [
            'name'      => esc_html__( 'Container', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_button'] = [
            'name'       => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'   => 13,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_button_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_floating'] = [
            'name'       => esc_html__( 'Floating', 'jeg-elementor-kit' ),
            'priority'   => 14,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_image_content_style',
                    'operator' => '==',
                    'value'    => 'floating',
                ],
            ],
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_image_choose'] = [
            'type'    => 'image',
            'title'   => esc_html__( 'Choose Image ', 'jeg-elementor-kit' ),
            'segment' => 'segment_image',
            'default' => \Elementor\Utils::get_placeholder_image_src(),
        ];

        $this->options['sg_image_image_size'] = [
            'type'    => 'imagesize',
            'title'   => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment' => 'segment_image',
        ];

        $this->options['sg_image_content_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Content Style', 'jeg-elementor-kit' ),
            'segment' => 'segment_image',
            'default' => 'default',
            'options' => [
                'default'  => esc_html__( 'Default', 'jeg-elementor-kit' ),
                'floating' => esc_html__( 'Floating', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_image_equal_height'] = [
            'type'         => 'select',
            'title'        => esc_html__( 'Equal Height', 'jeg-elementor-kit' ),
            'default'      => 'disable',
            'segment'      => 'segment_image',
            'options'      => [
                'disable' => esc_html__( 'Disable', 'jeg-elementor-kit' ),
                'enable'  => esc_html__( 'Enable', 'jeg-elementor-kit' ),
            ],
            'responsive'   => true,
            'prefix_class' => 'jkit-equal-height-',
            'selectors'    => [
                'custom' => [
                    '{{WRAPPER}}.jkit-equal-height-enable, {{WRAPPER}}.jkit-equal-height-enable .elementor-widget-container, {{WRAPPER}}.jkit-equal-height-enable .jeg-elementor-kit.jkit-image-box, {{WRAPPER}}.jkit-equal-height-enable .jeg-elementor-kit.jkit-image-box .image-box-body .body-inner' => 'height: 100%;',
                ],
            ],
            'dependency'   => [
                [
                    'field'    => 'sg_image_content_style',
                    'operator' => '==',
                    'value'    => 'default',
                ],
            ],
        ];

        $this->options['sg_image_link_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Link', 'jeg-elementor-kit' ),
            'segment' => 'segment_image',
        ];

        $this->options['sg_image_link'] = [
            'type'       => 'link',
            'title'      => esc_html__( 'Link', 'jeg-elementor-kit' ),
            'segment'    => 'segment_image',
            'dependency' => [
                [
                    'field'    => 'sg_image_link_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_body_title'] = [
            'type'    => 'text',
            'segment' => 'segment_body',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'default' => esc_html__( 'Image Box', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_body_title_tag'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Title HTML Tag', 'jeg-elementor-kit' ),
            'default' => 'h2',
            'segment' => 'segment_body',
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

        $this->options['sg_body_title_icon'] = [
            'type'    => 'iconpicker',
            'title'   => esc_html__( 'Title Icon', 'jeg-elementor-kit' ),
            'segment' => 'segment_body',
        ];

        $this->options['sg_body_title_icon_position'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Title Icon Position', 'jeg-elementor-kit' ),
            'default' => 'before',
            'segment' => 'segment_body',
            'options' => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_body_description'] = [
            'type'    => 'textarea',
            'segment' => 'segment_body',
            'title'   => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'default' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_body_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'segment_body',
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
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
            'attribute'  => 'text-align',
            'default'    => 'center',
        ];

        $this->options['sg_body_enable_hover_border_bottom'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Hover Border Bottom', 'jeg-elementor-kit' ),
            'segment' => 'segment_body',
        ];

        $this->options['sg_body_hover_border_bottom_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Border Bottom Color', 'jeg-elementor-kit' ),
            'segment'    => 'segment_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .border-bottom',
            'attribute'  => 'background-color',
            'dependency' => [
                [
                    'field'    => 'sg_body_enable_hover_border_bottom',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_body_hover_direction'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Hover Direction', 'jeg-elementor-kit' ),
            'default'    => 'top',
            'segment'    => 'segment_body',
            'default'    => 'left',
            'options'    => [
                'left'  => esc_html__( 'From Left', 'jeg-elementor-kit' ),
                'right' => esc_html__( 'From Right', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_body_enable_hover_border_bottom',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_button_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Button', 'jeg-elementor-kit' ),
            'segment' => 'segment_button',
        ];

        $this->options['sg_button_label'] = [
            'type'       => 'text',
            'segment'    => 'segment_button',
            'title'      => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'default'    => esc_html__( 'Learn More', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_button_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_button_link'] = [
            'type'       => 'link',
            'title'      => esc_html__( 'Link', 'jeg-elementor-kit' ),
            'segment'    => 'segment_button',
            'dependency' => [
                [
                    'field'    => 'sg_button_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_button_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_button',
            'dependency' => [
                [
                    'field'    => 'sg_button_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_button_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_button',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_button_enable',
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
        $this->options['st_image_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-header img',
            'attribute' => 'padding',
        ];

        $this->options['st_image_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-header img',
            'attribute' => 'border-radius',
        ];

        $this->options['st_image_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_image',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'units'      => ['px', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-header img',
            'attribute'  => 'height',
            'responsive' => true,
        ];

        $this->options['st_image_object_fit'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Object Fit', 'jeg-elementor-kit' ),
            'default'    => 'cover',
            'segment'    => 'style_image',
            'options'    => [
                'cover'      => esc_html__( 'Cover', 'jeg-elementor-kit' ),
                'contain'    => esc_html__( 'Contain', 'jeg-elementor-kit' ),
                'fill'       => esc_html__( 'Fill', 'jeg-elementor-kit' ),
                'scale-down' => esc_html__( 'Scale Down', 'jeg-elementor-kit' ),
                'none'       => esc_html__( 'None', 'jeg-elementor-kit' ),
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-header img',
            'attribute'  => 'object-fit',
        ];

        $this->options['st_image_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_image',
        ];

        $this->options['st_image_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_image',
        ];

        $this->options['st_image_normal_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Normal Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_image',
            'default'      => 100,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'        => ['%'],
            'default_unit' => '%',
            'selectors'    => '.jeg-elementor-kit.jkit-image-box .image-box-header img',
            'attribute'    => 'opacity',
            'responsive'   => true,
        ];

        $this->options['st_image_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_image',
        ];

        $this->options['st_image_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_image',
        ];

        $this->options['st_image_hover_opacity'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Hover Opacity', 'jeg-elementor-kit' ),
            'segment'      => 'style_image',
            'default'      => 100,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'        => ['%'],
            'default_unit' => '%',
            'selectors'    => '.jeg-elementor-kit.jkit-image-box:hover .image-box-header img',
            'attribute'    => 'opacity',
            'responsive'   => true,
        ];

        $this->options['st_image_hover_scale'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Hover Scale', 'jeg-elementor-kit' ),
            'segment'    => 'style_image',
            'default'    => 1.1,
            'options'    => [
                'min'  => 1,
                'max'  => 2,
                'step' => 0.1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-image-box:hover .image-box-header img' => '-webkit-transform: scale({{SIZE}}); -o-transform: scale({{SIZE}}); -moz-transform: scale({{SIZE}}); -ms-transform: scale({{SIZE}}); transform: scale({{SIZE}});',
                ],
            ],
        ];

        $this->options['st_image_hover_animation'] = [
            'type'    => 'hoveranimation',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_image',
        ];

        $this->options['st_image_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_image',
        ];

        $this->options['st_image_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_image',
        ];

        $this->options['st_body_type'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_body_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
        ];

        $this->options['st_body_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
        ];

        $this->options['st_body_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
            'attribute' => 'padding',
        ];

        $this->options['st_body_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner',
            'attribute' => 'border-radius',
        ];

        $this->options['st_body_title_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'separator' => 'before',
        ];

        $this->options['st_body_title_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-title',
            'attribute' => 'margin',
        ];

        $this->options['st_body_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-title',
        ];

        $this->options['st_body_title_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-title i',
            'attribute'  => 'font-size',
            'responsive' => true,
        ];

        $this->options['st_body_title_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-image-box .image-box-body .body-title.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-image-box .image-box-body .body-title.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_body_title_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_body',
        ];

        $this->options['st_body_title_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_body',
        ];

        $this->options['st_body_title_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-title',
        ];

        $this->options['st_body_title_normal_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Icon Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-title i',
        ];

        $this->options['st_body_title_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_body',
        ];

        $this->options['st_body_title_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_body',
        ];

        $this->options['st_body_title_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box:hover .image-box-body .body-title',
        ];

        $this->options['st_body_title_hover_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Icon Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box:hover .image-box-body .body-title i',
        ];

        $this->options['st_body_title_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_body',
        ];

        $this->options['st_body_title_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'separator' => 'before',
        ];

        $this->options['st_body_description_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner .body-description',
            'attribute' => 'margin',
        ];

        $this->options['st_body_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_body',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner .body-description',
        ];

        $this->options['st_body_description_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .image-box-body .body-inner .body-description',
        ];

        $this->options['st_body_description_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_body',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box:hover .image-box-body .body-inner .body-description',
        ];

        $this->options['st_body_description_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_body',
        ];

        $this->options['st_body_description_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_body',
        ];

        $this->options['st_container_hover_animation'] = [
            'type'    => 'hoveranimation',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
        ];

        $this->options['st_button_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'      => ['px', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a i',
            'attribute'  => 'font-size',
            'responsive' => true,
        ];

        $this->options['st_button_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-image-box .button-box.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-image-box .button-box.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
            'attribute' => 'padding',
        ];

        $this->options['st_button_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
        ];

        $this->options['st_button_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
        ];

        $this->options['st_button_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a',
            'attribute' => 'border-radius',
        ];

        $this->options['st_button_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a:hover',
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a:hover',
        ];

        $this->options['st_button_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a:hover',
        ];

        $this->options['st_button_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-image-box .button-box .button-wrapper a:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_button_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_button',
        ];

        $this->options['st_floating_margin_top'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Top', 'jeg-elementor-kit' ),
            'segment'    => 'style_floating',
            'default'    => -50,
            'options'    => [
                'min'  => -100,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box.style-floating .image-box-body .body-inner',
            'attribute'  => 'margin-top',
            'responsive' => true,
        ];

        $this->options['st_floating_width'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'      => 'style_floating',
            'default'      => 90,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'        => ['%'],
            'default_unit' => '%',
            'selectors'    => '.jeg-elementor-kit.jkit-image-box.style-floating .image-box-body .body-inner',
            'attribute'    => 'width',
            'responsive'   => true,
        ];

        $this->options['st_floating_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_floating',
        ];

        $this->options['st_floating_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_floating',
        ];

        $this->options['st_floating_normal_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Normal Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_floating',
            'default'    => 90,
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box.style-floating .image-box-body .body-inner',
            'attribute'  => 'height',
            'responsive' => true,
        ];

        $this->options['st_floating_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_floating',
        ];

        $this->options['st_floating_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_floating',
        ];

        $this->options['st_floating_hover_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Hover Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_floating',
            'default'    => 220,
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-image-box.style-floating:hover .image-box-body .body-inner',
            'attribute'  => 'height',
            'responsive' => true,
        ];

        $this->options['st_floating_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_floating',
        ];

        $this->options['st_floating_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_floating',
        ];

        parent::additional_style();
    }

}
