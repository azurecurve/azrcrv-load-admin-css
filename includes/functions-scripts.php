<?php
/*
	admin script/style enqueue functions.

	This plugin has two separate concerns here:
	 - the tabbed-settings-page CSS/JS (azrcrv-ui-tabs component, plugin
	   index grid, donate button), which is only needed on this plugin's
	   own admin page or the shared azurecurve cross-plugin menu page; and
	 - the admin-wide custom CSS the plugin exists to inject, which (by
	   design) is added on every wp-admin page, not just this plugin's own
	   settings screen.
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
 * Enqueue admin CSS/JS.
 */
function enqueue_admin_assets( $hook ) {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page identifier, not a state-changing action.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	// Tabbed-settings-page assets: only on this plugin's own admin page or
	// the shared azurecurve cross-plugin menu page.
	if ( PLUGIN_HYPHEN === $page || 'azrcrv-plugin-menu' === $page ) {

		wp_enqueue_style(
			PLUGIN_HYPHEN . '-admin-standard',
			plugins_url( 'assets/css/admin-standard.css', PLUGIN_FILE ),
			array(),
			'2.0.0'
		);

		wp_enqueue_style(
			PLUGIN_HYPHEN . '-admin-pluginmenu',
			plugins_url( 'assets/css/admin-pluginmenu.css', PLUGIN_FILE ),
			array(),
			'2.0.0'
		);

		wp_enqueue_style(
			PLUGIN_HYPHEN . '-admin',
			plugins_url( 'assets/css/admin.css', PLUGIN_FILE ),
			array( PLUGIN_HYPHEN . '-admin-standard' ),
			'2.0.0'
		);

		wp_enqueue_script(
			PLUGIN_HYPHEN . '-admin-standard',
			plugins_url( 'assets/js/admin-standard.js', PLUGIN_FILE ),
			array(),
			'2.0.0',
			true
		);

		wp_enqueue_script(
			PLUGIN_HYPHEN . '-admin',
			plugins_url( 'assets/js/admin.js', PLUGIN_FILE ),
			array( PLUGIN_HYPHEN . '-admin-standard' ),
			'2.0.0',
			true
		);
	}

	// Admin-wide custom CSS: added on every wp-admin page, per the
	// plugin's settings, regardless of which page is currently loaded.
	$settings = get_settings();

	if ( 1 === (int) $settings['enable']['internal'] && strlen( $settings['css']['internal'] ) > 0 ) {

		wp_register_style( PLUGIN_HYPHEN . '-admin-custom-style', plugins_url( 'assets/css/admin-custom.css', PLUGIN_FILE ), array(), '2.0.0' );
		wp_enqueue_style( PLUGIN_HYPHEN . '-admin-custom-style' );

		// The saved CSS is sanitized on save (see
		// sanitize_settings_from_post() in functions-settings.php) and is
		// passed to wp_add_inline_style() as-is here. The pre-2.0.0 plugin
		// ran the CSS through esc_html() at this point, which HTML-entity-
		// encodes characters like <, >, and & - corrupting any legitimate
		// CSS containing them (e.g. `content: "<";`) since this is being
		// output as literal CSS text, not HTML.
		wp_add_inline_style( PLUGIN_HYPHEN . '-admin-custom-style', $settings['css']['internal'] );
	}
}
