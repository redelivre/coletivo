<?php
/**
 * Customizer control: color palettes.
 *
 * It has no setting: the buttons fill in the primary and secondary colors.
 *
 * @package coletivo
 * @since 2.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Coletivo_Palettes_Control extends WP_Customize_Control {

	public $type = 'coletivo_palettes';

	public function enqueue() {
		wp_enqueue_script( 'coletivo-palettes', get_template_directory_uri() . '/assets/js/customizer-palettes.js', array( 'customize-controls' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	}

	public function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<div class="coletivo-palettes" role="group" aria-label="<?php echo esc_attr( $this->label ); ?>">
			<?php foreach ( coletivo_get_palettes() as $palette ) : ?>
				<button type="button" class="coletivo-palette" aria-pressed="false" data-primary="<?php echo esc_attr( $palette[1] ); ?>" data-secondary="<?php echo esc_attr( $palette[2] ); ?>">
					<span class="coletivo-palette-colors" aria-hidden="true"><span style="background:<?php echo esc_attr( $palette[1] ); ?>"></span><span style="background:<?php echo esc_attr( $palette[2] ); ?>"></span></span>
					<?php echo esc_html( $palette[0] ); ?>
				</button>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
