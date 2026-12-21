<?php
/**
 * Homepage hero (brief §4 C): headline, buttons, the editorial trust row and the slideshow.
 * Everything is set in Customizer → NolaSharon Settings → Homepage hero.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_layout       = 'classic' === nolasharon_setting( 'nolasharon_hero_layout' ) ? 'classic' : 'editorial';
$nolasharon_hero_classes = array( 'hero', 'hero--' . $nolasharon_layout );
if ( 'editorial' === $nolasharon_layout && nolasharon_setting( 'nolasharon_hero_fade' ) ) {
	$nolasharon_hero_classes[] = 'hero--fade';
}
$nolasharon_btn1_label = nolasharon_setting( 'nolasharon_hero_btn1_label' );
$nolasharon_btn1_link  = nolasharon_setting( 'nolasharon_hero_btn1_link' ) ? nolasharon_setting( 'nolasharon_hero_btn1_link' ) : nolasharon_shop_url();
$nolasharon_btn2_label = nolasharon_setting( 'nolasharon_hero_btn2_label' );
$nolasharon_btn2_link  = nolasharon_setting( 'nolasharon_hero_btn2_link' ) ? nolasharon_setting( 'nolasharon_hero_btn2_link' ) : nolasharon_page_url( 'store-locations' );
$nolasharon_trust      = 'editorial' === $nolasharon_layout && nolasharon_setting( 'nolasharon_hero_trust' ) ? nolasharon_trust_items() : array();
?>
<section class="<?php echo esc_attr( implode( ' ', $nolasharon_hero_classes ) ); ?>" aria-labelledby="hero-title">
	<?php if ( 'classic' === $nolasharon_layout ) : ?>
		<span class="hero__watermark" aria-hidden="true">NolaSharon</span>
	<?php endif; ?>
	<div class="container hero__inner">
		<div class="hero__copy">
			<?php if ( nolasharon_setting( 'nolasharon_hero_eyebrow' ) ) : ?>
				<span class="hero__eyebrow"><?php echo esc_html( nolasharon_setting( 'nolasharon_hero_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<h1 class="hero__title" id="hero-title"><?php echo esc_html( nolasharon_setting( 'nolasharon_hero_title' ) ); ?></h1>
			<?php if ( nolasharon_setting( 'nolasharon_hero_text' ) ) : ?>
				<p class="hero__text"><?php echo esc_html( nolasharon_setting( 'nolasharon_hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="hero__actions">
				<?php if ( $nolasharon_btn1_label ) : ?>
					<a class="btn btn--dark" href="<?php echo esc_url( $nolasharon_btn1_link ); ?>"><?php echo esc_html( $nolasharon_btn1_label ); ?></a>
				<?php endif; ?>
				<?php if ( $nolasharon_btn2_label ) : ?>
					<a class="btn btn--light" href="<?php echo esc_url( $nolasharon_btn2_link ); ?>"><?php echo esc_html( $nolasharon_btn2_label ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( $nolasharon_trust ) : ?>
				<ul class="hero__trust">
					<?php foreach ( array_slice( $nolasharon_trust, 0, 3 ) as $nolasharon_item ) : ?>
						<li class="hero__trust-item">
							<span class="hero__trust-icon" aria-hidden="true"><?php echo nolasharon_icon( $nolasharon_item[0], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="hero__trust-text">
								<strong><?php echo esc_html( $nolasharon_item[1] ); ?></strong>
								<span><?php echo esc_html( $nolasharon_item[2] ); ?></span>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php get_template_part( 'template-parts/hero-slider', null, array( 'layout' => $nolasharon_layout ) ); ?>
	</div>
</section>
