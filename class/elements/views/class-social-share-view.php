<?php
/**
 * Social Share View Class
 *
 * @author Jegtheme
 * @since 1.6.0
 * @package jeg-elementor-kit
 */

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Social Share View
 *
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Social_Share_View extends View_Abstract {
	/**
	 * Build block content
	 *
	 * @return mixed
	 */
	public function build_content() {
		$lists         = '';
		$style         = $this->attribute['sg_social_style'];
		$icon_position = $this->attribute['sg_social_icon_position'];

		foreach ( $this->attribute['sg_social_list'] as $social ) {
			$label_icon = '';
			$id         = 'elementor-repeater-item-' . esc_attr( $social['_id'] );
			$brand      = esc_attr( $social['sg_social_brand'] );
			$label      = esc_attr( $social['sg_social_label'] );
			$icon       = esc_attr( $social['sg_social_icon']['value'] );

			if ( 'icon' === $style ) {
				$label_icon = '<i aria-hidden="true" class="' . $icon . '"></i>';
			} elseif ( 'text' === $style ) {
				$label_icon = $label;
			} else {
				if ( 'before' === $icon_position ) {
					$label_icon = '<i aria-hidden="true" class="' . $icon . ' icon-position-' . $icon_position . '"></i>' . $label;
				} else {
					$label_icon = $label . '<i aria-hidden="true" class="' . $icon . ' icon-position-' . $icon_position . '"></i>';
				}
			}

			$lists .=
			'<li class="' . $id . '" data-social="' . $brand . '">
				<a class="' . $brand . '">' . $label_icon . '</a>
			</li>';
		}

		return $this->render_wrapper( 'social-share', '<ul class="social-share-list">' . $lists . '</ul>' );
	}
}
