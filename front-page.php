<?php
/**
 * Front page: the single-page Voyage portfolio.
 *
 * @package Voyage
 */

get_header();
?>
<main id="top" class="v-main">
	<?php
	foreach ( array( 'hero', 'marquee', 'about', 'expertise', 'agents', 'experience', 'projects', 'reviews' ) as $voyage_section ) {
		get_template_part( 'template-parts/section', $voyage_section );
	}
	?>
</main>
<?php
get_footer();
