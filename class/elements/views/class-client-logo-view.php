<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Client_Logo_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Client_Logo_View extends Elements_View_Abstract {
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
        wp_enqueue_style( 'tiny-slider' );
        wp_enqueue_script( 'tiny-slider' );
        wp_enqueue_script( 'jkit-element-clientlogo' );

        $grid_desktop   = ! empty( $attr['sg_setting_slide_show_responsive']['size'] ) ? 'grid-desktop-' . esc_attr( $attr['sg_setting_slide_show_responsive']['size'] ) : '';
        $grid_tablet    = ! empty( $attr['sg_setting_slide_show_responsive_tablet']['size'] ) ? 'grid-tablet-' . esc_attr( $attr['sg_setting_slide_show_responsive_tablet']['size'] ) : '';
        $grid_mobile    = ! empty( $attr['sg_setting_slide_show_responsive_mobile']['size'] ) ? 'grid-mobile-' . esc_attr( $attr['sg_setting_slide_show_responsive_mobile']['size'] ) : '';
        $arrow_position = esc_attr( $attr['sg_setting_arrow_position'] );

        $output =
        '<div class="jeg-elementor-kit jkit-client-logo arrow-' . $arrow_position . ' ' . $grid_desktop . ' ' . $grid_tablet . ' ' . $grid_mobile . ' ' . $this->unique_id . '"
            data-id="' . $this->unique_id . '"
            data-settings="' . $this->render_option( $attr ) . '">
            <div class="client-list">
                <div class="client-track">
                    ' . $this->render_logo( $attr ) . '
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
     * Render Logo
     *
     * @param  $attr
     * @return mixed
     */
    private function render_logo( $attr ) {
        $list_logo  = '';
        $image_size = $attr['sg_logo_image_size_imagesize_size'];

        foreach ( $attr['sg_logo_list'] as $logo ) {
            $content_image     = null;
            $target            = 'on' === $logo['sg_logo_list_link']['is_external'] ? ' target="_blank" ' : '';
            $nofollow          = 'on' === $logo['sg_logo_list_link']['nofollow'] ? ' rel="nofollow" ' : '';
            $custom_attributes = '';

            foreach ( explode( ',', $logo['sg_logo_list_link']['custom_attributes'] ) as $attribute ) {
                if ( $attribute ) {
                    $value             = explode( '|', $attribute );
                    $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
                }
            }

            $hover_attachment = 'yes' === $logo['sg_logo_list_hover_enable'] && ! empty( $logo['sg_logo_list_hover_logo']['id'] ) ? wp_get_attachment_image_src( $logo['sg_logo_list_hover_logo']['id'], $image_size ) : '';
            $hover_image      = ! empty( $hover_attachment[0] ) ? '<img src="' . esc_url( $hover_attachment[0] ) . '" alt="' . esc_attr( $logo['sg_logo_list_title'] ) . '" class="hover-image">' : '';
            $logo_attachment  = ! empty( $logo['sg_logo_list_image']['id'] ) ? wp_get_attachment_image_src( $logo['sg_logo_list_image']['id'], $image_size ) : '';
            $logo_image       = ! empty( $logo_attachment[0] ) ? '<img src="' . esc_url( $logo_attachment[0] ) . '" alt="' . esc_attr( $logo['sg_logo_list_title'] ) . '">' : '';
            $logo_url         = $logo['sg_logo_list_link_enable'];

            if ( 'yes' === $logo_url ) {
                $content_image =
                    '<a href="' . esc_url( $logo['sg_logo_list_link']['url'] ) . '" ' . $target . $nofollow . $custom_attributes . ' class="client-logo-link">
                        <div class="content-image">
                            ' . $logo_image . '
                            ' . $hover_image . '
                        </div>
                    </a>';
            } else {
                $content_image =
                    '<div class="content-image">
                        ' . $logo_image . '
                        ' . $hover_image . '
                    </div>';
            }

            $list_logo = $list_logo .
                '<div class="client-slider item">
                    <div class="image-list">
                        ' . $content_image . '
                    </div>
                </div>';
        }

        return $list_logo;
    }

    /**
     * Render Option
     *
     * @param  $attr
     * @return mixed
     */
    private function render_option( $attr ) {
        $options = [
            'items'                => intval( $attr['sg_setting_slide_show_responsive']['size'] ),
            'items_tablet'         => intval( $attr['sg_setting_slide_show_responsive_tablet']['size'] ),
            'items_mobile'         => intval( $attr['sg_setting_slide_show_responsive_mobile']['size'] ),
            'autoplay'             => 'yes' === $attr['sg_setting_autoplay'],
            'autoplay_speed'       => intval( $attr['sg_setting_autoplay_speed']['size'] ),
            'autoplay_hover_pause' => 'yes' === $attr['sg_setting_autoplay_pause'],
            'show_navigation'      => 'yes' === $attr['sg_setting_arrow'],
            'navigation_left'      => esc_attr( $attr['sg_setting_arrow_left']['value'] ),
            'navigation_right'     => esc_attr( $attr['sg_setting_arrow_right']['value'] ),
            'show_dots'            => 'yes' === $attr['sg_setting_dots'],
            'margin'               => intval( $attr['sg_setting_margin_responsive']['size'] ),
            'margin_tablet'        => intval( $attr['sg_setting_margin_responsive_tablet']['size'] ),
            'margin_mobile'        => intval( $attr['sg_setting_margin_responsive_mobile']['size'] ),
        ];

        return htmlspecialchars( json_encode( $options ), ENT_QUOTES, 'UTF-8' );
    }
}
