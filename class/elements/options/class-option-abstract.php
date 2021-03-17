<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Option_Abstract
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Option_Abstract extends Elements_Option_Abstract {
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
        return esc_html__( 'JKit - Elements', 'jeg-elementor-kit' );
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
        unset( $this->options['column_width'] );
    }

    /**
     * Option segments
     */
    public function set_segments() {
        $this->set_style_segment();
    }

    /**
     * Set CSS Box Option
     */
    public function set_style_segment() {
        $this->segments['style_css'] = [
            'name'      => esc_html__( 'CSS Box', 'jeg-elementor-kit' ),
            'priority'  => 50,
            'kit_style' => true,
        ];
    }

    public function set_pagination_segment() {
        $this->segments['segment_pagination'] = [
            'name'     => esc_html__( 'Pagination', 'jeg-elementor-kit' ),
            'priority' => 50,
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_css_custom'] = [
            'type'      => 'css_editor',
            'title'     => esc_html__( 'Custom CSS', 'jeg-elementor-kit' ),
            'segment'   => 'style_css',
        ];
    }

    /**
     * Pagination option
     *
     * @param $number
     */
    public function pagination_option( $number ) {
        $this->options['pagination_mode'] = [
            'type'        => 'select',
            'title'       => esc_html__( 'Pagination Mode', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Choose pagination that you want to use for this block.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'default'     => 'disable',
            'options'     => [
                'disable'    => esc_html__( 'No Pagination', 'jeg-elementor-kit' ),
                'loadmore'   => esc_html__( 'Load More', 'jeg-elementor-kit' ),
                'scrollload' => esc_html__( 'Auto Load on Scroll', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['pagination_loadmore_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Load More Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'default'    => 'Load More',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_loading_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Loading Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'default'    => 'Loading...',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_number_post'] = [
            'type'        => 'slider',
            'title'       => esc_html__( 'Pagination Post', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Number of posts loaded for ajax pagination.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'options'     => [
                'min'  => 1,
                'max'  => 30,
                'step' => 1,
            ],
            'default'     => $number,
            'dependency'  => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_scroll_limit'] = [
            'type'        => 'number',
            'title'       => esc_html__( 'Auto Load Limit', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Limit of auto load when scrolling, set to zero to always load until end of content.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'options'     => [
                'min'  => 0,
                'max'  => 9999,
                'step' => 1,
            ],
            'default'     => 0,
            'dependency'  => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['scrollload'],
                ],
            ],
        ];

        $this->options['pagination_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Button Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_pagination',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];
    }
}
