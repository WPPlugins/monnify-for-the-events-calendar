<?php
/**
 * Handles registering and setup for assets on Tickets Commerce.
 *
 * @package monnify\tec\classes
 */
namespace monnify\tec\classes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TEC\Tickets\Commerce\Checkout;

/**
 * Class Assets
 *
 * @package monnify\tec\classes
 */
class Assets extends \tad_DI52_ServiceProvider {

	/**
	 * Binds and sets up implementations.
	 */
	public function register() {
		$plugin = \Tribe__Tickets__Main::instance();

		require_once( MNFY_TEC_PATH . '/classes/REST/Order_Endpoint.php' );

		// Only loaded on the Event Tickets payments settings screen, not on every admin page.
		tribe_asset(
			$plugin,
			'tec-tickets-commerce-gateway-monnify-global-admin-styles',
			MNFY_TEC_URL . 'assets/css/admin-settings.css',
			array(),
			'admin_enqueue_scripts',
			array(
				'conditionals' => array( $this, 'should_enqueue_admin_styles' ),
			)
		);

		tribe_asset(
			$plugin,
			'tec-tickets-commerce-gateway-monnify-checkout',
			MNFY_TEC_URL . 'assets/js/checkout.js',
			array(
				'jquery',
				'tribe-common',
				'tribe-tickets-loader',
				'tribe-tickets-commerce-js',
				'tribe-tickets-commerce-notice-js',
				'tribe-tickets-commerce-base-gateway-checkout-toggler',
			),
			'tec-tickets-commerce-checkout-shortcode-assets',
			array(
				'groups'       => array(
					'tec-tickets-commerce-gateway-monnify',
				),
				'conditionals' => array( $this, 'should_enqueue_assets' ),
				'localize'     => array(
					'name' => 'tecTicketsMonnifyCheckout',
					'data' => array(
						'orderEndpoint' => tribe( \monnify\tec\classes\REST\Order_Endpoint::class )->get_route_url(),
						'errorMessages' => array(
							'name'          => esc_html__( 'Name is required', 'monnify-for-the-events-calendar' ),
							'email_address' => esc_html__( 'A valid email address is required', 'monnify-for-the-events-calendar' ),
							'connection'    => esc_html__( 'An error has occurred, please refresh the page and try again.', 'monnify-for-the-events-calendar' ),
							'createOrder'   => esc_html__( 'There was an error creating your order, please try again or contact the website administrator for assistance.', 'monnify-for-the-events-calendar' ),
						),
					),
				),
			)
		);
	}

	/**
	 * Define if the assets for Monnify should be enqueued or not.
	 *
	 * @return bool
	 */
	public function should_enqueue_assets() {
		return tribe( Checkout::class )->is_current_page() && tribe( Gateway::class )->is_enabled() && tribe( Gateway::class )->is_active();
	}

	/**
	 * Define if the admin styles for Monnify should be enqueued: only on the
	 * Event Tickets payments settings screen, including the Monnify section.
	 *
	 * @return bool
	 */
	public function should_enqueue_admin_styles() {
		// Read-only check of which admin screen is open; no data is changed, so no nonce applies.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( 'tec-tickets-settings' !== $page ) {
			return false;
		}

		return 'payments' === $tab || false !== strpos( $tab, 'monnify' );
	}
}
