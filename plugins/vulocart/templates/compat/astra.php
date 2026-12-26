<?php
/**
 * Astra: product pages drop Astra's page title entirely - the product prints its own h1, and Astra would otherwise
 * still print an empty `.entry-title` heading around the title VuloCart blanks for classic themes.
 *
 * Loaded only while Astra (or a child of it) is the active theme.
 *
 * @package VuloCart
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'astra_the_title_enabled',
	static function ( $enabled ) {
		$storefront = isset( \VuloCart()->storefront ) ? \VuloCart()->storefront : null;

		return $storefront && $storefront->is_product_view() ? false : $enabled;
	}
);
