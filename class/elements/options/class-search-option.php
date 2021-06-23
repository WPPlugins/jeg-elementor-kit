<?php
/**
 * Search Option Class
 *
 * @package jeg-elementor-kit
 * @author JegStudio
 * @since 1.10.0
 */

namespace Jeg\Elementor_Kit\Elements\Options;

/**
 * Class Search_Option
 *
 * @package Jeg\Elementor_Kit\Elements\Options
 */
class Search_Option extends Option_Abstract {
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
		return array();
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
		return esc_html__( 'JKit - Search', 'jeg-elementor-kit' );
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
		$this->segments['segment_search'] = array(
			'name'     => esc_html__( 'Search', 'jeg-elementor-kit' ),
			'priority' => 10,
		);

		$this->set_style_segment();
	}

	/**
	 * Style segments
	 */
	public function set_style_segment() {
		$this->segments['style_icon'] = array(
			'name'      => esc_html__( 'Search Icon', 'jeg-elementor-kit' ),
			'priority'  => 11,
			'kit_style' => true,
		);

		$this->segments['style_container'] = array(
			'name'      => esc_html__( 'Search Container', 'jeg-elementor-kit' ),
			'priority'  => 12,
			'kit_style' => true,
		);

		parent::set_style_segment();
	}

	/**
	 * Set element option
	 */
	public function set_element_options() {
		$this->options['sg_search_placeholder'] = array(
			'type'    => 'text',
			'title'   => esc_html__( 'Placeholder', 'jeg-elementor-kit' ),
			'default' => 'Search...',
			'segment' => 'segment_search',
		);

		$this->options['sg_search_icon'] = array(
			'type'    => 'iconpicker',
			'title'   => esc_html__( 'Icon', 'jeg-elementor-kit' ),
			'default' => array(
				'value'   => 'fas fa-search',
				'library' => 'fa-solid',
			),
			'segment' => 'segment_search',
		);

		$this->options['sg_search_size'] = array(
			'type'       => 'slider',
			'title'      => esc_html__( 'Icon Size', 'jeg-elementor-kit' ),
			'segment'    => 'segment_search',
			'options'    => array(
				'min'  => 0,
				'max'  => 100,
				'step' => 1,
			),
			'default'    => 20,
			'responsive' => true,
			'units'      => array( 'px', 'em' ),
			'selectors'  => array(
				'custom' => array(
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal i'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal svg'   => 'width: {{SIZE}}{{UNIT}};',
				),
			),
		);
	}

	/**
	 * Add Additional Style.
	 */
	public function additional_style() {
		$this->options['st_icon_tabs_start'] = array(
			'type'    => 'control_tabs_start',
			'segment' => 'style_icon',
		);

		$this->options['st_icon_normal_tab_start'] = array(
			'type'    => 'control_tab_start',
			'title'   => esc_html__( 'Normal', 'jeg-elementor-kit' ),
			'segment' => 'style_icon',
		);

		$this->options['st_icon_normal_color'] = array(
			'type'       => 'color',
			'title'      => esc_html__( 'Normal Color', 'jeg-elementor-kit' ),
			'segment'    => 'style_icon',
			'responsive' => true,
			'selectors'  => array(
				'custom' => array(
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal svg' => 'fill: {{VALUE}};',
				),
			),
		);

		$this->options['st_icon_normal_background'] = array(
			'type'      => 'background',
			'title'     => esc_html__( 'Normal Background', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'options'   => array(
				'classic',
				'gradient',
			),
		);

		$this->options['st_icon_normal_tab_end'] = array(
			'type'    => 'control_tab_end',
			'segment' => 'style_icon',
		);

		$this->options['st_icon_hover_tab_start'] = array(
			'type'    => 'control_tab_start',
			'title'   => esc_html__( 'Hover', 'jeg-elementor-kit' ),
			'segment' => 'style_icon',
		);

		$this->options['st_icon_hover_color'] = array(
			'type'       => 'color',
			'title'      => esc_html__( 'Hover Color', 'jeg-elementor-kit' ),
			'segment'    => 'style_icon',
			'responsive' => true,
			'selectors'  => array(
				'custom' => array(
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal:hover'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-modal:hover svg' => 'fill: {{VALUE}};',
				),
			),
		);

		$this->options['st_icon_hover_background'] = array(
			'type'      => 'background',
			'title'     => esc_html__( 'Hover Background', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal:hover',
			'options'   => array(
				'classic',
				'gradient',
			),
		);

		$this->options['st_icon_hover_tab_end'] = array(
			'type'    => 'control_tab_end',
			'segment' => 'style_icon',
		);

		$this->options['st_icon_tabs_end'] = array(
			'type'    => 'control_tabs_end',
			'segment' => 'style_icon',
		);

		$this->options['st_icon_border'] = array(
			'type'      => 'border',
			'title'     => esc_html__( 'Border', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'separator' => 'before',
		);

		$this->options['st_icon_boxshadow'] = array(
			'type'      => 'boxshadow',
			'title'     => esc_html__( 'Box Shadow', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
		);

		$this->options['st_icon_border_radius'] = array(
			'type'      => 'dimension',
			'title'     => esc_html__( 'Border Radius', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'units'     => array( 'px', '%', 'em' ),
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute' => 'border-radius',
		);

		$this->options['st_icon_margin'] = array(
			'type'      => 'dimension',
			'title'     => esc_html__( 'Margin', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'units'     => array( 'px', '%', 'em' ),
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute' => 'margin',
			'default'   => array(
				'top'      => '5',
				'right'    => '5',
				'bottom'   => '5',
				'left'     => '5',
				'unit'     => 'px',
				'isLinked' => true,
			),
		);

		$this->options['st_icon_padding'] = array(
			'type'      => 'dimension',
			'title'     => esc_html__( 'Padding', 'jeg-elementor-kit' ),
			'segment'   => 'style_icon',
			'units'     => array( 'px', '%', 'em' ),
			'selectors' => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute' => 'padding',
			'default'   => array(
				'top'      => '0',
				'right'    => '0',
				'bottom'   => '0',
				'left'     => '0',
				'unit'     => 'px',
				'isLinked' => true,
			),
		);

		$this->options['sg_icon_alignment'] = array(
			'type'       => 'radio',
			'title'      => esc_html__( 'Alignment', 'jeg-elementor-kit' ),
			'default'    => 'center',
			'segment'    => 'style_icon',
			'options'    => array(
				'left'   => array(
					'title' => esc_html__( 'Left', 'jeg-elementor-kit' ),
					'icon'  => 'fas fa-align-left',
				),
				'center' => array(
					'title' => esc_html__( 'Center', 'jeg-elementor-kit' ),
					'icon'  => 'fas fa-align-center',
				),
				'right'  => array(
					'title' => esc_html__( 'Right', 'jeg-elementor-kit' ),
					'icon'  => 'fas fa-align-right',
				),
			),
			'responsive' => true,
			'selectors'  => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute'  => 'text-align',
		);

		$this->options['st_icon_height_width'] = array(
			'type'    => 'checkbox',
			'title'   => esc_html__( 'Use Height Width', 'jeg-elementor-kit' ),
			'segment' => 'style_icon',
			'default' => 'yes',
		);

		$this->options['st_icon_height_width_width'] = array(
			'type'         => 'slider',
			'title'        => esc_html__( 'Width', 'jeg-elementor-kit' ),
			'segment'      => 'style_icon',
			'options'      => array(
				'min'  => 0,
				'max'  => 200,
				'step' => 1,
			),
			'units'        => array( 'px', 'em', '%' ),
			'selectors'    => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute'    => 'width',
			'default'      => 40,
			'default_unit' => 'px',
			'responsive'   => true,
			'dependency'   => array(
				array(
					'field'    => 'st_icon_height_width',
					'operator' => '==',
					'value'    => true,
				),
			),
		);

		$this->options['st_icon_height_width_height'] = array(
			'type'         => 'slider',
			'title'        => esc_html__( 'Height', 'jeg-elementor-kit' ),
			'segment'      => 'style_icon',
			'options'      => array(
				'min'  => 0,
				'max'  => 200,
				'step' => 1,
			),
			'selectors'    => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute'    => 'height',
			'units'        => array( 'px', 'em', '%' ),
			'default'      => 40,
			'default_unit' => 'px',
			'responsive'   => true,
			'dependency'   => array(
				array(
					'field'    => 'st_icon_height_width',
					'operator' => '==',
					'value'    => true,
				),
			),
		);

		$this->options['st_icon_height_width_line_height'] = array(
			'type'         => 'slider',
			'title'        => esc_html__( 'Line Height', 'jeg-elementor-kit' ),
			'segment'      => 'style_icon',
			'options'      => array(
				'min'  => 0,
				'max'  => 200,
				'step' => 1,
			),
			'selectors'    => '.jeg-elementor-kit.jkit-search .jkit-search-modal',
			'attribute'    => 'line-height',
			'units'        => array( 'px', 'em', '%' ),
			'default'      => 40,
			'default_unit' => 'px',
			'responsive'   => true,
			'dependency'   => array(
				array(
					'field'    => 'st_icon_height_width',
					'operator' => '==',
					'value'    => true,
				),
			),
		);

		$this->options['st_container_background'] = array(
			'type'      => 'background',
			'title'     => esc_html__( 'Background', 'jeg-elementor-kit' ),
			'segment'   => 'style_container',
			'selectors' => '.jeg-elementor-kit.jkit-search .mfp-bg',
			'options'   => array(
				'classic',
				'gradient',
			),
		);

		$this->options['st_container_color'] = array(
			'type'       => 'color',
			'title'      => esc_html__( 'Color', 'jeg-elementor-kit' ),
			'segment'    => 'style_container',
			'responsive' => true,
			'selectors'  => array(
				'custom' => array(
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-panel .jkit-search-button'                                                             => 'color: {{VALUE}};',
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-panel .jkit-search-button svg'                                                         => 'fill: {{VALUE}};',
					'{{WRAPPER}} .jeg-elementor-kit.jkit-search .jkit-search-panel input:not([type=submit]), {{WRAPPER}} .jeg-elementor-kit.jkit-search .mfp-close' => 'color: {{VALUE}}; border-color: {{VALUE}};',
				),
			),
		);

		$this->options['st_container_placeholder_color'] = array(
			'type'       => 'color',
			'title'      => esc_html__( 'Placeholder Color', 'jeg-elementor-kit' ),
			'segment'    => 'style_container',
			'responsive' => true,
			'default'    => '#FFFFFF',
			'selectors'  => '.jeg-elementor-kit.jkit-search .jkit-search-panel input:not([type=submit])::placeholder',
		);

		parent::additional_style();
	}
}
