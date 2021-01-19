<?php

namespace Jeg\Elementor_Kit\Elements\Options;

use Jeg\Element\Elements\Elements_Option_Abstract;

/**
 * Class Gallery_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Gallery_Option extends Elements_Option_Abstract {
    /**
     * Show color scheme flag for element.
     *
     * @return bool
     */
    public function show_color_scheme() {
        return false;
    }

    /**
     * Compatibility column
     *
     * @return array
     */
    public function compatible_column() {
        return [];
    }

    /**
     * Override function to remove compatible column alert
     */
    public function set_compatible_column_option() {
    }

    /**
     * Element name
     *
     * @return string
     */
    public function get_element_name() {
        return esc_html__( 'JKit - Gallery', 'jeg-elementor-kit' );
    }

    /**
     * Element category
     *
     * @return string
     */
    public function get_category() {
        return esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' );
    }

    /**
     * Element options
     */
    public function set_options() {
        $this->set_style_option();
        $this->set_element_options();

        unset( $this->options['column_width'] );
    }

    /**
     * Option segments
     */
    public function set_segments() {
        $this->segments['segment_setting'] = [
            'name'     => esc_html__( 'Setting', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->segments['segment_filter'] = [
            'name'     => esc_html__( 'Filter', 'jeg-elementor-kit' ),
            'priority' => 12,
        ];

        $this->segments['segment_gallery'] = [
            'name'     => esc_html__( 'Gallery', 'jeg-elementor-kit' ),
            'priority' => 13,
        ];

        $this->segments['segment_loadmore'] = [
            'name'     => esc_html__( 'Load More', 'jeg-elementor-kit' ),
            'priority' => 14,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_container'] = [
            'name'      => esc_html__( 'Container', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_control'] = [
            'name'       => esc_html__( 'Control', 'jeg-elementor-kit' ),
            'priority'   => 12,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_setting_layout!',
                    'operator' => '==',
                    'value'    => 'search',
                ],
            ],
        ];

        $this->segments['style_item'] = [
            'name'      => esc_html__( 'Item', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_item_hover'] = [
            'name'      => esc_html__( 'Item Hover', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_item_card'] = [
            'name'       => esc_html__( 'Item Card', 'jeg-elementor-kit' ),
            'priority'   => 15,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_setting_layout!',
                    'operator' => '==',
                    'value'    => 'overlay',
                ],
            ],
        ];

        $this->segments['style_thumbnail'] = [
            'name'       => esc_html__( 'Thumbnail', 'jeg-elementor-kit' ),
            'priority'   => 16,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_setting_layout!',
                    'operator' => '==',
                    'value'    => 'overlay',
                ],
            ],
        ];

        $this->segments['style_video_play'] = [
            'name'      => esc_html__( 'Video Play Icon', 'jeg-elementor-kit' ),
            'priority'  => 17,
            'kit_style' => true,
        ];

        $this->segments['style_icon'] = [
            'name'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'priority'  => 18,
            'kit_style' => true,
        ];

        $this->segments['style_loadmore'] = [
            'name'      => esc_html__( 'Load More', 'jeg-elementor-kit' ),
            'priority'  => 19,
            'kit_style' => true,
        ];

        $this->segments['style_price_rating'] = [
            'name'      => esc_html__( 'Price & Rating', 'jeg-elementor-kit' ),
            'priority'  => 20,
            'kit_style' => true,
        ];

        $this->segments['style_category'] = [
            'name'      => esc_html__( 'Category', 'jeg-elementor-kit' ),
            'priority'  => 21,
            'kit_style' => true,
        ];

        $this->segments['style_search'] = [
            'name'       => esc_html__( 'Search', 'jeg-elementor-kit' ),
            'priority'   => 22,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_setting_filter',
                    'operator' => '==',
                    'value'    => 'search',
                ],
            ],
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_setting_item_show'] = [
            'type'     => 'slider',
            'title'    => esc_html__( 'Item to Show', 'jeg-elementor-kit' ),
            'segment'  => 'segment_setting',
            'default'  => 6,
            'options'  => [
                'min'  => 0,
                'max'  => 50,
                'step' => 1,
            ],
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_item_show',
            ],
        ];

        $this->options['sg_setting_duration'] = [
            'type'     => 'slider',
            'title'    => esc_html__( 'Animation Duration', 'jeg-elementor-kit' ),
            'segment'  => 'segment_setting',
            'default'  => 500,
            'options'  => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
            ],
            'position' => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_duration',
            ],
        ];

        $this->options['sg_setting_column'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Column', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 3,
            'options'    => [
                'min'  => 1,
                'max'  => 6,
                'step' => 1,
            ],
            'responsive' => true,
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_column',
            ],
        ];

        $this->options['sg_setting_grid'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Grid', 'jeg-elementor-kit' ),
            'default' => 'grid',
            'segment' => 'segment_setting',
            'options' => [
                'grid'    => esc_html__( 'Grid', 'jeg-elementor-kit' ),
                'masonry' => esc_html__( 'Masonry', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_image_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Image Height', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'default'    => 300,
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery[data-layout="grid"] .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
            'attribute'  => 'height',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_image_height',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_setting_grid',
                    'operator' => '==',
                    'value'    => 'grid',
                ],
            ],
        ];

        $this->options['sg_setting_layout'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Layout', 'jeg-elementor-kit' ),
            'default' => 'overlay',
            'segment' => 'segment_setting',
            'options' => [
                'overlay' => esc_html__( 'Overlay', 'jeg-elementor-kit' ),
                'card'    => esc_html__( 'Card', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_filter'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Filter', 'jeg-elementor-kit' ),
            'default' => 'filter',
            'segment' => 'segment_setting',
            'options' => [
                'filter' => esc_html__( 'Filter', 'jeg-elementor-kit' ),
                'search' => esc_html__( 'Search & Filter', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_hover'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Hover Style', 'jeg-elementor-kit' ),
            'default'    => 'overlay',
            'segment'    => 'segment_setting',
            'options'    => [
                'none'  => esc_html__( 'None', 'jeg-elementor-kit' ),
                'slide' => esc_html__( 'Slide In Up', 'jeg-elementor-kit' ),
                'fade'  => esc_html__( 'Fade In', 'jeg-elementor-kit' ),
                'zoom'  => esc_html__( 'Zoom In', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_setting_layout',
                    'operator' => '==',
                    'value'    => 'overlay',
                ],
            ],
        ];

        $this->options['sg_setting_hover_transition'] = [
            'type'      => 'slider',
            'title'     => esc_html__( 'Hover Transition', 'jeg-elementor-kit' ),
            'segment'   => 'segment_setting',
            'default'   => 500,
            'options'   => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
            ],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap'                                                              => 'transition: {{SIZE}}ms',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay.overlay-slide .item-caption-over .item-title'   => 'transition: {{SIZE}}ms',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay.overlay-slide .item-caption-over .item-content' => 'transition: {{SIZE}}ms',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay.overlay-zoom .item-caption-over'                => 'transition: {{SIZE}}ms',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_setting_hover_transition',
            ],
        ];

        $this->options['sg_setting_link_to'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Link To', 'jeg-elementor-kit' ),
            'default' => 'button',
            'segment' => 'segment_setting',
            'options' => [
                'none'     => esc_html__( 'None', 'jeg-elementor-kit' ),
                'link'     => esc_html__( 'Link', 'jeg-elementor-kit' ),
                'media'    => esc_html__( 'Media', 'jeg-elementor-kit' ),
                'lightbox' => esc_html__( 'Lightbox', 'jeg-elementor-kit' ),
                'button'   => esc_html__( 'Button', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_setting_icon_lightbox'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Lightbox Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fa fa-search-plus',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => '==',
                    'value'    => 'button',
                ],
            ],
        ];

        $this->options['sg_setting_icon_link'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Link Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fa fa-link',
                'library' => 'fa-regular',
            ],
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => '==',
                    'value'    => 'button',
                ],
            ],
        ];

        $this->options['sg_setting_popup_caption'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Pop Up Caption', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => 'in',
                    'value'    => ['button', 'lightbox'],
                ],
            ],
        ];

        $this->options['sg_setting_html_tag'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Title HTML Tag', 'jeg-elementor-kit' ),
            'default' => 'h5',
            'segment' => 'segment_setting',
            'options' => [
                'h1'   => 'H1',
                'h2'   => 'H2',
                'h3'   => 'H3',
                'h4'   => 'H4',
                'h5'   => 'H5',
                'h6'   => 'H6',
                'div'  => 'div',
                'span' => 'span',
                'p'    => 'p',
            ],
        ];

        $this->options['sg_filter_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Filter', 'jeg-elementor-kit' ),
            'segment' => 'segment_filter',
        ];

        $this->options['sg_filter_all_label'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'All Label', 'jeg-elementor-kit' ),
            'default'    => esc_html__( 'All', 'jeg-elementor-kit' ),
            'segment'    => 'segment_filter',
            'dependency' => [
                [
                    'field'    => 'sg_filter_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_filter_list'] = [
            'type'       => 'repeater',
            'title'      => esc_html__( 'Filter List', 'jeg-elementor-kit' ),
            'segment'    => 'segment_filter',
            'fields'     => [
                'sg_filter_list_name' => [
                    'type'    => 'text',
                    'segment' => 'sg_filter_list',
                    'title'   => esc_html__( 'Filter Name', 'jeg-elementor-kit' ),
                ],
            ],
            'default'    => [
                [
                    'sg_filter_list_name' => esc_html__( 'Gallery Item', 'jeg-elementor-kit' ),
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_filter_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_gallery_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Photo Gallery', 'jeg-elementor-kit' ),
            'segment' => 'segment_gallery',
        ];

        $this->options['sg_gallery_image_size'] = [
            'type'       => 'imagesize',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'    => 'segment_gallery',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_gallery_image_size',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_gallery_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_gallery_list'] = [
            'type'       => 'repeater',
            'title'      => esc_html__( 'Gallery List', 'jeg-elementor-kit' ),
            'segment'    => 'segment_gallery',
            'fields'     => [
                'sg_gallery_list_enable_video'    => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Video Gallery', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_video_link'      => [
                    'type'       => 'link',
                    'segment'    => 'sg_gallery_list',
                    'title'      => esc_html__( 'Video Link', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_video',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_video_to'        => [
                    'type'       => 'select',
                    'title'      => esc_html__( 'Video Play Link to', 'jeg-elementor-kit' ),
                    'default'    => 'lightbox',
                    'segment'    => 'sg_gallery_list',
                    'options'    => [
                        'link'     => esc_html__( 'Link', 'jeg-elementor-kit' ),
                        'lightbox' => esc_html__( 'Lightbox', 'jeg-elementor-kit' ),
                    ],
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_video',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_video_icon'      => [
                    'type'       => 'iconpicker',
                    'title'      => esc_html__( 'Video Play Icon', 'jeg-elementor-kit' ),
                    'default'    => [
                        'value'   => 'fa fa-play-circle-o',
                        'library' => 'fa-regular',
                    ],
                    'segment'    => 'sg_gallery_list',
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_video',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_control_name'    => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Control Name', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_item_name'       => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Item Name', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_enable_price'    => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Price', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_price'           => [
                    'type'       => 'text',
                    'segment'    => 'sg_gallery_list',
                    'title'      => esc_html__( 'Price', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_price',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_enable_rating'   => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Rating', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_rating'          => [
                    'type'       => 'slider',
                    'title'      => esc_html__( 'Rating', 'jeg-elementor-kit' ),
                    'default'    => 5,
                    'segment'    => 'sg_gallery_list',
                    'options'    => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.5,
                    ],
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_rating',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_enable_category' => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Category', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_category'        => [
                    'type'       => 'text',
                    'segment'    => 'sg_gallery_list',
                    'title'      => esc_html__( 'Category', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_category',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_content'         => [
                    'type'    => 'wysiwyg',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Item Content', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_image'           => [
                    'type'    => 'image',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Image', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_enable_lightbox' => [
                    'type'       => 'checkbox',
                    'title'      => esc_html__( 'Enable Lightbox', 'jeg-elementor-kit' ),
                    'default'    => 'yes',
                    'segment'    => 'sg_gallery_list',
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_video!',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_enable_link'     => [
                    'type'       => 'checkbox',
                    'title'      => esc_html__( 'Link Button', 'jeg-elementor-kit' ),
                    'default'    => 'yes',
                    'segment'    => 'sg_gallery_list',
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_video!',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_link'            => [
                    'type'       => 'link',
                    'segment'    => 'sg_gallery_list',
                    'title'      => esc_html__( 'Link Button', 'jeg-elementor-kit' ),
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_link',
                            'operator' => '==',
                            'value'    => true,
                        ],
                        [
                            'field'    => 'sg_gallery_list_enable_video!',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_gallery_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Load More', 'jeg-elementor-kit' ),
            'segment' => 'segment_loadmore',
        ];

        $this->options['sg_loadmore_item_show'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Items per Page', 'jeg-elementor-kit' ),
            'segment'    => 'segment_loadmore',
            'default'    => 6,
            'options'    => [
                'min'  => 0,
                'max'  => 50,
                'step' => 1,
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_loadmore_item_show',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_button_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Button Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_loadmore',
            'default'    => esc_html__( 'Load More', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_nomore_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'No More Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_loadmore',
            'default'    => esc_html__( 'No More Item', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_button_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Button Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_loadmore',
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_loadmore',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_loadmore_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'segment_loadmore',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items',
            'attribute'  => 'text-align',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'sg_loadmore_alignment',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_loadmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_background',
            ],
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_padding',
            ],
        ];

        $this->options['st_container_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_margin',
            ],
        ];

        $this->options['st_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_border_radius',
            ],
        ];

        $this->options['st_container_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_border',
            ],
        ];

        $this->options['st_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_container_boxshadow',
            ],
        ];

        $this->options['st_control_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_padding',
            ],
        ];

        $this->options['st_control_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_margin',
            ],
        ];

        $this->options['st_control_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_typography',
            ],
        ];

        $this->options['st_control_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Control', 'jeg-elementor-kit' ),
            'segment' => 'style_control',
        ];

        $this->options['st_control_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_control',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_normal_color',
            ],
        ];

        $this->options['st_control_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_normal_background',
            ],
        ];

        $this->options['st_control_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_normal_border_radius',
            ],
        ];

        $this->options['st_control_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_normal_border',
            ],
        ];

        $this->options['st_control_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_normal_boxshadow',
            ],
        ];

        $this->options['st_control_active_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Active Control', 'jeg-elementor-kit' ),
            'segment' => 'style_control',
        ];

        $this->options['st_control_active_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_control',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_active_color',
            ],
        ];

        $this->options['st_control_active_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_active_background',
            ],
        ];

        $this->options['st_control_active_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_active_border_radius',
            ],
        ];

        $this->options['st_control_active_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_active_border',
            ],
        ];

        $this->options['st_control_active_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_control_active_boxshadow',
            ],
        ];

        $this->options['st_item_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_padding',
            ],
        ];

        $this->options['st_item_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_margin',
            ],
        ];

        $this->options['st_item_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_border_radius',
            ],
        ];

        $this->options['st_item_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_border',
            ],
        ];

        $this->options['st_item_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_background',
            ],
        ];

        $this->options['st_item_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_boxshadow',
            ],
        ];

        $this->options['st_item_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-hover-bg, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap:hover .grid-item .caption-wrap.style-overlay',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_hover_background',
            ],
        ];

        $this->options['st_item_hover_opacity'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Opacity', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'options'    => [
                'min'  => 0,
                'max'  => 1,
                'step' => 0.1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap:hover .grid-item .caption-wrap.style-overlay' => 'opacity: {{SIZE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-hover-bg'      => 'opacity: {{SIZE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_hover_opacity',
            ],
        ];

        $this->options['st_item_hover_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_hover_padding',
            ],
        ];

        $this->options['st_item_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-hover-bg',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_hover_border',
            ],
        ];

        $this->options['st_item_hover_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over' => 'text-align: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_hover_alignment',
            ],
        ];

        $this->options['st_item_title_typography_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment' => 'style_item_hover',
        ];

        $this->options['st_item_title_typography_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-title' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_title_typography_color',
            ],
        ];

        $this->options['st_item_title_typography_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-title:hover' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_title_typography_hover_color',
            ],
        ];

        $this->options['st_item_title_typography_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-title',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_title_typography_typography',
            ],
        ];

        $this->options['st_item_content_typography_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Content Typography', 'jeg-elementor-kit' ),
            'segment' => 'style_item_hover',
        ];

        $this->options['st_item_content_typography_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-content' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_content_typography_color',
            ],
        ];

        $this->options['st_item_content_typography_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-content:hover' => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_content_typography_hover_color',
            ],
        ];

        $this->options['st_item_content_typography_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-content',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_content_typography_typography',
            ],
        ];

        $this->options['st_video_play_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_video_play',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'units'      => ['px', 'em'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .video-wrap a',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_video_play_icon_size',
            ],
        ];

        $this->options['st_video_play_icon_size_hover'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size Hover', 'jeg-elementor-kit' ),
            'segment'    => 'style_video_play',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'units'      => ['px', 'em'],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap:hover .grid-item .video-wrap a',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_video_play_icon_size_hover',
            ],
        ];

        $this->options['st_video_play_icon_transition'] = [
            'type'      => 'slider',
            'title'     => esc_html__( 'Icon Transition', 'jeg-elementor-kit' ),
            'segment'   => 'style_video_play',
            'default'   => 500,
            'options'   => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
            ],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap:hover .grid-item .video-wrap a' => 'transition: {{SIZE}}ms',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_video_play_icon_transition',
            ],
        ];

        $this->options['st_video_play_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_video_play',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .video-wrap a',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_video_play_icon_color',
            ],
        ];

        $this->options['st_icon_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_background',
            ],
        ];

        $this->options['st_icon_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_color',
            ],
        ];

        $this->options['st_icon_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_padding',
            ],
        ];

        $this->options['st_icon_normal_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a'                  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_margin',
            ],
        ];

        $this->options['st_icon_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_border_radius',
            ],
        ];

        $this->options['st_icon_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_border',
            ],
        ];

        $this->options['st_icon_normal_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'units'      => ['px', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .item-buttons a span',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_normal_font_size',
            ],
        ];

        $this->options['st_icon_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Icon', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_background',
            ],
        ];

        $this->options['st_icon_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover'                  => 'color: {{VALUE}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_color',
            ],
        ];

        $this->options['st_icon_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover'                  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border_radius',
            ],
        ];

        $this->options['st_icon_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_icon_hover_border',
            ],
        ];

        $this->options['st_loadmore_margin_top'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Top', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items',
            'attribute'  => 'margin-top',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_margin_top',
            ],
        ];

        $this->options['st_loadmore_normal_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Normal Load More', 'jeg-elementor-kit' ),
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_background',
            ],
        ];

        $this->options['st_loadmore_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_color',
            ],
        ];

        $this->options['st_loadmore_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_border_radius',
            ],
        ];

        $this->options['st_loadmore_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_border',
            ],
        ];

        $this->options['st_loadmore_normal_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_typography',
            ],
        ];

        $this->options['st_loadmore_normal_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more .load-more-icon',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_icon_size',
            ],
        ];

        $this->options['st_loadmore_normal_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'units'      => ['px', 'em'],
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more .load-more-icon.icon-position-before' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more .load-more-icon.icon-position-after'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_icon_spacing',
            ],
        ];

        $this->options['st_loadmore_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_padding',
            ],
        ];

        $this->options['st_loadmore_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_normal_boxshadow',
            ],
        ];

        $this->options['st_loadmore_hover_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Hover Load More', 'jeg-elementor-kit' ),
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_hover_background',
            ],
        ];

        $this->options['st_loadmore_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_hover_color',
            ],
        ];

        $this->options['st_loadmore_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_hover_border_radius',
            ],
        ];

        $this->options['st_loadmore_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_loadmore_hover_border',
            ],
        ];

        $this->options['st_thumbnail_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery.layout-card .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_thumbnail_border_radius',
            ],
        ];

        $this->options['st_thumbnail_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'selectors' => '.jeg-elementor-kit.jkit-gallery.layout-card .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_thumbnail_border',
            ],
        ];

        $this->options['st_item_card_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_background',
            ],
        ];

        $this->options['st_item_card_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_padding',
            ],
        ];

        $this->options['st_item_card_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_border_radius',
            ],
        ];

        $this->options['st_item_card_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_border',
            ],
        ];

        $this->options['st_item_card_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_boxshadow',
            ],
        ];

        $this->options['st_item_card_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fa fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'left',
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute'  => 'text-align',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_alignment',
            ],
        ];

        $this->options['st_item_card_title_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment' => 'style_item_card',
        ];

        $this->options['st_item_card_title_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-title',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_title_color',
            ],
        ];

        $this->options['st_item_card_title_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-title:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_title_hover_color',
            ],
        ];

        $this->options['st_item_card_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-title',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_title_typography',
            ],
        ];

        $this->options['st_item_card_content_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Content Typography', 'jeg-elementor-kit' ),
            'segment' => 'style_item_card',
        ];

        $this->options['st_item_card_content_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Content Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-content',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_content_color',
            ],
        ];

        $this->options['st_item_card_content_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-content:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_content_hover_color',
            ],
        ];

        $this->options['st_item_card_content_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-content',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_item_card_content_typography',
            ],
        ];

        $this->options['st_price_rating_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_padding',
            ],
        ];

        $this->options['st_price_rating_price_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Price', 'jeg-elementor-kit' ),
            'segment' => 'style_price_rating',
        ];

        $this->options['st_price_rating_price_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-price',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_price_color',
            ],
        ];

        $this->options['st_price_rating_price_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-price',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_price_typography',
            ],
        ];

        $this->options['st_price_rating_rating_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Rating', 'jeg-elementor-kit' ),
            'segment' => 'style_price_rating',
        ];

        $this->options['st_price_rating_rating_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_rating_color',
            ],
        ];

        $this->options['st_price_rating_rating_star_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Star Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating li',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_rating_star_color',
            ],
        ];

        $this->options['st_price_rating_rating_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_price_rating_rating_typography',
            ],
        ];

        $this->options['st_category_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_category',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_color',
            ],
        ];

        $this->options['st_category_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_typography',
            ],
        ];

        $this->options['st_category_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_background',
            ],
        ];

        $this->options['st_category_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_margin',
            ],
        ];

        $this->options['st_category_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_padding',
            ],
        ];

        $this->options['st_category_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_category_border_radius',
            ],
        ];

        $this->options['st_search_control_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Controls', 'jeg-elementor-kit' ),
            'segment' => 'style_search',
        ];

        $this->options['st_search_control_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger span',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_typography',
            ],
        ];

        $this->options['st_search_control_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'units'      => ['px', 'em'],
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger i',
            'attribute'  => 'margin-left',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_icon_spacing',
            ],
        ];

        $this->options['st_search_control_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'units'      => ['px', 'em'],
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger i',
            'attribute'  => 'font-size',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_icon_size',
            ],
        ];

        $this->options['st_search_control_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'units'      => ['px', '%'],
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap',
            'attribute'  => 'flex-basis',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_width',
            ],
        ];

        $this->options['st_search_control_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_color',
            ],
        ];

        $this->options['st_search_control_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_border_radius',
            ],
        ];

        $this->options['st_search_control_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap',
            'attribute' => 'margin',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_margin',
            ],
        ];

        $this->options['st_search_control_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_control_boxshadow',
            ],
        ];

        $this->options['st_search_separator_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Separator', 'jeg-elementor-kit' ),
            'segment' => 'style_search',
        ];

        $this->options['st_search_separator_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Separator Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'attribute'  => 'border-right-width',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_separator_size',
            ],
        ];

        $this->options['st_search_separator_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Separator Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'attribute'  => 'border-right-color',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_separator_color',
            ],
        ];

        $this->options['st_search_form_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Form', 'jeg-elementor-kit' ),
            'segment' => 'style_search',
        ];

        $this->options['st_search_form_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_form_background',
            ],
        ];

        $this->options['st_search_form_placeholder'] = [
            'type'    => 'text',
            'title'   => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'default' => esc_html__( 'Search Gallery Item...', 'jeg-elementor-kit' ),
            'segment' => 'style_search',
        ];

        $this->options['st_search_form_placeholder_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box input::placeholder',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_form_placeholder_color',
            ],
        ];

        $this->options['st_search_form_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'units'      => ['px', '%'],
            'options'    => [
                'min'  => 0,
                'max'  => 500,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
            'attribute'  => 'flex-basis',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_form_width',
            ],
        ];

        $this->options['st_search_form_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_form_border_radius',
            ],
        ];

        $this->options['st_search_form_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_form_boxshadow',
            ],
        ];

        $this->options['st_search_dropdown_heading'] = [
            'type'    => 'heading',
            'title'   => esc_html__( 'Dropdown', 'jeg-elementor-kit' ),
            'segment' => 'style_search',
        ];

        $this->options['st_search_dropdown_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_color',
            ],
        ];

        $this->options['st_search_dropdown_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li:hover',
            'position'   => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_hover_color',
            ],
        ];

        $this->options['st_search_dropdown_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls',
            'options'   => [
                'classic',
                'gradient',
            ],
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_background',
            ],
        ];

        $this->options['st_search_dropdown_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_border',
            ],
        ];

        $this->options['st_search_dropdown_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
            'attribute' => 'padding',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_padding',
            ],
        ];

        $this->options['st_search_dropdown_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls',
            'attribute' => 'border-radius',
            'position'  => [
                'type' => 'control',
                'at'   => 'after',
                'of'   => 'st_search_dropdown_border_radius',
            ],
        ];
    }
}
