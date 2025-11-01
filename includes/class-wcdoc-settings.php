<?php
/**
 * Settings management class.
 *
 * @package WCDraftOrderControl
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCDOC_Settings class.
 */
class WCDOC_Settings {

	/**
	 * Instance of this class.
	 *
	 * @var WCDOC_Settings
	 */
	protected static $instance = null;

	/**
	 * Option name.
	 *
	 * @var string
	 */
	const OPTION_NAME = 'wcdoc_settings';

	/**
	 * Get instance.
	 *
	 * @return WCDOC_Settings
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
		// Settings loaded via get_option when needed.
	}

	/**
	 * Get all settings.
	 *
	 * @return array
	 */
	public function get_settings() {
		$defaults = $this->get_default_settings();
		$settings = get_option( self::OPTION_NAME, $defaults );

		// Ensure all defaults are present.
		return wp_parse_args( $settings, $defaults );
	}

	/**
	 * Get default settings.
	 *
	 * @return array
	 */
	public function get_default_settings() {
		return array(
			'master_toggle' => true,
			'conditions'   => array(
				'store_api_checkout' => array(
					'enabled' => true,
				),
				'rest_api_v4_error' => array(
					'enabled' => true,
				),
				'rest_api_v3_error' => array(
					'enabled' => true,
				),
				'admin_manual' => array(
					'enabled' => true,
				),
			),
		);
	}

	/**
	 * Save settings.
	 *
	 * @param array $settings Settings to save.
	 * @return bool
	 */
	public function save_settings( $settings ) {
		$sanitized = $this->sanitize_settings( $settings );
		return update_option( self::OPTION_NAME, $sanitized );
	}

	/**
	 * Sanitize settings.
	 *
	 * @param array $settings Raw settings.
	 * @return array Sanitized settings.
	 */
	private function sanitize_settings( $settings ) {
		$defaults = $this->get_default_settings();
		$sanitized = array();

		// Master toggle.
		$sanitized['master_toggle'] = isset( $settings['master_toggle'] ) ? (bool) $settings['master_toggle'] : $defaults['master_toggle'];

		// Conditions.
		$sanitized['conditions'] = array();
		$valid_conditions = array( 'store_api_checkout', 'rest_api_v4_error', 'rest_api_v3_error', 'admin_manual' );

		foreach ( $valid_conditions as $condition ) {
			if ( ! isset( $settings['conditions'][ $condition ] ) ) {
				$sanitized['conditions'][ $condition ] = $defaults['conditions'][ $condition ];
				continue;
			}

			$condition_settings = $settings['conditions'][ $condition ];

			$sanitized['conditions'][ $condition ] = array(
				'enabled' => isset( $condition_settings['enabled'] ) ? (bool) $condition_settings['enabled'] : $defaults['conditions'][ $condition ]['enabled'],
			);
		}

		return $sanitized;
	}

	/**
	 * Get condition setting.
	 *
	 * @param string $condition Condition key.
	 * @param string $key Setting key (enabled|status).
	 * @return mixed
	 */
	public function get_condition_setting( $condition, $key = null ) {
		$settings = $this->get_settings();

		if ( ! isset( $settings['conditions'][ $condition ] ) ) {
			return null;
		}

		$condition_settings = $settings['conditions'][ $condition ];

		if ( null === $key ) {
			return $condition_settings;
		}

		return isset( $condition_settings[ $key ] ) ? $condition_settings[ $key ] : null;
	}

	/**
	 * Check if master toggle is enabled.
	 *
	 * @return bool
	 */
	public function is_master_toggle_enabled() {
		$settings = $this->get_settings();
		return (bool) $settings['master_toggle'];
	}

	/**
	 * Check if condition is enabled.
	 *
	 * @param string $condition Condition key.
	 * @return bool
	 */
	public function is_condition_enabled( $condition ) {
		if ( ! $this->is_master_toggle_enabled() ) {
			return false;
		}

		return (bool) $this->get_condition_setting( $condition, 'enabled' );
	}

}
