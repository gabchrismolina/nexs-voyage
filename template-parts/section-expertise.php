<?php
/**
 * Expertise: six service cards, one optionally featured.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['expertise'];
$voyage_items = voyage_content( 'expertise' );
?>
<section id="expertise" class="v-section v-section--expertise" data-screen-label="Expertise">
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

	<div class="v-cards">
		<?php foreach ( $voyage_items as $voyage_item ) : ?>
			<?php $voyage_featured = ! empty( $voyage_item['featured'] ); ?>
			<article class="v-card<?php echo $voyage_featured ? ' v-card--featured' : ''; ?>" data-reveal>
				<div class="v-card__top">
					<span class="v-card__icon"><?php voyage_icon( $voyage_item['icon'], 22 ); ?></span>
					<?php if ( $voyage_featured && is_string( $voyage_item['featured'] ) ) : ?>
						<span class="v-badge"><?php echo esc_html( $voyage_item['featured'] ); ?></span>
					<?php endif; ?>
				</div>
				<h3><?php echo esc_html( $voyage_item['title'] ); ?></h3>
				<p><?php echo esc_html( $voyage_item['body'] ); ?></p>
				<?php if ( ! empty( $voyage_item['stack'] ) ) : ?>
					<div class="v-card__stack"><?php echo esc_html( implode( ' · ', $voyage_item['stack'] ) ); ?></div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
