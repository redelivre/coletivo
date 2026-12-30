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
	 * Data used by assets/js/customizer-sections.js.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['sections'] = array();
		foreach ( coletivo_get_sections_order() as $section ) {
			$panel = $this->manager->get_panel( coletivo_get_section_panel_id( $section ) );
			if ( ! $panel ) {
				continue;
			}
			$this->json['sections'][] = array(
				'id'      => $section,
				'panel'   => $panel->id,
				'label'   => html_entity_decode( $panel->title, ENT_QUOTES, 'UTF-8' ),
				'title'   => coletivo_get_section_title_setting( $section ),
				'disable' => 'coletivo_' . $section . '_disable',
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
		<?php
	}
}
