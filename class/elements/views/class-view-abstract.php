<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class View_Abstract
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class View_Abstract extends Elements_View_Abstract {
    /**
     * Render element for frontend site
     *
     * @param  $attr
     * @param  $column_class
     * @return mixed
     */
    public function render_frontend( $attr, $column_class ) {
        $this->set_attribute( $attr );
        $this->enqueue_scripts();
        return $this->build_content( $attr );
    }

    /**
     * Render element for backend editor
     *
     * @param  $attr
     * @param  $column_class
     * @return mixed
     */
    public function render_backend( $attr, $column_class ) {
        $this->set_attribute( $attr );
        return $this->build_content( $attr );
    }

    /**
     * Build block content
     * Extended by each element
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        return null;
    }

    /**
     * @param $attr
     * @param $column_class
     */
    public function render_element( $attr, $column_class ) {
        $this->set_attribute( $attr );
        $this->enqueue_scripts();
        return $this->build_content( $attr );
    }

    /**
     * @param $result
     * @param $attr
     */
    public function render_result_element( $result, $attr ) {
        $this->set_attribute( $attr );
        return $this->build_content( $attr );
    }

    /**
     * Enqueue scripts and style that needed by element
     */
    protected function enqueue_scripts() {
        switch ( $this ) {
            case $this instanceof Accordion_View:
                wp_enqueue_script( 'jkit-element-accordion' );
                break;
            case $this instanceof Animated_Text_View:
                wp_enqueue_script( 'jkit-element-animatedtext' );
                break;
            case $this instanceof Client_Logo_View:
                wp_enqueue_style( 'tiny-slider' );
                wp_enqueue_script( 'tiny-slider' );
                wp_enqueue_script( 'jkit-element-clientlogo' );
                break;
            case $this instanceof Fun_Fact_View:
                wp_enqueue_script( 'jkit-element-funfact' );
                break;
            case $this instanceof Gallery_View:
                wp_enqueue_script( 'isotope' );
                wp_enqueue_script( 'imagesloaded' );
                wp_enqueue_script( 'jkit-element-gallery' );
                break;
            case $this instanceof Nav_Menu_View:
                wp_enqueue_script( 'jkit-element-navmenu' );
                break;
            case $this instanceof Pie_Chart_View:
                wp_enqueue_script( 'chartjs' );
                wp_enqueue_script( 'jkit-element-piechart' );
                break;
            case $this instanceof Portfolio_Gallery_View:
                wp_enqueue_script( 'jkit-element-portfoliogallery' );
                break;
            case $this instanceof Post_Block_View:
                wp_enqueue_script( 'jkit-element-postblock' );
                break;
            case $this instanceof Progress_Bar_View:
                wp_enqueue_script( 'jkit-element-progressbar' );
                break;
            case $this instanceof Team_View:
                wp_enqueue_style( 'magnific-popup' );
                wp_enqueue_script( 'magnific-popup' );
                wp_enqueue_script( 'jkit-element-team' );
                break;
            case $this instanceof Testimonials_View:
                wp_enqueue_style( 'tiny-slider' );
                wp_enqueue_script( 'tiny-slider' );
                wp_enqueue_script( 'jkit-element-testimonials' );
                break;
        }
    }

    /**
     * Build URL element from given setting
     *
     * @param  $attr
     * @param  $additional_class
     * @param  $additional_id
     * @param  $child_element
     * @return string
     */
    protected function render_url_element( $attr, $additional_id = null, $additional_class = null, $child_element = null, $data_attribute = null ) {
        $id                = ! empty( $additional_id ) ? ' id="' . $additional_id . '"' : '';
        $class             = ! empty( $additional_class ) ? ' class="' . $additional_class . '"' : '';
        $target            = 'on' === $attr['is_external'] ? ' target="_blank" ' : '';
        $nofollow          = 'on' === $attr['nofollow'] ? ' rel="nofollow" ' : '';
        $custom_attributes = '';

        foreach ( explode( ',', $attr['custom_attributes'] ) as $attribute ) {
            if ( $attribute ) {
                $value             = explode( '|', $attribute );
                $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
            }
        }

        return '<a href="' . esc_url( $attr['url'] ) . '" ' . $id . $class . $target . $nofollow . $custom_attributes . $data_attribute . '>' . $child_element . '</a>';
    }

    /**
     * Build image element from given setting
     *
     * @param  $attr
     * @param  $additional_class
     * @param  $additional_id
     * @param  $additional_alt
     * @return string
     */
    protected function render_image_element( $attr, $image_size = 'thumbnail', $additional_id = null, $additional_class = null, $additional_alt = null ) {
        $id         = ! empty( $additional_id ) ? ' id="' . $additional_id . '"' : '';
        $class      = ! empty( $additional_class ) ? ' class="' . $additional_class . '"' : '';
        $alt        = ! empty( $additional_alt ) ? ' alt="' . $additional_alt . '"' : '';
        $attachment = ! empty( $attr['id'] ) ? wp_get_attachment_image_src( $attr['id'], $image_size ) : '';
        $image      = ! empty( $attachment[0] ) ? '<img src="' . esc_url( $attachment[0] ) . '" ' . $id . $class . $alt . '>' : '';
        $image      = ! empty( $attr['url'] ) && empty( $image ) ? '<img src="' . esc_url( $attr['url'] ) . '" ' . $id . $class . $alt . '>' : $image;

        return $image;
    }

    /**
     * Build element with wrapper
     *
     * @param  $element_name
     * @param  $inner
     * @param  $array_classes
     * @param  $array_data
     * @return string
     */
    protected function render_wrapper( $element_name, $inner, $array_classes = [], $array_data = [] ) {
        $classes = '';
        $data    = '';

        foreach ( $array_classes as $class ) {
            $classes = $classes . ' ' . $class;
        }

        foreach ( $array_data as $key => $value ) {
            $data = $data . ' data-' . $key . '="' . $value . '"';
        }

        $classes = 'jeg-elementor-kit jkit-' . $element_name . $classes . ' ' . $this->unique_id;

        return '<div class="' . $classes . '" ' . $data . '>' . $inner . '</div>';
    }
}
