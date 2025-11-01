<?php
/**
 * Admin interface class.
 *
 * @package WCDraftOrderControl
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCDOC_Admin class.
 */
class WCDOC_Admin {

	/**
	 * Instance of this class.
	 *
	 * @var WCDOC_Admin
	 */
	protected static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return WCDOC_Admin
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
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
		add_filter( 'plugin_action_links_' . WCDOC_PLUGIN_BASENAME, array( $this, 'add_plugin_action_links' ) );
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_management_page(
			__( 'Draft Order Control', 'draft-order-control' ),
			__( 'Draft Order Control', 'draft-order-control' ),
			'manage_woocommerce',
			'draft-order-control',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( 'tools_page_draft-order-control' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'wcdoc-admin',
			WCDOC_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			WCDOC_VERSION
		);

		wp_enqueue_script(
			'wcdoc-admin',
			WCDOC_PLUGIN_URL . 'admin/js/admin.js',
			array( 'jquery' ),
			WCDOC_VERSION,
			true
		);

	}

	/**
	 * Add plugin action links.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function add_plugin_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			admin_url( 'tools.php?page=draft-order-control' ),
			__( 'Settings', 'draft-order-control' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		// Handle form submission.
		if ( isset( $_POST['wcdoc_save_settings'] ) && check_admin_referer( 'wcdoc_settings', 'wcdoc_settings_nonce' ) ) {
			$this->save_settings();
		}

		$settings = WCDOC_Settings::instance()->get_settings();
		include_once WCDOC_PLUGIN_DIR . 'admin/views/settings-page.php';
	}

	/**
	 * Save settings from form.
	 */
	private function save_settings() {
		// Verify nonce (already checked in render_settings_page, but verify again for safety).
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified in render_settings_page() with check_admin_referer().
		if ( ! isset( $_POST['wcdoc_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wcdoc_settings_nonce'] ) ), 'wcdoc_settings' ) ) {
			return;
		}

		$settings = array();

		// Master toggle.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
		$settings['master_toggle'] = isset( $_POST['master_toggle'] ) ? true : false;

		// Conditions.
		$settings['conditions'] = array();
		$conditions = array( 'store_api_checkout', 'rest_api_v4_error', 'rest_api_v3_error', 'admin_manual' );

		foreach ( $conditions as $condition ) {
			$enabled = false;

			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
			if ( isset( $_POST['conditions'][ $condition ]['enabled'] ) ) {
				$enabled = true;
			}

			$settings['conditions'][ $condition ] = array(
				'enabled' => $enabled,
			);
		}

		// Save settings.
		$result = WCDOC_Settings::instance()->save_settings( $settings );

		if ( $result ) {
			add_settings_error(
				'wcdoc_settings',
				'wcdoc_settings_updated',
				__( 'Settings saved successfully.', 'draft-order-control' ),
				'success'
			);
		} else {
			add_settings_error(
				'wcdoc_settings',
				'wcdoc_settings_error',
				__( 'Error saving settings.', 'draft-order-control' ),
				'error'
			);
		}
	}
}
