<?php

defined( 'ABSPATH' ) || exit;

/**
 * Storage: which roles each payment gateway / shipping method instance is
 * hidden from.
 *
 * Option 'wmpsr_settings':
 * [
 *   'payment'  => [ 'cod' => [ 'wholesale_customer', 'guest' ], ... ],
 *   'shipping' => [ '3'   => [ 'guest' ], ... ], // keyed by shipping instance id
 * ]
 */
class WMPSR_Settings {

	const OPTION = 'wmpsr_settings';

	public static function get_settings() {

		$settings = get_option( self::OPTION, array() );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		return wp_parse_args( $settings, array(
			'payment'  => array(),
			'shipping' => array(),
		) );
	}

	public static function get_hidden_roles_for_gateway( $gateway_id ) {
		$settings = self::get_settings();
		return isset( $settings['payment'][ $gateway_id ] ) ? (array) $settings['payment'][ $gateway_id ] : array();
	}

	public static function get_hidden_roles_for_shipping_instance( $instance_id ) {
		$settings = self::get_settings();
		return isset( $settings['shipping'][ $instance_id ] ) ? (array) $settings['shipping'][ $instance_id ] : array();
	}

	/**
	 * Save the matrix from raw $_POST arrays:
	 * payment[gateway_id][] = role, shipping[instance_id][] = role.
	 */
	public static function save_settings( $raw_payment, $raw_shipping ) {

		$valid_roles = array_keys( self::get_role_choices() );
		$clean       = array( 'payment' => array(), 'shipping' => array() );

		if ( is_array( $raw_payment ) ) {
			foreach ( $raw_payment as $gateway_id => $roles ) {
				$gateway_id = sanitize_key( $gateway_id );
				$roles      = array_values( array_intersect( array_map( 'sanitize_key', (array) $roles ), $valid_roles ) );
				if ( ! empty( $roles ) ) {
					$clean['payment'][ $gateway_id ] = $roles;
				}
			}
		}

		if ( is_array( $raw_shipping ) ) {
			foreach ( $raw_shipping as $instance_id => $roles ) {
				$instance_id = (string) absint( $instance_id );
				$roles       = array_values( array_intersect( array_map( 'sanitize_key', (array) $roles ), $valid_roles ) );
				if ( ! empty( $roles ) ) {
					$clean['shipping'][ $instance_id ] = $roles;
				}
			}
		}

		update_option( self::OPTION, $clean, false );

		// Shipping rates already worked out for open carts are cached by
		// WooCommerce; start a new cache version so the new rules apply on
		// the next page load rather than after the cart next changes.
		if ( class_exists( 'WC_Cache_Helper' ) ) {
			WC_Cache_Helper::get_transient_version( 'shipping', true );
		}
	}

	public static function get_role_choices() {

		$choices = array();

		if ( function_exists( 'wp_roles' ) ) {
			foreach ( wp_roles()->roles as $key => $role ) {
				$choices[ $key ] = translate_user_role( $role['name'] );
			}
		}

		$choices['guest'] = __( 'Guest (not logged in)', 'hide-payment-and-shipping-methods-for-woocommerce' );

		return $choices;
	}

	public static function get_current_user_roles() {

		if ( ! is_user_logged_in() ) {
			return array( 'guest' );
		}

		$user = wp_get_current_user();

		return ! empty( $user->roles ) ? array_values( $user->roles ) : array();
	}

	/**
	 * Does a hidden-roles list match the current visitor?
	 */
	public static function is_hidden_for_current_user( $hidden_roles ) {

		if ( empty( $hidden_roles ) ) {
			return false;
		}

		return (bool) array_intersect( (array) $hidden_roles, self::get_current_user_roles() );
	}

	/**
	 * All shipping method instances across zones, labelled for the admin UI.
	 *
	 * @return array instance_id => "Zone — Method title"
	 */
	public static function get_shipping_instances() {

		$instances = array();

		if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
			return $instances;
		}

		$zones = WC_Shipping_Zones::get_zones();

		// "Rest of the world" zone (id 0).
		$zones[] = array(
			'zone_id'          => 0,
			'zone_name'        => __( 'Locations not covered by your other zones', 'hide-payment-and-shipping-methods-for-woocommerce' ),
			'shipping_methods' => ( new WC_Shipping_Zone( 0 ) )->get_shipping_methods(),
		);

		foreach ( $zones as $zone ) {

			$zone_name = isset( $zone['zone_name'] ) ? $zone['zone_name'] : '';
			$methods   = isset( $zone['shipping_methods'] ) ? $zone['shipping_methods'] : array();

			foreach ( $methods as $method ) {
				$instances[ (string) $method->get_instance_id() ] = sprintf(
					'%1$s — %2$s',
					$zone_name,
					$method->get_title()
				);
			}
		}

		return $instances;
	}
}
