<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-lacss' ); ?></h2>

<p><?php esc_html_e( 'This plugin lets you change the styling of your admin dashboard with custom CSS.', 'azrcrv-lacss' ); ?></p>

<ol>
	<li><?php esc_html_e( 'Open the Settings tab and make sure "Enable internal CSS" is ticked.', 'azrcrv-lacss' ); ?></li>
	<li><?php esc_html_e( 'Enter your custom CSS in the Internal CSS field.', 'azrcrv-lacss' ); ?></li>
	<li><?php esc_html_e( 'Save the settings; the CSS is applied immediately across every page of your admin dashboard.', 'azrcrv-lacss' ); ?></li>
</ol>

<h3><?php esc_html_e( 'Example', 'azrcrv-lacss' ); ?></h3>
<p><?php esc_html_e( 'An example piece of CSS for changing the font size of the standard ClassicPress admin textarea is:', 'azrcrv-lacss' ); ?></p>
<pre><code>textarea.large-text{
	font-size: 1.33em;
}</code></pre>

<p><?php esc_html_e( 'This plugin is multisite compatible, with settings maintained on a per-site basis.', 'azrcrv-lacss' ); ?></p>
