<?php
/**
 * Homepage (brief §4, sections C–I). The announcement bar (A), header (B) and footer (J)
 * come from header.php and footer.php. The sections and their order are chosen in
 * Customizer → NolaSharon Settings → Homepage: sections on the page (inc/home.php); each is a
 * file in template-parts/home/ and hides itself when it has nothing to show.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

get_header();

foreach ( nolasharon_home_sections() as $nolasharon_section ) {
	get_template_part( 'template-parts/home/' . $nolasharon_section );
}

get_footer();
