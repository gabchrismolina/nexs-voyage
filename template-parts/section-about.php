<?php
/**
 * About: a short introduction, one card of paragraphs (the first is the lead).
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['about'] ?? array();
$voyage_paras = voyage_content( 'about' );
if ( empty( $voyage_paras ) ) {
	return;
}
?>
<section id="origin" class="v-section v-section--about" data-screen-label="Origin">
	<?php if ( ! empty( $voyage_head ) ) : ?>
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
	<?php endif; ?>

	<div class="v-about" data-reveal>
		<?php foreach ( $voyage_paras as $voyage_para ) : ?>
			<p><?php echo esc_html( $voyage_para ); ?></p>
		<?php endforeach; ?>
	</div>
</section>
