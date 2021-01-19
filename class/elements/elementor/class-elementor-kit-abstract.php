<?php

namespace Jeg\Elementor_Kit\Elements\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Jeg\Element\Elementor\Elementor_Abstract;

/**
 * Class Elementor_Kit_Abstract
 * @package Jeg\Elementor_Kit\Elements\Elementor
 */
class Elementor_Kit_Abstract extends Elementor_Abstract {
    /**
     * Element ID
     *
     * @return string
     */
    public function get_elementor_id() {
        return 'jkit_abstract';
    }

    /**
     * Override Build Element Option for Elementor from jeg-element
     *
     * @param array $segments Collection of group / segment.
     * @param array $options  Collection of control field.
     */
    public function build_option( $segments, $options ) {
        $settings  = jeg_sort_segment( $segments );
        $kit_style = [];

        foreach ( $settings as $setting ) {
            if ( isset( $setting['kit_style'] ) && $setting['kit_style'] ) {
                array_push( $kit_style, $setting );
            }
        }

        foreach ( $kit_style as $style ) {
            unset( $segments[$style['id']] );
        }

        parent::build_option( $segments, $options );

        foreach ( $kit_style as $style ) {
            $section = [
                'label'     => $style['name'],
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => isset( $style['dependency'] ) ? $this->parse_dependency_option( $style['dependency'] ) : '',
            ];

            $this->start_controls_section( $style['id'], $section );
            $this->parse_control_option( $options, $style['id'] );
            $this->end_controls_section();
        }
    }

    /**
     * Override create control from jeg-element to add more options
     *
     * @param array  $options          Collection of control field.
     * @param string $segment          Segment ID.
     * @param bool   $repeater_options Repeater Check.
     */
    public function parse_control_option( $options, $segment, $repeater_options = false ) {
        $parent = parent::parse_control_option( $options, $segment, $repeater_options );

        foreach ( $options as $id => $option ) {
            if ( $option['segment'] === $segment ) {
                switch ( $option['type'] ) {
                    case 'heading':
                        $args = [
                            'label'     => $option['title'],
                            'type'      => Controls_Manager::HEADING,
                            'separator' => 'before',
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                        ];
                        $this->add_control( $id, $args, ['overwrite' => true] );
                        break;

                    case 'imagesize':
                        $args = [
                            'label'     => $option['title'],
                            'name'      => $id . '_imagesize',
                            'exclude'   => ['custom'],
                            'include'   => [],
                            'default'   => 'thumbnail',
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                        ];
                        $this->add_group_control( Group_Control_Image_Size::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        $this->remove_control( $id );
                        break;

                    case 'dimension':
                        $selectors = isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : ['{{WRAPPER}} ' . $option['selectors'] => $option['attribute'] . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'];
                        $args      = [
                            'label'       => $option['title'],
                            'type'        => Controls_Manager::DIMENSIONS,
                            'size_units'  => isset( $option['units'] ) ? $option['units'] : [],
                            'label_block' => true,
                            'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'description' => isset( $option['description'] ) ? $option['description'] : '',
                            'selectors'   => $selectors,
                        ];
                        $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        $this->remove_control( $id );
                        break;

                    case 'background':
                        $args = [
                            'name'      => $id . '_background',
                            'label'     => $option['title'],
                            'types'     => isset( $option['options'] ) ? $option['options'] : [],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'selector'  => isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : '{{WRAPPER}} ' . $option['selectors'],
                        ];

                        if ( $repeater_options ) {
                            $repeater = new Repeater();

                            $repeater->add_group_control( Group_Control_Background::get_type(), $args, );
                            $controls = $repeater->get_controls();

                            unset( $controls['_id'] );
                            unset( $parent[$id] );

                            $parent = array_merge( $parent, $controls );
                        } else {
                            $this->update_control( $id, [
                                'label' => $option['title'],
                                'type'  => Controls_Manager::HEADING,
                            ] );
                            $this->add_group_control( Group_Control_Background::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        }

                        break;

                    case 'link':
                        $args = [
                            'label'         => $option['title'],
                            'type'          => Controls_Manager::URL,
                            'placeholder'   => isset( $option['placeholder'] ) ? $option['placeholder'] : '',
                            'show_external' => isset( $option['show_external'] ) ? $option['show_external'] : false,
                            'condition'     => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'default'       => [
                                'url'         => isset( $option['url'] ) ? $option['url'] : '',
                                'is_external' => isset( $option['is_external'] ) ? $option['is_external'] : false,
                                'nofollow'    => isset( $option['nofollow'] ) ? $option['nofollow'] : false,
                            ],
                        ];

                        if ( $repeater_options ) {
                            $repeater = new Repeater();
                            $repeater->add_control( $id, $args );
                            $controls    = $repeater->get_controls();
                            $parent[$id] = $controls[$id];
                        } else {
                            $this->update_control( $id, $args );
                        }

                        break;

                    case 'typography':
                        $args = [
                            'name'      => $id . '_content_typography',
                            'label'     => $option['title'],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'selector'  => isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : '{{WRAPPER}} ' . $option['selectors'],
                        ];
                        $this->update_control( $id, [
                            'label' => $option['title'],
                            'type'  => Controls_Manager::HEADING,
                        ] );
                        $this->add_group_control( Group_Control_Typography::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        break;

                    case 'border':
                        $args = [
                            'name'      => $id . '_border',
                            'label'     => $option['title'],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'selector'  => isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : '{{WRAPPER}} ' . $option['selectors'],
                        ];
                        $this->update_control( $id, [
                            'label' => $option['title'],
                            'type'  => Controls_Manager::HEADING,
                        ] );
                        $this->add_group_control( Group_Control_Border::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        break;

                    case 'boxshadow':
                        $args = [
                            'name'      => $id . '_box_shadow',
                            'label'     => $option['title'],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'selector'  => isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : '{{WRAPPER}} ' . $option['selectors'],
                        ];
                        $this->update_control( $id, [
                            'label' => $option['title'],
                            'type'  => Controls_Manager::HEADING,
                        ] );
                        $this->add_group_control( Group_Control_Box_Shadow::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        break;

                    case 'textshadow':
                        $args = [
                            'name'      => $id . '_text_shadow',
                            'label'     => $option['title'],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'selector'  => isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : '{{WRAPPER}} ' . $option['selectors'],
                        ];
                        $this->update_control( $id, [
                            'label' => $option['title'],
                            'type'  => Controls_Manager::HEADING,
                        ] );
                        $this->add_group_control( Group_Control_Text_Shadow::get_type(), $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                        break;

                    case 'select':
                        if ( isset( $option['responsive'] ) || isset( $option['attribute'] ) || isset( $option['selectors'] ) ) {
                            $options  = jeg_field_select_option( $option );
                            $multiple = isset( $option['multiple'] ) ? $option['multiple'] : 1;

                            if ( ! isset( $option['ajax'] ) && 1 === $multiple ) {
                                $args = [
                                    'label'       => $option['title'],
                                    'type'        => Controls_Manager::SELECT,
                                    'default'     => isset( $option['default'] ) ? $option['default'] : '',
                                    'options'     => $options,
                                    'label_block' => true,
                                    'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                                    'description' => isset( $option['description'] ) ? $option['description'] : '',
                                ];
                            } else {
                                if ( isset( $option['options'] ) && 'jeg_get_custom_term_option' === $option['options'] ) {
                                    $options = call_user_func_array( $option['options'], ['', $option['slug']] );
                                }

                                $args = [
                                    'label'       => $option['title'],
                                    'type'        => 'dynamic-select',
                                    'default'     => isset( $option['default'] ) ? $option['default'] : '',
                                    'label_block' => true,
                                    'multiple'    => $multiple,
                                    'ajax'        => isset( $option['ajax'] ) ? $option['ajax'] : '',
                                    'slug'        => isset( $option['slug'] ) ? $option['slug'] : '',
                                    'nonce'       => isset( $option['nonce'] ) ? $option['nonce'] : '',
                                    'retriever'   => isset( $option['options'] ) ? $option['options'] : '',
                                    'options'     => wp_json_encode( $options ),
                                    'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                                    'description' => isset( $option['description'] ) ? $option['description'] : '',
                                ];
                            }

                            if ( isset( $option['selectors'] ) ) {
                                if ( isset( $option['attribute'] ) ) {
                                    $args['selectors'] = [
                                        '{{WRAPPER}} ' . $option['selectors'] => $option['attribute'] . ': {{VALUE}}',
                                    ];
                                } elseif ( isset( $option['selectors']['custom'] ) ) {
                                    $args['selectors'] = $option['selectors']['custom'];
                                }
                            }

                            if ( isset( $option['responsive'] ) && $option['responsive'] ) {
                                $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                                $this->remove_control( $id );
                            } else {
                                $this->update_control( $id, $args );
                            }
                        }

                        break;

                    case 'radio':
                        $args = [
                            'label'     => $option['title'],
                            'type'      => Controls_Manager::CHOOSE,
                            'options'   => isset( $option['options'] ) ? $option['options'] : [],
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'default'   => isset( $option['default'] ) ? $option['default'] : '',
                        ];

                        if ( isset( $option['selectors'] ) ) {
                            if ( isset( $option['attribute'] ) ) {
                                $args['selectors'] = [
                                    '{{WRAPPER}} ' . $option['selectors'] => $option['attribute'] . ': {{VALUE}}',
                                ];
                            } elseif ( isset( $option['selectors']['custom'] ) ) {
                                $args['selectors'] = $option['selectors']['custom'];
                            }
                        }

                        if ( isset( $option['responsive'] ) && $option['responsive'] ) {
                            $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                            $this->remove_control( $id );
                        } else {
                            $this->update_control( $id, $args );
                        }

                        break;

                    case 'slider':
                        if ( isset( $option['selectors'] ) && ( isset( $option['attribute'] ) || isset( $option['selectors']['custom'] ) ) ) {
                            $selectors = isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : ['{{WRAPPER}} ' . $option['selectors'] => $option['attribute'] . ': {{SIZE}}{{UNIT}};'];

                            $args = [
                                'label'       => $option['title'],
                                'type'        => Controls_Manager::SLIDER,
                                'size_units'  => isset( $option['units'] ) ? $option['units'] : ['px'],
                                'default'     => [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ],
                                'range'       => [
                                    'px' => [
                                        'min'  => $option['options']['min'],
                                        'max'  => $option['options']['max'],
                                        'step' => $option['options']['step'],
                                    ],
                                    '%'  => [
                                        'min' => 0,
                                        'max' => 100,
                                    ],
                                    'em' => [
                                        'min'  => $option['options']['min'],
                                        'max'  => $option['options']['max'],
                                        'step' => $option['options']['step'],
                                    ],
                                ],
                                'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                                'description' => isset( $option['description'] ) ? $option['description'] : '',
                                'selectors'   => $selectors,
                            ];

                            foreach ( $args['size_units'] as $unit ) {
                                if ( ! in_array( $unit, ['px', '%', 'em'] ) ) {
                                    $args['range'][$unit] = [
                                        'min'  => $option['options']['min'],
                                        'max'  => $option['options']['max'],
                                        'step' => $option['options']['step'],
                                    ];
                                }
                            }

                            if ( isset( $option['responsive'] ) && $option['responsive'] ) {
                                $args['devices']         = ['desktop', 'tablet', 'mobile'];
                                $args['desktop_default'] = [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ];
                                $args['tablet_default'] = [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ];
                                $args['mobile_default'] = [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ];
                                $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                                $this->remove_control( $id );
                            } else {
                                $this->update_control( $id, $args );
                            }
                        } elseif ( isset( $option['responsive'] ) && $option['responsive'] ) {
                            $args = [
                                'label'           => $option['title'],
                                'type'            => Controls_Manager::SLIDER,
                                'devices'         => ['desktop', 'tablet', 'mobile'],
                                'desktop_default' => [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ],
                                'tablet_default'  => [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ],
                                'mobile_default'  => [
                                    'unit' => isset( $option['default_unit'] ) ? $option['default_unit'] : 'px',
                                    'size' => isset( $option['default'] ) ? $option['default'] : '',
                                ],
                                'range'           => [
                                    'px' => [
                                        'min'  => $option['options']['min'],
                                        'max'  => $option['options']['max'],
                                        'step' => $option['options']['step'],
                                    ],
                                ],
                                'condition'       => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                                'description'     => isset( $option['description'] ) ? $option['description'] : '',
                            ];

                            $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                            $this->remove_control( $id );
                        }

                        break;

                    case 'color':
                        if ( isset( $option['selectors'] ) ) {
                            $attr      = isset( $option['attribute'] ) ? $option['attribute'] : 'color';
                            $selectors = isset( $option['selectors']['custom'] ) ? $option['selectors']['custom'] : ['{{WRAPPER}} ' . $option['selectors'] => $attr . ': {{VALUE}};'];
                            $args      = [
                                'label'       => $option['title'],
                                'type'        => Controls_Manager::COLOR,
                                'default'     => isset( $option['default'] ) ? $option['default'] : '',
                                'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                                'description' => isset( $option['description'] ) ? $option['description'] : '',
                                'selectors'   => $selectors,
                            ];

                            if ( isset( $option['responsive'] ) && $option['responsive'] ) {
                                $args['devices'] = isset( $option['devices'] ) ? $option['devices'] : ['mobile', 'tablet', 'desktop'];
                                $this->add_responsive_control( $id . '_responsive', $args, ['position' => isset( $option['position'] ) ? $option['position'] : null] );
                                $this->remove_control( $id );
                            } else {
                                $this->update_control( $id, $args );
                            }
                        }

                        break;

                    case 'wysiwyg':
                        $args = [
                            'label'       => $option['title'],
                            'type'        => Controls_Manager::WYSIWYG,
                            'placeholder' => isset( $option['placeholder'] ) ? $option['placeholder'] : '',
                            'condition'   => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'default'     => isset( $option['default'] ) ? $option['default'] : '',
                        ];

                        if ( $repeater_options ) {
                            $repeater = new Repeater();
                            $repeater->add_control( $id, $args );
                            $controls    = $repeater->get_controls();
                            $parent[$id] = $controls[$id];
                        } else {
                            $this->update_control( $id, $args );
                        }

                        break;

                    case 'iconpicker':
                        $args = [
                            'label'     => $option['title'],
                            'type'      => Controls_Manager::ICONS,
                            'condition' => isset( $option['dependency'] ) ? $this->parse_dependency_option( $option['dependency'] ) : '',
                            'default'   => isset( $option['default'] ) ? $option['default'] : [],
                        ];

                        if ( $repeater_options ) {
                            $repeater = new Repeater();
                            $repeater->add_control( $id, $args );
                            $controls    = $repeater->get_controls();
                            $parent[$id] = $controls[$id];
                        } else {
                            $this->update_control( $id, $args );
                        }

                        break;
                }
            }
        }

        return $parent;
    }
}
