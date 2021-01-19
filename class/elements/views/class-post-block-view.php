<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Post_Block_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Post_Block_View extends Elements_View_Abstract {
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
        $output = '';
        return $output;
    }

    /**
     * Render Module
     *
     * @param  array    $attr         Array of attribute.
     * @param  string   $column_class Class string.
     * @return string
     */
    public function render_element( $attr, $column_class ) {
        wp_enqueue_script( 'jkit-element-postblock' );

        $content    = $this->render_block_element( $attr );
        $breakpoint = 'type-1' === $attr['sg_content_type'] || 'type-4' === $attr['sg_content_type'] ? 'break-point-' . esc_attr( $attr['sg_content_breakpoint'] ) : '';
        $settings   = $this->render_settings();

        $output =
        '<div ' . $this->element_id( $attr ) . ' class="jeg-elementor-kit jkit-postblock postblock-' . esc_attr( $attr['sg_content_type'] ) . ' jkit-pagination-' . esc_attr( $attr['pagination_mode'] ) . ' ' . $breakpoint . ' ' . $this->unique_id . ' ' . esc_attr( $attr['el_class'] ) . ' ' . $this->color_scheme() . '"
            data-id="' . $this->unique_id . '"
            data-settings="' . $settings . '">
            ' . $content . '
        </div>';

        return $output;
    }

    /**
     * Render block element
     *
     * @param  array   $attr Array of attribute.
     * @return mixed
     */
    public function render_block_element( $attr ) {
        if ( isset( $attr['results'] ) ) {
            $results = $attr['results'];
        } else {
            $results = $this->build_query( $attr );
        }

        if ( ! empty( $results['result'] ) ) {
            $content = $this->render_column( $results['result'] );
        } else {
            $content = $this->empty_content();
        }

        $pagination       = $this->render_pagination( $attr, $results['next'], $results['total_page'] );
        $pagination_align = isset( $attr['pagination_align'] ) ? esc_attr( $attr['pagination_align'] ) : '';

        return
        '<div class="jkit-block-container">
            ' . apply_filters( 'jkit_module_block_container_extend', $content, $attr ) . '
        </div>
		<div class="jkit-block-pagination jkit-align' . $pagination_align . '">
            ' . apply_filters( 'jkit_module_block_pagination_extend', $pagination, $attr ) . '
        </div>';
    }

    /**
     * @param  $results
     * @param  $attr
     * @return mixed
     */
    public function render_result_element( $results, $attr ) {
        $content  = $this->render_result_block_element( $results, $attr );
        $settings = $this->render_settings();

        $output =
        '<div ' . $this->element_id( $attr ) . ' class="jeg-elementor-kit jkit-postblock postblock-' . esc_attr( $attr['sg_content_type'] ) . ' jkit-pagination-' . esc_attr( $attr['pagination_mode'] ) . ' ' . $this->unique_id . ' ' . esc_attr( $attr['el_class'] ) . ' ' . $this->color_scheme() . ' ' . $this->get_vc_class_name() . '"
            data-id="' . $this->unique_id . '"
            data-settings="' . $settings . '">
            ' . $content . '
        </div>';

        return $output;
    }

    /**
     * @param $results
     * @param $attr
     */
    public function render_result_block_element( $results, $attr ) {
        $pagination       = $this->render_pagination( $attr, true, intval( $attr['max_num_pages'] ) );
        $pagination_align = isset( $attr['pagination_align'] ) ? esc_attr( $attr['pagination_align'] ) : '';

        if ( ! empty( $results ) ) {
            $content = $this->build_column( $results );
        } else {
            $content = $this->empty_content();
        }

        return
        '<div class="jkit-block-container">
            ' . apply_filters( 'jkit_module_block_container_extend', $content, $attr ) . '
        </div>
		<div class="jkit-block-pagination jkit-align' . $pagination_align . '">
            ' . apply_filters( 'jkit_module_block_pagination_extend', $pagination, $attr ) . '
        </div>';
    }

    /**
     * Render pagination
     *
     * @param  $attr
     * @param  bool     $next
     * @param  int      $total_page
     * @return string
     */
    protected function render_pagination( $attr, $next = false, $total = 1 ) {
        $output = '';

        if ( in_array( $attr['pagination_mode'], ['loadmore', 'scrollload'] ) && $next ) {
            $output = '<div class="jkit-block-loadmore"><a href="#" data-load="' . esc_attr( $attr['pagination_loadmore_text'] ) . '" data-loading="' . esc_attr( $attr['pagination_loading_text'] ) . '"> ' . esc_attr( $attr['pagination_loadmore_text'] ) . '</a></div>';
        }

        if ( 'normal' === $attr['pagination_mode'] ) {
            if ( $total > 1 ) {
                $current = $this->get_current_page();
                $output  = $this->render_normal_navigation( $attr, $total, $current );
            }
        }

        return $output;
    }

    /**
     * @param $attr
     * @param $total
     * @param $page
     */
    protected function render_normal_navigation( $attr, $total, $current ) {
        $pagination = paginate_links( [
            'total'     => $total,
            'current'   => $current,
            'next_text' => sprintf( '<span>%s</span><i class="jkit-icon-arrow-right"></i>', esc_html__( 'Next', 'jeg-elementor-kit' ) ),
            'prev_text' => sprintf( '<i class="jkit-icon-arrow-left"></i><span>%s</span>', esc_html__( 'Previous', 'jeg-elementor-kit' ) ),
        ] );

        return '<div class="jkit-pagination-normal">' . $pagination . '</div>';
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
            if ( 1 === intval( $attr['current_page'] ) ) {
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
        $excerpt_enable = $this->attribute['sg_content_excerpt_enable'];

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
        $readmore_enable = $this->attribute['sg_content_readmore_enable'];
        $icon            = esc_attr( $this->attribute['sg_content_readmore_icon']['value'] );
        $text            = esc_attr( $this->attribute['sg_content_readmore_text'] );

        if ( $readmore_enable ) {
            $readmore =
            '<div class="jkit-meta-readmore">
                <a href="' . esc_url( get_the_permalink( $post ) ) . '" class="jkit-readmore">' . $text . ' <i class="' . $icon . '"></i></a>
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
        $number         = jkit_get_comments_number( $post->ID );
        $comment_enable = $this->attribute['sg_content_comment_enable'];
        $icon           = esc_attr( $this->attribute['sg_content_comment_icon']['value'] );

        if ( $comment_enable ) {
            $comment =
            '<div class="jkit-meta-comment">
                <a href="' . jkit_get_respond_link( $post->ID ) . '" >
                    <i class="' . $icon . '"></i> <span>' . $number . '</span>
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
        $category_enable = $this->attribute['sg_content_category_enable'];
        $category        = '';

        if ( $category_enable && $cat_id ) {
            $category = get_category( $cat_id );
            $class    = 'class="category-' . esc_attr( $category->slug ) . '"';
            $category = '<div class="jkit-post-category"><span><a href="' . esc_url( get_category_link( $cat_id ) ) . '" ' . $class . '>' . esc_attr( $category->name ) . '</a></span></div>';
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
                $author_output = '<div class="jkit-meta-author"><span class="by">' . $author_by . '</span><a href="' . $author_url . '">' . $author_name . '</a></div>';
            }

            if ( $date_enable ) {
                $date_output = '<div class="jkit-meta-date">' . $this->format_date( $post ) . '</div>';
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
        $size       = count( $results );
        $image_size = esc_attr( $this->attribute['sg_content_image_size_imagesize_size'] );
        $html_tag   = esc_attr( $this->attribute['sg_content_title_html_tag'] );

        if ( 'type-3' === $this->attribute['sg_content_type'] ) {
            for ( $i = 0; $i < $size; $i++ ) {
                $post             = $results[$i];
                $thumbnail        = $this->get_thumbnail( $post->ID, $image_size );
                $primary_category = $this->get_primary_category( $post->ID );
                $post_url         = esc_url( get_the_permalink( $post ) );
                $post_title       = esc_attr( get_the_title( $post ) );
                $block            = $block .
                    '<article ' . jeg_post_class( 'jkit-post', $post->ID ) . '>
                        <div class="jkit-thumb">
                            ' . jkit_edit_post( $post->ID ) . '
                            <a href="' . $post_url . '">' . $thumbnail . '</a>
                            ' . $primary_category . '
                        </div>
                        <div class="jkit-postblock-content">
                            <' . $html_tag . ' class="jkit-post-title">
                                <a href="' . $post_url . '">' . $post_title . '</a>
                            </' . $html_tag . '>
                            ' . $this->post_meta( $post ) . '
                            ' . $this->get_excerpt( $post ) . '
                            <div class="jkit-post-meta-bottom">
                                ' . $this->get_readmore( $post ) . '
                                ' . $this->get_comment_bubble( $post ) . '
                            </div>
                        </div>
                    </article>';
            }
        } else {
            for ( $i = 0; $i < $size; $i++ ) {
                $post             = $results[$i];
                $thumbnail        = $this->get_thumbnail( $post->ID, $image_size );
                $primary_category = $this->get_primary_category( $post->ID );
                $post_url         = esc_url( get_the_permalink( $post ) );
                $post_title       = esc_attr( get_the_title( $post ) );
                $block            = $block .
                    '<article ' . jeg_post_class( 'jkit-post', $post->ID ) . '>
                        <div class="jkit-thumb">
                            ' . jkit_edit_post( $post->ID ) . '
                            <a href="' . $post_title . '">' . $thumbnail . '</a>
                        </div>
                        <div class="jkit-postblock-content">
                            ' . $primary_category . '
                            <' . $html_tag . ' class="jkit-post-title">
                                <a href="' . $post_title . '">' . $post_title . '</a>
                            </' . $html_tag . '>
                            ' . $this->post_meta( $post ) . '
                            ' . $this->get_excerpt( $post ) . '
                            <div class="jkit-post-meta-bottom">
                                ' . $this->get_readmore( $post ) . '
                                ' . $this->get_comment_bubble( $post ) . '
                            </div>
                        </div>
                    </article>';
            }
        }

        return $block;
    }
}
