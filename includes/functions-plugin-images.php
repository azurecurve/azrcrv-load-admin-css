<?php
/*
	plugin images functions - tell Update Manager where to find this
	plugin's own icon/banner images (assets/images), rather than falling
	back to a generic default. Not present in the pre-2.0.0 plugin.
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
 * Custom plugin image path.
 */
function custom_image_path( $path ) {
	if ( strpos( $path, PLUGIN_SLUG ) !== false ) {
		$path = plugin_dir_path( PLUGIN_FILE ) . 'assets/images';
	}
	return $path;
}

/**
 * Custom plugin image url.
 */
function custom_image_url( $url ) {
	if ( strpos( $url, PLUGIN_SLUG ) !== false ) {
		$url = plugin_dir_url( PLUGIN_FILE ) . 'assets/images';
	}
	return $url;
}
