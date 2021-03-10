<?php

namespace Jeg\Elementor_Kit\Elements\Views;

/**
 * Class Video_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Video_View extends View_Abstract {
    /**
     * Build block content
     *
     * @param  $attr
     * @return bool
     */
    public function build_content() {
        $url   = esc_url( $this->attribute['sg_video_url'] );
        $class = 'jkit-video-popup-btn';

        if ( 'yes' === $this->attribute['sg_video_glow_enable'] ) {
            $class .= ' glow-enable';
        }

        $content = $this->render_url_element( [
            'url'               => $this->get_url(),
            'is_external'       => 'off',
            'nofollow'          => 'off',
            'custom_attributes' => '',
        ], null, $class, $this->render_content() );

        return $this->render_wrapper( 'video', $content );
    }

    /**
     * Render content
     * 
     * @return mixed
     */
    private function render_content() {
        $icon = $text = $content = null;

        $button_type = $this->attribute['sg_video_button_style'];
        $icon_enable = $this->attribute['sg_video_button_icon_enable'];
        $position    = $this->attribute['sg_video_button_icon_position'];

        if (  ( 'icon' === $button_type || 'both' === $button_type ) && 'yes' === $icon_enable ) {
            $icon = '<i class="' . esc_attr( $this->attribute['sg_video_button_icon']['value'] ) . ' icon-position-' . $position . '"></i>';
        }

        if (  ( 'text' === $button_type || 'both' === $button_type ) ) {
            $text = '<span>' . esc_attr( $this->attribute['sg_video_button_title'] ) . '</span>';
        }

        if ( 'both' === $button_type && 'before' === $position ) {
            $content = $icon . $text;
        } else {
            $content = $text . $icon;
        }

        return $content;
    }

    /**
     * Get URL with parameters
     * 
     * @return string
     */
    private function get_url() {
        $url      = $this->attribute['sg_video_url'];
        $type     = $this->attribute['sg_video_type'];
        $autoplay = 'yes' === $this->attribute['sg_video_auto_play'] ? '1' : '0';
        $mute     = 'yes' === $this->attribute['sg_video_mute'] ? '1' : '0';
        $loop     = 'yes' === $this->attribute['sg_video_loop'] ? '1' : '0';
        $controls = 'yes' === $this->attribute['sg_video_player_control'] ? '1' : '0';

        if ( 'youtube' === $type ) {
            $start = esc_attr( $this->attribute['sg_video_start_time'] );
            $end   = esc_attr( $this->attribute['sg_video_end_time'] );

            $url = $url . '?autoplay=' . $autoplay . '&mute=' . $mute . '&loop=' . $loop . '&controls=' . $controls . '&start=' . $start . '&end=' . $end . '&version=3';
        } else {
            $title    = 'yes' === $this->attribute['sg_video_intro_title'] ? '1' : '0';
            $portrait = 'yes' === $this->attribute['sg_video_intro_portrait'] ? '1' : '0';
            $byline   = 'yes' === $this->attribute['sg_video_intro_byline'] ? '1' : '0';

            $url = $url . '?autoplay=' . $autoplay . '&muted=' . $mute . '&loop=' . $loop . '&controls=' . $controls . '&title=' . $title . '&portrait=' . $portrait . '&byline=' . $byline;
        }

        return $url;
    }
}
