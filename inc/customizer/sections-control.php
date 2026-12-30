<?php
/**
 * Customizer control to order, show, hide and edit the sections.
 *
 * @package coletivo
 * @since 1.9.7
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Coletivo_Sections_Control extends WP_Customize_Control {

	/**
	 * @var string
	 */
	public $type = 'coletivo_sections';

	/**
	 * Page with its own sections or 0.
	 *
	 * @var int
	 */
	public $page = 0;

	/**
	 * Show only the list of the displayed page.
	 *
	 * @return bool
	 */
	public function active_callback() {
		return coletivo_get_sections_page() === $this->page;
	}

	/**
	 * Data used by assets/js/customizer-sections.js.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['sections'] = array();
		$this->json['page']     = $this->page;
		foreach ( coletivo_customize_get_order( $this->manager, $this->page ) as $section ) {
			list( $type, $copy ) = coletivo_parse_section( $section );
			$suffix = coletivo_get_section_suffix( $copy, $this->page );
			$panel  = $this->manager->get_panel( coletivo_get_section_panel_id( $type ) . $suffix );
			if ( ! $panel ) {
				continue;
			}
			$this->json['sections'][] = array(
				'id'      => $section,
				'type'    => $type,
				'copy'    => $copy,
				'panel'   => $panel->id,
				'label'   => html_entity_decode( $panel->title, ENT_QUOTES, 'UTF-8' ),
				'title'   => coletivo_get_section_title_setting( $type ) . $suffix,
				'disable' => 'coletivo_' . $type . '_disable' . $suffix,
			);
		}
	}

	/**
	 * The list is created in JavaScript.
	 */
	public function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<ul class="coletivo-sections"></ul>
		<p class="coletivo-sections-notice description" hidden><?php esc_html_e( 'Publish to edit the new sections. The Customizer will be reloaded.', 'coletivo' ); ?></p>
		<?php
	}
}
