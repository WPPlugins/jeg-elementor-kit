<?php

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Mailchimp_Option
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Mailchimp_Option extends Option_Abstract {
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
        return esc_html__( 'JKit - Mailchimp', 'jeg-elementor-kit' );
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
     * Mailchimp Lists
     *
     * @return string
     */
    public function mailchimp_list( $api_key ) {
        $options = ['' => esc_html__( 'Select List', 'jeg-elementor-kit' )];
        $server  = explode( '-', $api_key );

        if ( ! isset( $server[1] ) ) {
            return $options;
        }

        $url = 'https://' . $server[1] . '.api.mailchimp.com/3.0/lists?apikey=' . $api_key;

        $response = wp_remote_get( $url, [] );

        if ( is_array( $response ) && ! is_wp_error( $response ) ) {
            $body   = (array) json_decode( $response['body'] );
            $listed = isset( $body['lists'] ) ? $body['lists'] : [];

            if ( is_array( $listed ) && sizeof( $listed ) > 0 ) {
                foreach ( $listed as $v ) {
                    $options[$v->id] = $v->name;
                }
            }
        }

        return $options;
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
        $this->segments['segment_form'] = [
            'name'     => esc_html__( 'Form', 'jeg-elementor-kit' ),
            'priority' => 10,
        ];

        $this->set_style_segment();
    }

    /**
     * Style segments
     */
    public function set_style_segment() {
        $this->segments['style_label'] = [
            'name'      => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'priority'  => 11,
            'kit_style' => true,
        ];

        $this->segments['style_input'] = [
            'name'      => esc_html__( 'Input', 'jeg-elementor-kit' ),
            'priority'  => 12,
            'kit_style' => true,
        ];

        $this->segments['style_button'] = [
            'name'      => esc_html__( 'Button', 'jeg-elementor-kit' ),
            'priority'  => 13,
            'kit_style' => true,
        ];

        $this->segments['style_icon'] = [
            'name'      => esc_html__( 'Input Icon', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        $this->segments['style_message'] = [
            'name'      => esc_html__( 'Message', 'jeg-elementor-kit' ),
            'priority'  => 14,
            'kit_style' => true,
        ];

        parent::set_style_segment();
    }

    /**
     * Set element option
     */
    public function set_element_options() {
        $user_data = get_option( 'jkit_user_data' );
        $api_key   = '';

        if ( is_array( $user_data ) && isset( $user_data['mailchimp']['api_key'] ) && ! empty( $user_data['mailchimp']['api_key'] ) ) {
            $api_key = $user_data['mailchimp']['api_key'];
        } else {
            $this->options['sg_form_alert'] = [
                'type'        => 'alert',
                'title'       => '',
                'segment'     => 'segment_form',
                'description' => esc_html__( 'Please set Mailchimp API Key in Jeg Elementor Kit admin dashboard.', 'jeg-elementor-kit' ),
            ];
        }

        $this->options['sg_form_list'] = [
            'type'    => 'select',
            'title'   => esc_html__( 'Select List', 'jeg-elementor-kit' ),
            'default' => '',
            'segment' => 'segment_form',
            'options' => $this->mailchimp_list( $api_key ),
        ];

        $this->options['sg_form_name_enable'] = [
            'type'      => 'checkbox',
            'title'     => esc_html__( 'Show Name', 'jeg-elementor-kit' ),
            'segment'   => 'segment_form',
            'separator' => 'before',
        ];

        $this->options['sg_form_name_first_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'First Name', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_first_label'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_first_placeholder'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_first_icon_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Show Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => 'yes',
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_first_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => [
                'value'   => 'fas fa-user',
                'library' => 'fa-solid',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_name_first_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_first_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_form',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_name_first_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Last Name', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'separator'  => 'before',
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_label'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_placeholder'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_icon_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Show Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => 'yes',
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => [
                'value'   => 'fas fa-user',
                'library' => 'fa-solid',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_name_last_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_name_last_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_form',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_name_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_name_last_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_enable'] = [
            'type'      => 'checkbox',
            'title'     => esc_html__( 'Show Phone', 'jeg-elementor-kit' ),
            'segment'   => 'segment_form',
            'separator' => 'before',
        ];

        $this->options['sg_form_phone_heading'] = [
            'type'       => 'heading',
            'title'      => esc_html__( 'Phone', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'dependency' => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_label'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_placeholder'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'label_block' => false,
            'dependency'  => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_icon_enable'] = [
            'type'       => 'checkbox',
            'title'      => esc_html__( 'Show Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => 'yes',
            'dependency' => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => [
                'value'   => 'fas fa-phone-alt',
                'library' => 'fa-solid',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_phone_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_phone_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_form',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_phone_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
                [
                    'field'    => 'sg_form_phone_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_email_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Email', 'jeg-elementor-kit' ),
            'segment'   => 'segment_form',
            'separator' => 'before',
        ];

        $this->options['sg_form_email_label'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Label', 'jeg-elementor-kit' ),
            'label_block' => false,
        ];

        $this->options['sg_form_email_placeholder'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'label_block' => false,
        ];

        $this->options['sg_form_email_icon_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Icon', 'jeg-elementor-kit' ),
            'segment' => 'segment_form',
            'default' => 'yes',
        ];

        $this->options['sg_form_email_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => [
                'value'   => 'fas fa-envelope',
                'library' => 'fa-solid',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_email_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_email_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_form',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_email_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_button_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Submit Button', 'jeg-elementor-kit' ),
            'segment'   => 'segment_form',
            'separator' => 'before',
        ];

        $this->options['sg_form_button_text'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Button Text', 'jeg-elementor-kit' ),
            'label_block' => false,
            'default'     => esc_html__( 'Sign Up', 'jeg-elementor-kit' ),
        ];

        $this->options['sg_form_button_icon_enable'] = [
            'type'    => 'checkbox',
            'title'   => esc_html__( 'Show Icon', 'jeg-elementor-kit' ),
            'segment' => 'segment_form',
            'default' => 'yes',
        ];

        $this->options['sg_form_button_icon'] = [
            'type'       => 'iconpicker',
            'title'      => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'    => 'segment_form',
            'default'    => [
                'value'   => 'fas fa-check',
                'library' => 'fa-solid',
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_button_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_button_icon_position'] = [
            'type'       => 'select',
            'title'      => esc_html__( 'Icon Position', 'jeg-elementor-kit' ),
            'default'    => 'before',
            'segment'    => 'segment_form',
            'options'    => [
                'before' => esc_html__( 'Before', 'jeg-elementor-kit' ),
                'after'  => esc_html__( 'After', 'jeg-elementor-kit' ),
            ],
            'dependency' => [
                [
                    'field'    => 'sg_form_button_icon_enable',
                    'operator' => '==',
                    'value'    => true,
                ],
            ],
        ];

        $this->options['sg_form_style'] = [
            'type'      => 'select',
            'title'     => esc_html__( 'Form Style', 'jeg-elementor-kit' ),
            'default'   => 'inline',
            'segment'   => 'segment_form',
            'separator' => 'before',
            'options'   => [
                'inline' => esc_html__( 'Inline', 'jeg-elementor-kit' ),
                'full'   => esc_html__( 'Full Width', 'jeg-elementor-kit' ),
            ],
        ];

        $this->options['sg_form_success_message'] = [
            'type'        => 'text',
            'segment'     => 'segment_form',
            'title'       => esc_html__( 'Success Message', 'jeg-elementor-kit' ),
            'default'     => esc_html__( 'Successfully listed this email', 'jeg-elementor-kit' ),
            'label_block' => false,
        ];
    }

    /**
     * Add Additional Style.
     */
    public function additional_style() {
        $this->options['st_label_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_label',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-label',
        ];

        $this->options['st_label_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_label',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-label',
        ];

        $this->options['st_label_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_label',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-label',
            'attribute' => 'margin',
        ];

        $this->options['st_input_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
        ];

        $this->options['st_input_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
        ];

        $this->options['st_input_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_input_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
            'attribute' => 'border-radius',
        ];

        $this->options['st_input_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
            'attribute' => 'padding',
        ];

        $this->options['st_input_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
        ];

        $this->options['st_input_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control',
        ];

        $this->options['st_input_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-mailchimp.style-inline .jkit-input-wrapper:not(.jkit-submit-input-holder)' => '    -webkit-box-flex: {{SIZE}}{{UNIT}}; -ms-flex: 0 0 {{SIZE}}{{UNIT}}; flex: 0 0 {{SIZE}}{{UNIT}};',
                ],
            ],
            'responsive' => true,
        ];

        $this->options['st_input_margin_right'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Margin Right', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp.style-inline .jkit-input-wrapper:not(.jkit-submit-input-holder)',
            'attribute'  => 'margin-right',
            'responsive' => true,
        ];

        $this->options['st_input_placeholder_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'separator' => 'before',
        ];

        $this->options['st_input_placeholder_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_input',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control::placeholder',
        ];

        $this->options['st_input_placeholder_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_input',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-form-control::placeholder',
        ];

        $this->options['st_button_typography'] = [
            'type'      => 'typography',
            'title'     => esc_html__( 'Typography', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
        ];

        $this->options['st_button_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
            'attribute' => 'border-radius',
        ];

        $this->options['st_button_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
            'attribute' => 'padding',
        ];

        $this->options['st_button_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
            'attribute' => 'margin',
        ];

        $this->options['st_button_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
        ];

        $this->options['st_button_boxshadow'] = [
            'type'      => 'boxshadow',
            'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
        ];

        $this->options['st_button_width'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Width', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'units'      => ['px', '%'],
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
            'attribute'  => 'width',
            'responsive' => true,
        ];

        $this->options['st_button_tabs_start'] = [
            'type'    => 'control_tabs_start',
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_normal_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
        ];

        $this->options['st_button_normal_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_normal_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_tab_start'] = [
            'type'    => 'control_tab_start',
            'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
            'segment' => 'style_button',
        ];

        $this->options['st_button_hover_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit:hover',
        ];

        $this->options['st_button_hover_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit:hover',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_button_hover_tab_end'] = [
            'type'    => 'control_tab_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_tabs_end'] = [
            'type'    => 'control_tabs_end',
            'segment' => 'style_button',
        ];

        $this->options['st_button_icon_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Icon', 'jeg-elementor-kit' ),
            'segment'   => 'style_button',
            'separator' => 'before',
        ];

        $this->options['st_button_icon_spacing'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Spacing', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 100,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => [
                'custom' => [
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit.position-before i' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit.position-after i'  => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ],
        ];

        $this->options['st_button_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_button',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-submit i',
            'attribute'  => 'font-size',
        ];

        $this->options['st_icon_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text',
        ];

        $this->options['st_icon_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_icon_size'] = [
            'type'       => 'slider',
            'title'      => esc_html__( 'Font Size', 'jeg-elementor-kit' ),
            'segment'    => 'style_icon',
            'options'    => [
                'min'  => 0,
                'max'  => 1000,
                'step' => 1,
            ],
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text i',
            'attribute'  => 'font-size',
        ];

        $this->options['st_icon_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text',
        ];

        $this->options['st_icon_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text',
            'attribute' => 'padding',
        ];

        $this->options['st_icon_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_icon',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-input-group-text',
            'attribute' => 'border-radius',
        ];

        $this->options['st_message_padding'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message',
            'attribute' => 'padding',
        ];

        $this->options['st_message_margin'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message',
            'attribute' => 'margin',
        ];

        $this->options['st_message_border_radius'] = [
            'type'      => 'dimension',
            'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'units'     => ['px', '%', 'em'],
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message',
            'attribute' => 'border-radius',
        ];

        $this->options['st_message_success_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Success', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'separator' => 'before',
        ];

        $this->options['st_message_success_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_message',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.success',
        ];

        $this->options['st_message_success_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.success',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_message_success_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.success',
        ];

        $this->options['st_message_error_heading'] = [
            'type'      => 'heading',
            'title'     => esc_html__( 'Error', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'separator' => 'before',
        ];

        $this->options['st_message_error_color'] = [
            'type'       => 'color',
            'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
            'segment'    => 'style_message',
            'responsive' => true,
            'selectors'  => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.error',
        ];

        $this->options['st_message_error_background'] = [
            'type'      => 'background',
            'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.error',
            'options'   => [
                'classic',
                'gradient',
            ],
        ];

        $this->options['st_message_error_border'] = [
            'type'      => 'border',
            'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
            'segment'   => 'style_message',
            'selectors' => '.jeg-elementor-kit.jkit-mailchimp .jkit-mailchimp-message.error',
        ];

        parent::additional_style();
    }
}
