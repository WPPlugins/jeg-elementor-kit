<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Contact_Form_7_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Contact_Form_7_View extends Elements_View_Abstract {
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
        $output = null;

        if ( function_exists( 'wpcf7' ) ) {
            $form_id = intval( $attr['sg_setting_contact_form'] );
            $form    = get_post( $form_id );

            if ( 'wpcf7_contact_form' === $form->post_type ) {
                $output  =
                '<div class="jeg-elementor-kit jkit-contact-form-7 ' . $this->unique_id . '" data-id="' . $this->unique_id . '">
                    ' . do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ) . '
                </div>';
            }
        }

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
}
