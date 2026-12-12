<?php
/**
 * Plugin Name:       My Awesome Doohickey
 * Plugin URI:        https://example.com
 * Description:       Starter standalone extension plugin ("Doohickey") for {eac}Doojigger.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      8.2
 * Author:            Your Name
 * License:           GPL-2.0-or-later
 * Text Domain:       my-awesome-doohickey
 *
 * @package MyAwesomeDoohickey
 */

namespace MyAwesomeNamespace;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Registers this plugin's `/extensions` directory with {eac}Doojigger.
 *
 * Why package as a Doohickey?
 * Dropping extensions directly into {eac}Doojigger's folder risks losing them
 * when {eac}Doojigger updates. Packaging your extension as its own plugin keeps
 * your custom code safe across parent plugin and theme updates.
 *
 * @since 1.0.0
 */
final class MyAwesomeDoohickey {

	/**
	 * Hooks into {eac}Doojigger's extension loader.
	 */
	public function __construct()
	{
		add_filter( 'eacDoojigger_load_extensions', [ $this, 'register_extension_directory' ] );
	}

	/**
	 * Appends this plugin's `/extensions` path to {eac}Doojigger's scan list.
	 *
	 * @param array<string, array<int, string>> $extension_directories Registered extension paths keyed by plugin basename.
	 * @return array<string, array<int, string>> Modified array including this Doohickey's directory.
	 */
	public function register_extension_directory( array $extension_directories ): array
	{
		$extension_directories[ plugin_basename( __FILE__ ) ] = [ plugin_dir_path( __FILE__ ) ];

		return $extension_directories;
	}
}

new MyAwesomeDoohickey();
