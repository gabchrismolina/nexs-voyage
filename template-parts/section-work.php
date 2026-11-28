<?php
/**
 * Selected work: equal case-study cards in a responsive grid.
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

	<div class="v-cases">
		<?php foreach ( $voyage_cases as $voyage_case ) : ?>
			<article class="v-case" data-reveal>
				<div class="v-case__media">
					<?php voyage_image( isset( $voyage_case['image'] ) ? $voyage_case['image'] : '', isset( $voyage_case['alt'] ) ? $voyage_case['alt'] : '' ); ?>
				</div>
				<div class="v-case__body">
					<div class="v-case__meta">
						<span><?php echo esc_html( $voyage_case['category'] ); ?></span>
						<span><?php echo esc_html( $voyage_case['year'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $voyage_case['title'] ); ?></h3>
					<?php if ( ! empty( $voyage_case['summary'] ) ) : ?>
						<p><?php echo esc_html( $voyage_case['summary'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $voyage_case['tags'] ) ) : ?>
						<div class="v-chips">
							<?php foreach ( $voyage_case['tags'] as $voyage_tag ) : ?>
								<span><?php echo esc_html( $voyage_tag ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
