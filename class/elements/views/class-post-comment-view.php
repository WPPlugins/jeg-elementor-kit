<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Post_Comment_View
 *
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Post_Comment_View extends View_Abstract {
	/**
	 * Build block content
	 *
	 * @param  $attr
	 * @return bool
	 */
	public function build_content() {
		ob_start();
		comments_template();
		$content = ob_get_contents();
		ob_end_clean();

		return $this->render_wrapper( 'post-comment', $content );
	}
}
