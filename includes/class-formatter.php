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

	/** Unit names. English: one, many, one (minor), many (minor). Azerbaijani: major, minor. Russian: forms for 1, 2 and 5. */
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
		'ru' => array(
			'AZN' => array( array( 'манат', 'маната', 'манатов' ), array( 'гяпик', 'гяпика', 'гяпиков' ) ),
			'USD' => array( array( 'доллар', 'доллара', 'долларов' ), array( 'цент', 'цента', 'центов' ) ),
			'EUR' => array( array( 'евро', 'евро', 'евро' ), array( 'цент', 'цента', 'центов' ) ),
			'GBP' => array( array( 'фунт стерлингов', 'фунта стерлингов', 'фунтов стерлингов' ), array( 'пенс', 'пенса', 'пенсов' ) ),
			'TRY' => array( array( 'турецкая лира', 'турецкие лиры', 'турецких лир' ), array( 'куруш', 'куруша', 'курушей' ) ),
			'RUB' => array( array( 'рубль', 'рубля', 'рублей' ), array( 'копейка', 'копейки', 'копеек' ) ),
		),
	);

	/**
	 * Returns the amount in words, or an empty string when it cannot be written correctly.
	 *
	 * @param string $amount     Decimal amount with a dot, for example "12.50".
	 * @param string $currency   ISO currency code.
	 * @param string $language   "az", "en" or "ru".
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
			$words = match ( $language ) {
				'az' => Azerbaijani_Words::convert( $whole ),
				'ru' => Russian_Words::convert( $whole ),
				default => English_Words::convert( $whole ),
			};
			$text  = $words . ' ' . $currency . ( $cents || $show_zero ? sprintf( ' %02d/100', $cents ) : '' );
		} elseif ( 'az' === $language ) {
			$text = Azerbaijani_Words::money( sprintf( '%d.%02d', $whole, $cents ), $units[0], $units[1], $show_zero );
		} elseif ( 'ru' === $language ) {
			// "Лира" and "копейка" are feminine: "две копейки", but "два рубля".
			$text = Russian_Words::convert( $whole, 'TRY' === $currency ) . ' ' . $units[0][ Russian_Words::form( $whole ) ];
			if ( $cents || $show_zero ) {
				$text .= ' ' . Russian_Words::convert( $cents, 'RUB' === $currency ) . ' ' . $units[1][ Russian_Words::form( $cents ) ];
			}
		} else {
			$text = English_Words::convert( $whole ) . ' ' . $units[ 1 === $whole ? 0 : 1 ];
			if ( $cents || $show_zero ) {
				$text .= ' and ' . English_Words::convert( $cents ) . ' ' . $units[ 1 === $cents ? 2 : 3 ];
			}
		}

		return match ( $language ) {
			'az' => Azerbaijani_Words::capitalizeFirst( $text ),
			'ru' => Russian_Words::capitalize( $text ),
			default => ucfirst( $text ),
		};
	}
}
