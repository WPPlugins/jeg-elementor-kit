<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Progress_Bar_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Progress_Bar_View extends Elements_View_Abstract {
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
        wp_enqueue_script( 'jkit-element-progressbar' );

        $output       = null;
        $progress_bar = null;

        if ( 'switch' === $attr['sg_progress_style'] ) {
            $progress_bar =
                '<div class="content-group">
                    <div class="skill-bar-content">
                        <span class="skill-title">' . esc_attr( $attr['sg_progress_title'] ) . '</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-track"></div>
                    </div>
                </div>
                <div class="number-percentage-wrapper">
                    <span class="number-percentage" data-value="' . esc_attr( $attr['sg_progress_percentage']['size'] ) . '" data-animation-duration="' . esc_attr( $attr['sg_progress_duration']['size'] ) . '">' . esc_attr( $attr['sg_progress_percentage']['size'] ) . '%</span>
                </div>';
        } else {
            $progress_bar =
                '<div class="skill-bar-content">
                    <span class="skill-title">' . esc_attr( $attr['sg_progress_title'] ) . '</span>
                </div>
                <div class="skill-bar">
                    <div class="skill-track">
                        ' . $this->render_icon( $attr ) . '
                        <div class="number-percentage-wrapper">
                            <span class="number-percentage" data-value="' . esc_attr( $attr['sg_progress_percentage']['size'] ) . '" data-animation-duration="' . esc_attr( $attr['sg_progress_duration']['size'] ) . '">' . esc_attr( $attr['sg_progress_percentage']['size'] ) . '%</span>
                        </div>
                    </div>
                </div>';
        }

        $output =
        '<div class="jeg-elementor-kit jkit-progress-bar ' . $this->unique_id . '">
            <div class="progress-group ' . esc_attr( $attr['sg_progress_style'] ) . '">
                <div class="progress-skill-bar">
                    ' . $progress_bar . '
                </div>
            </div>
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
     * Render Icon
     *
     * @param  $attr
     * @return mixed
     */
    private function render_icon( $attr ) {
        $icon = null;

        if ( 'inner-content' === $attr['sg_progress_style'] && ! empty( $attr['sg_progress_icon']['value'] ) ) {
            $icon = '<span class="skill-track-icon"><i aria-hidden="true" class="' . esc_attr( $attr['sg_progress_icon']['value'] ) . '"></i></span>';
        }

        return $icon;
    }
}
