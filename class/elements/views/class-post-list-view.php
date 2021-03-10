<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Post_List_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Post_List_View extends View_Abstract {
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

        $class   = 'yes' === $this->attribute['sg_content_background_image_enable'] ? ['bg-image'] : [];
        $class[] = 'layout-' . esc_attr( $this->attribute['sg_content_layout'] );
        $content = $this->render_block_element();

        return $this->render_wrapper( 'postlist', $content, $class );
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
                $author      = $post->post_author;
                $author_url  = esc_url( get_author_posts_url( $author ) );
                $author_name = esc_attr( get_the_author_meta( 'display_name', $author ) );
                $author_by   = esc_attr( $this->attribute['sg_content_meta_author_by_text'] );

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
        $date_type = isset( $this->attribute['sg_content_meta_date_type'] ) ? $this->attribute['sg_content_meta_date_type'] : 'published';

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
     * Build column type 1 method
     *
     * @param  $results
     * @return string
     */
    public function build_column( $results ) {
        $block      = '';
        $image_size = $this->attribute['sg_content_image_size_imagesize_size'];

        foreach ( $results as $post ) {
            $content = $thumbnail = $bg = null;

            if ( 'top' === $this->attribute['sg_content_meta_position'] ) {
                $content = $this->get_meta( $post ) . '<span class="jkit-postlist-title">' . esc_attr( get_the_title( $post ) ) . '</span>';
            } else {
                $content = '<span class="jkit-postlist-title">' . esc_attr( get_the_title( $post ) ) . '</span>' . $this->get_meta( $post );
            }

            if ( 'yes' === $this->attribute['sg_content_image_enable'] ) {
                $thumbnail = get_the_post_thumbnail( $post->ID, $image_size );
            } else {
                if ( 'yes' === $this->attribute['sg_content_icon_enable'] ) {
                    $icon = esc_attr( $this->attribute['sg_content_icon']['value'] );
                    if ( $icon ) {
                        $thumbnail = '<span class="icon-list"><i aria-hidden="true" class="' . $icon . '"></i></span>';
                    }
                }
            }

            if ( 'yes' === $this->attribute['sg_content_background_image_enable'] ) {
                $bg = 'style="background-image: url(' . get_the_post_thumbnail_url( $post->ID, $image_size ) . ')"';
            }

            $block .=
            '<article class="post-list-item">
                <a href="' . esc_url( get_the_permalink( $post ) ) . '" ' . $bg . '>
                    ' . $thumbnail . '
                    <div class="jkit-postlist-content">' . $content . '</div>
                </a>
            </article>';
        }

        return $block;
    }

    /**
     * @param  $post
     * @return mixed
     */
    public function get_meta( $post ) {
        $meta = $date = $category = null;

        if ( 'yes' === $this->attribute['sg_content_meta_enable'] ) {
            if ( 'yes' === $this->attribute['sg_content_meta_date_enable'] ) {
                $date_icon = esc_attr( $this->attribute['sg_content_meta_date_icon']['value'] );
                $date      = esc_attr( $this->format_date( $post ) );

                if ( $date_icon ) {
                    $date = '<i aria-hidden="true" class="' . $date_icon . '"></i> ' . $date;
                }

                $date = '<span class="meta-date">' . $date . '</span>';
            }

            if ( 'yes' === $this->attribute['sg_content_meta_category_enable'] ) {
                $category_icon = esc_attr( $this->attribute['sg_content_meta_category_icon']['value'] );
                $category      = get_category( jeg_get_primary_category( $post->ID ) );

                if ( $category_icon ) {
                    $category = ' <i aria-hidden="true" class="' . $category_icon . '"></i> ' . $category->name;
                }

                $category = '<span class="meta-category">' . $category . '</span>';
            }

            $meta = '<div class="meta-lists">' . $date . ' ' . $category . '</div>';
        }

        return $meta;
    }

    /**
     * Render pagination
     *
     * @param  bool     $next
     * @param  int      $total_page
     * @return string
     */
    protected function render_pagination( $next = false, $total = 1 ) {
        return null;
    }
}
