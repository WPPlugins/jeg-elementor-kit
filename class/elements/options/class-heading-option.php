<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Heading_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Heading_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Heading', 'jeg-elementor-kit' );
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
        $this->segments['segment_title'] = [
            'name'     => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_subtitle'] = [
            'name'     => esc_html__( 'Subtitle', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->segments['segment_description'] = [
            'name'     => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];

        $this->segments['segment_shadow'] = [
            'name'     => esc_html__( 'Shadow Text', 'jeg-elementor-kit' ),
            'priority' => 13,
        ];

        $this->segments['segment_separator'] = [
            'name'     => esc_html__( 'Separator', 'jeg-elementor-kit' ),
            'priority' => 14,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_general'] = [
            'name'      => esc_html__( 'General', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_title'] = [
            'name'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_focused'] = [
            'name'      => esc_html__( 'Focused Title', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_subtitle'] = [
            'name'       => esc_html__( 'Subtitle', 'jeg-elementor-kit' ),
            'priority'   => 14,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_description'] = [
            'name'       => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'priority'   => 15,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_description_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_separator'] = [
            'name'       => esc_html__( 'Separator', 'jeg-elementor-kit' ),
            'priority'   => 16,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_separator_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_shadow'] = [
            'name'       => esc_html__( 'Shadow Text', 'jeg-elementor-kit' ),
            'priority'   => 17,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_shadow_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_title_before'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Before Focused Title', 'jeg-elementor-kit' ),
            'segment' => 'segment_title',
            'default' => esc_html__( 'Trending ', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_title_focused'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Focused Title', 'jeg-elementor-kit' ),
            'segment' => 'segment_title',
            'default' => esc_html__( 'Stories', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_title_after'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'After Focused Title', 'jeg-elementor-kit' ),
            'segment' => 'segment_title',
        ];

        $this->options['sg_title_html_tag'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'HTML Tag', 'jeg-elementor-kit' ),
            'default' => 'h2',
            'segment' => 'segment_title',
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

        $this->options['sg_title_border_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Border', 'jeg-elementor-kit' ),
            'segment' => 'segment_title',
        ];

        $this->options['sg_title_border_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Border Position', 'jeg-elementor-kit' ),
            'default'    => 'start',
            'segment'    => 'segment_title',
            'options'    => [
                'start' => esc_html__( 'Start', 'jeg-elementor-kit' ),
                'end'   => esc_html__( 'End', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_title_float_left'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Float Left', 'jeg-elementor-kit' ),
            'segment' => 'segment_title',
        ];

        $this->options['sg_title_width'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Title Width', 'jeg-elementor-kit' ),
            'segment'      => 'segment_title',
            'options'      => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive'   => true,
            'units'        => ['px', '%'],
            'default_unit' => '%',
            'selectors'    => '.jeg-elementor-kit.jkit-heading.title-float-left .jkit-heading-title-wrapper',
            'attribute'    => 'width',
            'dependency'   => [
                [
                    'field'    => 'sg_title_float_left',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_subtitle_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Subtitle', 'jeg-elementor-kit' ),
            'segment' => 'segment_subtitle',
        ];

        $this->options['sg_subtitle_border_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Border Subtitle', 'jeg-elementor-kit' ),
            'segment'    => 'segment_subtitle',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_subtitle_outline_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Show Outline', 'jeg-elementor-kit' ),
            'segment'    => 'segment_subtitle',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_subtitle_heading'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Heading Sub Title', 'jeg-elementor-kit' ),
            'segment'    => 'segment_subtitle',
            'default'    => esc_html__( 'Lorem ipsum dolor set amet', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_subtitle_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Subtitle Position', 'jeg-elementor-kit' ),
            'default'    => 'after',
            'segment'    => 'segment_subtitle',
            'options'    => [
                'before' => esc_html__( 'Before Title', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After Title', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_title_float_left!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_subtitle_html_tag'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'HTML Tag', 'jeg-elementor-kit' ),
            'default'    => 'h3',
            'segment'    => 'segment_subtitle',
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
                    'field'    => 'sg_subtitle_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_description_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Description', 'jeg-elementor-kit' ),
            'segment' => 'segment_description',
        ];

        $this->options['sg_description'] = [
            'type'       => 'wysiwyg',
            'title'      => esc_html__( 'Heading Description', 'jeg-elementor-kit' ),
            'default'    => esc_html__( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s.', 'jeg-elementor-kit' ),
            'segment'    => 'segment_description',
            'dependency' => [
                [
                    'field'    => 'sg_description_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_description_max_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Maximum Width', 'jeg-elementor-kit' ),
            'segment'    => 'segment_description',
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-description',
            'attribute'  => 'max-width',
            'dependency' => [
                [
                    'field'    => 'sg_description_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_shadow_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Shadow Text', 'jeg-elementor-kit' ),
            'segment' => 'segment_shadow',
        ];

        $this->options['sg_shadow_content'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'segment'    => 'segment_shadow',
            'default'    => esc_html__( 'news', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_shadow_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_separator_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Separator', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_separator',
        ];

        $this->options['sg_separator_style'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Separator Style', 'jeg-elementor-kit' ),
            'default'    => 'dotted',
            'segment'    => 'segment_separator',
            'options'    => [
                'dotted'       => esc_html__( 'Dotted', 'jeg-elementor-kit' ),
                'solid'        => esc_html__( 'Solid', 'jeg-elementor-kit' ),
                'solid-star'   => esc_html__( 'Solid with Star', 'jeg-elementor-kit' ),
                'solid-bullet' => esc_html__( 'Solid with Bullet', 'jeg-elementor-kit' ),
                'custom'       => esc_html__( 'Custom', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_separator_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_separator_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Separator Style', 'jeg-elementor-kit' ),
            'default'    => 'after',
            'segment'    => 'segment_separator',
            'options'    => [
                'top'    => esc_html__( 'Top', 'jeg-elementor-kit' ),
                'before' => esc_html__( 'Before Title', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After Title', 'jeg-elementor-kit' ),
                'bottom' => esc_html__( 'Bottom', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_separator_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_separator_image'] = [
            'type'       => 'image',
            'title'      => esc_html__( 'Choose Image ', 'jeg-elementor-kit' ),
            'segment'    => 'segment_separator',
            'dependency' => [
                [
                    'field'    => 'sg_separator_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_separator_style',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['sg_separator_image_size'] = [
            'type'       => 'imagesize',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'    => 'segment_separator',
            'default'    => 'thumbnail',
            'dependency' => [
                [
                    'field'    => 'sg_separator_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_separator_style',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_general_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_general',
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
            'default'    => 'left',
            'selectors'  => '.jeg-elementor-kit.jkit-heading',
            'attribute'  => 'text-align',
        ];

        $this->options['st_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title',
        ];

        $this->options['st_title_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title',
        ];

        $this->options['st_title_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title',
            'attribute' => 'margin',
        ];

        $this->options['st_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title',
        ];

        $this->options['st_title_border_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_title_border_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title.border-enable:before',
            'options'   => [
                'gradient',
            ],
        ];

        $this->options['st_title_border_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'default'    => 4,
            'options'    => [
                'min'  => 0,
                'max'  => 50,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title.border-enable:before',
            'attribute'  => 'width',
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_title_border_height'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'      => 'style_title',
            'default'      => 100,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive'   => true,
            'units'        => ['px', '%', 'em'],
            'default_unit' => '%',
            'selectors'    => '.jeg-elementor-kit.jkit-heading .heading-section-title.border-enable:before',
            'attribute'    => 'height',
            'dependency'   => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_title_border_vertical_position'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Vertical Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'default'    => 0,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title.border-enable:before',
            'attribute'  => 'top',
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_title_border_left_gap'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Left Gap', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'default'    => 30,
            'options'    => [
                'min'  => 0,
                'max'  => 150,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', '%', 'em'],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-title.border-enable.end'   => 'padding-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-title.border-enable.end~*' => 'padding-right: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_title_border_position',
                    'operator' => '==',
                    'value'    => 'end',
                ],
            ],
        ];

        $this->options['st_title_border_right_gap'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Right Gap', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'default'    => 30,
            'options'    => [
                'min'  => 0,
                'max'  => 150,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', '%', 'em'],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-title.border-enable.start'   => 'padding-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-title.border-enable.start~*' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_title_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_title_border_position',
                    'operator' => '==',
                    'value'    => 'start',
                ],
            ],
        ];

        $this->options['st_focused_color_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Color Style', 'jeg-elementor-kit' ),
            'default' => 'color',
            'segment' => 'style_focused',
            'options' => [
                'color'    => 'Color',
                'gradient' => 'Gradient',
            ],
        ];

        $this->options['st_focused_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_focused',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
            'dependency' => [
                [
                    'field'    => 'st_focused_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_focused_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_focused',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'st_focused_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_focused_gradient_color'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_focused',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title > span.style-gradient',
            'options'    => [
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'st_focused_color_style',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_focused_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_focused',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
        ];

        $this->options['st_focused_text_decoration_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Decoration Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_focused',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
            'attribute'  => 'text-decoration-color',
        ];

        $this->options['st_focused_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_focused',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
        ];

        $this->options['st_focused_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_focused',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-title > span',
            'attribute' => 'padding',
        ];

        $this->options['st_subtitle_color_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Color Style', 'jeg-elementor-kit' ),
            'default' => 'color',
            'segment' => 'style_subtitle',
            'options' => [
                'color'    => 'Color',
                'gradient' => 'Gradient',
            ],
        ];

        $this->options['st_subtitle_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle',
            'dependency' => [
                [
                    'field'    => 'st_subtitle_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_subtitle_gradient_color'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.style-gradient',
            'options'    => [
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'st_subtitle_color_style',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_subtitle_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_subtitle',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle',
        ];

        $this->options['st_subtitle_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_subtitle',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle',
            'attribute' => 'margin',
        ];

        $this->options['st_subtitle_border_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'default'    => 3,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:before' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:after'  => 'height: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_vertical_position'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Vertical Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'options'    => [
                'min'  => -20,
                'max'  => 20,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:before' => 'transform: -webkit-transform: translateY({{SIZE}}{{UNIT}}); -o-transform: translateY({{SIZE}}{{UNIT}}); -moz-transform: translateY({{SIZE}}{{UNIT}}); -ms-transform: translateY({{SIZE}}{{UNIT}}); transform: translateY({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:after'  => 'transform: -webkit-transform: translateY({{SIZE}}{{UNIT}}); -o-transform: translateY({{SIZE}}{{UNIT}}); -moz-transform: translateY({{SIZE}}{{UNIT}}); -ms-transform: translateY({{SIZE}}{{UNIT}}); transform: translateY({{SIZE}}{{UNIT}});',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_left_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Border Left', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_left_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:before',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_left_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'default'    => 40,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:before',
            'attribute'  => 'width',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_left_margin'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:before',
            'attribute'  => 'margin',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_right_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Border Right', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_right_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:after',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_right_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'default'    => 40,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:after',
            'attribute'  => 'width',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_border_right_margin'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.border-enable:after',
            'attribute'  => 'margin',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_border_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_outline_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Outline', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_outline_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_outline_border'] = [
            'type'       => 'border',
            'title'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.outline-enable',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_outline_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_outline_padding'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.outline-enable',
            'attribute'  => 'padding',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_outline_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_outline_margin'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.outline-enable',
            'attribute'  => 'margin',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_outline_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_subtitle_outline_border_radius'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'    => 'style_subtitle',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-subtitle.outline-enable',
            'attribute'  => 'border-radius',
            'dependency' => [
                [
                    'field'    => 'sg_subtitle_outline_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_subtitle_border_enable!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_description',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .heading-section-description',
        ];

        $this->options['st_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-description',
        ];

        $this->options['st_description_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-description',
            'attribute' => 'margin',
        ];

        $this->options['sg_separator_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_separator',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-dotted, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-star, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-bullet' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_separator_style!',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['sg_separator_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_separator',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper:not(.style-custom), {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-dotted:after' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_separator_style!',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['st_separator_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_separator',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-heading .heading-section-separator',
            'attribute' => 'margin',
        ];

        $this->options['st_separator_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_separator',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-dotted, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid'                        => 'background: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-dotted:after'                                                                                              => 'background-color: {{VALUE}}; box-shadow: 9px 0 0 0 {{VALUE}}, 18px 0 0 0 {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-bullet, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-star'             => 'background: linear-gradient(90deg, {{VALUE}} 0, {{VALUE}} 38%, rgba(255,255,255,0) 38%, rgba(255,255,255,0) 62%, {{VALUE}} 62%, {{VALUE}} 100%)',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-bullet:after, {{WRAPPER}} .jeg-elementor-kit.jkit-heading .separator-wrapper.style-solid-star:after' => 'background-color: {{VALUE}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_separator_style!',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['st_shadow_position'] = [
            'type'               => 'dimension',
            'title'              => esc_html__( 'Position', 'jeg-elementor-kit' ),
            'segment'            => 'style_shadow',
            'units'              => ['px', '%', 'em', 'rem', 'vw'],
            'selectors'          => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-heading .shadow-text' => 'top: {{TOP}}{{UNIT}}; left: {{LEFT}}{{UNIT}};',
                ],
            ],
            'allowed_dimensions' => ['top', 'left'],
            'default'            => [
                'top'      => '-48',
                'right'    => '',
                'bottom'   => '',
                'left'     => '18',
                'unit'     => '%',
                'isLinked' => false,
            ],
        ];

        $this->options['st_shadow_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_shadow',
            'selectors' => '.jeg-elementor-kit.jkit-heading .shadow-text',
        ];

        $this->options['st_shadow_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_shadow',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .shadow-text',
            'attribute'  => '-webkit-text-fill-color',
        ];

        $this->options['st_shadow_border_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Border Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_shadow',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .shadow-text',
            'attribute'  => '-webkit-text-stroke-color',
        ];

        $this->options['st_shadow_border_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Border Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_shadow',
            'options'    => [
                'min'  => 0,
                'max'  => 80,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-heading .shadow-text',
            'attribute'  => '-webkit-text-stroke-width',
        ];

        parent::additional_style();
    }
}
