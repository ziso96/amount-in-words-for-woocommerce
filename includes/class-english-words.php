<?php
/**
 * English number words.
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

/**
 * Converts whole numbers to English words: 1250 -> "one thousand two hundred fifty".
 */
final class English_Words {

	private const SMALL  = array( '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen' );
	private const TENS   = array( '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety' );
	private const SCALES = array(
		1000000000000000 => 'quadrillion',
		1000000000000    => 'trillion',
		1000000000       => 'billion',
		1000000          => 'million',
		1000             => 'thousand',
	);

	/**
	 * Converts a number that is zero or larger.
	 *
	 * @param int $number Whole number.
	 */
	public static function convert( int $number ): string {
		if ( 0 === $number ) {
			return 'zero';
		}
		$words = array();
		foreach ( self::SCALES as $unit => $name ) {
			if ( $number >= $unit ) {
				$words[] = self::convert( intdiv( $number, $unit ) ) . ' ' . $name;
				$number %= $unit;
			}
		}
		if ( $number >= 100 ) {
			$words[] = self::SMALL[ intdiv( $number, 100 ) ] . ' hundred';
			$number %= 100;
		}
		if ( $number >= 20 ) {
			$words[] = self::TENS[ intdiv( $number, 10 ) ] . ( $number % 10 ? '-' . self::SMALL[ $number % 10 ] : '' );
		} elseif ( $number > 0 ) {
			$words[] = self::SMALL[ $number ];
		}
		return implode( ' ', $words );
	}
}
