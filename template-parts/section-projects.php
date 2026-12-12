<?php
/**
 * Projects: filter buttons, a grid of project cards, and a details dialog per project with its screenshot gallery.
 *
 * @package Voyage
 */

$voyage_head     = voyage_content( 'sections' )['projects'];
$voyage_projects = array_values( array_filter( (array) voyage_content( 'projects' ), static fn( $p ) => ! empty( $p['title'] ) ) );

// Which filters each project belongs to, and how many projects each filter shows. Empty filters are dropped.
$voyage_filters = array();
$voyage_member  = array_fill( 0, count( $voyage_projects ), array() );
foreach ( (array) voyage_content( 'project_filters' ) as $voyage_filter ) {
	if ( empty( $voyage_filter['key'] ) || empty( $voyage_filter['label'] ) ) {
		continue;
	}
	$voyage_key   = sanitize_html_class( $voyage_filter['key'] );
	$voyage_count = 0;
	foreach ( $voyage_projects as $voyage_n => $voyage_project ) {
		if ( empty( $voyage_filter['kinds'] ) || in_array( $voyage_project['kind'] ?? '', (array) $voyage_filter['kinds'], true ) ) {
			$voyage_member[ $voyage_n ][] = $voyage_key;
			++$voyage_count;
		}
	}
	if ( $voyage_count ) {
		$voyage_filters[] = array( 'key' => $voyage_key, 'label' => $voyage_filter['label'], 'count' => $voyage_count );
	}
}
?>
<section id="projects" class="v-section" data-screen-label="Portfolio">
	<div class="v-head">
		<div class="v-head__titles">
			<?php if ( ! empty( $voyage_head['eyebrow'] ) ) : ?>
				<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<?php endif; ?>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		</div>
		<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
			<p class="v-head__intro"><?php echo esc_html( $voyage_head['intro'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $voyage_projects ) : ?>
		<?php if ( count( $voyage_filters ) > 1 ) : ?>
			<div class="v-filters" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'nexs-voyage' ); ?>" data-project-filters>
				<?php foreach ( $voyage_filters as $voyage_i => $voyage_filter ) : ?>
					<button type="button" class="v-filter" data-project-filter="<?php echo esc_attr( $voyage_filter['key'] ); ?>" aria-pressed="<?php echo $voyage_i ? 'false' : 'true'; ?>" aria-controls="voyage-projects">
						<?php echo esc_html( $voyage_filter['label'] ); ?><span class="v-filter__count"><?php echo esc_html( $voyage_filter['count'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php
		// Shared by each card and its details dialog.
		$voyage_parts = array();
		foreach ( $voyage_projects as $voyage_n => $voyage_project ) {
			$voyage_parts[] = array(
				'project' => $voyage_project,
				'shots'   => voyage_project_shots( $voyage_project ),
				'filters' => $voyage_member[ $voyage_n ],
				'dialog'  => 'voyage-' . sanitize_title( $voyage_project['key'] ?? ( 'project-' . $voyage_n ) ) . '-details',
			);
		}
		?>
		<div class="v-projects" id="voyage-projects">
			<?php foreach ( $voyage_parts as $voyage_part ) : ?>
				<?php get_template_part( 'template-parts/project-card', null, $voyage_part ); ?>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $voyage_parts as $voyage_part ) : ?>
			<?php get_template_part( 'template-parts/project-dialog', null, $voyage_part ); ?>
		<?php endforeach; ?>
	<?php endif; ?>
</section>
