<?php
/**
 * Hero: terminal-prompt intro panel, animated AI visual and two stat cards.
 *
 * @package Voyage
 */

$voyage_hero  = voyage_content( 'hero' );
$voyage_stats = voyage_content( 'stats' );
?>
<section class="v-hero" data-screen-label="Hero">
	<div class="v-hero__glow" aria-hidden="true"></div>
	<div class="v-hero__grid">
		<div class="v-hero__main v-dots" data-reveal>
			<div class="v-prompt"><span class="v-accent"><?php echo esc_html( $voyage_hero['prompt'] ); ?></span> $ <?php echo esc_html( $voyage_hero['command'] ); ?><span class="v-cursor" aria-hidden="true"></span></div>
			<h1 class="v-hero__title"><?php echo voyage_accent( $voyage_hero['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h1>
			<p class="v-hero__lede"><?php echo esc_html( $voyage_hero['lede'] ); ?></p>
			<div class="v-actions">
				<?php if ( voyage_mod( 'email' ) ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . voyage_mod( 'email' ) ); ?>" class="v-btn v-btn--primary"><?php echo esc_html( $voyage_hero['primary'] ); ?> <?php voyage_icon( 'arrow', 16, 2 ); ?></a>
				<?php endif; ?>
				<a href="#work" class="v-btn v-btn--ghost"><?php echo esc_html( $voyage_hero['secondary'] ); ?></a>
			</div>
		</div>

		<div class="v-hero__side">
			<?php if ( voyage_mod( 'show_portrait' ) ) : ?>
				<figure class="v-visual" data-reveal>
					<canvas class="v-visual__canvas" data-ai-canvas role="img" aria-label="<?php esc_attr_e( 'Animated AI network', 'nexs-voyage' ); ?>"></canvas>
					<div class="v-chip v-chip--top"><span class="v-accent" aria-hidden="true">●</span><?php echo esc_html( $voyage_hero['visual_chip'] ); ?></div>
					<figcaption class="v-chip v-chip--bottom"><span class="v-pulse" aria-hidden="true"></span><?php echo esc_html( $voyage_hero['status'] ); ?></figcaption>
				</figure>
			<?php endif; ?>
			<?php if ( $voyage_stats ) : ?>
				<div class="v-stats" data-reveal>
					<?php foreach ( $voyage_stats as $voyage_stat ) : ?>
						<div class="v-stat v-panel">
							<div class="v-stat__value"><?php echo voyage_accent( $voyage_stat['value'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
							<div class="v-stat__label"><?php echo esc_html( $voyage_stat['label'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
