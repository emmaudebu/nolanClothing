<?php
/**
 * Homepage New Arrivals (brief §4 E): the newest products, hidden when there are none.
 * Heading, number of products and button in Customizer → Homepage: New Arrivals.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_products = nolasharon_home_new_products();
if ( ! $nolasharon_products ) {
	return;
}
$nolasharon_button = nolasharon_setting( 'nolasharon_home_new_button' );
?>
<section class="section<?php echo nolasharon_setting( 'nolasharon_home_new_tint' ) ? ' section--tint' : ''; ?>" aria-labelledby="new-in-title">
	<div class="container">
		<h2 class="section__title section__title--spaced" id="new-in-title"><?php echo esc_html( nolasharon_setting( 'nolasharon_home_new_title' ) ); ?></h2>
		<div class="product-grid">
			<?php
			foreach ( $nolasharon_products as $nolasharon_product ) {
				nolasharon_product_card( $nolasharon_product );
			}
			?>
		</div>
		<?php if ( $nolasharon_button ) : ?>
			<div class="section__cta">
				<a class="ns-btn ns-btn--ghost" href="<?php echo esc_url( add_query_arg( 'orderby', 'date', nolasharon_shop_url() ) ); ?>"><?php echo esc_html( $nolasharon_button ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
