<?php
/**
 * Search engine and sharing basics (CLAUDE.md §10 SEO) for when no SEO plugin is installed:
 * page titles, meta descriptions, canonical links on shop and category pages, Open Graph and
 * X cards, Organization and WebSite schema on the homepage, noindex on private pages, and a
 * tidier WordPress sitemap. Each page, post and product gets a "Search description" box; the
 * homepage title, description and sharing image are in the Customizer (Search & sharing).
 * Products and categories without one use their short description or category description.
 * Installing Yoast, Rank Math, All in One SEO or SEOPress switches all of this off.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an SEO plugin handles titles, descriptions and sharing tags.
 *
 * @return bool
 */
function nolasharon_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Post types with a "Search description" box.
 *
 * @return string[]
 */
function nolasharon_seo_post_types() {
	return array( 'page', 'post', 'product' );
}

/**
 * Default homepage description (Customizer).
 *
 * @return string
 */
function nolasharon_seo_default_home_description() {
	return 'Shop dresses, two-piece sets, tops and jeans from NolaSharon Clothing in Lagos. Pay by card or transfer, with delivery across Nigeria.';
}

/**
 * Descriptions for the theme's pages, by slug (Ifeanyi, 2026-12-25). Only facts the client has
 * given: the Lagos stores, the payment methods, the delivery fees and the exchange policy.
 *
 * @return string[]
 */
function nolasharon_seo_page_descriptions() {
	return array(
		'shop'                 => 'Browse the NolaSharon Clothing collection: long and short dresses, two-piece sets, corporate tops and jeans. Pick your size and colour and order online.',
		'collections'          => 'Explore NolaSharon Clothing by collection, from long and short dresses to two-piece sets, corporate tops and jeans.',
		'about-us'             => 'Get to know NolaSharon Clothing, a Lagos fashion store with shops in Ikeja and our newest branch in Ogudu.',
		'store-locations'      => 'Visit NolaSharon Clothing in Lagos. Find our Ikeja stores and our new Ogudu branch, with addresses, opening hours and directions.',
		'contact'              => 'Contact NolaSharon Clothing by phone, WhatsApp or email for help with orders, sizes, delivery and store visits, or send us a message online.',
		'faqs'                 => 'Answers to common questions about ordering, payment, delivery, store pickup, sizing and exchanges at NolaSharon Clothing.',
		'size-guide'           => 'How to measure yourself and choose the right size for NolaSharon Clothing dresses, tops, jeans and shoes.',
		'delivery-policy'      => 'Delivery fees and times for Lagos, other Nigerian states and international orders, plus free store pickup in Ikeja.',
		'returns-policy'       => 'Exchanges within 48 hours of delivery for damaged, defective or wrong items. See the conditions and how to request an exchange.',
		'privacy-policy'       => 'How NolaSharon Clothing collects, uses, stores and protects your personal information when you shop with us.',
		'terms-and-conditions' => 'The terms that apply when you shop at NolaSharon Clothing online, including orders, pricing, payment, delivery and exchanges.',
		'track-order'          => 'Track your NolaSharon Clothing order with your order number and the email address you used at checkout.',
	);
}

/**
 * Fill the page descriptions once on each site (e.g. the live site after a deploy). A
 * description someone has already written is kept.
 */
function nolasharon_seo_seed_once() {
	if ( get_option( 'nolasharon_seo_v1' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	update_option( 'nolasharon_seo_v1', gmdate( 'c' ) );
	foreach ( nolasharon_seo_page_descriptions() as $slug => $text ) {
		$page = get_page_by_path( $slug );
		if ( $page && '' === trim( (string) get_post_meta( $page->ID, 'ns_seo_description', true ) ) ) {
			update_post_meta( $page->ID, 'ns_seo_description', $text );
		}
	}
}
add_action( 'admin_init', 'nolasharon_seo_seed_once' );

/* Admin box ------------------------------------------------------------------------- */

/**
 * "Search description" box on pages, posts and products.
 */
function nolasharon_seo_meta_box() {
	if ( nolasharon_has_seo_plugin() ) {
		return;
	}
	add_meta_box( 'ns-seo', __( 'Search description', 'nolasharon' ), 'nolasharon_seo_meta_box_html', nolasharon_seo_post_types(), 'side', 'low' );
}
add_action( 'add_meta_boxes', 'nolasharon_seo_meta_box' );

/**
 * Description field.
 *
 * @param WP_Post $post Post being edited.
 */
function nolasharon_seo_meta_box_html( $post ) {
	wp_nonce_field( 'nolasharon_seo', 'nolasharon_seo_nonce' );
	printf(
		'<p><label for="ns_seo_description" class="screen-reader-text">%1$s</label><textarea class="widefat" rows="4" maxlength="320" id="ns_seo_description" name="ns_seo_description">%2$s</textarea></p><p class="description">%3$s</p>',
		esc_html__( 'Search description', 'nolasharon' ),
		esc_textarea( get_post_meta( $post->ID, 'ns_seo_description', true ) ),
		esc_html__( 'The grey text under the link in Google and when the page is shared. About 120–160 characters. Empty uses the short description or the start of the page.', 'nolasharon' )
	);
}

/**
 * Save the description.
 *
 * @param int $post_id Post ID.
 */
function nolasharon_seo_save( $post_id ) {
	if ( ! isset( $_POST['nolasharon_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nolasharon_seo_nonce'] ), 'nolasharon_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, 'ns_seo_description', isset( $_POST['ns_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ns_seo_description'] ) ) : '' );
}
add_action( 'save_post', 'nolasharon_seo_save' );

/* What each page says ------------------------------------------------------------- */

/**
 * Plain text for a description: no tags, shortcodes or client placeholders, cut to about 160
 * characters at a word.
 *
 * @param string $text Raw text or HTML.
 * @return string
 */
function nolasharon_seo_clean( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( '' === $text || false !== strpos( $text, '[[CONFIRM' ) ) {
		return '';
	}
	if ( mb_strlen( $text ) > 160 ) {
		$text = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, 157 ) ) . '…';
	}
	return $text;
}

/**
 * The page's own post ID: the shop page on the shop archive, the post on single views.
 *
 * @return int
 */
function nolasharon_seo_post_id() {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return (int) wc_get_page_id( 'shop' );
	}
	return is_singular() ? (int) get_queried_object_id() : 0;
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function nolasharon_seo_description() {
	if ( is_front_page() ) {
		return nolasharon_seo_clean( nolasharon_setting( 'nolasharon_seo_home_desc' ) );
	}
	$id = nolasharon_seo_post_id();
	if ( $id ) {
		$text = nolasharon_seo_clean( get_post_meta( $id, 'ns_seo_description', true ) );
		if ( ! $text && 'product' === get_post_type( $id ) ) {
			$product = wc_get_product( $id );
			$text    = $product ? nolasharon_seo_clean( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ) : '';
		}
		if ( ! $text ) {
			$post = get_post( $id );
			$text = $post ? nolasharon_seo_clean( $post->post_excerpt ? $post->post_excerpt : $post->post_content ) : '';
		}
		return $text;
	}
	if ( is_tax( array( 'product_cat', 'product_tag' ) ) ) {
		$term = get_queried_object();
		$text = nolasharon_seo_clean( $term->description );
		/* translators: %s: category name. */
		return $text ? $text : sprintf( __( 'Shop %s at NolaSharon Clothing in Lagos. Choose your size and colour and order online, with delivery across Nigeria.', 'nolasharon' ), $term->name );
	}
	return '';
}

/**
 * The address search engines should treat as the page's own: shop and category pages without
 * filters (filtered views are noindex, see shop-filters.php). WordPress adds it on single views.
 *
 * @return string
 */
function nolasharon_seo_archive_url() {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = get_permalink( wc_get_page_id( 'shop' ) );
	} elseif ( is_tax( array( 'product_cat', 'product_tag' ) ) ) {
		$url = get_term_link( get_queried_object() );
	} else {
		return '';
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return '';
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? user_trailingslashit( trailingslashit( $url ) . 'page/' . $paged ) : $url;
}

/**
 * The page's address for sharing tags.
 *
 * @return string
 */
function nolasharon_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	return nolasharon_seo_archive_url();
}

/**
 * Sharing image: the product or page photo, the category thumbnail, the Customizer sharing
 * image, then the logo.
 *
 * @return int Attachment ID, or 0.
 */
function nolasharon_seo_image() {
	$id = nolasharon_seo_post_id();
	if ( $id && ! is_front_page() && has_post_thumbnail( $id ) ) {
		return (int) get_post_thumbnail_id( $id );
	}
	if ( is_tax( 'product_cat' ) ) {
		$thumb = (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
		if ( $thumb ) {
			return $thumb;
		}
	}
	$image = (int) nolasharon_setting( 'nolasharon_seo_image' );
	return $image ? $image : (int) get_theme_mod( 'custom_logo' );
}

/* Output ---------------------------------------------------------------------------- */

/**
 * "Page | NolaSharon Clothing".
 *
 * @return string
 */
function nolasharon_seo_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'nolasharon_seo_separator' );

/**
 * Homepage title from the Customizer.
 *
 * @param string $title Title.
 * @return string
 */
function nolasharon_seo_home_title( $title ) {
	if ( is_front_page() && ! nolasharon_has_seo_plugin() && nolasharon_setting( 'nolasharon_seo_home_title' ) ) {
		return nolasharon_setting( 'nolasharon_seo_home_title' );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'nolasharon_seo_home_title' );

/**
 * Description, canonical, Open Graph and X card tags.
 */
function nolasharon_seo_head() {
	if ( nolasharon_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}
	$description = nolasharon_seo_description();
	$url         = nolasharon_seo_url();
	$canonical   = nolasharon_seo_archive_url();
	$product     = is_singular( 'product' ) ? wc_get_product( get_queried_object_id() ) : null;
	$image       = nolasharon_seo_image();
	$src         = $image ? wp_get_attachment_image_src( $image, 'large' ) : false;

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}
	$tags = array(
		'og:locale'      => get_locale(),
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:type'        => $product ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' ),
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => $url,
	);
	if ( $src ) {
		$tags['og:image']        = $src[0];
		$tags['og:image:width']  = $src[1];
		$tags['og:image:height'] = $src[2];
		$tags['og:image:alt']    = (string) get_post_meta( $image, '_wp_attachment_image_alt', true );
	}
	if ( $product && '' !== $product->get_price() ) {
		$tags['product:price:amount']   = wc_format_decimal( $product->get_price(), wc_get_price_decimals() );
		$tags['product:price:currency'] = get_woocommerce_currency();
	}
	foreach ( array_filter( $tags, 'strlen' ) as $property => $content ) {
		echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $src && $src[1] >= 600 ? 'summary_large_image' : 'summary' ) . '">' . "\n";
}
add_action( 'wp_head', 'nolasharon_seo_head', 1 );

/**
 * Organization and WebSite schema on the homepage, with the logo, contact details and social
 * profiles that are set.
 */
function nolasharon_seo_schema() {
	if ( ! is_front_page() || nolasharon_has_seo_plugin() ) {
		return;
	}
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
	);
	$logo = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	if ( $logo ) {
		$org['logo'] = $logo;
	}
	foreach ( array( 'telephone' => 'nolasharon_phone', 'email' => 'nolasharon_email' ) as $key => $setting ) {
		$value = nolasharon_setting( $setting );
		if ( ! nolasharon_unconfirmed( $value ) ) {
			$org[ $key ] = $value;
		}
	}
	$same = array_values( array_filter( array( nolasharon_setting( 'nolasharon_instagram' ), nolasharon_setting( 'nolasharon_facebook' ), nolasharon_setting( 'nolasharon_tiktok' ) ) ) );
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	$site = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'name'            => get_bloginfo( 'name' ),
		'url'             => $home,
		'publisher'       => array( '@id' => $home . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => add_query_arg( 'post_type', 'product', $home ) . '&s={search_term_string}',
			),
			'query-input' => 'required name=search_term_string',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array( $org, $site ),
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'nolasharon_seo_schema', 5 );

/* Indexing ------------------------------------------------------------------------- */

/**
 * Pages that are only useful to a shopper already on the site.
 *
 * @return int[]
 */
function nolasharon_seo_private_page_ids() {
	$ids = array();
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
			$ids[] = (int) wc_get_page_id( $page );
		}
	}
	foreach ( array( 'wishlist', 'track-order', 'sample-page' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[] = (int) $page->ID;
		}
	}
	return array_values( array_filter( $ids, function ( $id ) {
		return $id > 0;
	} ) );
}

/**
 * Noindex the bag, checkout, account, wishlist and search results.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function nolasharon_seo_robots( $robots ) {
	if ( is_search() || ( is_page() && in_array( get_queried_object_id(), nolasharon_seo_private_page_ids(), true ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'nolasharon_seo_robots' );

/**
 * Leave the user list out of the sitemap (it would publish the admin login name).
 *
 * @param WP_Sitemaps_Provider $provider Provider.
 * @param string               $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function nolasharon_seo_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'nolasharon_seo_sitemap_providers', 10, 2 );

/**
 * Leave the noindexed pages out of the sitemap.
 *
 * @param array  $args      Query args.
 * @param string $post_type Post type.
 * @return array
 */
function nolasharon_seo_sitemap_posts( $args, $post_type ) {
	if ( 'page' === $post_type ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), nolasharon_seo_private_page_ids() );
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'nolasharon_seo_sitemap_posts', 10, 2 );

/**
 * Leave "Uncategorized" and the demo "Sample" category out of the sitemap.
 *
 * @param array  $args     Query args.
 * @param string $taxonomy Taxonomy.
 * @return array
 */
function nolasharon_seo_sitemap_terms( $args, $taxonomy ) {
	if ( 'product_cat' === $taxonomy ) {
		$sample          = get_term_by( 'slug', 'sample', 'product_cat' );
		$args['exclude'] = array_filter( array( (int) get_option( 'default_product_cat' ), $sample ? (int) $sample->term_id : 0 ) );
	}
	return $args;
}
add_filter( 'wp_sitemaps_taxonomies_query_args', 'nolasharon_seo_sitemap_terms', 10, 2 );

