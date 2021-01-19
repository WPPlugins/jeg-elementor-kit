<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Testimonials_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Testimonials_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Testimonial', 'jeg-elementor-kit' );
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

        $this->segments['segment_layout'] = [
            'name'     => esc_html__( 'Layout', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->segments['segment_testimonials'] = [
            'name'     => esc_html__( 'Testimonials', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_layout'] = [
            'name'      => esc_html__( 'Layout', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_wrapper'] = [
            'name'      => esc_html__( 'Wrapper', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_description'] = [
            'name'      => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_quote'] = [
            'name'      => esc_html__( 'Quote', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_rating'] = [
            'name'      => esc_html__( 'Rating', 'jeg-elementor-kit' ),
            'priority'  => 15,
            'kit_style' => true,
        ];

        $this->segments['style_client_name'] = [
            'name'      => esc_html__( 'Client Name', 'jeg-elementor-kit' ),
            'priority'  => 16,
            'kit_style' => true,
        ];

        $this->segments['style_client_designation'] = [
            'name'      => esc_html__( 'Client Designation', 'jeg-elementor-kit' ),
            'priority'  => 17,
            'kit_style' => true,
        ];

        $this->segments['style_client_image'] = [
            'name'      => esc_html__( 'Client Image', 'jeg-elementor-kit' ),
            'priority'  => 18,
            'kit_style' => true,
        ];

        $this->segments['style_client_layout'] = [
            'name'       => esc_html__( 'Client Layout', 'jeg-elementor-kit' ),
            'priority'   => 19,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_layout_choose',
                    'operator' => '==',
                    'value'    => 'style-1',
                ],
            ],
        ];

        $this->segments['style_arrow'] = [
            'name'      => esc_html__( 'Arrow', 'jeg-elementor-kit' ),
            'priority'  => 20,
            'kit_style' => true,
        ];

        $this->segments['style_dots'] = [
            'name'      => esc_html__( 'Dots', 'jeg-elementor-kit' ),
            'priority'  => 21,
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
            'title'      => esc_html__( 'Spacing Horizontal', 'jeg-elementor-kit' ),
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

        $this->options['sg_setting_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'segment_setting',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_padding',
            ],
        ];

        $this->options['sg_setting_slide_show'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Slide to Show', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 3,
            'options'    => [
                'min'  => 1,
                'max'  => 5,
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

        $this->options['sg_setting_quote'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Quote', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_setting_quote_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Choose Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fa fa-quote-left',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_quote',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_rating'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Rating', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_layout_choose'] = [
            'type'     => 'radio',
            'title'    => esc_html__( 'Choose Style', 'jeg-elementor-kit' ),
            'segment'  => 'segment_layout',
            'default'  => 'style-1',
            'options'  => [
                'style-1' => [
                    'title' => esc_html__( 'Style 1', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-testimonials-layout-1',
                ],
                'style-2' => [
                    'title' => esc_html__( 'Style 2', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-testimonials-layout-2',
                ],
                'style-3' => [
                    'title' => esc_html__( 'Style 3', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-testimonials-layout-3',
                ],
                'style-4' => [
                    'title' => esc_html__( 'Style 4', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-testimonials-layout-4',
                ],
            ],
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_layout_choose',
            ],
        ];

        $this->options['sg_layout_image_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Image Position', 'jeg-elementor-kit' ),
            'default'    => 'above',
            'segment'    => 'segment_layout',
            'options'    => [
                'above' => esc_html__( 'Above Content', 'jeg-elementor-kit' ),
                'below' => esc_html__( 'Below Content', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_layout_choose!',
                    'operator' => '==',
                    'value'    => 'style-1',
                ],
            ],
        ];

        $this->options['sg_testimonials_image_size'] = [
            'type'     => 'imagesize',
            'title'    => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'  => 'segment_testimonials',
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_testimonials_image_size',
            ],
        ];

        $this->options['sg_testimonials_list'] = [
            'type'    => 'repeater',
            'title'   => esc_html__( 'Testimonials', 'jeg-elementor-kit' ),
            'segment' => 'segment_testimonials',
            'fields'  => [
                'sg_testimonials_list_client_name'   => [
                    'type'    => 'text',
                    'segment' => 'sg_testimonials_list',
                    'title'   => esc_html__( 'Client Name', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'John Doe', 'jeg-elementor-kit' ),
                ],
                'sg_testimonials_list_designation'   => [
                    'type'    => 'text',
                    'segment' => 'sg_testimonials_list',
                    'title'   => esc_html__( 'Designation', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'Designation', 'jeg-elementor-kit' ),
                ],
                'sg_testimonials_list_review'        => [
                    'type'    => 'textarea',
                    'segment' => 'sg_testimonials_list',
                    'title'   => esc_html__( 'Review', 'jeg-elementor-kit' ),
                    'default' => esc_html__( 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'jeg-elementor-kit' ),
                ],
                'sg_testimonials_list_rating'        => [
                    'type'    => 'slider',
                    'title'   => esc_html__( 'Rating', 'jeg-elementor-kit' ),
                    'default' => 5,
                    'segment' => 'sg_testimonials_list',
                    'options' => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.5,
                    ],
                ],
                'sg_testimonials_list_client_avatar' => [
                    'type'        => 'image',
                    'segment'     => 'sg_testimonials_list',
                    'title'       => esc_html__( 'Client Avatar', 'jeg-elementor-kit' ),
                    'description' => esc_html__( 'Recommended Size: Thumbnail', 'jeg-elementor-kit' ),
                ],
                'sg_testimonials_list_background'    => [
                    'type'      => 'background',
                    'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
                    'segment'   => 'sg_testimonials_list',
                    'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item{{CURRENT_ITEM}} .testimonial-box',
                    'options'   => [
                        'classic',
                        'gradient',
                    ],
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_layout_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_background',
            ],
        ];

        $this->options['st_layout_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_padding',
            ],
        ];

        $this->options['st_layout_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box'                                     => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-testimonials.style-1 .testimonials-track .testimonial-item .testimonial-box .testimonial-slider::before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_border_radius',
            ],
        ];

        $this->options['st_layout_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_boxshadow',
            ],
        ];

        $this->options['st_layout_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_border',
            ],
        ];

        $this->options['st_layout_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_layout',
        ];

        $this->options['st_layout_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_hover_border',
            ],
        ];

        $this->options['st_layout_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_layout',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-testimonials:not(.style-1) .testimonials-track .testimonial-item .testimonial-box::before, {{WRAPPER}} .jeg-elementor-kit.jkit-testimonials.style-1 .testimonials-track .testimonial-item .testimonial-slider::before',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_layout_hover_background',
            ],
        ];

        $this->options['st_layout_hover_direction'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Hover Direction', 'jeg-elementor-kit' ),
            'segment' => 'style_layout',
            'default' => 'left',
            'options' => [
                'left'   => esc_html__( 'From Left', 'jeg-elementor-kit' ),
                'top'    => esc_html__( 'From Top', 'jeg-elementor-kit' ),
                'right'  => esc_html__( 'From Right', 'jeg-elementor-kit' ),
                'bottom' => esc_html__( 'From Bottom', 'jeg-elementor-kit' ),
                'arise'  => esc_html__( 'Arise', 'jeg-elementor-kit' ),
            ],
        ];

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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'attribute'  => 'text-align',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_alignment',
            ],
        ];

        $this->options['st_wrapper_fix_height'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Fix Height', 'jeg-elementor-kit' ),
            'segment' => 'style_wrapper',
        ];

        $this->options['st_wrapper_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_wrapper',
            'default'    => 500,
            'options'    => [
                'min'  => 30,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item.fix-height .testimonial-box',
            'attribute'  => 'min-height',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_height',
            ],
            'dependency' => [
                [
                    'field'    => 'st_wrapper_fix_height',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_wrapper_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_wrapper_margin',
            ],
        ];

        $this->options['st_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .comment-content p',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_typography',
            ],
        ];

        $this->options['st_description_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .comment-content p',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_margin',
            ],
        ];

        $this->options['st_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_description',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .comment-content p',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_color',
            ],
        ];

        $this->options['st_quote_override_position'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Override Position', 'jeg-elementor-kit' ),
            'segment' => 'style_quote',
        ];

        $this->options['st_quote_override_position_top'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Top', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials.quote-override .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute'  => 'top',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_override_position_top',
            ],
            'dependency' => [
                [
                    'field'    => 'st_quote_override_position',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_quote_override_position_left'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Left', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials.quote-override .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute'  => 'left',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_override_position_left',
            ],
            'dependency' => [
                [
                    'field'    => 'st_quote_override_position',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_quote_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Quote Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_quote',
        ];

        $this->options['st_quote_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_color',
            ],
        ];

        $this->options['st_quote_normal_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_font_size',
            ],
        ];

        $this->options['st_quote_normal_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_margin_bottom',
            ],
        ];

        $this->options['st_quote_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_padding',
            ],
        ];

        $this->options['st_quote_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_background',
            ],
        ];

        $this->options['st_quote_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_normal_border_radius',
            ],
        ];

        $this->options['st_quote_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Quote Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_quote',
        ];

        $this->options['st_quote_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_color',
            ],
        ];

        $this->options['st_quote_hover_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_font_size',
            ],
        ];

        $this->options['st_quote_hover_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_quote',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_margin_bottom',
            ],
        ];

        $this->options['st_quote_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_padding',
            ],
        ];

        $this->options['st_quote_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_background',
            ],
        ];

        $this->options['st_quote_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_quote',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .icon-content:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_quote_hover_border_radius',
            ],
        ];

        $this->options['st_rating_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .rating-stars li',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_rating_color',
            ],
        ];

        $this->options['st_rating_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_rating',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .rating-stars li i',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_rating_font_size',
            ],
        ];

        $this->options['st_rating_margin_right'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Items Margin Right', 'jeg-elementor-kit' ),
            'segment'    => 'style_rating',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .rating-stars li:not(:last-child)',
            'attribute'  => 'margin-right',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_rating_margin_right',
            ],
        ];

        $this->options['st_rating_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_rating',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .rating-stars',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_rating_margin',
            ],
        ];

        $this->options['st_client_name_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Client Name Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_client_name',
        ];

        $this->options['st_client_name_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_name',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_normal_color',
            ],
        ];

        $this->options['st_client_name_normal_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_name',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_normal_typography',
            ],
        ];

        $this->options['st_client_name_normal_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_name',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_normal_margin_bottom',
            ],
        ];

        $this->options['st_client_name_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Client Name Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_client_name',
        ];

        $this->options['st_client_name_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_name',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_hover_color',
            ],
        ];

        $this->options['st_client_name_hover_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_name',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_hover_typography',
            ],
        ];

        $this->options['st_client_name_hover_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_name',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-name:hover',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_name_hover_margin_bottom',
            ],
        ];

        $this->options['st_client_designation_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Client Designation Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_client_designation',
        ];

        $this->options['st_client_designation_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_designation',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_normal_color',
            ],
        ];

        $this->options['st_client_designation_normal_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_designation',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_normal_typography',
            ],
        ];

        $this->options['st_client_designation_normal_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_designation',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_normal_margin_bottom',
            ],
        ];

        $this->options['st_client_designation_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Client Designation Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_client_designation',
        ];

        $this->options['st_client_designation_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_designation',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_hover_color',
            ],
        ];

        $this->options['st_client_designation_hover_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_designation',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_hover_typography',
            ],
        ];

        $this->options['st_client_designation_hover_margin_bottom'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Bottom', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_designation',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-info .profile-des:hover',
            'attribute'  => 'margin-bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_designation_hover_margin_bottom',
            ],
        ];

        $this->options['st_client_image_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Client Image', 'jeg-elementor-kit' ),
            'segment' => 'style_client_image',
        ];

        $this->options['st_client_image_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_background',
            ],
        ];

        $this->options['st_client_image_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_border',
            ],
        ];

        $this->options['st_client_image_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_border_radius',
            ],
        ];

        $this->options['st_client_image_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_boxshadow',
            ],
        ];

        $this->options['st_client_image_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_margin',
            ],
        ];

        $this->options['st_client_image_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_padding',
            ],
        ];

        $this->options['st_client_image_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_client_image',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_border_radius',
            ],
        ];

        $this->options['st_client_image_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_image',
            'default'    => 60,
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .testimonials-track .testimonial-item .testimonial-box .profile-image img',
            'attribute'  => 'width',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_image_width',
            ],
        ];

        $this->options['st_client_layout_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Client Layout', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_layout',
            'dependency' => [
                [
                    'field'    => 'sg_layout_choose',
                    'operator' => '==',
                    'value'    => 'style-1',
                ],
            ],
        ];

        $this->options['st_client_layout_bottom_position'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Bottom Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_client_layout',
            'default'    => -115,
            'options'    => [
                'min'  => -1000,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials.style-1 .testimonials-track .testimonial-item .testimonial-box .testimonial-slider .comment-bio',
            'attribute'  => 'bottom',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_client_layout_bottom_position',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_layout_choose',
                    'operator' => '==',
                    'value'    => 'style-1',
                ],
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive'   => true,
            'selectors'    => '.jeg-elementor-kit.jkit-testimonials .tns-controls button i',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive'   => true,
            'selectors'    => '.jeg-elementor-kit.jkit-testimonials:hover .tns-controls button i',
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
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-testimonials .tns-nav button' => 'margin-left: calc({{SIZE}}{{UNIT}} / 2); margin-right: calc({{SIZE}}{{UNIT}} / 2);',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button',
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
            'selectors' => '.jeg-elementor-kit.jkit-testimonials .tns-nav button',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button.tns-nav-active',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button.tns-nav-active',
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
            'selectors'  => '.jeg-elementor-kit.jkit-testimonials .tns-nav button.tns-nav-active',
            'attribute'  => 'background-color',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_dots_active_color',
            ],
        ];
    }
}
