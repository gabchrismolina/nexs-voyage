<?php
/**
 * Agents: the live nexs-agentic agent graph in its own card, shown when
 * "Show the Agents section" is on (inc/agentic.php, assets/js/agentic.js).
 *
 * @package Voyage
 */

if ( ! voyage_agents_enabled() ) {
	return;
}

$voyage_head        = voyage_content( 'sections' )['agents'];
$voyage_agents_file = voyage_agents_file();
?>
<section id="agents" class="v-section v-section--agents" data-screen-label="Agents">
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

	<div class="v-agents" data-reveal>
		<div class="v-ag" data-agents data-agents-src="<?php echo esc_url( $voyage_agents_file['url'] ); ?>" data-agents-live="<?php echo esc_attr( VOYAGE_AGENTS_LIVE_SECONDS ); ?>">
			<script type="application/json" data-agents-initial><?php echo wp_json_encode( voyage_agents_snapshot(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
			<?php // Shown until agentic.js draws the graph, which then removes it. ?>
			<p class="v-ag__fallback is-init" role="status"><?php esc_html_e( 'Initializing nexs/agentic · loading pipeline state…', 'nexs-voyage' ); ?></p>
			<noscript><p class="v-ag__fallback"><?php esc_html_e( 'nexs/agentic · the live agent graph runs on JavaScript.', 'nexs-voyage' ); ?></p></noscript>
		</div>
	</div>
</section>
