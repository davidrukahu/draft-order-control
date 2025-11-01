<?php
/**
 * Main plugin class (extended functionality).
 *
 * @package WCDraftOrderControl
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCDOC_Plugin_Extended class.
 */
class WCDOC_Plugin_Extended {

	/**
	 * Instance of this class.
	 *
	 * @var WCDOC_Plugin_Extended
	 */
	protected static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return WCDOC_Plugin_Extended
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		// This class can be extended for additional functionality.
	}
}
