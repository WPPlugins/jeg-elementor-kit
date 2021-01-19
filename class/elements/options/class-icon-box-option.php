<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Icon_Box_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Icon_Box_Option extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Icon Box', 'jeg-elementor-kit' );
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
            'name'     => esc_html__( 'Icon Box', 'jeg-elementor-kit' ),
            'priority' => 11,
        ];

        $this->segments['segment_readmore'] = [
            'name'     => esc_html__( 'Read More', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];
        $this->segments['segment_badge'] = [
            'name'     => esc_html__( 'Badge', 'jeg-elementor-kit' ),
            'priority' => 13,
        ];
        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_container'] = [
            'name'      => esc_html__( 'Icon Box Container', 'jeg-elementor-kit' ),
            'priority'  => 10,
            'kit_style' => true,
        ];

        $this->segments['style_content'] = [
            'name'      => esc_html__( 'Content', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];
        $this->segments['style_icon'] = [
            'name'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,

        ];
        $this->segments['style_button'] = [
            'name'      => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,

        ];
        $this->segments['style_background'] = [
            'name'      => esc_html__( 'Background Overlay', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];
        $this->segments['style_badge'] = [
            'name'      => esc_html__( 'Badge', 'jeg-elementor-kit' ),
            'priority'  => 15,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_setting_enable_hover_watermark'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Hover Water Mark', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
        ];

        $this->options['sg_setting_hover_watermark_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Hover Watermark Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'far fa-map',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_enable_hover_watermark',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_setting_icon_position'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default' => 'top',
            'segment' => 'segment_setting',
            'options' => [
                'top'   => esc_html__( 'Top', 'jeg-elementor-kit' ),
                'left'  => esc_html__( 'Left', 'jeg-elementor-kit' ),
                'right' => esc_html__( 'Right', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_content_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Content Alignment', 'jeg-elementor-kit' ),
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box',
            'attribute'  => 'text-align',
            'default'    => 'center',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_content_alignment',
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

        $this->options['sg_icon_type'] = [
            'type'    => 'radio',
            'title'   => esc_html__( 'Icon Type', 'jeg-elementor-kit' ),
            'segment' => 'segment_icon',
            'options' => [
                'icon'  => [
                    'title' => esc_html__( 'Icon', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-paint-brush',
                ],
                'image' => [
                    'title' => esc_html__( 'Image', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-image',
                ],
            ],
            'default' => 'icon',
        ];

        $this->options['sg_icon_header'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Header Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'far fa-user',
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

        $this->options['sg_icon_text'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment' => 'segment_icon',
            'default' => esc_html__( 'Icon Box', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_icon_description'] = [
            'type'    => 'textarea',
            'title'   => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment' => 'segment_icon',
            'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
        ];

        $this->options['sg_readmore_enable_button'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Button', 'jeg-elementor-kit' ),
            'default' => false,
            'segment' => 'segment_readmore',
        ];

        $this->options['sg_readmore_enable_globallink'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Global Link', 'jeg-elementor-kit' ),
            'default'    => false,
            'segment'    => 'segment_readmore',
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button!',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_globallink'] = [
            'type'    => 'link',
            'title'   => esc_html__( 'Link', 'jeg-elementor-kit' ),
            'segment' => 'segment_readmore',
        ];

        $this->options['sg_readmore_enable_hover_button'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Enable Hover Button', 'jeg-elementor-kit' ),
            'default'    => false,
            'segment'    => 'segment_readmore',
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_hover_button_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Horizontal Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'segment_readmore',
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
            'default'    => 'center',
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_readmore_enable_hover_button',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_button_label'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'segment'    => 'segment_readmore',
            'default'    => esc_html__( 'Learn More', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_button_enable_icon'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Enable Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_readmore',
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_button_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-book',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_readmore',
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_readmore_button_enable_icon',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_readmore_button_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_readmore',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_readmore_button_enable_icon',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_badge_show'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Badge', 'jeg-elementor-kit' ),
            'segment' => 'segment_badge',
        ];

        $this->options['sg_badge_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_badge',
            'default'    => esc_html__( 'BADGE', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_badge_show',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_badge_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Position', 'jeg-elementor-kit' ),
            'default'    => 'centerleft',
            'segment'    => 'segment_badge',
            'options'    => [
                'topleft'      => esc_html__( 'Top Left', 'jeg-elementor-kit' ),
                'topright'     => esc_html__( 'Top Right', 'jeg-elementor-kit' ),
                'topcenter'    => esc_html__( 'Top Center', 'jeg-elementor-kit' ),
                'centerleft'   => esc_html__( 'Center Left', 'jeg-elementor-kit' ),
                'bottomleft'   => esc_html__( 'Bottom Left', 'jeg-elementor-kit' ),
                'bottomcenter' => esc_html__( 'Bottom Center', 'jeg-elementor-kit' ),
                'bottomright'  => esc_html__( 'Bottom Right', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_badge_show',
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
        $this->options['st_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box',
            'options'   => [
                'classic',
                'gradient',
                'video',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_background',
            ],
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_padding',
            ],
        ];

        $this->options['st_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_boxshadow',
            ],
        ];

        $this->options['st_container_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_border',
            ],
        ];

        $this->options['st_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_border_radius',
            ],
        ];

        $this->options['st_container_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Container', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
        ];

        $this->options['st_container_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover',
            'options'   => [
                'classic',
                'gradient',
                'video',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_hover_background',
            ],
        ];

        $this->options['st_container_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_hover_padding',
            ],
        ];

        $this->options['st_container_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_hover_boxshadow',
            ],
        ];

        $this->options['st_container_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_hover_border',
            ],
        ];

        $this->options['st_container_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_hover_border_radius',
            ],
        ];

        $this->options['st_container_hover_animation'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
            'default' => 'none',
            'options' => [
                'none'                => esc_html__( 'No Animation', 'jeg-elementor-kit' ),
                'grow'                => esc_html__( 'Grow', 'jeg-elementor-kit' ),
                'shrink'              => esc_html__( 'Shrink', 'jeg-elementor-kit' ),
                'pulse'               => esc_html__( 'Pulse', 'jeg-elementor-kit' ),
                'pulsegrow'           => esc_html__( 'Pulse Grow', 'jeg-elementor-kit' ),
                'pulseshrink'         => esc_html__( 'Pulse Shrink', 'jeg-elementor-kit' ),
                'push'                => esc_html__( 'Push', 'jeg-elementor-kit' ),
                'pop'                 => esc_html__( 'Pop', 'jeg-elementor-kit' ),
                'bounceup'            => esc_html__( 'Bounce Up', 'jeg-elementor-kit' ),
                'bouncedown'          => esc_html__( 'Bounce Down', 'jeg-elementor-kit' ),
                'rotate'              => esc_html__( 'Rotate', 'jeg-elementor-kit' ),
                'growrotate'          => esc_html__( 'Grow Rotate', 'jeg-elementor-kit' ),
                'float'               => esc_html__( 'Float', 'jeg-elementor-kit' ),
                'sink'                => esc_html__( 'Sink', 'jeg-elementor-kit' ),
                'bob'                 => esc_html__( 'Bob', 'jeg-elementor-kit' ),
                'hang'                => esc_html__( 'Hang', 'jeg-elementor-kit' ),
                'skew'                => esc_html__( 'Skew', 'jeg-elementor-kit' ),
                'skewforward'         => esc_html__( 'Skew Forward', 'jeg-elementor-kit' ),
                'skewbackward'        => esc_html__( 'Skew Backward', 'jeg-elementor-kit' ),
                'wobble'              => esc_html__( 'Wobble', 'jeg-elementor-kit' ),
                'wobbletobottomright' => esc_html__( 'Wobble to Bottom Right', 'jeg-elementor-kit' ),
                'wobbletobottomleft'  => esc_html__( 'Wobble to Bottom Left', 'jeg-elementor-kit' ),
                'wobbletop'           => esc_html__( 'Wobble Top', 'jeg-elementor-kit' ),
                'wobblebottom'        => esc_html__( 'Wobble Bottom', 'jeg-elementor-kit' ),
                'wobbleskew'          => esc_html__( 'Wobble Skew', 'jeg-elementor-kit' ),
                'buzz'                => esc_html__( 'Buzz', 'jeg-elementor-kit' ),
                'buzzout'             => esc_html__( 'Buzz Out', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['st_content_title_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_title_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .title',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_margin',
            ],
        ];

        $this->options['st_content_title_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .title',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_padding',
            ],
        ];

        $this->options['st_content_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .title',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_color',
            ],
        ];

        $this->options['st_content_title_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color Hover', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .title',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_color_hover',
            ],
        ];

        $this->options['st_content_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .title',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_title_typography',
            ],
        ];

        $this->options['st_content_description_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box.body .description',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_description_color',
            ],
        ];

        $this->options['st_content_description_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color Hover', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box.body .description',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_description_color_hover',
            ],
        ];

        $this->options['st_content_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box.body .description',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_description_typography',
            ],
        ];

        $this->options['st_content_description_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box.body .description',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_description_margin',
            ],
        ];

        $this->options['st_content_watermark_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Watermark', 'jeg-elementor-kit' ),
            'segment' => 'style_content',
        ];

        $this->options['st_content_watermark_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Watermark Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .hover-watermark i',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_watermark_color',
            ],
        ];

        $this->options['st_content_watermark_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Watermark Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'default'    => 100,
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .hover-watermark i',
            'attribute'  => 'font-size',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_content_watermark_font_size',
            ],
        ];

        $this->options['st_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_color',
            ],
        ];

        $this->options['st_icon_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon',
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
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon',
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
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_border_radius',
            ],
        ];

        $this->options['st_icon_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_boxshadow',
            ],
        ];

        $this->options['st_icon_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_color',
            ],
        ];

        $this->options['st_icon_hover_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Icon Hover Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon:hover',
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
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border',
            ],
        ];

        $this->options['st_icon_hover_animation'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
            'default' => 'none',
            'options' => [
                'none'                => esc_html__( 'None', 'jeg-elementor-kit' ),
                'grow'                => esc_html__( 'Grow', 'jeg-elementor-kit' ),
                'shrink'              => esc_html__( 'Shrink', 'jeg-elementor-kit' ),
                'pulse'               => esc_html__( 'Pulse', 'jeg-elementor-kit' ),
                'pulsegrow'           => esc_html__( 'Pulse Grow', 'jeg-elementor-kit' ),
                'pulseshrink'         => esc_html__( 'Pulse Shrink', 'jeg-elementor-kit' ),
                'push'                => esc_html__( 'Push', 'jeg-elementor-kit' ),
                'pop'                 => esc_html__( 'Pop', 'jeg-elementor-kit' ),
                'bounceup'            => esc_html__( 'Bounce Up', 'jeg-elementor-kit' ),
                'bouncedown'          => esc_html__( 'Bounce Down', 'jeg-elementor-kit' ),
                'rotate'              => esc_html__( 'Rotate', 'jeg-elementor-kit' ),
                'growrotate'          => esc_html__( 'Grow Rotate', 'jeg-elementor-kit' ),
                'float'               => esc_html__( 'Float', 'jeg-elementor-kit' ),
                'sink'                => esc_html__( 'Sink', 'jeg-elementor-kit' ),
                'bob'                 => esc_html__( 'Bob', 'jeg-elementor-kit' ),
                'hang'                => esc_html__( 'Hang', 'jeg-elementor-kit' ),
                'skew'                => esc_html__( 'Skew', 'jeg-elementor-kit' ),
                'skewforward'         => esc_html__( 'Skew Forward', 'jeg-elementor-kit' ),
                'skewbackward'        => esc_html__( 'Skew Backward', 'jeg-elementor-kit' ),
                'wobble'              => esc_html__( 'Wobble', 'jeg-elementor-kit' ),
                'wobbletobottomright' => esc_html__( 'Wobble to Bottom Right', 'jeg-elementor-kit' ),
                'wobbletobottomleft'  => esc_html__( 'Wobble to Bottom Left', 'jeg-elementor-kit' ),
                'wobbletop'           => esc_html__( 'Wobble Top', 'jeg-elementor-kit' ),
                'wobblebottom'        => esc_html__( 'Wobble Bottom', 'jeg-elementor-kit' ),
                'wobbleskew'          => esc_html__( 'Wobble Skew', 'jeg-elementor-kit' ),
                'buzz'                => esc_html__( 'Buzz', 'jeg-elementor-kit' ),
                'buzzout'             => esc_html__( 'Buzz Out', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['st_icon_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border_radius',
            ],
        ];

        $this->options['st_icon_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_boxshadow',
            ],
        ];

        $this->options['st_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'default'    => 40,
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon i',
            'attribute'  => 'font-size',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_size',
            ],
        ];

        $this->options['st_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon i',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_margin',
            ],
        ];

        $this->options['st_icon_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon i',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_padding',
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
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon' => ' transform: rotate({{SIZE}}deg);',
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

        $this->options['st_icon_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'default'    => 40,
            'options'    => [
                'min'  => 10,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon',
            'attribute'  => 'height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_height',
            ],
        ];

        $this->options['st_icon_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 10,
                'max'  => 200,
                'step' => 1,
            ],
            'default'    => 40,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon',
            'attribute'  => 'width',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_width',
            ],
        ];

        $this->options['st_icon_line_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Line Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 10,
                'max'  => 200,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon',
            'attribute'  => 'line-height',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_line_height',
            ],
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Button Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_padding',
            ],
        ];

        $this->options['st_button_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Button Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_margin',
            ],
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_typography',
            ],
        ];

        $this->options['st_button_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Button Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 15,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link .fa',
            'attribute'  => 'font-size',
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_icon_size',
            ],
        ];

        $this->options['st_button_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Style', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_text_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_text_color',
            ],
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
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
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_border',
            ],
        ];

        $this->options['st_button_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_border_radius',
            ],
        ];

        $this->options['st_button_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_normal_boxshadow',
            ],
        ];

        $this->options['st_button_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Style', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_text_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_text_color',
            ],
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link:hover',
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
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_border',
            ],
        ];

        $this->options['st_button_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_border_radius',
            ],
        ];

        $this->options['st_button_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .button a.icon-box-link:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_button_hover_boxshadow',
            ],
        ];

        $this->options['st_background_overlay_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:before',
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
            'title'   => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_hover_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover:before',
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
            'title'   => esc_html__( 'Hover Direction', 'jeg-elementor-kit' ),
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

        $this->options['st_badge_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_badge',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_color',
            ],
        ];

        $this->options['st_badge_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_padding',
            ],
        ];

        $this->options['st_badge_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_border_radius',
            ],
        ];

        $this->options['st_badge_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_background',
            ],
        ];

        $this->options['st_badge_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_boxshadow',
            ],
        ];

        $this->options['st_badge_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .badge .badge-text',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_badge_typography',
            ],
        ];
    }

}
