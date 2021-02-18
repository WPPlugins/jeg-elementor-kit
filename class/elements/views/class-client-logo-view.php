<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Client_Logo_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Client_Logo_View extends View_Abstract {
    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        $grid_desktop   = ! empty( $this->attribute['sg_setting_slide_show_responsive']['size'] ) ? 'grid-desktop-' . esc_attr( $this->attribute['sg_setting_slide_show_responsive']['size'] ) : '';
        $grid_tablet    = ! empty( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ) ? 'grid-tablet-' . esc_attr( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ) : '';
        $grid_mobile    = ! empty( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ) ? 'grid-mobile-' . esc_attr( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ) : '';
        $arrow_position = esc_attr( $this->attribute['sg_setting_arrow_position'] );

        $output = '<div class="client-list"><div class="client-track">' . $this->render_logo() . '</div></div>';

        return $this->render_wrapper( 'client-logo', $output, ['arrow-' . $arrow_position, $grid_desktop, $grid_tablet, $grid_mobile], ['id' => $this->unique_id, 'settings' => $this->render_option()] );
    }

    /**
     * Render Logo
     *
     * @param  $attr
     * @return mixed
     */
    private function render_logo() {
        $list_logo  = '';
        $image_size = $this->attribute['sg_logo_image_size_imagesize_size'];

        foreach ( $this->attribute['sg_logo_list'] as $logo ) {
            $hover_image = 'yes' === $logo['sg_logo_list_hover_enable'] ? $this->render_image_element( $logo['sg_logo_list_hover_logo'], $image_size, null, 'hover-image', esc_attr( $logo['sg_logo_list_title'] ) ) : '';
            $logo_image  = $this->render_image_element( $logo['sg_logo_list_image'], $image_size, null, 'main-image', esc_attr( $logo['sg_logo_list_title'] ) );
            $logo_url    = $logo['sg_logo_list_link_enable'];

            if ( 'yes' === $logo_url ) {
                $content_image = $this->render_url_element( $logo['sg_logo_list_link'], null, 'client-logo-link', '<div class="content-image">' . $logo_image . $hover_image . '</div>' );
            } else {
                $content_image = '<div class="content-image">' . $logo_image . $hover_image . '</div>';
            }

            $hover_class = ! empty( $hover_image ) ? 'hover-enable' : '';
            $list_logo   = $list_logo . '<div class="client-slider item ' . $hover_class . '"><div class="image-list">' . $content_image . '</div></div>';
        }

        return $list_logo;
    }

    /**
     * Render Option
     *
     * @param  $attr
     * @return mixed
     */
    private function render_option() {
        $options = [
            'items'                => intval( $this->attribute['sg_setting_slide_show_responsive']['size'] ),
            'items_tablet'         => intval( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ),
            'items_mobile'         => intval( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ),
            'autoplay'             => 'yes' === $this->attribute['sg_setting_autoplay'],
            'autoplay_speed'       => intval( $this->attribute['sg_setting_autoplay_speed']['size'] ),
            'autoplay_hover_pause' => 'yes' === $this->attribute['sg_setting_autoplay_pause'],
            'show_navigation'      => 'yes' === $this->attribute['sg_setting_arrow'],
            'navigation_left'      => esc_attr( $this->attribute['sg_setting_arrow_left']['value'] ),
            'navigation_right'     => esc_attr( $this->attribute['sg_setting_arrow_right']['value'] ),
            'show_dots'            => 'yes' === $this->attribute['sg_setting_dots'],
            'margin'               => intval( $this->attribute['sg_setting_margin_responsive']['size'] ),
            'margin_tablet'        => intval( $this->attribute['sg_setting_margin_responsive_tablet']['size'] ),
            'margin_mobile'        => intval( $this->attribute['sg_setting_margin_responsive_mobile']['size'] ),
            'arrow_position'       => 'top-left' === $this->attribute['sg_setting_arrow_position'] || 'top-right' === $this->attribute['sg_setting_arrow_position'] ? 'top' : 'bottom',
        ];

        return htmlspecialchars( json_encode( $options ), ENT_QUOTES, 'UTF-8' );
    }
}
