<?php
/**
 * Formatter tests without WordPress: php tests/run.php
 *
 * @package Amount_In_Words
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', __DIR__ );
foreach ( array( 'azerbaijani-words', 'english-words', 'russian-words', 'formatter' ) as $file ) {
	require __DIR__ . "/../includes/class-$file.php";
}
$cases  = array(
	array( '12.50', 'AZN', 'az', false, 'On iki manat əlli qəpik' ),
	array( '2', 'AZN', 'az', false, 'İki manat' ),
	array( '1000.05', 'AZN', 'az', false, 'Min manat beş qəpik' ),
	array( '12.00', 'AZN', 'az', true, 'On iki manat sıfır qəpik' ),
	array( '0.00', 'AZN', 'az', false, 'Sıfır manat' ),
	array( '1250.99', 'TRY', 'az', false, 'Min iki yüz əlli türk lirəsi doxsan doqquz quruş' ),
	array( '12.50', 'USD', 'en', false, 'Twelve dollars and fifty cents' ),
	array( '1.01', 'USD', 'en', false, 'One dollar and one cent' ),
	array( '1.01', 'GBP', 'en', false, 'One pound and one penny' ),
	array( '21.5', 'EUR', 'en', false, 'Twenty-one euros and fifty cents' ),
	array( '1000019', 'USD', 'en', false, 'One million nineteen dollars' ),
	array( '115342.00', 'USD', 'en', true, 'One hundred fifteen thousand three hundred forty-two dollars and zero cents' ),
	array( '100.50', 'KZT', 'en', false, 'One hundred KZT 50/100' ),
	array( '5000', 'JPY', 'en', false, 'Five thousand JPY' ),
	array( '1.500', 'KWD', 'en', false, 'One KWD 50/100' ),
	array( '1.005', 'KWD', 'en', false, '' ),
	array( '-5.00', 'USD', 'en', false, '' ),
	array( 'abc', 'USD', 'en', false, '' ),
	array( '1.01', 'RUB', 'ru', false, 'Один рубль одна копейка' ),
	array( '2.02', 'RUB', 'ru', false, 'Два рубля две копейки' ),
	array( '11.12', 'RUB', 'ru', false, 'Одиннадцать рублей двенадцать копеек' ),
	array( '12.50', 'AZN', 'ru', false, 'Двенадцать манатов пятьдесят гяпиков' ),
	array( '1121.00', 'USD', 'ru', true, 'Одна тысяча сто двадцать один доллар ноль центов' ),
	array( '2000002', 'TRY', 'ru', false, 'Два миллиона две турецкие лиры' ),
	array( '3', 'EUR', 'ru', false, 'Три евро' ),
	array( '102.50', 'KZT', 'ru', false, 'Сто два KZT 50/100' ),
	array( '5', 'USD', 'xx', false, '' ),
);
$failed = 0;
foreach ( $cases as list( $amount, $currency, $language, $zero, $expected ) ) {
	$actual = Zulfu\AmountInWords\Formatter::format( $amount, $currency, $language, $zero );
	if ( $actual !== $expected ) {
		++$failed;
		echo "FAIL $amount $currency $language: got \"$actual\", expected \"$expected\"\n";
	}
}

/**
 * Reads the words back into a number, so every number can be checked, not only the examples above.
 *
 * @param string $text   Words.
 * @param array  $values Word => value.
 */
function words_to_number( string $text, array $values ): int {
	$sum   = 0;
	$chunk = 0;
	foreach ( preg_split( '/[ -]/', $text ) as $word ) {
		$value = $values[ $word ] ?? null;
		if ( null === $value ) {
			return -1;
		}
		if ( $value >= 1000 ) {
			$sum  += max( 1, $chunk ) * $value;
			$chunk = 0;
		} elseif ( 100 === $value ) {
			$chunk = max( 1, $chunk ) * 100;
		} else {
			$chunk += $value;
		}
	}
	return $sum + $chunk;
}

$az = array_flip( array( 'sıfır', 'bir', 'iki', 'üç', 'dörd', 'beş', 'altı', 'yeddi', 'səkkiz', 'doqquz' ) )
	+ array( 'on' => 10, 'iyirmi' => 20, 'otuz' => 30, 'qırx' => 40, 'əlli' => 50, 'altmış' => 60, 'yetmiş' => 70, 'səksən' => 80, 'doxsan' => 90 )
	+ array( 'yüz' => 100, 'min' => 1000, 'milyon' => 10 ** 6, 'milyard' => 10 ** 9, 'trilyon' => 10 ** 12 );
$en = array_flip( array( 'zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen' ) )
	+ array( 'twenty' => 20, 'thirty' => 30, 'forty' => 40, 'fifty' => 50, 'sixty' => 60, 'seventy' => 70, 'eighty' => 80, 'ninety' => 90 )
	+ array( 'hundred' => 100, 'thousand' => 1000, 'million' => 10 ** 6, 'billion' => 10 ** 9, 'trillion' => 10 ** 12 );

$ru = array_flip( array( 'ноль', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять', 'десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать' ) )
	+ array( 'одна' => 1, 'две' => 2, 'двадцать' => 20, 'тридцать' => 30, 'сорок' => 40, 'пятьдесят' => 50, 'шестьдесят' => 60, 'семьдесят' => 70, 'восемьдесят' => 80, 'девяносто' => 90 )
	+ array( 'сто' => 100, 'двести' => 200, 'триста' => 300, 'четыреста' => 400, 'пятьсот' => 500, 'шестьсот' => 600, 'семьсот' => 700, 'восемьсот' => 800, 'девятьсот' => 900 )
	+ array_fill_keys( array( 'тысяча', 'тысячи', 'тысяч' ), 1000 )
	+ array_fill_keys( array( 'миллион', 'миллиона', 'миллионов' ), 10 ** 6 )
	+ array_fill_keys( array( 'миллиард', 'миллиарда', 'миллиардов' ), 10 ** 9 )
	+ array_fill_keys( array( 'триллион', 'триллиона', 'триллионов' ), 10 ** 12 );

$checked = 0;
$numbers = array_merge( range( 0, 100000 ), array_map( static fn() => random_int( 100001, 10 ** 15 - 1 ), range( 1, 20000 ) ) );
foreach ( $numbers as $number ) {
	++$checked;
	if ( words_to_number( Zulfu\AmountInWords\Azerbaijani_Words::convert( $number ), $az ) !== $number
		|| words_to_number( Zulfu\AmountInWords\English_Words::convert( $number ), $en ) !== $number
		|| words_to_number( Zulfu\AmountInWords\Russian_Words::convert( $number ), $ru ) !== $number ) {
		++$failed;
		echo "FAIL round trip: $number\n";
	}
}
echo count( $cases ), " examples and $checked numbers checked in three languages, $failed failed\n";
exit( $failed ? 1 : 0 );
