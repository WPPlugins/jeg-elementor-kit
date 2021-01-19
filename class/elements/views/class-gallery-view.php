<?php

namespace Jeg\Elementor_Kit\Elements\Views;

use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Gallery_View
 * @package Jeg\Elementor_Kit\Elements\Views
 */
class Gallery_View extends Elements_View_Abstract {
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
        wp_enqueue_script( 'isotope' );
        wp_enqueue_script( 'imagesloaded' );
        wp_enqueue_script( 'jkit-element-gallery' );

        $grid_desktop       = ! empty( $attr['sg_setting_column_responsive']['size'] ) ? 'grid-desktop-' . esc_attr( $attr['sg_setting_column_responsive']['size'] ) : '';
        $grid_tablet        = ! empty( $attr['sg_setting_column_responsive_tablet']['size'] ) ? 'grid-tablet-' . esc_attr( $attr['sg_setting_column_responsive_tablet']['size'] ) : '';
        $grid_mobile        = ! empty( $attr['sg_setting_column_responsive_mobile']['size'] ) ? 'grid-mobile-' . esc_attr( $attr['sg_setting_column_responsive_mobile']['size'] ) : '';
        $layout_type        = ! empty( $attr['sg_setting_layout'] ) ? 'layout-' . esc_attr( $attr['sg_setting_layout'] ) : esc_attr( $attr['sg_setting_layout'] );
        $item_loadmore      = ! empty( $attr['sg_loadmore_item_show']['size'] ) && 'yes' === $attr['sg_loadmore_enable'] ? esc_attr( $attr['sg_loadmore_item_show']['size'] ) : '0';
        $item_show          = esc_attr( $attr['sg_setting_item_show']['size'] );
        $grid_type          = esc_attr( $attr['sg_setting_grid'] );
        $animation_duration = esc_attr( $attr['sg_setting_duration']['size'] );
        $no_more_text       = esc_attr( $attr['sg_loadmore_nomore_text'] );
        $item_list          = $this->get_item_list( $attr );
        $current_loaded     = count( $item_list ) > $item_show ? $item_show : count( $item_list );

        $output =
        '<div class="jeg-elementor-kit jkit-gallery ' . $this->unique_id . ' ' . $grid_desktop . ' ' . $grid_tablet . ' ' . $grid_mobile . ' ' . $layout_type . '"
            data-grid="' . $grid_type . '"
            data-id="' . $this->unique_id . '"
            data-per-page="' . $item_show . '"
            data-load-more="' . $item_loadmore . '"
            data-current-loaded="' . $current_loaded . '"
            data-count-items=' . count( $item_list ) . '
            data-animation-duration="' . $animation_duration . '"
            data-no-more="' . $no_more_text . '"
            data-items="' . $this->convert_list( $item_list ) . '">
            ' . $this->render_filter( $attr ) . '
            <div class="gallery-items">' . $this->render_items( $item_list, $item_show ) . '</div>
            <div class="load-more-items">' . $this->render_load_more( $attr ) . '</div>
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
     * @param  $attr
     * @return mixed
     */
    private function render_filter( $attr ) {
        $filter        = null;
        $filter_list   = $attr['sg_filter_list'];
        $filter_type   = esc_attr( $attr['sg_setting_filter'] );
        $all_label     = esc_attr( $attr['sg_filter_all_label'] );
        $filter_enable = esc_attr( $attr['sg_filter_enable'] );
        $placeholder   = esc_attr( $attr['st_search_form_placeholder'] );

        if ( 'yes' === $filter_enable ) {
            $list_filter = '<li class="jkit-gallery-control active" data-filter="*">' . $all_label . '</li>';

            foreach ( $filter_list as $list ) {
                $filter_id   = $this->get_filter_id( $list['sg_filter_list_name'] );
                $list_filter = $list_filter . '<li class="jkit-gallery-control" data-filter=".jkit-gcf-' . $filter_id . '">' . esc_attr( $list['sg_filter_list_name'] ) . '</li>';
            }

            if ( 'search' === $filter_type ) {
                $filter =
                    '<div class="search-filters-wrap">
                        <div class="filter-wrap">
                            <button id="search-filter-trigger" class="search-filter-trigger">
                                <span>' . $all_label . '</span>
                                <i class="fas fa-angle-down"></i>
                            </button>
                            <ul class="search-filter-controls">' . $list_filter . '</ul>
                        </div>
                        <form class="jkit-gallery-search-box" id="jkit-gallery-search-box" autocomplete="off">
                            <input type="text" id="jkit-gallery-search-box-input" name="jkit-frontend-search" placeholder="' . $placeholder . '">
                        </form>
                    </div>';
            } else {
                $filter =
                    '<div class="filter-controls">
                        <ul>' . $list_filter . '</ul>
                    </div>';
            }
        }

        return $filter;
    }

    /**
     * @param  $attr
     * @return mixed
     */
    private function get_item_list( $attr ) {
        $items       = [];
        $image_size  = esc_attr( $attr['sg_gallery_image_size_imagesize_size'] );
        $layout_type = esc_attr( $attr['sg_setting_layout'] );
        $link_to     = esc_attr( $attr['sg_setting_link_to'] );

        if ( 'yes' === $attr['sg_gallery_enable'] ) {
            foreach ( $attr['sg_gallery_list'] as $list ) {
                $item_title        = esc_attr( $list['sg_gallery_list_item_name'] );
                $item_content      = wp_kses_post( $list['sg_gallery_list_content'] );
                $image_attachment  = ! empty( $list['sg_gallery_list_image']['id'] ) ? wp_get_attachment_image_src( $list['sg_gallery_list_image']['id'], $image_size ) : '';
                $image             = ! empty( $image_attachment[0] ) ? '<img src="' . esc_url( $image_attachment[0] ) . '" alt="' . esc_attr( $item_title ) . '">' : '';
                $filter_id         = ! empty( $list['sg_gallery_list_control_name'] ) ? 'jkit-gcf-' . $this->get_filter_id( $list['sg_gallery_list_control_name'] ) : '';
                $media_url         = ! empty( $image_attachment[0] ) ? $image_attachment[0] : '';
                $link              = ! empty( $list['sg_gallery_list_link']['url'] ) && 'yes' === $list['sg_gallery_list_enable_link'] ? esc_url( $list['sg_gallery_list_link']['url'] ) : '';
                $target            = ! empty( $link ) && 'on' === $list['sg_gallery_list_link']['is_external'] ? ' target="_blank" ' : '';
                $nofollow          = ! empty( $link ) && 'on' === $list['sg_gallery_list_link']['nofollow'] ? ' rel="nofollow" ' : '';
                $enable_video      = 'yes' === $list['sg_gallery_list_enable_video'];
                $lightbox_caption  = 'yes' === $attr['sg_setting_popup_caption'] ? 'data-elementor-lightbox-title="' . $item_title . '"' : '';
                $category          = 'yes' === $list['sg_gallery_list_enable_category'] ? '<span>' . esc_attr( $list['sg_gallery_list_category'] ) . '</span>' : '';
                $price_rating      = $this->render_price_rating( $list );
                $thumbnail         = null;
                $custom_attributes = '';

                if ( ! empty( $link ) ) {
                    foreach ( explode( ',', $list['sg_gallery_list_link']['custom_attributes'] ) as $attribute ) {
                        if ( $attribute ) {
                            $value             = explode( '|', $attribute );
                            $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
                        }
                    }
                }

                $list_attr = [
                    'list'              => $list,
                    'layout_type'       => $layout_type,
                    'item_title'        => $item_title,
                    'item_content'      => $item_content,
                    'media_url'         => $media_url,
                    'link'              => $link,
                    'target'            => $target,
                    'nofollow'          => $nofollow,
                    'custom_attributes' => $custom_attributes,
                    'price_rating'      => $price_rating,
                    'category'          => $category,
                ];

                $caption = $this->render_caption( $attr, $list_attr );

                if ( 'card' === $layout_type ) {
                    if ( $enable_video ) {
                        $video_link              = esc_url( $list['sg_gallery_list_video_link']['url'] );
                        $video_target            = ! empty( $video_link ) && 'on' === $list['sg_gallery_list_video_link']['is_external'] ? ' target="_blank" ' : '';
                        $video_nofollow          = ! empty( $video_link ) && 'on' === $list['sg_gallery_list_video_link']['nofollow'] ? ' rel="nofollow" ' : '';
                        $video_link_data         = 'lightbox' === $list['sg_gallery_list_video_to'] ? 'href="' . $media_url . '" data-elementor-open-lightbox="yes" data-elementor-lightbox-video="' . $video_link . '" data-elementor-lightbox-slideshow="' . 'jkit_gallery_lightbox_' . $this->unique_id . '" ' . $lightbox_caption : 'href="' . $video_link . '" ' . $video_target . ' ' . $video_nofollow;
                        $video_custom_attributes = '';

                        foreach ( explode( ',', $list['sg_gallery_list_video_link']['custom_attributes'] ) as $attribute ) {
                            if ( $attribute ) {
                                $value                   = explode( '|', $attribute );
                                $video_custom_attributes = $video_custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
                            }
                        }

                        $thumbnail = $image .
                            '<div class="video-wrap">
                                <a ' . $video_link_data . ' ' . $video_custom_attributes . ' class="gallery-link">
                                    <div class="video-icon-bg">
                                        <i class="' . $list['sg_gallery_list_video_icon']['value'] . '"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="caption-wrap search-hover-bg style-overlay">
                                <div class="caption-head">
                                    ' . $price_rating . '
                                </div>
                                <div class="caption-category">
                                    ' . $category . '
                                </div>
                            </div>';
                    } else {
                        $buttons   = $this->render_button( $attr, $list_attr );
                        $thumbnail = $image .
                            '<div class="caption-wrap search-hover-bg style-overlay">
                                <div class="caption-head">
                                    ' . $price_rating . '
                                </div>
                                <div class="caption-button">
                                    ' . $buttons . '
                                </div>
                                <div class="caption-category">
                                    ' . $category . '
                                </div>
                            </div>';
                    }
                } else {
                    $thumbnail = $image;
                }

                switch ( $link_to ) {
                    case 'media':
                        if ( ! empty( $media_url ) ) {
                            if ( 'overlay' === $layout_type ) {
                                $caption = '<a href="' . $media_url . '" class="gallery-link" data-elementor-open-lightbox="no">' . $caption . '</a>';
                            } else {
                                $thumbnail = '<a href="' . $media_url . '" class="gallery-link" data-elementor-open-lightbox="no">' . $thumbnail . '</a>';
                            }
                        }

                        break;
                    case 'link':
                        if ( ! empty( $link ) ) {
                            if ( 'overlay' === $layout_type ) {
                                $caption = '<a href="' . $link . '" ' . $target . $nofollow . $custom_attributes . ' class="gallery-link" data-elementor-open-lightbox="no">' . $caption . '</a>';
                            } else {
                                $thumbnail = '<a href="' . $link . '" ' . $target . $nofollow . $custom_attributes . ' class="gallery-link" data-elementor-open-lightbox="no">' . $thumbnail . '</a>';
                            }
                        }

                        break;
                    case 'lightbox':
                        if ( ! empty( $media_url ) ) {
                            if ( 'overlay' === $layout_type ) {
                                $caption = '<a href="' . $media_url . '" class="gallery-link" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="' . 'jkit_gallery_lightbox_' . $this->unique_id . '" ' . $lightbox_caption . '>' . $caption . '</a>';
                            } else {
                                $thumbnail = '<a href="' . $media_url . '" class="gallery-link" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="' . 'jkit_gallery_lightbox_' . $this->unique_id . '" ' . $lightbox_caption . '>' . $thumbnail . '</a>';
                            }
                        }

                        break;
                    default:
                        break;
                }

                $items[] = preg_replace( '~[\r\n\s?]+~', ' ',
                    '<div class="gallery-item-wrap ' . $filter_id . '">
                        <div class="grid-item">
                            <div class="thumbnail-wrap">' . $thumbnail . '</div>
                            ' . $caption . '
                        </div>
                    </div>' );
            }
        }

        return $items;
    }

    /**
     * @param $attr
     */
    private function render_items( $list, $count ) {
        $items = '';

        foreach ( $list as $key => $item ) {
            if ( $key >= $count ) {
                break;
            }

            $items = $items . $item;
        }

        return $items;
    }

    /**
     * @param $list
     */
    private function convert_list( $list ) {
        return htmlspecialchars( json_encode( $list ), ENT_QUOTES, 'UTF-8' );
    }

    /**
     * @param $attr
     * @param $param
     */
    private function render_button( $attr, $param ) {
        $buttons          = null;
        $enable_video     = 'yes' === $param['list']['sg_gallery_list_enable_video'];
        $lightbox_caption = 'yes' === $attr['sg_setting_popup_caption'] ? 'data-elementor-lightbox-title="' . $param['item_title'] . '"' : '';

        if ( 'button' === $attr['sg_setting_link_to'] ) {
            $buttons = '<div class="item-buttons">';

            if ( 'yes' === $param['list']['sg_gallery_list_enable_lightbox'] && ! empty( $param['media_url'] ) && ! $enable_video ) {
                $buttons = $buttons . '<a href="' . $param['media_url'] . '" class="gallery-link" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="' . 'jkit_gallery_lightbox_' . $this->unique_id . '" ' . $lightbox_caption . '><span class="item-icon-inner"><i class="fas fa-search-plus" aria-hidden="true"></i></span></a>';
            }

            if ( 'yes' === $param['list']['sg_gallery_list_enable_link'] && ! empty( $param['link'] && ! $enable_video ) ) {
                $buttons = $buttons . '<a href="' . $param['link'] . '" ' . $param['target'] . $param['nofollow'] . $param['custom_attributes'] . ' class="gallery-link" data-elementor-open-lightbox="no"><span class="item-icon-inner"><i class="fas fa-link" aria-hidden="true"></i></span></a>';
            }

            $buttons = $buttons . '</div>';
        }

        return $buttons;
    }

    /**
     * @param  $attr
     * @param  $type
     * @param  $title
     * @param  $content
     * @return mixed
     */
    private function render_caption( $attr, $param ) {
        $caption          = null;
        $html_tag         = ! empty( $attr['sg_setting_html_tag'] ) ? esc_attr( $attr['sg_setting_html_tag'] ) : 'h5';
        $enable_video     = 'yes' === $param['list']['sg_gallery_list_enable_video'];
        $lightbox_caption = 'yes' === $attr['sg_setting_popup_caption'] ? 'data-elementor-lightbox-title="' . $param['item_title'] . '"' : '';

        switch ( $param['layout_type'] ) {
            case 'overlay':
                if ( $enable_video ) {
                    $animation         = ! empty( $attr['sg_setting_hover'] ) ? 'overlay-' . esc_attr( $attr['sg_setting_hover'] ) : '';
                    $link              = esc_url( $param['list']['sg_gallery_list_video_link']['url'] );
                    $target            = ! empty( $link ) && 'on' === $param['list']['sg_gallery_list_video_link']['is_external'] ? ' target="_blank" ' : '';
                    $nofollow          = ! empty( $link ) && 'on' === $param['list']['sg_gallery_list_video_link']['nofollow'] ? ' rel="nofollow" ' : '';
                    $link_data         = 'lightbox' === $param['list']['sg_gallery_list_video_to'] ? 'href="' . $param['media_url'] . '" data-elementor-open-lightbox="yes" data-elementor-lightbox-video="' . $link . '" data-elementor-lightbox-slideshow="' . 'jkit_gallery_lightbox_' . $this->unique_id . '" ' . $lightbox_caption : 'href="' . $link . '" ' . $target . ' ' . $nofollow;
                    $custom_attributes = '';

                    foreach ( explode( ',', $param['list']['sg_gallery_list_video_link']['custom_attributes'] ) as $attribute ) {
                        if ( $attribute ) {
                            $value             = explode( '|', $attribute );
                            $custom_attributes = $custom_attributes . ' ' . $value[0] . '="' . $value[1] . '" ';
                        }
                    }

                    $caption =
                        '<div class="video-wrap">
                            <a ' . $link_data . ' ' . $custom_attributes . ' class="gallery-link">
                                <div class="video-icon-bg">
                                    <i class="' . $param['list']['sg_gallery_list_video_icon']['value'] . '"></i>
                                </div>
                            </a>
                        </div>
                        <div class="caption-wrap style-overlay' . ' ' . $animation . '">
                            <div class="item-hover-bg"></div>
                            <div class="caption-head">
                                ' . $param['price_rating'] . '
                            </div>
                            <div class="caption-category">
                                ' . $param['category'] . '
                            </div>
                        </div>';
                } else {
                    $animation = ! empty( $attr['sg_setting_hover'] ) ? 'overlay-' . esc_attr( $attr['sg_setting_hover'] ) : '';
                    $buttons   = $this->render_button( $attr, $param );
                    $caption   =
                        '<div class="caption-wrap style-overlay' . ' ' . $animation . '">
                            <div class="item-hover-bg"></div>
                            <div class="item-caption-over">
                                <' . $html_tag . ' class="item-title">' . $param['item_title'] . '</' . $html_tag . '>
                                <div class="item-content">' . $param['item_content'] . '</div>
                                ' . $buttons . '
                            </div>
                            <div class="caption-head">
                                ' . $param['price_rating'] . '
                            </div>
                            <div class="caption-category">
                                ' . $param['category'] . '
                            </div>
                        </div>';
                }

                break;
            case 'card':
            default:
                $caption =
                    '<div class="caption-wrap style-card">
                        <div class="item-caption-over">
                            <' . $html_tag . ' class="item-title">' . $param['item_title'] . '</' . $html_tag . '>
                            <div class="item-content">' . $param['item_content'] . '</div>
                        </div>
                    </div>';
                break;
        }

        return $caption;
    }

    /**
     * @param  $list
     * @return mixed
     */
    private function render_price_rating( $list ) {
        $output = '';

        if ( 'yes' === $list['sg_gallery_list_enable_price'] ) {
            $output = $output . '<div class="item-price">' . esc_attr( $list['sg_gallery_list_price'] ) . '</div>';
        }

        if ( 'yes' === $list['sg_gallery_list_enable_rating'] ) {
            $rating        = '';
            $rating_number = floatval( $list['sg_gallery_list_rating']['size'] );
            $rating_round  = floor( $rating_number );

            for ( $i = 0; $i < $rating_round; $i++ ) {
                $rating = $rating . '<li><i class="fa fa-star"></i></li>';
            }

            if (  ( $rating_number - $rating_round ) > 0 ) {
                $rating = $rating . '<li><i class="fa fa-star-half"></i></li>';
            }

            $output = $output . '<div class="item-rating">' . $rating . ' ' . $rating_number . '</div>';
        }

        return $output;
    }

    /**
     * @param $attr
     */
    private function render_load_more( $attr ) {
        $load_more = null;
        $label     = null;

        if ( 'yes' === $attr['sg_loadmore_enable'] ) {
            if ( 'before' === $attr['sg_loadmore_icon_position'] ) {
                $label =
                    '<span class="load-more-icon icon-position-before" aria-hidden="true"><i class="' . esc_attr( $attr['sg_loadmore_button_icon']['value'] ) . '"></i></span>
                    <span class="load-more-text">' . esc_attr( $attr['sg_loadmore_button_text'] ) . '</span>';
            } else {
                $label =
                    '<span class="load-more-text">' . esc_attr( $attr['sg_loadmore_button_text'] ) . '</span>
                    <span class="load-more-icon icon-position-after" aria-hidden="true"><i class="' . esc_attr( $attr['sg_loadmore_button_icon']['value'] ) . '"></i></span>';
            }

            $load_more =
                '<div class="jkit-gallery-loadmore">
                    <a href="#" class="jkit-gallery-load-more">
                        <span class="btn-loader"></span>
                        ' . $label . '
                    </a>
                </div>';
        }

        return $load_more;
    }

    /**
     * @param  $text
     * @return mixed
     */
    private function get_filter_id( $text ) {
        $filter_id = strip_tags( $text );
        $filter_id = preg_replace( '/\p{P}/', '', $filter_id );
        $filter_id = str_replace( [' ', '$', '.', '#', '"', '\''], '-', $filter_id );

        if ( ! mb_check_encoding( $filter_id, 'UTF-8' ) ) {
            $filter_id = htmlentities( $filter_id, ENT_QUOTES | ENT_IGNORE, 'UTF-8' );
        }

        return $filter_id;
    }
}
