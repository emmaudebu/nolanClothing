<?php
/**
 * Homepage brand introduction (brief §4 G): photos, heading, client-approved text, two short
 * feature lines, the About link and the optional video. Settings in Customizer → Homepage:
 * brand introduction.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_brand_text  = nolasharon_setting( 'nolasharon_brand_text' );
$nolasharon_brand_img   = (int) nolasharon_setting( 'nolasharon_brand_image' );
$nolasharon_brand_img_2 = (int) nolasharon_setting( 'nolasharon_brand_image_2' );
$nolasharon_areas       = array_values( array_unique( array_filter( wp_list_pluck( ns_get_branches(), 'area' ) ) ) );
$nolasharon_video_id    = nolasharon_youtube_id( nolasharon_setting( 'nolasharon_video' ) );
$nolasharon_tiles       = array_filter(
	array(
		'cart'  => nolasharon_setting( 'nolasharon_brand_tile_1' ),
		'store' => nolasharon_setting( 'nolasharon_brand_tile_2' ),
	)
);
?>
<section class="section hbrand" aria-labelledby="brand-title">
	<div class="container hbrand__inner<?php echo $nolasharon_brand_img ? '' : ' is-text-only'; ?>">
		<?php if ( $nolasharon_brand_img ) : ?>
			<div class="hbrand__collage">
				<span class="hbrand__panel" aria-hidden="true"></span>
				<span class="hbrand__photo hbrand__photo--1"><?php echo wp_get_attachment_image( $nolasharon_brand_img, 'large', false, array( 'alt' => '' ) ); ?></span>
				<?php if ( $nolasharon_brand_img_2 ) : ?>
					<span class="hbrand__photo hbrand__photo--2"><?php echo wp_get_attachment_image( $nolasharon_brand_img_2, 'large', false, array( 'alt' => '' ) ); ?></span>
				<?php endif; ?>
				<?php if ( $nolasharon_areas ) : ?>
					<span class="hbrand__badge"><span class="hbrand__badge-city"><?php esc_html_e( 'Lagos', 'nolasharon' ); ?></span><span><?php echo esc_html( implode( ' · ', $nolasharon_areas ) ); ?></span></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="hbrand__copy">
			<?php if ( nolasharon_setting( 'nolasharon_brand_eyebrow' ) ) : ?>
				<span class="hbrand__eyebrow"><?php echo esc_html( nolasharon_setting( 'nolasharon_brand_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<h2 class="hbrand__title" id="brand-title"><?php echo esc_html( nolasharon_setting( 'nolasharon_brand_title' ) ); ?></h2>
			<?php if ( ! nolasharon_unconfirmed( $nolasharon_brand_text ) ) : ?>
				<?php echo wp_kses_post( wpautop( esc_html( $nolasharon_brand_text ) ) ); ?>
			<?php elseif ( current_user_can( 'edit_theme_options' ) ) : ?>
				<p class="admin-note"><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=nolasharon_brand' ) ); ?>"><?php esc_html_e( 'The brand description shows here once the client-approved text is added in Customizer → NolaSharon Settings (only admins see this).', 'nolasharon' ); ?></a></p>
			<?php endif; ?>
			<?php if ( $nolasharon_tiles ) : ?>
				<ul class="hbrand__tiles">
					<?php foreach ( $nolasharon_tiles as $nolasharon_icon => $nolasharon_tile ) : ?>
						<li><span class="hbrand__tile-icon" aria-hidden="true"><?php echo nolasharon_icon( $nolasharon_icon, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( $nolasharon_tile ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( nolasharon_setting( 'nolasharon_brand_link' ) ) : ?>
				<a class="ns-cols__link hbrand__link" href="<?php echo esc_url( nolasharon_page_url( 'about-us' ) ); ?>"><?php echo esc_html( nolasharon_setting( 'nolasharon_brand_link' ) ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
			<?php if ( $nolasharon_video_id ) : ?>
				<?php $nolasharon_video_title = nolasharon_setting( 'nolasharon_video_title' ); ?>
				<?php /* Lightweight embed: the YouTube iframe only loads after the visitor presses play. */ ?>
				<div class="video-embed hbrand__video" data-video-id="<?php echo esc_attr( $nolasharon_video_id ); ?>">
					<img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $nolasharon_video_id . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" decoding="async">
					<button class="video-embed__play" type="button" aria-label="<?php echo esc_attr( $nolasharon_video_title ? sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'nolasharon' ), $nolasharon_video_title ) : __( 'Play video', 'nolasharon' ) ); ?>">
						<?php echo nolasharon_icon( 'play', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
