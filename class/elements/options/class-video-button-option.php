<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Video_Button_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Video_Button_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Video Button', 'jeg-elementor-kit' );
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
        $this->segments['segment_video'] = [
            'name'     => esc_html__( 'Video', 'jeg-elementor-kit' ),
            'priority' => 10,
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

        $this->segments['style_button'] = [
            'name'      => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_border'] = [
            'name'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_shadow'] = [
            'name'      => esc_html__( 'Shadow', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_icon'] = [
            'name'       => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'   => 15,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => '==',
                    'value'    => 'both',
                ],
            ],
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_video_button_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Color Style', 'jeg-elementor-kit' ),
            'default' => 'icon',
            'segment' => 'segment_video',
            'options' => [
                'text' => esc_html__( 'Text', 'jeg-elementor-kit' ),
                'icon' => esc_html__( 'Icon', 'jeg-elementor-kit' ),
                'both' => esc_html__( 'Both', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_video_button_title'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Button Title', 'jeg-elementor-kit' ),
            'default'    => esc_html__( 'Play Video', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => 'in',
                    'value'    => ['text', 'both'],
                ],
            ],
        ];

        $this->options['sg_video_button_icon_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Enable Icon', 'jeg-elementor-kit' ),
            'default'    => 'yes',
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => 'in',
                    'value'    => ['icon', 'both'],
                ],
            ],
        ];

        $this->options['sg_video_button_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Button Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'far fa-play-circle',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => 'in',
                    'value'    => ['icon', 'both'],
                ],
                [
                    'field'    => 'sg_video_button_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_video_button_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_video',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => '==',
                    'value'    => 'both',
                ],
                [
                    'field'    => 'sg_video_button_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_video_glow_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Glow Effect', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_video',
        ];

        $this->options['sg_video_type'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Video Type', 'jeg-elementor-kit' ),
            'default' => 'youtube',
            'segment' => 'segment_video',
            'options' => [
                'youtube' => esc_html__( 'Youtube', 'jeg-elementor-kit' ),
                'vimeo'   => esc_html__( 'Vimeo', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_video_url'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Video URL', 'jeg-elementor-kit' ),
            'default' => 'https://www.youtube.com/watch?v=MLpWrANjFbI',
            'segment' => 'segment_video',
        ];

        $this->options['sg_video_start_time'] = [
            'type'       => 'number',
            'title'      => esc_html__( 'Start Time', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'youtube',
                ],
            ],
        ];

        $this->options['sg_video_end_time'] = [
            'type'       => 'number',
            'title'      => esc_html__( 'End Time', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'youtube',
                ],
            ],
        ];

        $this->options['sg_video_auto_play'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Auto Play', 'jeg-elementor-kit' ),
            'segment' => 'segment_video',
        ];

        $this->options['sg_video_mute'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Mute', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'vimeo',
                ],
            ],
        ];

        $this->options['sg_video_loop'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Loop', 'jeg-elementor-kit' ),
            'segment' => 'segment_video',
        ];

        $this->options['sg_video_player_control'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Player Control', 'jeg-elementor-kit' ),
            'segment' => 'segment_video',
        ];

        $this->options['sg_video_intro_title'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Intro Title', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'vimeo',
                ],
            ],
        ];

        $this->options['sg_video_intro_portrait'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Intro Portrait', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'vimeo',
                ],
            ],
        ];

        $this->options['sg_video_intro_byline'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Intro Byline', 'jeg-elementor-kit' ),
            'segment'    => 'segment_video',
            'dependency' => [
                [
                    'field'    => 'sg_video_type',
                    'operator' => '==',
                    'value'    => 'vimeo',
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
            'selectors'  => '.jeg-elementor-kit.jkit-video-button',
            'attribute'  => 'text-align',
            'default'    => 'center',
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
            'attribute' => 'padding',
        ];

        $this->options['st_button_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 30,
            'options'    => [
                'min'  => 1,
                'max'  => 200,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-video-button i',
            'attribute'  => 'font-size',
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => 'in',
                    'value'    => ['icon', 'both'],
                ],
            ],
        ];

        $this->options['st_button_title_typography'] = [
            'type'       => 'typography',
            'title'      => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'selectors'  => '.jeg-elementor-kit.jkit-video-button span',
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => 'in',
                    'value'    => ['text', 'both'],
                ],
            ],
        ];

        $this->options['st_button_height_width_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Height Width', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'style_button',
        ];

        $this->options['st_button_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 60,
            'options'    => [
                'min'  => 1,
                'max'  => 200,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
            'attribute'  => 'height',
            'dependency' => [
                [
                    'field'    => 'st_button_height_width_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 60,
            'options'    => [
                'min'  => 1,
                'max'  => 200,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
            'attribute'  => 'width',
            'dependency' => [
                [
                    'field'    => 'st_button_height_width_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_line_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Line Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 70,
            'options'    => [
                'min'  => 1,
                'max'  => 200,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
            'attribute'  => 'line-height',
            'dependency' => [
                [
                    'field'    => 'st_button_height_width_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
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

        $this->options['st_button_normal_text_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn i, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn span' => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_button_normal_glow_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Glow Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:after, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:before' => 'color: {{VALUE}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_video_glow_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
            'options'   => [
                'classic',
                'gradient',
                'video',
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

        $this->options['st_button_hover_text_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn:hover i, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn:hover span' => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_button_hover_glow_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Glow Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:hover:after, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:hover:before' => 'color: {{VALUE}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_video_glow_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn:hover',
            'options'   => [
                'classic',
                'gradient',
                'video',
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
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
        ];

        $this->options['st_border_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:after, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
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
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn:hover',
        ];

        $this->options['st_border_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:hover:after, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn.glow-enable:hover:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_border_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_border_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_button',
        ];

        $this->options['st_shadow_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_shadow',
            'selectors' => '.jeg-elementor-kit.jkit-video-button .jkit-video-popup-btn',
        ];

        $this->options['st_shadow_textshadow'] = [
            'type'      => 'textshadow',
            'title'     => esc_html__( 'Text Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_shadow',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button i, {{WRAPPER}} .jeg-elementor-kit.jkit-video-button span',
            ],
        ];

        $this->options['st_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'units'      => ['px', '%', 'em'],
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button i.icon-position-before' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-video-button i.icon-position-after'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_video_button_style',
                    'operator' => '==',
                    'value'    => 'both',
                ],
            ],
        ];

        parent::additional_style();
    }
}
