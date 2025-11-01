<?php
/**
 * Draft order interception controller.
 *
 * @package WCDraftOrderControl
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCDOC_Controller class.
 */
class WCDOC_Controller {

	/**
	 * Instance of this class.
	 *
	 * @var WCDOC_Controller
	 */
	protected static $instance = null;

	/**
	 * Settings instance.
	 *
	 * @var WCDOC_Settings
	 */
	protected $settings;

	/**
	 * Get instance.
	 *
	 * @return WCDOC_Controller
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
		$this->settings = WCDOC_Settings::instance();
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		// Intercept before save for Store API (needs to modify status, can't delete).
		add_action( 'woocommerce_before_order_object_save', array( $this, 'intercept_order_before_save' ), 5, 1 );
		// Intercept after save to delete orders for admin and REST API cases.
		add_action( 'woocommerce_new_order', array( $this, 'intercept_order_after_save' ), 10, 1 );
	}

	/**
	 * Intercept order after save to delete draft orders.
	 *
	 * @param WC_Order $order Order object.
	 */
	public function intercept_order_after_save( $order_id ) {
		// Get order object.
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}

		$created_via = $order->get_created_via();
		$status       = $order->get_status();

		// Store API checkout is handled in before_save (can't delete as checkout depends on order).
		// Admin manual order.
		if ( 'admin' === $created_via && 'auto-draft' === $status ) {
			if ( $this->settings->is_condition_enabled( 'admin_manual' ) ) {
				// Delete the draft order entirely.
				wp_delete_post( $order_id, true );
				return;
			}
		}

		// REST API error recovery.
		if ( 'rest-api' === $created_via && 'checkout-draft' === $status ) {
			// Check order age - if very recent, likely from error recovery.
			$date_created = $order->get_date_created();
			if ( $date_created && ( time() - $date_created->getTimestamp() ) < 120 ) {
				// Try v4 first, then v3.
				if ( $this->settings->is_condition_enabled( 'rest_api_v4_error' ) ) {
					wp_delete_post( $order_id, true );
					return;
				} elseif ( $this->settings->is_condition_enabled( 'rest_api_v3_error' ) ) {
					wp_delete_post( $order_id, true );
					return;
				}
			}
		}
	}

	/**
	 * Intercept order before save to modify status (fallback for Store API).
	 * 
	 * Note: For Store API, we need to intercept before save to prevent the order
	 * from being created in the first place, as the checkout flow depends on it.
	 * We'll change status to pending instead of deleting.
	 *
	 * @param WC_Order $order Order object.
	 */
	public function intercept_order_before_save( $order ) {
		$created_via = $order->get_created_via();
		$status       = $order->get_status( 'edit' );

		// Store API checkout - change to pending (can't delete as checkout depends on order).
		if ( 'store-api' === $created_via && 'checkout-draft' === $status ) {
			if ( $this->settings->is_condition_enabled( 'store_api_checkout' ) ) {
				$order->set_status( 'pending' );
			}
			return;
		}

		// Admin manual order - can be prevented entirely via after_save hook.
		// REST API error recovery - can be prevented entirely via after_save hook.
	}
}

