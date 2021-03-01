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
        $this->segments['style_transform'] = [
            'name'      => esc_html__( 'Transform', 'jeg-elementor-kit' ),
            'priority'  => 50,
            'kit_style' => true,
        ];

        $this->segments['style_css'] = [
            'name'      => esc_html__( 'CSS Box', 'jeg-elementor-kit' ),
            'priority'  => 50,
            'kit_style' => true,
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_transform_rotate'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Rotate', 'jeg-elementor-kit' ),
            'segment'    => 'style_transform',
            'responsive' => true,
            'options'    => [
                'min'  => 0,
                'max'  => 360,
                'step' => 1,
            ],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}}' => '-moz-transform: rotate({{SIZE}}deg); -webkit-transform: rotate({{SIZE}}deg); -o-transform: rotate({{SIZE}}deg); -ms-transform: rotate({{SIZE}}deg); transform: rotate({{SIZE}}deg);',
                ],
            ],
        ];

        $this->options['st_css_custom'] = [
            'type'    => 'css_editor',
            'title'   => esc_html__( 'Custom CSS', 'jeg-elementor-kit' ),
            'segment' => 'style_css',
        ];
    }
}
