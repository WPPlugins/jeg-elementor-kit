<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Icon_Box_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Icon_Box_Option extends Option_Abstract {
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

        parent::set_options();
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
            'name'       => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'   => 12,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_icon_type!',
                    'operator' => '==',
                    'value'    => 'none',
                ],
            ],

        ];
        $this->segments['style_button'] = [
            'name'       => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'   => 13,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_readmore_enable_button',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],

        ];
        $this->segments['style_background'] = [
            'name'      => esc_html__( 'Background Overlay', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];
        $this->segments['style_badge'] = [
            'name'       => esc_html__( 'Badge', 'jeg-elementor-kit' ),
            'priority'   => 15,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_badge_show',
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
            'attribute'  => 'text-align',
            'default'    => 'center',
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
            'default' => 'icon',
            'options' => [
                'none'  => [
                    'title' => esc_html__( 'None', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-ban',
                ],
                'icon'  => [
                    'title' => esc_html__( 'Icon', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-icons',
                ],
                'image' => [
                    'title' => esc_html__( 'Image', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-image',
                ],
            ],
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

        $this->options['sg_icon_image_size'] = [
            'type'       => 'imagesize',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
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
                'library' => 'fa-solid',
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
        $this->options['st_container_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_container',
        ];

        $this->options['st_container_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
        ];

        $this->options['st_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
            'options'   => [
                'classic',
                'gradient',
                'video',
            ],
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
            'attribute' => 'padding',
        ];

        $this->options['st_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
        ];

        $this->options['st_container_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
        ];

        $this->options['st_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper',
            'attribute' => 'border-radius',
        ];

        $this->options['st_container_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_container',
        ];

        $this->options['st_container_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
        ];

        $this->options['st_container_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .jkit-icon-box-wrapper',
            'options'   => [
                'classic',
                'gradient',
                'video',
            ],
        ];

        $this->options['st_container_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .jkit-icon-box-wrapper',
            'attribute' => 'padding',
        ];

        $this->options['st_container_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .jkit-icon-box-wrapper',
        ];

        $this->options['st_container_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .jkit-icon-box-wrapper',
        ];

        $this->options['st_container_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .jkit-icon-box-wrapper',
            'attribute' => 'border-radius',
        ];

        $this->options['st_container_hover_animation'] = [
            'type'    => 'hoveranimation',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_container',
        ];

        $this->options['st_container_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_container',
        ];

        $this->options['st_container_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_container',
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
        ];

        $this->options['st_content_title_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .title',
            'attribute' => 'padding',
        ];

        $this->options['st_content_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .title',
        ];

        $this->options['st_content_title_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color Hover', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .title',
        ];

        $this->options['st_content_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .title',
        ];

        $this->options['st_content_description_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Description', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'separator' => 'before',
        ];

        $this->options['st_content_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box.icon-box-body .icon-box-description',
        ];

        $this->options['st_content_description_color_hover'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color Hover', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box.icon-box-body .icon-box-description',
        ];

        $this->options['st_content_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box.icon-box-body .icon-box-description',
        ];

        $this->options['st_content_description_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box.icon-box-body .icon-box-description',
            'attribute' => 'margin',
        ];

        $this->options['st_content_watermark_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Watermark', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'separator' => 'before',
        ];

        $this->options['st_content_watermark_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Watermark Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .hover-watermark i',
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
        ];

        $this->options['sg_icon_color_style'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Color Style', 'jeg-elementor-kit' ),
            'default' => 'color',
            'segment' => 'style_icon',
            'options' => [
                'color'    => 'Color',
                'gradient' => 'Gradient',
            ],
        ];

        $this->options['st_icon_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_icon_gradient'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Gradient Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon.style-gradient',
            'options'    => [
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_icon_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute'  => 'background-color',
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_icon_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
        ];

        $this->options['st_icon_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute' => 'border-radius',
        ];

        $this->options['st_icon_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
        ];

        $this->options['st_icon_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box > .icon',
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_icon_hover_gradient'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Hover Gradient Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box > .icon.style-gradient',
            'options'    => [
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'gradient',
                ],
            ],
        ];

        $this->options['st_icon_hover_bg_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Background Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box > .icon',
            'attribute'  => 'background-color',
            'dependency' => [
                [
                    'field'    => 'sg_icon_color_style',
                    'operator' => '==',
                    'value'    => 'color',
                ],
            ],
        ];

        $this->options['st_icon_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box:hover .icon-box > .icon',
        ];

        $this->options['st_icon_hover_animation'] = [
            'type'    => 'hoveranimation',
            'title'   => esc_html__( 'Hover Animation', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_icon_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon:hover',
        ];

        $this->options['st_icon_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_icon',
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon i',
            'attribute'  => 'font-size',
            'responsive' => true,
            'separator'  => 'before',
        ];

        $this->options['st_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute' => 'margin',
        ];

        $this->options['st_icon_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Icon Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute' => 'padding',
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
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box > .icon' => '-webkit-transform: rotate({{SIZE}}deg); -o-transform: rotate({{SIZE}}deg); -moz-transform: rotate({{SIZE}}deg); -ms-transform: rotate({{SIZE}}deg); transform: rotate({{SIZE}}deg);',
                ],
            ],
            'attribute'  => 'rotation',
            'responsive' => true,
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute'  => 'height',
            'responsive' => true,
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute'  => 'width',
            'responsive' => true,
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box > .icon',
            'attribute'  => 'line-height',
            'responsive' => true,
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Button Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
            'attribute' => 'padding',
        ];

        $this->options['st_button_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Button Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
            'attribute' => 'margin',
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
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
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link i',
            'attribute'  => 'font-size',
            'responsive' => true,
        ];

        $this->options['st_button_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Button Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button .icon-position-after a.icon-box-link i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button .icon-position-before a.icon-box-link i' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ],
            'responsive' => true,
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
            'title'      => esc_html__( 'Normal Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link, {{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link i' => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
        ];

        $this->options['st_button_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
            'attribute' => 'border-radius',
        ];

        $this->options['st_button_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link',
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
            'title'      => esc_html__( 'Hover Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover i' => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover',
        ];

        $this->options['st_button_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_button_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-button a.icon-box-link:hover',
        ];

        $this->options['st_button_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_button',
        ];

        $this->options['st_background_overlay_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper:before',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_background_overlay_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_hover_color'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_background',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .jkit-icon-box-wrapper:hover:before',
            'options'   => [
                'classic',
                'gradient',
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

        $this->options['st_background_overlay_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_background',
        ];

        $this->options['st_background_overlay_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_background',
        ];

        $this->options['st_badge_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_badge',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
        ];

        $this->options['st_badge_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
            'attribute' => 'padding',
        ];

        $this->options['st_badge_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
            'attribute' => 'border-radius',
        ];

        $this->options['st_badge_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_badge_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
        ];

        $this->options['st_badge_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_badge',
            'selectors' => '.jeg-elementor-kit.jkit-icon-box .icon-box-badge .badge-text',
        ];

        parent::additional_style();
    }

}
