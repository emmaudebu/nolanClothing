<?php
/**
 * Homepage Featured Pieces (brief §4 F): starred, on-sale, newest or hand-picked products,
 * hidden when there are none. Never labelled "Bestsellers" unless that is true.
 * Settings in Customizer → Homepage: Featured Pieces.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_products = nolasharon_home_featured_products();
if ( ! $nolasharon_products ) {
	return;
}
$nolasharon_button = nolasharon_setting( 'nolasharon_home_feat_button' );
?>
<section class="section container" aria-labelledby="featured-title">
	<h2 class="section__title section__title--spaced" id="featured-title"><?php echo esc_html( nolasharon_setting( 'nolasharon_home_feat_title' ) ); ?></h2>
	<div class="product-grid">
		<?php
		foreach ( $nolasharon_products as $nolasharon_product ) {
			nolasharon_product_card( $nolasharon_product );
		}
		?>
	</div>
	<?php if ( $nolasharon_button ) : ?>
		<div class="section__cta">
			<a class="ns-btn ns-btn--ghost" href="<?php echo esc_url( nolasharon_shop_url() ); ?>"><?php echo esc_html( $nolasharon_button ); ?></a>
		</div>
	<?php endif; ?>
</section>
