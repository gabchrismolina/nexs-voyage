<?php
/**
 * Experience: sticky intro + vertical timeline.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['experience'];
$voyage_roles = voyage_content( 'experience' );
$voyage_cv    = voyage_mod( 'cv' );
?>
<section id="experience" class="v-section" data-screen-label="Experience">
	<div class="v-exp">
		<div class="v-exp__intro">
			<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
			<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
				<p><?php echo esc_html( $voyage_head['intro'] ); ?></p>
			<?php endif; ?>
			<?php if ( $voyage_cv ) : ?>
				<a href="<?php echo esc_url( $voyage_cv ); ?>" class="v-btn v-btn--ghost v-btn--small"><?php voyage_icon( 'download', 16 ); ?><?php esc_html_e( 'Download CV', 'nexs-voyage' ); ?></a>
			<?php endif; ?>
		</div>

		<ol class="v-timeline">
			<?php foreach ( $voyage_roles as $voyage_i => $voyage_role ) : ?>
				<li class="v-role v-panel<?php echo 0 === $voyage_i ? ' is-current' : ''; ?>" data-reveal>
					<span class="v-role__dot" aria-hidden="true"></span>
					<div class="v-role__head">
						<h3><?php echo esc_html( $voyage_role['role'] ); ?></h3>
						<span class="v-role__dates"><?php echo esc_html( $voyage_role['dates'] ); ?></span>
					</div>
					<div class="v-role__org"><?php echo esc_html( $voyage_role['org'] ); ?></div>
					<p><?php echo esc_html( $voyage_role['summary'] ); ?></p>
					<?php if ( ! empty( $voyage_role['stack'] ) ) : ?>
						<div class="v-role__stack"><?php echo esc_html( $voyage_role['stack'] ); ?></div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
