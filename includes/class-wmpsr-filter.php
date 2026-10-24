<?php

defined( 'ABSPATH' ) || exit;

/**
 * Storefront enforcement: remove hidden gateways and shipping rates for the
 * current visitor. Both filters are honoured by classic checkout AND the
 * block checkout (Store API).
 */
class WMPSR_Filter {

	public function __construct() {
		add_filter( 'woocommerce_available_payment_gateways', array( $this, 'filter_gateways' ), 20 );
		add_filter( 'woocommerce_package_rates', array( $this, 'filter_shipping_rates' ), 20, 2 );
	}

	/**
	 * Remove payment gateways hidden for the visitor's role.
	 */
	public function filter_gateways( $gateways ) {

		// Leave the admin order-pay and settings screens alone.
		if ( is_admin() && ! wp_doing_ajax() ) {
			return $gateways;
		}

		foreach ( $gateways as $gateway_id => $gateway ) {

			$hidden_roles = WMPSR_Settings::get_hidden_roles_for_gateway( $gateway_id );

			if ( WMPSR_Settings::is_hidden_for_current_user( $hidden_roles ) ) {
				unset( $gateways[ $gateway_id ] );
			}
		}

		return $gateways;
	}

	/**
	 * Remove shipping rates whose zone-method instance is hidden for the
	 * visitor's role.
	 */
	public function filter_shipping_rates( $rates, $package ) {

		foreach ( $rates as $rate_id => $rate ) {

			$instance_id  = (string) $rate->get_instance_id();
			$hidden_roles = WMPSR_Settings::get_hidden_roles_for_shipping_instance( $instance_id );

			if ( WMPSR_Settings::is_hidden_for_current_user( $hidden_roles ) ) {
				unset( $rates[ $rate_id ] );
			}
		}

		return $rates;
	}
}
