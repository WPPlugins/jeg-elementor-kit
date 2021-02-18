<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Nav_Menu_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Nav_Menu_View extends View_Abstract {
    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        $menu_breakpoint        = esc_attr( $this->attribute['sg_menu_breakpoint'] );
        $item_indicator         = esc_attr( $this->attribute['st_submenu_item_indicator']['value'] );
        $mobile_menu_icon       = esc_attr( $this->attribute['sg_mobile_menu_icon']['value'] );
        $mobile_close_icon      = esc_attr( $this->attribute['sg_mobile_close_icon']['value'] );
        $mobile_logo_size       = esc_attr( $this->attribute['sg_mobile_menu_logo_size_imagesize_size'] );
        $mobile_logo_image      = $this->render_image_element( $this->attribute['sg_mobile_menu_logo'], $mobile_logo_size );
        $submenu_click_on_title = 'yes' === $this->attribute['sg_mobile_menu_submenu_click'] ? 'submenu-click-title' : 'submenu-click-icon';
        
        $menu = wp_nav_menu( [
            'menu'            => esc_attr( $this->attribute['sg_menu_choose'] ),
            'menu_class'      => 'jkit-menu',
            'container_class' => 'jkit-menu-container',
            'echo'            => false,
        ] );

        if ( 'default' === $this->attribute['sg_mobile_menu_link'] ) {
            $mobile_logo_image = '<a href="' . home_url() . '" class="jkit-nav-logo">' . $mobile_logo_image . '</a>';
        } else {
            $mobile_logo_image = $this->render_url_element( $this->attribute['sg_mobile_menu_custom_link'], null, 'jkit-nav-logo', $mobile_logo_image );
        }

        $output =
        '<button class="jkit-hamburger-menu"><i aria-hidden="true" class="' . $mobile_menu_icon . '"></i></button>
        <div class="jkit-menu-wrapper">' . $menu . '
            <div class="jkit-nav-identity-panel">
                <div class="jkit-nav-site-title">' . $mobile_logo_image . '</div>
                <button class="jkit-close-menu"><i aria-hidden="true" class="' . $mobile_close_icon . '"></i></button>
            </div>
        </div>
        <div class="jkit-overlay"></div>';

        return $this->render_wrapper( 'nav-menu', $output, ['break-point-' . $menu_breakpoint, $submenu_click_on_title], ['item-indicator' => $item_indicator] );
    }
}
