<?php
/**
 * Projects: a featured project with a screenshot gallery, then case-study cards styled like the expertise cards.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['work'];
$voyage_cases = voyage_content( 'cases' );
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

	<?php get_template_part( 'template-parts/project-featured' ); ?>

	<div class="v-cases">
		<?php foreach ( $voyage_cases as $voyage_case ) : ?>
			<?php $voyage_meta = implode( ' · ', array_filter( array( $voyage_case['category'] ?? '', $voyage_case['year'] ?? '' ) ) ); ?>
			<article class="v-card" data-reveal>
				<div class="v-card__top">
					<span class="v-card__icon"><?php voyage_icon( $voyage_case['icon'] ?? 'workflow', 22 ); ?></span>
					<?php if ( $voyage_meta ) : ?>
						<span class="v-pill"><?php echo esc_html( $voyage_meta ); ?></span>
					<?php endif; ?>
				</div>
				<h3><?php echo esc_html( $voyage_case['title'] ); ?></h3>
				<?php if ( ! empty( $voyage_case['summary'] ) ) : ?>
					<p><?php echo esc_html( $voyage_case['summary'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $voyage_case['stack'] ) ) : ?>
					<div class="v-card__stack"><?php echo esc_html( implode( ' · ', (array) $voyage_case['stack'] ) ); ?></div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
