<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Button_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Button_View extends View_Abstract {
    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        $label         = esc_attr( $this->attribute['sg_content_label'] );
        $id            = esc_attr( $this->attribute['sg_content_id'] );
        $class         = esc_attr( $this->attribute['sg_content_class'] );
        $link          = $this->attribute['sg_content_link'];
        $icon_position = $this->attribute['sg_content_icon_position'];
        $icon          = 'yes' === $this->attribute['sg_content_icon_enable'] ? '<i class="' . esc_attr( $this->attribute['sg_content_icon']['value'] ) . '"></i>' : '';

        if ( 'before' === $icon_position ) {
            $label = $icon . $label;
        } else {
            $label = $label . $icon;
        }

        $label = $this->render_url_element( $link, null, 'jkit-button-wrapper', $label );

        return $this->render_wrapper( 'button', $label, [$class, 'icon-position-' . $icon_position], [], $id );
    }
}
