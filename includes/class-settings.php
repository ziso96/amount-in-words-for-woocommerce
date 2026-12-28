<?php
/**
 * Settings in WooCommerce > Settings > General.
 *
 * @package Amount_In_Words
 */

namespace Zulfu\AmountInWords;

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce checks the nonce, the user rights and the values when it saves these fields.
 */
final class Settings {

	private const LANGUAGES = array(
		'az' => 'Azərbaycanca',
		'en' => 'English',
		'ru' => 'Русский',
	);

	/** Adds the hook. */
	public static function register(): void {
		add_filter( 'woocommerce_get_settings_general', array( self::class, 'add_fields' ) );
	}

	/** Language of the words: the saved choice, or the site language. */
	public static function language(): string {
		$site    = substr( get_locale(), 0, 2 );
		$default = isset( self::LANGUAGES[ $site ] ) ? $site : 'en';
		$saved   = get_option( 'aiw_language', $default );
		return is_string( $saved ) && isset( self::LANGUAGES[ $saved ] ) ? $saved : $default;
	}

	/**
	 * Reads a checkbox.
	 *
	 * @param string $name     Option name.
	 * @param string $fallback "yes" or "no".
	 */
	public static function is_on( string $name, string $fallback ): bool {
		return 'yes' === get_option( $name, $fallback );
	}

	/**
	 * Adds our section to the end of the General tab.
	 *
	 * @param array $fields WooCommerce fields.
	 */
	public static function add_fields( $fields ): array {
		return array_merge(
			(array) $fields,
			array(
				array(
					'id'    => 'aiw_options',
					'type'  => 'title',
					'title' => __( 'Amount in words', 'amount-in-words-for-woocommerce' ),
					'desc'  => __( 'Writes the order total in words under the total.', 'amount-in-words-for-woocommerce' ),
				),
				array(
					'id'      => 'aiw_language',
					'type'    => 'select',
					'title'   => __( 'Language of the words', 'amount-in-words-for-woocommerce' ),
					'default' => self::language(),
					'options' => self::LANGUAGES,
				),
				array(
					'id'      => 'aiw_customer',
					'type'    => 'checkbox',
					'title'   => __( 'Where to show', 'amount-in-words-for-woocommerce' ),
					'desc'    => __( 'Order pages and emails', 'amount-in-words-for-woocommerce' ),
					'default' => 'yes',
				),
				array(
					'id'      => 'aiw_admin',
					'type'    => 'checkbox',
					'desc'    => __( 'Admin order screen', 'amount-in-words-for-woocommerce' ),
					'default' => 'yes',
				),
				array(
					'id'      => 'aiw_show_zero',
					'type'    => 'checkbox',
					'title'   => __( 'Zero coins', 'amount-in-words-for-woocommerce' ),
					'desc'    => __( 'Write the coins even when they are zero', 'amount-in-words-for-woocommerce' ),
					'default' => 'no',
				),
				array(
					'id'   => 'aiw_options',
					'type' => 'sectionend',
				),
			)
		);
	}
}
