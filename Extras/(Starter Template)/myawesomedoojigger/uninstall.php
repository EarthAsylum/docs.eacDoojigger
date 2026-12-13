<?php
/**
 * myAwesomeDoojigger Plugin uninstaller
 *
 * @package myAwesomeDoojigger
 */


namespace myAwesomeNamespace\uninstall;

defined( 'WP_UNINSTALL_PLUGIN' ) or exit;

class myAwesomeDoojigger
{
	use \EarthAsylumConsulting\Traits\plugin_uninstall;
}
myAwesomeDoojigger::uninstall();
