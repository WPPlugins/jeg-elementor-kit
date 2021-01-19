<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Testimonials_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Testimonials_View extends Elements_View_Abstract {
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
        wp_enqueue_style( 'tiny-slider' );
        wp_enqueue_script( 'tiny-slider' );
        wp_enqueue_script( 'jkit-element-testimonials' );

        $testimonials   = null;
        $quote_position = 'yes' === $attr['st_quote_override_position'] ? 'quote-override' : '';
        $grid_desktop   = ! empty( $attr['sg_setting_slide_show_responsive']['size'] ) ? 'grid-desktop-' . esc_html( $attr['sg_setting_slide_show_responsive']['size'] ) : '';
        $grid_tablet    = ! empty( $attr['sg_setting_slide_show_responsive_tablet']['size'] ) ? 'grid-tablet-' . esc_html( $attr['sg_setting_slide_show_responsive_tablet']['size'] ) : '';
        $grid_mobile    = ! empty( $attr['sg_setting_slide_show_responsive_mobile']['size'] ) ? 'grid-mobile-' . esc_html( $attr['sg_setting_slide_show_responsive_mobile']['size'] ) : '';

        switch ( $attr['sg_layout_choose'] ) {
            case 'style-1':
                $testimonials = $this->render_testimonials_1( $attr );
                break;
            case 'style-2':
                $testimonials = $this->render_testimonials_2( $attr );
                break;
            case 'style-3':
                $testimonials = $this->render_testimonials_3( $attr );
                break;
            case 'style-4':
                $testimonials = $this->render_testimonials_4( $attr );
                break;
            default:
                $testimonials = $this->render_testimonials_1( $attr );
                break;
        }

        $output =
        '<div class="jeg-elementor-kit jkit-testimonials arrow-' . esc_attr( $attr['sg_setting_arrow_position'] ) . ' ' .
        esc_attr( $attr['sg_layout_choose'] ) . ' ' . $grid_desktop . ' ' . $grid_tablet . ' ' . $grid_mobile . ' ' .
        $this->unique_id . ' ' . $quote_position . '"
            data-id="' . $this->unique_id . '"
            data-settings="' . $this->render_option( $attr ) . '">
            <div class="testimonials-list">
                <div class="testimonials-track">' . $testimonials . '</div>
            </div>
        </div>';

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

    /**
     * Render Testimonials Style 1
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials_1( $attr ) {
        $testimonials            = '';
        $height                  = 'yes' === $attr['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon                    = 'yes' === $attr['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $attr['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $hover_direction         = esc_attr( $attr['st_layout_hover_direction'] );
        $image_size              = esc_attr( $attr['sg_testimonials_image_size_imagesize_size'] );
        $override_quote_position = esc_attr( $attr['st_quote_override_position'] );

        foreach ( $attr['sg_testimonials_list'] as $testimonial ) {
            $profile_attachment = ! empty( $testimonial['sg_testimonials_list_client_avatar']['id'] ) ? wp_get_attachment_image_src( $testimonial['sg_testimonials_list_client_avatar']['id'], $image_size ) : '';
            $profile_image      = ! empty( $profile_attachment[0] ) ? '<img src="' . esc_url( $profile_attachment[0] ) . '" alt="' . esc_attr( $testimonial['sg_testimonials_list_client_name'] ) . '">' : '';
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $attr['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $content            = null;

            if ( 'yes' === $override_quote_position ) {
                $content =
                    '<div class="icon-content">' . $icon . '</div>
                    <div class="comment-bio">
                        <div class="profile-image">' . $profile_image . '</div>
                        <ul class="rating-stars">' . $rating_stars . '</ul>
                        <span class="profile-info">
                            <strong class="profile-name">' . $client_name . '</strong>
                            <p class="profile-des">' . $client_designation . '</p>
                        </span>
                    </div>
                    <div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content =
                    '<div class="comment-bio">
                        <div class="profile-image">' . $profile_image . '</div>
                        <ul class="rating-stars">' . $rating_stars . '</ul>
                        <span class="profile-info">
                            <strong class="profile-name">' . $client_name . '</strong>
                            <p class="profile-des">' . $client_designation . '</p>
                        </span>
                    </div>
                    <div class="comment-content">
                        <div class="icon-content">' . $icon . '</div>
                        <p>' . $client_review . '</p>
                    </div>';
            }

            $testimonials = $testimonials .
                '<div class="testimonial-item ' . $height . ' ' . $id . '">
                    <div class="testimonial-box" >
                        <div class="testimonial-slider hover-from-' . $hover_direction . '">
                            ' . $content . '
                        </div>
                    </div>
                </div>';
        }

        return $testimonials;
    }

    /**
     * Render Testimonials Style 2
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials_2( $attr ) {
        $testimonials            = '';
        $height                  = 'yes' === $attr['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon                    = 'yes' === $attr['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $attr['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position          = esc_attr( $attr['sg_layout_image_position'] );
        $hover_direction         = esc_attr( $attr['st_layout_hover_direction'] );
        $image_size              = esc_attr( $attr['sg_testimonials_image_size_imagesize_size'] );
        $override_quote_position = esc_attr( $attr['st_quote_override_position'] );

        foreach ( $attr['sg_testimonials_list'] as $testimonial ) {
            $profile_attachment = ! empty( $testimonial['sg_testimonials_list_client_avatar']['id'] ) ? wp_get_attachment_image_src( $testimonial['sg_testimonials_list_client_avatar']['id'], $image_size ) : '';
            $profile_image      = ! empty( $profile_attachment[0] ) ? '<img src="' . esc_url( $profile_attachment[0] ) . '" alt="' . esc_attr( $testimonial['sg_testimonials_list_client_name'] ) . '">' : '';
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $attr['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $content            = null;

            if ( 'above' === $image_position ) {
                $content =
                    '<div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                    <div class="comment-bio">
                        <div class="bio-details">
                            <div class="profile-image">' . $profile_image . '</div>
                            <span class="profile-info">
                                <strong class="profile-name">' . $client_name . '</strong>
                                <p class="profile-des">' . $client_designation . '</p>
                            </span>
                        </div>
                        <div class="icon-content">' . $icon . '</div>
                    </div>
                    <div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                if ( 'yes' === $override_quote_position ) {
                    $content =
                        '<div class="icon-content">' . $icon . '</div>
                        <div class="comment-content"><p>' . $client_review . '</p></div>
                        <div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                        <div class="comment-bio">
                            <div class="bio-details">
                                <div class="profile-image">' . $profile_image . '</div>
                                <span class="profile-info">
                                    <strong class="profile-name">' . $client_name . '</strong>
                                    <p class="profile-des">' . $client_designation . '</p>
                                </span>
                            </div>
                        </div>';
                } else {
                    $content =
                        '<div class="comment-content"><p>' . $client_review . '</p></div>
                        <div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                        <div class="comment-bio">
                            <div class="bio-details">
                                <div class="profile-image">' . $profile_image . '</div>
                                <span class="profile-info">
                                    <strong class="profile-name">' . $client_name . '</strong>
                                    <p class="profile-des">' . $client_designation . '</p>
                                </span>
                            </div>
                            <div class="icon-content">' . $icon . '</div>
                        </div>';
                }
            }

            $testimonials = $testimonials .
                '<div class="testimonial-item ' . $height . ' ' . $id . '">
                    <div class="testimonial-box hover-from-' . $hover_direction . '" >
                        ' . $content . '
                    </div>
                </div>';
        }

        return $testimonials;
    }

    /**
     * Render Testimonials Style 3
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials_3( $attr ) {
        $testimonials    = '';
        $height          = 'yes' === $attr['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon            = 'yes' === $attr['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $attr['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position  = esc_attr( $attr['sg_layout_image_position'] );
        $hover_direction = esc_attr( $attr['st_layout_hover_direction'] );
        $image_size      = esc_attr( $attr['sg_testimonials_image_size_imagesize_size'] );

        foreach ( $attr['sg_testimonials_list'] as $testimonial ) {
            $profile_attachment = ! empty( $testimonial['sg_testimonials_list_client_avatar']['id'] ) ? wp_get_attachment_image_src( $testimonial['sg_testimonials_list_client_avatar']['id'], $image_size ) : '';
            $profile_image      = ! empty( $profile_attachment[0] ) ? '<img src="' . esc_url( $profile_attachment[0] ) . '" alt="' . esc_attr( $testimonial['sg_testimonials_list_client_name'] ) . '">' : '';
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $attr['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $content            = null;

            if ( 'above' === $image_position ) {
                $content =
                    '<div class="comment-bio">
                        <div class="bio-details">
                            <div class="profile-image">' . $profile_image . '</div>
                        </div>
                    </div>
                    <ul class="rating-stars">' . $rating_stars . '</ul>
                    <div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content =
                    '<div class="comment-content"><p>' . $client_review . '</p></div>
                    <div class="comment-bio">
                        <div class="bio-details">
                            <div class="profile-image">' . $profile_image . '</div>
                        </div>
                    </div>
                    <ul class="rating-stars">' . $rating_stars . '</ul>';
            }

            $testimonials = $testimonials .
                '<div class="testimonial-item ' . $height . ' ' . $id . '">
                    <div class="testimonial-box hover-from-' . $hover_direction . '">
                        <div class="icon-content">
                            ' . $icon . '
                        </div>
                        ' . $content . '
                        <span class="profile-info">
                            <strong class="profile-name">' . $client_name . '</strong>
                            <p class="profile-des">' . $client_designation . '</p>
                        </span>
                    </div>
                </div>';
        }

        return $testimonials;
    }

    /**
     * Render Testimonials Style 4
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials_4( $attr ) {
        $testimonials    = '';
        $height          = 'yes' === $attr['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon            = 'yes' === $attr['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $attr['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position  = esc_attr( $attr['sg_layout_image_position'] );
        $hover_direction = esc_attr( $attr['st_layout_hover_direction'] );
        $image_size      = esc_attr( $attr['sg_testimonials_image_size_imagesize_size'] );

        foreach ( $attr['sg_testimonials_list'] as $testimonial ) {
            $profile_attachment = ! empty( $testimonial['sg_testimonials_list_client_avatar']['id'] ) ? wp_get_attachment_image_src( $testimonial['sg_testimonials_list_client_avatar']['id'], $image_size ) : '';
            $profile_image      = ! empty( $profile_attachment[0] ) ? '<img src="' . esc_url( $profile_attachment[0] ) . '" alt="' . esc_attr( $testimonial['sg_testimonials_list_client_name'] ) . '">' : '';
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $attr['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $content            = null;

            if ( 'above' === $image_position ) {
                $content =
                    '<div class="comment-bio">
                        <div class="bio-details">
                            <div class="profile-image">' . $profile_image . '</div>
                            <ul class="rating-stars">' . $rating_stars . '</ul>
                            <span class="profile-info">
                                <strong class="profile-name">' . $client_name . '</strong>
                                <p class="profile-des">' . $client_designation . '</p>
                            </span>
                        </div>
                    </div>
                    <div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content =
                    '<div class="comment-content"><p>' . $client_review . '</p></div>
                    <div class="comment-bio">
                        <div class="bio-details">
                            <div class="profile-image">' . $profile_image . '</div>
                            <ul class="rating-stars">' . $rating_stars . '</ul>
                            <span class="profile-info">
                                <strong class="profile-name">' . $client_name . '</strong>
                                <p class="profile-des">' . $client_designation . '</p>
                            </span>
                        </div>
                    </div>';
            }

            $testimonials = $testimonials .
                '<div class="testimonial-item ' . $height . ' ' . $id . '">
                    <div class="testimonial-box hover-from-' . $hover_direction . '" >
                        <div class="icon-content">
                            ' . $icon . '
                        </div>
                        ' . $content . '
                    </div>
                </div>';
        }

        return $testimonials;
    }

    /**
     * Render stars rating
     *
     * @param $rating
     */
    private function render_rating( $value ) {
        $rating       = '';
        $rating_round = floor( $value );

        for ( $i = 0; $i < $rating_round; $i++ ) {
            $rating = $rating . '<li><i class="fa fa-star"></i></li>';
        }

        if (  ( $value - $rating_round ) > 0 ) {
            $rating = $rating . '<li><i class="fa fa-star-half"></i></li>';
        }

        return $rating;
    }

    /**
     * Render Option
     *
     * @param  $attr
     * @return mixed
     */
    private function render_option( $attr ) {
        $options = [
            'items'                => intval( $attr['sg_setting_slide_show_responsive']['size'] ),
            'items_tablet'         => intval( $attr['sg_setting_slide_show_responsive_tablet']['size'] ),
            'items_mobile'         => intval( $attr['sg_setting_slide_show_responsive_mobile']['size'] ),
            'autoplay'             => 'yes' === $attr['sg_setting_autoplay'],
            'autoplay_speed'       => intval( $attr['sg_setting_autoplay_speed']['size'] ),
            'autoplay_hover_pause' => 'yes' === $attr['sg_setting_autoplay_pause'],
            'show_navigation'      => 'yes' === $attr['sg_setting_arrow'],
            'navigation_left'      => esc_attr( $attr['sg_setting_arrow_left']['value'] ),
            'navigation_right'     => esc_attr( $attr['sg_setting_arrow_right']['value'] ),
            'show_dots'            => 'yes' === $attr['sg_setting_dots'],
            'margin'               => intval( $attr['sg_setting_margin_responsive']['size'] ),
            'margin_tablet'        => intval( $attr['sg_setting_margin_responsive_tablet']['size'] ),
            'margin_mobile'        => intval( $attr['sg_setting_margin_responsive_mobile']['size'] ),
        ];

        return htmlspecialchars( json_encode( $options ), ENT_QUOTES, 'UTF-8' );
    }
}
