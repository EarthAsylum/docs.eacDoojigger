<?php
/**
 * myAwesomeDoojigger Plugin
 *
 * @package myAwesomeDoojigger
 * @version		26.1213.1
 */

namespace myAwesomeNamespace\Plugin;

class myAwesomeDoojigger extends \EarthAsylumConsulting\abstract_context
{
	/**
	 * @trait methods for common/standard options
	 */
 	use \EarthAsylumConsulting\Traits\standard_options;

	/**
	 * @trait methods for contextual help tabs
	 */
 	use \EarthAsylumConsulting\Traits\plugin_help;


	/**
	 * constructor method
	 *
	 * Keep heavy logic out of `__construct()`; defer runtime code to `initialize()`.
	 *
	 * @param array plugin header passed from loader script
	 * @return void
	 */
	public function __construct(array $header)
	{
		parent::__construct($header);

		$this->logInfo('version '.$this->getVersion().' '.wp_date('Y-m-d H:i:s',filemtime(__FILE__)),__CLASS__);

		if ($this->is_admin())
		{
			// When this plugin is activated
			register_activation_hook($header['PluginFile'],		array($this, 'admin_plugin_activated') );

			// When this plugin is deactivated
			register_deactivation_hook($header['PluginFile'],	array($this, 'admin_plugin_deactivated') );

			// When this plugin is installed
			$this->add_action( 'version_installed', 			array($this, 'admin_plugin_installed'), 10, 3);

			// When this plugin is updated ('myAwesomeDoojigger_version_updated')
			$this->add_action( 'version_updated', 				array($this, 'admin_plugin_updated'), 10, 3 );
		}
	}


	/**
	 * Called after instantiating and loading extensions
	 *
	 * @return	void
	 */
	public function initialize(): void
	{
		parent::initialize();

		if ($this->is_admin())
		{
			// Register plugin options/fields
			$this->add_action( "options_settings_page", 		array($this, 'admin_options_settings') );

			// Add contextual help
			$this->add_action( 'options_settings_help', 		array($this, 'admin_options_help') );

			// used by optionExport in standard_options trait to process export url (admin_post)
			$this->standard_options('optionExport_action');
 		}
	}


	/**
	 * register options on options_settings_page
	 *
	 * @access public
	 * @return void
	 */
	public function admin_options_settings()
	{
        // from standard_options trait
        $this->registerPluginOptions('plugin_settings',$this->standard_options(
			[
				'siteEnvironment',
				'adminSettingsMenu',
				'uninstallOptions',
				'backupOptions',
				'restoreOptions',
				'optionExport',
				'optionImport'
			]
		));
	}


	/**
	 * Add help tab on admin page
	 *
	 * @return	void
	 */
	public function admin_options_help()
	{
		ob_start();
		?>
			<p>This template can be used to quickly start your first Doojigger plugin.</p>
			<p>
				For further, more detailed examples, see
				<a href="https://github.com/EarthAsylum/myAwesomePlugin" target="_blank">myAwesomePlugin</a>.
				and/or the
				<a href="https://github.com/EarthAsylum/docs.eacDoojigger/wiki" target="_blank">{eac}Doojigger Wiki</a> pages.
			</P>
		<?php
		$content = ob_get_clean();

		//  add a tab - tab_name , content , <details> heading (optional), priority (optional)
		$this->addPluginHelpTab('My Doojigger', $content, ['My Awesome Doojigger','open']);

		// add sidebar text/html
		$this->addPluginSidebarText('<h4>For more information:</h4>');

		// add sidebar link - title , url , tooltip (optional)
		$this->addPluginSidebarLink(
			"<span class='dashicons dashicons-editor-help'></span>Derivatives",
			'https://eacdoojigger.earthasylum.com/derivatives/',
			"Custom Plugin Derivatives"
		);
	}


	/**
	 * Add actions and filters
	 * Called after instantiating, loading extensions and initializing
	 *
	 * @return	void
	 */
	public function addActionsAndFilters(): void
	{
		parent::addActionsAndFilters();
	}


	/**
	 * Add shortcodes
	 * Called after instantiating, loading extensions and initializing
	 *
	 * @return	void
	 */
	public function addShortcodes(): void
	{
		parent::addShortcodes();
	}


	/*
	 *
	 * When this plugin is activated, deactivated, installed, updated
	 *
	 */


	/**
	 * plugin activated
	 *
	 * @param bool $isNetwork true if network activated
	 * @return	void
	 */
	public function admin_plugin_activated(bool $isNetwork=false)
	{
	}


	/**
	 * plugin deactivated
	 *
	 * @param bool $isNetwork true if network activated
	 * @return	void
	 */
	public function admin_plugin_deactivated(bool $isNetwork=false)
	{
	}


	/**
	 * version installed (action {classname}_version_installed)
	 *
	 * May be called more than once on a given site (once as network admin).
	 *
	 * @param	string|null	$curVersion currently installed version number (null)
	 * @param	string		$newVersion version being installed/updated
	 * @param	bool		$asNetworkAdmin running as network admin
	 * @return	void
	 */
	public function admin_plugin_installed($curVersion, $newVersion, $asNetworkAdmin)
	{
	}


	/**
	 * version updated (action {classname}_version_updated)
	 *
	 * May be called more than once on a given site (once as network admin).
	 *
	 * @param	string|null	$curVersion currently installed version number
	 * @param	string		$newVersion version being installed/updated
	 * @param	bool		$asNetworkAdmin running as network admin
	 * @return	void
	 */
	public function admin_plugin_updated($curVersion, $newVersion, $asNetworkAdmin)
	{
	}
}
