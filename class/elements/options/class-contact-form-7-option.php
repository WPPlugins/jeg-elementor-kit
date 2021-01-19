<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Contact_Form_7_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Contact_Form_7_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Contact Form 7', 'jeg-elementor-kit' );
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
     * @return array
     */
    private function contact_form_list() {
        $wpcf7_form_list = get_posts( [
            'post_type' => 'wpcf7_contact_form',
            'showposts' => 999,
        ] );

        $lists = [];

        if ( ! empty( $wpcf7_form_list ) && ! is_wp_error( $wpcf7_form_list ) ) {
            foreach ( $wpcf7_form_list as $post ) {
                $lists[$post->ID] = $post->post_title;
            }
        }

        return $lists;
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

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_wrapper'] = [
            'name'      => esc_html__( 'Wrapper', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_label'] = [
            'name'      => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_input'] = [
            'name'      => esc_html__( 'Input', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_button'] = [
            'name'      => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_message'] = [
            'name'      => esc_html__( 'Message', 'jeg-elementor-kit' ),
            'priority'  => 15,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        if ( ! function_exists( 'wpcf7' ) ) {
            $this->options['sg_setting_alert'] = [
                'type'    => 'alert',
                'title'   => esc_html__( 'Please install and activate Contact Form 7 plugin to use this element.', 'jeg-elementor-kit' ),
                'segment' => 'segment_setting',
            ];
        } else {
            $this->options['sg_setting_contact_form'] = [
                'type'    => 'select',
                'title'   => esc_html__( 'Contact Form', 'jeg-elementor-kit' ),
                'segment' => 'segment_setting',
                'options' => $this->contact_form_list(),
            ];
        }
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_wrapper_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_wrapper',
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
            'default'    => 'left',
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7',
            'attribute'  => 'text-align',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_alignment',
            ],
        ];

        $this->options['st_wrapper_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_background',
            ],
        ];

        $this->options['st_wrapper_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_border',
            ],
        ];

        $this->options['st_wrapper_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_boxshadow',
            ],
        ];

        $this->options['st_wrapper_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_margin',
            ],
        ];

        $this->options['st_wrapper_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_padding',
            ],
        ];

        $this->options['st_wrapper_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_border_radius',
            ],
        ];

        $this->options['st_label_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_label',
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
            'default'    => 'left',
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form label',
            'attribute'  => 'text-align',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_alignment',
            ],
        ];

        $this->options['st_label_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_label',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form label',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_typography',
            ],
        ];

        $this->options['st_label_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_label',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form label',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_color',
            ],
        ];

        $this->options['st_label_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_label',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form label',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_margin',
            ],
        ];

        $this->options['st_label_hint_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hint', 'jeg-elementor-kit' ),
            'segment' => 'style_label',
        ];

        $this->options['st_label_hint_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_label',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form label span',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_hint_typography',
            ],
        ];

        $this->options['st_label_hint_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_label',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form label span',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_label_hint_color',
            ],
        ];

        $this->options['st_input_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_padding',
            ],
        ];

        $this->options['st_input_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_margin',
            ],
        ];

        $this->options['st_input_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'default'    => 380,
            'options'    => [
                'min'  => 0,
                'max'  => 10000,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form label',
            'attribute'  => 'max-width',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_width',
            ],
        ];

        $this->options['st_input_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'default'    => 50,
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ],
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_height',
            ],
        ];

        $this->options['st_input_textarea_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Text Area', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_textarea_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'default'    => 150,
            'options'    => [
                'min'  => 0,
                'max'  => 400,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form textarea',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_textarea_height',
            ],
        ];

        $this->options['st_input_textarea_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form textarea',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_textarea_padding',
            ],
        ];

        $this->options['st_input_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Input Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_normal_background',
            ],
        ];

        $this->options['st_input_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_normal_border_radius',
            ],
        ];

        $this->options['st_input_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_normal_border',
            ],
        ];

        $this->options['st_input_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_normal_boxshadow',
            ],
        ];

        $this->options['st_input_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Input Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:hover',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_hover_background',
            ],
        ];

        $this->options['st_input_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_hover_border_radius',
            ],
        ];

        $this->options['st_input_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:hover',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_hover_border',
            ],
        ];

        $this->options['st_input_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:hover',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_hover_boxshadow',
            ],
        ];

        $this->options['st_input_textarea_focus_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Input Focus', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_focus_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:focus',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_focus_background',
            ],
        ];

        $this->options['st_input_focus_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:focus' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_focus_border_radius',
            ],
        ];

        $this->options['st_input_focus_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:focus',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_focus_border',
            ],
        ];

        $this->options['st_input_focus_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]):focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea:focus, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select:focus',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_focus_boxshadow',
            ],
        ];

        $this->options['st_input_typography_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_typography_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_typography_typography',
            ],
        ];

        $this->options['st_input_typography_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio]), {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_typography_color',
            ],
        ];

        $this->options['st_input_placeholder_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'segment' => 'style_input',
        ];

        $this->options['st_input_placeholder_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'default'    => 14,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'      => ['px', 'em'],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio])::placeholder, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea::placeholder, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select::placeholder' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ],
            'attribute'  => 'font-size',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_placeholder_font_size',
            ],
        ];

        $this->options['st_input_placeholder_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form input:not([type=submit]):not([type=checkbox]):not([type=radio])::placeholder, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form textarea::placeholder, {{WRAPPER}} .jeg-elementor-kit.jkit-contact-form-7 form select::placeholder' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_input_placeholder_color',
            ],
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_typography',
            ],
        ];

        $this->options['st_button_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_border_radius',
            ],
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_padding',
            ],
        ];

        $this->options['st_button_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_margin',
            ],
        ];

        $this->options['st_button_height_width'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Use Height Width', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_height_width_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute'  => 'width',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_height_width_width',
            ],
            'dependency' => [
                [
                    'field'    => 'st_button_height_width',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_height_width_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_height_width_height',
            ],
            'dependency' => [
                [
                    'field'    => 'st_button_height_width',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_height_width_line_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Line Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'attribute'  => 'line-height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_height_width_line_height',
            ],
            'dependency' => [
                [
                    'field'    => 'st_button_height_width',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Button Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_color',
            ],
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_background',
            ],
        ];

        $this->options['st_button_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_border',
            ],
        ];

        $this->options['st_button_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_boxshadow',
            ],
        ];

        $this->options['st_button_normal_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_textshadow',
            ],
        ];

        $this->options['st_button_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Button Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_color',
            ],
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_background',
            ],
        ];

        $this->options['st_button_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_border',
            ],
        ];

        $this->options['st_button_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_boxshadow',
            ],
        ];

        $this->options['st_button_hover_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Title Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form input[type=submit]:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_textshadow',
            ],
        ];

        $this->options['st_message_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form .wpcf7-response-output',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_message_typography',
            ],
        ];

        $this->options['st_message_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_message',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-contact-form-7 form .wpcf7-response-output',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_message_color',
            ],
        ];

        $this->options['st_message_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form .wpcf7-response-output',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_message_background',
            ],
        ];

        $this->options['st_message_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form .wpcf7-response-output',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_message_border_radius',
            ],
        ];

        $this->options['st_message_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-contact-form-7 form .wpcf7-response-output',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_message_boxshadow',
            ],
        ];
    }
}
