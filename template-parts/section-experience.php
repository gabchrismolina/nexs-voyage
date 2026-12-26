<?php
/**
 * Experience: sticky intro + vertical timeline.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['experience'];
$voyage_roles = voyage_content( 'experience' );
$voyage_cv    = voyage_cv_url();
?>
<section id="experience" class="v-section" data-screen-label="Experience">
	<div class="v-exp">
		<div class="v-exp__intro">
			<?php if ( ! empty( $voyage_head['eyebrow'] ) ) : ?>
				<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<?php endif; ?>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
			<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
				<p><?php echo esc_html( $voyage_head['intro'] ); ?></p>
			<?php endif; ?>
			<?php if ( $voyage_cv ) : ?>
				<?php $voyage_cv_link = voyage_cv_link(); ?>
				<a href="<?php echo esc_url( $voyage_cv ); ?>" class="v-btn v-btn--ghost v-btn--small"<?php echo $voyage_cv_link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in voyage_cv_link(). ?>><?php voyage_icon( 'download', 16 ); ?><?php esc_html_e( 'Download CV', 'nexs-voyage' ); ?><span class="screen-reader-text"><?php echo esc_html( $voyage_cv_link['note'] ); ?></span></a>
			<?php endif; ?>
		</div>

		<ol class="v-timeline">
			<?php foreach ( $voyage_roles as $voyage_role ) : ?>
				<li class="v-role v-panel<?php echo false !== strpos( (string) $voyage_role['dates'], 'Present' ) ? ' is-current' : ''; ?>" data-reveal>
					<span class="v-role__dot" aria-hidden="true"></span>
					<div class="v-role__head">
						<h3><?php echo esc_html( $voyage_role['role'] ); ?></h3>
						<span class="v-role__dates"><?php echo esc_html( $voyage_role['dates'] ); ?></span>
					</div>
					<div class="v-role__org"><?php echo esc_html( $voyage_role['org'] ); ?></div>
					<?php if ( ! empty( $voyage_role['points'] ) ) : ?>
						<ul class="v-role__points">
							<?php foreach ( $voyage_role['points'] as $voyage_point ) : ?>
								<li><?php echo esc_html( $voyage_point ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php elseif ( ! empty( $voyage_role['summary'] ) ) : ?>
						<p><?php echo esc_html( $voyage_role['summary'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $voyage_role['skills'] ) ) : ?>
						<div class="v-role__skills">
							<?php foreach ( $voyage_role['skills'] as $voyage_skill ) : ?>
								<span><?php echo esc_html( $voyage_skill ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php elseif ( ! empty( $voyage_role['stack'] ) ) : ?>
						<div class="v-role__stack"><?php echo esc_html( $voyage_role['stack'] ); ?></div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
