<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Post_Block_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Post_Block_Option extends Option_Abstract {
    /**
     * Default number of post
     *
     * @var int
     */
    protected $number_post = 3;

    /**
     * Default number of post ajax
     *
     * @var int
     */
    protected $number_post_ajax = 3;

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
        return esc_html__( 'JKit - Post Block', 'jeg-elementor-kit' );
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
        $this->set_content_filter_option( $this->number_post );
        $this->pagination_option( $this->number_post_ajax );
        $this->set_style_option();
        $this->set_element_options();

        parent::set_options();
    }

    /**
     * Option segments
     */
    public function set_segments() {
        $this->set_content_filter_segment();

        $this->segments['segment_content'] = [
            'name'     => esc_html__( 'Content Setting', 'jeg-elementor-kit' ),
            'priority' => 20,
        ];

        $this->segments['segment_pagination'] = [
            'name'     => esc_html__( 'Pagination', 'jeg-elementor-kit' ),
            'priority' => 21,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_wrapper'] = [
            'name'      => esc_html__( 'Container', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_post_item'] = [
            'name'      => esc_html__( 'Post Item', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_thumbnail'] = [
            'name'      => esc_html__( 'Thumbnail', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_thumbnail_container'] = [
            'name'      => esc_html__( 'Thumbnail Container', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_content'] = [
            'name'      => esc_html__( 'Content Container', 'jeg-elementor-kit' ),
            'priority'  => 15,
            'kit_style' => true,
        ];

        $this->segments['style_category'] = [
            'name'       => esc_html__( 'Category', 'jeg-elementor-kit' ),
            'priority'   => 16,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_category_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_title'] = [
            'name'      => esc_html__( 'Title', 'jeg-elementor-kit' ),
            'priority'  => 17,
            'kit_style' => true,
        ];

        $this->segments['style_excerpt'] = [
            'name'       => esc_html__( 'Excerpt', 'jeg-elementor-kit' ),
            'priority'   => 18,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_excerpt_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_readmore'] = [
            'name'       => esc_html__( 'Read More', 'jeg-elementor-kit' ),
            'priority'   => 19,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_readmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_comment'] = [
            'name'       => esc_html__( 'Comment', 'jeg-elementor-kit' ),
            'priority'   => 20,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_comment_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_meta'] = [
            'name'       => esc_html__( 'Post Meta', 'jeg-elementor-kit' ),
            'priority'   => 21,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->segments['style_pagination'] = [
            'name'       => esc_html__( 'Pagination', 'jeg-elementor-kit' ),
            'priority'   => 21,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->segments['style_meta_bottom'] = [
            'name'       => esc_html__( 'Meta Bottom', 'jeg-elementor-kit' ),
            'priority'   => 22,
            'kit_style'  => true,
            'dependency' => [
                [
                    'field'    => 'sg_content_readmore_enable!',
                    'operator' => '==',
                    'value'    => false,
                ],
                [
                    'field'    => 'sg_content_comment_enable!',
                    'operator' => '==',
                    'value'    => false,
                ],
            ],
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $this->options['sg_content_postblock_type'] = [
            'type'    => 'radio',
            'title'   => esc_html__( 'Block Type', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
            'default' => 'type-1',
            'options' => [
                'type-1' => [
                    'title' => esc_html__( 'Type 1', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-postblock-type-1',
                ],
                'type-2' => [
                    'title' => esc_html__( 'Type 2', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-postblock-type-2',
                ],
                'type-3' => [
                    'title' => esc_html__( 'Type 3', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-postblock-type-3',
                ],
                'type-4' => [
                    'title' => esc_html__( 'Type 4', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-postblock-type-4',
                ],
                'type-5' => [
                    'title' => esc_html__( 'Type 5', 'jeg-elementor-kit' ),
                    'icon'  => 'jkit-postblock-type-5',
                ],
            ],
        ];

        $this->options['sg_content_breakpoint'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Responsive Breakpoint', 'jeg-elementor-kit' ),
            'default'    => 'tablet',
            'segment'    => 'segment_content',
            'options'    => [
                'tablet'        => esc_html__( 'Tablet', 'jeg-elementor-kit' ),
                'mobile'        => esc_html__( 'Mobile', 'jeg-elementor-kit' ),
                'no-responsive' => esc_html__( 'No Responsive', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type',
                    'operator' => 'in',
                    'value'    => ['type-1', 'type-4'],
                ],
            ],
        ];

        $this->options['sg_content_image_size'] = [
            'type'    => 'imagesize',
            'title'   => esc_html__( 'Image Thumbnail Size', 'jeg-elementor-kit' ),
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_column'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Column', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => 1,
            'options'    => [
                'min'  => 1,
                'max'  => 3,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-posts' => 'grid-template-columns: repeat({{SIZE}}, minmax(0, 1fr));',
                ],
            ],
        ];

        $this->options['sg_content_title_html_tag'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Title HTML Tag', 'jeg-elementor-kit' ),
            'default' => 'h3',
            'segment' => 'segment_content',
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

        $this->options['sg_content_category_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Category', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_category_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Category', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_excerpt_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Excerpt', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_excerpt_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Excerpt', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_excerpt_length'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Excerpt Length', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => 20,
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_excerpt_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_excerpt_more'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Excerpt More', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => '...',
            'dependency' => [
                [
                    'field'    => 'sg_content_excerpt_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_readmore_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Read More', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_readmore_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Read More Button', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_readmore_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Read More Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-arrow-right',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_readmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_readmore_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'after',
            'segment'    => 'segment_content',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_readmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_readmore_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Read More Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => esc_html__( 'Read More', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_content_readmore_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_comment_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Comment Icon', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_comment_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Comment Icon', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_comment_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Comment Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-comment',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_comment_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_comment_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_content',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_comment_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Post Meta', 'jeg-elementor-kit' ),
            'segment'   => 'segment_content',
            'separator' => 'before',
        ];

        $this->options['sg_content_meta_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Enable Post Meta', 'jeg-elementor-kit' ),
            'default' => 'yes',
            'segment' => 'segment_content',
        ];

        $this->options['sg_content_meta_author_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Enable Post Meta Author', 'jeg-elementor-kit' ),
            'default'    => 'yes',
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_author_by_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Meta Author "by" Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_content',
            'default'    => esc_html__( 'by', 'jeg-elementor-kit' ),
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_author_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_author_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Meta Author Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-user',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_author_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_author_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_content',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_author_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_date_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Enable Post Meta Date', 'jeg-elementor-kit' ),
            'default'    => 'yes',
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_date_type'] = [
            'type'        => 'select',
            'title'       => esc_html__( 'Post Date Type', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Choose which post date type that you want to use.', 'jeg-elementor-kit' ),
            'default'     => 'published',
            'segment'     => 'segment_content',
            'options'     => [
                'published' => esc_html__( 'Published Date', 'jeg-elementor-kit' ),
                'modified'  => esc_html__( 'Modified Date', 'jeg-elementor-kit' ),
                'both'      => esc_html__( 'Show Both', 'jeg-elementor-kit' ),
            ],
            'dependency'  => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_date_format'] = [
            'type'        => 'select',
            'title'       => esc_html__( 'Post Date Format', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Choose which date format you want to use for single post.', 'jeg-elementor-kit' ),
            'default'     => 'default',
            'segment'     => 'segment_content',
            'options'     => [
                'ago'     => esc_attr__( 'Relative Date/Time Format (ago)', 'jeg-elementor-kit' ),
                'default' => esc_attr__( 'WordPress Default Format', 'jeg-elementor-kit' ),
                'custom'  => esc_attr__( 'Custom Format', 'jeg-elementor-kit' ),
            ],
            'dependency'  => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_date_format_custom'] = [
            'type'        => 'text',
            'title'       => esc_html__( 'Post Date Custom Format', 'jeg-elementor-kit' ),
            'description' =>
            wp_kses(
                sprintf(
                    __( 'Insert custom date format for single post meta. For more detail about this format, please refer to <a href="%s" target="_blank">Developer Codex</a>.', 'jeg-elementor-kit' ),
                    'https://wordpress.org/support/article/formatting-date-and-time/'
                ),
                wp_kses_allowed_html()
            ),
            'default'     => get_option( 'date_format' ),
            'segment'     => 'segment_content',
            'dependency'  => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_format',
                    'operator' => '==',
                    'value'    => 'custom',
                ],
            ],
        ];

        $this->options['sg_content_meta_date_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Meta Date Icon', 'jeg-elementor-kit' ),
            'default'    => [
                'value'   => 'fas fa-clock',
                'library' => 'fa-solid',
            ],
            'segment'    => 'segment_content',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_content_meta_date_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_content',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_content_meta_date_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];
    }

    /**
     * Pagination option
     *
     * @param $number
     */
    public function pagination_option( $number ) {
        $this->options['pagination_mode'] = [
            'type'        => 'select',
            'title'       => esc_html__( 'Pagination Mode', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Choose pagination that you want to use for this block.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'default'     => 'disable',
            'options'     => [
                'disable'    => esc_html__( 'No Pagination', 'jeg-elementor-kit' ),
                'loadmore'   => esc_html__( 'Load More', 'jeg-elementor-kit' ),
                'scrollload' => esc_html__( 'Auto Load on Scroll', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['pagination_loadmore_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Load More Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'default'    => 'Load More',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_loading_text'] = [
            'type'       => 'text',
            'title'      => esc_html__( 'Loading Text', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'default'    => 'Loading...',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_number_post'] = [
            'type'        => 'slider',
            'title'       => esc_html__( 'Pagination Post', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Number of posts loaded for ajax pagination.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'options'     => [
                'min'  => 1,
                'max'  => 30,
                'step' => 1,
            ],
            'default'     => $number,
            'dependency'  => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => 'in',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_scroll_limit'] = [
            'type'        => 'number',
            'title'       => esc_html__( 'Auto Load Limit', 'jeg-elementor-kit' ),
            'description' => esc_html__( 'Limit of auto load when scrolling, set to zero to always load until end of content.', 'jeg-elementor-kit' ),
            'segment'     => 'segment_pagination',
            'options'     => [
                'min'  => 0,
                'max'  => 9999,
                'step' => 1,
            ],
            'default'     => 0,
            'dependency'  => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['scrollload'],
                ],
            ],
        ];

        $this->options['pagination_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Button Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_pagination',
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];

        $this->options['pagination_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_pagination',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'pagination_mode',
                    'operator' => '==',
                    'value'    => ['loadmore', 'scrollload'],
                ],
            ],
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_wrapper_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_wrapper_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
            'attribute' => 'padding',
        ];

        $this->options['st_wrapper_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
            'attribute' => 'margin',
        ];

        $this->options['st_wrapper_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
            'attribute' => 'border-radius',
        ];

        $this->options['st_wrapper_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
        ];

        $this->options['st_wrapper_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_wrapper',
            'selectors' => '.jeg-elementor-kit.jkit-postblock',
        ];

        $this->options['st_post_item_gap'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Column Gap', 'jeg-elementor-kit' ),
            'segment'    => 'style_post_item',
            'default'    => 40,
            'options'    => [
                'min'  => 0,
                'max'  => 200,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-posts',
            'attribute'  => 'grid-column-gap',
        ];

        $this->options['st_post_item_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_post_item_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
            'attribute' => 'padding',
        ];

        $this->options['st_post_item_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
            'attribute' => 'margin',
        ];

        $this->options['st_post_item_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
            'attribute' => 'border-radius',
        ];

        $this->options['st_post_item_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
        ];

        $this->options['st_post_item_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_post_item',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post',
        ];

        $this->options['st_thumbnail_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_thumbnail_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
            'attribute' => 'padding',
        ];

        $this->options['st_thumbnail_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
            'attribute' => 'margin',
        ];

        $this->options['st_thumbnail_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
            'attribute' => 'border-radius',
        ];

        $this->options['st_thumbnail_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
        ];

        $this->options['st_thumbnail_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb',
        ];

        $this->options['st_thumbnail_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_thumbnail',
            'units'      => ['%'],
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-1 .jkit-thumb' => '-ms-flex: 0 0 {{SIZE}}%;',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-1 .jkit-thumb' => 'flex: 0 0 {{SIZE}}%;',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-thumb' => '-ms-flex: 0 0 {{SIZE}}%;',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-thumb' => 'flex: 0 0 {{SIZE}}%;',
                ],
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type',
                    'operator' => 'in',
                    'value'    => ['type-1', 'type-4'],
                ],
            ],
        ];

        $this->options['st_thumbnail_container_height'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Image Height', 'jeg-elementor-kit' ),
            'segment'    => 'style_thumbnail_container',
            'default'    => 300,
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-thumb .thumbnail-container',
            'attribute'  => 'height',
        ];

        $this->options['st_thumbnail_container_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail_container',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb .thumbnail-container',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_thumbnail_container_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail_container',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb .thumbnail-container',
            'attribute' => 'border-radius',
        ];

        $this->options['st_thumbnail_container_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_thumbnail_container',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-thumb .thumbnail-container',
        ];

        $this->options['st_content_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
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
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'attribute'  => 'text-align',
        ];

        $this->options['st_content_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type!',
                    'operator' => '==',
                    'value'    => 'type-5',
                ],
            ],
        ];

        $this->options['st_content_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'attribute' => 'padding',
        ];

        $this->options['st_content_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_content',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'attribute' => 'margin',
        ];

        $this->options['st_content_border_radius'] = [
            'type'       => 'dimension',
            'title'      => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'units'      => ['px', '%', 'em'],
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'attribute'  => 'border-radius',
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type!',
                    'operator' => '==',
                    'value'    => 'type-5',
                ],
            ],
        ];

        $this->options['st_content_border'] = [
            'type'       => 'border',
            'title'      => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type!',
                    'operator' => '==',
                    'value'    => 'type-5',
                ],
            ],
        ];

        $this->options['st_content_boxshadow'] = [
            'type'       => 'boxshadow',
            'title'      => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'    => 'style_content',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-postblock-content',
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type!',
                    'operator' => '==',
                    'value'    => 'type-5',
                ],
            ],
        ];

        $this->options['st_category_position'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Position', 'jeg-elementor-kit' ),
            'segment'    => 'style_category',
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
            'default'    => 'center',
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type',
                    'operator' => '==',
                    'value'    => 'type-3',
                ],
            ],
        ];

        $this->options['st_category_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-category, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-3 .jkit-post-category',
            ],
        ];

        $this->options['st_category_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_category',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-category a'                  => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-2 .jkit-post-category a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-5 .jkit-post-category a' => 'color: {{VALUE}};',
                ],
            ],
        ];

        $this->options['st_category_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-category, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-3 .jkit-post-category',
            ],
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_category_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-category'                  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-3 .jkit-post-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_category_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-category'                  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-3 .jkit-post-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-5 .jkit-post-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_category_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-category',
            'attribute' => 'border-radius',
        ];

        $this->options['st_category_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-category',
        ];

        $this->options['st_category_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_category',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-category',
        ];

        $this->options['st_title_background'] = [
            'type'       => 'background',
            'title'      => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-post-title a',
            'options'    => [
                'classic',
                'gradient',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_content_postblock_type',
                    'operator' => '==',
                    'value'    => 'type-4',
                ],
            ],
        ];

        $this->options['st_title_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'units'     => ['px', 'em'],
            'selectors' => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-title'                  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-post-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_title_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_title',
        ];

        $this->options['st_title_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_normal_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Normal Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-title, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-post-title',
            ],
        ];

        $this->options['st_title_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-title a',
        ];

        $this->options['st_title_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_title',
        ];

        $this->options['st_title_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_title',
        ];

        $this->options['st_title_hover_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Hover Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_title',
            'selectors' => [
                'custom' => '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-post-title:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock.postblock-type-4 .jkit-post-title:hover',
            ],
        ];

        $this->options['st_title_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_title',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-title a:hover',
        ];

        $this->options['st_title_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_title',
        ];

        $this->options['st_title_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_title',
        ];

        $this->options['st_excerpt_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_excerpt',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-excerpt',
        ];

        $this->options['st_excerpt_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_excerpt',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-excerpt p',
        ];

        $this->options['st_excerpt_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_excerpt',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-excerpt',
            'attribute' => 'margin',
        ];

        $this->options['st_readmore_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
        ];

        $this->options['st_readmore_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
            'attribute' => 'padding',
        ];

        $this->options['st_readmore_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
            'attribute' => 'margin',
        ];

        $this->options['st_readmore_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_readmore',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-readmore.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-readmore.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_readmore_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_readmore',
        ];

        $this->options['st_readmore_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_readmore',
        ];

        $this->options['st_readmore_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_readmore_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_readmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
        ];

        $this->options['st_readmore_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
            'attribute' => 'border-radius',
        ];

        $this->options['st_readmore_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
        ];

        $this->options['st_readmore_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore',
        ];

        $this->options['st_readmore_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_readmore',
        ];

        $this->options['st_readmore_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_readmore',
        ];

        $this->options['st_readmore_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_readmore_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_readmore',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-readmore:hover',
        ];

        $this->options['st_readmore_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_readmore_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore:hover',
        ];

        $this->options['st_readmore_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_readmore',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-readmore:hover',
        ];

        $this->options['st_readmore_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_readmore',
        ];

        $this->options['st_readmore_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_readmore',
        ];

        $this->options['st_comment_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_comment',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta-bottom .jkit-meta-comment a',
        ];

        $this->options['st_comment_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_comment',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta-bottom .jkit-meta-comment',
            'attribute'  => 'font-size',
        ];

        $this->options['st_comment_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_comment',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-comment.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-comment.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_comment_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_comment',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta-bottom .jkit-meta-comment',
            'attribute' => 'padding',
        ];

        $this->options['st_comment_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_comment',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta-bottom .jkit-meta-comment',
            'attribute' => 'margin',
        ];

        $this->options['st_meta_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_meta',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta',
        ];

        $this->options['st_meta_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta',
        ];

        $this->options['st_meta_author_name_typography'] = [
            'type'       => 'typography',
            'title'      => esc_html__( 'Author Name Typography', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta a',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_author_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_meta_author_name_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Author Name Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta a',
            'dependency' => [
                [
                    'field'    => 'sg_content_meta_author_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['st_meta_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_meta',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta',
            'attribute' => 'margin',
        ];

        $this->options['st_meta_author_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Author Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-author.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-author.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_meta_date_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Date Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-date.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-meta-date.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_pagination_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination',
            'attribute' => 'margin',
        ];

        $this->options['st_pagination_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'units'     => ['px', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
            'attribute' => 'padding',
        ];

        $this->options['st_pagination_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
        ];

        $this->options['st_pagination_width'] = [
            'type'         => 'slider',
            'title'        => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'      => 'style_pagination',
            'default'      => 100,
            'options'      => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'units'        => ['%'],
            'default_unit' => '%',
            'responsive'   => true,
            'selectors'    => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
            'attribute'    => 'width',
        ];

        $this->options['st_pagination_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_pagination',
            'default'    => 5,
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore.icon-position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore.icon-position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_pagination_alignment'] = [
            'type'       => 'radio',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_pagination',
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
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination',
            'attribute'  => 'text-align',
        ];

        $this->options['st_pagination_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_pagination',
        ];

        $this->options['st_pagination_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_pagination',
        ];
        $this->options['st_pagination_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_pagination',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore a' => 'color: {{VALUE}}',
                ],
            ],
        ];

        $this->options['st_pagination_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_pagination_normal_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Normal Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
            'attribute' => 'border-radius',
        ];

        $this->options['st_pagination_normal_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Normal Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
        ];

        $this->options['st_pagination_normal_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Normal Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore',
        ];

        $this->options['st_pagination_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_pagination',
        ];

        $this->options['st_pagination_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_pagination',
        ];

        $this->options['st_pagination_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_pagination',
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover, {{WRAPPER}} .jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover a' => 'color: {{VALUE}}',
                ],
            ],
        ];

        $this->options['st_pagination_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_pagination_hover_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Hover Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover',
            'attribute' => 'border-radius',
        ];

        $this->options['st_pagination_hover_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Hover Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover',
        ];

        $this->options['st_pagination_hover_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Hover Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_pagination',
            'selectors' => '.jeg-elementor-kit.jkit-postblock .jkit-block-pagination .jkit-block-loadmore:hover',
        ];

        $this->options['st_pagination_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_pagination',
        ];

        $this->options['st_pagination_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_pagination',
        ];

        $this->options['st_meta_bottom_alignment'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
            'segment'    => 'style_meta_bottom',
            'options'    => [
                'flex-start'    => esc_html__( 'Left', 'jeg-elementor-kit' ),
                'center'        => esc_html__( 'Center', 'jeg-elementor-kit' ),
                'flex-end'      => esc_html__( 'Right', 'jeg-elementor-kit' ),
                'space-between' => esc_html__( 'Justified', 'jeg-elementor-kit' ),
            ],
            'responsive' => true,
            'default'    => 'space-between',
            'selectors'  => '.jeg-elementor-kit.jkit-postblock .jkit-post-meta-bottom',
            'attribute'  => 'justify-content',
        ];

        parent::additional_style();
    }
}
