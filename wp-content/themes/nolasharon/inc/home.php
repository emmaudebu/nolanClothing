<?php
/**
 * Homepage sections: which ones show and in what order (Customizer → NolaSharon Settings →
 * Homepage: sections on the page), the trust items shared by the hero and the trust strip,
 * and the product lists. Each section is a file in template-parts/home/.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

/**
 * The homepage sections, in their default order (key => name in the Customizer).
 *
 * @return string[]
 */
function nolasharon_home_section_labels() {
	return array(
		'hero'        => __( 'Hero (headline and slideshow)', 'nolasharon' ),
		'collections' => __( 'Shop Our Collection (category tiles)', 'nolasharon' ),
		'new'         => __( 'New Arrivals', 'nolasharon' ),
		'featured'    => __( 'Featured Pieces', 'nolasharon' ),
		'brand'       => __( 'Brand introduction', 'nolasharon' ),
		'spotlight'   => __( 'Store spotlight (new branch)', 'nolasharon' ),
		'trust'       => __( 'Customer trust strip', 'nolasharon' ),
	);
}

/**
 * Clean the saved order: known sections only, each once, hidden ones prefixed with "-",
 * and any section added to the theme later appended (shown) at the end.
 *
 * @param mixed $value Raw value, e.g. "hero,new,-featured,collections".
 * @return string
 */
function nolasharon_sanitize_home_sections( $value ) {
	$labels = nolasharon_home_section_labels();
	$out    = array();
	foreach ( explode( ',', (string) $value ) as $item ) {
		$item   = trim( $item );
		$hidden = 0 === strpos( $item, '-' );
		$key    = ltrim( $item, '-' );
		if ( isset( $labels[ $key ] ) && ! isset( $out[ $key ] ) ) {
			$out[ $key ] = $hidden ? '-' . $key : $key;
		}
	}
	foreach ( array_keys( $labels ) as $key ) {
		if ( ! isset( $out[ $key ] ) ) {
			$out[ $key ] = $key;
		}
	}
	return implode( ',', $out );
}

/**
 * Every section with its shown/hidden state, in the chosen order.
 *
 * @return bool[] key => shown
 */
function nolasharon_home_section_states() {
	$states = array();
	foreach ( explode( ',', nolasharon_sanitize_home_sections( nolasharon_setting( 'nolasharon_home_sections' ) ) ) as $item ) {
		$states[ ltrim( $item, '-' ) ] = 0 !== strpos( $item, '-' );
	}
	return $states;
}

/**
 * The sections to show, in order.
 *
 * @return string[]
 */
function nolasharon_home_sections() {
	return array_keys( array_filter( nolasharon_home_section_states() ) );
}

/**
 * Sanitize a number of products to show (1–24).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_count( $value ) {
	return max( 1, min( 24, absint( $value ) ) );
}

/**
 * Trust items (brief §4 I), each only when what it says is true: secure payment once a
 * gateway is on, delivery once zones exist, stores once a branch is published, support once
 * WhatsApp or a phone number is set. Used by the trust strip and the editorial hero.
 *
 * @return array[] { icon, title, text, url }
 */
function nolasharon_trust_items() {
	$items    = array();
	$gateways = function_exists( 'WC' ) ? array_filter(
		WC()->payment_gateways()->payment_gateways(),
		function ( $gateway ) {
			return 'yes' === $gateway->enabled;
		}
	) : array();
	if ( $gateways ) {
		$line    = nolasharon_setting( 'nolasharon_trust_payment' );
		$items[] = array( 'card', __( 'Secure payment', 'nolasharon' ), nolasharon_unconfirmed( $line ) ? __( 'Pay safely online at checkout.', 'nolasharon' ) : $line, '' );
	}
	if ( class_exists( 'WC_Shipping_Zones' ) && WC_Shipping_Zones::get_zones() ) {
		$line    = nolasharon_setting( 'nolasharon_trust_delivery' );
		$items[] = array( 'truck', __( 'Home delivery', 'nolasharon' ), nolasharon_unconfirmed( $line ) ? __( 'Delivery fee shown at checkout for your area.', 'nolasharon' ) : $line, nolasharon_page_url( 'delivery-policy' ) );
	}
	$published = ns_get_branches();
	if ( $published ) {
		$old       = array_values( array_unique( array_filter( wp_list_pluck( wp_list_filter( $published, array( 'is_new' => false ) ), 'area' ) ) ) );
		$new_areas = array_values( array_unique( array_filter( wp_list_pluck( wp_list_filter( $published, array( 'is_new' => true ) ), 'area' ) ) ) );
		if ( $old && $new_areas ) {
			/* translators: 1: established areas, e.g. "Ikeja", 2: new area, e.g. "Ogudu". */
			$stores = sprintf( __( '%1$s and our new %2$s branch.', 'nolasharon' ), implode( ', ', $old ), implode( ', ', $new_areas ) );
		} else {
			/* translators: %s: areas. */
			$stores = sprintf( __( 'Find us in %s.', 'nolasharon' ), implode( ', ', array_merge( $old, $new_areas ) ) );
		}
		$items[] = array( 'store', __( 'Visit our stores', 'nolasharon' ), $stores, nolasharon_page_url( 'store-locations' ) );
	}
	if ( nolasharon_whatsapp_url() || nolasharon_setting( 'nolasharon_phone' ) ) {
		$items[] = array( 'chat', __( 'Friendly support', 'nolasharon' ), nolasharon_whatsapp_url() ? __( 'Questions? Chat with us on WhatsApp.', 'nolasharon' ) : __( 'Questions? Give us a call.', 'nolasharon' ), nolasharon_page_url( 'contact' ) );
	}
	return $items;
}

/**
 * The newest products for New Arrivals.
 *
 * @return WC_Product[]
 */
function nolasharon_home_new_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	return wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => nolasharon_sanitize_count( nolasharon_setting( 'nolasharon_home_new_count' ) ),
			'orderby'    => 'date',
			'order'      => 'DESC',
		)
	);
}

/**
 * The products for Featured Pieces: starred (featured), on sale, the newest in stock, or
 * hand-picked in the order they were ticked.
 *
 * @return WC_Product[]
 */
function nolasharon_home_featured_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$source = nolasharon_setting( 'nolasharon_home_feat_source' );
	$args   = array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => nolasharon_sanitize_count( nolasharon_setting( 'nolasharon_home_feat_count' ) ),
	);
	if ( 'selected' === $source ) {
		$ids             = array_filter( array_map( 'absint', explode( ',', (string) nolasharon_setting( 'nolasharon_home_feat_products' ) ) ) );
		$args['include'] = $ids ? $ids : array( 0 );
		$args['limit']   = count( $args['include'] );
		$products        = wc_get_products( $args );
		usort(
			$products,
			function ( $a, $b ) use ( $ids ) {
				return array_search( $a->get_id(), $ids, true ) - array_search( $b->get_id(), $ids, true );
			}
		);
		return $products;
	}
	if ( 'sale' === $source ) {
		$ids             = wc_get_product_ids_on_sale();
		$args['include'] = $ids ? $ids : array( 0 );
	} elseif ( 'newest' === $source ) {
		$args['stock_status'] = 'instock';
		$args['orderby']      = 'date';
		$args['order']        = 'DESC';
	} else {
		$args['featured'] = true;
	}
	return wc_get_products( $args );
}

/**
 * Fill "{area}" in spotlight text with the branch's area.
 *
 * @param string $text Text from the Customizer.
 * @param string $area Area, e.g. "Ogudu".
 * @return string
 */
function nolasharon_home_area_text( $text, $area ) {
	return str_replace( '{area}', $area, (string) $text );
}
