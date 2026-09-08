<?php
/*
	settings functions - the plugin's settings are stored as a single
	option, shaped as:

	array(
		'enable' => array(
			'internal' => 1,
		),
		'css'    => array(
			'internal' => '',
		),
	)

	The 'enable'/'css' values are kept nested under an 'internal' key -
	rather than flattened to simple 'enable'/'css' values - so that any
	site already storing settings in this shape (every site running the
	pre-2.0.0 plugin) keeps working without a migration step.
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

/**
 * Render the admin page (Settings/Instructions/Other Plugins, in tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-lacss' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-lacss' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-lacss' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values - unchanged from the pre-2.0.0
 * plugin, so upgrading keeps the same default of internal CSS enabled with
 * no CSS entered.
 */
function get_builtin_settings() {
	return array(
		'enable' => array(
			'internal' => 1,
		),
		'css'    => array(
			'internal' => '',
		),
	);
}

/**
 * Recursively merge a settings array over the built-in defaults, so every
 * key (including nested ones) is always present even for a fresh install -
 * fixes a bug in the pre-2.0.0 plugin where a fresh install's un-set option
 * (get_option() returning false) was used directly as if it were an array,
 * producing a PHP fatal error on save (`Cannot use a scalar value as an
 * array`) and PHP warnings when displaying the settings page.
 */
function recursive_parse_args( $args, $defaults ) {
	$new_args = (array) $defaults;

	foreach ( (array) $args as $key => $value ) {
		if ( is_array( $value ) && isset( $new_args[ $key ] ) && is_array( $new_args[ $key ] ) ) {
			$new_args[ $key ] = recursive_parse_args( $value, $new_args[ $key ] );
		} else {
			$new_args[ $key ] = $value;
		}
	}

	return $new_args;
}

/**
 * Get the saved settings, merged over the built-in defaults so every key is
 * always present even for a fresh install.
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return recursive_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 * $post_data is expected to already have been passed through wp_unslash().
 */
function sanitize_settings_from_post( $post_data ) {

	return array(
		'enable' => array(
			'internal' => isset( $post_data['enable-internal'] ) ? 1 : 0,
		),
		'css'    => array(
			'internal' => isset( $post_data['css-internal'] ) ? sanitize_textarea_field( $post_data['css-internal'] ) : '',
		),
	);
}

/**
 * Handle the "Save Settings" form on the Settings tab.
 *
 * Fixes two bugs present in the pre-2.0.0 plugin:
 *  - a failed nonce check used to silently do nothing (no wp_die(), no
 *    redirect, no exit) - the admin-post request just ended with an empty
 *    response and no feedback to the user. This now redirects back to the
 *    settings page with an "invalid-nonce" notice, matching every other
 *    azurecurve plugin.
 *  - settings were read with a raw get_option() call with no default,
 *    which is `false` on a never-configured site; the next line then tried
 *    to write into `$options['enable']['internal']` as if it were an array,
 *    causing a PHP fatal error. get_settings() (via recursive_parse_args())
 *    always returns a fully-populated array, so this can no longer happen.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-lacss' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );
