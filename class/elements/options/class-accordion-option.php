<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Accordion_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Accordion_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Accordion', 'jeg-elementor-kit' );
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
        $this->segments['segment_accordion'] = [
            'name'     => esc_html__( 'Accordion', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_icon'] = [
            'name'     => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_title'] = [
            'name'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_description'] = [
            'name'      => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_border'] = [
            'name'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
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
        $this->options['sg_accordion_list'] = [
            'type'        => 'repeater',
            'title'       => esc_html__( 'Content List', 'jeg-elementor-kit' ),
            'segment'     => 'segment_accordion',
            'title_field' => '{{ sg_accordion_list_title }}',
            'fields'      => [
                'sg_accordion_list_title'   => [
                    'type'    => 'text',
                    'segment' => 'sg_accordion_list',
                    'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
                ],
                'sg_accordion_list_content' => [
                    'type'    => 'wysiwyg',
                    'segment' => 'sg_accordion_list',
                    'title'   => esc_html__( 'Content Description', 'jeg-elementor-kit' ),
                ],
                'sg_accordion_list_open'    => [
                    'type'        => 'checkbox',
                    'title'       => esc_html__( 'Keep Slide Open', 'jeg-elementor-kit' ),
                    'description' => esc_html__( 'Keep this slide open on the first load.', 'jeg-elementor-kit' ),
                    'segment'     => 'sg_accordion_list',
                ],
            ],
            'default'     => [
                [
                    'sg_accordion_list_title'   => esc_html__( 'Lorem ipsum dolor sit amet', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu.', 'jeg-elementor-kit' ),
                ],
                [
                    'sg_accordion_list_title'   => esc_html__( 'Far far away, behind the word mountains', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu.', 'jeg-elementor-kit' ),
                ],
                [
                    'sg_accordion_list_title'   => esc_html__( 'The quick, brown fox jumps over a lazy dog', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu.', 'jeg-elementor-kit' ),
                ],
            ],
        ];

        $this->options['sg_accordion_open'] = [
            'type'        => 'checkbox',
            'title'       => esc_html__( 'Keep First Slide Open', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Keep first slide open on the first load.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_accordion',
        ];

        $this->options['sg_accordion_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Style', 'jeg-elementor-kit' ),
            'default' => 'default',
            'segment' => 'segment_accordion',
            'options' => [
                'default' => esc_html__( 'Default', 'jeg-elementor-kit' ),
                'curve'   => esc_html__( 'Side Curve', 'jeg-elementor-kit' ),
                'box'     => esc_html__( 'Box Icon', 'jeg-elementor-kit' ),
                'shadow'  => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_icon_position'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default' => 'right',
            'segment' => 'segment_icon',
            'options' => [
                'left'  => esc_html__( 'Left', 'jeg-elementor-kit' ),
                'right' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                'both'  => esc_html__( 'Both', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_icon_number'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Show Number', 'jeg-elementor-kit' ),
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_position',
                    'operator' => '==',
                    'value'    => 'right',
                ],
            ],
        ];

        $this->options['sg_icon_right'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Right Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-chevron-down',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_position',
                    'operator' => '==',
                    'value'    => ['right', 'both'],
                ],
            ],
        ];

        $this->options['sg_icon_right_active'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Right Icon Active', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-chevron-up',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_position',
                    'operator' => '==',
                    'value'    => ['right', 'both'],
                ],
            ],
        ];

        $this->options['sg_icon_left'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Left Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-chevron-down',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_position',
                    'operator' => '==',
                    'value'    => ['left', 'both'],
                ],
            ],
        ];

        $this->options['sg_icon_left_active'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Left Icon Active', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-chevron-up',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_position',
                    'operator' => '==',
                    'value'    => ['left', 'both'],
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button',
        ];

        $this->options['st_title_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_title',
        ];

        $this->options['st_title_open_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Open', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_open_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Open Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
        ];

        $this->options['st_title_open_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Open Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_title_open_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Open Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
        ];

        $this->options['st_title_open_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Open Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'attribute' => 'border-radius',
        ];

        $this->options['st_title_open_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Open Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
        ];

        $this->options['st_title_open_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_title',
        ];

        $this->options['st_title_close_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Close', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_close_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Close Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',

        ];

        $this->options['st_title_close_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Close Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_title_close_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Close Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
        ];

        $this->options['st_title_close_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Close Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'attribute' => 'border-radius',
        ];

        $this->options['st_title_close_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Close Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
        ];

        $this->options['st_title_close_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_title',
        ];

        $this->options['st_title_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_title',
        ];

        $this->options['st_title_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button',
            'attribute' => 'padding',
            'separator' => 'before',
        ];

        $this->options['st_title_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'options'    => [
                'min'  => -30,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button',
            'attribute'  => 'margin-bottom',
        ];

        $this->options['st_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_description',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
        ];

        $this->options['st_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
        ];

        $this->options['st_description_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_description_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'attribute' => 'border-radius',
        ];

        $this->options['st_description_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'attribute' => 'padding',
        ];

        $this->options['st_border_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
        ];

        $this->options['st_border_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
            'attribute' => 'border-radius',
        ];

        $this->options['st_border_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
        ];

        $this->options['st_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"]',
            'attribute' => 'margin',
        ];

        $this->options['st_icon_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_open_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Open', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_open_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Open Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .active-icon',
        ];

        $this->options['st_icon_open_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Open Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .active-icon',
            'attribute'  => 'font-size',
        ];

        $this->options['st_icon_open_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_close_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Close', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_close_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Close Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .normal-icon',
        ];

        $this->options['st_icon_close_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Close Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .normal-icon',
            'attribute'  => 'font-size',
        ];

        $this->options['st_icon_close_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'selectors'  => '.jeg-elementor-kit.jkit-accordion.style-box .card-wrapper .card-header .card-header-button:before',
            'separator'  => 'before',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_accordion_style',
                    'operator' => '==',
                    'value'    => 'box',
                ],
            ],
        ];

        parent::additional_style();
    }
}
