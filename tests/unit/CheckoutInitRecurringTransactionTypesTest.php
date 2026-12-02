<?php
/**
 * Tests for the Checkout gateway Init Recurring Transaction Types options.
 *
 * @package WC_Emerchantpay\Tests\Unit
 */

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__, 2 ) . '/includes/class-wc-emerchantpay-checkout.php';

class CheckoutInitRecurringTransactionTypesTest extends TestCase {

	public function test_offers_sale_and_sale3d() {
		$options = $this->get_options();

		$this->assertArrayHasKey( 'sale', $options );
		$this->assertSame( 'Sale', $options['sale'] );
		$this->assertArrayHasKey( 'sale3d', $options );
		$this->assertSame( 'Sale (3D-Secure)', $options['sale3d'] );
	}

	public function test_keeps_existing_options() {
		$options = $this->get_options();

		$this->assertSame( 'Init Recurring Sale', $options['init_recurring_sale'] );
		$this->assertSame( 'Init Recurring Sale (3D-Secure)', $options['init_recurring_sale3d'] );
		$this->assertSame( 'SDD Init Recurring Sale', $options['sdd_init_recurring_sale'] );
		$this->assertSame( 'APPLE_PAY_SALE', $options['apple_pay_sale'] );
		$this->assertSame( 'GOOGLE_PAY_SALE', $options['google_pay_sale'] );
	}

	public function test_option_order() {
		$this->assertSame(
			array(
				'init_recurring_sale',
				'init_recurring_sale3d',
				'sdd_init_recurring_sale',
				'sale',
				'sale3d',
				'apple_pay_sale',
				'google_pay_sale',
			),
			array_keys( $this->get_options() )
		);
	}

	public function test_all_options_are_accepted_recurring_init_types() {
		$accepted = array_merge(
			WC_Emerchantpay_Constants::COMMON_RECURRING_PAYMENT_METHODS,
			WC_Emerchantpay_Constants::WPF_RECURRING_PAYMENT_METHODS,
			WC_Emerchantpay_Constants::RECURRING_METHODS_V2,
			WC_Emerchantpay_Constants::RECURRING_MOBILE_METHODS
		);

		foreach ( array_keys( $this->get_options() ) as $key ) {
			$this->assertTrue( in_array( $key, $accepted, true ), "Unexpected option: $key" );
		}
	}

	private function get_options() {
		$gateway = ( new ReflectionClass( 'WC_Emerchantpay_Checkout' ) )->newInstanceWithoutConstructor();
		$method  = new ReflectionMethod( 'WC_Emerchantpay_Checkout', 'get_wpf_recurring_transaction_types' );
		$method->setAccessible( true );

		return $method->invoke( $gateway );
	}
}
