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
			<div class="v-prompt" data-terminal>
				<span class="v-prompt__line" aria-hidden="true"><span class="v-accent"><?php echo esc_html( $voyage_hero['prompt'] ); ?></span> $ <span data-term-cmd><?php echo esc_html( $voyage_hero['command'] ); ?></span><span class="v-cursor" data-term-cursor="cmd" hidden></span></span>
				<?php if ( ! empty( $voyage_hero['name'] ) ) : ?>
					<span class="v-prompt__out" aria-hidden="true"><span data-term-name><?php echo esc_html( $voyage_hero['name'] ); ?></span><span class="v-muted" data-term-role><?php echo esc_html( empty( $voyage_hero['role'] ) ? '' : ' · ' . $voyage_hero['role'] ); ?></span><span class="v-cursor" data-term-cursor="out"></span></span>
					<span class="screen-reader-text"><?php echo esc_html( $voyage_hero['command'] . ': ' . $voyage_hero['name'] . ( empty( $voyage_hero['role'] ) ? '' : ', ' . $voyage_hero['role'] ) ); ?></span>
				<?php else : ?>
					<span class="screen-reader-text"><?php echo esc_html( $voyage_hero['prompt'] . ' $ ' . $voyage_hero['command'] ); ?></span>
				<?php endif; ?>
			</div>
			<h1 class="v-hero__title"><?php echo voyage_accent( $voyage_hero['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h1>
			<p class="v-hero__lede"><?php echo esc_html( $voyage_hero['lede'] ); ?></p>
			<div class="v-actions">
				<?php $voyage_cv = voyage_cv_url(); ?>
				<?php if ( $voyage_cv ) : ?>
					<?php $voyage_cv_link = voyage_cv_link(); ?>
					<a href="<?php echo esc_url( $voyage_cv ); ?>" class="v-btn v-btn--primary"<?php echo $voyage_cv_link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in voyage_cv_link(). ?>><?php echo esc_html( $voyage_hero['primary'] ); ?> <?php voyage_icon( 'download', 16, 2 ); ?><span class="screen-reader-text"><?php echo esc_html( $voyage_cv_link['note'] ); ?></span></a>
				<?php endif; ?>
				<a href="#projects" class="v-btn v-btn--ghost"><?php echo esc_html( $voyage_hero['secondary'] ); ?></a>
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
