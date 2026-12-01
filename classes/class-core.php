<?php
namespace monnify\tec\classes;

/**
 * This class loads the other classes and function files
 *
 * @package monnify-tec-integration
 */
class Core {

	/**
	 * Holds class instance
	 *
	 * @var object \monnify\tec\classes\Core()
	 */
	protected static $instance = null;

	/**
	 * @var object \monnify\tec\classes\Setup();
	 */
	public $setup;

	/**
	 * @var object \monnify\tec\classes\Provider();
	 */
	public $provider;

	/**
	 * Constructor
	 */
	public function __construct() {
		// Plugins load in alphabetical order, so Event Tickets may not be loaded yet
		// at this point. Check for it once all plugins have loaded.
		add_action( 'plugins_loaded', array( $this, 'maybe_load_classes' ) );
	}

	/**
	 * Loads the plugin classes if Event Tickets is available.
	 */
	public function maybe_load_classes() {
		if ( class_exists( 'Tribe__Tickets__Main' ) ) {
			add_action( 'init', array( $this, 'load_classes' ) );
			return;
		}

		add_action( 'admin_notices', array( $this, 'render_missing_dependencies_notice' ) );
	}

	/**
	 * Explains why the plugin is inactive when Event Tickets is not available.
	 */
	public function render_missing_dependencies_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'Monnify for The Events Calendar needs The Events Calendar and Event Tickets to be installed and active.', 'monnify-for-the-events-calendar' )
		);
	}

	/**
	 * Return an instance of this class.
	 *
	 * @return    object \monnify\tec\classes\Core()    A single instance of this class.
	 */
	public static function get_instance() {
		if ( null == self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Loads the variable classes and the static classes.
	 */
	public function load_classes() {
		if ( function_exists( 'tribe' ) ) {
			require_once( MNFY_TEC_PATH . '/classes/class-setup.php' );
			$this->setup = Setup::get_instance();

			require_once( MNFY_TEC_PATH . '/classes/class-provider.php' );
			$this->provider = new Provider( tribe() );
			$this->provider->register();
		}
	}
}
