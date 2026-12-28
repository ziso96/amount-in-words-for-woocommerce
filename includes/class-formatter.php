<?php
/**
 * Turns an amount and a currency into words.
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

/**
 * Has no WooCommerce code inside, so it can be tested alone.
 */
final class Formatter {

	/** Unit names. English: one, many, one (minor), many (minor). Azerbaijani: major, minor. */
	private const UNITS = array(
		'en' => array(
			'AZN' => array( 'manat', 'manat', 'qapik', 'qapik' ),
			'USD' => array( 'dollar', 'dollars', 'cent', 'cents' ),
			'EUR' => array( 'euro', 'euros', 'cent', 'cents' ),
			'GBP' => array( 'pound', 'pounds', 'penny', 'pence' ),
			'TRY' => array( 'Turkish lira', 'Turkish lira', 'kurus', 'kurus' ),
			'RUB' => array( 'ruble', 'rubles', 'kopeck', 'kopecks' ),
		),
		'az' => array(
			'AZN' => array( 'manat', 'qəpik' ),
			'USD' => array( 'dollar', 'sent' ),
			'EUR' => array( 'avro', 'sent' ),
			'GBP' => array( 'funt sterlinq', 'pens' ),
			'TRY' => array( 'türk lirəsi', 'quruş' ),
			'RUB' => array( 'rubl', 'qəpik' ),
		),
	);

	/**
	 * Returns the amount in words, or an empty string when it cannot be written correctly.
	 *
	 * @param string $amount     Decimal amount with a dot, for example "12.50".
	 * @param string $currency   ISO currency code.
	 * @param string $language   "az" or "en".
	 * @param bool   $show_zero  Write the minor unit even when it is zero.
	 */
	public static function format( string $amount, string $currency, string $language, bool $show_zero = false ): string {
		// Three-decimal amounts (for example 1.005 KWD) would lose money when written with two decimals.
		if ( ! preg_match( '/^(\d{1,15})(?:\.(\d{1,2})0*)?$/', $amount, $parts ) || ! isset( self::UNITS[ $language ] ) ) {
			return '';
		}
		$whole = (int) $parts[1];
		$cents = (int) str_pad( $parts[2] ?? '', 2, '0' );
		$units = self::UNITS[ $language ][ $currency ] ?? null;

		if ( null === $units ) {
			// Unknown currency: "One hundred KZT 50/100", as it is written on cheques.
			$words = 'az' === $language ? Azerbaijani_Words::convert( $whole ) : English_Words::convert( $whole );
			$text  = $words . ' ' . $currency . ( $cents || $show_zero ? sprintf( ' %02d/100', $cents ) : '' );
		} elseif ( 'az' === $language ) {
			$text = Azerbaijani_Words::money( sprintf( '%d.%02d', $whole, $cents ), $units[0], $units[1], $show_zero );
		} else {
			$text = English_Words::convert( $whole ) . ' ' . $units[ 1 === $whole ? 0 : 1 ];
			if ( $cents || $show_zero ) {
				$text .= ' and ' . English_Words::convert( $cents ) . ' ' . $units[ 1 === $cents ? 2 : 3 ];
			}
		}

		return 'az' === $language ? Azerbaijani_Words::capitalizeFirst( $text ) : ucfirst( $text );
	}
}
