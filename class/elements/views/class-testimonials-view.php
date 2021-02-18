<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Testimonials_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Testimonials_View extends View_Abstract {
    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        $quote_position = 'yes' === $this->attribute['st_quote_override_position'] ? 'quote-override' : '';
        $grid_desktop   = ! empty( $this->attribute['sg_setting_slide_show_responsive']['size'] ) ? 'grid-desktop-' . esc_html( $this->attribute['sg_setting_slide_show_responsive']['size'] ) : '';
        $grid_tablet    = ! empty( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ) ? 'grid-tablet-' . esc_html( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ) : '';
        $grid_mobile    = ! empty( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ) ? 'grid-mobile-' . esc_html( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ) : '';
        $arrow_position = 'arrow-' . esc_attr( $this->attribute['sg_setting_arrow_position'] );
        $layout         = esc_attr( $this->attribute['sg_layout_testimonial_choose'] );

        $output =
        '<div class="testimonials-list">
            <div class="testimonials-track">' . $this->render_testimonials() . '</div>
        </div>';

        return $this->render_wrapper( 'testimonials', $output, [$arrow_position, $layout, $grid_desktop, $grid_tablet, $grid_mobile, $quote_position ], [
            'id'       => $this->unique_id,
            'settings' => $this->render_option(),
        ] );
    }

    /**
     * Render Testimonials
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials() {
        $testimonials   = null;
        $layout         = $this->attribute['sg_layout_testimonial_choose'];

        switch ( $layout ) {
            case 'style-1':
                $testimonials = $this->render_testimonials_1();
                break;
            case 'style-2':
                $testimonials = $this->render_testimonials_2();
                break;
            case 'style-3':
                $testimonials = $this->render_testimonials_3();
                break;
            case 'style-4':
                $testimonials = $this->render_testimonials_4();
                break;
        }

        return $testimonials;
    }

    /**
     * Render Testimonials Style 1
     *
     * @param  $attr
     * @return mixed
     */
    private function render_testimonials_1() {
        $testimonials            = '';
        $height                  = 'yes' === $this->attribute['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon                    = 'yes' === $this->attribute['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $this->attribute['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $hover_direction         = esc_attr( $this->attribute['st_layout_hover_direction'] );
        $image_size              = esc_attr( $this->attribute['sg_testimonials_image_size_imagesize_size'] );
        $override_quote_position = esc_attr( $this->attribute['st_quote_override_position'] );

        foreach ( $this->attribute['sg_testimonials_list'] as $testimonial ) {
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $this->attribute['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $icon_content       = '<div class="icon-content">' . $icon . '</div>';
            $profile_image      = $this->render_image_element( $testimonial['sg_testimonials_list_client_avatar'], $image_size, null, null, esc_attr( $testimonial['sg_testimonials_list_client_name'] ) );
            $content            = null;

            $comment_bio = 
            '<div class="comment-bio">
                <div class="profile-image">' . $profile_image . '</div>
                <ul class="rating-stars">' . $rating_stars . '</ul>
                <span class="profile-info">
                    <strong class="profile-name">' . $client_name . '</strong>
                    <p class="profile-des">' . $client_designation . '</p>
                </span>
            </div>';

            if ( 'yes' === $override_quote_position ) {
                $content = $icon_content . $comment_bio . '<div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content = $comment_bio . '<div class="comment-content">' . $icon_content . '<p>' . $client_review . '</p></div>';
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
    private function render_testimonials_2() {
        $testimonials            = '';
        $height                  = 'yes' === $this->attribute['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon                    = 'yes' === $this->attribute['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $this->attribute['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position          = esc_attr( $this->attribute['sg_layout_image_position'] );
        $hover_direction         = esc_attr( $this->attribute['st_layout_hover_direction'] );
        $image_size              = esc_attr( $this->attribute['sg_testimonials_image_size_imagesize_size'] );
        $override_quote_position = esc_attr( $this->attribute['st_quote_override_position'] );

        foreach ( $this->attribute['sg_testimonials_list'] as $testimonial ) {
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $this->attribute['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $icon_content       = '<div class="icon-content">' . $icon . '</div>';
            $profile_image      = $this->render_image_element( $testimonial['sg_testimonials_list_client_avatar'], $image_size, null, null, esc_attr( $testimonial['sg_testimonials_list_client_name'] ) );
            $content            = null;

            $bio_details = 
            '<div class="bio-details">
                <div class="profile-image">' . $profile_image . '</div>
                <span class="profile-info">
                    <strong class="profile-name">' . $client_name . '</strong>
                    <p class="profile-des">' . $client_designation . '</p>
                </span>
            </div>';

            if ( 'above' === $image_position ) {
                $content =
                '<div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                <div class="comment-bio">' . $bio_details . $icon_content . '</div>
                <div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                if ( 'yes' === $override_quote_position ) {
                    $content =
                    $icon_content . '
                    <div class="comment-content"><p>' . $client_review . '</p></div>
                    <div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                    <div class="comment-bio">' . $bio_details . '</div>';
                } else {
                    $content =
                    '<div class="comment-content"><p>' . $client_review . '</p></div>
                    <div class="comment-header"><ul class="rating-stars">' . $rating_stars . '</ul></div>
                    <div class="comment-bio">' . $bio_details . $icon_content . '</div>';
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
    private function render_testimonials_3() {
        $testimonials    = '';
        $height          = 'yes' === $this->attribute['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon            = 'yes' === $this->attribute['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $this->attribute['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position  = esc_attr( $this->attribute['sg_layout_image_position'] );
        $hover_direction = esc_attr( $this->attribute['st_layout_hover_direction'] );
        $image_size      = esc_attr( $this->attribute['sg_testimonials_image_size_imagesize_size'] );

        foreach ( $this->attribute['sg_testimonials_list'] as $testimonial ) {
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $this->attribute['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $icon_content       = '<div class="icon-content">' . $icon . '</div>';
            $profile_image      = $this->render_image_element( $testimonial['sg_testimonials_list_client_avatar'], $image_size, null, null, esc_attr( $testimonial['sg_testimonials_list_client_name'] ) );
            $content            = null;

            $comment_bio = 
            '<div class="comment-bio">
                <div class="bio-details"><div class="profile-image">' . $profile_image . '</div></div>
            </div>
            <ul class="rating-stars">' . $rating_stars . '</ul>';

            if ( 'above' === $image_position ) {
                $content = $comment_bio . '<div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content = '<div class="comment-content"><p>' . $client_review . '</p></div>' . $comment_bio;
            }

            $testimonials = $testimonials .
            '<div class="testimonial-item ' . $height . ' ' . $id . '">
                <div class="testimonial-box hover-from-' . $hover_direction . '">
                    ' . $icon_content . $content . '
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
    private function render_testimonials_4() {
        $testimonials    = '';
        $height          = 'yes' === $this->attribute['st_wrapper_fix_height'] ? 'fix-height' : '';
        $icon            = 'yes' === $this->attribute['sg_setting_quote'] ? '<i aria-hidden="true" class="' . esc_attr( $this->attribute['sg_setting_quote_icon']['value'] ) . '"></i>' : '';
        $image_position  = esc_attr( $this->attribute['sg_layout_image_position'] );
        $hover_direction = esc_attr( $this->attribute['st_layout_hover_direction'] );
        $image_size      = esc_attr( $this->attribute['sg_testimonials_image_size_imagesize_size'] );

        foreach ( $this->attribute['sg_testimonials_list'] as $testimonial ) {
            $client_name        = esc_attr( $testimonial['sg_testimonials_list_client_name'] );
            $client_designation = esc_attr( $testimonial['sg_testimonials_list_designation'] );
            $client_review      = esc_attr( $testimonial['sg_testimonials_list_review'] );
            $id                 = 'elementor-repeater-item-' . esc_attr( $testimonial['_id'] );
            $rating_stars       = 'yes' === $this->attribute['sg_setting_rating'] ? $this->render_rating( floatval( $testimonial['sg_testimonials_list_rating']['size'] ) ) : '';
            $icon_content       = '<div class="icon-content">' . $icon . '</div>';
            $profile_image      = $this->render_image_element( $testimonial['sg_testimonials_list_client_avatar'], $image_size, null, null, esc_attr( $testimonial['sg_testimonials_list_client_name'] ) );
            $content            = null;

            $comment_bio =
            '<div class="comment-bio">
                <div class="bio-details">
                    <div class="profile-image">' . $profile_image . '</div>
                    <ul class="rating-stars">' . $rating_stars . '</ul>
                    <span class="profile-info">
                        <strong class="profile-name">' . $client_name . '</strong>
                        <p class="profile-des">' . $client_designation . '</p>
                    </span>
                </div>
            </div>';

            if ( 'above' === $image_position ) {
                $content = $comment_bio . '<div class="comment-content"><p>' . $client_review . '</p></div>';
            } else {
                $content = '<div class="comment-content"><p>' . $client_review . '</p></div>' . $comment_bio;
            }

            $testimonials = $testimonials .
            '<div class="testimonial-item ' . $height . ' ' . $id . '">
                <div class="testimonial-box hover-from-' . $hover_direction . '" >
                    ' . $icon_content . $content . '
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
        $rating_full  = esc_attr( $this->attribute['sg_setting_rating_icon_full']['value'] );
        $rating_half  = esc_attr( $this->attribute['sg_setting_rating_icon_half']['value'] );

        for ( $i = 0; $i < $rating_round; $i++ ) {
            $rating = $rating . '<li><i class="' . $rating_full . '"></i></li>';
        }

        if (  ( $value - $rating_round ) > 0 ) {
            $rating = $rating . '<li><i class="' . $rating_half . '"></i></li>';
        }

        return $rating;
    }

    /**
     * Render Option
     *
     * @param  $attr
     * @return mixed
     */
    private function render_option() {
        $options = [
            'items'                => intval( $this->attribute['sg_setting_slide_show_responsive']['size'] ),
            'items_tablet'         => intval( $this->attribute['sg_setting_slide_show_responsive_tablet']['size'] ),
            'items_mobile'         => intval( $this->attribute['sg_setting_slide_show_responsive_mobile']['size'] ),
            'autoplay'             => 'yes' === $this->attribute['sg_setting_autoplay'],
            'autoplay_speed'       => intval( $this->attribute['sg_setting_autoplay_speed']['size'] ),
            'autoplay_hover_pause' => 'yes' === $this->attribute['sg_setting_autoplay_pause'],
            'show_navigation'      => 'yes' === $this->attribute['sg_setting_arrow'],
            'navigation_left'      => esc_attr( $this->attribute['sg_setting_arrow_left']['value'] ),
            'navigation_right'     => esc_attr( $this->attribute['sg_setting_arrow_right']['value'] ),
            'show_dots'            => 'yes' === $this->attribute['sg_setting_dots'],
            'margin'               => intval( $this->attribute['sg_setting_margin_responsive']['size'] ),
            'margin_tablet'        => intval( $this->attribute['sg_setting_margin_responsive_tablet']['size'] ),
            'margin_mobile'        => intval( $this->attribute['sg_setting_margin_responsive_mobile']['size'] ),
            'arrow_position'       => 'top-left' === $this->attribute['sg_setting_arrow_position'] || 'top-right' === $this->attribute['sg_setting_arrow_position'] ? 'top' : 'bottom',
        ];

        return htmlspecialchars( json_encode( $options ), ENT_QUOTES, 'UTF-8' );
    }
}
