<?php
/**
 * Recommended plugins, in Appearance > Coletivo Theme.
 *
 * @package coletivo
 * @since 2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the plugins, all of them from the WordPress.org directory.
 *
 * @return array Slug => name and what it is used for in the theme.
 */
function coletivo_get_recommended_plugins() {
	return apply_filters( 'coletivo_recommended_plugins', array(
		'contact-form-7'          => array( 'Contact Form 7', __( 'Form of the Contact section.', 'coletivo' ) ),
		'woocommerce'             => array( 'WooCommerce', __( 'Products of the Store section.', 'coletivo' ) ),
		'jetpack'                 => array( 'Jetpack', __( 'Projects of the Portfolio section.', 'coletivo' ) ),
		'polylang'                => array( 'Polylang', __( 'Site in more than one language.', 'coletivo' ) ),
		'very-simple-event-list'  => array( 'Very Simple Event List', __( 'Simple calendar of events.', 'coletivo' ) ),
		'the-events-calendar'     => array( 'The Events Calendar', __( 'Complete calendar of events.', 'coletivo' ) ),
		'download-monitor'        => array( 'Download Monitor', __( 'Library of files to download.', 'coletivo' ) ),
		'customizer-export-import' => array( 'Customizer Export/Import', __( 'Copy the options of the theme to another site.', 'coletivo' ) ),
	) );
}

/**
 * Add the tab.
 */
function coletivo_recommended_plugins_tab() {
	$active = isset( $_GET['tab'] ) && 'recommended_plugins' === $_GET['tab'];
	?>
	<a href="?page=ft_coletivo&tab=recommended_plugins" class="nav-tab<?php echo $active ? ' nav-tab-active' : ''; ?>"><?php esc_html_e( 'Recommended Plugins', 'coletivo' ); ?></a>
	<?php
}
add_action( 'coletivo_admin_more_tabs', 'coletivo_recommended_plugins_tab' );

/**
 * Print the list of plugins.
 */
function coletivo_recommended_plugins_page() {
	if ( ! isset( $_GET['tab'] ) || 'recommended_plugins' !== $_GET['tab'] ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$installed = array();
	foreach ( array_keys( get_plugins() ) as $file ) {
		$installed[ dirname( $file ) ] = $file;
	}
	?>
	<div class="info-tab-content">
		<p><?php esc_html_e( 'None of them is required. Install only what your site is going to use.', 'coletivo' ); ?></p>
		<table class="widefat striped">
			<tbody>
			<?php foreach ( coletivo_get_recommended_plugins() as $slug => $plugin ) : ?>
				<tr>
					<td><strong><a href="<?php echo esc_url( 'https://wordpress.org/plugins/' . $slug . '/' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $plugin[0] ); ?></a></strong></td>
					<td><?php echo esc_html( $plugin[1] ); ?></td>
					<td>
					<?php
					$file = isset( $installed[ $slug ] ) ? $installed[ $slug ] : '';
					if ( $file && is_plugin_active( $file ) ) {
						esc_html_e( 'Active', 'coletivo' );
					} elseif ( $file && current_user_can( 'activate_plugin', $file ) ) {
						$url = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
						echo '<a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Activate', 'coletivo' ) . '</a>';
					} elseif ( ! $file && current_user_can( 'install_plugins' ) ) {
						$url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
						echo '<a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Install', 'coletivo' ) . '</a>';
					}
					?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}
add_action( 'coletivo_more_tabs_details', 'coletivo_recommended_plugins_page' );
