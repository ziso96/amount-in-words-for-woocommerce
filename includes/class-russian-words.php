<?php
/**
 * Russian number words.
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

/**
 * Converts whole numbers to Russian words: 1250 -> "одна тысяча двести пятьдесят".
 */
final class Russian_Words {

	private const SMALL    = array( '', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять', 'десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать' );
	private const FEMININE = array(
		1 => 'одна',
		2 => 'две',
	);
	private const TENS     = array( '', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто' );
	private const HUNDREDS = array( '', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот' );
	private const SCALES   = array(
		1000000000000 => array( 'триллион', 'триллиона', 'триллионов' ),
		1000000000    => array( 'миллиард', 'миллиарда', 'миллиардов' ),
		1000000       => array( 'миллион', 'миллиона', 'миллионов' ),
		1000          => array( 'тысяча', 'тысячи', 'тысяч' ),
	);
	/** First letters of all number words. PHP has no Cyrillic ucfirst() without the mbstring extension. */
	private const CAPITALS = array(
		'в' => 'В',
		'д' => 'Д',
		'н' => 'Н',
		'о' => 'О',
		'п' => 'П',
		'с' => 'С',
		'т' => 'Т',
		'ч' => 'Ч',
		'ш' => 'Ш',
	);

	/**
	 * Converts a number from zero to 999 999 999 999 999.
	 *
	 * @param int  $number   Whole number.
	 * @param bool $feminine Gender of the counted word: "одна копейка", but "один рубль".
	 */
	public static function convert( int $number, bool $feminine = false ): string {
		if ( 0 === $number ) {
			return 'ноль';
		}
		$words = array();
		foreach ( self::SCALES as $unit => $forms ) {
			if ( $number >= $unit ) {
				$count   = intdiv( $number, $unit );
				$words[] = self::convert( $count, 1000 === $unit ) . ' ' . $forms[ self::form( $count ) ];
				$number %= $unit;
			}
		}
		if ( $number >= 100 ) {
			$words[] = self::HUNDREDS[ intdiv( $number, 100 ) ];
			$number %= 100;
		}
		if ( $number >= 20 ) {
			$words[] = self::TENS[ intdiv( $number, 10 ) ];
			$number %= 10;
		}
		if ( $number > 0 ) {
			$words[] = $feminine && isset( self::FEMININE[ $number ] ) ? self::FEMININE[ $number ] : self::SMALL[ $number ];
		}
		return implode( ' ', $words );
	}

	/**
	 * Which form of a word goes with the number: 0 for "1 рубль", 1 for "2 рубля", 2 for "5 рублей".
	 *
	 * @param int $number Whole number.
	 */
	public static function form( int $number ): int {
		$last = $number % 10;
		if ( intdiv( $number % 100, 10 ) === 1 || 0 === $last || $last > 4 ) {
			return 2;
		}
		return 1 === $last ? 0 : 1;
	}

	/**
	 * Starts the text with a capital letter.
	 *
	 * @param string $text Text from convert().
	 */
	public static function capitalize( string $text ): string {
		// A Cyrillic letter is two bytes.
		return strtr( substr( $text, 0, 2 ), self::CAPITALS ) . substr( $text, 2 );
	}
}
