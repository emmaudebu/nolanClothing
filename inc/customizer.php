<?php
/**
 * Customizer panel "NolaSharon Settings": everything the client edits without a developer.
 * Empty settings hide their element on the front end (brief §8).
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Setting definitions, grouped by section.
 *
 * Each field: id => array( label, type, sanitize callback, default, description, extra ), where
 * the optional extra holds control args (choices, input_attrs) and the setting transport.
 *
 * @return array
 */
function nolasharon_settings_schema() {
	$text     = 'sanitize_text_field';
	$textarea = 'sanitize_textarea_field';
	$url      = 'esc_url_raw';
	$px       = function ( $min, $max ) {
		return array(
			'input_attrs' => array(
				'min'  => $min,
				'max'  => $max,
				'step' => 1,
			),
			'transport'   => 'postMessage',
		);
	};
	$align    = array(
		'left'   => __( 'Left', 'nolasharon' ),
		'center' => __( 'Centre', 'nolasharon' ),
		'right'  => __( 'Right', 'nolasharon' ),
	);
	$classic   = nolasharon_hero_when( array( 'nolasharon_hero_layout' => array( 'classic' ) ) );
	$editorial = nolasharon_hero_when( array( 'nolasharon_hero_layout' => array( 'editorial' ) ) );

	return array(
		'nolasharon_announcement' => array(
			'title'  => __( 'Announcement bar', 'nolasharon' ),
			'fields' => array(
				'nolasharon_announce_text' => array( __( 'Announcement text', 'nolasharon' ), 'text', $text, '', __( 'Confirmed information only. Leave empty to hide the bar.', 'nolasharon' ) ),
				'nolasharon_announce_link'  => array( __( 'Announcement link (optional)', 'nolasharon' ), 'url', $url, '', '' ),
				'nolasharon_announce_label' => array( __( 'Announcement link text', 'nolasharon' ), 'text', $text, __( 'Find out more', 'nolasharon' ), __( 'e.g. "Find a store". Shown after the text when a link is set.', 'nolasharon' ) ),
			),
		),
		'nolasharon_hero'         => array(
			'title'       => __( 'Homepage: hero', 'nolasharon' ),
			'description' => __( 'Choose a design first: the options below change to match it. The pictures play as a slideshow when there is more than one. Sizes are in pixels.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_hero_layout'      => array(
					__( 'Hero design', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'editorial',
					'',
					array(
						'choices' => array(
							'editorial' => __( 'Editorial: light background, large picture on the right, product card', 'nolasharon' ),
							'classic'   => __( 'Classic: brown banner, framed picture', 'nolasharon' ),
						),
					),
				),
				'nolasharon_hero_eyebrow'     => array( __( 'Eyebrow (small label above the headline; empty hides it)', 'nolasharon' ), 'text', $text, __( 'NolaSharon Clothing · Lagos', 'nolasharon' ), '' ),
				'nolasharon_hero_title'       => array( __( 'Headline', 'nolasharon' ), 'text', $text, __( 'Your Style, Your Way.', 'nolasharon' ), '' ),
				'nolasharon_hero_text'        => array( __( 'Supporting text', 'nolasharon' ), 'textarea', $textarea, __( 'Discover fashion pieces to complement your style and shop the NolaSharon Clothing collection.', 'nolasharon' ), '' ),
				'nolasharon_hero_btn1_label'  => array( __( 'Main button label', 'nolasharon' ), 'text', $text, __( 'Shop Now', 'nolasharon' ), '' ),
				'nolasharon_hero_btn1_link'   => array( __( 'Main button link (empty = Shop)', 'nolasharon' ), 'url', $url, '', '' ),
				'nolasharon_hero_btn2_label'  => array( __( 'Second button label (empty hides it)', 'nolasharon' ), 'text', $text, __( 'Visit Our Store', 'nolasharon' ), '' ),
				'nolasharon_hero_btn2_link'   => array( __( 'Second button link (empty = Store Locations)', 'nolasharon' ), 'url', $url, '', '' ),
				'nolasharon_hero_source'      => array(
					__( 'Pictures to show', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'recent',
					__( 'Product slides link to the product. Sold-out products are skipped for newest and featured.', 'nolasharon' ),
					array(
						'choices' => array(
							'recent'   => __( 'Newest products', 'nolasharon' ),
							'featured' => __( 'Featured products (the star in Products)', 'nolasharon' ),
							'selected' => __( 'Products I choose', 'nolasharon' ),
							'gallery'  => __( 'Images I upload', 'nolasharon' ),
							'image'    => __( 'One campaign image (no slideshow)', 'nolasharon' ),
						),
					),
				),
				'nolasharon_hero_products'    => array( __( 'Products to show', 'nolasharon' ), 'products', 'nolasharon_sanitize_ids', '', __( 'Tick products in the order you want them to play.', 'nolasharon' ), array( 'active_callback' => nolasharon_hero_when( array( 'nolasharon_hero_source' => array( 'selected' ) ) ) ) ),
				'nolasharon_hero_gallery'     => array( __( 'Slideshow images', 'nolasharon' ), 'gallery', 'nolasharon_sanitize_ids', '', __( 'Drag the thumbnails to change the order. Portrait photos work best.', 'nolasharon' ), array( 'active_callback' => nolasharon_hero_when( array( 'nolasharon_hero_source' => array( 'gallery' ) ) ) ) ),
				'nolasharon_hero_count'       => array(
					__( 'Number of products', 'nolasharon' ),
					'number',
					'absint',
					5,
					'',
					array(
						'input_attrs'     => array(
							'min'  => 1,
							'max'  => 12,
							'step' => 1,
						),
						'active_callback' => nolasharon_hero_when( array( 'nolasharon_hero_source' => array( 'recent', 'featured' ) ) ),
					),
				),
				'nolasharon_hero_image'       => array( __( 'Campaign image', 'nolasharon' ), 'image', 'absint', 0, __( 'Also shown when the slideshow has nothing to play. Falls back to the placeholder illustration.', 'nolasharon' ) ),
				'nolasharon_hero_effect'      => array(
					__( 'Transition effect', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'fade',
					__( 'Visitors who ask their device for less motion get a gentle fade and no autoplay.', 'nolasharon' ),
					array(
						'choices'   => nolasharon_hero_effects() + array( 'random' => __( 'Random (a different effect each time)', 'nolasharon' ) ),
						'transport' => 'postMessage',
					),
				),
				'nolasharon_hero_speed'       => array( __( 'Transition length (milliseconds)', 'nolasharon' ), 'number', 'nolasharon_sanitize_speed', 900, __( '1000 = one second.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 200, 'max' => 3000, 'step' => 100 ), 'transport' => 'postMessage' ) ),
				'nolasharon_hero_interval'    => array( __( 'Seconds on each slide', 'nolasharon' ), 'number', 'nolasharon_sanitize_interval', 5, __( '0 turns off autoplay; visitors use the arrows and dots.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 0, 'max' => 30, 'step' => 1 ), 'transport' => 'postMessage' ) ),
				'nolasharon_hero_arrows'      => array( __( 'Show arrows', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '', array( 'transport' => 'postMessage' ) ),
				'nolasharon_hero_dots'        => array( __( 'Show dots', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '', array( 'transport' => 'postMessage' ) ),
				'nolasharon_hero_fit'         => array(
					__( 'Picture fit', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'cover',
					'',
					array(
						'choices'   => array(
							'cover'   => __( 'Fill the frame (edges may be cropped)', 'nolasharon' ),
							'contain' => __( 'Show the whole picture', 'nolasharon' ),
						),
						'transport' => 'postMessage',
					),
				),
				'nolasharon_hero_media_h_m'   => array( __( 'Picture height on phones', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 380, __( 'On phones the picture sits under the headline at full width.', 'nolasharon' ), $px( 160, 600 ) + array( 'active_callback' => $classic ) ),

				// Editorial design.
				'nolasharon_hero_bg'          => array( __( 'Background colour', 'nolasharon' ), 'color', 'sanitize_hex_color', '#f4ede5', '', array( 'transport' => 'postMessage', 'active_callback' => $editorial ) ),
				'nolasharon_hero_ed_h'        => array( __( 'Hero height on computers', 'nolasharon' ), 'number', 'nolasharon_sanitize_hero_h', 640, __( 'The picture fills this height.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 400, 'max' => 900, 'step' => 10 ), 'transport' => 'postMessage', 'active_callback' => $editorial ) ),
				'nolasharon_hero_ed_w'        => array( __( 'Picture width on computers (% of the screen)', 'nolasharon' ), 'number', 'nolasharon_sanitize_percent', 52, __( 'Between 30 and 75. The headline uses the space that is left.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 30, 'max' => 75, 'step' => 1 ), 'transport' => 'postMessage', 'active_callback' => $editorial ) ),
				'nolasharon_hero_ed_h_m'      => array( __( 'Picture card height on phones', 'nolasharon' ), 'number', 'nolasharon_sanitize_hero_h_m', 560, __( 'On phones the headline and buttons sit on the picture, in a rounded card. Between 420 and 800; it grows if the text needs more room.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 420, 'max' => 800, 'step' => 10 ), 'transport' => 'postMessage', 'active_callback' => $editorial ) ),
				'nolasharon_hero_fade'        => array( __( 'Fade the picture softly into the background', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '', array( 'transport' => 'postMessage', 'active_callback' => $editorial ) ),
				'nolasharon_hero_trust'       => array( __( 'Show the trust row under the buttons', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, __( 'Up to three items from the customer trust strip (payment, delivery, stores, support), each only once it is true.', 'nolasharon' ), array( 'active_callback' => $editorial ) ),
				'nolasharon_hero_card'        => array(
					__( 'Product card', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'slide',
					'',
					array(
						'choices'         => array(
							'slide'   => __( 'The product on the current slide', 'nolasharon' ),
							'product' => __( 'Always the same product (below)', 'nolasharon' ),
							'none'    => __( 'Hide the card', 'nolasharon' ),
						),
						'active_callback' => $editorial,
					),
				),
				'nolasharon_hero_card_product' => array( __( 'Card product', 'nolasharon' ), 'product', 'absint', 0, __( 'Also used on slides that are not products.', 'nolasharon' ), array( 'active_callback' => nolasharon_hero_when( array( 'nolasharon_hero_layout' => array( 'editorial' ), 'nolasharon_hero_card' => array( 'slide', 'product' ) ) ) ) ),
				'nolasharon_hero_card_label'  => array( __( 'Card label', 'nolasharon' ), 'text', $text, __( 'Shop the look', 'nolasharon' ), __( 'Small text above the product name. Only say "Trending" or "Bestseller" if it is true. Empty hides it.', 'nolasharon' ), array( 'active_callback' => nolasharon_hero_when( array( 'nolasharon_hero_layout' => array( 'editorial' ), 'nolasharon_hero_card' => array( 'slide', 'product' ) ) ) ) ),

				// Classic design.
				'nolasharon_hero_captions'    => array( __( 'Show the product name and price on product slides', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '', array( 'transport' => 'postMessage', 'active_callback' => $classic ) ),
				'nolasharon_hero_media_h'     => array( __( 'Picture height on computers', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 520, __( 'The hero is about 660px tall, so up to about 580 leaves space above and below.', 'nolasharon' ), $px( 200, 600 ) + array( 'active_callback' => $classic ) ),
				'nolasharon_hero_media_w'     => array( __( 'Picture width on computers', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 420, __( 'Narrows to fit smaller screens.', 'nolasharon' ), $px( 200, 600 ) + array( 'active_callback' => $classic ) ),
				'nolasharon_hero_radius'      => array( __( 'Corner rounding', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 10, __( '0 = square corners.', 'nolasharon' ), $px( 0, 60 ) + array( 'active_callback' => $classic ) ),
				'nolasharon_hero_valign'      => array(
					__( 'Vertical position', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'center',
					'',
					array(
						'choices'         => array(
							'top'    => __( 'Top', 'nolasharon' ),
							'center' => __( 'Middle', 'nolasharon' ),
							'bottom' => __( 'Bottom', 'nolasharon' ),
						),
						'transport'       => 'postMessage',
						'active_callback' => $classic,
					),
				),
				'nolasharon_hero_halign'      => array(
					__( 'Horizontal position (computers)', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'center',
					'',
					array(
						'choices'         => $align,
						'transport'       => 'postMessage',
						'active_callback' => $classic,
					),
				),
			),
		),
		'nolasharon_home_layout'  => array(
			'title'       => __( 'Homepage: sections on the page', 'nolasharon' ),
			'description' => __( 'Drag the sections into the order you want and untick any you want to hide. Each section is edited in its own "Homepage:" area below. A section with nothing to show (e.g. no featured products) hides itself.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_home_sections' => array( __( 'Sections, top to bottom', 'nolasharon' ), 'sections', 'nolasharon_sanitize_home_sections', 'hero,collections,new,featured,brand,spotlight,trust', '' ),
			),
		),
		'nolasharon_home_collections' => array(
			'title'       => __( 'Homepage: Shop Our Collection', 'nolasharon' ),
			'description' => __( 'Which categories show (up to four), their order, photo and tile colour are set in Products → Categories: tick "Show on homepage" and give each a homepage order.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_home_cols_eyebrow' => array( __( 'Small label above the heading', 'nolasharon' ), 'text', $text, __( 'Shop by category', 'nolasharon' ), __( 'Empty hides it.', 'nolasharon' ) ),
				'nolasharon_home_cols_title'   => array( __( 'Heading', 'nolasharon' ), 'text', $text, __( 'Shop Our Collection', 'nolasharon' ), '' ),
				'nolasharon_home_cols_intro'   => array( __( 'Intro text', 'nolasharon' ), 'textarea', $textarea, __( 'Find your next favourite piece, from everyday essentials to standout looks for every occasion.', 'nolasharon' ), __( 'Draft: client to approve. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_home_cols_link'    => array( __( 'Link text', 'nolasharon' ), 'text', $text, __( 'Explore Our Collection', 'nolasharon' ), __( 'Goes to the Collections page. Empty hides the link and the button.', 'nolasharon' ) ),
			),
		),
		'nolasharon_home_new'     => array(
			'title'  => __( 'Homepage: New Arrivals', 'nolasharon' ),
			'fields' => array(
				'nolasharon_home_new_title'  => array( __( 'Heading', 'nolasharon' ), 'text', $text, __( 'New Arrivals', 'nolasharon' ), '' ),
				'nolasharon_home_new_count'  => array( __( 'Number of products', 'nolasharon' ), 'number', 'nolasharon_sanitize_count', 8, __( 'The newest products, 1 to 24. Four fill a row on computers, two on phones, so multiples of four look neatest.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 1, 'max' => 24, 'step' => 1 ) ) ),
				'nolasharon_home_new_button' => array( __( 'Button text', 'nolasharon' ), 'text', $text, __( 'View New Arrivals', 'nolasharon' ), __( 'Goes to the shop, newest first. Empty hides the button.', 'nolasharon' ) ),
				'nolasharon_home_new_tint'   => array( __( 'Soft tinted background', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '' ),
			),
		),
		'nolasharon_home_featured' => array(
			'title'  => __( 'Homepage: Featured Pieces', 'nolasharon' ),
			'fields' => array(
				'nolasharon_home_feat_title'    => array( __( 'Heading', 'nolasharon' ), 'text', $text, __( 'Featured Pieces', 'nolasharon' ), __( 'Only call them "Bestsellers" if that is true.', 'nolasharon' ) ),
				'nolasharon_home_feat_source'   => array(
					__( 'Products to show', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'featured',
					'',
					array(
						'choices' => array(
							'featured' => __( 'Featured products (the star in Products)', 'nolasharon' ),
							'sale'     => __( 'Products on sale', 'nolasharon' ),
							'newest'   => __( 'Newest products in stock', 'nolasharon' ),
							'selected' => __( 'Products I choose', 'nolasharon' ),
						),
					),
				),
				'nolasharon_home_feat_products' => array( __( 'Choose products', 'nolasharon' ), 'products', 'nolasharon_sanitize_ids', '', __( 'Tick products in the order you want them shown.', 'nolasharon' ), array( 'active_callback' => nolasharon_hero_when( array( 'nolasharon_home_feat_source' => array( 'selected' ) ) ) ) ),
				'nolasharon_home_feat_count'    => array( __( 'Number of products', 'nolasharon' ), 'number', 'nolasharon_sanitize_count', 4, __( '1 to 24.', 'nolasharon' ), array( 'input_attrs' => array( 'min' => 1, 'max' => 24, 'step' => 1 ), 'active_callback' => nolasharon_hero_when( array( 'nolasharon_home_feat_source' => array( 'featured', 'sale', 'newest' ) ) ) ) ),
				'nolasharon_home_feat_button'   => array( __( 'Button text (optional)', 'nolasharon' ), 'text', $text, '', __( 'e.g. "Shop all". Goes to the shop. Empty hides it.', 'nolasharon' ) ),
			),
		),
		'nolasharon_brand'        => array(
			'title'  => __( 'Homepage: brand introduction', 'nolasharon' ),
			'fields' => array(
				'nolasharon_brand_eyebrow' => array( __( 'Small label above the heading', 'nolasharon' ), 'text', $text, __( 'About NolaSharon', 'nolasharon' ), __( 'Empty hides it.', 'nolasharon' ) ),
				'nolasharon_brand_title' => array( __( 'Heading', 'nolasharon' ), 'text', $text, __( 'Style and confidence, made easy', 'nolasharon' ), __( 'Draft heading: client to approve.', 'nolasharon' ) ),
				'nolasharon_brand_text'  => array( __( 'Short brand description', 'nolasharon' ), 'textarea', $textarea, '', __( 'Client-approved copy. Leave empty to hide the section.', 'nolasharon' ) ),
				'nolasharon_brand_image'   => array( __( 'Photo 1 (large, tilted left)', 'nolasharon' ), 'image', 'absint', 0, '' ),
				'nolasharon_brand_image_2' => array( __( 'Photo 2 (framed, tilted right)', 'nolasharon' ), 'image', 'absint', 0, '' ),
				'nolasharon_brand_tile_1'  => array( __( 'Feature line 1 (cart icon)', 'nolasharon' ), 'text', $text, __( 'Shop online, any time', 'nolasharon' ), __( 'Empty hides it.', 'nolasharon' ) ),
				'nolasharon_brand_tile_2'  => array( __( 'Feature line 2 (store icon)', 'nolasharon' ), 'text', $text, __( 'Visit us in store in Lagos', 'nolasharon' ), __( 'Empty hides it.', 'nolasharon' ) ),
				'nolasharon_brand_link'    => array( __( 'Link text', 'nolasharon' ), 'text', $text, __( 'Read our story', 'nolasharon' ), __( 'Goes to the About Us page. Empty hides it.', 'nolasharon' ) ),
			),
		),
		'nolasharon_home_spotlight' => array(
			'title'       => __( 'Homepage: store spotlight', 'nolasharon' ),
			'description' => __( 'Shown when a branch is marked "New" in Branches. {area} is replaced with that branch\'s area (e.g. Ogudu). Keep the message that the Ikeja stores remain open.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_home_spot_pill'   => array( __( 'Badge', 'nolasharon' ), 'text', $text, __( 'New branch', 'nolasharon' ), __( 'Empty hides it.', 'nolasharon' ) ),
				'nolasharon_home_spot_title'  => array( __( 'Heading', 'nolasharon' ), 'text', $text, __( 'Now also in {area}', 'nolasharon' ), '' ),
				'nolasharon_home_spot_text'   => array( __( 'Text', 'nolasharon' ), 'textarea', $textarea, __( 'Our Ikeja stores remain open, and {area} is our newest location. Visit whichever is closest to you.', 'nolasharon' ), __( 'Draft: client to approve. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_home_spot_button' => array( __( 'Button text', 'nolasharon' ), 'text', $text, __( 'Visit Our Store', 'nolasharon' ), __( 'Goes to Store Locations. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_home_spot_list'   => array( __( 'List all stores beside it', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '' ),
			),
		),
		'nolasharon_trust'        => array(
			'title'  => __( 'Homepage: customer trust strip', 'nolasharon' ),
			'fields' => array(
				'nolasharon_trust_payment'  => array( __( 'Payment methods line', 'nolasharon' ), 'text', $text, '', __( 'e.g. "Secure payment by card, transfer and USSD", once the gateway is confirmed. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_trust_delivery' => array( __( 'Delivery line', 'nolasharon' ), 'text', $text, '', __( 'e.g. "Delivery across Lagos". Confirmed areas only. Empty hides it.', 'nolasharon' ) ),
			),
		),
		'nolasharon_account'      => array(
			'title'  => __( 'Sign-in page', 'nolasharon' ),
			'fields' => array(
				'nolasharon_auth_image' => array( __( 'Campaign photo beside the sign-in form', 'nolasharon' ), 'image', 'absint', 0, __( 'Client-approved photo. Falls back to the placeholder illustration.', 'nolasharon' ) ),
			),
		),
		'nolasharon_404'          => array(
			'title'  => __( 'Page not found (404)', 'nolasharon' ),
			'fields' => array(
				'nolasharon_404_image' => array( __( 'Image inside the "0"', 'nolasharon' ), 'image', 'absint', 0, __( 'Empty uses the newest product photo.', 'nolasharon' ) ),
			),
		),
		'nolasharon_coming_soon'  => array(
			'title'       => __( 'Coming soon page', 'nolasharon' ),
			'description' => __( 'Shows a coming soon page to visitors instead of the shop. You and your staff still see the normal site while logged in. You can also switch it on or off from the black admin bar at the top of the dashboard.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_cs_enabled' => array( __( 'Show the coming soon page to visitors', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', false, '' ),
				'nolasharon_cs_eyebrow' => array( __( 'Small label above the headline', 'nolasharon' ), 'text', $text, __( 'Coming soon', 'nolasharon' ), '' ),
				'nolasharon_cs_title'   => array( __( 'Headline', 'nolasharon' ), 'text', $text, __( 'Something beautiful is on the way', 'nolasharon' ), '' ),
				'nolasharon_cs_text'    => array( __( 'Message', 'nolasharon' ), 'textarea', $textarea, __( 'Our online store is almost ready. Soon you’ll be able to shop the NolaSharon Clothing collection online, with delivery across Nigeria or free pickup from our stores.', 'nolasharon' ), __( 'Draft: client to approve.', 'nolasharon' ) ),
				'nolasharon_cs_date'    => array( __( 'Launch date and time (optional countdown)', 'nolasharon' ), 'date_time', 'nolasharon_sanitize_datetime', '', __( 'Lagos time. Leave empty to hide the countdown. When the time passes, the countdown hides; the page stays on until you switch it off.', 'nolasharon' ) ),
				'nolasharon_cs_image'   => array( __( 'Background photo (optional)', 'nolasharon' ), 'image', 'absint', 0, __( 'Shown softly behind the page. Leave empty for the plain brand background.', 'nolasharon' ) ),
				'nolasharon_cs_stores'  => array( __( 'Show "Visit our stores" with the open branches', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '' ),
			),
		),
		'nolasharon_header_logo'  => array(
			'title'       => __( 'Header logo', 'nolasharon' ),
			'description' => __( 'Sizes in pixels. Width 0 = automatic (keeps the logo’s shape). If you set both, the logo fits inside that box without stretching. To change the logo file itself, use Site Identity.', 'nolasharon' ),
			'fields'      => array(
				'nolasharon_logo_h'   => array( __( 'Height on computers', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 46, '', $px( 20, 120 ) ),
				'nolasharon_logo_w'   => array( __( 'Width on computers (0 = automatic)', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 0, '', $px( 0, 480 ) ),
				'nolasharon_logo_h_m' => array( __( 'Height on tablets and phones', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 68, __( 'Below 1240px wide. On phones the logo sits in the middle of the header, so up to 76px fits. Very small phones show it slightly smaller.', 'nolasharon' ), $px( 20, 76 ) ),
				'nolasharon_logo_w_m' => array( __( 'Width on tablets and phones (0 = automatic)', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 0, __( 'Keep it under about 180px so the menu and cart icons still fit on phones.', 'nolasharon' ), $px( 0, 240 ) ),
			),
		),
		'nolasharon_footer'       => array(
			'title'  => __( 'Footer', 'nolasharon' ),
			'fields' => array(
				'nolasharon_footer_logo_h'   => array( __( 'Logo height (px)', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 124, '', $px( 30, 300 ) ),
				'nolasharon_footer_logo_w'   => array( __( 'Logo width (px, 0 = automatic)', 'nolasharon' ), 'number', 'nolasharon_sanitize_px', 0, '', $px( 0, 400 ) ),
				'nolasharon_footer_line'     => array( __( 'Line under the logo', 'nolasharon' ), 'textarea', $textarea, __( 'Fashion for women and men. Shop online or visit us in Lagos.', 'nolasharon' ), __( 'Draft: client to approve. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_footer_layout'   => array(
					__( 'Layout', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'side',
					'',
					array(
						'choices'   => array(
							'side'         => __( 'Logo on the left, links on the right', 'nolasharon' ),
							'side-reverse' => __( 'Links on the left, logo on the right', 'nolasharon' ),
							'stacked'      => __( 'Logo above the links', 'nolasharon' ),
						),
						'transport' => 'postMessage',
					),
				),
				'nolasharon_footer_align'    => array(
					__( 'Alignment of the logo, line and links', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'left',
					'',
					array(
						'choices'   => $align,
						'transport' => 'postMessage',
					),
				),
				'nolasharon_footer_h_shop'    => array( __( 'Column heading: shop links', 'nolasharon' ), 'text', $text, __( 'Shop', 'nolasharon' ), __( 'Empty hides the column.', 'nolasharon' ) ),
				'nolasharon_footer_h_help'    => array( __( 'Column heading: help links', 'nolasharon' ), 'text', $text, __( 'Help', 'nolasharon' ), __( 'Empty hides the column.', 'nolasharon' ) ),
				'nolasharon_footer_h_visit'   => array( __( 'Column heading: stores', 'nolasharon' ), 'text', $text, __( 'Visit us', 'nolasharon' ), __( 'Empty hides the column.', 'nolasharon' ) ),
				'nolasharon_footer_h_contact' => array( __( 'Column heading: contact', 'nolasharon' ), 'text', $text, __( 'Contact', 'nolasharon' ), __( 'Empty hides the column.', 'nolasharon' ) ),
				'nolasharon_copyright'       => array( __( 'Copyright text', 'nolasharon' ), 'text', $text, __( '© {year} NolaSharon Clothing', 'nolasharon' ), __( '{year} is replaced with the current year. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_credit_text'     => array( __( 'Credit: text before the name', 'nolasharon' ), 'text', $text, __( 'Developed with love by', 'nolasharon' ), __( 'Shown after the copyright. Empty hides the whole credit.', 'nolasharon' ) ),
				'nolasharon_credit_name'     => array( __( 'Credit: name', 'nolasharon' ), 'text', $text, 'Ample Agency', '' ),
				'nolasharon_credit_url'      => array( __( 'Credit: link', 'nolasharon' ), 'url', $url, 'https://amplecr8tive.com/', __( 'Empty shows the name without a link.', 'nolasharon' ) ),
				'nolasharon_footer_policies' => array( __( 'Show Privacy Policy and Terms & Conditions links', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', true, '' ),
				'nolasharon_footer_bottom_align' => array(
					__( 'Alignment of the copyright bar', 'nolasharon' ),
					'select',
					'nolasharon_sanitize_choice',
					'spread',
					'',
					array(
						'choices'   => array_merge( array( 'spread' => __( 'Copyright left, links right', 'nolasharon' ) ), $align ),
						'transport' => 'postMessage',
					),
				),
			),
		),
		'nolasharon_contact'      => array(
			'title'  => __( 'Contact & social', 'nolasharon' ),
			'fields' => array(
				'nolasharon_phone'      => array( __( 'Business phone', 'nolasharon' ), 'text', $text, '', '' ),
				'nolasharon_whatsapp'   => array( __( 'WhatsApp number (verified, international format, e.g. 2348012345678)', 'nolasharon' ), 'text', $text, '', __( 'The WhatsApp buttons only appear once this is filled in.', 'nolasharon' ) ),
				'nolasharon_wa_message' => array( __( 'Prefilled WhatsApp message', 'nolasharon' ), 'text', $text, __( 'Hi NolaSharon Clothing, I have a question.', 'nolasharon' ), '' ),
				'nolasharon_email'      => array( __( 'Business email', 'nolasharon' ), 'email', 'sanitize_email', '', '' ),
				'nolasharon_hours'      => array( __( 'Customer service hours', 'nolasharon' ), 'textarea', $textarea, '', '' ),
				'nolasharon_instagram'  => array( __( 'Instagram URL', 'nolasharon' ), 'url', $url, '', '' ),
				'nolasharon_facebook'   => array( __( 'Facebook URL', 'nolasharon' ), 'url', $url, '', '' ),
				'nolasharon_tiktok'     => array( __( 'TikTok URL', 'nolasharon' ), 'url', $url, '', '' ),
			),
		),
		'nolasharon_seo'          => array(
			'title'  => __( 'Search & sharing (SEO)', 'nolasharon' ),
			'fields' => array(
				'nolasharon_seo_home_title' => array( __( 'Homepage title in Google', 'nolasharon' ), 'text', $text, 'NolaSharon Clothing | Fashion Store in Lagos', __( 'Shown as the blue link in search results and on the browser tab. About 50–60 characters.', 'nolasharon' ) ),
				'nolasharon_seo_home_desc'  => array( __( 'Homepage description in Google', 'nolasharon' ), 'textarea', $textarea, nolasharon_seo_default_home_description(), __( 'The grey text under the link in search results. About 120–160 characters. Other pages have their own "Search description" box when you edit them.', 'nolasharon' ) ),
				'nolasharon_seo_image'      => array( __( 'Sharing image', 'nolasharon' ), 'image', 'absint', 0, __( 'Shown when a page is shared on WhatsApp, Facebook or X and it has no photo of its own. 1200 × 630 works best. Falls back to the logo.', 'nolasharon' ) ),
			),
		),
		'nolasharon_alerts'       => array(
			'title'  => __( 'WhatsApp order alerts', 'nolasharon' ),
			'fields' => array(
				'nolasharon_alert_phone' => array( __( 'WhatsApp number that gets the alerts (international format, e.g. 2348012345678)', 'nolasharon' ), 'text', $text, '', __( 'A WhatsApp message goes to this number for every new paid or confirmed order. It must be the number you got the CallMeBot key on.', 'nolasharon' ) ),
				'nolasharon_alert_key'   => array( __( 'CallMeBot API key', 'nolasharon' ), 'text', $text, '', __( 'Free from callmebot.com: send their WhatsApp number the activation message from your phone and they reply with your key. Saving a new number or key sends a test message. Empty switches the alerts off.', 'nolasharon' ) ),
			),
		),
		'nolasharon_store'        => array(
			'title'  => __( 'Shop, delivery & pickup', 'nolasharon' ),
			'fields' => array(
				'nolasharon_delivery_info'  => array( __( 'Delivery information snippet', 'nolasharon' ), 'textarea', $textarea, '', __( 'Shown on product pages and in the bag. Confirmed details only. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_returns_info'   => array( __( 'Returns & exchanges snippet', 'nolasharon' ), 'textarea', $textarea, '', __( 'Shown on product pages with a link to the policy. Empty hides it.', 'nolasharon' ) ),
				'nolasharon_checkout_delivery_note' => array( __( 'Checkout: note under the delivery options', 'nolasharon' ), 'textarea', $textarea, __( 'Delivery times start once your payment is confirmed. For delivery outside Nigeria, please contact us before ordering so we can confirm the fee.', 'nolasharon' ), __( 'Empty hides it. The fees and area names themselves are set in WooCommerce → Settings → Shipping.', 'nolasharon' ) ),
				'nolasharon_pickup_enabled' => array( __( 'Enable store pickup at checkout', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', false, __( 'Only switch on once the client confirms which branches offer pickup. Branches also need "Pickup available" ticked.', 'nolasharon' ) ),
				'nolasharon_fulfilment_statuses' => array( __( 'Use "Dispatched" and "Ready for pickup" order statuses', 'nolasharon' ), 'checkbox', 'nolasharon_sanitize_checkbox', false, __( 'Adds two order statuses staff can set, and a matching step on the customer\'s order tracker. Only switch on once the client confirms the fulfilment process.', 'nolasharon' ) ),
				'nolasharon_price_ranges'   => array( __( 'Shop price filter bands', 'nolasharon' ), 'textarea', $textarea, "0-30000\n30000-50000\n50000-", __( 'One band per line as min-max in naira, e.g. 0-30000, 30000-50000, 50000- (an empty end means no limit). Adjust to suit the real prices.', 'nolasharon' ) ),
				'nolasharon_new_days'       => array( __( '"New" badge: product age in days', 'nolasharon' ), 'number', 'absint', 30, '' ),
				'nolasharon_video'          => array( __( 'Homepage video (YouTube URL, optional)', 'nolasharon' ), 'url', $url, '', __( 'Shown inside the brand introduction when set. Client-supplied videos only.', 'nolasharon' ) ),
				'nolasharon_video_title'    => array( __( 'Video section heading', 'nolasharon' ), 'text', $text, '', '' ),
			),
		),
	);
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function nolasharon_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a pixel size (0 allowed, capped at 600).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_px( $value ) {
	return min( 600, absint( $value ) );
}

/**
 * Sanitize a list of post or attachment IDs, kept in order, as "12,7,30".
 *
 * @param mixed $value Raw value.
 * @return string
 */
function nolasharon_sanitize_ids( $value ) {
	$ids = is_array( $value ) ? $value : explode( ',', (string) $value );
	return implode( ',', array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ) );
}

/**
 * Sanitize a transition length in milliseconds (200–3000).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_speed( $value ) {
	return max( 200, min( 3000, absint( $value ) ) );
}

/**
 * Sanitize the seconds each slide stays up (0 = no autoplay, else 2–30).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_interval( $value ) {
	$value = absint( $value );
	return $value ? max( 2, min( 30, $value ) ) : 0;
}

/**
 * Sanitize the editorial hero height in pixels (400–900).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_hero_h( $value ) {
	return max( 400, min( 900, absint( $value ) ) );
}

/**
 * Sanitize the editorial hero card height on phones (420–800px).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_hero_h_m( $value ) {
	return max( 420, min( 800, absint( $value ) ) );
}

/**
 * Sanitize a width as a percentage of the screen (30–75).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function nolasharon_sanitize_percent( $value ) {
	return max( 30, min( 75, absint( $value ) ) );
}

/**
 * Product choices for a single-product select: "Automatic" plus published products A–Z.
 * Built only in the Customizer, so the front end never runs this query.
 *
 * @return array
 */
function nolasharon_product_choices() {
	$choices = array( 0 => __( 'Automatic: the newest featured product, else the newest product', 'nolasharon' ) );
	if ( function_exists( 'wc_get_products' ) ) {
		foreach ( wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 300,
				'orderby' => 'title',
				'order'   => 'ASC',
			)
		) as $product ) {
			$choices[ $product->get_id() ] = $product->get_name();
		}
	}
	return $choices;
}

/**
 * Sanitize a select value against its control's choices.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function nolasharon_sanitize_choice( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return isset( $choices[ $value ] ) ? $value : $setting->default;
}

/**
 * Sanitize a Customizer date/time ("Y-m-d H:i:s"), or empty.
 *
 * @param string $value Raw value.
 * @return string
 */
function nolasharon_sanitize_datetime( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	$date = date_create( $value, wp_timezone() );
	return $date ? $date->format( 'Y-m-d H:i:s' ) : '';
}

/**
 * Read a theme setting with its schema default.
 *
 * @param string $id Setting ID.
 * @return mixed
 */
function nolasharon_setting( $id ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( nolasharon_settings_schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$defaults[ $key ] = $field[3];
			}
		}
	}
	$value = get_theme_mod( $id, isset( $defaults[ $id ] ) ? $defaults[ $id ] : '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

/**
 * Register the panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function nolasharon_customize_register( $wp_customize ) {
	require_once get_template_directory() . '/inc/customize-controls.php';

	$wp_customize->add_panel(
		'nolasharon',
		array(
			'title'    => __( 'NolaSharon Settings', 'nolasharon' ),
			'priority' => 30,
		)
	);

	foreach ( nolasharon_settings_schema() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'nolasharon',
			)
		);
		foreach ( $section['fields'] as $id => $field ) {
			list( $label, $type, $sanitize, $default, $description ) = $field;
			$extra = isset( $field[5] ) ? $field[5] : array();
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $default,
					'sanitize_callback' => $sanitize,
					'transport'         => isset( $extra['transport'] ) ? $extra['transport'] : 'refresh',
				)
			);
			unset( $extra['transport'] );
			$args = array_merge(
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => $section_id,
				),
				$extra
			);
			if ( 'date_time' === $type ) {
				$wp_customize->add_control(
					new WP_Customize_Date_Time_Control(
						$wp_customize,
						$id,
						array_merge(
							$args,
							array(
								'include_time'    => true,
								'allow_past_date' => true,
								'twelve_hour_format' => true,
							)
						)
					)
				);
			} elseif ( 'image' === $type ) {
				$wp_customize->add_control(
					new WP_Customize_Media_Control(
						$wp_customize,
						$id,
						array_merge( $args, array( 'mime_type' => 'image' ) )
					)
				);
			} elseif ( 'color' === $type ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
			} elseif ( 'product' === $type ) {
				$wp_customize->add_control(
					$id,
					array_merge(
						$args,
						array(
							'type'    => 'select',
							'choices' => nolasharon_product_choices(),
						)
					)
				);
			} elseif ( 'gallery' === $type ) {
				$wp_customize->add_control( new NolaSharon_Gallery_Control( $wp_customize, $id, $args ) );
			} elseif ( 'products' === $type ) {
				$wp_customize->add_control( new NolaSharon_Products_Control( $wp_customize, $id, $args ) );
			} elseif ( 'sections' === $type ) {
				$wp_customize->add_control( new NolaSharon_Sections_Control( $wp_customize, $id, $args ) );
			} else {
				$wp_customize->add_control( $id, array_merge( $args, array( 'type' => $type ) ) );
			}
		}
	}
}
add_action( 'customize_register', 'nolasharon_customize_register' );

/**
 * Logo sizes from the Customizer, as CSS variables (0 = automatic).
 */
function nolasharon_logo_size_css() {
	$px   = function ( $id ) {
		$v = (int) nolasharon_setting( $id );
		return $v ? $v . 'px' : 'auto';
	};
	$vars = array(
		'--ns-logo-h'   => $px( 'nolasharon_logo_h' ),
		'--ns-logo-w'   => $px( 'nolasharon_logo_w' ),
		'--ns-logo-h-m' => $px( 'nolasharon_logo_h_m' ),
		'--ns-logo-w-m' => $px( 'nolasharon_logo_w_m' ),
		'--ns-flogo-h'  => $px( 'nolasharon_footer_logo_h' ),
		'--ns-flogo-w'  => $px( 'nolasharon_footer_logo_w' ),
	);
	$css  = '';
	foreach ( $vars as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	echo '<style id="nolasharon-logo-sizes">:root{' . esc_html( $css ) . "}</style>\n";
}
add_action( 'wp_head', 'nolasharon_logo_size_css', 20 );

/**
 * Live preview for logo sizes, the hero slideshow and footer alignment.
 */
function nolasharon_customize_preview_js() {
	wp_enqueue_script( 'nolasharon-customize-preview', get_template_directory_uri() . '/assets/js/customize-preview.js', array( 'customize-preview' ), NOLASHARON_VERSION, true );
}
add_action( 'customize_preview_init', 'nolasharon_customize_preview_js' );

/**
 * Hero slideshow controls: the image gallery and the product picker.
 */
function nolasharon_customize_controls_assets() {
	wp_enqueue_media();
	wp_enqueue_style( 'nolasharon-customize-controls', get_template_directory_uri() . '/assets/css/customize-controls.css', array( 'customize-controls' ), NOLASHARON_VERSION );
	wp_enqueue_script( 'nolasharon-customize-controls', get_template_directory_uri() . '/assets/js/customize-controls.js', array( 'customize-controls' ), NOLASHARON_VERSION, true );
}
add_action( 'customize_controls_enqueue_scripts', 'nolasharon_customize_controls_assets' );

/**
 * The agency's site moved to amplecr8tive.com (2026-10-28): update a saved footer credit link
 * that still points at the old address. Runs once.
 */
function nolasharon_update_credit_url() {
	if ( get_option( 'nolasharon_credit_url_v2' ) ) {
		return;
	}
	if ( preg_match( '~^https?://(www\.)?ample(a)?gency\.com/?$~i', (string) get_theme_mod( 'nolasharon_credit_url' ) ) ) {
		set_theme_mod( 'nolasharon_credit_url', 'https://amplecr8tive.com/' );
	}
	update_option( 'nolasharon_credit_url_v2', 1 );
}
add_action( 'init', 'nolasharon_update_credit_url' );
