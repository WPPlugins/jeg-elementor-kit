<?php
/**
 * Jeg Elementor Kit Helper
 *
 * @package jeg-elementor-kit
 *
 * @author JegStudio
 *
 * @since 1.0.0
 */

if ( ! function_exists( 'jkit_get_menu_option' ) ) {
    function jkit_get_menu_option() {
        if ( ! $menus = wp_cache_get( 'menu', 'jeg-elementor-kit' ) ) {
            $menus = wp_get_nav_menus();
            wp_cache_set( 'menu', $menus, 'jeg-elementor-kit' );
        }

        $menus = array_combine( wp_list_pluck( $menus, 'slug' ), wp_list_pluck( $menus, 'name' ) );

        return $menus;
    }
}

if ( ! function_exists( 'jkit_get_image_sizes_option' ) ) {
    /**
     * @return mixed
     */
    function jkit_get_image_sizes_option() {
        if ( ! $image_sizes = wp_cache_get( 'image_size', 'jeg-elementor-kit' ) ) {
            $image_sizes = [];

            $default_image_sizes    = get_intermediate_image_sizes();
            $additional_image_sizes = wp_get_additional_image_sizes();

            foreach ( $default_image_sizes as $size ) {
                $size_name          = str_replace( '_', ' ', $size );
                $size_name          = ucwords( $size_name );
                $image_sizes[$size] = $size_name . ' - ' . strval( get_option( $size . '_size_w' ) . 'x' . ( get_option( $size . '_size_h' ) ) );
            }

            foreach ( $additional_image_sizes as $key => $size ) {
                $size_name         = str_replace( '_', ' ', $key );
                $size_name         = ucwords( $size_name );
                $image_sizes[$key] = $size_name . ' - ' . strval( $size['width'] ) . 'x' . strval( $size['height'] );
            }

            wp_cache_set( 'image_size', $image_sizes, 'jeg-elementor-kit' );
        }

        return $image_sizes;
    }
}

if ( ! function_exists( 'jkit_edit_post' ) ) {
    /**
     * Get post edit link
     *
     * @param  int           $post_id  Post ID.
     * @param  string        $position Link position.
     * @return bool|string
     */
    function jkit_edit_post( $post_id, $position = 'left' ) {
        if ( current_user_can( 'edit_posts' ) ) {
            $url = get_edit_post_link( $post_id );

            return
            '<a class="jkit-edit-post ' . $position . '" href="' . $url . '" target="_blank">
				<i class="fa fa-pencil"></i>
				<span>' . esc_html__( 'edit post', 'jeg-elementor-kit' ) . '</span>
			</a>';
        }

        return false;
    }
}

if ( ! function_exists( 'jkit_get_post_date' ) ) {
    /**
     * Get post date
     *
     * @param  string         $format Get post format.
     * @param  int|\WP_Post   $post   Optional. Post ID or post object.
     * @return false|string
     */
    function jkit_get_post_date( $format = '', $post = null, $type = '' ) {
        if ( 'published' === $type ) {
            return get_the_date( $format, $post );
        }

        return get_the_modified_date( $format, $post );
    }
}

if ( ! function_exists( 'jkit_get_post_ago_time' ) ) {
    /**
     * @param  $type
     * @param  $post
     * @return mixed
     */
    function jkit_get_post_ago_time( $type, $post ) {
        if ( 'published' === $type ) {
            $output = jkit_ago_time( human_time_diff( get_the_time( 'U', $post ), current_time( 'timestamp' ) ) );
        } else {
            $output = jkit_ago_time( human_time_diff( get_the_modified_time( 'U', $post ), current_time( 'timestamp' ) ) );
        }

        return $output;
    }
}

if ( ! function_exists( 'jkit_ago_time' ) ) {
    /**
     * Format Time ago string.
     *
     * @param  string   $time time ago from now.
     * @return string
     */
    function jkit_ago_time( $time ) {
        return esc_html(
            sprintf(
                /* translators: 1: Time from now. */
                esc_html__( '%s ago', 'jeg-elementor-kit' ),
                $time
            )
        );
    }
}

if ( ! function_exists( 'jkit_get_comments_number' ) ) {
    /**
     * Get comment number
     *
     * @param  int     $post_id Post ID.
     * @return mixed
     */
    function jkit_get_comments_number( $post_id = 0 ) {
        $comments_number = get_comments_number( $post_id );

        return apply_filters( 'jkit_get_comments_number', $comments_number, $post_id );
    }
}

if ( ! function_exists( 'jkit_get_respond_link' ) ) {
    /**
     * Get respond link
     *
     * @param  null     $post_id Post ID.
     * @return string
     */
    function jkit_get_respond_link( $post_id = null ) {
        return esc_url( get_the_permalink( $post_id ) ) . '#respond';
    }
}
