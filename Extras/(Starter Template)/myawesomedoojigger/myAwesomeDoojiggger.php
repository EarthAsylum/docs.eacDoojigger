<?php
/**
 * myAwesomeDoojigger Plugin loader
 *
 * Plugin Name:       My Awesome Doojigger
 * Plugin URI:        https://example.com
 * Description:       Starter standalone plugin ("Doojigger").
 * Version:           1.0.0
 * Requires at least: 5.9
 * Requires PHP:      8.2
 * Author:            Your Name
 * License:           GPLv3 or later
 * License URI:       https://www.gnu.org/licenses/gpl.html
 * Text Domain:       myawesomedoojigger
 *
 * @package myAwesomeDoojigger
 */

/*
 * 	                                    												/ abstract_frontend.class.php \
 *	myAwesomeDoojigger.php -> myAwesomeDoojigger.class.php - abstract_context.class.php -             or                - abstract_core.class.php = object of class myAwesomeDoojigger
 *	                                    												\ abstract_backend.class.php  /
 */

namespace myAwesomeNamespace
{
	defined( 'ABSPATH' ) or exit;

	/**
	 * loader/initialization class
	 */
	class myAwesomeDoojigger
	{
		// required for all derivative plugins, loads the plugin based on $plugin_detail
		use \EarthAsylumConsulting\Traits\plugin_loader;

		/**
		 * @var array $plugin_detail
		 * 	'PluginFile' 	- the file path to this file (__FILE__)
		 * 	'NameSpace' 	- the root namespace of our plugin class (__NAMESPACE__)
		 * 	'PluginClass' 	- the full classname of our plugin (to instantiate)
		 */
		protected static $plugin_detail =
			[
				'PluginFile'		=> __FILE__,
				'NameSpace'			=> __NAMESPACE__,
				'PluginClass'		=> __NAMESPACE__.'\\Plugin\\myAwesomeDoojigger',
			];
	} // myAwesomeDoojigger
} // namespace


namespace // global scope
{
	defined( 'ABSPATH' ) or exit;

	/**
	 * Run the plugin loader - only for code files
	 */
 	\myAwesomeNamespace\myAwesomeDoojigger::loadPlugin(true);
}
