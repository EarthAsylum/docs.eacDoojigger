<?php
/**
 * Core Extension Class ("Doololly") loaded automatically by {eac}Doojigger.
 *
 * Once registered via `eacDoojigger_load_extensions`, {eac}Doojigger instantiates
 * this class and wires up its settings tab, options storage, and helper methods.
 *
 * @package    MyAwesomeDoohickey
 * @subpackage Extensions
 * @since      1.0.0
 */

namespace MyAwesomeNamespace\Extensions;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * MyAwesomeDoololly
 *
 * Quickstart Guide:
 * 1. Define your admin settings in `admin_options_settings()`.
 * 2. Read saved values anywhere using `$this->get_option( 'your_field_key' )`.
 * 3. Add frontend/backend hooks inside `initialize()` or `add_actions_and_filters()`.
 */
class MyAwesomeDoololly extends \EarthAsylumConsulting\abstract_extension {

	/**
	 * @var string extension version
	 */
	const VERSION			= '1.0.0';

	/**
	 * @var string to set default tab name
	 */
	const TAB_NAME			= 'My Tab';

	/**
	 * @var string|array|bool to set (or disable) default group display/switch
	 *		false		disable the 'Enabled'' option for this group
	 *		string		the label for the 'Enabled' option
	 *		array		override options for the 'Enabled' option (label,help,title,info, etc.)
	 */
	const ENABLE_OPTION		= true;


	/**
	 * Constructor: Runs when {eac}Doojigger loads extensions.
	 *
	 * Keep heavy logic out of `__construct()`; defer runtime code to `initialize()`
	 * so disabled extensions consume near-zero overhead.
	 *
	 * @param object $plugin Reference to the parent {eac}Doojigger instance.
	 */
	public function __construct( $plugin )
	{
		parent::__construct( $plugin );
	}

	/**
	 * Initializes the extension once {eac}Doojigger confirms it is enabled.
	 *
	 * Use this method for early initialization code (not required).
	 *
	 * @return void
	 */
	public function initialize(): void
	{
		if ( ! parent::initialize() ) return; // disabled

		add_action('admin_init', function()
		{
			// Register plugin options when needed
			$this->add_action( "options_settings_page", array($this, 'admin_options_settings') );
			// Add contextual help
			$this->add_action( 'options_settings_help', array($this, 'admin_options_help') );
		},50);	// <- force tab to the right
	}


	/**
	 * Add filters and actions.
	 *
	 * Use this method to register WordPress actions and filters.
	 *
	 */
	public function addActionsAndFilters()
	{
		// Example: Hook into WordPress only when your custom toggle option is enabled.
		if ( $this->is_option( 'enable_custom_banner' ) ) {
			add_action( 'wp_footer', [ $this, 'render_frontend_banner' ] );
		}
	}

	/**
	 * Registers admin settings fields for this extension's tab.
	 *
	 * {eac}Doojigger automatically renders the form UI, handles nonce verification,
	 * sanitizes inputs based on field `type`, and persists values to the database.
	 *
	 * @return void
	 */
	public function admin_options_settings(): void
	{
		$this->registerExtension( 'My Doololly',
			[
				'enable_custom_banner' => [
					'type'		=> 'checkbox',
					'label'		=> __( 'Enable Frontend Banner', 'my-awesome-doohickey' ),
					'options'	=> ['Enabled'],
					'info'		=> __( 'Displays a custom message in the site footer.', 'my-awesome-doohickey' ),
					'help'		=> '[info] '.__( 'Uses the "wp_footer" action.', 'my-awesome-doohickey' )
				],
				'banner_message'       => [
					'type'		=> 'text',
					'label'		=> __( 'Banner Message', 'my-awesome-doohickey' ),
					'default'	=> __( 'Powered by {eac}Doojigger!', 'my-awesome-doohickey' ),
					'help'		=> __( 'The text to display in the footer.', 'my-awesome-doohickey' )
				],
			]
		);
	}


	/**
	 * Add help tab/content on admin page
	 *
	 */
	public function admin_options_help()
	{
		if ( ! $this->plugin->isSettingsPage(self::TAB_NAME) ) return;

		ob_start();
		?>
			<p>This template can be used to quickly start your first Doololly/Doohickey plugin.</p>
			<p>
				For further, more detailed examples, see
				<a href="https://github.com/EarthAsylum/myAwesomePlugin" target="_blank">myAwesomePlugin</a>.
				and/or the
				<a href="https://github.com/EarthAsylum/docs.eacDoojigger/wiki" target="_blank">{eac}Doojigger Wiki</a> pages.
			</P>
		<?php
		$content = ob_get_clean();

		$this->addPluginHelpTab(
			'My Doololly',			// the left sidebar name
			$content,				// the center help content
		);

		/* right sidebar */
		/*
		$this->addPluginSidebarText( $text );
		$this->addPluginSidebarLink( $text, $href, $title );
		*/
	}


	/**
	 * Example Frontend Action: Outputs the configured banner message.
	 *
	 * Demonstrates reading a saved setting via `$this->get_option()`.
	 *
	 * @return void
	 */
	public function render_frontend_banner(): void
	{
		$message = (string) $this->get_option( 'banner_message', '' );

		if ( '' === $message ) {
			return;
		}

		printf(
			'<div class="my-awesome-banner">%s</div>',
			esc_html( $message )
		);
	}
}

/**
 * return a new instance of this class
 */
return new MyAwesomeDoololly($this);
