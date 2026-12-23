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
$voyage_agents_snap = voyage_agents_snapshot();

// Whether the snapshot has a finished request (done, and every worker step under it done), so the
// completed-jobs strip starts visible and reveals with the page. agentic.js keeps it up to date.
$voyage_done_shown = false;
$voyage_snap_jobs  = is_array( $voyage_agents_snap['jobs'] ?? null ) ? $voyage_agents_snap['jobs'] : array();
foreach ( $voyage_snap_jobs as $voyage_job ) {
	if ( 'done' !== ( $voyage_job['state'] ?? '' ) || ! empty( $voyage_job['parentId'] ) ) {
		continue;
	}
	$voyage_done_shown = true;
	foreach ( $voyage_snap_jobs as $voyage_step ) {
		if ( ( $voyage_step['parentId'] ?? null ) === ( $voyage_job['id'] ?? false ) && 'done' !== ( $voyage_step['state'] ?? '' ) ) {
			$voyage_done_shown = false;
			break;
		}
	}
	if ( $voyage_done_shown ) {
		break;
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
			<script type="application/json" data-agents-initial><?php echo wp_json_encode( $voyage_agents_snap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
			<?php // Shown until agentic.js draws the graph, which then removes it. ?>
			<p class="v-ag__fallback is-init" role="status"><?php esc_html_e( 'Initializing nexs/agentic · loading pipeline state…', 'nexs-voyage' ); ?></p>
			<noscript><p class="v-ag__fallback"><?php esc_html_e( 'nexs/agentic · the live agent graph runs on JavaScript.', 'nexs-voyage' ); ?></p></noscript>
		</div>
	</div>

	<?php // Completed jobs under the card: no number, heading or nav entry. agentic.js adds a card per finished request and shows the strip once there is one. ?>
	<div class="v-done" data-reveal data-agents-done role="region" aria-label="<?php esc_attr_e( 'Completed projects', 'nexs-voyage' ); ?>"<?php echo $voyage_done_shown ? '' : ' hidden'; ?>>
		<div class="v-done__head">
			<div class="v-done__label"><?php esc_html_e( 'completed jobs', 'nexs-voyage' ); ?></div>
			<p class="v-done__intro"><?php esc_html_e( 'Projects the agents have finished. Downloading one needs approval.', 'nexs-voyage' ); ?></p>
		</div>
		<ul class="v-done__list" data-agents-done-list></ul>
	</div>

	<?php // "Download" on a finished job: filled and opened by agentic.js, sent to voyage_access_request(). ?>
	<dialog class="v-rv v-ra" data-access-dialog aria-labelledby="voyage-ra-title"
		data-access-url="<?php echo esc_url( rest_url( 'nexs-agentic/v1/access-request' ) ); ?>"
		<?php /* translators: 1: the visitor's first name, 2: the job's title. */ ?>
		data-thanks="<?php echo esc_attr__( 'Thanks, %1$s. Your request to download “%2$s” is in. Once it’s approved, a download link will be sent to the email you submitted.', 'nexs-voyage' ); ?>"
		data-error="<?php esc_attr_e( 'The request couldn’t be sent. Please try again in a moment.', 'nexs-voyage' ); ?>">
		<article class="v-rv__card">
			<div class="v-rv__top">
				<span class="v-ra__job" data-ra="job"></span>
				<button type="button" class="v-rv__close" data-access-close aria-label="<?php esc_attr_e( 'Close', 'nexs-voyage' ); ?>"><?php voyage_icon( 'close', 18 ); ?></button>
			</div>
			<div class="v-ra__form" data-ra="form">
				<div class="v-ra__head">
					<h3 class="v-rv__title" id="voyage-ra-title"><?php esc_html_e( 'Download', 'nexs-voyage' ); ?></h3>
					<p class="v-ra__sub" data-ra="title"></p>
				</div>
				<form class="v-ra__fields" data-access-form>
					<label class="v-ra__field"><span class="v-ra__label"><?php esc_html_e( 'Full name', 'nexs-voyage' ); ?></span><input class="v-ra__in" type="text" name="name" required maxlength="100" autocomplete="name" placeholder="<?php esc_attr_e( 'Your full name', 'nexs-voyage' ); ?>"></label>
					<label class="v-ra__field"><span class="v-ra__label"><?php esc_html_e( 'Email', 'nexs-voyage' ); ?></span><input class="v-ra__in" type="email" name="email" required maxlength="190" autocomplete="email" placeholder="you@company.com"></label>
					<label class="v-ra__field"><span class="v-ra__label"><?php esc_html_e( 'Message', 'nexs-voyage' ); ?> <span class="v-ra__opt"><?php esc_html_e( '(optional)', 'nexs-voyage' ); ?></span></span><textarea class="v-ra__in" name="message" rows="4" maxlength="2000" placeholder="<?php esc_attr_e( 'What would you like to see, and why?', 'nexs-voyage' ); ?>"></textarea></label>
					<p class="v-ra__hp" aria-hidden="true"><label><?php esc_html_e( 'Website', 'nexs-voyage' ); ?> <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
					<p class="v-ra__note"><?php esc_html_e( 'Downloading this project requires approval. Once approved, a download link will be sent to the email address you submit here.', 'nexs-voyage' ); ?></p>
					<p class="v-ra__error" data-ra="error" role="alert" hidden></p>
					<div class="v-ra__actions">
						<button type="button" class="v-ra__btn" data-access-close><?php esc_html_e( 'Cancel', 'nexs-voyage' ); ?></button>
						<button type="submit" class="v-ra__btn v-ra__btn--primary"><?php esc_html_e( 'Request download', 'nexs-voyage' ); ?></button>
					</div>
				</form>
			</div>
			<div class="v-ra__sent" data-ra="sent" role="status" hidden>
				<h3 class="v-rv__title"><?php esc_html_e( 'Request sent', 'nexs-voyage' ); ?></h3>
				<p class="v-ra__sub" data-ra="thanks"></p>
				<div class="v-ra__actions"><button type="button" class="v-ra__btn" data-access-close><?php esc_html_e( 'Close', 'nexs-voyage' ); ?></button></div>
			</div>
		</article>
	</dialog>
</section>
