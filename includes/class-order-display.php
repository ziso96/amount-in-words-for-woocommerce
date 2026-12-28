<?php
/**
 * Shows the words on orders.
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

/**
 * One filter covers the thank-you page, My account and every order email.
 */
final class Order_Display {

	/** Adds the hooks. */
	public static function register(): void {
		if ( Settings::is_on( 'aiw_customer', 'yes' ) ) {
			add_filter( 'woocommerce_get_order_item_totals', array( self::class, 'add_row' ), 20, 2 );
		}
		if ( Settings::is_on( 'aiw_admin', 'yes' ) ) {
			add_action( 'woocommerce_admin_order_totals_after_total', array( self::class, 'admin_row' ) );
		}
	}

	/**
	 * The order total in words. Refunds are subtracted, because WooCommerce shows the total this way too.
	 *
	 * @param \WC_Abstract_Order $order Order.
	 */
	public static function words( $order ): string {
		$total = (float) $order->get_total();
		if ( is_callable( array( $order, 'get_total_refunded' ) ) ) {
			$total -= (float) $order->get_total_refunded();
		}
		$words = Formatter::format(
			number_format( $total, max( 2, wc_get_price_decimals() ), '.', '' ),
			$order->get_currency(),
			Settings::language(),
			Settings::is_on( 'aiw_show_zero', 'no' )
		);
		/**
		 * Lets other code change the text.
		 *
		 * @param string    $words Text, empty when the amount cannot be written.
		 * @param \WC_Order $order Order.
		 */
		return (string) apply_filters( 'aiw_order_total_words', $words, $order );
	}

	/**
	 * Adds the row right after the order total.
	 *
	 * @param array     $rows  Total rows.
	 * @param \WC_Order $order Order.
	 */
	public static function add_row( $rows, $order ): array {
		$rows  = (array) $rows;
		$words = self::words( $order );
		if ( '' === $words ) {
			return $rows;
		}
		$row      = array(
			'aiw_words' => array(
				'label' => __( 'Amount in words:', 'amount-in-words-for-woocommerce' ),
				'value' => '<span lang="' . esc_attr( Settings::language() ) . '">' . esc_html( $words ) . '</span>',
			),
		);
		$position = array_search( 'order_total', array_keys( $rows ), true );
		$position = false === $position ? count( $rows ) : $position + 1;
		return array_slice( $rows, 0, $position, true ) + $row + array_slice( $rows, $position, null, true );
	}

	/**
	 * Prints the row on the admin order screen.
	 *
	 * @param int $order_id Order id.
	 */
	public static function admin_row( $order_id ): void {
		$order = wc_get_order( $order_id );
		$words = $order ? self::words( $order ) : '';
		if ( '' !== $words ) {
			printf(
				'<tr><td class="label">%s</td><td width="1%%"></td><td class="total" lang="%s">%s</td></tr>',
				esc_html__( 'Amount in words:', 'amount-in-words-for-woocommerce' ),
				esc_attr( Settings::language() ),
				esc_html( $words )
			);
		}
	}
}
