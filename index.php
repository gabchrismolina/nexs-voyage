<?php
/**
 * Fallback template for posts, pages, archives and search.
 *
 * @package Voyage
 */

get_header();
?>
<main id="top" class="v-main">
	<div class="v-content">
		<?php if ( ! is_singular() && ( is_archive() || is_search() || is_home() ) ) : ?>
			<header class="v-head__titles v-archive-head">
				<div class="v-eyebrow">
					<?php
					if ( is_search() ) {
						esc_html_e( 'Search', 'nexs-voyage' );
					} elseif ( is_archive() ) {
						esc_html_e( 'Archive', 'nexs-voyage' );
					} else {
						esc_html_e( 'Journal', 'nexs-voyage' );
					}
					?>
				</div>
				<h1 class="v-h2">
					<?php
					if ( is_search() ) {
						/* translators: %s: search query. */
						printf( esc_html__( 'Results for “%s”', 'nexs-voyage' ), esc_html( get_search_query() ) );
					} elseif ( is_archive() ) {
						echo wp_kses_post( get_the_archive_title() );
					} else {
						echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Latest posts', 'nexs-voyage' ) );
					}
					?>
				</h1>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'v-entry' ); ?>>
					<?php if ( is_singular() ) : ?>
						<?php the_title( '<h1 class="v-entry__title">', '</h1>' ); ?>
					<?php else : ?>
						<?php the_title( '<h2 class="v-entry__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
					<?php endif; ?>

					<?php if ( 'post' === get_post_type() ) : ?>
						<div class="v-entry__meta v-mono"><?php echo esc_html( get_the_date() ); ?></div>
					<?php endif; ?>

					<div class="v-entry__body">
						<?php
						if ( is_singular() ) {
							the_content();
							wp_link_pages();
						} else {
							the_excerpt();
						}
						?>
					</div>
				</article>
				<?php
				if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
					comments_template();
				}
			endwhile;
			?>

			<?php if ( ! is_singular() ) : ?>
				<nav class="v-pagination" aria-label="<?php esc_attr_e( 'Posts', 'nexs-voyage' ); ?>">
					<?php echo wp_kses_post( paginate_links() ); ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'nexs-voyage' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
