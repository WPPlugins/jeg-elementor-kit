<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Nav_Menu_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Nav_Menu_View extends Elements_View_Abstract {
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
        wp_enqueue_script( 'jkit-element-navmenu' );

        $menu = wp_nav_menu( [
            'menu'            => esc_attr( $attr['sg_menu_choose'] ),
            'menu_class'      => 'jkit-menu',
            'container_class' => 'jkit-menu-container',
            'echo'            => false,
        ] );

        $mobile_menu_link  = null;
        $target            = null;
        $nofollow          = null;
        $custom_attributes = null;

        if ( 'default' === $attr['sg_mobile_menu_link'] ) {
            $mobile_menu_link = home_url();
        } else {
            $target            = 'on' === $attr['sg_mobile_menu_custom_link']['is_external'] ? ' target="_blank" ' : '';
            $nofollow          = 'on' === $attr['sg_mobile_menu_custom_link']['nofollow'] ? ' rel="nofollow" ' : '';
            $custom_attributes = '';

            foreach ( explode( ',', $attr['sg_mobile_menu_custom_link']['custom_attributes'] ) as $attribute ) {
                if ( $attribute ) {
                    $value             = explode( '|', $attribute );
                    $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
                }
            }

            $mobile_menu_link = esc_url( $attr['sg_mobile_menu_custom_link']['url'] );
        }

        $mobile_logo_size       = esc_attr( $attr['sg_mobile_menu_logo_size_imagesize_size'] );
        $mobile_logo_attachment = ! empty( $attr['sg_mobile_menu_logo']['id'] ) ? wp_get_attachment_image_src( $attr['sg_mobile_menu_logo']['id'], $mobile_logo_size ) : '';
        $mobile_logo_image      = ! empty( $mobile_logo_attachment[0] ) ? '<a href="' . $mobile_menu_link . '" ' . $target . $nofollow . $custom_attributes . ' class="jkit-nav-logo"><img src="' . esc_url( $mobile_logo_attachment[0] ) . '"></a>' : '';

        $submenu_click_on_title = 'yes' === $attr['sg_mobile_menu_submenu_click'] ? 'submenu-click-title' : 'submenu-click-icon';

        $output =
        '<div class="jeg-elementor-kit jkit-nav-menu break-point-' . $attr['sg_menu_breakpoint'] . ' ' . $submenu_click_on_title . ' ' . $this->unique_id . '" data-item-indicator="' . $attr['st_submenu_item_indicator']['value'] . '">
                <button class="jkit-hamburger-menu"><i aria-hidden="true" class="' . $attr['sg_mobile_menu_icon']['value'] . '"></i></button>
                <div class="jkit-menu-wrapper">
                    ' . $menu . '
                    <div class="jkit-nav-identity-panel">
                        <div class="jkit-nav-site-title">' . $mobile_logo_image . '</div>
                        <button class="jkit-close-menu"><i aria-hidden="true" class="' . $attr['sg_mobile_close_icon']['value'] . '"></i></button>
                    </div>
                </div>
                <div class="jkit-overlay"></div>
            </div>';

        return $output;
    }

    /**
     * @param  $attr
     * @param  $column_class
     * @return mixed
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
}
