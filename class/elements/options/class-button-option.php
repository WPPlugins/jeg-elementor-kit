<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Button_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Button_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Button', 'jeg-elementor-kit' );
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
        $this->segments['style_button'] = [
            'name'      => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_border'] = [
            'name'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_shadow'] = [
            'name'      => esc_html__( 'Shadow', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_icon'] = [
            'name'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_content_label'] = [
            'type'        => 'text',
            'title'       => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'default'     => esc_html__( 'Click Here ', 'jeg-elementor-kit' ),
            'segment'     => 'segment_content',
            'label_block' => false,
        ];

        $this->options['sg_content_link'] = [
            'type'    => 'link',
            'title'   => esc_html__( 'Link', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_icon_enable'] = [
            'type'      => 'checkbox',
            'title'     => esc_html__( 'Add Icon', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Choose Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_content',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_content_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'default'    => 'center',
            'segment'    => 'segment_content',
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
            'selectors'  => '.jeg-elementor-kit.jkit-button',
            'attribute'  => 'text-align',
            'separator'  => 'before',
        ];

        $this->options['sg_content_class'] = [
            'type'        => 'text',
            'title'       => esc_html__( 'Class', 'jeg-elementor-kit' ),
            'segment'     => 'segment_content',
            'label_block' => false,
        ];

        $this->options['sg_content_id'] = [
            'type'        => 'text',
            'title'       => esc_html__( 'ID', 'jeg-elementor-kit' ),
            'segment'     => 'segment_content',
            'label_block' => false,
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_button_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'units'      => ['px', '%', 'em'],
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
            'attribute'  => 'width',
            'responsive' => true,
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
            'attribute' => 'padding',
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
        ];

        $this->options['st_button_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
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
            'selectors'  => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background Color', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
            'options'   => [
                'classic',
                'gradient',
            ],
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
            'selectors'  => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper:hover',
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background Color', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_button',
        ];

        $this->options['st_border_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_border',
        ];

        $this->options['st_border_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_border',
        ];

        $this->options['st_border_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
        ];

        $this->options['st_border_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
            'attribute' => 'border-radius',
        ];

        $this->options['st_border_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_border',
        ];

        $this->options['st_border_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_border',
        ];

        $this->options['st_border_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper:hover',
        ];

        $this->options['st_border_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_border_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_border',
        ];

        $this->options['st_border_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_border',
        ];

        $this->options['st_shadow_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_shadow',
            'selectors' => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper',
        ];

        $this->options['st_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'units'      => ['px', '%', 'em'],
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-button .jkit-button-wrapper i',
            'attribute'  => 'font-size',
            'responsive' => true,
        ];

        $this->options['st_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'units'      => ['px', '%', 'em'],
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-button.icon-position-before .jkit-button-wrapper i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-button.icon-position-after .jkit-button-wrapper i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_icon_vertical_position'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Vertical Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'units'      => ['px', '%', 'em'],
            'options'    => [
                'min'  => -100,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-button .jkit-button-wrapper i' => '-webkit-transform: translateY({{SIZE}}{{UNIT}}); -ms-transform: translateY({{SIZE}}{{UNIT}}); -o-transform: translateY({{SIZE}}{{UNIT}}); -moz-transform: translateY({{SIZE}}{{UNIT}}); transform: translateY({{SIZE}}{{UNIT}});',
                ],
            ],
        ];

        parent::additional_style();
    }
}
