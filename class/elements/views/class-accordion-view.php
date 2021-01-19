<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Accordion_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Accordion_View extends Elements_View_Abstract {
    /**
     * Render element for frontend site
     *
     * @param  $attr
     * @param  $column_class
     * @return mixed
     */
    public function render_frontend( $attr, $column_class ) {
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
        return $this->build_content( $attr );
    }

    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content( $attr ) {
        wp_enqueue_script( 'jkit-element-accordion' );

        $output =
        '<div class="jeg-elementor-kit jkit-accordion style-' . $attr['sg_accordion_style'] . ' ' . $this->unique_id . '">
            ' . $this->render_accordion( $attr ) . '
        </div>';

        return $output;
    }

    /**
     * @param $attr
     * @param $column_class
     */
    public function render_element( $attr, $column_class ) {
        return $this->build_content( $attr );
    }

    /**
     * @param $result
     * @param $attr
     */
    public function render_result_element( $result, $attr ) {
        return $this->build_content( $attr );
    }

    /**
     * @param  $attr
     * @return mixed
     */
    private function render_accordion( $attr ) {
        $accordions        = '';
        $left_icon         = '';
        $right_icon        = '';
        $left_icon_normal  = esc_attr( $attr['sg_icon_left']['value'] );
        $left_icon_active  = esc_attr( $attr['sg_icon_left_active']['value'] );
        $right_icon_normal = esc_attr( $attr['sg_icon_right']['value'] );
        $right_icon_active = esc_attr( $attr['sg_icon_right_active']['value'] );
        $number            = 'yes' === $attr['sg_icon_number'] && 'right' === $attr['sg_icon_position'] ? '<span class="number"></span>' : '';
        $first_expand      = 'yes' === $attr['sg_accordion_open'] ? 'expand' : '';

        if ( 'left' === $attr['sg_icon_position'] || 'both' === $attr['sg_icon_position'] ) {
            $left_icon =
                '<div class="left-icon-group">
                    <div class="normal-icon">
                        <i aria-hidden="true" class="' . $left_icon_normal . '"></i>
                    </div>
                    <div class="active-icon">
                        <i aria-hidden="true" class="' . $left_icon_active . '"></i>
                    </div>
                </div>';
        }

        if ( 'right' === $attr['sg_icon_position'] || 'both' === $attr['sg_icon_position'] ) {
            $right_icon =
                '<div class="right-icon-group">
                    <div class="normal-icon">
                        <i aria-hidden="true" class="' . $right_icon_normal . '"></i>
                    </div>
                    <div class="active-icon">
                        <i aria-hidden="true" class="' . $right_icon_active . '"></i>
                    </div>
                </div>';
        }

        foreach ( $attr['sg_accordion_list'] as $key => $accordion ) {
            $expand_id    = 'expand-' . esc_attr( $accordion['_id'] );
            $title        = esc_attr( $accordion['sg_accordion_list_title'] );
            $content      = wp_kses_post( $accordion['sg_accordion_list_content'] );
            $expand       = 'yes' === $accordion['sg_accordion_list_open'] ? 'expand' : '';
            $expand       = 0 === $key && 'expand' !== $expand ? $first_expand : $expand;
            $style_expand = 'expand' === $expand ? 'block' : 'none';

            $accordions = $accordions .
                '<div class="card-wrapper ' . $expand . '">
                    <div class="card-header">
                        <a href="#' . $expand_id . '" class="card-header-button" aria-expanded="false" data-target="#' . $expand_id . '" aria-controls="' . $expand_id . '">
                            ' . $number . '
                            ' . $left_icon . '
                            <span class="title">' . $title . '</span>
                            ' . $right_icon . '
                        </a>
                    </div>
                    <div class="card-expand" id="' . $expand_id . '" style="display:' . $style_expand . '">
                        <div class="card-body">
                            ' . $content . '
                        </div>
                    </div>
                </div>';
        }

        return $accordions;
    }
}
