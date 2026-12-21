<?php
/**
 * Homepage store spotlight (brief §4 H): the new branch and the list of stores, from the
 * Branches screen; the words in Customizer → Homepage: store spotlight.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

$nolasharon_branches  = ns_get_branches( array( 'include_drafts' => true ) );
$nolasharon_spotlight = ns_branch_spotlight( $nolasharon_branches );
if ( $nolasharon_spotlight ) {
	get_template_part(
		'template-parts/home-spotlight',
		null,
		array(
			'branch'   => $nolasharon_spotlight,
			'branches' => nolasharon_setting( 'nolasharon_home_spot_list' ) ? $nolasharon_branches : array(),
		)
	);
}
