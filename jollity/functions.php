<?php
/**
 * Jollity Education theme bootstrap.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

define( 'JEC_VERSION', '1.0.0' );
define( 'JEC_DIR', get_template_directory() );
define( 'JEC_URI', get_template_directory_uri() );

$jec_includes = array(
	'inc/helpers.php',
	'inc/icons.php',
	'inc/setup.php',
	'inc/customizer.php',
	'inc/post-types.php',
	'inc/meta-boxes.php',
	'inc/template-tags.php',
	'inc/blocks.php',
	'inc/block-render.php',
	'inc/forms.php',
	'inc/seo.php',
	'inc/schema.php',
	'inc/llms.php',
	'inc/demo-import.php',
);

foreach ( $jec_includes as $jec_file ) {
	require_once JEC_DIR . '/' . $jec_file;
}
