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

// Completed jobs under the card (inc/content.php 'completed_jobs'), filtered like Projects: each filter that matches a job, with its count.
$voyage_done       = (array) voyage_content( 'completed_jobs' );
$voyage_done_items = array_values( array_filter( (array) ( $voyage_done['items'] ?? array() ), static fn( $j ) => ! empty( $j['title'] ) ) );
$voyage_done_tags  = array_fill( 0, count( $voyage_done_items ), array() );
$voyage_done_bar   = array();
foreach ( (array) voyage_content( 'project_filters' ) as $voyage_filter ) {
	if ( empty( $voyage_filter['key'] ) || empty( $voyage_filter['label'] ) ) {
		continue;
	}
	$voyage_key   = sanitize_html_class( $voyage_filter['key'] );
	$voyage_count = 0;
	foreach ( $voyage_done_items as $voyage_n => $voyage_job ) {
		if ( empty( $voyage_filter['kinds'] ) || in_array( $voyage_job['kind'] ?? '', (array) $voyage_filter['kinds'], true ) ) {
			$voyage_done_tags[ $voyage_n ][] = $voyage_key;
			++$voyage_count;
		}
	}
	if ( $voyage_count ) {
		$voyage_done_bar[] = array( 'key' => $voyage_key, 'label' => $voyage_filter['label'], 'count' => $voyage_count );
	}
}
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

	<?php if ( $voyage_done_items ) : ?>
		<?php // Not a numbered section and not in the nav. The filter buttons reuse the Projects ones (assets/js/voyage.js). ?>
		<div class="v-cj" id="completed-jobs">
			<div class="v-cj__head">
				<div class="v-cj__titles">
					<?php if ( ! empty( $voyage_done['label'] ) ) : ?>
						<div class="v-eyebrow"><?php echo esc_html( $voyage_done['label'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $voyage_done['title'] ) ) : ?>
						<h3 class="v-cj__title"><?php echo esc_html( $voyage_done['title'] ); ?></h3>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $voyage_done['intro'] ) ) : ?>
					<p class="v-head__intro"><?php echo esc_html( $voyage_done['intro'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( count( $voyage_done_bar ) > 1 ) : ?>
				<div class="v-filters v-cj__filters" role="group" aria-label="<?php esc_attr_e( 'Filter completed jobs', 'nexs-voyage' ); ?>" data-project-filters>
					<?php foreach ( $voyage_done_bar as $voyage_i => $voyage_filter ) : ?>
						<button type="button" class="v-filter" data-project-filter="<?php echo esc_attr( $voyage_filter['key'] ); ?>" aria-pressed="<?php echo $voyage_i ? 'false' : 'true'; ?>" aria-controls="voyage-completed-jobs">
							<?php echo esc_html( $voyage_filter['label'] ); ?><span class="v-filter__count"><?php echo esc_html( $voyage_filter['count'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="v-projects" id="voyage-completed-jobs">
				<?php foreach ( $voyage_done_items as $voyage_n => $voyage_job ) : ?>
					<?php
					$voyage_url   = (string) ( $voyage_job['url'] ?? '' );
					if ( '' === $voyage_url && ! empty( $voyage_job['template'] ) ) {
						$voyage_url = voyage_template_page_url( (string) $voyage_job['template'] );
					}
					// The description from the landing page's hero, unless the entry has its own.
					$voyage_desc = (string) ( $voyage_job['desc'] ?? '' );
					if ( '' === $voyage_desc && ! empty( $voyage_job['landing'] ) ) {
						$voyage_desc = (string) ( ( (array) voyage_content( (string) $voyage_job['landing'] ) )['hero']['lede'] ?? '' );
					}
					$voyage_agent = array(
						'lead'       => __( 'Lead', 'nexs-voyage' ),
						'researcher' => __( 'Researcher', 'nexs-voyage' ),
						'designer'   => __( 'Designer', 'nexs-voyage' ),
						'developer'  => __( 'Web App Builder', 'nexs-voyage' ),
						'mobile'     => __( 'Mobile App Builder', 'nexs-voyage' ),
						'tester'     => __( 'Tester', 'nexs-voyage' ),
					)[ $voyage_job['agent'] ?? '' ] ?? '';
					// "#48 · Lead · done", leaving out what the entry doesn't give.
					$voyage_meta = implode( ' · ', array_filter( array( empty( $voyage_job['id'] ) ? '' : '#' . absint( $voyage_job['id'] ), $voyage_agent, __( 'done', 'nexs-voyage' ) ) ) );
					?>
					<article class="v-cj__card" data-reveal data-filters="<?php echo esc_attr( implode( ' ', $voyage_done_tags[ $voyage_n ] ) ); ?>">
						<div class="v-cj__top">
							<?php if ( ! empty( $voyage_job['kind'] ) ) : ?>
								<span class="v-cj__kind"><?php echo esc_html( $voyage_job['kind'] ); ?></span>
							<?php endif; ?>
							<span class="v-cj__meta"><?php echo esc_html( $voyage_meta ); ?></span>
						</div>
						<h4 class="v-cj__name"><?php echo esc_html( $voyage_job['title'] ); ?></h4>
						<?php if ( $voyage_desc ) : ?>
							<p class="v-cj__desc"><?php echo esc_html( $voyage_desc ); ?></p>
						<?php endif; ?>
						<?php if ( $voyage_url && ! empty( $voyage_done['link'] ) ) : ?>
							<?php /* translators: %s: the job's title. */ ?>
							<a class="v-cj__link" href="<?php echo esc_url( $voyage_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'View the landing page for %s', 'nexs-voyage' ), $voyage_job['title'] ) ); ?>"><?php echo esc_html( $voyage_done['link'] ); ?></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php
	// "Let's connect": voyage.js opens the Nexs AI chatbot with it when the plugin's launcher is on the page; otherwise it is an email link.
	$voyage_cta = (array) voyage_content( 'agents_cta' );
	if ( ! empty( $voyage_cta['title'] ) && ! empty( $voyage_cta['button'] ) ) :
		$voyage_cta_mail = voyage_mod( 'email' ) ? 'mailto:' . voyage_mod( 'email' ) . ( empty( $voyage_cta['subject'] ) ? '' : '?subject=' . rawurlencode( $voyage_cta['subject'] ) ) : '';
		?>
		<div class="v-cta" data-reveal>
			<div class="v-cta__text">
				<?php if ( ! empty( $voyage_cta['label'] ) ) : ?>
					<div class="v-eyebrow"><?php echo esc_html( $voyage_cta['label'] ); ?></div>
				<?php endif; ?>
				<h3 class="v-cta__title"><?php echo esc_html( $voyage_cta['title'] ); ?></h3>
				<?php if ( ! empty( $voyage_cta['text'] ) ) : ?>
					<p class="v-cta__lede"><?php echo esc_html( $voyage_cta['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( $voyage_cta_mail ) : ?>
					<a class="v-btn v-btn--primary v-cta__btn" href="<?php echo esc_url( $voyage_cta_mail, array( 'mailto' ) ); ?>" data-voyage-chat><?php echo esc_html( $voyage_cta['button'] ); ?></a>
				<?php else : ?>
					<button type="button" class="v-btn v-btn--primary v-cta__btn" data-voyage-chat hidden><?php echo esc_html( $voyage_cta['button'] ); ?></button>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
