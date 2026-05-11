<?php
/**
 * Plugin Name: Author Slug Remover
 * Description: Remove the default /author/ base from WordPress author archive URLs.
 * Version: 0.1.0
 * Author: Armando Caballero
 * Author URI: https://armandi.es
 * Text Domain: author-slug-remover
 * Domain Path: /languages
 * License: GPL-2.0-or-later
 * Requires at least: 6.2
 * Requires PHP: 7.4
 *
 * @package AuthorSlugRemover
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AUTHOR_SLUG_REMOVER_VERSION', '0.1.0' );
define( 'AUTHOR_SLUG_REMOVER_FILE', __FILE__ );
define( 'AUTHOR_SLUG_REMOVER_PATH', plugin_dir_path( __FILE__ ) );
define( 'AUTHOR_SLUG_REMOVER_URL', plugin_dir_url( __FILE__ ) );

require_once AUTHOR_SLUG_REMOVER_PATH . 'includes/class-author-slug-remover.php';

/**
 * Bootstrap the plugin instance.
 *
 * @return Author_Slug_Remover
 */
function author_slug_remover() {
	static $plugin = null;

	if ( null === $plugin ) {
		$plugin = new Author_Slug_Remover();
	}

	return $plugin;
}

register_activation_hook( __FILE__, array( 'Author_Slug_Remover', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Author_Slug_Remover', 'deactivate' ) );

author_slug_remover()->run();
