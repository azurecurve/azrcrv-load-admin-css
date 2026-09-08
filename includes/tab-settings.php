<?php
/*
	settings tab - lets the admin enable/disable and define the custom CSS
	that is injected across every wp-admin page.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoadAdminCSS;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

$settings = get_settings();
?>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_settings" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ); ?>

	<table class="form-table azrcrv-lacss-settings" role="presentation">
		<tbody>
			<tr>
				<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
					<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Enable', 'azrcrv-lacss' ); ?></h2>
				</th>
			</tr>
			<tr>
				<td colspan="2">
					<label for="enable-internal">
						<input name="enable-internal" type="checkbox" id="enable-internal" value="1" <?php checked( 1, (int) $settings['enable']['internal'] ); ?> />
						<?php esc_html_e( 'Enable internal CSS.', 'azrcrv-lacss' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
					<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'CSS', 'azrcrv-lacss' ); ?></h2>
				</th>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Internal CSS', 'azrcrv-lacss' ); ?></th>
				<td>
					<textarea name="css-internal" rows="10" cols="50" id="css-internal" class="large-text code"><?php echo esc_textarea( $settings['css']['internal'] ); ?></textarea>
				</td>
			</tr>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'azrcrv-lacss' ) ); ?>
</form>
