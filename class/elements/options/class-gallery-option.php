<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Gallery_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Gallery_Option extends Option_Abstract {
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

        parent::set_options();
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
                    'field'    => 'sg_setting_filter',
                    'operator' => '==',
                    'value'    => 'filter',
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
            'type'    => 'slider',
            'title'   => esc_html__( 'Item to Show', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
            'default' => 6,
            'options' => [
                'min'  => 0,
                'max'  => 50,
                'step' => 1,
            ],
        ];

        $this->options['sg_setting_duration'] = [
            'type'    => 'slider',
            'title'   => esc_html__( 'Animation Duration', 'jeg-elementor-kit' ),
            'segment' => 'segment_setting',
            'default' => 500,
            'options' => [
                'min'  => 100,
                'max'  => 10000,
                'step' => 1,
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
            'type'        => 'slider',
            'title'       => esc_html__( 'Image Height', 'jeg-elementor-kit' ),
            'segment'     => 'segment_setting',
            'default'     => 300,
            'options'     => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive'  => true,
            'selectors'   => '.jeg-elementor-kit.jkit-gallery[data-grid="grid"] .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
            'attribute'   => 'height',
            'render_type' => 'template',
            'dependency'  => [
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

        $this->options['sg_setting_link_media_open_tab'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Open New Tab', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => '==',
                    'value'    => 'media',
                ],
            ],
        ];

        $this->options['sg_setting_link_media_nofollow'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Add Nofollow', 'jeg-elementor-kit' ),
            'segment'    => 'segment_setting',
            'dependency' => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => '==',
                    'value'    => 'media',
                ],
            ],
        ];

        $this->options['sg_setting_link_media_attribute'] = [
            'type'        => 'text',
            'title'       => esc_html__( 'Custom Attributes', 'jeg-elementor-kit' ),
            'segment'     => 'segment_setting',
            'description' => esc_html__( 'Set custom attributes for the link element. Separate attribute keys from values using the | (pipe) character. Separate key-value pairs with a comma.', 'jeg-element-kit' ),
            'dependency'  => [
                [
                    'field'    => 'sg_setting_link_to',
                    'operator' => '==',
                    'value'    => 'media',
                ],
            ],
        ];

        $this->options['sg_setting_icon_lightbox'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Lightbox Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-search-plus',
                'library' => 'fa-solid',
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
                'value'   => 'fas fa-link',
                'library' => 'fa-solid',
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
            'default' => 'yes',
            'segment' => 'segment_gallery',
        ];

        $this->options['sg_gallery_image_size'] = [
            'type'       => 'imagesize',
            'title'      => esc_html__( 'Image Size', 'jeg-elementor-kit' ),
            'segment'    => 'segment_gallery',
            'default'    => 'large',
            'dependency' => [
                [
                    'field'    => 'sg_gallery_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_gallery_list'] = [
            'type'        => 'repeater',
            'title'       => esc_html__( 'Gallery List', 'jeg-elementor-kit' ),
            'segment'     => 'segment_gallery',
            'title_field' => '{{ sg_gallery_list_item_name }}',
            'fields'      => [
                'sg_gallery_list_enable_video'     => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Video Gallery', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_video_link'       => [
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
                'sg_gallery_list_video_to'         => [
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
                'sg_gallery_list_video_icon'       => [
                    'type'       => 'iconpicker',
                    'title'      => esc_html__( 'Video Play Icon', 'jeg-elementor-kit' ),
                    'default'    => [
                        'value'   => 'far fa-play-circle',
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
                'sg_gallery_list_control_name'     => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Control Name', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_item_name'        => [
                    'type'    => 'text',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Item Name', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_enable_price'     => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Price', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_price'            => [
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
                'sg_gallery_list_enable_rating'    => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Rating', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_rating_icon_full' => [
                    'type'       => 'iconpicker',
                    'title'      => esc_html__( 'Star Rating Full', 'jeg-elementor-kit' ),
                    'segment'    => 'sg_gallery_list',
                    'default'    => [
                        'value'   => 'fas fa-star',
                        'library' => 'fa-solid',
                    ],
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_rating',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_rating_icon_half' => [
                    'type'       => 'iconpicker',
                    'title'      => esc_html__( 'Star Rating Half', 'jeg-elementor-kit' ),
                    'segment'    => 'sg_gallery_list',
                    'default'    => [
                        'value'   => 'fas fa-star-half',
                        'library' => 'fa-solid',
                    ],
                    'dependency' => [
                        [
                            'field'    => 'sg_gallery_list_enable_rating',
                            'operator' => '==',
                            'value'    => true,
                        ],
                    ],
                ],
                'sg_gallery_list_rating'           => [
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
                'sg_gallery_list_enable_category'  => [
                    'type'    => 'checkbox',
                    'title'   => esc_html__( 'Enable Category', 'jeg-elementor-kit' ),
                    'segment' => 'sg_gallery_list',
                ],
                'sg_gallery_list_category'         => [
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
                'sg_gallery_list_content'          => [
                    'type'    => 'wysiwyg',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Item Content', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_image'            => [
                    'type'    => 'image',
                    'segment' => 'sg_gallery_list',
                    'title'   => esc_html__( 'Image', 'jeg-elementor-kit' ),
                ],
                'sg_gallery_list_enable_lightbox'  => [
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
                'sg_gallery_list_enable_link'      => [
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
                'sg_gallery_list_link'             => [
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
            'default'     => [
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'sg_gallery_list_image' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ],
            ],
            'dependency'  => [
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
                    'icon'  => 'fas fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items',
            'attribute'  => 'text-align',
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
        ];

        $this->options['st_container_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'padding',
        ];

        $this->options['st_container_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'margin',
        ];

        $this->options['st_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
            'attribute' => 'border-radius',
        ];

        $this->options['st_container_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
        ];

        $this->options['st_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_container',
            'selectors' => '.jeg-elementor-kit.jkit-gallery',
        ];

        $this->options['st_control_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'padding',
        ];

        $this->options['st_control_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'margin',
        ];

        $this->options['st_control_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
        ];

        $this->options['st_control_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_control',
        ];

        $this->options['st_control_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'General', 'jeg-elementor-kit' ),
            'segment' => 'style_control',
        ];

        $this->options['st_control_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'General Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_control',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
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
        ];

        $this->options['st_control_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
            'attribute' => 'border-radius',
        ];

        $this->options['st_control_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
        ];

        $this->options['st_control_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li',
        ];

        $this->options['st_control_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_control',
        ];

        $this->options['st_control_active_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Active', 'jeg-elementor-kit' ),
            'segment' => 'style_control',
        ];

        $this->options['st_control_active_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Active Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_control',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
        ];

        $this->options['st_control_active_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Active Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_control_active_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Active Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
            'attribute' => 'border-radius',
        ];

        $this->options['st_control_active_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Active Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
        ];

        $this->options['st_control_active_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Active Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_control',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .filter-controls ul li.active',
        ];

        $this->options['st_control_active_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_control',
        ];

        $this->options['st_control_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_control',
        ];

        $this->options['st_item_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'padding',
        ];

        $this->options['st_item_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'margin',
        ];

        $this->options['st_item_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
            'attribute' => 'border-radius',
        ];

        $this->options['st_item_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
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
        ];

        $this->options['st_item_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_item',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item',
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
        ];

        $this->options['st_item_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-hover-bg',
            ],
        ];

        $this->options['st_item_hover_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_hover',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'center',
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over' => 'text-align: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_item_title_typography_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Title Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'separator' => 'before',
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
        ];

        $this->options['st_item_title_typography_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-title',
            ],
        ];

        $this->options['st_item_content_typography_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Content Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'separator' => 'before',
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
        ];

        $this->options['st_item_content_typography_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_hover',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-overlay .item-caption-over .item-content',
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
        ];

        $this->options['st_video_play_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_video_play',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .video-wrap a',
        ];

        $this->options['st_icon_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_icon_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_icon_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_icon_normal_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a'                  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_icon_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span'                  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_icon_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span',
            ],
        ];

        $this->options['st_icon_normal_font_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Normal Icon Font Size', 'jeg-elementor-kit' ),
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
        ];

        $this->options['st_icon_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_icon_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover'                  => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_icon_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover'                  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
            'attribute' => 'border-radius',
        ];

        $this->options['st_icon_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .item-caption-over .item-buttons a span:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-button .item-buttons a span:hover',
            ],
        ];

        $this->options['st_icon_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_icon',
        ];

        $this->options['st_icon_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_icon',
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
        ];

        $this->options['st_loadmore_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_loadmore_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
        ];

        $this->options['st_loadmore_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'attribute' => 'border-radius',
        ];

        $this->options['st_loadmore_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
        ];

        $this->options['st_loadmore_normal_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Normal Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
        ];

        $this->options['st_loadmore_normal_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Normal Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more .load-more-icon',
            'attribute'  => 'font-size',
        ];

        $this->options['st_loadmore_normal_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Normal Icon Spacing', 'jeg-elementor-kit' ),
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
        ];

        $this->options['st_loadmore_normal_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
            'attribute' => 'padding',
        ];

        $this->options['st_loadmore_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more',
        ];

        $this->options['st_loadmore_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_loadmore_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Text Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_loadmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
        ];

        $this->options['st_loadmore_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_loadmore_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_loadmore',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .load-more-items .jkit-gallery-load-more:hover',
        ];

        $this->options['st_loadmore_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_loadmore',
        ];

        $this->options['st_loadmore_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_loadmore',
        ];

        $this->options['st_thumbnail_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery.layout-card .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
            'attribute' => 'border-radius',
        ];

        $this->options['st_thumbnail_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'selectors' => '.jeg-elementor-kit.jkit-gallery.layout-card .gallery-items .gallery-item-wrap .grid-item .thumbnail-wrap',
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
        ];

        $this->options['st_item_card_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute' => 'padding',
        ];

        $this->options['st_item_card_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute' => 'border-radius',
        ];

        $this->options['st_item_card_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
        ];

        $this->options['st_item_card_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
        ];

        $this->options['st_item_card_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'options'    => [
                'left'   => [
                    'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-left',
                ],
                'center' => [
                    'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-center',
                ],
                'right'  => [
                    'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
                    'icon'  => 'fas fa-align-right',
                ],
            ],
            'responsive' => true,
            'default'    => 'left',
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card',
            'attribute'  => 'text-align',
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
        ];

        $this->options['st_item_card_title_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-title:hover',
        ];

        $this->options['st_item_card_title_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-title',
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
        ];

        $this->options['st_item_card_content_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Title Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_item_card',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-content:hover',
        ];

        $this->options['st_item_card_content_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_item_card',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap.style-card .item-caption-over .item-content',
        ];

        $this->options['st_price_rating_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head',
            'attribute' => 'padding',
        ];

        $this->options['st_price_rating_price_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Price', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'separator' => 'before',
        ];

        $this->options['st_price_rating_price_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-price',
        ];

        $this->options['st_price_rating_price_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-price',
        ];

        $this->options['st_price_rating_rating_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Rating', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'separator' => 'before',
        ];

        $this->options['st_price_rating_rating_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating',
        ];

        $this->options['st_price_rating_rating_star_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Star Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_price_rating',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating li',
        ];

        $this->options['st_price_rating_rating_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_price_rating',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-wrap .caption-head .item-rating',
        ];

        $this->options['st_category_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_category',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
        ];

        $this->options['st_category_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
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
        ];

        $this->options['st_category_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'margin',
        ];

        $this->options['st_category_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'padding',
        ];

        $this->options['st_category_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .gallery-items .gallery-item-wrap .grid-item .caption-category span',
            'attribute' => 'border-radius',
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
        ];

        $this->options['st_search_control_icon'] = [
            'type'    => 'iconpicker',
            'title'   => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'default' => [
                'value'   => 'fas fa-angle-down',
                'library' => 'fa-solid',
            ],
            'segment' => 'style_search',
        ];

        $this->options['st_search_control_icon_position'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default' => 'after',
            'segment' => 'style_search',
            'options' => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['st_search_control_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'units'      => ['px', 'em'],
            'default'    => 10,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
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
        ];

        $this->options['st_search_control_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
        ];

        $this->options['st_search_control_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'attribute' => 'border-radius',
        ];

        $this->options['st_search_control_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap',
            'attribute' => 'margin',
        ];

        $this->options['st_search_control_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
        ];

        $this->options['st_search_separator_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Separator', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'separator' => 'before',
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
        ];

        $this->options['st_search_separator_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Separator Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap button.search-filter-trigger',
            'attribute'  => 'border-right-color',
        ];

        $this->options['st_search_form_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Form', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'separator' => 'before',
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
        ];

        $this->options['st_search_form_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
            'attribute' => 'border-radius',
        ];

        $this->options['st_search_form_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .jkit-gallery-search-box',
        ];

        $this->options['st_search_dropdown_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Dropdown', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'separator' => 'before',
        ];

        $this->options['st_search_dropdown_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
        ];

        $this->options['st_search_dropdown_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_search',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li:hover',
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
        ];

        $this->options['st_search_dropdown_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
        ];

        $this->options['st_search_dropdown_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls li',
            'attribute' => 'padding',
        ];

        $this->options['st_search_dropdown_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_search',
            'units'     => ['px', '%'],
            'selectors' => '.jeg-elementor-kit.jkit-gallery .search-filters-wrap .filter-wrap ul.search-filter-controls',
            'attribute' => 'border-radius',
        ];

        parent::additional_style();
    }
}
