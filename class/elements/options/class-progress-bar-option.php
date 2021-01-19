<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Progress_Bar_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Progress_Bar_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Progress Bar', 'jeg-elementor-kit' );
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
        $this->segments['segment_progress'] = [
            'name'     => esc_html__( 'Progress Bar', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_bar'] = [
            'name'      => esc_html__( 'Bar', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_track'] = [
            'name'      => esc_html__( 'Track', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_title'] = [
            'name'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_percent'] = [
            'name'      => esc_html__( 'Percent', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_progress_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Style', 'jeg-elementor-kit' ),
            'segment' => 'segment_progress',
            'options' => [
                'default'         => esc_html__( 'Default', 'jeg-elementor-kit' ),
                'inner-content'   => esc_html__( 'Inner Content', 'jeg-elementor-kit' ),
                'bar-shadow'      => esc_html__( 'Bar Shadow', 'jeg-elementor-kit' ),
                'tooltip-style'   => esc_html__( 'Tooltip', 'jeg-elementor-kit' ),
                'tooltip-box'     => esc_html__( 'Tooltip Box', 'jeg-elementor-kit' ),
                'tooltip-rounded' => esc_html__( 'Tooltip Rounded', 'jeg-elementor-kit' ),
                'tooltip-circle'  => esc_html__( 'Tooltip Circle', 'jeg-elementor-kit' ),
                'switch'          => esc_html__( 'Switch', 'jeg-elementor-kit' ),
                'ribbon'          => esc_html__( 'Ribbon', 'jeg-elementor-kit' ),
                'stripe'          => esc_html__( 'Stripe', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_progress_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Add Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-arrow-right',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_progress',
            'dependency' => [
                [
                    'field'    => 'sg_progress_style',
                    'operator' => '==',
                    'value'    => 'inner-content',
                ],
            ],
        ];

        $this->options['sg_progress_title'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'default' => 'Title',
            'segment' => 'segment_progress',
        ];

        $this->options['sg_progress_percentage'] = [
            'type'     => 'slider',
            'title'    => esc_html__( 'Percentage', 'jeg-elementor-kit' ),
            'segment'  => 'segment_progress',
            'default'  => 80,
            'options'  => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_progress_percentage',
            ],
        ];

        $this->options['sg_progress_duration'] = [
            'type'     => 'slider',
            'title'    => esc_html__( 'Animation Duration', 'jeg-elementor-kit' ),
            'segment'  => 'segment_progress',
            'default'  => 3500,
            'options'  => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
            ],
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_progress_duration',
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_bar_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_bar',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_background',
            ],
        ];

        $this->options['st_bar_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_bar',
            'options'    => [
                'min'  => 1,
                'max'  => 200,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'attribute'  => 'height',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_height',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_progress_style!',
                    'operator' => '==',
                    'value'    => 'switch',
                ],
            ],
        ];

        $this->options['st_bar_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_bar',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_boxshadow',
            ],
        ];

        $this->options['st_bar_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_bar',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_border_radius',
            ],
        ];

        $this->options['st_bar_padding'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'    => 'style_bar',
            'units'      => ['px', '%'],
            'selectors'  => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'attribute'  => 'padding',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_padding',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_progress_style!',
                    'operator' => '==',
                    'value'    => 'switch',
                ],
            ],
        ];

        $this->options['st_bar_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_bar',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_bar_margin',
            ],
        ];

        $this->options['st_track_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_track',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar .skill-track',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_track_background',
            ],
        ];

        $this->options['st_track_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_track',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar .skill-track',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_track_boxshadow',
            ],
        ];

        $this->options['st_track_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_track',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar .skill-track',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_track_border_radius',
            ],
        ];

        $this->options['st_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar-content .skill-title',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_color',
            ],
        ];

        $this->options['st_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar-content .skill-title',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_typography',
            ],
        ];

        $this->options['st_title_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .skill-bar-content .skill-title',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_textshadow',
            ],
        ];

        $this->options['st_percent_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_percent',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .number-percentage',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_percent_color',
            ],
        ];

        $this->options['st_percent_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Percentage Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_percent',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .number-percentage',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_percent_typography',
            ],
        ];

        $this->options['st_percent_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Percentage Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_percent',
            'selectors' => '.jeg-elementor-kit.jkit-progress-bar .progress-group .progress-skill-bar .number-percentage',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_percent_textshadow',
            ],
        ];

    }
}
