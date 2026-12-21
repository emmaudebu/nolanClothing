<?php
/**
 * Homepage "Shop Our Collection" (brief §4 D): the category tiles. Which categories show, and
 * their order, are set in Products → Categories; the words in Customizer → NolaSharon Settings
 * → Homepage: Shop Our Collection.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_categories = function_exists( 'wc_get_products' ) ? nolasharon_home_categories() : array();
if ( $nolasharon_categories ) {
	get_template_part( 'template-parts/category-cards', null, array( 'categories' => $nolasharon_categories ) );
}
