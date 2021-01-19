<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Icon_Box_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Icon_Box_View extends Elements_View_Abstract {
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
        $icon_box =
        '<div class="icon-box header hover-' . $attr['st_icon_hover_animation'] . '">
			<div class="icon">
				' . $this->render_icon( $attr ) . '
			</div>
		</div>
		<div class="icon-box body">
			' . $this->render_title( $attr ) . '
			<p class="description">
				' . esc_attr( $attr['sg_icon_description'] ) . '
            </p>
            ' . $this->render_button( $attr ) . '
		</div>
        ' . $this->render_badge( $attr ) . '
        ' . $this->render_hover_watermark( $attr );

        $output =
        '<div class="jeg-elementor-kit jkit-icon-box icon-position-' . esc_attr( $attr['sg_setting_icon_position'] ) . ' hover-' . esc_attr( $attr['st_container_hover_animation'] ) . ' hover-from-' . esc_attr( $attr['st_background_hover_direction'] ) . ' ' . $this->unique_id . '">
			' . $this->render_global_link( $attr, $icon_box ) . '
		</div>';

        return $output;
    }

    /**
     * Render Element
     *
     * @param  $attr
     * @param  $column_class
     * @return mixed
     */
    public function render_element( $attr, $column_class ) {
        return $this->build_content( $attr );
    }

    /**
     * Render Result Element
     *
     * @param  $result
     * @param  $attr
     * @return mixed
     */
    public function render_result_element( $result, $attr ) {
        return $this->build_content( $attr );
    }

    /**
     * Render Title
     *
     * @param  $attr
     * @return mixed
     */
    private function render_title( $attr ) {
        $title_tag = isset( $attr['sg_setting_html_tag'] ) && ! empty( $attr['sg_setting_html_tag'] ) ? esc_attr( $attr['sg_setting_html_tag'] ) : 'h2';
        $title     = '<' . $title_tag . ' class="title">' . esc_attr( $attr['sg_icon_text'] ) . '</' . $title_tag . '>';

        return $title;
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
            $icon = '<i class="' . esc_attr( $attr['sg_icon_header']['value'] ) . '"></i>';
        } elseif ( 'image' === $attr['sg_icon_type'] ) {
            if ( isset( $attr['sg_icon_image']['url'] ) && ! empty( $attr['sg_icon_image']['url'] ) ) {
                $icon = '<img src="' . esc_url( $attr['sg_icon_image']['url'] ) . '" alt="' . esc_attr( $attr['sg_icon_text'] ) . '">';
            }
        }

        return $icon;
    }

    /**
     * Render Badge
     *
     * @param  $attr
     * @return mixed
     */
    private function render_badge( $attr ) {
        $badge = null;

        if ( 'yes' === $attr['sg_badge_show'] ) {
            $badge =
            '<div class="badge ' . esc_attr( $attr['sg_badge_position'] ) . '">
					<span class="badge-text">' . esc_attr( $attr['sg_badge_text'] ) . '</span>
				</div>';
        }

        return $badge;
    }

    /**
     * Render Global Link
     *
     * @param  $icon_box
     * @return mixed
     */
    private function render_global_link( $attr, $icon_box ) {
        $target            = 'on' === $attr['sg_readmore_globallink']['is_external'] ? ' target="_blank" ' : '';
        $nofollow          = 'on' === $attr['sg_readmore_globallink']['nofollow'] ? ' rel="nofollow" ' : '';
        $custom_attributes = '';

        foreach ( explode( ',', $attr['sg_readmore_globallink']['custom_attributes'] ) as $attribute ) {
            if ( $attribute ) {
                $value             = explode( '|', $attribute );
                $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
            }
        }

        if ( 'yes' === $attr['sg_readmore_enable_globallink'] && ( 'no' === $attr['sg_readmore_enable_button'] || ! $attr['sg_readmore_enable_button'] ) ) {
            return
            '<a href="' . esc_url( $attr['sg_readmore_globallink']['url'] ) . '" ' . $target . $nofollow . $custom_attributes . ' class="icon-box-link">
                ' . $icon_box . '
            </a>';
        }

        return $icon_box;
    }

    /**
     * Render Button
     *
     * @param $attr
     */
    private function render_button( $attr ) {
        $button            = null;
        $target            = 'on' === $attr['sg_readmore_globallink']['is_external'] ? ' target="_blank" ' : '';
        $nofollow          = 'on' === $attr['sg_readmore_globallink']['nofollow'] ? ' rel="nofollow" ' : '';
        $icon              = 'yes' === $attr['sg_readmore_button_enable_icon'] ? '<i aria-hidden="true" class="' . esc_attr( $attr['sg_readmore_button_icon']['value'] ) . '"></i>' : '';
        $icon_before       = 'before' === $attr['sg_readmore_button_icon_position'] ? $icon : '';
        $icon_after        = 'after' === $attr['sg_readmore_button_icon_position'] ? $icon : '';
        $hover             = 'yes' === $attr['sg_readmore_enable_hover_button'] ? 'hover' : '';
        $hover_alignment   = ! empty( $hover ) ? $attr['sg_readmore_hover_button_alignment'] : '';
        $custom_attributes = '';

        foreach ( explode( ',', $attr['sg_readmore_globallink']['custom_attributes'] ) as $attribute ) {
            if ( $attribute ) {
                $value             = explode( '|', $attribute );
                $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
            }
        }

        if ( 'yes' === $attr['sg_readmore_enable_button'] ) {
            $button =
            '<div class="button ' . $hover . ' ' . $hover_alignment . '">
                <div class="btn-wrapper">
                    <a href="' . esc_url( $attr['sg_readmore_globallink']['url'] ) . '" ' . $target . $nofollow . $custom_attributes . ' class="icon-box-link">
                        ' . $icon_before . '
                        ' . esc_attr( $attr['sg_readmore_button_label'] ) . '
                        ' . $icon_after . '
                    </a>
                </div>
            </div>';
        }

        return $button;
    }

    /**
     * Render Hover Watermark
     *
     * @param  $attr
     * @return mixed
     */
    private function render_hover_watermark( $attr ) {
        $watermark = null;

        if ( 'yes' === $attr['sg_setting_enable_hover_watermark'] ) {
            $watermark =
            '<div class=hover-watermark>
                <i class="' . esc_attr( $attr['sg_setting_hover_watermark_icon']['value'] ) . '"></i>
            </div>';
        }

        return $watermark;
    }
}
