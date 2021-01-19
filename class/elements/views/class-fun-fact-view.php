<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Fun_Fact_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Fun_Fact_View extends Elements_View_Abstract {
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
        wp_enqueue_script( 'jkit-element-funfact' );

        $title_tag       = isset( $attr['sg_setting_html_tag'] ) && ! empty( $attr['sg_setting_html_tag'] ) ? esc_attr( $attr['sg_setting_html_tag'] ) : 'h2';
        $title           = esc_attr( $attr['sg_content_title'] );
        $alignment       = esc_attr( $attr['sg_setting_alignment'] );
        $hover_direction = esc_attr( $attr['st_background_hover_direction'] );

        $output =
        '<div class="jeg-elementor-kit jkit-fun-fact align-' . $alignment . ' hover-from-' . $hover_direction . ' ' . $this->unique_id . '">
            <div class=fun-fact-inner>
                <div class="icon">' . $this->render_icon( $attr ) . '</div>
                <div class="content">
                    <div class="number-wrapper">' . $this->render_number( $attr ) . '</div>
                    <' . $title_tag . ' class="title">' . $title . '</' . $title_tag . '>
                </div>
            </div>
            ' . $this->render_border_bottom( $attr ) . '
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

        if ( 'icon' === $attr['sg_icon_type'] ) {
            $icon = '<i class="' . esc_attr( $attr['sg_icon_choose']['value'] ) . '"></i>';
        } elseif ( 'image' === $attr['sg_icon_type'] ) {
            if ( isset( $attr['sg_icon_image']['url'] ) && ! empty( $attr['sg_icon_image']['url'] ) ) {
                $icon = '<img src="' . esc_url( $attr['sg_icon_image']['url'] ) . '" alt="' . esc_attr( $attr['sg_icon_text'] ) . '">';
            }
        }

        return $icon;
    }

    /**
     * Render Number
     *
     * @param  $attr
     * @return string
     */
    private function render_number( $attr ) {
        $super = 'yes' === $attr['sg_setting_enable_super'] ? '<sup class="super">' . esc_attr( $attr['sg_content_super'] ) . '</sup>' : '';

        return
        $attr['sg_content_number_prefix'] . '
            <span class="number" data-value="' . esc_attr( $attr['sg_content_number'] ) . '" data-animation-duration="3500">0</span>
            ' . $attr['sg_content_number_suffix'] . '
            ' . $super;
    }

    /**
     * Render Border Bottom
     *
     * @param  $attr
     * @return mixed
     */
    private function render_border_bottom( $attr ) {
        $border_bottom = null;

        if ( 'yes' === $attr['sg_setting_enable_hover_border_bottom'] ) {
            $border_bottom = '<div class="border-bottom ' . esc_attr( $attr['sg_setting_hover_direction'] ) . '"></div>';
        }

        return $border_bottom;
    }
}
