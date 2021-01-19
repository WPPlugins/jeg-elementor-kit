<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Accordion_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Accordion_Option extends Elements_Option_Abstract {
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

        unset( $this->options['column_width'] );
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
            'type'    => 'repeater',
            'title'   => esc_html__( 'Content List', 'jeg-elementor-kit' ),
            'segment' => 'segment_accordion',
            'fields'  => [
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
            'default' => [
                [
                    'sg_accordion_list_title'   => esc_html__( 'The quick, brown fox jumps over a lazy dog.', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'DJs flock by when MTV ax quiz prog. Junk MTV quiz graced by fox whelps. Bawds jog, flick quartz, vex nymphs. Waltz, bad nymph, for quick jigs vex! Fox nymphs grab quick-jived waltz. Brick quiz whangs jumpy veldt fox. Bright vixens jump; dozy fowl quack. Quick wafting zephyrs vex bold Jim. Quick zephyrs blow, vexing daft Jim. Sex-charged fop blew my junk TV quiz. How quickly daft jumping zebras vex. Two driven jocks help fax my big quiz.', 'jeg-elementor-kit' ),
                ],
                [
                    'sg_accordion_list_title'   => esc_html__( 'One morning, when Gregor Samsa woke from troubled dreams.', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'He found himself transformed in his bed into a horrible vermin. He lay on his armour-like back, and if he lifted his head a little he could see his brown belly, slightly domed and divided by arches into stiff sections. The bedding was hardly able to cover it and seemed ready to slide off any moment. His many legs, pitifully thin compared with the size of the rest of him, waved about helplessly as he looked.', 'jeg-elementor-kit' ),
                ],
                [
                    'sg_accordion_list_title'   => esc_html__( 'A wonderful serenity has taken possession of my entire soul.', 'jeg-elementor-kit' ),
                    'sg_accordion_list_content' => esc_html__( 'Like these sweet mornings of spring which I enjoy with my whole heart. I am alone, and feel the charm of existence in this spot, which was created for the bliss of souls like mine. I am so happy, my dear friend, so absorbed in the exquisite sense of mere tranquil existence, that I neglect my talents. I should be incapable of drawing a single stroke at the present moment; and yet I feel that I never was a greater artist than now.', 'jeg-elementor-kit' ),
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
                'value'   => 'fa fa-chevron-down',
                'library' => 'fa-regular',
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
                'value'   => 'fa fa-chevron-up',
                'library' => 'fa-regular',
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
                'value'   => 'fa fa-chevron-down',
                'library' => 'fa-regular',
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
                'value'   => 'fa fa-chevron-up',
                'library' => 'fa-regular',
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
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_typography',
            ],
        ];

        $this->options['st_title_open_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Open Title', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_open_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_open_color',
            ],
        ];

        $this->options['st_title_open_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_open_background',
            ],
        ];

        $this->options['st_title_open_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_open_border',
            ],
        ];

        $this->options['st_title_open_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_open_border_radius',
            ],
        ];

        $this->options['st_title_open_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper.expand .card-header .card-header-button',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_open_boxshadow',
            ],
        ];

        $this->options['st_title_close_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Close Title', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_close_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_close_color',
            ],

        ];

        $this->options['st_title_close_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_close_background',
            ],
        ];

        $this->options['st_title_close_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_close_border',
            ],
        ];

        $this->options['st_title_close_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_close_border_radius',
            ],
        ];

        $this->options['st_title_close_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper:not(.expand) .card-header .card-header-button',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_close_boxshadow',
            ],
        ];

        $this->options['st_title_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_padding',
            ],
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
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_title_margin_bottom',
            ],
        ];

        $this->options['st_description_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_description',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_color',
            ],
        ];

        $this->options['st_description_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_typography',
            ],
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
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_background',
            ],
        ];

        $this->options['st_description_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_border_radius',
            ],
        ];

        $this->options['st_description_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_description',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-expand .card-body',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_description_padding',
            ],
        ];

        $this->options['st_border_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_border_border',
            ],
        ];

        $this->options['st_border_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_border_border_radius',
            ],
        ];

        $this->options['st_border_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_border',
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_border_boxshadow',
            ],
        ];

        $this->options['st_icon_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"]',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_margin',
            ],
        ];

        $this->options['st_icon_close_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Close Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_close_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .normal-icon',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_close_color',
            ],
        ];

        $this->options['st_icon_close_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .normal-icon',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_close_size',
            ],
        ];

        $this->options['st_icon_open_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Open Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_open_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .active-icon',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_open_color',
            ],
        ];

        $this->options['st_icon_open_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 300,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-accordion .card-wrapper .card-header .card-header-button [class*="icon-group"] .active-icon',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_open_size',
            ],
        ];

        $this->options['st_icon_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'selectors'  => '.jeg-elementor-kit.jkit-accordion.style-box .card-wrapper .card-header .card-header-button:before',
            'options'    => [
                'classic',
                'gradient',
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_background',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_accordion_style',
                    'operator' => '==',
                    'value'    => 'box',
                ],
            ],
        ];
    }
}
