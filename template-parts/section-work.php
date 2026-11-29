<?php
/**
 * Projects: one card per featured project, each with its own screenshot gallery.
 *
 * @package Voyage
 */

$voyage_head     = voyage_content( 'sections' )['work'];
$voyage_projects = array_filter( (array) voyage_content( 'projects' ), static fn( $p ) => ! empty( $p['title'] ) );
?>
<section id="work" class="v-section" data-screen-label="Portfolio">
	<div class="v-head">
		<div class="v-head__titles">
			<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		</div>
		<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
			<p class="v-head__intro"><?php echo esc_html( $voyage_head['intro'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $voyage_projects ) : ?>
		<div class="v-projects">
			<?php foreach ( array_values( $voyage_projects ) as $voyage_n => $voyage_project ) : ?>
				<?php get_template_part( 'template-parts/project-featured', null, array( 'project' => $voyage_project, 'index' => $voyage_n ) ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
