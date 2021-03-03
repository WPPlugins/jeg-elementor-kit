<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Post_Block_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Post_Block_View extends View_Abstract {
    /**
     * Render Module
     *
     * @param  array    $attr         Array of attribute.
     * @param  string   $column_class Class string.
     * @return string
     */
    public function render_element( $attr, $column_class ) {
        $this->enqueue_scripts();
        $this->set_attribute( $attr );

        $content        = $this->render_block_element();
        $settings       = $this->render_settings();
        $breakpoint     = 'type-1' === $this->attribute['sg_content_postblock_type'] || 'type-4' === $this->attribute['sg_content_postblock_type'] ? 'break-point-' . esc_attr( $this->attribute['sg_content_breakpoint'] ) : '';
        $postblock_type = 'postblock-' . esc_attr( $this->attribute['sg_content_postblock_type'] );
        $pagination     = 'jkit-pagination-' . esc_attr( $this->attribute['pagination_mode'] );

        return $this->render_wrapper( 'postblock', $content, [$postblock_type, $pagination, $breakpoint ], [
            'id'       => $this->unique_id,
            'settings' => $settings,
        ] );
    }

    /**
     * Render block element
     *
     * @return mixed
     */
    public function render_block_element() {
        if ( isset( $this->attribute['results'] ) ) {
            $results = $this->attribute['results'];
        } else {
            $results = $this->build_query( $this->attribute );
        }

        if ( ! empty( $results['result'] ) ) {
            $content = $this->render_column( $results['result'] );
        } else {
            $content = $this->empty_content();
        }

        $pagination       = $this->render_pagination( $results['next'], $results['total_page'] );
        $pagination_align = isset( $this->attribute['pagination_align'] ) ? esc_attr( $this->attribute['pagination_align'] ) : '';

        return
        '<div class="jkit-block-container">
            ' . apply_filters( 'jkit_module_block_container_extend', $content, $this->attribute ) . '
        </div>
		<div class="jkit-block-pagination jkit-align' . $pagination_align . '">
            ' . apply_filters( 'jkit_module_block_pagination_extend', $pagination, $this->attribute ) . '
        </div>';
    }

    /**
     * @param  $results
     * @param  $attr
     * @return mixed
     */
    public function render_result_element( $results, $attr ) {
        $this->set_attribute( $attr );

        $content  = $this->render_result_block_element( $results );
        $settings = $this->render_settings();

        $output =
        '<div class="jeg-elementor-kit jkit-postblock postblock-' . esc_attr( $this->attribute['sg_content_postblock_type'] ) . ' jkit-pagination-' . esc_attr( $this->attribute['pagination_mode'] ) . ' ' . $this->unique_id . '"
            data-id="' . $this->unique_id . '"
            data-settings="' . $settings . '">
            ' . $content . '
        </div>';

        return $output;
    }

    /**
     * @param $results
     */
    public function render_result_block_element( $results ) {
        $pagination       = $this->render_pagination( true, intval( $this->attribute['max_num_pages'] ) );
        $pagination_align = isset( $this->attribute['pagination_align'] ) ? esc_attr( $this->attribute['pagination_align'] ) : '';

        if ( ! empty( $results ) ) {
            $content = $this->build_column( $results );
        } else {
            $content = $this->empty_content();
        }

        return
        '<div class="jkit-block-container">' . apply_filters( 'jkit_module_block_container_extend', $content, $this->attribute ) . '</div>
		<div class="jkit-block-pagination jkit-align' . $pagination_align . '">' . apply_filters( 'jkit_module_block_pagination_extend', $pagination, $this->attribute ) . '</div>';
    }

    /**
     * Render pagination
     *
     * @param  bool     $next
     * @param  int      $total_page
     * @return string
     */
    protected function render_pagination( $next = false, $total = 1 ) {
        $output        = '';
        $icon          = esc_attr( $this->attribute['pagination_icon']['value'] );
        $icon_position = esc_attr( $this->attribute['pagination_icon_position'] );

        if ( in_array( $this->attribute['pagination_mode'], ['loadmore', 'scrollload'] ) && $next ) {
            $output = '<a href="#" data-load="' . esc_attr( $this->attribute['pagination_loadmore_text'] ) . '" data-loading="' . esc_attr( $this->attribute['pagination_loading_text'] ) . '"> ' . esc_attr( $this->attribute['pagination_loadmore_text'] ) . '</a>';

            if ( ! empty( $icon ) ) {
                if ( 'before' === $icon_position ) {
                    $output = '<i aria-hidden="true" class="' . $icon . '"></i>' . $output;
                } else {
                    $output = $output . '<i aria-hidden="true" class="' . $icon . '"></i>';
                }
            }

            $output = '<div class="jkit-block-loadmore icon-position-' . $icon_position . '">' . $output . '</div>';
        }

        return $output;
    }

    /**
     * Get settings attribute
     *
     * @return string
     */
    protected function render_settings() {
        if ( $this->unique_id ) {
            $attr          = $this->attribute;
            $attr['paged'] = 1;
            $attr['class'] = $this->id;

            return htmlspecialchars( json_encode( $attr ), ENT_QUOTES, 'UTF-8' );
        }
    }

    /**
     * Ajax request handler
     */
    public function ajax_request() {
        $attr        = jeg_sanitize_input_field( $_REQUEST['data'] );
        $query_param = $this->build_ajax_query( $attr );
        $results     = $this->build_query( $query_param );

        $this->set_attribute( $attr['attr'] );

        if ( ! empty( $results['result'] ) ) {
            if ( 1 === intval( $this->attribute['current_page'] ) ) {
                $content = $this->render_column( $results['result'] );
            } else {
                $content = $this->render_column_alt( $results['result'] );
            }
        } else {
            $content = $this->empty_content();
        }

        wp_send_json( [
            'content' => $content,
            'next'    => $results['next'],
            'prev'    => $results['prev'],
        ] );
    }

    /**
     * Build query for ajax request
     *
     * @param  array   $attr Array of attribute.
     * @return mixed
     */
    public function build_ajax_query( $attr ) {
        $args                = $attr['attr'];
        $args['paged']       = $attr['current_page'];
        $args['number_post'] = $attr['attr']['number_post'];

        if ( is_array( $attr['attr']['pagination_number_post'] ) ) {
            $args['pagination_number_post'] = $attr['attr']['pagination_number_post']['size'];
        } else {
            $args['pagination_number_post'] = $attr['attr']['pagination_number_post'];
        }

        return $args;
    }

    /**
     * Render column method
     *
     * @param  array          $result
     * @return mixed|string
     */
    public function render_column( $result ) {
        return
        '<div class="jkit-posts jkit-ajax-flag">
            ' . $this->build_column( $result ) . '
        </div>';
    }

    /**
     * Render alt column method (ajax request)
     *
     * @param  array          $result
     * @return mixed|string
     */
    public function render_column_alt( $result ) {
        return $this->build_column( $result );
    }

    /**
     * Get Current Page
     *
     * @return mixed
     */
    public function get_current_page() {
        $page  = get_query_var( 'page' ) ? get_query_var( 'page' ) : 1;
        $paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

        return max( $page, $paged );
    }

    /**
     * Get post excerpt
     *
     * @param  int|\WP_Post $post Post object.
     * @return mixed
     */
    protected function get_excerpt( $post ) {
        $excerpt        = null;
        $excerpt_enable = 'yes' === $this->attribute['sg_content_excerpt_enable'];

        if ( $excerpt_enable ) {
            $excerpt = $post->post_excerpt;

            if ( empty( $excerpt ) ) {
                $excerpt = $post->post_content;
            }

            $excerpt = preg_replace( '/\[[^\]]+\]/', '', $excerpt );
            $excerpt = wp_trim_words( $excerpt, $this->excerpt_length(), $this->excerpt_more() );
            $excerpt = apply_filters( 'jeg_module_excerpt', $excerpt, $post->ID, $this->excerpt_length(), $this->excerpt_more() );
            $excerpt = '<div class="jkit-post-excerpt"><p>' . $excerpt . '</p></div>';
        }

        return $excerpt;
    }

    /**
     * Get post read more button
     *
     * @param  int|\WP_Post $post Post object.
     * @return mixed
     */
    protected function get_readmore( $post ) {
        $readmore        = null;
        $readmore_enable = 'yes' === $this->attribute['sg_content_readmore_enable'];

        if ( $readmore_enable ) {
            $icon          = esc_attr( $this->attribute['sg_content_readmore_icon']['value'] );
            $icon_position = esc_attr( $this->attribute['sg_content_readmore_icon_position'] );
            $text          = esc_attr( $this->attribute['sg_content_readmore_text'] );

            if ( 'before' === $icon_position ) {
                $readmore = '<i aria-hidden="true" class="' . $icon . '"></i>' . $text;
            } else {
                $readmore = $text . '<i aria-hidden="true" class="' . $icon . '"></i>';
            }
 
            $readmore =
            '<div class="jkit-meta-readmore icon-position-' . $icon_position . '">
                <a href="' . esc_url( get_the_permalink( $post ) ) . '" class="jkit-readmore">' . $readmore . '</a>
            </div>';
        }

        return $readmore;
    }

    /**
     * Get comment bubble icon
     *
     * @param  int|\WP_Post $post Post object.
     * @return mixed
     */
    protected function get_comment_bubble( $post ) {
        $comment        = null;
        $comment_enable = 'yes' === $this->attribute['sg_content_comment_enable'];

        if ( $comment_enable ) {
            $number        = jkit_get_comments_number( $post->ID );
            $icon          = esc_attr( $this->attribute['sg_content_comment_icon']['value'] );
            $icon_position = esc_attr( $this->attribute['sg_content_comment_icon_position'] );

            if ( 'before' === $icon_position ) {
                $comment = '<i aria-hidden="true" class="' . $icon . '"></i><span>' . $number . '</span>';
            } else {
                $comment = '<span>' . $number . '</span><i aria-hidden="true" class="' . $icon . '"></i>';
            }

            $comment =
            '<div class="jkit-meta-comment icon-position-' . $icon_position . '">
                <a href="' . jkit_get_respond_link( $post->ID ) . '" >
                    ' . $comment . '
                </a>
            </div>';
        }

        return $comment;
    }

    /**
     * Get excerpt length
     *
     * @return int
     */
    public function excerpt_length() {
        if ( isset( $this->attribute['sg_content_excerpt_length'] ) ) {
            if ( isset( $this->attribute['sg_content_excerpt_length']['size'] ) ) {
                return intval( $this->attribute['sg_content_excerpt_length']['size'] );
            }

            return intval( $this->attribute['sg_content_excerpt_length'] );
        } else {
            return 20;
        }
    }

    /**
     * Get excerpt more
     *
     * @return string
     */
    public function excerpt_more() {
        return isset( $this->attribute['sg_content_excerpt_more'] ) ? esc_attr( $this->attribute['sg_content_excerpt_more'] ) : ' ...';
    }

    /**
     * Build primary category element
     *
     * @param  int                                  $post_id Post ID.
     * @return array|null|object|string|\WP_Error
     */
    public function get_primary_category( $post_id ) {
        $cat_id          = jeg_get_primary_category( $post_id );
        $category_enable = 'yes' === $this->attribute['sg_content_category_enable'];
        $category        = '';

        if ( $category_enable && $cat_id ) {
            $category = get_category( $cat_id );
            $position = 'type-3' === $this->attribute['sg_content_postblock_type'] ? 'position-' . esc_attr( $this->attribute['st_category_position'] ) : '';
            $class    = 'class="category-' . esc_attr( $category->slug ) . '"';
            $category = '<div class="jkit-post-category ' . $position . '"><span><a href="' . esc_url( get_category_link( $cat_id ) ) . '" ' . $class . '>' . esc_attr( $category->name ) . '</a></span></div>';
        }

        return $category;
    }

    /**
     * Get post thumbnail
     *
     * @param  int     $post_id Post ID.
     * @param  string  $size    Image size.
     * @return mixed
     */
    public function get_thumbnail( $post_id, $size ) {
        $additional_class = '';

        if ( ! has_post_thumbnail( $post_id ) ) {
            $additional_class = 'no_thumbnail';
        }

        $thumbnail =
        '<div class="thumbnail-container ' . $additional_class . '">
            ' . get_the_post_thumbnail( $post_id, $size ) . '
        </div>';

        return $thumbnail;
    }

    /**
     * Return empty content element
     *
     * @return mixed
     */
    public function empty_content() {
        $no_content = '<div class="jeg_empty_module">' . esc_html__( 'No Content Available', 'jeg-elementor-kit' ) . '</div>';

        return apply_filters( 'jeg_module_no_content', $no_content );
    }

    /**
     * Build post meta 1
     *
     * @param  int|\WP_Post $post Post object.
     * @return mixed
     */
    public function post_meta( $post ) {
        $meta        = null;
        $meta_enable = $this->attribute['sg_content_meta_enable'];

        if ( $meta_enable ) {
            $author_output = null;
            $date_output   = null;

            $author_enable = $this->attribute['sg_content_meta_author_enable'];
            $date_enable   = $this->attribute['sg_content_meta_date_enable'];

            if ( $author_enable ) {
                $author        = $post->post_author;
                $author_url    = esc_url( get_author_posts_url( $author ) );
                $author_name   = esc_attr( get_the_author_meta( 'display_name', $author ) );
                $author_by     = esc_attr( $this->attribute['sg_content_meta_author_by_text'] );

                $icon          = esc_attr( $this->attribute['sg_content_meta_author_icon']['value'] );
                $icon_position = esc_attr( $this->attribute['sg_content_meta_author_icon_position'] );

                if ( 'before' === $icon_position ) {
                    $author_output = '<div class="jkit-meta-author icon-position-' . $icon_position . '"><i class="' . $icon . '"></i><span class="by">' . $author_by . '</span><a href="' . $author_url . '">' . $author_name . '</a></div>';
                } else {
                    $author_output = '<div class="jkit-meta-author icon-position-' . $icon_position . '"><span class="by">' . $author_by . '</span><a href="' . $author_url . '">' . $author_name . '</a><i class="' . $icon . '"></i></div>';
                }
            }

            if ( $date_enable ) {
                $icon          = esc_attr( $this->attribute['sg_content_meta_date_icon']['value'] );
                $icon_position = esc_attr( $this->attribute['sg_content_meta_date_icon_position'] );
                
                if ( 'before' === $icon_position ) {
                    $date_output = '<div class="jkit-meta-date icon-position-' . $icon_position . '"><i class="' . $icon . '"></i>' . $this->format_date( $post ) . '</div>';
                } else {
                    $date_output = '<div class="jkit-meta-date icon-position-' . $icon_position . '">' . $this->format_date( $post ) . '<i class="' . $icon . '"></i></div>';
                }
            }

            $meta = '<div class="jkit-post-meta">' . $author_output . $date_output . '</div>';
        }

        return apply_filters( 'jkit_post_block_meta', $meta, $post, $this );
    }

    /**
     * Format Date for frontend view.
     *
     * @param  int|\WP_Post $post Post object.
     * @return mixed
     */
    public function format_date( $post ) {
        $date_type = isset( $this->attribute['sg_date_type'] ) ? $this->attribute['sg_content_meta_date_type'] : 'published';

        if ( 'both' === $date_type ) {
            $output = $this->get_post_date( $post, $this->attribute['sg_content_meta_date_format'], 'published', $this->attribute['sg_content_meta_date_format_custom'] );
            $output = $output . esc_html__( ' - Updated on ', 'jeg-elementor-kit' );
            $output = $output . $this->get_post_date( $post, $this->attribute['sg_content_meta_date_format'], 'modified', $this->attribute['sg_content_meta_date_format_custom'] );
        } else {
            $output = $this->get_post_date( $post, $this->attribute['sg_content_meta_date_format'], $date_type, $this->attribute['sg_content_meta_date_format_custom'] );
        }

        return $output;
    }

    /**
     * Get post date
     *
     * @param  $post
     * @param  $format
     * @param  $type
     * @param  $custom
     * @return false|string
     */
    public function get_post_date( $post, $format, $type, $custom ) {
        if ( 'ago' === $format ) {
            $output = jkit_get_post_ago_time( $type, $post );
        } elseif ( 'custom' === $format ) {
            $output = jkit_get_post_date( $custom, $post, $type );
        } else {
            $output = jkit_get_post_date( null, $post, $type );
        }

        return $output;
    }

    /**
     * Get color scheme
     *
     * @return mixed
     */
    public function color_scheme() {
        return isset( $this->attribute['scheme'] ) ? $this->attribute['scheme'] : '';
    }

    /**
     * Build column type 1 method
     *
     * @param  $results
     * @return string
     */
    public function build_column( $results ) {
        $block      = '';
        $image_size = esc_attr( $this->attribute['sg_content_image_size_imagesize_size'] );
        $html_tag   = esc_attr( $this->attribute['sg_content_title_html_tag'] );
        $type       = esc_attr( $this->attribute['sg_content_postblock_type'] );

        foreach ( $results as $post ) {
            $thumbnail        = $this->get_thumbnail( $post->ID, $image_size );
            $primary_category = $this->get_primary_category( $post->ID );
            $post_url         = esc_url( get_the_permalink( $post ) );
            $post_title       = esc_attr( get_the_title( $post ) );

            $content =
            '<' . $html_tag . ' class="jkit-post-title"><a href="' . $post_title . '">' . $post_title . '</a></' . $html_tag . '>
                ' . $this->post_meta( $post ) . $this->get_excerpt( $post ) . '
            <div class="jkit-post-meta-bottom">
                ' . $this->get_readmore( $post ) . $this->get_comment_bubble( $post ) . '
            </div>';

            $thumb = jkit_edit_post( $post->ID ) . '<a href="' . $post_url . '">' . $thumbnail . '</a>';

            if ( 'type-3' === $type ) {
                $block = $block .
                '<article ' . jeg_post_class( 'jkit-post', $post->ID ) . '>
                    <div class="jkit-thumb">' . $thumb . $primary_category . '</div>
                    <div class="jkit-postblock-content">' . $content . '</div>
                </article>';
            } else {
                $block = $block .
                '<article ' . jeg_post_class( 'jkit-post', $post->ID ) . '>
                    <div class="jkit-thumb">' . $thumb . '</div>
                    <div class="jkit-postblock-content">' . $primary_category . $content . '</div>
                </article>';
            }
        }

        return $block;
    }
}
