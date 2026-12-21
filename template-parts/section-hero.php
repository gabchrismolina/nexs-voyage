<?php
/**
 * Hero: one full-width intro card, with the animated AI network behind the text and,
 * when "Show the live agent graph" is on, the nexs-agentic agent graph beside it
 * (inc/agentic.php, assets/js/agentic.js).
 *
 * @package Voyage
 */

$voyage_hero   = voyage_content( 'hero' );
$voyage_agents = voyage_agents_enabled();
?>
<section class="v-hero" data-screen-label="Hero">
	<div class="v-hero__glow" aria-hidden="true"></div>
	<div class="v-hero__grid">
		<div class="v-hero__main v-dots<?php echo $voyage_agents ? ' has-agents' : ''; ?>" data-reveal>
			<?php if ( voyage_mod( 'show_portrait' ) ) : ?>
				<canvas class="v-hero__canvas" data-ai-canvas aria-hidden="true"></canvas>
			<?php endif; ?>
			<div class="v-hero__text">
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
			<?php if ( $voyage_agents ) : ?>
				<?php $voyage_agents_file = voyage_agents_file(); ?>
				<div class="v-ag" data-agents data-agents-src="<?php echo esc_url( $voyage_agents_file['url'] ); ?>" data-agents-live="<?php echo esc_attr( VOYAGE_AGENTS_LIVE_SECONDS ); ?>">
					<script type="application/json" data-agents-initial><?php echo wp_json_encode( voyage_agents_snapshot(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
					<p class="v-ag__fallback"><?php esc_html_e( 'Live view of my nexs-agentic stack: a lead agent plans each request, then a researcher, a developer and a tester take the steps.', 'nexs-voyage' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
