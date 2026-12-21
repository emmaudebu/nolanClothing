<?php
/**
 * Homepage customer trust strip (brief §4 I): each item only when what it says is true
 * (nolasharon_trust_items()). Lines in Customizer → Homepage: customer trust strip.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_trust = nolasharon_trust_items();
if ( ! $nolasharon_trust ) {
	return;
}
?>
<section class="htrust" aria-label="<?php esc_attr_e( 'Shopping with NolaSharon', 'nolasharon' ); ?>">
	<ul class="container htrust__list">
		<?php foreach ( $nolasharon_trust as $nolasharon_item ) : ?>
			<li class="htrust__item">
				<span class="htrust__icon" aria-hidden="true"><?php echo nolasharon_icon( $nolasharon_item[0], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="htrust__text">
					<strong><?php echo esc_html( $nolasharon_item[1] ); ?></strong>
					<?php if ( $nolasharon_item[3] ) : ?>
						<a href="<?php echo esc_url( $nolasharon_item[3] ); ?>"><?php echo esc_html( $nolasharon_item[2] ); ?></a>
					<?php else : ?>
						<span><?php echo esc_html( $nolasharon_item[2] ); ?></span>
					<?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
