<?php

defined( 'ABSPATH' ) || exit;

class WMPSR_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_save' ) );
	}

	public function add_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Payment & Shipping by Role', 'hide-payment-and-shipping-methods-for-woocommerce' ),
			__( 'Payment & Shipping by Role', 'hide-payment-and-shipping-methods-for-woocommerce' ),
			'manage_woocommerce',
			'hide-payment-and-shipping-methods-for-woocommerce',
			array( $this, 'render_page' )
		);
	}

	protected function page_url( $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => 'hide-payment-and-shipping-methods-for-woocommerce' ), $args ), admin_url( 'admin.php' ) );
	}

	public function render_page() {

		$settings = WMPSR_Settings::get_settings();
		$roles    = WMPSR_Settings::get_role_choices();

		$gateways = WC()->payment_gateways ? WC()->payment_gateways->payment_gateways() : array();

		// Only show gateways that are enabled in WooCommerce.
		$gateways = array_filter( $gateways, function ( $gateway ) {
			return 'yes' === $gateway->enabled;
		} );

		$shipping_instances = WMPSR_Settings::get_shipping_instances();
		$select_size        = min( max( count( $roles ), 4 ), 10 );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'WMGRs Hide Payment & Shipping Methods by User Role', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></h1>

			<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></p></div>
			<?php endif; ?>

			<p class="description">
				<?php esc_html_e( 'Select the roles a method should be HIDDEN from. Leave empty to show it to everyone. Hold Ctrl/Cmd to select several roles.', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?>
			</p>

			<form method="post">
				<?php wp_nonce_field( 'wmpsr_save' ); ?>
				<input type="hidden" name="wmpsr_action" value="save">

				<h2><?php esc_html_e( 'Payment methods', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></h2>

				<table class="widefat striped" style="max-width:760px;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Payment method', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Hidden from roles', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php if ( empty( $gateways ) ) : ?>
						<tr><td colspan="2"><?php esc_html_e( 'No enabled payment gateways found.', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></td></tr>
					<?php else : ?>
						<?php foreach ( $gateways as $gateway_id => $gateway ) : ?>
							<?php $hidden = isset( $settings['payment'][ $gateway_id ] ) ? (array) $settings['payment'][ $gateway_id ] : array(); ?>
							<tr>
								<td><strong><?php echo esc_html( $gateway->get_title() ); ?></strong> <code><?php echo esc_html( $gateway_id ); ?></code></td>
								<td>
									<select name="payment[<?php echo esc_attr( $gateway_id ); ?>][]" multiple size="<?php echo esc_attr( $select_size ); ?>" style="min-width:260px;">
										<?php foreach ( $roles as $role_key => $role_label ) : ?>
											<option value="<?php echo esc_attr( $role_key ); ?>" <?php echo in_array( $role_key, $hidden, true ) ? 'selected' : ''; ?>>
												<?php echo esc_html( $role_label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
					</tbody>
				</table>

				<h2 style="margin-top:2em;"><?php esc_html_e( 'Shipping methods', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></h2>

				<table class="widefat striped" style="max-width:760px;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Shipping method (zone)', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Hidden from roles', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php if ( empty( $shipping_instances ) ) : ?>
						<tr><td colspan="2">
							<?php esc_html_e( 'No shipping methods found — set up shipping zones under WooCommerce → Settings → Shipping first.', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?>
						</td></tr>
					<?php else : ?>
						<?php foreach ( $shipping_instances as $instance_id => $label ) : ?>
							<?php $hidden = isset( $settings['shipping'][ $instance_id ] ) ? (array) $settings['shipping'][ $instance_id ] : array(); ?>
							<tr>
								<td><strong><?php echo esc_html( $label ); ?></strong></td>
								<td>
									<select name="shipping[<?php echo esc_attr( $instance_id ); ?>][]" multiple size="<?php echo esc_attr( $select_size ); ?>" style="min-width:260px;">
										<?php foreach ( $roles as $role_key => $role_label ) : ?>
											<option value="<?php echo esc_attr( $role_key ); ?>" <?php echo in_array( $role_key, $hidden, true ) ? 'selected' : ''; ?>>
												<?php echo esc_html( $role_label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
					</tbody>
				</table>

				<p class="submit">
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Settings', 'hide-payment-and-shipping-methods-for-woocommerce' ); ?></button>
				</p>
			</form>
		</div>
		<?php
	}

	public function handle_save() {

		if ( ! isset( $_POST['wmpsr_action'] ) || 'save' !== sanitize_key( wp_unslash( $_POST['wmpsr_action'] ) ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		check_admin_referer( 'wmpsr_save' );

		WMPSR_Settings::save_settings(
			isset( $_POST['payment'] ) ? map_deep( (array) wp_unslash( $_POST['payment'] ), 'sanitize_key' ) : array(),
			isset( $_POST['shipping'] ) ? map_deep( (array) wp_unslash( $_POST['shipping'] ), 'sanitize_key' ) : array()
		);

		wp_safe_redirect( $this->page_url( array( 'saved' => 1 ) ) );
		exit;
	}
}
