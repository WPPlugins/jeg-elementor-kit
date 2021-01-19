<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Fun_Fact_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Fun_Fact_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Fun Fact', 'jeg-elementor-kit' );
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

        $this->segments['segment_icon'] = [
            'name'     => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->segments['segment_content'] = [
            'name'     => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_icon'] = [
            'name'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_content'] = [
            'name'      => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_super'] = [
            'name'      => esc_html__( 'Super', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_background'] = [
            'name'      => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_setting_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact',
            'attribute'  => 'text-align',
            'default'    => 'center',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_alignment',
            ],
        ];

        $this->options['sg_setting_html_tag'] = [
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

        $this->options['sg_setting_enable_hover_border_bottom'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Hover Border Bottom', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_setting_hover_border_bottom_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Border Bottom Color', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .border-bottom',
            'attribute'  => 'background-color',
            'dependency' => [
                [
                    'field'    => 'sg_setting_enable_hover_border_bottom',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_hover_border_bottom_color',
            ],
        ];

        $this->options['sg_setting_hover_direction'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Hover Direction', 'jeg-elementor-kit' ),
            'default'    => 'top',
            'segment'    => 'segment_setting',
            'default'    => 'left',
            'options'    => [
                'left'  => esc_html__( 'From Left', 'jeg-elementor-kit' ),
                'right' => esc_html__( 'From Right', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_setting_enable_hover_border_bottom',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_icon_type'] = [
            'type'    => 'radio',
            'title'   => esc_html__( 'Icon Type', 'jeg-elementor-kit' ),
            'segment' => 'segment_icon',
            'default' => 'icon',
            'options' => [
                'icon'  => [
                    'title' => esc_html__( 'Icon', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-icons',
                ],
                'image' => [
                    'title' => esc_html__( 'Image', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-image',
                ],
            ],
        ];

        $this->options['sg_icon_choose'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Choose Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-grip-horizontal',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_type',
                    'operator' => '==',
                    'value'    => 'icon',
                ],
            ],
        ];

        $this->options['sg_icon_image'] = [
            'type'       => 'image',
            'title'      => esc_html__( 'Choose Image ', 'jeg-elementor-kit' ),
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_type',
                    'operator' => '==',
                    'value'    => 'image',
                ],
            ],
        ];

        $this->options['sg_icon_image_size'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'    => 'segment_icon',
            'options'    => jkit_get_image_sizes_option(),
            'dependency' => [
                [
                    'field'    => 'sg_icon_type',
                    'operator' => '==',
                    'value'    => 'image',
                ],
            ],
        ];

        $this->options['sg_content_number_prefix'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Number Prefix', 'jeg-elementor-kit' ),
            'default' => '$',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_number'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Number', 'jeg-elementor-kit' ),
            'default' => '789',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_number_suffix'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Number Suffix', 'jeg-elementor-kit' ),
            'default' => 'M',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_title'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'default' => esc_html__( 'Dummy Text', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
        ];

        $this->options['sg_setting_enable_super'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Super', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_super'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Super', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => '+',
            'dependency' => [
                [
                    'field'    => 'sg_setting_enable_super',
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
        $this->options['st_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_color',
            ],
        ];

        $this->options['st_icon_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'attribute'  => 'background-color',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_bg_color',
            ],
        ];

        $this->options['st_icon_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_border',
            ],
        ];

        $this->options['st_icon_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_border_radius',
            ],
        ];

        $this->options['st_icon_hover'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_color',
            ],
        ];

        $this->options['st_icon_hover_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon:hover',
            'attribute'  => 'background-color',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_bg_color',
            ],
        ];

        $this->options['st_icon_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border',
            ],
        ];

        $this->options['st_icon_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border_radius',
            ],
        ];

        $this->options['st_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'default'    => 40,
            'options'    => [
                'min'  => 6,
                'max'  => 300,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'attribute'  => 'font-size',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_size',
            ],
        ];

        $this->options['st_icon_rotate'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Rotate', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 360,
                'step' => 1,
            ],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon' => ' transform: rotate({{SIZE}}deg);',
                ],
            ],
            'attribute'  => 'rotation',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_rotate',
            ],
        ];

        $this->options['st_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_margin',
            ],
        ];

        $this->options['st_icon_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_padding',
            ],
        ];

        $this->options['st_icon_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner > .icon',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_boxshadow',
            ],
        ];

        $this->options['st_content_number_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Number Count', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_number_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Number Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_number_color',
            ],
        ];

        $this->options['st_content_number_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Number Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_number_typography',
            ],
        ];

        $this->options['st_content_number_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper',
            'attribute'  => 'margin-bottom',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_number_spacing',
            ],
        ];

        $this->options['st_content_number_right_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Right Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .number',
            'attribute'  => 'margin-right',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_number_right_spacing',
            ],
        ];

        $this->options['st_content_title_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_title_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .title',
            'attribute'  => 'margin-bottom',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_spacing',
            ],
        ];

        $this->options['st_content_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .title',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_color',
            ],
        ];

        $this->options['st_content_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .title',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_typography',
            ],
        ];

        $this->options['st_content_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_padding',
            ],
        ];

        $this->options['st_super_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_super',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .super',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_super_color',
            ],
        ];

        $this->options['st_super_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_super',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .super',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_super_typography',
            ],
        ];

        $this->options['st_super_top'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Top', 'jeg-elementor-kit' ),
            'segment'    => 'style_super',
            'default'    => -5,
            'options'    => [
                'min'  => -100,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .super',
            'attribute'  => 'top',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_super_top',
            ],
        ];

        $this->options['st_super_left'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Horizontal Space', 'jeg-elementor-kit' ),
            'segment'    => 'style_super',
            'default'    => 0,
            'options'    => [
                'min'  => -5,
                'max'  => 20,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .super',
            'attribute'  => 'left',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_super_left',
            ],
        ];

        $this->options['st_super_vertical_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Vertical Position', 'jeg-elementor-kit' ),
            'default'    => 'super',
            'segment'    => 'style_super',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-fun-fact .fun-fact-inner .content .number-wrapper .super',
            'attribute'  => 'vertical-align',
            'options'    => [
                'super'    => esc_html__( 'Top', 'jeg-elementor-kit' ),
                'baseline' => esc_html__( 'Middle', 'jeg-elementor-kit' ),
                'sub'      => esc_html__( 'Bottom', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['st_background_type'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_type',
            ],
        ];

        $this->options['st_background_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_padding',
            ],
        ];

        $this->options['st_background_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_boxshadow',
            ],
        ];

        $this->options['st_background_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_border',
            ],
        ];

        $this->options['st_background_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_border_radius',
            ],
        ];

        $this->options['st_background_overlay_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Background Overlay', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact:before',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_overlay_color',
            ],
        ];

        $this->options['st_background_overlay_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Background Overlay', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_hover_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background Overlay', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-fun-fact:hover:before',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_background_overlay_hover_color',
            ],
        ];

        $this->options['st_background_hover_direction'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Hover Background Overlay Direction', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
            'default' => 'left',
            'options' => [
                'left'   => esc_html__( 'From Left', 'jeg-elementor-kit' ),
                'top'    => esc_html__( 'From Top', 'jeg-elementor-kit' ),
                'right'  => esc_html__( 'From Right', 'jeg-elementor-kit' ),
                'bottom' => esc_html__( 'From Bottom', 'jeg-elementor-kit' ),
                'arise'  => esc_html__( 'Arise', 'jeg-elementor-kit' ),
            ],
        ];
    }
}
